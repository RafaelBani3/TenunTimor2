<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Tenun Fabrics',
                'slug' => 'tenun-fabrics',
                'meta' => [
                    'description' => 'Traditional handwoven Timorese fabrics',
                    'image' => '/images/categories/tenun-fabrics.jpg',
                ],
            ],
            [
                'name' => 'Rental Fabrics',
                'slug' => 'rental-fabrics',
                'meta' => [
                    'description' => 'Traditional fabrics available for rent',
                    'image' => '/images/categories/rental-fabrics.jpg',
                ],
            ],
            [
                'name' => 'Modern Clothing',
                'slug' => 'modern-clothing',
                'meta' => [
                    'description' => 'Contemporary clothing made with Tenun fabric',
                    'image' => '/images/categories/modern-clothing.jpg',
                ],
            ],
            [
                'name' => 'Accessories',
                'slug' => 'accessories',
                'parent_id' => null,
                'meta' => [
                    'description' => 'Accessories made from Tenun fabric',
                    'image' => '/images/categories/accessories.jpg',
                ],
            ],
        ];

        foreach ($categories as $category) {
            Category::create([
                'name' => $category['name'],
                'slug' => $category['slug'],
                'meta' => json_encode($category['meta']),
            ]);
        }
    }
}