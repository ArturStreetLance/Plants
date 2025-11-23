<?php

namespace Database\Seeders;

use App\Models\PlantProtectionProduct;
use Illuminate\Database\Seeder;

class PlantProtectionProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            ['title' => 'Actara', 'dose' => 0.5],
            ['title' => 'Ridomil Gold', 'dose' => 1.0],
            ['title' => 'Topaz', 'dose' => 0.3],
            ['title' => 'Konfidor Maxi', 'dose' => null],
        ];

        foreach ($products as $product) {
            PlantProtectionProduct::create($product);
        }
    }
}
