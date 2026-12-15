<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\UiPrototypeStore;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(
        private readonly UiPrototypeStore $store,
    ) {}

    public function index(): View
    {
        $orders = $this->store->orders();

        return view('admin.dashboard', [
            'statusCounts' => $this->store->orderStatusCounts(),
            'activeProductsCount' => count($this->store->products(onlyActive: true)),
            'recentOrders' => array_slice($orders, 0, 5),
            'adminName' => session()->get(UiPrototypeStore::ADMIN_SESSION_KEY, 'Sulaiman'),
        ]);
    }

    public function resetDemo(): RedirectResponse
    {
        $this->store->reset();

        return redirect()->route('admin.dashboard')
            ->with('status', 'Data demo berhasil dikembalikan ke kondisi awal.');
    }
}
