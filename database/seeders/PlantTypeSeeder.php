<?php

namespace Database\Seeders;

use App\Models\PlantType;
use Illuminate\Database\Seeder;

class PlantTypeSeeder extends Seeder
{
    public function run(): void
    {
        $types = [
            'fruit plants',
            'coniferous plants',
            'ornamental plants',
        ];

        foreach ($types as $type) {
            PlantType::create([
                'title' => $type,
            ]);
        }
    }
}
