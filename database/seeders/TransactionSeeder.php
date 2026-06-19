<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Transaction;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TransactionSeeder extends Seeder
{
    public function run(): void
    {
        $userIds    = [1, 2, 3];
        $methods    = ['cash', 'qris', 'card'];

        // Generate 30 transaksi di 7 hari terakhir
        for ($i = 0; $i < 30; $i++) {
            DB::beginTransaction();
            try {
                $date     = now()->subDays(rand(0, 7))->subHours(rand(0, 12));
                $userId   = $userIds[array_rand($userIds)];
                $method   = $methods[array_rand($methods)];

                // Ambil 1-4 produk random
                $products = Product::inRandomOrder()->limit(rand(1, 4))->get();

                $subtotal  = 0.0;
                $itemsData = [];

                foreach ($products as $product) {
                    $qty          = rand(1, 3);
                    $price        = (float) $product->price;
                    $itemSubtotal = $price * $qty;
                    $subtotal    += $itemSubtotal;

                    $itemsData[] = [
                        'product_id' => $product->id,
                        'qty'        => $qty,
                        'price'      => $price,
                        'subtotal'   => $itemSubtotal,
                    ];

                    // Kurangi stok
                    $product->decrement('stock', $qty);
                }

                $discount = rand(0, 1) ? rand(1, 3) * 1000 : 0;
                $total    = $subtotal - $discount;
                $paid     = $method === 'cash'
                    ? $total + (rand(0, 3) * 5000)
                    : $total;

                $invoiceNumber = 'INV-' . $date->format('Ymd') . '-' . str_pad($i + 1, 4, '0', STR_PAD_LEFT);

                $transaction = Transaction::create([
                    'user_id'        => $userId,
                    'customer_id'    => null,
                    'invoice_number' => $invoiceNumber,
                    'subtotal'       => $subtotal,
                    'discount'       => $discount,
                    'tax'            => 0,
                    'total'          => $total,
                    'paid_amount'    => $paid,
                    'change_amount'  => max(0, $paid - $total),
                    'payment_method' => $method,
                    'status'         => 'completed',
                    'created_at'     => $date,
                    'updated_at'     => $date,
                ]);

                foreach ($itemsData as $itemData) {
                    $transaction->items()->create($itemData);
                }

                DB::commit();
            } catch (\Exception $e) {
                DB::rollBack();
            }
        }
    }
}