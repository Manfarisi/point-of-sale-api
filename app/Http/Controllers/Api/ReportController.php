<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function summary()
    {
        $today = today();

        $todayRevenue =  Transaction::whereDate('created_at', $today)
            ->where('status', 'completed')
            ->sum('total');

        $todayTransactions = Transaction::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->where('status', 'completed')
            ->sum('total');

        $monthRevenue = Transaction::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->where('status', 'completed')
            ->sum('total');

        $totalProducts = Product::where('is_active', true)->count();

        $lowStockProducts = Product::where('is_active', true)
            ->where('stock', '<=', 5)
            ->count();

        return response()->json([
            'today_revenue' => (float) $todayRevenue,
            'today_transaction' => $todayTransactions,
            'month_revenue' => (float) $monthRevenue,
            'total_products' => $totalProducts,
            'low_stock_products' => $lowStockProducts,
        ]);
    }

    // grafik penjualan 7 hari terakhir
    public function salesChart()
    {
        $data = Transaction::select(
            DB::raw('DATE(created_at) as date'),
            DB::raw('sum(total) as revenue'),
            DB::raw('COUNT(*) as transaction'),
        )
            ->where('status', 'completed')
            ->where('created_at', '>=', now()->subDays(7))
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        return response()->json($data);
    }

    // produk terlaris
    public function topProducts()
    {
        $data = DB::table('transaction_items')
            ->join('products', 'transaction_items.product_id', '=', 'products.id')
            ->join('transactions', 'transaction_items.transaction_id', '=', 'transactions.id')
            ->select(
                'products.id',
                'products.name',
                DB::raw('SUM(transaction_items.qty) as total_qty'),
                DB::raw('SUM(transaction_items.subtotal) as total_revenue')
            )
            ->where('transactions.status', 'completed')
            ->groupBy('products.id', 'products.name')
            ->orderByDesc('total_qty')
            ->limit(10)
            ->get();

        return response()->json($data);
    }

    public function transactions(Request $request)
    {
        $request->validate([
            'start_date' => 'required|date',
            'end_date'   => 'required|date|after_or_equal:start_date',
        ]);

        $transactions = Transaction::with(['user', 'items.product'])
            ->where('status', 'completed')
            ->whereBetween('created_at', [
                $request->start_date . ' 00:00:00',
                $request->end_date   . ' 23:59:59',
            ])
            ->orderBy('created_at', 'desc')
            ->get();

        $totalRevenue = $transactions->sum('total');

        return response()->json([
            'transactions'  => $transactions,
            'total_revenue' => (float) $totalRevenue,
            'total_count'   => $transactions->count(),
        ]);
    }
}
