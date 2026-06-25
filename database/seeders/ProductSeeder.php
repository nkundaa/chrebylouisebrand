<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = require base_path('data/products.php');

        foreach ($products as $data) {
            Product::create($data);
        }
    }
}
