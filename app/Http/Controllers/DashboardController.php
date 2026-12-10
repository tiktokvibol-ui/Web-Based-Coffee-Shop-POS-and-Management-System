<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $startOfDay = now('Asia/Phnom_Penh')
            ->startOfDay()
            ->utc();

        $endOfDay = now('Asia/Phnom_Penh')
            ->endOfDay()
            ->utc();

        $todayOrders = Order::whereBetween('created_at', [
            $startOfDay,
            $endOfDay,
        ])->count();

        $todaySales = Order::query()
            ->select('currency_id')
            ->selectRaw('SUM(total_amount) as total')
            ->whereBetween('created_at', [
                $startOfDay,
                $endOfDay,
            ])
            ->groupBy('currency_id')
            ->with('currency')
            ->get();

        $totalProducts = Product::where(
            'is_available',
            true
        )->count();

        $pendingOrders = Order::where(
            'status',
            'pending'
        )->count();

        $recentOrders = Order::with('currency')
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard.index', compact(
            'todayOrders',
            'todaySales',
            'totalProducts',
            'pendingOrders',
            'recentOrders'
        ));
    }
}
