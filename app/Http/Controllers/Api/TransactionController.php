<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $query = Transaction::with(['user', 'customer', 'items.product'])
            ->orderBy('created_at', 'desc');

        if ($request->date) {
            $query->whereDate('created_at', $request->date);
        }

        if ($request->status) {
            $query->where('status', $request->status);
        }

        return response()->json($query->get());
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_id'        => 'nullable|exists:customers,id',
            'items'              => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.qty'        => 'required|integer|min:1',
            'discount'           => 'nullable|numeric|min:0',
            'tax'                => 'nullable|numeric|min:0',
            'paid_amount'        => 'required|numeric|min:0',
            'payment_method'     => 'required|in:cash,qris,card',
        ]);

        $user = $request->user();

        if (!$user) {
            return response()->json(['message' => 'Unauthenticated'], 401);
        }

        DB::beginTransaction();

        try {
            $subtotal  = 0.0;
            $itemsData = [];

            foreach ($request->items as $item) {
                $productId = (int) $item['product_id'];
                $qty       = (int) $item['qty'];

                $product = Product::where('id', $productId)->first();

                if (!$product) {
                    DB::rollBack();
                    return response()->json([
                        'message' => "Produk dengan id {$productId} tidak ditemukan",
                    ], 422);
                }

                if ((int) $product->stock < $qty) {
                    DB::rollBack();
                    return response()->json([
                        'message' => "Stok {$product->name} tidak mencukupi. Sisa stok: {$product->stock}",
                    ], 422);
                }

                $price        = (float) $product->price;
                $itemSubtotal = $price * $qty;
                $subtotal    += $itemSubtotal;

                $itemsData[] = [
                    'product_id' => $productId,
                    'qty'        => $qty,
                    'price'      => $price,
                    'subtotal'   => $itemSubtotal,
                ];
            }

            $discount = (float) ($request->discount ?? 0);
            $tax      = (float) ($request->tax ?? 0);
            $total    = $subtotal - $discount + $tax;

            if ($request->payment_method === 'cash' && (float) $request->paid_amount < $total) {
                DB::rollBack();
                return response()->json([
                    'message' => 'Uang bayar kurang dari total belanja',
                ], 422);
            }

            $changeAmount = max(0.0, (float) $request->paid_amount - $total);

            $invoiceNumber = 'INV-' . date('Ymd') . '-' . str_pad(
                Transaction::whereDate('created_at', today())->count() + 1,
                4,
                '0',
                STR_PAD_LEFT
            );

            $transaction = Transaction::create([
                'user_id'        => (int) $user->id,
                'customer_id'    => $request->customer_id ? (int) $request->customer_id : null,
                'invoice_number' => $invoiceNumber,
                'subtotal'       => $subtotal,
                'discount'       => $discount,
                'tax'            => $tax,
                'total'          => $total,
                'paid_amount'    => (float) $request->paid_amount,
                'change_amount'  => $changeAmount,
                'payment_method' => $request->payment_method,
                'status'         => 'completed',
            ]);

            foreach ($itemsData as $itemData) {
                $transaction->items()->create($itemData);
                Product::where('id', $itemData['product_id'])->decrement('stock', $itemData['qty']);
            }

            DB::commit();

            return response()->json([
                'message'     => 'Transaksi berhasil',
                'transaction' => $transaction->load(['user', 'customer', 'items.product']),
            ], 201);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Transaksi gagal: ' . $e->getMessage(),
                'file'    => $e->getFile(),
                'line'    => $e->getLine(),
            ], 500);
        }
    }

    public function show(Transaction $transaction)
    {
        return response()->json(
            $transaction->load(['user', 'customer', 'items.product'])
        );
    }

    public function destroy(Transaction $transaction)
    {
        if ($transaction->status === 'completed') {
            foreach ($transaction->items as $item) {
                Product::where('id', $item->product_id)->increment('stock', $item->qty);
            }
        }

        $transaction->update(['status' => 'cancelled']);

        return response()->json([
            'message' => 'Transaksi berhasil dibatalkan',
        ]);
    }
}
