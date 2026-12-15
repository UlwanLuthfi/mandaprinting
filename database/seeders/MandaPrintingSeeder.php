<?php

namespace Database\Seeders;

use App\Enums\OrderStatus;
use App\Enums\PriceType;
use App\Models\Admin;
use App\Models\Category;
use App\Models\DesignGuide;
use App\Models\Gallery;
use App\Models\Order;
use App\Models\OrderStatusHistory;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Database\Seeder;

class MandaPrintingSeeder extends Seeder
{
    public function run(): void
    {
        $admin = Admin::query()->updateOrCreate(
            ['username' => 'admin'],
            [
                'name' => 'Sulaiman Abdul Karim',
                'password' => 'mandaprinting123',
            ],
        );

        $categoriesData = [
            'Stiker' => 'Berbagai layanan cetak stiker label, vinyl, dan stiker nama sekolah.',
            'Banner' => 'Spanduk dan banner promosi untuk usaha, sekolah, dan acara.',
            'Suvenir' => 'Suvenir custom seperti gantungan kunci akrilik dan gelas.',
        ];

        $categories = [];
        foreach ($categoriesData as $name => $description) {
            $categories[$name] = Category::query()->updateOrCreate(
                ['category_name' => $name],
                ['description' => $description],
            );
        }

        $productsSeed = [
            [
                'slug' => 'banner-spanduk',
                'product_name' => 'Banner / Spanduk',
                'category' => 'Banner',
                'price_type' => PriceType::Area,
                'description' => 'Banner cetak untuk promosi, acara sekolah, dan usaha. Tersedia pilihan bahan sesuai kebutuhan.',
                'variants' => [
                    ['variant_name' => 'Flexi 280 gr', 'price' => 25000, 'unit' => 'per m²'],
                    ['variant_name' => 'Flexi 340 gr', 'price' => 35000, 'unit' => 'per m²'],
                    ['variant_name' => 'Albatros', 'price' => 45000, 'unit' => 'per m²'],
                ],
            ],
            [
                'slug' => 'stiker-vinyl',
                'product_name' => 'Stiker Vinyl',
                'category' => 'Stiker',
                'price_type' => PriceType::Area,
                'description' => 'Stiker tahan air berbahan vinyl untuk kemasan usaha, kaca toko, dan kebutuhan promosi luar ruang.',
                'variants' => [
                    ['variant_name' => 'Vinyl Glossy', 'price' => 35000, 'unit' => 'per m²'],
                    ['variant_name' => 'Vinyl Doff', 'price' => 40000, 'unit' => 'per m²'],
                ],
            ],
            [
                'slug' => 'stiker-label',
                'product_name' => 'Stiker Label',
                'category' => 'Stiker',
                'price_type' => PriceType::Unit,
                'description' => 'Stiker label kemasan dicetak rapi per lembar A3+ dengan opsi potong sesuai pola.',
                'variants' => [
                    ['variant_name' => 'Kertas Stiker Chromo', 'price' => 15000, 'unit' => 'per lembar'],
                    ['variant_name' => 'Kertas Stiker Transparan', 'price' => 20000, 'unit' => 'per lembar'],
                ],
            ],
            [
                'slug' => 'gantungan-kunci-akrilik',
                'product_name' => 'Gantungan Kunci Akrilik',
                'category' => 'Suvenir',
                'price_type' => PriceType::Unit,
                'description' => 'Suvenir gantungan kunci akrilik dua sisi untuk acara sekolah, komunitas, dan promosi usaha.',
                'variants' => [
                    ['variant_name' => 'Akrilik 3 mm', 'price' => 8000, 'unit' => 'per pcs'],
                    ['variant_name' => 'Akrilik 5 mm', 'price' => 10000, 'unit' => 'per pcs'],
                ],
            ],
            [
                'slug' => 'gelas-custom',
                'product_name' => 'Gelas Custom',
                'category' => 'Suvenir',
                'price_type' => PriceType::Unit,
                'description' => 'Cetak logo, nama, atau ilustrasi pada gelas keramik dan beling untuk hadiah serta suvenir acara.',
                'variants' => [
                    ['variant_name' => 'Gelas Keramik', 'price' => 30000, 'unit' => 'per pcs'],
                    ['variant_name' => 'Gelas Beling', 'price' => 35000, 'unit' => 'per pcs'],
                ],
            ],
            [
                'slug' => 'stiker-sekolah-tk-sd',
                'product_name' => 'Stiker Sekolah (TK-SD)',
                'category' => 'Stiker',
                'price_type' => PriceType::Unit,
                'description' => 'Stiker nama buku dan perlengkapan anak TK-SD dengan pilihan tema warna dan karakter.',
                'variants' => [
                    ['variant_name' => 'Stiker Kartun', 'price' => 12000, 'unit' => 'per lembar'],
                    ['variant_name' => 'Stiker Label Nama', 'price' => 14000, 'unit' => 'per lembar'],
                ],
            ],
        ];

        $productsBySlug = [];
        $variantsByKey = [];

        foreach ($productsSeed as $item) {
            $product = Product::withTrashed()->updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'category_id' => $categories[$item['category']]->id,
                    'product_name' => $item['product_name'],
                    'description' => $item['description'],
                    'price_type' => $item['price_type'],
                    'is_active' => true,
                    'deleted_at' => null,
                ],
            );

            $productsBySlug[$item['slug']] = $product;

            foreach ($item['variants'] as $variantRow) {
                $variant = ProductVariant::withTrashed()->updateOrCreate(
                    [
                        'product_id' => $product->id,
                        'variant_name' => $variantRow['variant_name'],
                    ],
                    [
                        'price' => $variantRow['price'],
                        'unit' => $variantRow['unit'],
                        'deleted_at' => null,
                    ],
                );

                $variantsByKey[$item['slug'].'|'.$variantRow['variant_name']] = $variant;
            }
        }

        if (Gallery::query()->count() === 0) {
            $gallerySeed = [
                ['title' => 'Banner promo toko', 'category' => 'Banner', 'slug' => 'banner-spanduk', 'description' => 'Spanduk promosi ukuran 300 × 100 cm menggunakan bahan Flexi 280 gr finishing mata ayam.'],
                ['title' => 'Stiker kemasan', 'category' => 'Stiker', 'slug' => 'stiker-label', 'description' => 'Stiker label kemasan UMKM bahan Chromo potong bulat ukuran 5 × 5 cm.'],
                ['title' => 'Gantungan kunci akrilik', 'category' => 'Suvenir', 'slug' => 'gantungan-kunci-akrilik', 'description' => 'Gantungan kunci akrilik 3 mm cetak dua sisi untuk acara kelulusan sekolah.'],
                ['title' => 'Spanduk acara sekolah', 'category' => 'Banner', 'slug' => 'banner-spanduk', 'description' => 'Spanduk kegiatan sekolah bahan Flexi 340 gr dengan warna tajam dan tahan cuaca.'],
                ['title' => 'Gelas custom', 'category' => 'Suvenir', 'slug' => 'gelas-custom', 'description' => 'Gelas keramik cetak penuh warna untuk suvenir acara komunitas dan hadiah.'],
                ['title' => 'Stiker label nama', 'category' => 'Stiker', 'slug' => 'stiker-sekolah-tk-sd', 'description' => 'Paket stiker label nama anak TK-SD tahan cipratan air untuk buku dan alat tulis.'],
                ['title' => 'Stiker vinyl logo', 'category' => 'Stiker', 'slug' => 'stiker-vinyl', 'description' => 'Stiker vinyl glossy tahan gores untuk botol minuman dan perlengkapan usaha.'],
                ['title' => 'Suvenir wisuda', 'category' => 'Suvenir', 'slug' => 'gelas-custom', 'description' => 'Paket suvenir gelas custom dan gantungan kunci akrilik untuk kenang-kenangan wisuda.'],
                ['title' => 'Banner pameran', 'category' => 'Banner', 'slug' => 'banner-spanduk', 'description' => 'Banner pameran berbahan Albatros dengan hasil cetak halus untuk penggunaan dalam ruang.'],
            ];

            foreach ($gallerySeed as $row) {
                Gallery::query()->create([
                    'category_id' => $categories[$row['category']]->id,
                    'product_id' => $productsBySlug[$row['slug']]->id,
                    'title' => $row['title'],
                    'image' => null,
                    'description' => $row['description'],
                ]);
            }
        }

        if (DesignGuide::query()->count() === 0) {
            $guidesSeed = [
                ['sort_order' => 1, 'title' => 'Format File', 'content' => 'Gunakan PDF, AI, CDR, atau PNG/JPG resolusi tinggi. Hindari tangkapan layar atau gambar hasil unduhan berukuran kecil.'],
                ['sort_order' => 2, 'title' => 'Resolusi (DPI)', 'content' => 'Stiker dan suvenir minimal 300 DPI pada ukuran cetak. Banner besar minimal 100-150 DPI pada ukuran sebenarnya.'],
                ['sort_order' => 3, 'title' => 'Mode Warna', 'content' => 'Gunakan CMYK agar warna cetak mendekati tampilan layar. Mode RGB dapat tampak berbeda saat dicetak.'],
                ['sort_order' => 4, 'title' => 'Ukuran dan Bleed', 'content' => 'Tambahkan area bleed 3 mm di setiap sisi dan jaga teks penting minimal 5 mm dari tepi.'],
            ];

            foreach ($guidesSeed as $guide) {
                DesignGuide::query()->create($guide);
            }
        }

        if (Order::query()->count() === 0) {
            $ordersSeed = [
                [
                    'order_code' => 'MP-20261102-001',
                    'customer_name' => 'Budi Santoso',
                    'whatsapp_number' => '0812-3456-7890',
                    'slug' => 'banner-spanduk',
                    'variant' => 'Flexi 280 gr',
                    'length_cm' => 200,
                    'width_cm' => 100,
                    'quantity' => 2,
                    'estimated_price' => 100000,
                    'notes' => 'Mohon dicetak dengan margin 3 mm dan lubang mata ayam di 4 sudut.',
                    'design_file_original_name' => 'banner-promo.pdf',
                    'status' => OrderStatus::PendingConfirmation,
                    'histories' => [
                        ['old' => null, 'new' => OrderStatus::PendingConfirmation, 'admin_id' => null, 'note' => 'Pesanan masuk melalui formulir website.', 'at' => '2026-11-02 09:15:00'],
                    ],
                ],
                [
                    'order_code' => 'MP-20261030-012',
                    'customer_name' => 'Rina A.',
                    'whatsapp_number' => '0813-8821-4402',
                    'slug' => 'gelas-custom',
                    'variant' => 'Gelas Keramik',
                    'length_cm' => null,
                    'width_cm' => null,
                    'quantity' => 12,
                    'estimated_price' => 360000,
                    'notes' => 'Kemasan dus satuan untuk acara arisan.',
                    'design_file_original_name' => 'desain-mug-arisan.png',
                    'status' => OrderStatus::Completed,
                    'histories' => [
                        ['old' => null, 'new' => OrderStatus::PendingConfirmation, 'admin_id' => null, 'note' => 'Pesanan masuk melalui formulir website.', 'at' => '2026-10-30 14:20:00'],
                        ['old' => OrderStatus::PendingConfirmation, 'new' => OrderStatus::Confirmed, 'admin_id' => $admin->id, 'note' => 'Pembayaran DP diterima.', 'at' => '2026-10-30 14:45:00'],
                        ['old' => OrderStatus::Confirmed, 'new' => OrderStatus::Processing, 'admin_id' => $admin->id, 'note' => 'Proses press sublimasi.', 'at' => '2026-10-30 15:10:00'],
                        ['old' => OrderStatus::Processing, 'new' => OrderStatus::Completed, 'admin_id' => $admin->id, 'note' => 'Pesanan siap diambil.', 'at' => '2026-10-31 11:00:00'],
                    ],
                ],
                [
                    'order_code' => 'MP-20261031-005',
                    'customer_name' => 'Toko Sinar',
                    'whatsapp_number' => '0857-1122-3344',
                    'slug' => 'stiker-vinyl',
                    'variant' => 'Vinyl Glossy',
                    'length_cm' => 100,
                    'width_cm' => 100,
                    'quantity' => 5,
                    'estimated_price' => 175000,
                    'notes' => 'Potong sesuai garis luar logo.',
                    'design_file_original_name' => 'logo-toko-sinar.cdr',
                    'status' => OrderStatus::Processing,
                    'histories' => [
                        ['old' => null, 'new' => OrderStatus::PendingConfirmation, 'admin_id' => null, 'note' => 'Pesanan masuk melalui formulir website.', 'at' => '2026-10-31 10:05:00'],
                        ['old' => OrderStatus::PendingConfirmation, 'new' => OrderStatus::Confirmed, 'admin_id' => $admin->id, 'note' => 'File CDR siap cetak.', 'at' => '2026-10-31 10:30:00'],
                        ['old' => OrderStatus::Confirmed, 'new' => OrderStatus::Processing, 'admin_id' => $admin->id, 'note' => 'Sedang proses cetak dan cutting.', 'at' => '2026-10-31 13:00:00'],
                    ],
                ],
                [
                    'order_code' => 'MP-20261031-007',
                    'customer_name' => 'SDN 03 Bogor',
                    'whatsapp_number' => '0811-9001-2233',
                    'slug' => 'stiker-sekolah-tk-sd',
                    'variant' => 'Stiker Kartun',
                    'length_cm' => null,
                    'width_cm' => null,
                    'quantity' => 20,
                    'estimated_price' => 240000,
                    'notes' => 'Nama siswa kelas 1A sesuai daftar terlampir.',
                    'design_file_original_name' => 'stiker-sdn03.pdf',
                    'status' => OrderStatus::Confirmed,
                    'histories' => [
                        ['old' => null, 'new' => OrderStatus::PendingConfirmation, 'admin_id' => null, 'note' => 'Pesanan masuk melalui formulir website.', 'at' => '2026-10-31 16:40:00'],
                        ['old' => OrderStatus::PendingConfirmation, 'new' => OrderStatus::Confirmed, 'admin_id' => $admin->id, 'note' => 'Konfirmasi via WhatsApp selesai.', 'at' => '2026-10-31 17:05:00'],
                    ],
                ],
                [
                    'order_code' => 'MP-20261101-001',
                    'customer_name' => 'Budi Santoso',
                    'whatsapp_number' => '0812-3456-7890',
                    'slug' => 'banner-spanduk',
                    'variant' => 'Flexi 280 gr',
                    'length_cm' => 200,
                    'width_cm' => 100,
                    'quantity' => 2,
                    'estimated_price' => 100000,
                    'notes' => 'Spanduk pembukaan gerai cabang.',
                    'design_file_original_name' => 'banner-gerai.pdf',
                    'status' => OrderStatus::PendingConfirmation,
                    'histories' => [
                        ['old' => null, 'new' => OrderStatus::PendingConfirmation, 'admin_id' => null, 'note' => 'Pesanan masuk melalui formulir website.', 'at' => '2026-11-01 08:30:00'],
                    ],
                ],
            ];

            foreach ($ordersSeed as $row) {
                $product = $productsBySlug[$row['slug']];
                $variant = $variantsByKey[$row['slug'].'|'.$row['variant']];

                $order = Order::query()->create([
                    'order_code' => $row['order_code'],
                    'customer_name' => $row['customer_name'],
                    'whatsapp_number' => $row['whatsapp_number'],
                    'product_id' => $product->id,
                    'product_variant_id' => $variant->id,
                    'length_cm' => $row['length_cm'],
                    'width_cm' => $row['width_cm'],
                    'quantity' => $row['quantity'],
                    'estimated_price' => $row['estimated_price'],
                    'notes' => $row['notes'],
                    'design_file' => null,
                    'design_file_original_name' => $row['design_file_original_name'],
                    'status' => $row['status'],
                ]);

                foreach ($row['histories'] as $history) {
                    OrderStatusHistory::query()->create([
                        'order_id' => $order->id,
                        'admin_id' => $history['admin_id'],
                        'old_status' => $history['old'],
                        'new_status' => $history['new'],
                        'note' => $history['note'],
                        'changed_at' => $history['at'],
                    ]);
                }
            }
        }
    }
}
