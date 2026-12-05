<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class SubscriptionPlanSeeder extends Seeder
{
    /**
     * Safe to run more than once: plans that already exist (and any prices an admin
     * edited) are left untouched. Only columns that really exist are written, so it
     * also works on the older subscription_plans layout (price / currency).
     */
    public function run(): void
    {
        $plans = [
            [
                'name'              => 'Basic',
                'slug'              => 'basic',
                'description'       => 'Perfect for small institutions',
                'monthly_price'     => 50000,
                'quarterly_price'   => 135000,
                'semi_annual_price' => 270000,
                'annual_price'      => 540000,
                'max_users'         => 50,
                'max_books'         => 100,
                'features'          => ['analytics' => false, 'ai_assistant' => true, 'download_pdf' => true, 'max_books' => 100],
                'sort_order'        => 1,
            ],
            [
                'name'              => 'Premium',
                'slug'              => 'premium',
                'description'       => 'Ideal for growing institutions',
                'monthly_price'     => 100000,
                'quarterly_price'   => 270000,
                'semi_annual_price' => 540000,
                'annual_price'      => 1080000,
                'max_users'         => 200,
                'max_books'         => 500,
                'features'          => ['analytics' => true, 'ai_assistant' => true, 'download_pdf' => true, 'max_books' => 500],
                'sort_order'        => 2,
            ],
            [
                'name'              => 'Enterprise',
                'slug'              => 'enterprise',
                'description'       => 'Full featured for large institutions',
                'monthly_price'     => 200000,
                'quarterly_price'   => 540000,
                'semi_annual_price' => 1080000,
                'annual_price'      => 2160000,
                'max_users'         => null,
                'max_books'         => null,
                'features'          => ['analytics' => true, 'ai_assistant' => true, 'download_pdf' => true, 'multi_user' => true, 'unlimited_users' => true],
                'sort_order'        => 3,
            ],
        ];

        $columns = array_flip(Schema::getColumnListing('subscription_plans'));

        foreach ($plans as $plan) {
            if (DB::table('subscription_plans')->where('slug', $plan['slug'])->exists()) {
                continue;
            }

            $row = $plan + [
                'is_active'  => true,
                'price'      => $plan['monthly_price'], // legacy column, if it still exists
                'currency'   => 'TZS',                  // legacy column, if it still exists
                'created_at' => now(),
                'updated_at' => now(),
            ];
            $row['features'] = json_encode($plan['features']);

            DB::table('subscription_plans')->insert(array_intersect_key($row, $columns));
        }
    }
}
