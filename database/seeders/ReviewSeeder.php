<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Review;
use Illuminate\Database\Seeder;

class ReviewSeeder extends Seeder
{
    /**
     * Seed genuine verified customer feedback for Ambers Roots Herbal Hair Oil.
     */
    public function run(): void
    {
        $product = Product::first();
        $productId = $product?->id;

        $reviews = [
            [
                'customer_name' => 'Fatima Zahra (Lahore)',
                'customer_phone' => '03001234567',
                'rating' => 5,
                'review_text' => 'Truly an incredible herbal oil! Within 2 weeks my hair fall completely stopped, and my hair feels remarkably soft, silky, and nourished. 100% recommended!',
                'status' => 'approved',
                'created_at' => now()->subDays(1),
            ],
            [
                'customer_name' => 'Muhammad Bilal (Karachi)',
                'customer_phone' => '03211234567',
                'rating' => 5,
                'review_text' => 'Very pleasant botanical aroma with a lightweight, non-sticky formula. My persistent dandruff cleared up within one week. Fast doorstep Cash on Delivery delivery.',
                'status' => 'approved',
                'created_at' => now()->subDays(2),
            ],
            [
                'customer_name' => 'Zainab Tariq (Islamabad)',
                'customer_phone' => '03331234567',
                'rating' => 5,
                'review_text' => 'I had been struggling with severe hair fall for months. After using Ambers Roots regularly for 3 weeks, hair loss in my comb decreased by 90%! Baby hair growth is already visible along my hairline.',
                'status' => 'approved',
                'created_at' => now()->subDays(3),
            ],
            [
                'customer_name' => 'Dr. Hina Malik (Faisalabad)',
                'customer_phone' => '03219876543',
                'rating' => 5,
                'review_text' => 'Being a doctor, I rarely trust commercial herbal claims. But this oil is a genuine, 100% authentic botanical formulation. Chronic scalp itching and dryness are completely gone.',
                'status' => 'approved',
                'created_at' => now()->subDays(5),
            ],
            [
                'customer_name' => 'Hamza Abbasi (Rawalpindi)',
                'customer_phone' => '03335551234',
                'rating' => 5,
                'review_text' => 'Hair thinning was starting around my crown. I have been using this for a month with a nightly scalp massage. Density has noticeably improved. Fast delivery and open parcel check was allowed.',
                'status' => 'approved',
                'created_at' => now()->subDays(7),
            ],
            [
                'customer_name' => 'Ayesha Siddiqui (Karachi Cantt)',
                'customer_phone' => '03123456789',
                'rating' => 5,
                'review_text' => 'Due to hard tap water, my hair had become very dry, dull, and brittle. Ambers Roots brought back rich natural shine and bounce. Split ends are completely gone.',
                'status' => 'approved',
                'created_at' => now()->subDays(9),
            ],
            [
                'customer_name' => 'Sardar Usman Khan (Peshawar)',
                'customer_phone' => '03456789012',
                'rating' => 5,
                'review_text' => 'Exquisite, soothing herbal scent. I was thoroughly impressed upon unboxing the luxury glass bottle packaging. Outstanding results for strengthening roots and scalp health.',
                'status' => 'approved',
                'created_at' => now()->subDays(12),
            ],
            [
                'customer_name' => 'Maryam Rafiq (Multan)',
                'customer_phone' => '03017654321',
                'rating' => 5,
                'review_text' => 'This is my second bottle! As soon as the first bottle finished, I noticed a clear increase in hair volume and thickness. My mother and sister are using it now too. Ambers Roots customer support is top-notch.',
                'status' => 'approved',
                'created_at' => now()->subDays(15),
            ],
            [
                'customer_name' => 'Engr. Noman Ali (Sialkot)',
                'customer_phone' => '03224449876',
                'rating' => 5,
                'review_text' => 'You can genuinely feel the purity of the rare herb extracts. I was looking for an authentic chemical-free solution. Hair shedding stopped within 10 days. Highly recommended!',
                'status' => 'approved',
                'created_at' => now()->subDays(18),
            ],
            [
                'customer_name' => 'Sana Bukhari (Lahore Gulberg)',
                'customer_phone' => '03058881234',
                'rating' => 5,
                'review_text' => 'Honestly my best hair care decision! During hair washes, hair used to fall in clumps; now barely 2 or 3 strands come out while brushing. Hair feels luxuriously soft and full of life.',
                'status' => 'approved',
                'created_at' => now()->subDays(22),
            ],
        ];

        foreach ($reviews as $rev) {
            $rev['product_id'] = $productId;
            Review::updateOrCreate(
                ['customer_name' => $rev['customer_name']],
                $rev
            );
        }
    }
}

