<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        Product::insert([
            [
                'name'  => 'Bibit Padi IR 64',
                'type'  => 'FS', 
                'price' => 55000,
                'stock' => 100,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name'  => 'Bibit Padi Ciherang',
                'type'  => 'FS',
                'price' => 60000,
                'stock' => 80,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name'  => 'Bibit Padi Pandan Wangi',
                'type'  => 'SS',
                'price' => 75000,
                'stock' => 50,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name'  => 'Bibit Padi Hibrida H32',
                'type'  => 'SS',
                'price' => 90000,
                'stock' => 40,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
