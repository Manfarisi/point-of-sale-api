<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            // Makanan (category_id: 1)
            ['category_id' => 1, 'name' => 'Nasi Goreng',        'price' => 15000,  'stock' => 50],
            ['category_id' => 1, 'name' => 'Mie Goreng',         'price' => 12000,  'stock' => 50],
            ['category_id' => 1, 'name' => 'Ayam Goreng',        'price' => 18000,  'stock' => 30],
            ['category_id' => 1, 'name' => 'Indomie Goreng',     'price' => 4000,   'stock' => 100],
            ['category_id' => 1, 'name' => 'Indomie Kuah',       'price' => 4000,   'stock' => 100],

            // Minuman (category_id: 2)
            ['category_id' => 2, 'name' => 'Aqua 600ml',         'price' => 4000,   'stock' => 100],
            ['category_id' => 2, 'name' => 'Aqua 1500ml',        'price' => 7000,   'stock' => 60],
            ['category_id' => 2, 'name' => 'Teh Botol Sosro',    'price' => 6000,   'stock' => 80],
            ['category_id' => 2, 'name' => 'Coca Cola 330ml',    'price' => 8000,   'stock' => 60],
            ['category_id' => 2, 'name' => 'Kopi Kapal Api',     'price' => 3000,   'stock' => 120],
            ['category_id' => 2, 'name' => 'Good Day Cappuccino','price' => 4000,   'stock' => 100],

            // Snack (category_id: 3)
            ['category_id' => 3, 'name' => 'Chitato 68g',        'price' => 10000,  'stock' => 60],
            ['category_id' => 3, 'name' => 'Pringles Original',  'price' => 35000,  'stock' => 20],
            ['category_id' => 3, 'name' => 'Oreo Vanilla',       'price' => 8000,   'stock' => 50],
            ['category_id' => 3, 'name' => 'Wafer Tango',        'price' => 5000,   'stock' => 70],
            ['category_id' => 3, 'name' => 'Kacang Garuda',      'price' => 7000,   'stock' => 80],

            // Rokok (category_id: 4)
            ['category_id' => 4, 'name' => 'Gudang Garam Merah', 'price' => 23000,  'stock' => 40],
            ['category_id' => 4, 'name' => 'Sampoerna Mild',     'price' => 28000,  'stock' => 40],
            ['category_id' => 4, 'name' => 'Djarum Super',       'price' => 23000,  'stock' => 40],
            ['category_id' => 4, 'name' => 'Marlboro Red',       'price' => 35000,  'stock' => 30],

            // Sembako (category_id: 5)
            ['category_id' => 5, 'name' => 'Beras 5kg',          'price' => 65000,  'stock' => 30],
            ['category_id' => 5, 'name' => 'Gula Pasir 1kg',     'price' => 15000,  'stock' => 50],
            ['category_id' => 5, 'name' => 'Minyak Goreng 1L',   'price' => 18000,  'stock' => 40],
            ['category_id' => 5, 'name' => 'Tepung Terigu 1kg',  'price' => 12000,  'stock' => 40],
            ['category_id' => 5, 'name' => 'Telur 1kg',          'price' => 28000,  'stock' => 25],

            // Kebersihan (category_id: 6)
            ['category_id' => 6, 'name' => 'Sabun Lifebuoy',     'price' => 5000,   'stock' => 60],
            ['category_id' => 6, 'name' => 'Shampo Pantene',     'price' => 4000,   'stock' => 80],
            ['category_id' => 6, 'name' => 'Odol Pepsodent',     'price' => 8000,   'stock' => 50],
            ['category_id' => 6, 'name' => 'Rinso 800g',         'price' => 20000,  'stock' => 35],

            // Obat-obatan (category_id: 7)
            ['category_id' => 7, 'name' => 'Paracetamol 500mg',  'price' => 5000,   'stock' => 100],
            ['category_id' => 7, 'name' => 'Antangin Cair',      'price' => 8000,   'stock' => 60],
            ['category_id' => 7, 'name' => 'Tolak Angin',        'price' => 8000,   'stock' => 60],
            ['category_id' => 7, 'name' => 'Betadine 30ml',      'price' => 18000,  'stock' => 30],
        ];

        foreach ($products as $product) {
            Product::create([
                'category_id' => $product['category_id'],
                'name'        => $product['name'],
                'price'       => $product['price'],
                'stock'       => $product['stock'],
                'is_active'   => true,
            ]);
        }
    }
}