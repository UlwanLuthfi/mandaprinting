<?php

namespace App\Http\Controllers\Admin;

use App\Enums\OrderStatus;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $rawCounts = Order::query()
            ->selectRaw('status, COUNT(*) as aggregate')
            ->groupBy('status')
            ->pluck('aggregate', 'status');

        $statusCounts = [];
        foreach (OrderStatus::values() as $status) {
            $statusCounts[$status] = (int) ($rawCounts[$status] ?? 0);
        }

        $recentOrders = Order::query()
            ->with('product')
            ->latest('id')
            ->limit(5)
            ->get();

        return view('admin.dashboard', [
            'statusCounts' => $statusCounts,
            'activeProductsCount' => Product::query()->active()->count(),
            'recentOrders' => $recentOrders,
            'adminName' => Auth::guard('admin')->user()?->name ?? 'Admin',
        ]);
    }
}
