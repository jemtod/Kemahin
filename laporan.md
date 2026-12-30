# Laporan Perbaikan Halaman Pengelolaan

## Temuan yang dikerjakan

1. **Format data:** Menambahkan format kolom yang dapat dikonfigurasi untuk mata uang, angka, tanggal, badge, dan gambar. Harga sewa, stok, jumlah barang per kategori, dan role ditampilkan dengan format yang sesuai. Gambar menggunakan accessor URL model; detail barang juga memformat harga dan stok.
2. **Responsivitas:** Menyembunyikan kolom sekunder pada layar kecil dengan konfigurasi per resource dan mengurangi lebar minimum tabel untuk tampilan ponsel. Header dan isi kolom mengikuti aturan yang sama.
3. **Label resource:** Mengirim label resource secara eksplisit dari setiap controller, tidak lagi mengambilnya dengan memodifikasi judul halaman.
4. **Detail generik:** Judul record dan gambar detail sekarang menggunakan konfigurasi key, bukan asumsi bahwa semua resource adalah barang atau memiliki susunan detail yang sama. Deskripsi penghapusan juga disesuaikan per resource.
5. **Aksesibilitas:** Tombol Detail/Edit/Hapus mendapat label yang menyebut resource dan nama record. Tabel menampilkan caption sesuai resource dan tetap menggunakan header kolom semantik.

## File yang diperbarui

- `resources/views/manage/index.blade.php`
- `resources/views/components/table.blade.php`
- `app/Http/Controllers/CategoryController.php`
- `app/Http/Controllers/UserController.php`
- `app/Http/Controllers/ItemController.php`
- `tests/Feature/InventoryManagementTest.php`

## Pengujian

- `npm run build` — berhasil.
- `composer test` — berhasil: **132 tes lulus, 643 assertion, 0 gagal**.
- Ditambahkan pemeriksaan regresi untuk format harga, label aksesibilitas tombol, dan kelas kolom responsif.

## Perbaikan Halaman Detail Katalog (28 Desember 2026)

### Perubahan

1. **Keterangan foto:** Halaman detail membedakan foto barang dari gambar placeholder berdasarkan sumber gambar, bukan pola URL.
2. **Pemilihan tanggal:** Kalender menerima pilihan tanggal ambil dan kembali. Tanggal lampau dan tanggal tanpa stok dinonaktifkan. Tautan lanjut sewa membawa ID barang dan tanggal pilihan ke formulir penyewaan.
3. **Ulasan:** Daftar ulasan memakai pagination 10 ulasan per halaman dan bisa diurutkan berdasarkan tanggal terbaru, rating tertinggi, atau rating terendah. Pilihan tanggal katalog tetap dipertahankan.
4. **Spesifikasi barang:** Kapasitas, berat, dan dimensi menjadi data opsional. Staf dapat mengisinya saat mengelola barang, dan halaman katalog hanya menampilkan spesifikasi yang terisi.

### File yang diperbarui

- `resources/views/catalog/show.blade.php`
- `resources/js/app.js`
- `app/Http/Controllers/CatalogController.php`
- `app/Http/Controllers/ItemController.php`
- `app/Http/Requests/SaveItemRequest.php`
- `app/Models/Item.php`
- `database/factories/ItemFactory.php`
- `database/migrations/2026_12_28_000000_add_optional_specifications_to_items_table.php`
- `tests/Feature/CatalogTest.php`
- `tests/Feature/InventoryManagementTest.php`

### Pengujian dan pemeriksaan

- `CatalogTest`: **14 tes lulus, 83 assertion**.
- `InventoryManagementTest`: **42 tes lulus, 178 assertion**.
- `ItemReviewTest`: **3 tes lulus, 21 assertion**.
- `npm.cmd run build`: berhasil.
- Browser: halaman detail merespons HTTP 200, tidak ada error JavaScript, dan tidak ada overflow horizontal pada viewport 375 px. Pemilihan dua tanggal menghasilkan tautan sewa dengan tanggal yang sesuai.
- Suite penuh belum terkonfirmasi karena runner tidak mengembalikan ringkasan saat seluruh test dijalankan sekaligus. Test terkait fitur dijalankan terpisah dan lulus.
- Preview lokal menggunakan database SQLite sementara dan tersedia di `http://127.0.0.1:8000`.

## Verifikasi menyeluruh — 30 Desember 2026

### Perbaikan aplikasi

1. Pembayaran sewa yang sudah terverifikasi dikunci untuk seluruh role, termasuk kasir dan superadmin. Tombol serta formulir perubahan mengikuti penguncian server.
2. Akun petugas yang tercatat sebagai pemeriksa pembayaran denda atau kerusakan tidak dapat dihapus melalui pengelolaan pengguna maupun profil. Riwayat pemeriksa tetap dipertahankan.
3. Pembuatan akun dan pemberian role dijalankan dalam satu transaksi. Jika proses pendaftaran gagal, akun parsial tidak tertinggal dan username/email dapat digunakan untuk mencoba kembali.
4. Dasbor memakai permission `view_all_rentals` untuk menentukan cakupan transaksi, statistik, dan grafik. Role tambahan tanpa izin tersebut hanya menerima data penyewaannya sendiri.
5. Parameter pencarian dan pengisian awal formulir divalidasi sebelum dipakai oleh halaman pengguna, role, kategori, barang, penyewaan, pembayaran, dan pembayaran tambahan.
6. Komponen isian dan pilihan permission tetap dapat dirender setelah validasi menolak nilai array/scalar yang salah.
7. Pemindai QR mencegah pembukaan kamera ganda, menghentikan stream yang dibatalkan, mengabaikan hasil sesi lama, dan mempertahankan kode penyewaan yang sudah dimasukkan.
8. Petunjuk clone README diarahkan ke repository `jemtod/Kemahin`.
9. Login untuk role tambahan memakai rute dasbor dinamis, sehingga akun dengan role yang dibuat superadmin tidak lagi menerima HTTP 500 setelah autentikasi berhasil.

### Lingkungan dan hasil pemeriksaan

Dependensi dipasang dari lock file menggunakan PHP **8.5.4** dan Node.js **24.24.0**. `APP_KEY` lokal yang sebelumnya kosong sudah dibuat, tanpa mengganti pengaturan koneksi database. Pengujian mempunyai kunci fixture tersendiri pada `phpunit.xml`. Tautan `public/storage` sudah dibuat agar unggahan dapat ditampilkan.

| Pemeriksaan | Hasil |
| --- | --- |
| `composer test` | **159 tes lulus, 816 assertion, 0 gagal** |
| `npm run build` | Berhasil |
| `composer validate --no-check-publish` | Valid |
| `composer check-platform-reqs` | Seluruh persyaratan terpenuhi |
| `composer audit` | Tidak ada advisory atau paket abandoned pada dependensi aplikasi |
| `npm audit` | 0 kerentanan |
| Pemeriksaan sintaks PHP dan JavaScript | Lulus |
| `php artisan view:cache` | Seluruh template berhasil dikompilasi |
| `php artisan migrate:status` pada MySQL lokal | Seluruh 15 migrasi sudah dijalankan |
| Aplikasi dengan MySQL lokal | Halaman utama HTTP 200; 7 kategori dan 44 pilihan sewa tersedia |
| Akses unggahan melalui `public/storage` | HTTP 200 dengan tipe gambar yang sesuai |

Pengujian browser memakai Chromium dan database SQLite khusus di `/tmp/kemahin-audit.sqlite`. Tidak menjalankan seed atau migrasi ulang pada MySQL yang sudah berisi data. Sepuluh skenario berikut lulus tanpa error JavaScript:

1. Katalog publik, gambar, pemilihan tanggal kalender, dan lebar ponsel 375 px tanpa overflow horizontal.
2. Login serta halaman yang diizinkan untuk superadmin, kasir, staf gudang, dan penyewa.
3. Pembuatan penyewaan dengan dua barang melalui formulir dinamis.
4. Unggah bukti pembayaran oleh penyewa.
5. Verifikasi pembayaran oleh kasir dan hilangnya tindakan perubahan sesudah terverifikasi.
6. Persetujuan gudang, pencarian kode QR secara manual, serta penyerahan barang.
7. Pemeriksaan pengembalian dengan biaya kerusakan.
8. Pencatatan dan verifikasi pembayaran kerusakan.
9. Pemberian ulasan setelah pengembalian dan kemunculannya pada katalog publik.
10. Penolakan akses pengelolaan untuk role yang tidak berhak.

Pemeriksaan browser tambahan meluluskan **12 skenario CRUD dan interaksi**, sehingga totalnya **22 skenario browser**, tanpa error JavaScript. Pengguna, role tambahan, kategori, dan barang berhasil dibuat, dibaca, diperbarui, serta dihapus. Pemeriksaan juga mencakup foto dan spesifikasi barang, perlindungan kategori yang masih berisi barang, login role tambahan, cakupan dasbor, kata sandi dan foto yang tetap dipertahankan ketika tidak diganti, tema yang bertahan setelah muat ulang, menu ponsel, serta pengelolaan fokus modal dengan Tab/Shift+Tab/Escape pada layar 375 px.

Artefak pemeriksaan tersedia pada `/tmp/kemahin-browser-audit.json`, `/tmp/kemahin-browser-crud-audit.json`, dan `/tmp/kemahin-composer-test.log`. Skrip browser serta lima simulasi kamera juga disimpan di `/tmp` untuk pemeriksaan ulang.

Lima simulasi kamera juga lulus: pembukaan berulang, izin yang dibatalkan, respons sesi lama, kegagalan pemutaran video, serta pemindaian yang hanya mengirim formulir sekali. Kamera fisik dan pengiriman email melalui penyedia eksternal belum diuji. Konfigurasi email lokal memakai log.

### Kesesuaian dengan GitHub

- Remote `main` diperiksa pada SHA `f970a79544b2e8b7868128c94279450bfcacefdf` menggunakan clone terpisah di `/tmp/kemahin-remote-audit-20261230`.
- Keenam manifest tetap berisi **215 path unik**, sama dengan seluruh file tracked di GitHub. Tidak ada file hilang, path tambahan, manifest ganda, atau file rahasia/dependensi/build yang ikut dalam daftar tersebut.
- Sebelum perbaikan ini, **214 file lokal identik dengan GitHub**. Perbedaan yang sudah ada pada `prompt.md` adalah pembagian Modul 4/5 untuk `ubayxx` dan `parakaaa`; isi tersebut dipertahankan.
- Saat audit awal selesai, folder kerja lokal berada pada branch `main` tanpa commit dan perbaikan belum dipublikasikan. Publikasi yang diminta sesudah audit dilakukan dari clone terpisah pada branch `main`, mengikuti riwayat remote tanpa mengubah metadata Git sumber.
- Publikasi mencakup 25 file perbaikan, pengujian regresi, dan dokumentasi. Perubahan pembagian anggota pada `prompt.md` yang sudah ada sebelum audit tetap terpisah. File `.env`, dependensi, hasil build, dan data runtime tidak disertakan.
- Aplikasi lokal menggunakan MySQL dan dapat dijalankan di `http://127.0.0.1:8000`. Server port 8011 digunakan khusus untuk pemeriksaan browser dengan data sementara.
