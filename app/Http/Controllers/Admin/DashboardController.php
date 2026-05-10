<?php

namespace App\Http\Controllers\Admin;

use App\Enums\OrderStatus;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\ProductVariant;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $ordersByStatus = Order::query()
            ->select('status', DB::raw('count(*) as c'))
            ->groupBy('status')
            ->pluck('c', 'status');
        $revenue7 = (float) Order::query()
            ->where('status', '!=', OrderStatus::Cancelled->value)
            ->where('created_at', '>=', now()->subDays(7))
            ->sum('total');
        $revenue30 = (float) Order::query()
            ->where('status', '!=', OrderStatus::Cancelled->value)
            ->where('created_at', '>=', now()->subDays(30))
            ->sum('total');
        $threshold = (int) config('shop.low_stock_threshold', 5);
        $lowStock = ProductVariant::query()->with('product')
            ->where('stock', '<=', $threshold)
            ->orderBy('stock')
            ->limit(10)
            ->get();
        $topProducts = DB::table('order_items')
            ->select('name', DB::raw('sum(quantity) as sold'))
            ->groupBy('name')
            ->orderByDesc('sold')
            ->limit(5)
            ->get();
        $userCount = User::query()->where('is_admin', false)->count();

        return view('admin.dashboard', compact(
            'ordersByStatus',
            'revenue7',
            'revenue30',
            'lowStock',
            'topProducts',
            'userCount'
        ));
    }
}
