<?php

namespace Database\Seeders;

use App\Models\ScrapCategory;
use Illuminate\Database\Seeder;

class ScrapCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Paper & Cardboard',
                'description' => 'Newspapers, books, magazines and cardboard boxes.',
                'is_active' => true,
            ],
            [
                'name' => 'Plastic',
                'description' => 'Plastic bottles, containers and packaging materials.',
                'is_active' => true,
            ],
            [
                'name' => 'Metal',
                'description' => 'Iron, aluminium, copper and other metal scraps.',
                'is_active' => true,
            ],
            [
                'name' => 'E-Waste',
                'description' => 'Old electronic devices and electronic accessories.',
                'is_active' => true,
            ],
            [
                'name' => 'Glass',
                'description' => 'Glass bottles, jars and recyclable glass materials.',
                'is_active' => true,
            ],
        ];

        foreach ($categories as $category) {
            ScrapCategory::firstOrCreate(
                ['name' => $category['name']],
                $category
            );
        }
    }
}