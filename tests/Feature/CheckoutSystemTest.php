<?php

namespace Tests\Feature;

use App\Models\Coupon;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderOption;
use App\Models\PaymentMethod;
use App\Models\Product;
use App\Models\ShippingSetting;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class CheckoutSystemTest extends TestCase
{
    use DatabaseTransactions;

    private function syncSeedsAndHoneyPayload(int $seedsQty = 2, int $honeyQty = 3): array
    {
        return [
            'items' => [
                [
                    'product_id' => 7,
                    'quantity'   => $seedsQty,
                    'price'      => 1, // Must be ignored by server
                    'options'    => [
                        2 => ['name' => 'Color', 'value' => 'Blue'],
                        6 => ['name' => 'Size', 'value' => 'Small'],
                    ],
                ],
                [
                    'product_id' => 8,
                    'quantity'   => $honeyQty,
                    'price'      => 1, // Must be ignored by server
                    'options'    => [
                        12 => ['name' => 'Weight', 'value' => '1kg'],
                    ],
                ],
            ],
        ];
    }

    public function test_a_and_b_cart_subtotal_and_shipping_zone_switching(): void
    {
        $syncRes = $this->postJson(route('cart.sync'), $this->syncSeedsAndHoneyPayload(2, 3));
        $syncRes->assertStatus(200)
            ->assertJson([
                'success'    => true,
                'cart_count' => 5,
                'subtotal'   => 1384,
            ]);

        // Inside Dhaka (id=2, 20)
        $r1 = $this->postJson(route('checkout.shipping-rate'), [
            'city_id'          => 'Dhaka',
            'country_id'       => 18,
            'shipping_method'  => 'zone',
            'shipping_zone_id' => 2,
        ]);
        $r1->assertStatus(200)->assertJson([
            'success'     => true,
            'subtotal'    => 1384,
            'charge'      => 20,
            'grand_total' => 1404,
        ]);

        // Outside Dhaka (id=3, 50)
        $r2 = $this->postJson(route('checkout.shipping-rate'), [
            'city_id'          => 'Khulna',
            'country_id'       => 18,
            'shipping_method'  => 'zone',
            'shipping_zone_id' => 3,
        ]);
        $r2->assertStatus(200)->assertJson([
            'success'     => true,
            'subtotal'    => 1384,
            'charge'      => 50,
            'grand_total' => 1434,
        ]);

        // Switch back to Inside Dhaka repeatedly — shipping never accumulates
        $r3 = $this->postJson(route('checkout.shipping-rate'), [
            'city_id'          => 'Dhaka',
            'country_id'       => 18,
            'shipping_method'  => 'zone',
            'shipping_zone_id' => 2,
        ]);
        $r3->assertStatus(200)->assertJson([
            'success'     => true,
            'subtotal'    => 1384,
            'charge'      => 20,
            'grand_total' => 1404,
        ]);
    }

    public function test_c_and_d_atomic_sync_removes_stale_items_and_handles_options(): void
    {
        // Pre-seed stale item and old option combo in session
        session()->put('cart', [
            '1'     => ['id' => 1, 'name' => 'Stale', 'quantity' => 1, 'price' => 666],
            '7_3_6' => ['id' => 7, 'name' => 'seeds', 'quantity' => 1, 'price' => 632],
        ]);

        // Sync repeatedly 3 times — stale items removed, quantities never incremented
        for ($i = 0; $i < 3; $i++) {
            $res = $this->postJson(route('cart.sync'), $this->syncSeedsAndHoneyPayload(2, 3));
            $res->assertStatus(200)->assertJson([
                'success'    => true,
                'cart_count' => 5,
                'subtotal'   => 1384,
            ]);
        }
        $this->assertCount(2, session('cart'));

        // Two distinct option combinations for seeds remain separate (614 + 632 = 1246)
        $multiOptRes = $this->postJson(route('cart.sync'), [
            'items' => [
                ['product_id' => 7, 'quantity' => 1, 'options' => [2 => [], 6 => []]],
                ['product_id' => 7, 'quantity' => 1, 'options' => [3 => [], 6 => []]],
            ],
        ]);
        $multiOptRes->assertStatus(200)->assertJson([
            'success'    => true,
            'cart_count' => 2,
            'subtotal'   => 1246,
        ]);

        // Empty cart clears session cart
        $emptyRes = $this->postJson(route('cart.sync'), ['items' => []]);
        $emptyRes->assertStatus(200)->assertJson([
            'success'    => true,
            'cart_count' => 0,
            'subtotal'   => 0,
        ]);
        $this->assertEmpty(session('cart', []));
    }

    public function test_e_edge_cases_unavailable_invalid_option_zero_rate_and_coupon(): void
    {
        // Unavailable product + invalid option ID
        $p1 = Product::find(1);
        $p1->status = 0;
        $p1->save();

        $res = $this->postJson(route('cart.sync'), [
            'items' => [
                ['product_id' => 1, 'quantity' => 1],
                ['product_id' => 7, 'quantity' => 1, 'options' => [999999 => ['name' => 'Fake', 'value' => 'Bad']]],
            ],
        ]);
        $res->assertStatus(200);
        $data = $res->json();
        $this->assertEquals(12, $data['subtotal']); // Fake option ignored, product 1 skipped
        $this->assertCount(2, $data['warnings']);

        // Admin-configured zero delivery rate remains 0 (not fallback 60)
        ShippingSetting::where('id', 2)->update(['value' => '0']);
        $this->postJson(route('cart.sync'), $this->syncSeedsAndHoneyPayload(2, 3));
        $zeroRateRes = $this->postJson(route('checkout.shipping-rate'), [
            'city_id'          => 'Dhaka',
            'country_id'       => 18,
            'shipping_method'  => 'zone',
            'shipping_zone_id' => 2,
        ]);
        $zeroRateRes->assertStatus(200)->assertJson([
            'charge'      => 0,
            'grand_total' => 1384,
        ]);
    }

    public function test_f_final_order_creation_matches_authoritative_calculation_and_deducts_stock(): void
    {
        $seedsBefore = Product::find(7)->quantity;
        $honeyBefore = Product::find(8)->quantity;

        // Ensure enough stock for test
        if ($seedsBefore < 2) {
            Product::where('id', 7)->update(['quantity' => 10]);
            $seedsBefore = 10;
        }
        if ($honeyBefore < 3) {
            Product::where('id', 8)->update(['quantity' => 10]);
            $honeyBefore = 10;
        }

        $this->postJson(route('cart.sync'), $this->syncSeedsAndHoneyPayload(2, 3))
            ->assertStatus(200)
            ->assertJson(['subtotal' => 1384]);

        $cod = PaymentMethod::active()->where('code', 'cod')->first() ?? PaymentMethod::active()->first();

        $orderRes = $this->post(route('checkout.post'), [
            'full_name'          => 'Test Customer',
            'email'              => 'test-checkout@example.com',
            'phone'              => '01700000000',
            'payment_country_id' => 18,
            'payment_city'       => 'Dhaka',
            'address_1'          => 'House 1, Road 2',
            'zip'                => '1200',
            'shippingMethod'     => 'zone',
            'shipping_zone_id'   => 2,
            'payment_method'     => $cod ? $cod->name : 'Cash On Delivery',
        ]);

        $orderRes->assertStatus(302);
        $order = Order::latest('id')->first();
        $this->assertNotNull($order);
        $this->assertEquals(1384.00, (float) $order->total);
        $this->assertEquals(20.00, (float) $order->shipping_charge);
        $this->assertEquals(0.00, (float) $order->discount);
        $this->assertEquals(1404.00, (float) $order->final_amount);
        $this->assertStringContainsString('Inside of Dhaka', $order->shipping_method);

        $items = OrderItem::where('order_id', $order->id)->get();
        $this->assertCount(2, $items);
        $this->assertEquals(1228.00, (float) $items->firstWhere('product_id', 7)->total_price);
        $this->assertEquals(156.00, (float) $items->firstWhere('product_id', 8)->total_price);

        $options = OrderOption::where('order_id', $order->id)->get();
        $this->assertCount(3, $options); // Color: Blue, Size: Small, Weight: 1kg

        $this->assertEquals($seedsBefore - 2, Product::find(7)->quantity);
        $this->assertEquals($honeyBefore - 3, Product::find(8)->quantity);
    }

    public function test_g_global_decimal_precision_end_to_end(): void
    {
        // 1. Centralized currency formatter
        $this->assertSame('৳1,000.00', format_taka(1000));
        $this->assertSame('৳1,000.50', format_taka(1000.5));
        $this->assertSame('৳1,000.99', format_taka(1000.99));
        $this->assertSame('৳1,001.00', format_taka(1000.999));
        $this->assertSame('৳1,234,567.89', format_taka(1234567.89));

        // 2. Decimal product prices, variation price, shipping (20.50), discount (10.25)
        Product::where('id', 7)->update(['price' => '1000.99', 'quantity' => 10]);
        Product::where('id', 8)->update(['price' => '50.25', 'quantity' => 10]);
        \App\Models\ProductOption::where('product_id', 7)->where('option_value_id', 2)->update(['price' => '10.75']);
        ShippingSetting::where('id', 2)->update(['value' => '20.50']);

        // Variation test: 1000.99 + 10.75 = 1011.74 * 2 = 2023.48
        $varSync = $this->postJson(route('cart.sync'), [
            'items' => [
                ['product_id' => 7, 'quantity' => 2, 'options' => [2 => ['name' => 'Color', 'value' => 'Blue']]],
            ],
        ]);
        $varSync->assertStatus(200)->assertJson(['subtotal' => 2023.48]);

        // Exact Phase 6 example: 1000.99 * 2 + 50.25 * 3 = 2152.73; + 20.50 - 10.25 = 2162.98
        $syncRes = $this->postJson(route('cart.sync'), [
            'items' => [
                ['product_id' => 7, 'quantity' => 2, 'options' => []],
                ['product_id' => 8, 'quantity' => 3, 'options' => []],
            ],
        ]);
        $syncRes->assertStatus(200)->assertJson(['subtotal' => 2152.73]);

        $coupon = Coupon::create([
            'name'          => 'Decimal Test Coupon',
            'code'          => 'DEC1025',
            'discount_on'   => 1,
            'discount_type' => 2, // Flat
            'discount'      => 10.25,
            'date_start'    => date('Y-m-d'),
            'date_end'      => date('Y-m-d', strtotime('+7 days')),
            'status'        => 1,
        ]);
        session()->put('applied_coupon', $coupon);

        $rateRes = $this->postJson(route('checkout.shipping-rate'), [
            'city_id'          => 'Dhaka',
            'country_id'       => 18,
            'shipping_method'  => 'zone',
            'shipping_zone_id' => 2,
        ]);
        $rateRes->assertStatus(200)->assertJson([
            'success'            => true,
            'subtotal'           => 2152.73,
            'charge'             => 20.5,
            'discount'           => 10.25,
            'grand_total'        => 2162.98,
            'formatted_subtotal' => '৳2,152.73',
            'formatted_charge'   => '৳20.50',
            'formatted_discount' => '৳10.25',
            'formatted_total'    => '৳2,162.98',
        ]);

        $cod = PaymentMethod::active()->where('code', 'cod')->first() ?? PaymentMethod::active()->first();
        $orderRes = $this->post(route('checkout.post'), [
            'full_name'          => 'Decimal Customer',
            'email'              => 'decimal-test@example.com',
            'phone'              => '01700000001',
            'payment_country_id' => 18,
            'payment_city'       => 'Dhaka',
            'address_1'          => 'House 2, Road 3',
            'zip'                => '1200',
            'shippingMethod'     => 'zone',
            'shipping_zone_id'   => 2,
            'payment_method'     => $cod ? $cod->name : 'Cash On Delivery',
        ]);
        $orderRes->assertStatus(302);

        $order = Order::latest('id')->first();
        $this->assertEquals(2152.73, (float) $order->total);
        $this->assertEquals(20.50, (float) $order->shipping_charge);
        $this->assertEquals(10.25, (float) $order->discount);
        $this->assertEquals(2162.98, (float) $order->final_amount);

        $items = OrderItem::where('order_id', $order->id)->get();
        $this->assertEquals(2001.98, (float) $items->firstWhere('product_id', 7)->total_price);
        $this->assertEquals(150.75, (float) $items->firstWhere('product_id', 8)->total_price);

        $confirmRes = $this->get(route('order.confirm', ['order_id' => $order->id]));
        $confirmRes->assertStatus(200)
            ->assertSee('৳2,152.73')
            ->assertSee('৳20.50')
            ->assertSee('-৳10.25')
            ->assertSee('৳2,162.98');
    }

    public function test_h_no_3000_threshold_preserves_product_and_offer_free_shipping(): void
    {
        $cod = PaymentMethod::active()->where('code', 'cod')->first() ?? PaymentMethod::active()->first();

        // 1. Subtotal 2,999.99 -> Normal configured shipping (20.00 Inside Dhaka)
        Product::where('id', 7)->update(['price' => '2999.99', 'quantity' => 10]);
        $this->postJson(route('cart.sync'), ['items' => [['product_id' => 7, 'quantity' => 1, 'options' => []]]])
            ->assertStatus(200)->assertJson(['subtotal' => 2999.99]);
        $this->postJson(route('checkout.shipping-rate'), ['city_id' => 'Dhaka', 'country_id' => 18, 'shipping_method' => 'zone', 'shipping_zone_id' => 2])
            ->assertStatus(200)->assertJson(['subtotal' => 2999.99, 'charge' => 20, 'grand_total' => 3019.99]);

        // 2. Subtotal 3,000.00 -> Normal configured shipping (20.00 Inside Dhaka)
        Product::where('id', 7)->update(['price' => '3000.00', 'quantity' => 10]);
        $this->postJson(route('cart.sync'), ['items' => [['product_id' => 7, 'quantity' => 1, 'options' => []]]])
            ->assertStatus(200)->assertJson(['subtotal' => 3000]);
        $this->postJson(route('checkout.shipping-rate'), ['city_id' => 'Dhaka', 'country_id' => 18, 'shipping_method' => 'zone', 'shipping_zone_id' => 2])
            ->assertStatus(200)->assertJson(['subtotal' => 3000, 'charge' => 20, 'grand_total' => 3020]);

        // 3. Subtotal 3,500.00 -> Normal configured shipping (20.00) & saved Order matches
        Product::where('id', 7)->update(['price' => '3500.00', 'quantity' => 10]);
        $this->postJson(route('cart.sync'), ['items' => [['product_id' => 7, 'quantity' => 1, 'options' => []]]])
            ->assertStatus(200)->assertJson(['subtotal' => 3500]);
        $this->postJson(route('checkout.shipping-rate'), ['city_id' => 'Dhaka', 'country_id' => 18, 'shipping_method' => 'zone', 'shipping_zone_id' => 2])
            ->assertStatus(200)->assertJson(['subtotal' => 3500, 'charge' => 20, 'grand_total' => 3520]);

        $this->post(route('checkout.post'), [
            'full_name' => 'No Threshold Customer', 'email' => 'nothreshold@example.com', 'phone' => '01700000002',
            'payment_country_id' => 18, 'payment_city' => 'Dhaka', 'address_1' => 'House 1', 'zip' => '1200',
            'shippingMethod' => 'zone', 'shipping_zone_id' => 2, 'payment_method' => $cod ? $cod->name : 'Cash On Delivery',
        ])->assertStatus(302);
        $order = Order::latest('id')->first();
        $this->assertEquals(3500.00, (float) $order->total);
        $this->assertEquals(20.00, (float) $order->shipping_charge);
        $this->assertEquals(3520.00, (float) $order->final_amount);

        // 4. Product-level free delivery -> Free shipping (0.00)
        \App\Models\ProductFreeDelivery::create(['product_id' => 7, 'sort_order' => 0]);
        $this->postJson(route('cart.sync'), ['items' => [['product_id' => 7, 'quantity' => 1, 'options' => []]]])
            ->assertStatus(200);
        $this->postJson(route('checkout.shipping-rate'), ['city_id' => 'Dhaka', 'country_id' => 18, 'shipping_method' => 'zone', 'shipping_zone_id' => 2])
            ->assertStatus(200)->assertJson(['subtotal' => 3500, 'charge' => 0, 'grand_total' => 3500]);
        \App\Models\ProductFreeDelivery::where('product_id', 7)->delete();

        // 5. Valid offer-based free shipping -> Free shipping discount (20.00)
        \Illuminate\Support\Facades\DB::table('offers')->insert([
            'name' => 'Active Free Ship Offer', 'key' => 'free_ship_test', 'description' => 'Free ship',
            'banner' => '', 'alt_name' => 'Free', 'slug' => 'active-free-ship-offer',
            'offer_type' => 1, 'offer_on' => 1, 'qty' => 1, 'on_amount' => 0,
            'discount_on' => 3, 'discount_percent' => 0, 'discount_amount' => 0, 'amount' => 0,
            'start_date' => date('Y-m-d H:i:s', strtotime('-1 day')),
            'expire_date' => date('Y-m-d H:i:s', strtotime('+7 days')),
            'created_at' => now(), 'updated_at' => now(),
        ]);
        $this->postJson(route('cart.sync'), ['items' => [['product_id' => 7, 'quantity' => 1, 'options' => []]]])
            ->assertStatus(200);
        $this->postJson(route('checkout.shipping-rate'), ['city_id' => 'Dhaka', 'country_id' => 18, 'shipping_method' => 'zone', 'shipping_zone_id' => 2])
            ->assertStatus(200)->assertJson(['subtotal' => 3500, 'charge' => 20, 'discount' => 20, 'grand_total' => 3500]);
    }
}
