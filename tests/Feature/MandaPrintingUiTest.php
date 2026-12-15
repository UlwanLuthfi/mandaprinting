<?php

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

beforeEach(function () {
    config([
        'services.demo_admin.username' => 'admin',
        'services.demo_admin.password' => Str::random(16),
    ]);
});

test('semua halaman pelanggan dapat dibuka dan menampilkan konten utama', function () {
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

test('pelanggan dapat mengisi formulir pemesanan dengan validasi file dan menerima kode pesanan', function () {
    $this->get(route('orders.create', [
        'produk' => 'banner-spanduk',
        'variasi' => 1,
        'panjang' => 200,
        'lebar' => 100,
        'jumlah' => 2,
    ]))->assertOk()->assertSee('Rp 100.000');

    // Invalid empty name & invalid WhatsApp (UT-17, UT-18)
    $this->post(route('orders.store'), [
        'nama_pelanggan' => '',
        'no_whatsapp' => 'abc123',
        'product_id' => 1,
        'variation_id' => 1,
        'panjang_cm' => 200,
        'lebar_cm' => 100,
        'jumlah' => 2,
    ])->assertSessionHasErrors(['nama_pelanggan', 'no_whatsapp']);

    // Disallowed executable extension (UT-19)
    $badFile = UploadedFile::fake()->create('malware.exe', 100);
    $this->post(route('orders.store'), [
        'nama_pelanggan' => 'Siti Aminah',
        'no_whatsapp' => '081234567890',
        'product_id' => 1,
        'variation_id' => 1,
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
        'product_id' => 1,
        'variation_id' => 1,
        'panjang_cm' => 200,
        'lebar_cm' => 100,
        'jumlah' => 2,
        'file_desain' => $hugeFile,
    ])->assertSessionHasErrors(['file_desain']);

    // Valid order submission (UT-16)
    $validFile = UploadedFile::fake()->create('spanduk-toko.pdf', 500);
    $response = $this->post(route('orders.store'), [
        'nama_pelanggan' => 'Siti Aminah',
        'no_whatsapp' => '081234567890',
        'product_id' => 1,
        'variation_id' => 1,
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
});

test('autentikasi admin melindungi seluruh halaman pengelolaan', function () {
    $username = config('services.demo_admin.username');
    $validPassword = config('services.demo_admin.password');

    $this->get(route('admin.dashboard'))->assertRedirect(route('admin.login'));
    $this->get(route('admin.orders.index'))->assertRedirect(route('admin.login'));
    $this->get(route('admin.products.index'))->assertRedirect(route('admin.login'));

    // Invalid credential scenario (UT-09)
    $this->post(route('admin.login.store'), [
        'username' => $username,
        'password' => 'invalid-' . Str::random(10),
    ])->assertSessionHasErrors(['username']);

    // Valid credential scenario (UT-08)
    $this->post(route('admin.login.store'), [
        'username' => $username,
        'password' => $validPassword,
    ])->assertRedirect(route('admin.dashboard'));

    $this->get(route('admin.dashboard'))
        ->assertOk()
        ->assertSee('Admin: Sulaiman')
        ->assertSee('Pesanan Terbaru');
});

test('admin dapat mengelola produk, tarif, galeri, panduan, dan status pesanan', function () {
    $this->post(route('admin.login.store'), [
        'username' => config('services.demo_admin.username'),
        'password' => config('services.demo_admin.password'),
    ]);

    // Update tariff UT-14
    $this->patch(route('admin.tariffs.update', 1), ['tarif' => 30000])
        ->assertRedirect(route('admin.tariffs.index'));

    $this->get(route('products.show', 'banner-spanduk'))
        ->assertOk()
        ->assertSee('Rp 30.000');

    // Toggle product inactive hides from catalog UT-11
    $this->patch(route('admin.products.toggle', 6))
        ->assertRedirect(route('admin.products.index'));

    $this->get(route('catalog.index'))
        ->assertOk()
        ->assertDontSee('Stiker Sekolah (TK-SD)');

    // Create product validation UT-13 & success UT-12
    $this->post(route('admin.products.store'), [
        'nama_produk' => '',
        'kategori' => 'Banner',
        'jenis_harga' => 'luas',
        'deskripsi' => 'Tes',
        'variasi' => [['nama_variasi' => 'Flexi', 'tarif' => 25000, 'satuan' => 'per m²']],
    ])->assertSessionHasErrors(['nama_produk']);

    $this->post(route('admin.products.store'), [
        'nama_produk' => 'X-Banner 60x160',
        'kategori' => 'Banner',
        'jenis_harga' => 'satuan',
        'deskripsi' => 'Standing banner siap pasang.',
        'aktif' => '1',
        'variasi' => [['nama_variasi' => 'Albatros + Stand', 'tarif' => 85000, 'satuan' => 'per pcs']],
    ])->assertRedirect(route('admin.products.index'));

    $this->get(route('catalog.index'))->assertSee('X-Banner 60x160');

    // Order filter UT-21 & status transitions UT-22, UT-23
    $this->get(route('admin.orders.index', ['status' => 'Diproses']))
        ->assertOk()
        ->assertSee('MP-20261031-005')
        ->assertDontSee('MP-20261030-012');

    $this->post(route('admin.orders.status', 'MP-20261102-001'), [
        'status_baru' => 'Dikonfirmasi',
    ])->assertRedirect();

    $this->get(route('admin.orders.index', ['kode' => 'MP-20261102-001']))
        ->assertOk()
        ->assertSee('Status diperbarui dari Menunggu Konfirmasi ke Dikonfirmasi.');

    $this->post(route('admin.orders.status', 'MP-20261030-012'), [
        'status_baru' => 'Menunggu Konfirmasi',
    ])->assertSessionHas('error', 'Transisi status dari Selesai ke Menunggu Konfirmasi tidak valid.');

    // Gallery & Guide pages render cleanly
    $this->get(route('admin.gallery.index'))->assertOk()->assertSee('Banner promo toko');
    $this->get(route('admin.guides.index'))->assertOk()->assertSee('Format File');

    // Reset demo restores defaults
    $this->post(route('admin.demo.reset'))->assertRedirect(route('admin.dashboard'));
    $this->get(route('catalog.index'))->assertSee('Stiker Sekolah (TK-SD)')->assertDontSee('X-Banner 60x160');
});
