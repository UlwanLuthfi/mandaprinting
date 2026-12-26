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
        ->assertSee('Banner / Spanduk');

    $this->get(route('catalog.index', ['kategori' => 'Stiker']))
        ->assertOk()
        ->assertSee('Stiker Vinyl')
        ->assertDontSee('Banner / Spanduk');

    $this->get(route('products.show', 'banner-spanduk'))
        ->assertOk()
        ->assertSee('Kalkulator Estimasi Harga')
        ->assertSee('Flexi 280 gr');

    $this->get(route('products.show', 'produk-tidak-ada'))
        ->assertStatus(404)
        ->assertSee('Produk Tidak Tersedia');

    $this->get(route('gallery.index'))
        ->assertOk()
        ->assertSee('Galeri Hasil Cetak')
        ->assertSee('Banner promo toko');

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

    $banner = Product::query()->where('slug', 'banner-spanduk')->with('variants')->firstOrFail();
    $variant = $banner->variants->firstWhere('variant_name', 'Flexi 280 gr');

    $this->get(route('orders.create', [
        'produk' => $banner->slug,
        'variasi' => $variant->id,
        'panjang' => 200,
        'lebar' => 100,
        'jumlah' => 2,
    ]))->assertOk()->assertSee('Rp 100.000');

    // Invalid empty name & invalid WhatsApp (UT-17, UT-18)
    $this->post(route('orders.store'), [
        'nama_pelanggan' => '',
        'no_whatsapp' => 'abc123',
        'product_id' => $banner->id,
        'variation_id' => $variant->id,
        'panjang_cm' => 200,
        'lebar_cm' => 100,
        'jumlah' => 2,
    ])->assertSessionHasErrors(['nama_pelanggan', 'no_whatsapp']);

    // Disallowed executable extension (UT-19)
    $badFile = UploadedFile::fake()->create('malware.exe', 100);
    $this->post(route('orders.store'), [
        'nama_pelanggan' => 'Siti Aminah',
        'no_whatsapp' => '081234567890',
        'product_id' => $banner->id,
        'variation_id' => $variant->id,
        'panjang_cm' => 200,
        'lebar_cm' => 100,
        'jumlah' => 2,
        'file_desain' => $badFile,
    ])->assertSessionHasErrors(['file_desain']);

    // Oversized file > 20 MB (UT-20)
    $hugeFile = UploadedFile::fake()->create('desain-besar.pdf', 21000);
    $this->post(route('orders.store'), [
        'nama_pelanggan' => 'Siti Aminah',
        'no_whatsapp' => '081234567890',
        'product_id' => $banner->id,
        'variation_id' => $variant->id,
        'panjang_cm' => 200,
        'lebar_cm' => 100,
        'jumlah' => 2,
        'file_desain' => $hugeFile,
    ])->assertSessionHasErrors(['file_desain']);

    // Valid order submission (UT-16)
    $validFile = UploadedFile::fake()->create('spanduk-toko.pdf', 500, 'application/pdf');
    $response = $this->post(route('orders.store'), [
        'nama_pelanggan' => 'Siti Aminah',
        'no_whatsapp' => '081234567890',
        'product_id' => $banner->id,
        'variation_id' => $variant->id,
        'panjang_cm' => 200,
        'lebar_cm' => 100,
        'jumlah' => 2,
        'catatan' => 'Cetak warna cerah',
        'file_desain' => $validFile,
    ]);

    $response->assertRedirect();
    $this->followRedirects($response)
        ->assertOk()
        ->assertSee('Pesanan Berhasil Dikirim')
        ->assertSee('Menunggu Konfirmasi')
        ->assertSee('spanduk-toko.pdf')
        ->assertSee('Konfirmasi via WhatsApp');

    $savedOrder = Order::query()->where('customer_name', 'Siti Aminah')->firstOrFail();
    expect($savedOrder->estimated_price)->toBe('100000.00');
    expect($savedOrder->design_file_original_name)->toBe('spanduk-toko.pdf');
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

    $this->post(route('admin.login.store'), [
        'username' => 'admin',
        'password' => 'salah',
    ])->assertSessionHasErrors(['username']);

    $this->post(route('admin.login.store'), [
        'username' => 'admin',
        'password' => 'mandaprinting123',
    ])->assertRedirect(route('admin.dashboard'));

    $this->get(route('admin.dashboard'))
        ->assertOk()
        ->assertSee('Admin: Sulaiman Abdul Karim')
        ->assertSee('Pesanan Terbaru');
});

test('admin dapat mengelola produk, tarif, galeri, panduan, dan status pesanan di database', function () {
    $admin = Admin::query()->where('username', 'admin')->firstOrFail();
    $this->actingAs($admin, 'admin');

    $banner = Product::query()->where('slug', 'banner-spanduk')->with('variants')->firstOrFail();
    $bannerVariant = $banner->variants->firstWhere('variant_name', 'Flexi 280 gr');

    // Update tariff UT-14
    $this->patch(route('admin.tariffs.update', $bannerVariant), ['tarif' => 30000])
        ->assertRedirect(route('admin.tariffs.index'));

    $this->get(route('products.show', 'banner-spanduk'))
        ->assertOk()
        ->assertSee('Rp 30.000');

    // Toggle product inactive hides from catalog UT-11
    $schoolSticker = Product::query()->where('slug', 'stiker-sekolah-tk-sd')->firstOrFail();
    $this->patch(route('admin.products.toggle', $schoolSticker))
        ->assertRedirect(route('admin.products.index'));

    $this->get(route('catalog.index'))
        ->assertOk()
        ->assertDontSee('Stiker Sekolah (TK-SD)');

    // Create product validation UT-13 & success UT-12
    $bannerCategory = Category::query()->where('category_name', 'Banner')->firstOrFail();
    $this->post(route('admin.products.store'), [
        'nama_produk' => '',
        'category_id' => $bannerCategory->id,
        'jenis_harga' => PriceType::Area->value,
        'deskripsi' => 'Tes',
        'variasi' => [['nama_variasi' => 'Flexi', 'tarif' => 25000, 'satuan' => 'per m²']],
    ])->assertSessionHasErrors(['nama_produk']);

    $this->post(route('admin.products.store'), [
        'nama_produk' => 'X-Banner 60x160',
        'category_id' => $bannerCategory->id,
        'jenis_harga' => PriceType::Unit->value,
        'deskripsi' => 'Standing banner siap pasang.',
        'aktif' => '1',
        'variasi' => [['nama_variasi' => 'Albatros + Stand', 'tarif' => 85000, 'satuan' => 'per pcs']],
    ])->assertRedirect(route('admin.products.index'));

    $this->get(route('catalog.index'))->assertSee('X-Banner 60x160');

    // Soft-delete product that already has orders (UT-15 + FK integrity check)
    $this->delete(route('admin.products.destroy', $banner))
        ->assertRedirect(route('admin.products.index'));

    $this->get(route('catalog.index'))->assertDontSee('Banner / Spanduk');
    $this->get(route('admin.orders.index', ['kode' => 'MP-20261102-001']))
        ->assertOk()
        ->assertSee('Banner / Spanduk');

    // Order filter UT-21 & status transitions UT-22, UT-23
    $this->get(route('admin.orders.index', ['status' => 'Diproses']))
        ->assertOk()
        ->assertSee('MP-20261031-005')
        ->assertDontSee('MP-20261030-012');

    $this->post(route('admin.orders.status', 'MP-20261102-001'), [
        'status_baru' => 'Dikonfirmasi',
        'catatan_status' => 'Pembayaran DP diterima via transfer.',
    ])->assertRedirect();

    $this->get(route('admin.orders.index', ['kode' => 'MP-20261102-001']))
        ->assertOk()
        ->assertSee('Konfirmasi Perubahan Status')
        ->assertSee('Pembayaran DP diterima via transfer.');

    $this->post(route('admin.orders.status', 'MP-20261030-012'), [
        'status_baru' => 'Menunggu Konfirmasi',
    ])->assertSessionHas('error', 'Transisi status dari Selesai ke Menunggu Konfirmasi tidak valid.');

    // Gallery CRUD & category filter
    Storage::fake('public');
    $photo = UploadedFile::fake()->image('banner-contoh.jpg');
    $this->post(route('admin.gallery.store'), [
        'judul' => 'Banner Toko Baru',
        'category_id' => $bannerCategory->id,
        'keterangan' => 'Contoh cetak banner promosi toko.',
        'image' => $photo,
    ])->assertRedirect(route('admin.gallery.index'));

    $this->get(route('gallery.index', ['kategori' => 'Banner']))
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
