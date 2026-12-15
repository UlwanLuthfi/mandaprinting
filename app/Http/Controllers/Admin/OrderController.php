<?php

namespace App\Http\Controllers\Admin;

use App\Enums\OrderStatus;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderStatusHistory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $statuses = OrderStatus::values();
        $statusFilter = (string) $request->query('status', 'Semua');

        if ($statusFilter !== 'Semua' && ! in_array($statusFilter, $statuses, true)) {
            $statusFilter = 'Semua';
        }

        $orders = Order::query()
            ->with(['product', 'variant'])
            ->when($statusFilter !== 'Semua', fn ($query) => $query->where('status', $statusFilter))
            ->latest('id')
            ->get();

        $selectedCode = $request->query('kode');
        $selectedOrder = null;

        if (is_string($selectedCode) && $selectedCode !== '') {
            $selectedOrder = Order::query()
                ->with(['product', 'variant', 'statusHistories.admin'])
                ->where('order_code', $selectedCode)
                ->first();
        }

        return view('admin.orders', [
            'statuses' => $statuses,
            'statusFilter' => $statusFilter,
            'orders' => $orders,
            'selectedOrder' => $selectedOrder,
            'allowedTransitions' => $selectedOrder !== null
                ? array_map(fn (OrderStatus $s): string => $s->value, $selectedOrder->status->allowedTransitions())
                : [],
        ]);
    }

    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate(
            [
                'status_baru' => ['required', Rule::enum(OrderStatus::class)],
                'catatan_status' => ['nullable', 'string', 'max:300'],
            ],
            [
                'status_baru.required' => 'Pilih status baru terlebih dahulu.',
            ],
        );

        $newStatus = OrderStatus::from($validated['status_baru']);
        $currentStatus = $order->status;

        if ($currentStatus !== $newStatus && ! $currentStatus->canTransitionTo($newStatus)) {
            return back()->with(
                'error',
                "Transisi status dari {$currentStatus->value} ke {$newStatus->value} tidak valid.",
            );
        }

        if ($currentStatus !== $newStatus) {
            DB::transaction(function () use ($order, $currentStatus, $newStatus, $validated): void {
                $order->update(['status' => $newStatus]);

                $note = isset($validated['catatan_status']) && trim($validated['catatan_status']) !== ''
                    ? trim($validated['catatan_status'])
                    : "Status diperbarui dari {$currentStatus->value} ke {$newStatus->value}.";

                OrderStatusHistory::query()->create([
                    'order_id' => $order->id,
                    'admin_id' => Auth::guard('admin')->id(),
                    'old_status' => $currentStatus,
                    'new_status' => $newStatus,
                    'note' => $note,
                    'changed_at' => now(),
                ]);
            });
        }

        return redirect()->route('admin.orders.index', [
            'status' => $request->input('filter_status', 'Semua'),
            'kode' => $order->order_code,
        ])->with('status', "Status pesanan {$order->order_code} berhasil diperbarui.");
    }

    public function downloadDesign(Order $order): StreamedResponse
    {
        abort_if(
            $order->design_file === null || ! Storage::disk('local')->exists($order->design_file),
            404,
            'File desain tidak ditemukan.',
        );

        $downloadName = $order->design_file_original_name ?: basename($order->design_file);

        return Storage::disk('local')->download($order->design_file, $downloadName);
    }
}
