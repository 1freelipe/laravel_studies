<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            [
                'name' => 'Parafuso',
                'description' => 'Parafuso 12',
                'price' => 12.50
            ],
            [
                'name' => 'Luva de Muay Thai',
                'description' => 'Utilizada pelo Diego Lopes',
                'price' => 399.90
            ],
            [
                'name' => 'Martelo',
                'description' => 'Do Thor',
                'price' => 2999.99,
            ],
            [
                'name' => 'Calcinha de renda',
                'description' => 'Da Mia Khalifa',
                'price' => 246.90
            ]
        ];

        DB::table('products')->insert($products);
    }
}
