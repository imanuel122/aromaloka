<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\ProductVariant;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /** Stok varian yang dianggap menipis. */
    private const LOW_STOCK = 10;

    public function index()
    {
        $paid = [
            Order::STATUS_PAID,
            Order::STATUS_PROCESSING,
            Order::STATUS_SHIPPED,
            Order::STATUS_COMPLETED,
        ];

        $todayStart = now()->startOfDay();
        $monthStart = now()->startOfMonth();

        $stats = [
            'to_process' => Order::where('status', Order::STATUS_PAID)->count(),
            'pending' => Order::where('status', Order::STATUS_PENDING)->count(),
            'orders_today' => Order::where('created_at', '>=', $todayStart)->count(),
            'revenue_today' => (int) Order::whereIn('status', $paid)->where('paid_at', '>=', $todayStart)->sum('grand_total'),
            'orders_month' => Order::whereIn('status', $paid)->where('paid_at', '>=', $monthStart)->count(),
            'revenue_month' => (int) Order::whereIn('status', $paid)->where('paid_at', '>=', $monthStart)->sum('grand_total'),
        ];

        // Pendapatan 7 hari terakhir (termasuk hari ini), dihitung dari waktu dibayar
        $byDay = Order::whereIn('status', $paid)
            ->where('paid_at', '>=', now()->subDays(6)->startOfDay())
            ->get(['paid_at', 'grand_total'])
            ->groupBy(fn($order) => $order->paid_at->format('Y-m-d'))
            ->map(fn($group) => (int) $group->sum('grand_total'));

        $chart = collect(range(6, 0))->map(function ($daysAgo) use ($byDay) {
            $date = now()->subDays($daysAgo)->locale('id');

            return [
                'label' => $date->translatedFormat('D'),
                'full' => $date->translatedFormat('l, j F'),
                'total' => (int) ($byDay[$date->format('Y-m-d')] ?? 0),
            ];
        });

        $lowStock = ProductVariant::with('product')
            ->where('is_active', true)
            ->whereHas('product', fn($q) => $q->where('is_active', true))
            ->where('stock', '<=', self::LOW_STOCK)
            ->orderBy('stock')
            ->limit(8)
            ->get();

        $topProducts = DB::table('order_items as oi')
            ->join('orders as o', 'o.id', '=', 'oi.order_id')
            ->join('product_variants as pv', 'pv.id', '=', 'oi.product_variant_id')
            ->join('products as p', 'p.id', '=', 'pv.product_id')
            ->whereIn('o.status', $paid)
            ->groupBy('p.id', 'p.name')
            ->orderByDesc('sold')
            ->limit(5)
            ->get(['p.id', 'p.name', DB::raw('SUM(oi.quantity) as sold'), DB::raw('SUM(oi.subtotal) as revenue')]);

        return view('admin.dashboard', [
            'stats' => $stats,
            'chart' => $chart,
            'chartMax' => max(1, (int) $chart->max('total')),
            'lowStock' => $lowStock,
            'lowStockLimit' => self::LOW_STOCK,
            'topProducts' => $topProducts,
            'latestOrders' => Order::latest('id')->limit(5)->get(),
        ]);
    }
}
