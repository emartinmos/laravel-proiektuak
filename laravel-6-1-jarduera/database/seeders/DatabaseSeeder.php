<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\Review;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        Review::truncate();
        Product::truncate();
        Category::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $categoriesData = ['Electrónica', 'Ropa', 'Hogar', 'Deportes', 'Juguetes'];
        $categories = [];

        foreach ($categoriesData as $catName) {
            $categories[] = Category::create(['name' => $catName]);
        }

        $products = [];
        $adjectives = ['Increíble', 'Barato', 'Duradero', 'Premium', 'Básico'];
        $nouns = ['Cosa', 'Artefacto', 'Herramienta', 'Dispositivo', 'Pack'];

        for ($i = 0; $i < 20; $i++) {
            $randomCat = $categories[array_rand($categories)];
            $name = $adjectives[array_rand($adjectives)].' '.$nouns[array_rand($nouns)].' '.($i + 1);

            $products[] = Product::create([
                'name' => $name,
                'description' => 'Esta es una descripción generada automáticamente para el producto '.$name,
                'price' => rand(1000, 50000) / 100,
                'stock' => rand(0, 100),
                'category_id' => $randomCat->id,
            ]);
        }

        for ($i = 0; $i < 50; $i++) {
            $randomProduct = $products[array_rand($products)];

            Review::create([
                'product_id' => $randomProduct->id,
                'reviewer_name' => 'Usuario #'.($i + 1),
                'rating' => rand(1, 5),
                'comment' => 'Comentario aleatorio #'.($i + 1).'. Me pareció un producto '.($i % 2 == 0 ? 'bueno' : 'regular').'.',
            ]);
        }
    }
}
