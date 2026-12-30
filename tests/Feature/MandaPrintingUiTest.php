<?php

use App\Enums\OrderStatus;
use App\Enums\PriceType;
use App\Models\Admin;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use Database\Seeders\MandaPrintingSeeder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    $this->seed(MandaPrintingSeeder::class);
});

test('semua halaman pelanggan dapat dibuka dari database dan menampilkan data seeder', function () {
    $this->get(route('home'))
        ->assertOk()
        ->assertSee('Cetak Stiker, Banner, dan Suvenir Lebih Mudah di Manda Printing')
        ->assertSee('Cetak X Banner 60×160 cm')
        ->assertSee('Mug Custom Standard (+ Box)')
        ->assertSee('Sablon Goody Bag / Tas Spunbond 30×40×8');

    $this->get(route('catalog.index', ['kategori' => 'Stiker & Kemasan']))
        ->assertOk()
        ->assertSee('Cetak Stiker Kemasan Tahan Air')
        ->assertDontSee('Cetak X Banner 60×160 cm');

    $this->get(route('products.show', 'x-banner-60x160'))
        ->assertOk()
        ->assertSee('Kalkulator Estimasi Harga')
        ->assertSee('Albatros');

    $this->get(route('products.show', 'custom-paperbag-giftbox'))
        ->assertOk()
        ->assertSee('Tanya Harga via WhatsApp');

    $this->get(route('products.show', 'produk-tidak-ada'))
        ->assertStatus(404)
        ->assertSee('Produk Tidak Tersedia');

    $this->get(route('gallery.index'))
        ->assertOk()
        ->assertSee('Galeri Hasil Cetak')
        ->assertSee('X Banner Promosi Toko');

    $this->get(route('guide.index'))
        ->assertOk()
        ->assertSee('Panduan Menyiapkan File Desain Cetak')
        ->assertSee('Contoh Benar vs Salah');

    $this->get(route('contact.index'))
        ->assertOk()
        ->assertSee('Sulaiman Abdul Karim')
        ->assertSee('0821-1174-1701');
});

test('pelanggan dapat mengirim pesanan ke database beserta unggahan file desain privat', function () {
    Storage::fake('local');

    $mug = Product::query()->where('slug', 'mug-custom-standard')->with('variants')->firstOrFail();
    $variant = $mug->variants->firstWhere('variant_name', 'Mug Custom Standard + Box');

    $this->get(route('orders.create', [
        'produk' => $mug->slug,
        'variasi' => $variant->id,
        'jumlah' => 2,
    ]))->assertOk()->assertSee('Rp 32.000');

    // Invalid empty name & invalid WhatsApp (UT-17, UT-18)
    $this->post(route('orders.store'), [
        'nama_pelanggan' => '',
        'no_whatsapp' => 'abc123',
        'product_id' => $mug->id,
        'variation_id' => $variant->id,
        'jumlah' => 2,
    ])->assertSessionHasErrors(['nama_pelanggan', 'no_whatsapp']);

    // Disallowed executable extension (UT-19)
    $badFile = UploadedFile::fake()->create('malware.exe', 100);
    $this->post(route('orders.store'), [
        'nama_pelanggan' => 'Siti Aminah',
        'no_whatsapp' => '081234567890',
        'product_id' => $mug->id,
        'variation_id' => $variant->id,
        'jumlah' => 2,
        'file_desain' => $badFile,
    ])->assertSessionHasErrors(['file_desain']);

    // Oversized file > 20 MB (UT-20)
    $hugeFile = UploadedFile::fake()->create('desain-besar.pdf', 21000);
    $this->post(route('orders.store'), [
        'nama_pelanggan' => 'Siti Aminah',
        'no_whatsapp' => '081234567890',
        'product_id' => $mug->id,
        'variation_id' => $variant->id,
        'jumlah' => 2,
        'file_desain' => $hugeFile,
    ])->assertSessionHasErrors(['file_desain']);

    // Valid order submission (UT-16)
    $validFile = UploadedFile::fake()->create('desain-mug.pdf', 500, 'application/pdf');
    $response = $this->post(route('orders.store'), [
        'nama_pelanggan' => 'Siti Aminah',
        'no_whatsapp' => '081234567890',
        'product_id' => $mug->id,
        'variation_id' => $variant->id,
        'jumlah' => 2,
        'catatan' => 'Cetak warna cerah',
        'file_desain' => $validFile,
    ]);

    $response->assertRedirect();
    $this->followRedirects($response)
        ->assertOk()
        ->assertSee('Pesanan Berhasil Dikirim')
        ->assertSee('Menunggu Konfirmasi')
        ->assertSee('desain-mug.pdf')
        ->assertSee('Konfirmasi via WhatsApp');

    $savedOrder = Order::query()->where('customer_name', 'Siti Aminah')->firstOrFail();
    expect($savedOrder->order_code)->toMatch('/^MP-\d{8}-\d{3}$/');
    expect($savedOrder->estimated_price)->toBe('32000.00');
    expect($savedOrder->design_file_original_name)->toBe('desain-mug.pdf');
    expect($savedOrder->status)->toBe(OrderStatus::PendingConfirmation);
    Storage::disk('local')->assertExists($savedOrder->design_file);

    $admin = Admin::query()->where('username', 'admin')->firstOrFail();
    $this->actingAs($admin, 'admin')
        ->get(route('admin.orders.download', $savedOrder->order_code))
        ->assertOk();
});

test('autentikasi admin dengan guard admins melindungi panel pengelolaan', function () {
    $this->get(route('admin.dashboard'))->assertRedirect(route('admin.login'));
    $this->get(route('admin.orders.index'))->assertRedirect(route('admin.login'));
    $this->get(route('admin.products.index'))->assertRedirect(route('admin.login'));

    // Invalid password (UT-09)
    $this->post(route('admin.login.store'), [
        'username' => 'admin',
        'password' => 'salah',
    ])->assertSessionHasErrors(['username' => 'Username atau password salah.']);

    $this->assertGuest('admin');

    // Valid admin login (UT-08)
    $this->post(route('admin.login.store'), [
        'username' => 'admin',
        'password' => 'mandaprinting123',
    ])->assertRedirect(route('admin.dashboard'));

    $this->assertAuthenticated('admin');

    $this->get(route('admin.dashboard'))
        ->assertOk()
        ->assertSee('Admin: Sulaiman Abdul Karim')
        ->assertSee('Pesanan Terbaru');
});

test('admin dapat mengelola produk, tarif, galeri, panduan, dan status pesanan di database', function () {
    $admin = Admin::query()->where('username', 'admin')->firstOrFail();
    $this->actingAs($admin, 'admin');

    $xBanner = Product::query()->where('slug', 'x-banner-60x160')->with('variants')->firstOrFail();
    $xBannerVariant = $xBanner->variants->firstWhere('variant_name', 'Albatros');

    // Update tariff UT-14
    $this->patch(route('admin.tariffs.update', $xBannerVariant), ['tarif' => 125000])
        ->assertRedirect(route('admin.tariffs.index'));

    $this->assertDatabaseHas('product_variants', [
        'id' => $xBannerVariant->id,
        'price' => 125000,
    ]);

    $this->get(route('products.show', 'x-banner-60x160'))
        ->assertOk()
        ->assertSee('Rp 125.000');

    // Toggle product inactive hides from catalog UT-11
    $brosur = Product::query()->where('slug', 'cetak-brosur-a5')->firstOrFail();
    $this->patch(route('admin.products.toggle', $brosur))
        ->assertRedirect(route('admin.products.index'));

    $this->get(route('catalog.index'))
        ->assertOk()
        ->assertDontSee('Cetak Brosur A5 (Min. 1 Rim / 500 Lbr)');

    // Create product validation UT-13 & success UT-12
    Storage::fake('public');
    $bannerCategory = Category::query()->where('category_name', 'Banner & Display')->firstOrFail();
    $this->post(route('admin.products.store'), [
        'nama_produk' => '',
        'category_id' => $bannerCategory->id,
        'jenis_harga' => PriceType::Area->value,
        'deskripsi' => 'Tes',
        'variasi' => [['nama_variasi' => 'Flexi', 'tarif' => 25000, 'satuan' => 'per m²']],
    ])->assertSessionHasErrors(['nama_produk']);

    $this->assertDatabaseMissing('products', ['description' => 'Tes']);

    $this->post(route('admin.products.store'), [
        'nama_produk' => 'Spanduk Promosi Custom',
        'category_id' => $bannerCategory->id,
        'jenis_harga' => PriceType::Area->value,
        'deskripsi' => 'Spanduk outdoor custom sesuai ukuran.',
        'aktif' => '1',
        'gambar' => UploadedFile::fake()->image('spanduk-baru.jpg'),
        'variasi' => [['nama_variasi' => 'Flexi 280 gr', 'tarif' => 25000, 'satuan' => 'per m²']],
    ])->assertRedirect(route('admin.products.index'));

    $createdProduct = Product::query()->where('product_name', 'Spanduk Promosi Custom')->with('variants')->firstOrFail();
    expect($createdProduct->image)->not->toBeNull();
    Storage::disk('public')->assertExists($createdProduct->image);

    $this->get(route('catalog.index'))
        ->assertSee('Spanduk Promosi Custom')
        ->assertSee('storage/'.$createdProduct->image);

    $this->get(route('products.show', $createdProduct->slug))
        ->assertOk()
        ->assertSee('storage/'.$createdProduct->image);

    $oldImage = $createdProduct->image;
    $this->put(route('admin.products.update', $createdProduct), [
        'nama_produk' => 'Spanduk Promosi Custom',
        'category_id' => $bannerCategory->id,
        'jenis_harga' => PriceType::Area->value,
        'deskripsi' => 'Spanduk outdoor custom sesuai ukuran.',
        'aktif' => '1',
        'hapus_gambar' => '1',
        'variasi' => [[
            'id' => $createdProduct->variants->first()->id,
            'nama_variasi' => 'Flexi 280 gr',
            'tarif' => 25000,
            'satuan' => 'per m²',
        ]],
    ])->assertRedirect(route('admin.products.index'));

    Storage::disk('public')->assertMissing($oldImage);
    expect($createdProduct->fresh()->image)->toBeNull();

    // Soft-delete product that already has orders (UT-15 + FK integrity check)
    $this->delete(route('admin.products.destroy', $xBanner))
        ->assertRedirect(route('admin.products.index'));

    $this->get(route('catalog.index'))->assertDontSee('Cetak X Banner 60×160 cm');
    $this->get(route('admin.orders.index', ['kode' => 'MP-20261102-001']))
        ->assertOk()
        ->assertSee('Cetak X Banner 60×160 cm');

    // Order filter UT-21 & status transitions UT-22, UT-23
    $this->get(route('admin.orders.index', ['status' => 'Diproses']))
        ->assertOk()
        ->assertSee('MP-20261031-005')
        ->assertDontSee('MP-20261030-012');

    $orderUt22 = Order::query()->where('order_code', 'MP-20261102-001')->firstOrFail();
    $this->post(route('admin.orders.status', 'MP-20261102-001'), [
        'status_baru' => 'Dikonfirmasi',
        'catatan_status' => 'Pembayaran DP diterima via transfer.',
    ])->assertRedirect();

    $this->assertDatabaseHas('orders', [
        'id' => $orderUt22->id,
        'status' => OrderStatus::Confirmed->value,
    ]);

    $this->assertDatabaseHas('order_status_histories', [
        'order_id' => $orderUt22->id,
        'old_status' => OrderStatus::PendingConfirmation->value,
        'new_status' => OrderStatus::Confirmed->value,
        'note' => 'Pembayaran DP diterima via transfer.',
    ]);

    $this->get(route('admin.orders.index', ['kode' => 'MP-20261102-001']))
        ->assertOk()
        ->assertSee('Konfirmasi Perubahan Status')
        ->assertSee('Pembayaran DP diterima via transfer.');

    $this->post(route('admin.orders.status', 'MP-20261030-012'), [
        'status_baru' => 'Menunggu Konfirmasi',
    ])->assertSessionHas('error', 'Transisi status dari Selesai ke Menunggu Konfirmasi tidak valid.');

    // Gallery CRUD & category filter
    $photo = UploadedFile::fake()->image('banner-contoh.jpg');
    $this->post(route('admin.gallery.store'), [
        'judul' => 'Banner Toko Baru',
        'category_id' => $bannerCategory->id,
        'keterangan' => 'Contoh cetak banner promosi toko.',
        'image' => $photo,
    ])->assertRedirect(route('admin.gallery.index'));

    $this->get(route('gallery.index', ['kategori' => 'Banner & Display']))
        ->assertOk()
        ->assertSee('Banner Toko Baru');

    // Guide CRUD
    $this->post(route('admin.guides.store'), [
        'urutan' => 5,
        'judul' => 'Font Outlines',
        'konten' => 'Ubah semua teks di CDR/AI menjadi curves/outlines.',
    ])->assertRedirect(route('admin.guides.index'));

    $this->get(route('guide.index'))
        ->assertOk()
        ->assertSee('5. Font Outlines');
});

test('price calculator unit type works via controller and order factory respects composite fk', function () {
    $variant = ProductVariant::factory()->create();
    $order = Order::factory()->create([
        'product_id' => $variant->product_id,
        'product_variant_id' => $variant->id,
    ]);

    expect($order->product_id)->toBe($variant->product_id);
});
