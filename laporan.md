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
