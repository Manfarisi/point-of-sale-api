<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Makanan',
            'Minuman',
            'Snack',
            'Rokok',
            'Sembako',
            'Kebersihan',
            'Obat-obatan',
        ];

        foreach ($categories as $name) {
            Category::create(['name' => $name]);
        }
    }
}