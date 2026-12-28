<?php

namespace Database\Seeders;

use App\Models\ScrapCategory;
use Illuminate\Database\Seeder;

class RateSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment('local')) {
            return;
        }

        $rates = [
            'Paper & Cardboard' => 35.00,
            'Plastic' => 40.00,
            'Metal' => 140.00,
            'E-Waste' => 150.00,
            'Glass' => 10.00,
        ];

        foreach ($rates as $categoryName => $price) {
            $category = ScrapCategory::where(
                'name',
                $categoryName
            )->firstOrFail();

            if (! $category->rates()->exists()) {
                $category->rates()->create([
                    'price_per_kg' => $price,
                    'effective_date' => now()->toDateString(),
                    'is_active' => true,
                ]);
            }
        }
    }
}