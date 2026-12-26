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
            'Banner & Display' => 'X Banner, Rollup Banner, Tripod Banner, Bendera Kain TC Impor, dan Sign Board Akrilik.',
            'Stiker & Kemasan' => 'Stiker kemasan tahan air, stiker kaca one way, goody bag spunbond, paperbag, kertas nasi, dan kemasan UMKM.',
            'Suvenir & Merchandise' => 'Mug custom satuan maupun partai, celengan kaleng anak, ID card lanyard, dan plakat kelulusan.',
            'Apparel & Atribut' => 'Kaos custom cotton combed, kaos wangki, kaos raglan, bet sekolah sablon, dan masker KN95.',
            'Buku, Undangan & Percetakan' => 'Buku panduan jilid spiral, buku tahunan sekolah, undangan pernikahan, blanko ijazah/sertifikat, nota, dan brosur.',
        ];

        $categories = [];
        foreach ($categoriesData as $name => $description) {
            $categories[$name] = Category::query()->updateOrCreate(
                ['category_name' => $name],
                ['description' => $description],
            );
        }

        $productsSeed = [
            // Banner & Display
            [
                'slug' => 'x-banner-60x160',
                'product_name' => 'Cetak X Banner 60×160 cm',
                'category' => 'Banner & Display',
                'price_type' => PriceType::Unit,
                'description' => 'X Banner ukuran 60 × 160 cm lengkap dengan tiang penyangga untuk promosi toko, pameran, dan acara.',
                'variants' => [
                    ['variant_name' => 'Albatros', 'price' => 115000, 'unit' => 'per pcs'],
                    ['variant_name' => 'Flexi', 'price' => 190000, 'unit' => 'per pcs'],
                ],
            ],
            [
                'slug' => 'rollup-banner-60x160',
                'product_name' => 'Cetak Rollup Banner 60×160 cm',
                'category' => 'Banner & Display',
                'price_type' => PriceType::Unit,
                'description' => 'Rollup banner ukuran 60 × 160 cm praktis digulung dan mudah dibawa untuk acara promosi atau pameran.',
                'variants' => [
                    ['variant_name' => 'Flexi', 'price' => 190000, 'unit' => 'per pcs'],
                    ['variant_name' => 'Albatros', 'price' => 225000, 'unit' => 'per pcs'],
                ],
            ],
            [
                'slug' => 'tripod-banner-foamboard',
                'product_name' => 'Tripod Banner Foamboard 5mm 60×80 cm',
                'category' => 'Banner & Display',
                'price_type' => PriceType::Unit,
                'description' => 'Tripod banner kokoh dengan papan foamboard tebal 5 mm ukuran 60 × 80 cm untuk display depan toko atau acara.',
                'variants' => [
                    ['variant_name' => 'Foamboard 5 mm (60×80 cm)', 'price' => 265000, 'unit' => 'per pcs'],
                ],
            ],
            [
                'slug' => 'cetak-bendera-tc-impor',
                'product_name' => 'Cetak Bendera Bahan Kain TC Impor',
                'category' => 'Banner & Display',
                'price_type' => PriceType::Area,
                'description' => 'Cetak bendera organisasi, komunitas, atau acara menggunakan bahan kain TC impor yang ringan dan warna tajam.',
                'variants' => [
                    ['variant_name' => 'Kain TC Impor', 'price' => 0, 'unit' => 'per m²'],
                ],
            ],
            [
                'slug' => 'sign-board-akrilik',
                'product_name' => 'Sign Board Akrilik Ruang Meeting',
                'category' => 'Banner & Display',
                'price_type' => PriceType::Unit,
                'description' => 'Papan penanda ruangan berbahan akrilik rapi dan modern untuk ruang meeting, kantor, maupun sekolah.',
                'variants' => [
                    ['variant_name' => 'Akrilik Custom', 'price' => 0, 'unit' => 'per pcs'],
                ],
            ],

            // Stiker & Kemasan
            [
                'slug' => 'sablon-goody-bag-spunbond',
                'product_name' => 'Sablon Goody Bag / Tas Spunbond 30×40×8',
                'category' => 'Stiker & Kemasan',
                'price_type' => PriceType::Unit,
                'description' => 'Sablon tas spunbond ukuran 30 × 40 × 8 cm untuk acara, toko, dan suvenir. Minimal order 100 pcs.',
                'variants' => [
                    ['variant_name' => 'Spunbond 30×40×8 (Min. 100 pcs)', 'price' => 7200, 'unit' => 'per pcs'],
                ],
            ],
            [
                'slug' => 'custom-paperbag-giftbox',
                'product_name' => 'Custom Paperbag dan Giftbox',
                'category' => 'Stiker & Kemasan',
                'price_type' => PriceType::Unit,
                'description' => 'Pembuatan paperbag dan giftbox custom sesuai ukuran dan desain merek untuk kemasan produk maupun acara.',
                'variants' => [
                    ['variant_name' => 'Paperbag Custom', 'price' => 0, 'unit' => 'per pcs'],
                    ['variant_name' => 'Giftbox Custom', 'price' => 0, 'unit' => 'per pcs'],
                ],
            ],
            [
                'slug' => 'cetak-kertas-nasi',
                'product_name' => 'Cetak Kertas Nasi (Model MCD/KFC)',
                'category' => 'Stiker & Kemasan',
                'price_type' => PriceType::Unit,
                'description' => 'Cetak kertas pembungkus nasi food grade bergaya restoran cepat saji dengan logo usaha Anda.',
                'variants' => [
                    ['variant_name' => 'Kertas Nasi Food Grade', 'price' => 0, 'unit' => 'per rim'],
                ],
            ],
            [
                'slug' => 'stiker-kemasan-tahan-air',
                'product_name' => 'Cetak Stiker Kemasan Tahan Air',
                'category' => 'Stiker & Kemasan',
                'price_type' => PriceType::Unit,
                'description' => 'Stiker label kemasan berbahan tahan air, cocok untuk produk minuman dingin dan frozen food.',
                'variants' => [
                    ['variant_name' => 'Stiker Tahan Air (Frozen & Minuman)', 'price' => 0, 'unit' => 'per lembar'],
                ],
            ],
            [
                'slug' => 'stiker-one-way-kaca',
                'product_name' => 'Custom Sticker One Way / Kaca Ruko',
                'category' => 'Stiker & Kemasan',
                'price_type' => PriceType::Area,
                'description' => 'Stiker one way vision untuk kaca ruko, kantor, atau kendaraan agar tampak dari luar namun tetap tembus pandang dari dalam.',
                'variants' => [
                    ['variant_name' => 'Sticker One Way Vision', 'price' => 0, 'unit' => 'per m²'],
                ],
            ],
            [
                'slug' => 'kemasan-kotak-fried-chicken',
                'product_name' => 'Kemasan Kotak Fried Chicken untuk UMKM',
                'category' => 'Stiker & Kemasan',
                'price_type' => PriceType::Unit,
                'description' => 'Kotak kemasan makanan cetak custom untuk usaha fried chicken dan kuliner UMKM.',
                'variants' => [
                    ['variant_name' => 'Dus Kemasan Fried Chicken', 'price' => 0, 'unit' => 'per pcs'],
                ],
            ],

            // Suvenir & Merchandise
            [
                'slug' => 'mug-custom-standard',
                'product_name' => 'Mug Custom Standard (+ Box)',
                'category' => 'Suvenir & Merchandise',
                'price_type' => PriceType::Unit,
                'description' => 'Mug custom standard sudah termasuk box, bisa pesan satuan, puluhan, atau ratusan (makin banyak makin murah). Bisa dibantu pembuatan desain. Pengiriman luar kota/ekspedisi wajib menambah Ekstra Packaging (Dus Tebal + Bubble Wrap) Rp 3.000.',
                'variants' => [
                    ['variant_name' => 'Mug Custom Standard + Box', 'price' => 16000, 'unit' => 'per pcs'],
                    ['variant_name' => 'Mug + Box + Ekstra Packaging (Dus Tebal & Bubble Wrap)', 'price' => 19000, 'unit' => 'per pcs'],
                ],
            ],
            [
                'slug' => 'souvenir-celengan-kaleng-anak',
                'product_name' => 'Souvenir Celengan Kaleng Anak',
                'category' => 'Suvenir & Merchandise',
                'price_type' => PriceType::Unit,
                'description' => 'Souvenir celengan model kaleng dengan tutup buka di bagian bawah, cocok untuk ulang tahun dan acara anak.',
                'variants' => [
                    ['variant_name' => 'Kaleng Tutup Buka Bawah', 'price' => 0, 'unit' => 'per pcs'],
                ],
            ],
            [
                'slug' => 'custom-id-card-lanyard',
                'product_name' => 'Custom ID Card + Holder + Tali Lanyard',
                'category' => 'Suvenir & Merchandise',
                'price_type' => PriceType::Unit,
                'description' => 'Paket cetak ID Card lengkap dengan holder dan tali lanyard custom untuk kantor, panitia acara, dan sekolah.',
                'variants' => [
                    ['variant_name' => 'Paket ID Card + Holder + Lanyard', 'price' => 0, 'unit' => 'per pcs'],
                ],
            ],
            [
                'slug' => 'custom-plakat-kelulusan',
                'product_name' => 'Custom Plakat untuk Kelulusan Sekolah',
                'category' => 'Suvenir & Merchandise',
                'price_type' => PriceType::Unit,
                'description' => 'Plakat penghargaan dan kenang-kenangan kelulusan sekolah dengan desain tulisan serta logo khusus.',
                'variants' => [
                    ['variant_name' => 'Plakat Kelulusan Custom', 'price' => 0, 'unit' => 'per pcs'],
                ],
            ],

            // Apparel & Atribut
            [
                'slug' => 'custom-bet-sekolah',
                'product_name' => 'Custom Bet Sekolah (Kain Ril + Sablon)',
                'category' => 'Apparel & Atribut',
                'price_type' => PriceType::Unit,
                'description' => 'Bet sekolah bahan kain ril dengan sablon manual: detail lebih tajam untuk ukuran kecil, hasil cetakan awet, dan lebih hemat dibanding bordir.',
                'variants' => [
                    ['variant_name' => 'Kain Ril + Sablon Manual', 'price' => 0, 'unit' => 'per pcs'],
                ],
            ],
            [
                'slug' => 'custom-masker-kn95-shumu',
                'product_name' => 'Custom Masker KN95 Shumu',
                'category' => 'Apparel & Atribut',
                'price_type' => PriceType::Unit,
                'description' => 'Cetak logo atau identitas acara pada masker KN95 merek Shumu untuk kebutuhan instansi dan komunitas.',
                'variants' => [
                    ['variant_name' => 'Masker KN95 Shumu', 'price' => 0, 'unit' => 'per pcs'],
                ],
            ],
            [
                'slug' => 'kaos-combed-24s-pendek',
                'product_name' => 'Custom Kaos Cotton Combed 24s Lengan Pendek',
                'category' => 'Apparel & Atribut',
                'price_type' => PriceType::Unit,
                'description' => 'Kaos custom bahan Cotton Combed 24s lengan pendek yang nyaman dipakai untuk seragam acara, komunitas, dan usaha.',
                'variants' => [
                    ['variant_name' => 'Cotton Combed 24s Lengan Pendek', 'price' => 0, 'unit' => 'per pcs'],
                ],
            ],
            [
                'slug' => 'kaos-wangki-combed-20s-panjang',
                'product_name' => 'Custom Kaos Wangki Cotton Combed 20s Lengan Panjang',
                'category' => 'Apparel & Atribut',
                'price_type' => PriceType::Unit,
                'description' => 'Kaos wangki (kerah) bahan Cotton Combed 20s lengan panjang untuk seragam kerja, sekolah, dan organisasi.',
                'variants' => [
                    ['variant_name' => 'Cotton Combed 20s Lengan Panjang', 'price' => 0, 'unit' => 'per pcs'],
                ],
            ],
            [
                'slug' => 'kaos-raglan-3-4',
                'product_name' => 'Custom Kaos Raglan Lengan 3/4',
                'category' => 'Apparel & Atribut',
                'price_type' => PriceType::Unit,
                'description' => 'Kaos raglan lengan 3/4 dengan kombinasi warna lengan dan badan sesuai kebutuhan acara atau kelas.',
                'variants' => [
                    ['variant_name' => 'Kaos Raglan Lengan 3/4', 'price' => 0, 'unit' => 'per pcs'],
                ],
            ],

            // Buku, Undangan & Percetakan
            [
                'slug' => 'buku-panduan-jilid-spiral',
                'product_name' => 'Desain dan Cetak Buku Panduan + Jilid Spiral',
                'category' => 'Buku, Undangan & Percetakan',
                'price_type' => PriceType::Unit,
                'description' => 'Layanan desain tata letak dan cetak buku panduan, modul pelatihan, atau katalog lengkap dengan jilid spiral.',
                'variants' => [
                    ['variant_name' => 'Buku Panduan + Jilid Spiral', 'price' => 0, 'unit' => 'per eks'],
                ],
            ],
            [
                'slug' => 'buku-tahunan-sekolah',
                'product_name' => 'Cetak Buku Tahunan Sekolah Premium',
                'category' => 'Buku, Undangan & Percetakan',
                'price_type' => PriceType::Unit,
                'description' => 'Cetak buku tahunan sekolah dengan kualitas cetak tajam, jilid rapi, dan harga terjangkau untuk siswa.',
                'variants' => [
                    ['variant_name' => 'Buku Tahunan Sekolah', 'price' => 0, 'unit' => 'per eks'],
                ],
            ],
            [
                'slug' => 'undangan-pernikahan',
                'product_name' => 'Undangan Pernikahan (Free Design & Souvenir)',
                'category' => 'Buku, Undangan & Percetakan',
                'price_type' => PriceType::Unit,
                'description' => 'Undangan pernikahan mulai dari Rp 2.000-an, sudah termasuk gratis desain, kartu souvenir, plastik, dan label nama.',
                'variants' => [
                    ['variant_name' => 'Paket Undangan Hemat (Free Design, Kartu Souvenir, Plastik, Label)', 'price' => 2000, 'unit' => 'per pcs'],
                ],
            ],
            [
                'slug' => 'blanko-ijazah-linen-hotprint',
                'product_name' => 'Custom Blanko Ijazah Sekolah Premium',
                'category' => 'Buku, Undangan & Percetakan',
                'price_type' => PriceType::Unit,
                'description' => 'Blanko ijazah sekolah menggunakan bahan kertas linen bertekstur dengan sentuhan hotprint emas yang resmi dan rapi.',
                'variants' => [
                    ['variant_name' => 'Bahan Linen + Hotprint Emas', 'price' => 0, 'unit' => 'per lembar'],
                ],
            ],
            [
                'slug' => 'custom-kwitansi-faktur-nota',
                'product_name' => 'Custom Kwitansi / Faktur / Nota',
                'category' => 'Buku, Undangan & Percetakan',
                'price_type' => PriceType::Unit,
                'description' => 'Cetak kwitansi, faktur, dan nota rangkap custom dengan nama serta logo kantor, toko, atau sekolah.',
                'variants' => [
                    ['variant_name' => 'Nota / Kwitansi Custom', 'price' => 0, 'unit' => 'per buku'],
                ],
            ],
            [
                'slug' => 'cetak-brosur-a5',
                'product_name' => 'Cetak Brosur A5 (Min. 1 Rim / 500 Lbr)',
                'category' => 'Buku, Undangan & Percetakan',
                'price_type' => PriceType::Unit,
                'description' => 'Cetak brosur ukuran A5 untuk promosi usaha dan sekolah. Minimal pemesanan 1 rim (500 lembar).',
                'variants' => [
                    ['variant_name' => 'Brosur A5 (1 Rim / 500 Lembar)', 'price' => 375000, 'unit' => 'per rim'],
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

                $variantsByKey[$item['slug'] . '|' . $variantRow['variant_name']] = $variant;
            }
        }

        if (Gallery::query()->count() === 0) {
            $gallerySeed = [
                ['title' => 'X Banner Promosi Toko', 'category' => 'Banner & Display', 'slug' => 'x-banner-60x160', 'description' => 'X Banner 60 × 160 cm berbahan Albatros dengan hasil cetak halus untuk display toko.'],
                ['title' => 'Mug Custom Standard + Box', 'category' => 'Suvenir & Merchandise', 'slug' => 'mug-custom-standard', 'description' => 'Mug custom cetak penuh warna lengkap dengan kemasan box satuan.'],
                ['title' => 'Sablon Goody Bag Spunbond', 'category' => 'Stiker & Kemasan', 'slug' => 'sablon-goody-bag-spunbond', 'description' => 'Tas spunbond ukuran 30 × 40 × 8 cm dengan sablon logo acara sekolah dan UMKM.'],
                ['title' => 'Stiker Kemasan Frozen Food', 'category' => 'Stiker & Kemasan', 'slug' => 'stiker-kemasan-tahan-air', 'description' => 'Stiker tahan air untuk kemasan minuman dingin dan produk frozen food.'],
                ['title' => 'Bet Sekolah Kain Ril + Sablon', 'category' => 'Apparel & Atribut', 'slug' => 'custom-bet-sekolah', 'description' => 'Bet identitas sekolah bahan kain ril dengan sablon manual detail dan awet.'],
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
                    'slug' => 'x-banner-60x160',
                    'variant' => 'Albatros',
                    'length_cm' => null,
                    'width_cm' => null,
                    'quantity' => 2,
                    'estimated_price' => 230000,
                    'notes' => 'Siapkan standing X Banner lengkap untuk acara pembukaan toko.',
                    'design_file_original_name' => 'x-banner-promo.pdf',
                    'status' => OrderStatus::PendingConfirmation,
                    'histories' => [
                        ['old' => null, 'new' => OrderStatus::PendingConfirmation, 'admin_id' => null, 'note' => 'Pesanan masuk melalui formulir website.', 'at' => '2026-11-02 09:15:00'],
                    ],
                ],
                [
                    'order_code' => 'MP-20261030-012',
                    'customer_name' => 'Rina A.',
                    'whatsapp_number' => '0813-8821-4402',
                    'slug' => 'mug-custom-standard',
                    'variant' => 'Mug Custom Standard + Box',
                    'length_cm' => null,
                    'width_cm' => null,
                    'quantity' => 25,
                    'estimated_price' => 400000,
                    'notes' => 'Mug perpisahan sekolah lengkap dengan box.',
                    'design_file_original_name' => 'desain-mug-sekolah.png',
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
                    'slug' => 'sablon-goody-bag-spunbond',
                    'variant' => 'Spunbond 30×40×8 (Min. 100 pcs)',
                    'length_cm' => null,
                    'width_cm' => null,
                    'quantity' => 100,
                    'estimated_price' => 720000,
                    'notes' => 'Sablon 1 warna di bagian depan tas.',
                    'design_file_original_name' => 'logo-toko-sinar.cdr',
                    'status' => OrderStatus::Processing,
                    'histories' => [
                        ['old' => null, 'new' => OrderStatus::PendingConfirmation, 'admin_id' => null, 'note' => 'Pesanan masuk melalui formulir website.', 'at' => '2026-10-31 10:05:00'],
                        ['old' => OrderStatus::PendingConfirmation, 'new' => OrderStatus::Confirmed, 'admin_id' => $admin->id, 'note' => 'File CDR siap sablon.', 'at' => '2026-10-31 10:30:00'],
                        ['old' => OrderStatus::Confirmed, 'new' => OrderStatus::Processing, 'admin_id' => $admin->id, 'note' => 'Sedang proses sablon 100 pcs.', 'at' => '2026-10-31 13:00:00'],
                    ],
                ],
                [
                    'order_code' => 'MP-20261031-007',
                    'customer_name' => 'SDN 03 Bogor',
                    'whatsapp_number' => '0811-9001-2233',
                    'slug' => 'cetak-brosur-a5',
                    'variant' => 'Brosur A5 (1 Rim / 500 Lembar)',
                    'length_cm' => null,
                    'width_cm' => null,
                    'quantity' => 1,
                    'estimated_price' => 375000,
                    'notes' => 'Brosur PPDB tahun ajaran baru.',
                    'design_file_original_name' => 'brosur-ppdb.pdf',
                    'status' => OrderStatus::Confirmed,
                    'histories' => [
                        ['old' => null, 'new' => OrderStatus::PendingConfirmation, 'admin_id' => null, 'note' => 'Pesanan masuk melalui formulir website.', 'at' => '2026-10-31 16:40:00'],
                        ['old' => OrderStatus::PendingConfirmation, 'new' => OrderStatus::Confirmed, 'admin_id' => $admin->id, 'note' => 'Konfirmasi via WhatsApp selesai.', 'at' => '2026-10-31 17:05:00'],
                    ],
                ],
            ];

            foreach ($ordersSeed as $row) {
                $product = $productsBySlug[$row['slug']];
                $variant = $variantsByKey[$row['slug'] . '|' . $row['variant']];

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
