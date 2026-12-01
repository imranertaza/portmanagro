<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Newsletter;
use App\Models\Setting;
use App\Mail\ContactMessageMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class StorefrontController extends Controller
{
    /**
     * Display storefront homepage.
     */
    public function index()
    {
        $heroSlides = \App\Models\Slider::getByPlacement('banner_section');

        // Batch resolve and cache all homepage product sections in a single consolidated operation
        $homeProductSections = Cache::remember(Product::HOME_SECTIONS_CACHE_KEY, 3600, function () {
            $bestSellingSection = getSection('home_best_selling') ?? (getSection('best_selling') ?? []);
            $newArrivalSection = getSection('home_new_arrival') ?? (getSection('new_arrival') ?? []);
            $customerFavoritesSection = getSection('home_customer_favorites') ?? (getSection('customer_favorites') ?? (getSection('home_customer_fav') ?? []));
            $livingHeroSection = getSection('home_living_hero') ?? (getSection('living_hero') ?? []);

            $bestSellingIds = is_array($bestSellingSection['product_ids'] ?? null) ? $bestSellingSection['product_ids'] : [];
            $newArrivalIds = is_array($newArrivalSection['product_ids'] ?? null) ? $newArrivalSection['product_ids'] : [];
            $favIds = is_array($customerFavoritesSection['product_ids'] ?? null) ? $customerFavoritesSection['product_ids'] : [];
            $livingId = $livingHeroSection['product_id'] ?? null;

            // Collect all unique product IDs configured across all 4 sections
            $allConfiguredIds = array_values(array_filter(array_unique(array_merge(
                $bestSellingIds,
                $newArrivalIds,
                $favIds,
                $livingId ? [$livingId] : []
            ))));

            $relations = [
                'categories',
                'images',
                'special',
                'freeDelivery',
                'description:id,product_id,description',
                'productLanding:id,product_id,status'
            ];

            // 1. Single batch query for all explicitly configured products across all sections
            $loadedProducts = !empty($allConfiguredIds)
                ? Product::with($relations)->whereIn('id', $allConfiguredIds)->where('status', 1)->get()->keyBy('id')
                : collect();

            // 2. Map Best Selling products (or fallback to latest belonging to active categories)
            $bestSellingProducts = collect($bestSellingIds)->map(fn($id) => $loadedProducts->get($id))->filter()->values();
            if ($bestSellingProducts->isEmpty()) {
                $bestSellingProducts = Product::with($relations)->active()->whereHas('categories', fn($q) => $q->active())->orderBy('sort_order', 'asc')->latest('id')->take(8)->get();
            }

            // 3. Map New Arrival products (or fallback to latest)
            $newArrivalProducts = collect($newArrivalIds)->map(fn($id) => $loadedProducts->get($id))->filter()->values();
            if ($newArrivalProducts->isEmpty()) {
                $newArrivalProducts = Product::with($relations)->where('status', 1)->latest('id')->take(3)->get();
            }

            // 4. Map Customer Favorites products (or fallback to offset latest)
            $customerFavoritesProducts = collect($favIds)->map(fn($id) => $loadedProducts->get($id))->filter()->values();
            if ($customerFavoritesProducts->isEmpty()) {
                $customerFavoritesProducts = Product::with($relations)->where('status', 1)->skip(3)->take(3)->get();
            }

            // 5. Map Living Hero product (or fallback to latest bottom featured)
            $livingProduct = $livingId ? $loadedProducts->get($livingId) : null;
            if (!$livingProduct) {
                $livingProduct = Product::where('status', 1)->with($relations)->latest('id')->first();
            }

            return [
                'bestSellingProducts'       => $bestSellingProducts,
                'newArrivalProducts'        => $newArrivalProducts,
                'customerFavoritesProducts' => $customerFavoritesProducts,
                'livingProduct'             => $livingProduct,
                'bottomFeaturedProduct'     => $livingProduct,
            ];
        });

        $customerTestimonials = \App\Models\CustomerTestimonial::active()->orderBy('sort_order', 'asc')->latest('id')->get();

        return \theme_view('home', array_merge([
            'heroSlides' => $heroSlides,
            'customerTestimonials' => $customerTestimonials,
            'testimonials' => $customerTestimonials,
        ], $homeProductSections));
    }

    public function categories(Request $request)
    {
        $categories = Cache::remember('catalog_parent_categories_tree', 3600, function () {
            return \App\Models\ProductCategory::active()
                ->whereNull('parent_id')
                ->with([
                    'icon',
                    'children' => function ($q) {
                        $q->active();
                    },
                    'featuredTopProducts.images',
                    'featuredBottomProducts.images'
                ])->get();
        });

        return \theme_view('products.category.index', compact('categories'));
    }

    /**
     * Display solutions page.
     */
    public function solutions()
    {
        return \theme_view('solutions');
    }

    /**
     * Display about page.
     */
    public function about()
    {
        $aboutAds = Cache::remember('storefront_about_ads_v1', 3600, function () {
            return \App\Models\Slider::getByPlacement('about_us');
        });
        $aboutPage = \App\Models\Page::find(1) ?: \App\Models\Page::where('slug', 'about-us')->first();

        return \theme_view('about-portman', compact('aboutPage', 'aboutAds'));
    }

    /**
     * Display docs page.
     */
    public function docs()
    {
        return \theme_view('docs');
    }

    /**
     * Display contact page.
     */
    public function contact()
    {
        return \theme_view('about');
    }

    /**
     * Handle storefront newsletter subscription with rate limiting & anti-spam security.
     */
    public function subscribeNewsletter(Request $request)
    {
        // 1. Rate Limiting: Max 5 attempts per minute per IP
        $throttleKey = 'newsletter:' . $request->ip();
        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            return response()->json([
                'success' => false,
                'message' => "Too many subscription attempts. Please try again in {$seconds} seconds.",
            ], 429);
        }

        // 2. Honeypot check for bots
        if (!empty($request->input('b_extra_field'))) {
            return response()->json([
                'success' => true,
                'message' => 'Thank you for subscribing to our newsletter!',
            ]);
        }

        // 3. Strict Validation
        $validator = Validator::make($request->all(), [
            'email' => 'required|string|email:filter|max:150',
        ], [
            'email.required' => 'Please provide your email address.',
            'email.email'    => 'Please enter a valid email address.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first('email'),
            ], 422);
        }

        RateLimiter::hit($throttleKey, 60);

        // 4. Sanitize
        $email = Str::lower(strip_tags(trim($request->email)));

        // 5. Existing subscription check
        $existing = Newsletter::where('email', $email)->first();
        if ($existing) {
            if ($existing->status == 0) {
                $existing->update(['status' => 1]);
                return response()->json([
                    'success' => true,
                    'message' => 'Thank you! Your newsletter subscription has been reactivated.',
                ]);
            }

            return response()->json([
                'success' => true,
                'message' => 'You are already subscribed to our newsletter.',
            ]);
        }

        // 6. Secure Database Insertion
        $customerId = auth('customer')->id() ?? null;

        Newsletter::create([
            'email'       => $email,
            'status'      => 1,
            'customer_id' => $customerId,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Thank you for subscribing to our newsletter!',
        ]);
    }

    /**
     * Handle contact form submission on /contact.
     *
     * Validates input, applies rate limiting and honeypot protection,
     * dynamically reads destination email from General Settings,
     * and sends email via Laravel Mail/Mailable.
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse|\Illuminate\Http\RedirectResponse
     */
    public function contactSubmit(Request $request)
    {
        // 1. Rate Limiting: Max 5 attempts per minute per IP
        $throttleKey = 'contact_form:' . $request->ip();
        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            $msg = "Too many messages sent. Please wait {$seconds} seconds before trying again.";
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json(['success' => false, 'message' => $msg], 429);
            }
            return back()->with('error', $msg)->withInput();
        }

        RateLimiter::hit($throttleKey, 60);

        // 2. Anti-spam Honeypot Check
        if (!empty($request->input('b_extra_field'))) {
            // Silently succeed to trick automated spam bots
            $msg = 'Thank you for contacting us! We will get back to you shortly.';
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json(['success' => true, 'message' => $msg]);
            }
            return back()->with('success', $msg);
        }

        // Support both 'message' and 'description'
        $rawMessage = $request->input('message') ?? $request->input('description');
        $request->merge(['message' => $rawMessage]);

        $useRecaptcha = filter_var(config('services.use_recaptcha', false), FILTER_VALIDATE_BOOLEAN);
        $siteKey = trim((string) (config('services.sitekey') ?: config('captcha.sitekey', '')));
        $secretKey = trim((string) (config('services.secret') ?: config('captcha.secret', '')));

        // 3. Server-side validation
        $rules = [
            'name'    => 'required|string|max:150',
            'email'   => 'required|string|email:filter|max:150',
            'phone'   => 'nullable|string|max:50',
            'subject' => 'required|string|max:200',
            'message' => 'required|string|max:3000',
        ];
        $messages = [
            'name.required'    => 'Please enter your name.',
            'email.required'   => 'Please provide your email address.',
            'email.email'      => 'Please enter a valid email address.',
            'subject.required' => 'Please enter a subject.',
            'message.required' => 'Please write your message.',
        ];

        if ($useRecaptcha) {
            $rules['g-recaptcha-response'] = 'required|string';
            $messages['g-recaptcha-response.required'] = 'Please complete the reCAPTCHA verification.';
            $messages['g-recaptcha-response.string'] = 'Invalid reCAPTCHA token format.';
        }

        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => $validator->errors()->first(),
                    'errors'  => $validator->errors(),
                ], 422);
            }
            return back()->withErrors($validator)->withInput();
        }

        // 3b. Verify Google reCAPTCHA token server-side using configured Secret Key
        if ($useRecaptcha) {
            if ($secretKey === '') {
                Log::error('Contact Form: Google reCAPTCHA is enabled, but NOCAPTCHA_SECRET is missing.');
                $recaptchaMsg = 'Security verification is currently unavailable. Please try again later.';
                if ($request->expectsJson() || $request->ajax()) {
                    return response()->json([
                        'success' => false,
                        'message' => $recaptchaMsg,
                        'errors'  => ['g-recaptcha-response' => [$recaptchaMsg]],
                    ], 422);
                }
                return back()->withErrors(['g-recaptcha-response' => $recaptchaMsg])->withInput();
            }

            $recaptchaVerified = false;
            try {
                $captchaInstance = app('captcha');
                if (
                    !($captchaInstance instanceof \Mockery\MockInterface)
                    && config('captcha.secret') !== $secretKey
                ) {
                    $captchaInstance = new \Anhskohbo\NoCaptcha\NoCaptcha(
                        $secretKey,
                        $siteKey,
                        config('captcha.options', ['timeout' => 30])
                    );
                }
                $recaptchaVerified = (bool) $captchaInstance->verifyResponse(
                    (string) $request->input('g-recaptcha-response'),
                    $request->ip()
                );
            } catch (\Throwable $e) {
                Log::error('Contact Form: reCAPTCHA verification request failed.', [
                    'ip'    => $request->ip(),
                    'error' => $e->getMessage(),
                ]);
                $recaptchaVerified = false;
            }

            if (!$recaptchaVerified) {
                $recaptchaMsg = 'reCAPTCHA verification failed or expired. Please try again.';
                if ($request->expectsJson() || $request->ajax()) {
                    return response()->json([
                        'success' => false,
                        'message' => $recaptchaMsg,
                        'errors'  => ['g-recaptcha-response' => [$recaptchaMsg]],
                    ], 422);
                }
                return back()->withErrors(['g-recaptcha-response' => $recaptchaMsg])->withInput();
            }
        }

        // 4. Sanitize data
        $contactData = [
            'name'         => strip_tags(trim($request->input('name'))),
            'email'        => Str::lower(strip_tags(trim($request->input('email')))),
            'phone'        => strip_tags(trim($request->input('phone', ''))),
            'subject'      => strip_tags(trim($request->input('subject'))),
            'message'      => strip_tags(trim($request->input('message'))),
            'submitted_at' => now()->format('d M Y, h:i A'),
            'ip'           => $request->ip(),
        ];

        // 5. Read recipient dynamically from General Settings
        // In General Settings: 'mail_address' is Receive Mail Address, 'email' is General Store Email
        $recipient = Setting::get('mail_address') ?: (Setting::get('email') ?: config('mail.from.address'));

        if (empty($recipient) || !filter_var($recipient, FILTER_VALIDATE_EMAIL)) {
            Log::error('Contact Form: No valid recipient email configured in General Settings.', [
                'mail_address' => Setting::get('mail_address'),
                'email'        => Setting::get('email'),
            ]);
            $errorMsg = 'Store contact email is not configured. Please try again later or contact us directly.';
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json(['success' => false, 'message' => $errorMsg], 500);
            }
            return back()->with('error', $errorMsg)->withInput();
        }

        // 6. Send email using Mailable
        try {
            Mail::to($recipient)->send(new ContactMessageMail($contactData));
            $successMsg = 'Thank you for reaching out! Your message has been sent successfully. We will reply within one working day.';

            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => $successMsg,
                ]);
            }

            return back()->with('success', $successMsg);
        } catch (\Throwable $e) {
            Log::error('Contact Form: Failed to send contact email.', [
                'recipient' => $recipient,
                'error'     => $e->getMessage(),
            ]);

            $failMsg = 'Sorry, we encountered an issue sending your message. Please try again later.';
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => $failMsg,
                ], 500);
            }

            return back()->with('error', $failMsg)->withInput();
        }
    }
}
