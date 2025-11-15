<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\ProductImage;
use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = User::where('email', 'admin@tenuntimor.local')->first();
        $categories = Category::all();

        $products = [
            // Tenun Fabrics for Sale
            [
                'name' => 'Traditional Timorese Tais',
                'description' => 'Authentic handwoven Timorese tais fabric, traditionally used for ceremonies and special occasions. Made from natural cotton with traditional motifs.',
                'short_description' => 'Authentic handwoven Timorese tais fabric',
                'category_id' => $categories->where('slug', 'tenun-fabrics')->first()->id,
                'price' => 450000,
                'cost_price' => 250000,
                'is_rentable' => false,
                'status' => 'published',
                'meta' => [
                    'material' => '100% Cotton',
                    'origin' => 'Timor-Leste',
                    'dimensions' => '200cm x 100cm',
                    'weight' => '300g',
                    'care_instructions' => 'Hand wash or dry clean only',
                ],
                'variants' => [
                    ['attributes' => ['color' => 'Red/Black'], 'price_override' => null, 'stock' => 15, 'weight_gram' => 300],
                    ['attributes' => ['color' => 'Blue/White'], 'price_override' => null, 'stock' => 12, 'weight_gram' => 300],
                    ['attributes' => ['color' => 'Green/Yellow'], 'price_override' => null, 'stock' => 8, 'weight_gram' => 300],
                ],
            ],
            [
                'name' => 'Premium Tenun Timor Silk Blend',
                'description' => 'Luxurious silk-cotton blend fabric with intricate traditional patterns. Perfect for high-end fashion and special occasions.',
                'short_description' => 'Luxurious silk-cotton blend fabric',
                'category_id' => $categories->where('slug', 'tenun-fabrics')->first()->id,
                'price' => 750000,
                'cost_price' => 450000,
                'is_rentable' => false,
                'status' => 'published',
                'meta' => [
                    'material' => '70% Cotton, 30% Silk',
                    'origin' => 'Timor-Leste',
                    'dimensions' => '250cm x 120cm',
                    'weight' => '280g',
                    'care_instructions' => 'Dry clean recommended',
                ],
                'variants' => [
                    ['attributes' => ['color' => 'Gold/Navy'], 'price_override' => null, 'stock' => 5, 'weight_gram' => 280],
                    ['attributes' => ['color' => 'Silver/Black'], 'price_override' => null, 'stock' => 7, 'weight_gram' => 280],
                ],
            ],
            // Rental Fabrics
            [
                'name' => 'Ceremonial Tais Rental',
                'description' => 'Traditional ceremonial tais available for rent. Perfect for cultural events, weddings, and special ceremonies.',
                'short_description' => 'Traditional ceremonial tais for rent',
                'category_id' => $categories->where('slug', 'rental-fabrics')->first()->id,
                'price' => 0,
                'cost_price' => 200000,
                'is_rentable' => true,
                'rent_price' => 150000,
                'rent_deposit' => 500000,
                'status' => 'published',
                'meta' => [
                    'material' => '100% Cotton',
                    'origin' => 'Timor-Leste',
                    'dimensions' => '300cm x 150cm',
                    'weight' => '450g',
                    'rental_period' => '1-7 days',
                    'care_instructions' => 'Return cleaned and undamaged',
                ],
                'variants' => [
                    ['attributes' => ['color' => 'Traditional Red'], 'price_override' => null, 'stock' => 3, 'weight_gram' => 450],
                    ['attributes' => ['color' => 'Royal Blue'], 'price_override' => null, 'stock' => 2, 'weight_gram' => 450],
                ],
            ],
            [
                'name' => 'Wedding Tenun Set Rental',
                'description' => 'Complete wedding tenun set including bride and groom traditional fabrics. Available for 3-day rental period.',
                'short_description' => 'Complete wedding tenun set for rent',
                'category_id' => $categories->where('slug', 'rental-fabrics')->first()->id,
                'price' => 0,
                'cost_price' => 800000,
                'is_rentable' => true,
                'rent_price' => 500000,
                'rent_deposit' => 1500000,
                'status' => 'published',
                'meta' => [
                    'material' => 'Premium Cotton Blend',
                    'origin' => 'Timor-Leste',
                    'set_includes' => 'Bride fabric, Groom fabric, Matching accessories',
                    'rental_period' => '3 days',
                    'care_instructions' => 'Professional cleaning included',
                ],
                'variants' => [
                    ['attributes' => ['size' => 'Standard Set'], 'price_override' => null, 'stock' => 2, 'weight_gram' => 800],
                ],
            ],
            // Modern Clothing
            [
                'name' => 'Tenun Modern Dress',
                'description' => 'Contemporary dress design incorporating traditional Timorese tenun patterns. Perfect blend of tradition and modern fashion.',
                'short_description' => 'Modern dress with traditional tenun patterns',
                'category_id' => $categories->where('slug', 'modern-clothing')->first()->id,
                'price' => 850000,
                'cost_price' => 450000,
                'is_rentable' => false,
                'status' => 'published',
                'meta' => [
                    'material' => 'Cotton Tenun Fabric',
                    'origin' => 'Timor-Leste',
                    'style' => 'Modern Contemporary',
                    'care_instructions' => 'Hand wash or dry clean',
                ],
                'variants' => [
                    ['attributes' => ['size' => 'S'], 'price_override' => null, 'stock' => 4, 'weight_gram' => 250],
                    ['attributes' => ['size' => 'M'], 'price_override' => null, 'stock' => 6, 'weight_gram' => 260],
                    ['attributes' => ['size' => 'L'], 'price_override' => null, 'stock' => 5, 'weight_gram' => 270],
                    ['attributes' => ['size' => 'XL'], 'price_override' => null, 'stock' => 3, 'weight_gram' => 280],
                ],
            ],
            [
                'name' => 'Tenun Business Shirt',
                'description' => 'Professional business shirt made with traditional tenun fabric accents. Perfect for business casual wear with cultural pride.',
                'short_description' => 'Business shirt with tenun fabric accents',
                'category_id' => $categories->where('slug', 'modern-clothing')->first()->id,
                'price' => 650000,
                'cost_price' => 350000,
                'is_rentable' => false,
                'status' => 'published',
                'meta' => [
                    'material' => 'Cotton with Tenun Accents',
                    'origin' => 'Timor-Leste',
                    'style' => 'Business Casual',
                    'care_instructions' => 'Machine wash cold, hang dry',
                ],
                'variants' => [
                    ['attributes' => ['size' => 'M'], 'price_override' => null, 'stock' => 8, 'weight_gram' => 200],
                    ['attributes' => ['size' => 'L'], 'price_override' => null, 'stock' => 10, 'weight_gram' => 210],
                    ['attributes' => ['size' => 'XL'], 'price_override' => null, 'stock' => 7, 'weight_gram' => 220],
                ],
            ],
            // Accessories
            [
                'name' => 'Tenun Handbag',
                'description' => 'Handcrafted handbag made from authentic Timorese tenun fabric. Features traditional patterns and modern functionality.',
                'short_description' => 'Handcrafted tenun fabric handbag',
                'category_id' => $categories->where('slug', 'accessories')->first()->id,
                'price' => 380000,
                'cost_price' => 200000,
                'is_rentable' => false,
                'status' => 'published',
                'meta' => [
                    'material' => 'Tenun Fabric with Leather Trim',
                    'origin' => 'Timor-Leste',
                    'dimensions' => '30cm x 25cm x 10cm',
                    'care_instructions' => 'Spot clean only',
                ],
                'variants' => [
                    ['attributes' => ['color' => 'Red Pattern'], 'price_override' => null, 'stock' => 6, 'weight_gram' => 150],
                    ['attributes' => ['color' => 'Blue Pattern'], 'price_override' => null, 'stock' => 8, 'weight_gram' => 150],
                ],
            ],
            [
                'name' => 'Tenun Scarf',
                'description' => 'Elegant scarf made from soft tenun fabric. Perfect accessory to complement any outfit with traditional Timorese patterns.',
                'short_description' => 'Elegant tenun fabric scarf',
                'category_id' => $categories->where('slug', 'accessories')->first()->id,
                'price' => 280000,
                'cost_price' => 150000,
                'is_rentable' => false,
                'status' => 'published',
                'meta' => [
                    'material' => '100% Cotton Tenun',
                    'origin' => 'Timor-Leste',
                    'dimensions' => '180cm x 40cm',
                    'care_instructions' => 'Hand wash or dry clean',
                ],
                'variants' => [
                    ['attributes' => ['color' => 'Multi-color'], 'price_override' => null, 'stock' => 12, 'weight_gram' => 80],
                ],
            ],
        ];

        foreach ($products as $productData) {
            // Extract variants before creating product
            $variants = $productData['variants'];
            unset($productData['variants']);
            
            $product = Product::create(array_merge($productData, [
                'slug' => Str::slug($productData['name']),
                'created_by' => $admin->id,
            ]));

            // Create variants
            foreach ($variants as $variantData) {
                ProductVariant::create(array_merge($variantData, [
                    'product_id' => $product->id,
                    'sku' => strtoupper(Str::random(8)),
                ]));
            }

            // Create default image
            ProductImage::create([
                'product_id' => $product->id,
                'path' => '/images/products/' . Str::slug($productData['name']) . '.jpg',
                'alt' => $productData['name'],
                'position' => 0,
            ]);
        }
    }
}