<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            ['name'=>'iPhone 15','price'=>999.99,'category'=>'Electronics','image'=>'iphone.jpg'],
            ['name'=>'T-Shirt','price'=>19.99,'category'=>'Clothes','image'=>'tshirt.jpg'],
            ['name'=>'Laravel Book','price'=>39.99,'category'=>'Books','image'=>'laravel_book.jpg'],
            ['name'=>'Running Shoes','price'=>79.99,'category'=>'Shoes','image'=>'shoes.jpg'],
            ['name'=>'Football','price'=>29.99,'category'=>'Sports','image'=>'football.jpg'],
        ];

        foreach ($products as $p) {
            $category = Category::where('name', $p['category'])->first();
            Product::create([
                'name' => $p['name'],
                'price' => $p['price'],
                'image' => $p['image'],
                'category_id' => $category->id
            ]);
        }
    }
}
