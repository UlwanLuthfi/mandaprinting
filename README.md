# MandaPrinting

Sistem Informasi Pemesanan dan Estimasi Harga Percetakan Online berbasis web untuk **Manda Printing**. Aplikasi ini dirancang untuk memusatkan katalog produk digital, menyediakan kalkulator estimasi harga otomatis berdasarkan dimensi cetak, memfasilitasi formulir pemesanan terstruktur beserta unggah berkas desain, memberikan panduan standar file cetak, serta menyediakan dashboard admin untuk pengelolaan transaksi dan produk.

## Arsitektur & Tech Stack

Aplikasi dibangun dengan pendekatan **Monolith Modular** agar pengembangan, pengujian, dan pemeliharaan oleh tim tetap efisien tanpa kompleksitas orkestrasi layanan terpisah.

| Lapisan | Teknologi | Keterangan | 
| :--- | :--- | :--- | 
| **Backend Framework** | Laravel 13 | Menggunakan driver bawaan `DB_CONNECTION=mariadb` dan facade `Storage` untuk manajemen foto katalog serta berkas desain pelanggan. | 
| **Runtime Bahasa** | PHP 8.5 | *Constraint* versi di `composer.json` diatur ke `^8.3` demi kompatibilitas lintas perangkat anggota tim dan peladen produksi. | 
| **Frontend & UI** | Blade, Tailwind CSS, Alpine.js, Pines UI | Komponen UI ringan berbasis *copy-paste* tanpa *vendor lock-in*, serta Alpine.js untuk kalkulasi estimasi harga instan di peramban. | 
| **Basis Data** | MariaDB (11.8 LTS / 12.x) | Menggunakan tipe data `DECIMAL` untuk presisi ukuran cetak (cm/m) dan perhitungan tarif Rupiah. | 
| **Automated Testing** | Pest | Menjalankan seluruh skenario *Unit Testing* dan *Feature Testing* menggunakan basis data **SQLite in-memory**. | 
| **Bundler & Package Manager** | Composer, pnpm (atau npm), Vite | Manajemen dependensi PHP & JavaScript serta kompilasi aset dengan *hot-reload*. | 
| **Local Development** | Mode Hybrid | PHP, Composer, dan bundler berjalan *native*; MariaDB berjalan terisolasi via **Rootless Podman** atau **Docker** (batas memori `512m`). | 

## Prasyarat Sistem (Local Development)

Pastikan perangkat pengembangan telah memenuhi kebutuhan berikut sebelum memulai instalasi:

1. **PHP 8.3+** (disarankan PHP 8.5) dengan ekstensi aktif: `pdo_mysql`, `mysqli`, `pdo_sqlite`, `sqlite3`, `gd`, `mbstring`, `fileinfo`, `iconv`, `intl`.
2. **Composer** versi terbaru.
3. **Node.js LTS** beserta **pnpm** atau **npm**.
4. **Podman** (beserta `podman-compose` dalam mode *rootless*) **atau Docker** (Docker Desktop / Docker Engine dengan plugin Compose).
5. **Git** untuk manajemen kontrol versi.

## Panduan Instalasi Lokal (Mode Hybrid)

### 1. Kloning Repositori

```bash
git clone <url-repositori-github> mandaprinting
cd mandaprinting
```

### 2. Instalasi Dependensi Backend & Frontend

Pasang seluruh paket PHP dengan Composer dan paket JavaScript menggunakan **pnpm** (atau **npm**):

```bash
# Dependensi Backend (PHP)
composer install

# Dependensi Frontend (Pilih salah satu)
pnpm install
# atau menggunakan npm:
npm install
```

### 3. Konfigurasi Environment

Salin berkas contoh konfigurasi lingkungan dan buat *application key*:

```bash
cp .env.example .env
php artisan key:generate
```

Sesuaikan pengaturan koneksi basis data pada berkas `.env` agar terhubung ke kontainer MariaDB:

```env
APP_NAME=MandaPrinting
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mariadb
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=mandaprinting
DB_USERNAME=manda_user
DB_PASSWORD=mandapassword
```

### 4. Menjalankan Kontainer Basis Data (Podman atau Docker)

Pastikan berkas `compose.yaml` sudah tersedia di direktori utama proyek, lalu jalankan layanan MariaDB di latar belakang sesuai *container engine* yang digunakan:

```bash
# Menggunakan Rootless Podman:
podman compose up -d
podman ps

# Alternatif menggunakan Docker:
docker compose up -d
docker ps
```

> **Catatan:** Berkas `compose.yaml` telah dikonfigurasi agar kompatibel penuh baik untuk Podman maupun Docker dengan pembatasan memori kontainer sebesar `512m`.

### 5. Migrasi Basis Data & Storage Link

Jalankan skema migrasi tabel, *seeder* awal (akun admin dan data produk contoh), serta tautan simbolik penyimpanan publik:

```bash
php artisan migrate --seed
php artisan storage:link
```

### 6. Menjalankan Server Pengembangan

Buka dua terminal terpisah untuk menjalankan *server* Laravel dan *bundler* Vite:

```bash
# Terminal 1: Menjalankan aplikasi Laravel
php artisan serve
```

```bash
# Terminal 2: Menjalankan Vite (Pilih sesuai package manager yang digunakan)
pnpm dev
# atau menggunakan npm:
npm run dev
```

Aplikasi kini dapat diakses melalui peramban di alamat `http://127.0.0.1:8000`.

Untuk menghentikan kontainer basis data setelah selesai bekerja:

```bash
# Podman:
podman compose down

# Docker:
docker compose down
```

## Pengujian Otomatis (Automated Testing)

Proyek ini menggunakan **Pest** untuk pengujian otomatis. Konfigurasi di `phpunit.xml` telah diarahkan ke basis data **SQLite in-memory** sehingga pengujian berjalan cepat dan terisolasi tanpa memengaruhi data pada kontainer MariaDB.

Untuk menjalankan seluruh rangkaian pengujian:

```bash
./vendor/bin/pest
```

Atau menggunakan perintah Artisan:

```bash
php artisan test
```

## Alur Kerja Git (Configuration Management)

Tim menerapkan struktur percabangan (*branching*) sebagai berikut:

* `main`: Kode stabil siap rilis yang diperbarui pada akhir setiap *sprint* (ditandai dengan *tag* versi seperti `v0.1`, `v0.2`, `v1.0`).
* `develop`: Cabang integrasi utama selama masa pengembangan *sprint*.
* `feature/*`: Cabang pengerjaan fitur spesifik (contoh: `feature/kalkulator-harga`, `feature/form-pesanan`).

**Aturan Kontribusi:**

1. Buat *branch* baru dari `develop` sebelum mulai mengerjakan fitur atau perbaikan.
2. Pastikan seluruh pengujian `./vendor/bin/pest` lulus sebelum melakukan *push*.
3. Ajukan *Pull Request* ke cabang `develop` untuk ditinjau oleh anggota tim lain sebelum digabungkan (*merge*).

## Spesifikasi Target Produksi

Untuk kebutuhan *deployment* pada layanan Shared Hosting maupun Cloud Hosting (cPanel, DirectAdmin, atau hPanel), pastikan lingkungan peladen memenuhi kriteria minimal berikut:

* **Runtime:** PHP 8.3 atau lebih baru dengan ekstensi `pdo_mysql`, `mbstring`, `fileinfo`, dan `gd`.
* **Basis Data:** MariaDB 10.6+ / 11.8 LTS.
* **Konfigurasi Unggah Berkas (`php.ini`):**

  ```ini
  upload_max_filesize = 20M
  post_max_size = 25M
  ```

* **Keamanan:** Sertifikat SSL aktif (HTTPS) serta pencadangan basis data berkala.

## Tim Pengembang (Kelompok 3 — Black Pepper)

Proyek Tugas Mata Kuliah Rekayasa Perangkat Lunak (RPL) — Program Studi Teknik Informatika, STT Terpadu Nurul Fikri:

* **Muhammad Fahri Al Fatah** (`0110225174`) — *Product Owner*
* **Ryuzan Zachry Maliq** (`0110225082`) — *Scrum Master*
* **Syifa Sakinah Sofyan** (`0110225039`) — *Media Kreatif*
* **Muhammad Dhaffa AlFatier** (`0110225034`) — *Media Kreatif*
* **Novita** (`0110225047`) — *Developer*
* **Syech Abu** (`0110225104`) — *Developer*
* **Muhammad A'qib Hadziq** (`0110225151`) — *Developer*
* **Muhammad Ulwan Luthfi Jawad** (`0110225097`) — *Developer*
