<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('customer_testimonials', function (Blueprint $table) {
            $table->id();
            $table->string('name', 255);
            $table->string('designation', 255)->nullable();
            $table->unsignedTinyInteger('rating')->default(5);
            $table->text('quote');
            $table->string('avatar', 255)->nullable();
            $table->tinyInteger('status')->default(1)->comment('1: Active, 0: Inactive');
            $table->integer('sort_order')->default(0);
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();

            $table->index('status');
            $table->index('sort_order');
        });

        // Seed initial Portmanagro testimonials from the template
        DB::table('customer_testimonials')->insert([
            [
                'name' => 'Nusrat J.',
                'designation' => 'Khulna',
                'rating' => 5,
                'quote' => 'The forest honey tastes the way honey did when I was a child. Delivery was quick and the jar arrived safe.',
                'avatar' => null,
                'status' => 1,
                'sort_order' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Rafiq A.',
                'designation' => 'Dhaka',
                'rating' => 5,
                'quote' => 'Fresh almonds and cashews every time. We order monthly for the whole family.',
                'avatar' => null,
                'status' => 1,
                'sort_order' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Mitu S.',
                'designation' => 'Jessore',
                'rating' => 5,
                'quote' => 'Clean packaging, fair prices and honest products. Easy to reorder too.',
                'avatar' => null,
                'status' => 1,
                'sort_order' => 3,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('customer_testimonials');
    }
};
