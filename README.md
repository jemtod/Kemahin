# KemahIn

KemahIn adalah aplikasi web penyewaan perlengkapan berkemah. Pengunjung dapat mencari barang dan memeriksa ketersediaan tanpa masuk ke akun. Penyewa membuat pesanan dan mengunggah bukti pembayaran, kasir memverifikasi pembayaran, sedangkan staf gudang menangani inventaris, penyerahan, dan pengembalian barang.

## Daftar isi

- [Fitur dan hak akses](#fitur-dan-hak-akses)
- [Alur penyewaan](#alur-penyewaan)
- [Teknologi dan kebutuhan sistem](#teknologi-dan-kebutuhan-sistem)
- [Instalasi lokal](#instalasi-lokal)
- [Akun dan katalog demo](#akun-dan-katalog-demo)
- [Memperbarui instalasi](#memperbarui-instalasi)
- [Pengujian](#pengujian)
- [Pemindaian QR dengan kamera](#pemindaian-qr-dengan-kamera)
- [Struktur proyek](#struktur-proyek)
- [Pemecahan masalah](#pemecahan-masalah)

## Fitur dan hak akses

| Pengguna | Kemampuan utama | Halaman |
| --- | --- | --- |
| Pengunjung | Mencari barang, menyaring kategori, melihat detail, ulasan, dan kalender ketersediaan. | `/`, `/katalog`, `/katalog/{item}` |
| Superadmin | Mengelola pengguna, kategori, role, permission, dan transaksi; melihat grafik aktivitas. | `/users`, `/categories`, `/roles`, `/rentals`, `/payments`, `/fine-payments` |
| Staf gudang | Mengelola stok, tarif, dan foto; menyetujui penyewaan; menyerahkan dan memeriksa pengembalian barang. | `/items`, `/rentals`, `/rentals/scan` |
| Kasir | Membaca penyewaan dan memverifikasi pembayaran sewa, denda, serta kerusakan. | `/rentals`, `/payments`, `/fine-payments` |
| Penyewa | Mengelola pesanan dan bukti pembayaran sendiri, melihat QR penyewaan, serta memberi ulasan setelah pengembalian. | `/rentals`, `/payments` |

Tabel tersebut mengikuti permission awal di [RoleSeeder.php](database/seeders/RoleSeeder.php). Superadmin dapat mengubah permission dan membuat role tambahan melalui halaman **Role**. Pendaftaran akun baru selalu memberikan role `penyewa`.

Setelah masuk, `/dashboard` mengarahkan pengguna ke dasbor sesuai role. Halaman `/profile` menyediakan perubahan profil, kata sandi, dan penghapusan akun dengan pemeriksaan riwayat transaksi.

## Alur penyewaan

1. **Pilih barang dan tanggal.** Penyewa memeriksa kalender ketersediaan lalu memilih barang, jumlah unit, dan periode sewa. Server memeriksa kembali stok saat pesanan disimpan.
2. **Buat pesanan.** Satu pesanan dapat berisi beberapa jenis barang untuk periode yang sama. Server menghitung biaya dari tarif harian, jumlah unit, dan durasi sewa.
3. **Unggah bukti pembayaran.** Kasir memverifikasi atau menolak bukti dengan alasan. Jika bukti ditolak, penyewa perlu mengunggah bukti baru.
4. **Ambil barang.** Staf gudang mencari kode atau memindai QR penyewaan yang sudah disetujui, lalu mencatat penyerahan barang. Status berubah menjadi `rented`.
5. **Kembalikan barang.** Staf mengisi catatan kondisi, biaya kerusakan bila ada, dan foto opsional. Server menghitung keterlambatan serta denda, kemudian mengubah status menjadi `returned` setelah pemeriksaan tersimpan.
6. **Selesaikan biaya tambahan dan ulasan.** Kasir mencatat pembayaran denda atau kerusakan sesuai nominal pemeriksaan. Pemilik pesanan dapat memberi rating 1–5 dan komentar untuk barang yang sudah dikembalikan.

### Perhitungan biaya dan stok

```text
Subtotal = jumlah unit × tarif harian × jumlah hari
Denda = jumlah hari terlambat × total (tarif harian pesanan × jumlah unit)
```

Tanggal mulai dan selesai sama-sama dihitung. Dua tenda dengan tarif Rp50.000 per unit per hari untuk tanggal 10–12 Juni memiliki subtotal **2 × Rp50.000 × 3 = Rp300.000**. Tarif tersimpan pada pesanan sehingga perubahan harga katalog tidak mengubah tarif pesanan yang sudah tercatat.

Pemeriksaan stok memakai jumlah reservasi terbanyak yang berlangsung bersamaan dalam periode tersebut. Pesanan pada tanggal yang tidak bertumpuk tidak dijumlahkan sebagai pemakaian serentak. Pengembalian pada tanggal jatuh tempo tidak dikenai denda keterlambatan; biaya kerusakan dicatat terpisah.

Setelah pembayaran tercatat, penyewa tidak dapat mengubah atau menghapus pesanan. Bukti pembayaran yang sudah diverifikasi juga terkunci. Setiap barang hanya dapat diulas satu kali untuk setiap penyewaan.

## Teknologi dan kebutuhan sistem

| Bagian | Teknologi |
| --- | --- |
| Backend | Laravel 13 dan PHP |
| Antarmuka | Blade, Tailwind CSS 4, dan Alpine.js 3 |
| Build aset | Vite 8 dan npm |
| Basis data lokal | MySQL |
| Role dan permission | Spatie Laravel Permission 8 |
| Pembuatan QR | Simple QrCode 4 |
| Pengujian | PHPUnit 12 dan SQLite sementara |

Siapkan perangkat berikut sebelum instalasi:

- **PHP 8.4.1 atau lebih baru.** Pengujian proyek memakai PHP 8.5. Batas versi dependensi yang dipasang mengikuti [composer.lock](composer.lock).
- **Ekstensi PHP**, termasuk `gd` untuk dependensi QR, `pdo_mysql` untuk MySQL, dan `pdo_sqlite` untuk pengujian. Periksa kebutuhan lengkap dengan `composer check-platform-reqs` setelah dependensi terpasang.
- **Composer**, **MySQL**, dan **npm**.
- **Node.js** yang memenuhi persyaratan Vite: `^20.19.0 || >=22.12.0`. Pengujian build memakai Node.js 24.

Daftar dependensi dan skrip tersedia di [composer.json](composer.json) serta [package.json](package.json).

## Instalasi lokal

### 1. Ambil proyek dan siapkan konfigurasi

```bash
git clone https://github.com/jemtod/Project-UAS-PEMWEB.git
cd Project-UAS-PEMWEB
cp .env.example .env
```

Jika proyek sudah memiliki `.env`, pertahankan konfigurasi tersebut. Buat basis data MySQL kosong, lalu sesuaikan koneksi di `.env`:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=db_kemahin
DB_USERNAME=root
DB_PASSWORD=
```

Isi nama pengguna dan kata sandi sesuai MySQL lokal. Sesuaikan juga `APP_URL` dengan alamat aplikasi yang dipakai.

### 2. Pasang dependensi dan siapkan aplikasi

Jalankan dari direktori utama proyek:

```bash
composer install --no-interaction
composer check-platform-reqs
php artisan key:generate --no-interaction
php artisan migrate --seed --no-interaction
php artisan storage:link --no-interaction
npm ci --ignore-scripts
npm run build
```

Migrasi membuat tabel aplikasi. Seeder mengisi role, akun demo, kategori, barang, dan transaksi contoh. `storage:link` membuat tautan agar foto unggahan dari penyimpanan publik dapat ditampilkan.

Sebagai alternatif untuk **instalasi baru**, `composer run setup` memasang dependensi, membuat kunci aplikasi, menjalankan migrasi, dan membangun aset. Setelah itu, jalankan seeder serta `storage:link` secara terpisah. Gunakan langkah pembaruan di bawah untuk instalasi yang sudah berjalan karena skrip `setup` membuat ulang kunci aplikasi.

### 3. Jalankan lingkungan pengembangan

```bash
composer run dev
```

Skrip tersebut menjalankan server aplikasi, pemroses antrean, pembaca log, dan Vite. Buka alamat server aplikasi yang dicetak di terminal.

Untuk menjalankan aplikasi menggunakan aset hasil build, cukup jalankan server:

```bash
php artisan serve --no-interaction
```

## Akun dan katalog demo

### Akun untuk mencoba setiap role

Setelah menjalankan seeder pada instalasi baru, gunakan akun berikut. Semua akun pada tabel memakai kata sandi **`password`** dan hanya ditujukan untuk demonstrasi lokal.

| Role | Username | Email |
| --- | --- | --- |
| Superadmin | `admin_demo` | `admin@kemahin.test` |
| Kasir | `kasir` | `kasir@kemahin.test` |
| Staf gudang | `gudang` | `gudang@kemahin.test` |
| Penyewa | `penyewa` | `penyewa@kemahin.test` |

Login menerima username atau email. Rincian akun dan proses pengisiannya ada di [UserSeeder.php](database/seeders/UserSeeder.php).

### Isi katalog contoh

Seeder menyediakan **44 pilihan sewa dalam 7 kategori**. Angka berikut menghitung jenis barang dan paket, bukan jumlah unit stok.

| Kategori | Pilihan sewa | Contoh |
| --- | ---: | --- |
| Tenda | 8 | Tenda dome, tenda regu, tarp |
| Tidur | 7 | Kantong tidur, matras, hammock |
| Masak | 6 | Kompor, ketel, panggangan lipat |
| Carrier & Tas | 5 | Carrier, daypack, dry bag |
| Penerangan & Navigasi | 6 | Lampu kepala, kompas, GPS genggam |
| Paket Camping | 6 | Paket Solo, Berdua, Keluarga, Piknik, Dapur Lapangan, dan Tektok |
| Furnitur Camping | 6 | Kursi lipat, meja piknik, rak susun |

Setiap pilihan mempunyai tarif harian dan stok sendiri. **Stok paket dihitung terpisah dari barang satuan.** Menyewa Paket Camping Berdua mengurangi ketersediaan paket, tetapi tidak mengurangi stok tenda atau matras yang disewakan satuan.

Harga, stok, dan transaksi seeder merupakan data contoh. Jika foto unggahan belum tersedia, model [Item.php](app/Models/Item.php) memilih foto produk atau gambar pengganti dari [public/images](public/images).

## Memperbarui instalasi

Untuk instalasi yang sudah berjalan, gunakan dependensi dari lock file dan jalankan migrasi yang baru:

```bash
git pull --ff-only origin main
composer install --no-interaction
npm ci --ignore-scripts
php artisan config:clear --no-interaction
php artisan migrate --no-interaction
npm run build
```

Periksa apakah seluruh migrasi sudah dijalankan:

```bash
php artisan migrate:status --no-interaction
```

Migrasi diperlukan meskipun pengujian otomatis lulus. Pengujian memakai basis data sementara, sehingga hasil tes tidak menunjukkan apakah tabel pada MySQL lokal sudah lengkap.

Untuk menambah katalog pada instalasi lama yang sudah memiliki lima kategori awal dan 20 barang dasar, jalankan:

```bash
php artisan db:seed --class=AdditionalItemSeeder --no-interaction
```

[AdditionalItemSeeder.php](database/seeders/AdditionalItemSeeder.php) menambahkan dua kategori dan 24 pilihan sewa. Barang yang sudah ada berdasarkan namanya tetap mempertahankan harga, stok, serta foto yang tersimpan. Seeder lengkap ditujukan untuk data demo; menjalankannya kembali dapat mengisi ulang akun dan data contoh.

## Pengujian

Jalankan seluruh unit test dan feature test dengan:

```bash
composer test
```

Konfigurasi [phpunit.xml](phpunit.xml) memakai SQLite dalam memori. Ekstensi `pdo_sqlite` harus aktif. Pastikan perintah berjalan dengan konfigurasi pengujian tersebut agar tes tidak memakai basis data operasional.

Untuk memeriksa fitur tertentu, jalankan file tes yang relevan:

```bash
vendor/bin/phpunit tests/Feature/CatalogTest.php
vendor/bin/phpunit tests/Feature/InventoryManagementTest.php
vendor/bin/phpunit tests/Feature/RentalPaymentManagementTest.php
vendor/bin/phpunit tests/Feature/ReturnManagementTest.php
vendor/bin/phpunit tests/Feature/ItemReviewTest.php
vendor/bin/phpunit tests/Feature/NewFeatureTest.php
```

| Kelompok tes | Cakupan |
| --- | --- |
| Autentikasi dan profil | Pendaftaran, login, kata sandi, verifikasi email, dan perubahan akun. |
| Katalog dan inventaris | Pencarian, filter, kalender ketersediaan, stok, foto, serta hak akses pengelolaan. |
| Penyewaan dan pembayaran | Perhitungan biaya, reservasi bertumpuk, kepemilikan transaksi, unggahan bukti, dan verifikasi. |
| Pengembalian dan ulasan | Denda otomatis, kondisi barang, pembatasan status, serta kelayakan memberi ulasan. |
| Fitur tambahan | Pengelolaan role, grafik dasbor, pembayaran denda, pencarian kode QR, dan penyerahan barang. |

Periksa juga build dan dependensi:

```bash
npm run build
composer check-platform-reqs
composer audit
npm audit
```

Tes backend tidak membuka kamera fisik atau menjalankan interaksi JavaScript pada browser. Uji pemindai kamera secara langsung mengikuti panduan berikut.

## Pemindaian QR dengan kamera

1. Masuk sebagai staf gudang atau pengguna yang memiliki permission `scan_rental_qr`.
2. Buka halaman **Pindai QR** di `/rentals/scan`.
3. Gunakan aplikasi melalui `localhost` atau HTTPS, lalu tekan **Buka kamera** dan izinkan akses kamera.
4. Arahkan QR penyewaan ke kamera. Jika kode terbaca, aplikasi menampilkan rincian penyewaan. Tindakan penyerahan atau pengembalian mengikuti status pesanan dan permission pengguna.

Pemindaian memakai API browser **`BarcodeDetector`**. Browser harus menyediakan API tersebut dan mendukung format `qr_code`. Kamera yang dapat menampilkan video belum tentu dapat memindai QR apabila API pembacanya tidak tersedia.

Jika muncul pesan **Pemindaian kamera tidak didukung browser ini**, gunakan kolom **Kode penyewaan** lalu tekan **Cari penyewaan**. Input manual tetap memakai pemeriksaan kode dan hak akses yang sama. Jika kamera gagal dibuka, periksa izin situs, sambungan perangkat, dan apakah aplikasi lain sedang memakai kamera.

## Struktur proyek

Mulai penelusuran fitur dari [routes/web.php](routes/web.php). Rute menentukan controller dan middleware, Form Request memeriksa isian, model mengelola relasi, dan Blade menampilkan hasilnya.

| Bagian | Lokasi utama |
| --- | --- |
| Rute autentikasi | [routes/auth.php](routes/auth.php) dan [controller autentikasi](app/Http/Controllers/Auth) |
| Dasbor | [DashboardController.php](app/Http/Controllers/DashboardController.php) dan [dashboard.blade.php](resources/views/dashboard.blade.php) |
| Katalog dan ketersediaan | [CatalogController.php](app/Http/Controllers/CatalogController.php) dan [RentalAvailability.php](app/Services/RentalAvailability.php) |
| Pengguna, role, dan kategori | [UserController.php](app/Http/Controllers/UserController.php), [RoleController.php](app/Http/Controllers/RoleController.php), dan [CategoryController.php](app/Http/Controllers/CategoryController.php) |
| Inventaris | [ItemController.php](app/Http/Controllers/ItemController.php) dan [SaveItemRequest.php](app/Http/Requests/SaveItemRequest.php) |
| Penyewaan dan QR | [RentalController.php](app/Http/Controllers/RentalController.php) dan [SaveRentalRequest.php](app/Http/Requests/SaveRentalRequest.php) |
| Pemeriksaan pengembalian | [ReturnController.php](app/Http/Controllers/ReturnController.php) dan [SaveReturnRequest.php](app/Http/Requests/SaveReturnRequest.php) |
| Pembayaran | [PaymentController.php](app/Http/Controllers/PaymentController.php) dan [FinePaymentController.php](app/Http/Controllers/FinePaymentController.php) |
| Ulasan | [ItemReviewController.php](app/Http/Controllers/ItemReviewController.php) |
| Skema dan data contoh | [database/migrations](database/migrations) dan [database/seeders](database/seeders) |
| Pengujian | [tests/Feature](tests/Feature) dan [tests/Unit](tests/Unit) |

### Kerangka tampilan

- [AppLayout.php](app/View/Components/AppLayout.php) menghubungkan `<x-app-layout>` ke [layouts/app.blade.php](resources/views/layouts/app.blade.php).
- [GuestLayout.php](app/View/Components/GuestLayout.php) menghubungkan `<x-guest-layout>` ke [layouts/guest.blade.php](resources/views/layouts/guest.blade.php).
- [resources/views](resources/views) menyimpan halaman dan komponen Blade.
- [resources/js/app.js](resources/js/app.js) menangani tema, dialog, kalender ketersediaan, dan pemindai QR.
- [resources/css/app.css](resources/css/app.css) menyimpan gaya antarmuka.

### Relasi data

Satu pengguna dapat memiliki banyak penyewaan. Satu penyewaan berisi beberapa barang melalui tabel penghubung yang menyimpan jumlah unit, tarif harian, dan subtotal. Setiap barang berada dalam satu kategori. Penyewaan dapat memiliki satu pembayaran utama, satu catatan pengembalian, serta pembayaran tambahan untuk denda dan kerusakan. Ulasan menghubungkan barang dengan penyewaan yang sudah dikembalikan.

## Pemecahan masalah

| Gejala | Pemeriksaan dan tindakan |
| --- | --- |
| HTTP 500 dengan pesan tabel `item_reviews` atau `fine_payments` tidak ditemukan | Periksa `php artisan migrate:status --no-interaction`, lalu jalankan migrasi yang tertinggal dengan `php artisan migrate --no-interaction`. |
| Composer menyatakan `ext-gd` belum tersedia | Aktifkan GD pada PHP yang dipakai terminal. Periksa dengan `php --ri gd`, kemudian ulangi `composer check-platform-reqs`. |
| Pesan `could not find driver` saat tes | Aktifkan `pdo_sqlite` pada PHP CLI. Periksa ekstensi yang dimuat dengan `php -m`. |
| Koneksi MySQL gagal | Periksa nama basis data, layanan MySQL, dan kredensial `.env`. Setelah mengubah konfigurasi, jalankan `php artisan config:clear --no-interaction`. |
| Vite manifest tidak ditemukan atau tampilan belum mengikuti perubahan aset | Jalankan `npm run build`, atau gunakan `composer run dev` saat mengembangkan. |
| Foto unggahan tidak tampil | Jalankan `php artisan storage:link --no-interaction` dan periksa file pada penyimpanan publik. |
| Kamera menampilkan video tetapi QR tidak terbaca, atau tombol menampilkan pesan tidak didukung | Periksa dukungan `BarcodeDetector` dan format `qr_code`; gunakan input kode manual jika pembaca QR tidak tersedia. |
