<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\UiPrototypeStore;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use InvalidArgumentException;

class OrderController extends Controller
{
    public function __construct(
        private readonly UiPrototypeStore $store,
    ) {}

    public function index(Request $request): View
    {
        $statusFilter = (string) $request->query('status', 'Semua');
        if ($statusFilter !== 'Semua' && ! in_array($statusFilter, UiPrototypeStore::ORDER_STATUSES, true)) {
            $statusFilter = 'Semua';
        }

        $orders = $this->store->orders($statusFilter);
        $selectedCode = $request->query('kode');
        $selectedOrder = is_string($selectedCode) && $selectedCode !== ''
            ? $this->store->findOrderByCode($selectedCode)
            : null;

        return view('admin.orders', [
            'statuses' => UiPrototypeStore::ORDER_STATUSES,
            'statusFilter' => $statusFilter,
            'orders' => $orders,
            'selectedOrder' => $selectedOrder,
            'allowedTransitions' => $selectedOrder !== null
                ? (UiPrototypeStore::ALLOWED_TRANSITIONS[$selectedOrder['status']] ?? [])
                : [],
        ]);
    }

    public function updateStatus(Request $request, string $kode): RedirectResponse
    {
        $validated = $request->validate(
            [
                'status_baru' => ['required', 'string'],
            ],
            [
                'status_baru.required' => 'Pilih status baru terlebih dahulu.',
            ],
        );

        try {
            $adminName = (string) session()->get(UiPrototypeStore::ADMIN_SESSION_KEY, 'Sulaiman');
            $this->store->updateOrderStatus($kode, $validated['status_baru'], $adminName);
        } catch (InvalidArgumentException $exception) {
            return back()->with('error', $exception->getMessage());
        }

        return redirect()->route('admin.orders.index', [
            'status' => $request->input('filter_status', 'Semua'),
            'kode' => $kode,
        ])->with('status', "Status pesanan {$kode} berhasil diperbarui.");
    }
}
