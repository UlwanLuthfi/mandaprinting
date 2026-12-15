<?php

namespace App\Support;

use Illuminate\Support\Str;
use InvalidArgumentException;

class UiPrototypeStore
{
    public const SESSION_KEY = 'manda_prototype_state';

    public const ADMIN_SESSION_KEY = 'manda_admin_user';

    /** @var array<int, string> */
    public const ORDER_STATUSES = [
        'Menunggu Konfirmasi',
        'Dikonfirmasi',
        'Diproses',
        'Selesai',
        'Dibatalkan',
    ];

    /** @var array<string, array<int, string>> */
    public const ALLOWED_TRANSITIONS = [
        'Menunggu Konfirmasi' => ['Dikonfirmasi', 'Diproses', 'Dibatalkan'],
        'Dikonfirmasi' => ['Diproses', 'Selesai', 'Dibatalkan'],
        'Diproses' => ['Selesai', 'Dibatalkan'],
        'Selesai' => [],
        'Dibatalkan' => [],
    ];

    /**
     * @return array<string, mixed>
     */
    public function state(): array
    {
        if (! session()->has(self::SESSION_KEY)) {
            session()->put(self::SESSION_KEY, $this->defaultState());
        }

        return session()->get(self::SESSION_KEY);
    }

    public function reset(): void
    {
        session()->put(self::SESSION_KEY, $this->defaultState());
    }

    /**
     * @return array<int, string>
     */
    public function categories(): array
    {
        return $this->state()['categories'];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function products(bool $onlyActive = false, ?string $category = null): array
    {
        $products = $this->state()['products'];

        return array_values(array_filter($products, function (array $product) use ($onlyActive, $category): bool {
            if ($onlyActive && ! ($product['aktif'] ?? false)) {
                return false;
            }

            if ($category !== null && $category !== '' && $category !== 'Semua' && $product['kategori'] !== $category) {
                return false;
            }

            return true;
        }));
    }

    /**
     * @return array<string, mixed>|null
     */
    public function findProductBySlug(string $slug, bool $onlyActive = true): ?array
    {
        foreach ($this->state()['products'] as $product) {
            if ($product['slug'] !== $slug) {
                continue;
            }

            if ($onlyActive && ! ($product['aktif'] ?? false)) {
                return null;
            }

            return $product;
        }

        return null;
    }

    /**
     * @return array<string, mixed>|null
     */
    public function findProductById(int $id): ?array
    {
        foreach ($this->state()['products'] as $product) {
            if ((int) $product['id'] === $id) {
                return $product;
            }
        }

        return null;
    }

    /**
     * @param  array{
     *     nama_produk: string,
     *     kategori: string,
     *     jenis_harga: string,
     *     deskripsi: string,
     *     aktif: bool,
     *     variasi: array<int, array{nama_variasi: string, tarif: int, satuan: string}>
     * }  $payload
     * @return array<string, mixed>
     */
    public function createProduct(array $payload): array
    {
        $state = $this->state();
        $nextProductId = $this->nextId($state['products']);
        $nextVariationId = $this->nextVariationId($state['products']);

        $variations = [];
        foreach ($payload['variasi'] as $row) {
            $variations[] = [
                'id' => $nextVariationId++,
                'nama_variasi' => $row['nama_variasi'],
                'tarif' => (int) $row['tarif'],
                'satuan' => $row['satuan'],
            ];
        }

        $product = [
            'id' => $nextProductId,
            'slug' => $this->uniqueSlug($payload['nama_produk'], $state['products']),
            'nama_produk' => $payload['nama_produk'],
            'kategori' => $payload['kategori'],
            'jenis_harga' => $payload['jenis_harga'],
            'deskripsi' => $payload['deskripsi'],
            'aktif' => $payload['aktif'],
            'variasi' => $variations,
        ];

        $state['products'][] = $product;
        $this->saveState($state);

        return $product;
    }

    /**
     * @param  array{
     *     nama_produk: string,
     *     kategori: string,
     *     jenis_harga: string,
     *     deskripsi: string,
     *     aktif: bool,
     *     variasi: array<int, array{id?: int|null, nama_variasi: string, tarif: int, satuan: string}>
     * }  $payload
     */
    public function updateProduct(int $id, array $payload): bool
    {
        $state = $this->state();
        $nextVariationId = $this->nextVariationId($state['products']);

        foreach ($state['products'] as $index => $product) {
            if ((int) $product['id'] !== $id) {
                continue;
            }

            $variations = [];
            foreach ($payload['variasi'] as $row) {
                $variationId = isset($row['id']) && (int) $row['id'] > 0
                    ? (int) $row['id']
                    : $nextVariationId++;

                $variations[] = [
                    'id' => $variationId,
                    'nama_variasi' => $row['nama_variasi'],
                    'tarif' => (int) $row['tarif'],
                    'satuan' => $row['satuan'],
                ];
            }

            $state['products'][$index] = [
                'id' => $product['id'],
                'slug' => $product['slug'],
                'nama_produk' => $payload['nama_produk'],
                'kategori' => $payload['kategori'],
                'jenis_harga' => $payload['jenis_harga'],
                'deskripsi' => $payload['deskripsi'],
                'aktif' => $payload['aktif'],
                'variasi' => $variations,
            ];

            $this->saveState($state);

            return true;
        }

        return false;
    }

    public function toggleProductStatus(int $id): bool
    {
        $state = $this->state();

        foreach ($state['products'] as $index => $product) {
            if ((int) $product['id'] === $id) {
                $state['products'][$index]['aktif'] = ! ($product['aktif'] ?? false);
                $this->saveState($state);

                return true;
            }
        }

        return false;
    }

    public function deleteProduct(int $id): bool
    {
        $state = $this->state();
        $filtered = array_values(array_filter(
            $state['products'],
            fn (array $product): bool => (int) $product['id'] !== $id,
        ));

        if (count($filtered) === count($state['products'])) {
            return false;
        }

        $state['products'] = $filtered;
        $this->saveState($state);

        return true;
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function allTariffs(): array
    {
        $rows = [];

        foreach ($this->state()['products'] as $product) {
            foreach ($product['variasi'] as $variation) {
                $rows[] = [
                    'id' => $variation['id'],
                    'product_id' => $product['id'],
                    'nama_produk' => $product['nama_produk'],
                    'nama_variasi' => $variation['nama_variasi'],
                    'tarif' => (int) $variation['tarif'],
                    'satuan' => $variation['satuan'],
                ];
            }
        }

        return $rows;
    }

    public function updateTariff(int $variationId, int $tariff): bool
    {
        $state = $this->state();

        foreach ($state['products'] as $pIndex => $product) {
            foreach ($product['variasi'] as $vIndex => $variation) {
                if ((int) $variation['id'] === $variationId) {
                    $state['products'][$pIndex]['variasi'][$vIndex]['tarif'] = $tariff;
                    $this->saveState($state);

                    return true;
                }
            }
        }

        return false;
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function gallery(?string $category = null): array
    {
        $items = $this->state()['gallery'];

        if ($category === null || $category === '' || $category === 'Semua') {
            return $items;
        }

        return array_values(array_filter(
            $items,
            fn (array $item): bool => $item['kategori'] === $category,
        ));
    }

    /**
     * @param  array{judul: string, kategori: string, keterangan: string}  $payload
     */
    public function createGalleryItem(array $payload): void
    {
        $state = $this->state();
        $state['gallery'][] = [
            'id' => $this->nextId($state['gallery']),
            'judul' => $payload['judul'],
            'kategori' => $payload['kategori'],
            'keterangan' => $payload['keterangan'],
        ];
        $this->saveState($state);
    }

    /**
     * @param  array{judul: string, kategori: string, keterangan: string}  $payload
     */
    public function updateGalleryItem(int $id, array $payload): bool
    {
        $state = $this->state();

        foreach ($state['gallery'] as $index => $item) {
            if ((int) $item['id'] === $id) {
                $state['gallery'][$index] = [
                    'id' => $item['id'],
                    'judul' => $payload['judul'],
                    'kategori' => $payload['kategori'],
                    'keterangan' => $payload['keterangan'],
                ];
                $this->saveState($state);

                return true;
            }
        }

        return false;
    }

    public function deleteGalleryItem(int $id): bool
    {
        $state = $this->state();
        $filtered = array_values(array_filter(
            $state['gallery'],
            fn (array $item): bool => (int) $item['id'] !== $id,
        ));

        if (count($filtered) === count($state['gallery'])) {
            return false;
        }

        $state['gallery'] = $filtered;
        $this->saveState($state);

        return true;
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function guides(): array
    {
        $guides = $this->state()['guides'];
        usort($guides, fn (array $a, array $b): int => ($a['urutan'] ?? 0) <=> ($b['urutan'] ?? 0));

        return $guides;
    }

    /**
     * @param  array{urutan: int, judul: string, konten: string}  $payload
     */
    public function createGuide(array $payload): void
    {
        $state = $this->state();
        $state['guides'][] = [
            'id' => $this->nextId($state['guides']),
            'urutan' => $payload['urutan'],
            'judul' => $payload['judul'],
            'konten' => $payload['konten'],
        ];
        $this->saveState($state);
    }

    /**
     * @param  array{urutan: int, judul: string, konten: string}  $payload
     */
    public function updateGuide(int $id, array $payload): bool
    {
        $state = $this->state();

        foreach ($state['guides'] as $index => $guide) {
            if ((int) $guide['id'] === $id) {
                $state['guides'][$index] = [
                    'id' => $guide['id'],
                    'urutan' => $payload['urutan'],
                    'judul' => $payload['judul'],
                    'konten' => $payload['konten'],
                ];
                $this->saveState($state);

                return true;
            }
        }

        return false;
    }

    public function deleteGuide(int $id): bool
    {
        $state = $this->state();
        $filtered = array_values(array_filter(
            $state['guides'],
            fn (array $guide): bool => (int) $guide['id'] !== $id,
        ));

        if (count($filtered) === count($state['guides'])) {
            return false;
        }

        $state['guides'] = $filtered;
        $this->saveState($state);

        return true;
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function orders(?string $status = null): array
    {
        $orders = $this->state()['orders'];

        if ($status === null || $status === '' || $status === 'Semua') {
            return $orders;
        }

        return array_values(array_filter(
            $orders,
            fn (array $order): bool => $order['status'] === $status,
        ));
    }

    /**
     * @return array<string, mixed>|null
     */
    public function findOrderByCode(string $code): ?array
    {
        foreach ($this->state()['orders'] as $order) {
            if ($order['kode_pesanan'] === $code) {
                return $order;
            }
        }

        return null;
    }

    /**
     * @param  array{
     *     nama_pelanggan: string,
     *     no_whatsapp: string,
     *     nama_produk: string,
     *     nama_variasi: string,
     *     jenis_harga: string,
     *     panjang_cm: float|null,
     *     lebar_cm: float|null,
     *     jumlah: int,
     *     satuan: string,
     *     estimasi_harga: int,
     *     catatan: string|null,
     *     file_desain: string|null
     * }  $payload
     * @return array<string, mixed>
     */
    public function createOrder(array $payload): array
    {
        $state = $this->state();
        $todayPrefix = 'MP-'.now()->format('Ymd').'-';
        $todayCount = count(array_filter(
            $state['orders'],
            fn (array $order): bool => str_starts_with($order['kode_pesanan'], $todayPrefix),
        ));
        $code = $todayPrefix.str_pad((string) ($todayCount + 1), 3, '0', STR_PAD_LEFT);
        $nowText = now()->format('d M Y, H:i');

        $order = [
            'id' => $this->nextId($state['orders']),
            'kode_pesanan' => $code,
            'nama_pelanggan' => $payload['nama_pelanggan'],
            'no_whatsapp' => $payload['no_whatsapp'],
            'nama_produk' => $payload['nama_produk'],
            'nama_variasi' => $payload['nama_variasi'],
            'jenis_harga' => $payload['jenis_harga'],
            'panjang_cm' => $payload['panjang_cm'],
            'lebar_cm' => $payload['lebar_cm'],
            'jumlah' => $payload['jumlah'],
            'satuan' => $payload['satuan'],
            'estimasi_harga' => $payload['estimasi_harga'],
            'catatan' => $payload['catatan'] ?? '',
            'file_desain' => $payload['file_desain'],
            'status' => 'Menunggu Konfirmasi',
            'tanggal_pesan' => $nowText,
            'riwayat_status' => [
                [
                    'status' => 'Menunggu Konfirmasi',
                    'admin' => 'Sistem',
                    'waktu' => $nowText,
                    'catatan' => 'Pesanan masuk melalui formulir website.',
                ],
            ],
        ];

        array_unshift($state['orders'], $order);
        $this->saveState($state);

        return $order;
    }

    public function updateOrderStatus(string $code, string $newStatus, string $adminName = 'Sulaiman'): array
    {
        if (! in_array($newStatus, self::ORDER_STATUSES, true)) {
            throw new InvalidArgumentException('Status pesanan tidak dikenali.');
        }

        $state = $this->state();

        foreach ($state['orders'] as $index => $order) {
            if ($order['kode_pesanan'] !== $code) {
                continue;
            }

            $currentStatus = $order['status'];
            if ($currentStatus === $newStatus) {
                return $order;
            }

            $allowed = self::ALLOWED_TRANSITIONS[$currentStatus] ?? [];
            if (! in_array($newStatus, $allowed, true)) {
                throw new InvalidArgumentException(
                    "Transisi status dari {$currentStatus} ke {$newStatus} tidak valid.",
                );
            }

            $state['orders'][$index]['status'] = $newStatus;
            $state['orders'][$index]['riwayat_status'][] = [
                'status' => $newStatus,
                'admin' => $adminName,
                'waktu' => now()->format('d M Y, H:i'),
                'catatan' => "Status diperbarui dari {$currentStatus} ke {$newStatus}.",
            ];

            $this->saveState($state);

            return $state['orders'][$index];
        }

        throw new InvalidArgumentException('Pesanan tidak ditemukan.');
    }

    /**
     * @return array<string, int>
     */
    public function orderStatusCounts(): array
    {
        $counts = array_fill_keys(self::ORDER_STATUSES, 0);

        foreach ($this->state()['orders'] as $order) {
            if (isset($counts[$order['status']])) {
                $counts[$order['status']]++;
            }
        }

        return $counts;
    }

    /**
     * @param  array<string, mixed>  $state
     */
    private function saveState(array $state): void
    {
        session()->put(self::SESSION_KEY, $state);
    }

    /**
     * @param  array<int, array<string, mixed>>  $items
     */
    private function nextId(array $items): int
    {
        $max = 0;

        foreach ($items as $item) {
            $max = max($max, (int) ($item['id'] ?? 0));
        }

        return $max + 1;
    }

    /**
     * @param  array<int, array<string, mixed>>  $products
     */
    private function nextVariationId(array $products): int
    {
        $max = 0;

        foreach ($products as $product) {
            foreach ($product['variasi'] as $variation) {
                $max = max($max, (int) ($variation['id'] ?? 0));
            }
        }

        return $max + 1;
    }

    /**
     * @param  array<int, array<string, mixed>>  $products
     */
    private function uniqueSlug(string $name, array $products): string
    {
        $base = Str::slug($name);
        $slug = $base;
        $counter = 2;
        $existing = array_column($products, 'slug');

        while (in_array($slug, $existing, true)) {
            $slug = $base.'-'.$counter++;
        }

        return $slug;
    }

    /**
     * @return array<string, mixed>
     */
    private function defaultState(): array
    {
        return [
            'categories' => ['Stiker', 'Banner', 'Suvenir'],
            'products' => [
                [
                    'id' => 1,
                    'slug' => 'banner-spanduk',
                    'nama_produk' => 'Banner / Spanduk',
                    'kategori' => 'Banner',
                    'jenis_harga' => 'luas',
                    'deskripsi' => 'Banner cetak untuk promosi, acara sekolah, dan usaha. Tersedia pilihan bahan sesuai kebutuhan.',
                    'aktif' => true,
                    'variasi' => [
                        ['id' => 1, 'nama_variasi' => 'Flexi 280 gr', 'tarif' => 25000, 'satuan' => 'per m²'],
                        ['id' => 2, 'nama_variasi' => 'Flexi 340 gr', 'tarif' => 35000, 'satuan' => 'per m²'],
                        ['id' => 3, 'nama_variasi' => 'Albatros', 'tarif' => 45000, 'satuan' => 'per m²'],
                    ],
                ],
                [
                    'id' => 2,
                    'slug' => 'stiker-vinyl',
                    'nama_produk' => 'Stiker Vinyl',
                    'kategori' => 'Stiker',
                    'jenis_harga' => 'luas',
                    'deskripsi' => 'Stiker tahan air berbahan vinyl untuk kemasan usaha, kaca toko, dan kebutuhan promosi luar ruang.',
                    'aktif' => true,
                    'variasi' => [
                        ['id' => 4, 'nama_variasi' => 'Vinyl Glossy', 'tarif' => 35000, 'satuan' => 'per m²'],
                        ['id' => 5, 'nama_variasi' => 'Vinyl Doff', 'tarif' => 40000, 'satuan' => 'per m²'],
                    ],
                ],
                [
                    'id' => 3,
                    'slug' => 'stiker-label',
                    'nama_produk' => 'Stiker Label',
                    'kategori' => 'Stiker',
                    'jenis_harga' => 'satuan',
                    'deskripsi' => 'Stiker label kemasan dicetak rapi per lembar A3+ dengan opsi potong sesuai pola.',
                    'aktif' => true,
                    'variasi' => [
                        ['id' => 6, 'nama_variasi' => 'Kertas Stiker Chromo', 'tarif' => 15000, 'satuan' => 'per lembar'],
                        ['id' => 7, 'nama_variasi' => 'Kertas Stiker Transparan', 'tarif' => 20000, 'satuan' => 'per lembar'],
                    ],
                ],
                [
                    'id' => 4,
                    'slug' => 'gantungan-kunci-akrilik',
                    'nama_produk' => 'Gantungan Kunci Akrilik',
                    'kategori' => 'Suvenir',
                    'jenis_harga' => 'satuan',
                    'deskripsi' => 'Suvenir gantungan kunci akrilik dua sisi untuk acara sekolah, komunitas, dan promosi usaha.',
                    'aktif' => true,
                    'variasi' => [
                        ['id' => 8, 'nama_variasi' => 'Akrilik 3 mm', 'tarif' => 8000, 'satuan' => 'per pcs'],
                        ['id' => 9, 'nama_variasi' => 'Akrilik 5 mm', 'tarif' => 10000, 'satuan' => 'per pcs'],
                    ],
                ],
                [
                    'id' => 5,
                    'slug' => 'gelas-custom',
                    'nama_produk' => 'Gelas Custom',
                    'kategori' => 'Suvenir',
                    'jenis_harga' => 'satuan',
                    'deskripsi' => 'Cetak logo, nama, atau ilustrasi pada gelas keramik dan beling untuk hadiah serta suvenir acara.',
                    'aktif' => true,
                    'variasi' => [
                        ['id' => 10, 'nama_variasi' => 'Gelas Keramik', 'tarif' => 30000, 'satuan' => 'per pcs'],
                        ['id' => 11, 'nama_variasi' => 'Gelas Beling', 'tarif' => 35000, 'satuan' => 'per pcs'],
                    ],
                ],
                [
                    'id' => 6,
                    'slug' => 'stiker-sekolah-tk-sd',
                    'nama_produk' => 'Stiker Sekolah (TK-SD)',
                    'kategori' => 'Stiker',
                    'jenis_harga' => 'satuan',
                    'deskripsi' => 'Stiker nama buku dan perlengkapan anak TK-SD dengan pilihan tema warna dan karakter.',
                    'aktif' => true,
                    'variasi' => [
                        ['id' => 12, 'nama_variasi' => 'Stiker Kartun', 'tarif' => 12000, 'satuan' => 'per lembar'],
                        ['id' => 13, 'nama_variasi' => 'Stiker Label Nama', 'tarif' => 14000, 'satuan' => 'per lembar'],
                    ],
                ],
            ],
            'gallery' => [
                ['id' => 1, 'judul' => 'Banner promo toko', 'kategori' => 'Banner', 'keterangan' => 'Spanduk promosi ukuran 300 × 100 cm menggunakan bahan Flexi 280 gr finishing mata ayam.'],
                ['id' => 2, 'judul' => 'Stiker kemasan', 'kategori' => 'Stiker', 'keterangan' => 'Stiker label kemasan UMKM bahan Chromo potong bulat ukuran 5 × 5 cm.'],
                ['id' => 3, 'judul' => 'Gantungan kunci akrilik', 'kategori' => 'Suvenir', 'keterangan' => 'Gantungan kunci akrilik 3 mm cetak dua sisi untuk acara kelulusan sekolah.'],
                ['id' => 4, 'judul' => 'Spanduk acara sekolah', 'kategori' => 'Banner', 'keterangan' => 'Spanduk kegiatan sekolah bahan Flexi 340 gr dengan warna tajam dan tahan cuaca.'],
                ['id' => 5, 'judul' => 'Gelas custom', 'kategori' => 'Suvenir', 'keterangan' => 'Gelas keramik cetak penuh warna untuk suvenir acara komunitas dan hadiah.'],
                ['id' => 6, 'judul' => 'Stiker label nama', 'kategori' => 'Stiker', 'keterangan' => 'Paket stiker label nama anak TK-SD tahan cipratan air untuk buku dan alat tulis.'],
                ['id' => 7, 'judul' => 'Stiker vinyl logo', 'kategori' => 'Stiker', 'keterangan' => 'Stiker vinyl glossy tahan gores untuk botol minuman dan perlengkapan usaha.'],
                ['id' => 8, 'judul' => 'Suvenir wisuda', 'kategori' => 'Suvenir', 'keterangan' => 'Paket suvenir gelas custom dan gantungan kunci akrilik untuk kenang-kenangan wisuda.'],
                ['id' => 9, 'judul' => 'Banner pameran', 'kategori' => 'Banner', 'keterangan' => 'Banner pameran berbahan Albatros dengan hasil cetak halus untuk penggunaan dalam ruang.'],
            ],
            'guides' => [
                ['id' => 1, 'urutan' => 1, 'judul' => 'Format File', 'konten' => 'Gunakan PDF, AI, CDR, atau PNG/JPG resolusi tinggi. Hindari tangkapan layar atau gambar hasil unduhan berukuran kecil.'],
                ['id' => 2, 'urutan' => 2, 'judul' => 'Resolusi (DPI)', 'konten' => 'Stiker dan suvenir minimal 300 DPI pada ukuran cetak. Banner besar minimal 100-150 DPI pada ukuran sebenarnya.'],
                ['id' => 3, 'urutan' => 3, 'judul' => 'Mode Warna', 'konten' => 'Gunakan CMYK agar warna cetak mendekati tampilan layar. Mode RGB dapat tampak berbeda saat dicetak.'],
                ['id' => 4, 'urutan' => 4, 'judul' => 'Ukuran dan Bleed', 'konten' => 'Tambahkan area bleed 3 mm di setiap sisi dan jaga teks penting minimal 5 mm dari tepi.'],
            ],
            'orders' => [
                [
                    'id' => 1,
                    'kode_pesanan' => 'MP-20261102-001',
                    'nama_pelanggan' => 'Budi Santoso',
                    'no_whatsapp' => '0812-3456-7890',
                    'nama_produk' => 'Banner / Spanduk',
                    'nama_variasi' => 'Flexi 280 gr',
                    'jenis_harga' => 'luas',
                    'panjang_cm' => 200,
                    'lebar_cm' => 100,
                    'jumlah' => 2,
                    'satuan' => 'per m²',
                    'estimasi_harga' => 100000,
                    'catatan' => 'Mohon dicetak dengan margin 3 mm dan lubang mata ayam di 4 sudut.',
                    'file_desain' => 'banner-promo.pdf',
                    'status' => 'Menunggu Konfirmasi',
                    'tanggal_pesan' => '02 Nov 2026, 09:15',
                    'riwayat_status' => [
                        ['status' => 'Menunggu Konfirmasi', 'admin' => 'Sistem', 'waktu' => '02 Nov 2026, 09:15', 'catatan' => 'Pesanan masuk melalui formulir website.'],
                    ],
                ],
                [
                    'id' => 2,
                    'kode_pesanan' => 'MP-20261030-012',
                    'nama_pelanggan' => 'Rina A.',
                    'no_whatsapp' => '0813-8821-4402',
                    'nama_produk' => 'Gelas Custom',
                    'nama_variasi' => 'Gelas Keramik',
                    'jenis_harga' => 'satuan',
                    'panjang_cm' => null,
                    'lebar_cm' => null,
                    'jumlah' => 12,
                    'satuan' => 'per pcs',
                    'estimasi_harga' => 360000,
                    'catatan' => 'Kemasan dus satuan untuk acara arisan.',
                    'file_desain' => 'desain-mug-arisan.png',
                    'status' => 'Selesai',
                    'tanggal_pesan' => '30 Okt 2026, 14:20',
                    'riwayat_status' => [
                        ['status' => 'Menunggu Konfirmasi', 'admin' => 'Sistem', 'waktu' => '30 Okt 2026, 14:20', 'catatan' => 'Pesanan masuk melalui formulir website.'],
                        ['status' => 'Dikonfirmasi', 'admin' => 'Sulaiman', 'waktu' => '30 Okt 2026, 14:45', 'catatan' => 'Pembayaran DP diterima.'],
                        ['status' => 'Diproses', 'admin' => 'Sulaiman', 'waktu' => '30 Okt 2026, 15:10', 'catatan' => 'Proses press sublimasi.'],
                        ['status' => 'Selesai', 'admin' => 'Sulaiman', 'waktu' => '31 Okt 2026, 11:00', 'catatan' => 'Pesanan siap diambil.'],
                    ],
                ],
                [
                    'id' => 3,
                    'kode_pesanan' => 'MP-20261031-005',
                    'nama_pelanggan' => 'Toko Sinar',
                    'no_whatsapp' => '0857-1122-3344',
                    'nama_produk' => 'Stiker Vinyl',
                    'nama_variasi' => 'Vinyl Glossy',
                    'jenis_harga' => 'luas',
                    'panjang_cm' => 100,
                    'lebar_cm' => 100,
                    'jumlah' => 5,
                    'satuan' => 'per m²',
                    'estimasi_harga' => 175000,
                    'catatan' => 'Potong sesuai garis luar logo.',
                    'file_desain' => 'logo-toko-sinar.cdr',
                    'status' => 'Diproses',
                    'tanggal_pesan' => '31 Okt 2026, 10:05',
                    'riwayat_status' => [
                        ['status' => 'Menunggu Konfirmasi', 'admin' => 'Sistem', 'waktu' => '31 Okt 2026, 10:05', 'catatan' => 'Pesanan masuk melalui formulir website.'],
                        ['status' => 'Dikonfirmasi', 'admin' => 'Sulaiman', 'waktu' => '31 Okt 2026, 10:30', 'catatan' => 'File CDR siap cetak.'],
                        ['status' => 'Diproses', 'admin' => 'Sulaiman', 'waktu' => '31 Okt 2026, 13:00', 'catatan' => 'Sedang proses cetak dan cutting.'],
                    ],
                ],
                [
                    'id' => 4,
                    'kode_pesanan' => 'MP-20261031-007',
                    'nama_pelanggan' => 'SDN 03 Bogor',
                    'no_whatsapp' => '0811-9001-2233',
                    'nama_produk' => 'Stiker Sekolah (TK-SD)',
                    'nama_variasi' => 'Stiker Kartun',
                    'jenis_harga' => 'satuan',
                    'panjang_cm' => null,
                    'lebar_cm' => null,
                    'jumlah' => 20,
                    'satuan' => 'per lembar',
                    'estimasi_harga' => 240000,
                    'catatan' => 'Nama siswa kelas 1A sesuai daftar terlampir.',
                    'file_desain' => 'stiker-sdn03.pdf',
                    'status' => 'Dikonfirmasi',
                    'tanggal_pesan' => '31 Okt 2026, 16:40',
                    'riwayat_status' => [
                        ['status' => 'Menunggu Konfirmasi', 'admin' => 'Sistem', 'waktu' => '31 Okt 2026, 16:40', 'catatan' => 'Pesanan masuk melalui formulir website.'],
                        ['status' => 'Dikonfirmasi', 'admin' => 'Sulaiman', 'waktu' => '31 Okt 2026, 17:05', 'catatan' => 'Konfirmasi via WhatsApp selesai.'],
                    ],
                ],
                [
                    'id' => 5,
                    'kode_pesanan' => 'MP-20261101-001',
                    'nama_pelanggan' => 'Budi Santoso',
                    'no_whatsapp' => '0812-3456-7890',
                    'nama_produk' => 'Banner / Spanduk',
                    'nama_variasi' => 'Flexi 280 gr',
                    'jenis_harga' => 'luas',
                    'panjang_cm' => 200,
                    'lebar_cm' => 100,
                    'jumlah' => 2,
                    'satuan' => 'per m²',
                    'estimasi_harga' => 100000,
                    'catatan' => 'Spanduk pembukaan gerai cabang.',
                    'file_desain' => 'banner-gerai.pdf',
                    'status' => 'Menunggu Konfirmasi',
                    'tanggal_pesan' => '01 Nov 2026, 08:30',
                    'riwayat_status' => [
                        ['status' => 'Menunggu Konfirmasi', 'admin' => 'Sistem', 'waktu' => '01 Nov 2026, 08:30', 'catatan' => 'Pesanan masuk melalui formulir website.'],
                    ],
                ],
            ],
        ];
    }
}
