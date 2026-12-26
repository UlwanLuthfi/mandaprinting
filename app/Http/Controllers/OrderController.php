<?php

namespace App\Http\Controllers;

use App\Enums\OrderStatus;
use App\Http\Requests\StoreOrderRequest;
use App\Models\Order;
use App\Models\OrderStatusHistory;
use App\Models\Product;
use App\Services\PriceCalculator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function __construct(
        private readonly PriceCalculator $calculator,
    ) {}

    public function create(Request $request): View
    {
        $requestedSlug = (string) $request->query('produk', 'x-banner-60x160');
        $product = Product::query()
            ->active()
            ->with(['category', 'variants'])
            ->where('slug', $requestedSlug)
            ->first()
            ?? Product::query()->active()->with(['category', 'variants'])->orderBy('id')->first();

        if ($product === null || $product->variants->isEmpty()) {
            return view('storefront.product-unavailable');
        }

        $requestedVariantId = (int) $request->query('variasi', 0);
        $variant = $product->variants->firstWhere('id', $requestedVariantId)
            ?? $product->variants->first();

        $isArea = $product->price_type->isArea();
        $lengthCm = $isArea ? max(1, (float) $request->query('panjang', 200)) : null;
        $widthCm = $isArea ? max(1, (float) $request->query('lebar', 100)) : null;
        $quantity = max(1, (int) $request->query('jumlah', $isArea ? 2 : 1));

        $estimate = $this->calculator->calculate(
            tariff: (float) $variant->price,
            quantity: $quantity,
            lengthCm: $lengthCm,
            widthCm: $widthCm,
            pricingType: $product->price_type,
            unit: $variant->unit,
        );

        return view('storefront.order-form', [
            'product' => $product,
            'variant' => $variant,
            'lengthCm' => $lengthCm,
            'widthCm' => $widthCm,
            'quantity' => $quantity,
            'formattedTotal' => $this->calculator->formatRupiah($estimate['total']),
        ]);
    }

    public function store(StoreOrderRequest $request): RedirectResponse
    {
        $product = $request->selectedProduct();
        abort_if($product === null, 404);

        $variant = $product->variants->firstWhere('id', $request->integer('variation_id'));
        abort_if($variant === null, 422);

        $isArea = $product->price_type->isArea();
        $lengthCm = $isArea ? (float) $request->input('panjang_cm') : null;
        $widthCm = $isArea ? (float) $request->input('lebar_cm') : null;
        $quantity = $request->integer('jumlah');

        $estimate = $this->calculator->calculate(
            tariff: (float) $variant->price,
            quantity: $quantity,
            lengthCm: $lengthCm,
            widthCm: $widthCm,
            pricingType: $product->price_type,
            unit: $variant->unit,
        );

        $storedPath = null;
        $originalName = null;
        if ($request->hasFile('file_desain') && $request->file('file_desain') !== null) {
            $file = $request->file('file_desain');
            $storedPath = $file->store('designs', 'local');
            $originalName = $file->getClientOriginalName();
        }

        $validated = $request->validated();

        $order = DB::transaction(function () use (
            $validated,
            $product,
            $variant,
            $lengthCm,
            $widthCm,
            $quantity,
            $estimate,
            $storedPath,
            $originalName,
        ): Order {
            $todayPrefix = 'MP-'.now()->format('Ymd').'-';
            $latestTodayCode = Order::query()
                ->where('order_code', 'like', $todayPrefix.'%')
                ->orderByDesc('order_code')
                ->value('order_code');

            $nextSeq = $latestTodayCode !== null
                ? ((int) substr($latestTodayCode, strlen($todayPrefix))) + 1
                : 1;

            $orderCode = $todayPrefix.str_pad((string) $nextSeq, 3, '0', STR_PAD_LEFT);

            $order = Order::query()->create([
                'order_code' => $orderCode,
                'customer_name' => trim($validated['nama_pelanggan']),
                'whatsapp_number' => trim($validated['no_whatsapp']),
                'product_id' => $product->id,
                'product_variant_id' => $variant->id,
                'length_cm' => $lengthCm,
                'width_cm' => $widthCm,
                'quantity' => $quantity,
                'estimated_price' => $estimate['total'],
                'notes' => isset($validated['catatan']) ? trim($validated['catatan']) : null,
                'design_file' => $storedPath,
                'design_file_original_name' => $originalName,
                'status' => OrderStatus::PendingConfirmation,
            ]);

            OrderStatusHistory::query()->create([
                'order_id' => $order->id,
                'admin_id' => null,
                'old_status' => null,
                'new_status' => OrderStatus::PendingConfirmation,
                'note' => 'Pesanan masuk melalui formulir website.',
                'changed_at' => now(),
            ]);

            return $order;
        });

        return redirect()->route('orders.confirmation', $order->order_code);
    }

    public function confirmation(Order $order): View
    {
        $order->load(['product', 'variant']);

        $formattedPrice = (float) $order->estimated_price > 0
            ? $this->calculator->formatRupiah((float) $order->estimated_price)
            : 'Menunggu penawaran admin';
        $unitWord = str_replace('per ', '', $order->variant->unit);
        $specLine = $order->product->price_type->isArea()
            ? sprintf(
                '%s (%s) - %s × %s cm - %d pcs',
                $order->product->product_name,
                $order->variant->variant_name,
                $this->calculator->formatDecimal((float) $order->length_cm),
                $this->calculator->formatDecimal((float) $order->width_cm),
                $order->quantity,
            )
            : sprintf(
                '%s (%s) - %d %s',
                $order->product->product_name,
                $order->variant->variant_name,
                $order->quantity,
                $unitWord,
            );

        $waMessage = rawurlencode(
            "Halo Manda Printing, saya ingin konfirmasi pesanan:\n"
            ."Kode: {$order->order_code}\n"
            ."Nama: {$order->customer_name}\n"
            ."Pesanan: {$specLine}\n"
            ."Estimasi Harga: {$formattedPrice}",
        );

        return view('storefront.order-confirmation', [
            'order' => $order,
            'specLine' => $specLine,
            'formattedPrice' => $formattedPrice,
            'whatsappUrl' => "https://wa.me/6282111741701?text={$waMessage}",
        ]);
    }
}
