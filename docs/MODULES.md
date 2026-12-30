# Pembagian Modul KemahIn

Audit struktur dan kode lokal: **30 Desember 2026**. Setiap file memiliki satu pemilik untuk tim lima orang; BASE adalah fondasi bersama dengan satu penanggung jawab integrasi yang disepakati tim. Audit ini tidak memindahkan file, memisahkan controller, atau mengimplementasikan fitur.

### Verifikasi ulang sumber dan GitHub

Pemeriksaan ulang pada **30 Desember 2026** menemukan bahwa GitHub sudah memiliki branch `main`, sedangkan folder sumber lokal masih pada branch `main` tanpa commit. Bagian **Hasil Langkah 0** di bawah adalah catatan pemeriksaan sebelumnya, bukan keadaan remote saat ini.

- Tip `main` GitHub saat diperiksa: `f970a79544b2e8b7868128c94279450bfcacefdf` (`docs: restore module manifests and base documents`). Pemeriksaan memakai `git ls-remote` dan clone terpisah; metadata Git sumber tidak diubah.
- Enam manifest berisi **215 path unik**. Semuanya tersedia pada sumber dan menjadi file tracked di GitHub, tanpa path tambahan, hilang, atau kepemilikan ganda.
- Sebelum perbaikan aplikasi dalam pemeriksaan ulang, **214 dari 215 file sumber identik secara byte dengan GitHub**. Perbedaannya hanya `prompt.md`: versi lokal menempatkan `ubayxx` pada Modul 4 dan `parakaaa` pada Modul 5; GitHub saat itu masih memakai pembagian sebaliknya.
- Petunjuk clone di `README.md` diperbaiki agar menggunakan `https://github.com/jemtod/Kemahin.git` dan direktori `Kemahin`. Perubahan lokal berikutnya perlu melalui commit dan push tersendiri agar tersedia di GitHub.
- Pemeriksaan kesesuaian awal ini tidak membuat commit, melakukan push, atau menimpa `prompt.md`. Publikasi perbaikan yang diminta setelah audit menggunakan clone terpisah tanpa mengubah metadata Git sumber. Hasil pengujian aplikasi pada pemeriksaan ulang dicatat di `laporan.md`.

## Cakupan dan aturan hitung

- Inventaris sumber saat ini berisi **215 file**: 212 file dari audit awal, `.gitignore`, `.env.example`, serta dokumen `prompt.md`. Cakupan meliputi kode aplikasi, Laravel scaffold, konfigurasi, migrasi, factory, seeder, tes, aset, manifest/lock, dan dokumentasi; asal penulis tiap file tidak dapat dibuktikan dari history yang masih kosong.
- `README.md`, `laporan.md`, `prompt.md`, `docs/MODULES.md`, dan keenam manifest dimiliki **BASE**, sesuai arahan tindak lanjut. Manifest tetap mencatat dirinya sendiri dan setiap file hanya memiliki satu pemilik.
- Dikecualikan: `.env` dan varian konfigurasi lokal/rahasia yang diabaikan Git, metadata `.git/`, direktori alat/lingkungan `.agents/`/`.codex/`/`.aws/`, dependensi root `vendor/`/`node_modules/`, hasil build, dan data runtime. Sebelas `storage/**/.gitignore` tetap dihitung sebagai penyangga struktur; `.env.example` adalah template sumber yang boleh dilacak, bukan file rahasia.
- `resources/views/vendor/pagination/tailwind.blade.php` tetap dihitung sebagai override tampilan project, bukan dependensi root `vendor/`. Gambar dan file kosong tetap dihitung.
- Enam daftar file pada dokumen ini adalah daftar kepemilikan resmi dan identik dengan manifest terkait. Penyebutan path pada bagian relasi/catatan lintas modul bukan kepemilikan tambahan. Path yang belum ada tidak dimasukkan ke manifest.

## Hasil Langkah 0

| Pemeriksaan | Hasil |
| --- | --- |
| `git status` dan `git remote -v` awal | Keduanya gagal: `fatal: not a git repository (or any of the parent directories): .git`. |
| `.git` dan `git log --oneline -5` awal | Direktori `.git` ada tetapi kosong dan read-only; log juga gagal karena belum berupa repo valid. Hasil ini dilaporkan sebelum penghubungan. |
| Inisialisasi | `git init -b main` berhasil setelah percobaan biasa terhalang filesystem read-only dan eksekusi dengan akses di luar sandbox disetujui. Tidak ada history lama yang dibawa atau commit baru yang dibuat. |
| Remote | `origin` ditambahkan ke `https://github.com/jemtod/Kemahin.git` untuk fetch/push. Tidak ada remote lama yang ditimpa. |
| `git ls-remote origin` | Berhasil, exit 0, tanpa keluaran: remote dapat diakses dan tidak mengiklankan branch/tag/refs; diperlakukan sebagai repo kosong untuk pemeriksaan ini. |
| Autentikasi | Tidak gagal sehingga `gh auth status` tidak diperlukan. Token tidak dibaca, ditampilkan, atau disimpan. |
| Branch/history | `git branch --show-current` menghasilkan `main`; log sesudah inisialisasi menyatakan belum ada commit. Tidak ada commit, push, atau penulisan ulang history. |
| Jejak Copilot | Perintah `grep -ri "copilot\|co-authored-by" . --exclude-dir=vendor --exclude-dir=node_modules --exclude-dir=.git` selesai exit 1 tanpa kecocokan, sebelum dokumentasi audit dibuat. Tidak ada hasil yang dihapus. |
| `.gitignore` root | Pada audit awal belum ada; pada tindak lanjut sudah dibuat bersama `.env.example` dan dipetakan ke BASE. |

### Tindak lanjut dotfile dan aturan Git

`ls -a` awal tindak lanjut hanya menunjukkan direktori tersembunyi `.git/`, `.agents/`, `.aws/`, dan `.codex/`. Pada pemeriksaan berikutnya `.env` sudah ada; file itu dipertahankan, tidak dipakai sebagai sumber template, dan tidak dimasukkan inventaris sumber. File dotfile root saat ini adalah `.env` (ignored), `.env.example` (BASE), dan `.gitignore` (BASE); `.gitattributes` dan `.editorconfig` tidak ada dan tidak dibuat.

`.gitignore` memuat seluruh pola yang diminta: vendor/node_modules, .env dan .env.* kecuali .env.example, public/build/hot/storage, storage/*.key dan pail, database/*.sqlite, cache PHPUnit, IDE, .DS_Store, npm-debug.log, serta auth.json. Direktori lingkungan .agents/.aws/.codex juga diabaikan.

`.env.example` mengikuti template resmi `laravel/laravel` branch `13.x`, dengan nama KemahIn, contoh MySQL `db_kemahin` sesuai README, APP_KEY kosong, kredensial kosong/null, mail log, dan queue database. Tidak ada nilai rahasia dari .env yang disalin.

`git status --ignored` menunjukkan .env pada bagian ignored. `git ls-files --others --exclude-standard` pada pemeriksaan dotfile, sebelum penambahan prompt.md, menghasilkan **214 kandidat file sumber**, termasuk .env.example/.gitignore, tanpa .env/vendor/node_modules/public/build. `git check-ignore -v` juga membuktikan pola untuk path yang belum ada; dependensi/build tidak dibuat sekadar untuk pemeriksaan ini.

Konfigurasi Tailwind terpisah tidak ada; integrasi build/tema berada di `vite.config.js` dan `resources/css/app.css`.

## Struktur yang dibaca

| Lokasi | Peran |
| --- | --- |
| `app/` | Controller domain/auth, Form Request, middleware role, model dan relasi, layanan stok harian, provider, class layout Blade. |
| `routes/` | Route web lintas domain, route auth, perintah console contoh. |
| `database/` | Skema infrastruktur/domain, factory data uji, seeder akun/katalog/transaksi. |
| `resources/` | Halaman/komponen Blade, CSS/Tailwind, Alpine, kalender stok, pemindai QR, override pagination. |
| `tests/` | Tes auth, profil, inventaris, katalog, rental/pembayaran, pengembalian, ulasan, integrasi, dan unit contoh. |
| `config/`, `bootstrap/` | Konfigurasi Laravel, titik awal routing, alias middleware, provider, penyangga cache. |
| `public/` | Front controller, aturan Apache/robots, favicon, foto produk/pengganti, hero landing. |
| Root/penyangga storage | Manifest/lock, Vite/PHPUnit, artisan, dokumentasi, dan file pengabaian struktur. |

## BASE — Fondasi bersama

Fondasi menyediakan dependensi PHP/JavaScript, bootstrap Laravel, konfigurasi, model User dasar, skema infrastruktur, sarana pengujian, serta seluruh dokumentasi bersama. DatabaseSeeder mengatur seeder semua domain; .gitignore dan .env.example root mengatur pengabaian file lokal dan contoh konfigurasi yang boleh dilacak.

### Fungsi file dan alur nyata

- `composer.json`/`composer.lock` menetapkan dependensi Laravel, Spatie, QR, Dompdf, dan alat pengembangan; `package.json`/`package-lock.json` menetapkan Vite, Tailwind, dan Alpine. Keberadaan paket tidak membuktikan suatu fitur sudah dipakai.
- `artisan`, bootstrap, provider, `public/index.php`, serta `public/.htaccess` mengatur titik masuk, routing awal, middleware, dan provider. `Controller.php` adalah induk controller; provider dan induk ini belum menambah perilaku bisnis.
- Sepuluh file `config/` masing-masing mengatur aplikasi, auth, cache, database, filesystem, logging, mail, queue, layanan eksternal, serta session. `vite.config.js` membangun CSS/JS; `routes/console.php` berisi perintah contoh `inspire`.
- `User.php` menyediakan atribut akun, hash password, trait `HasRoles`/`Notifiable`, dan relasi rental; `UserFactory` membuat akun uji. Tiga migrasi dasar membuat tabel akun, session, cache, dan antrean.
- `DatabaseSeeder` memanggil role → user → kategori → barang → tambahan barang → rental. `phpunit.xml` memakai SQLite dalam memori, mail `array`, queue `sync`; `TestCase` adalah induk tes dan unit `ExampleTest` masih tes contoh.
- `bootstrap/cache/.gitignore` dan sebelas `storage/**/.gitignore` adalah fondasi yang dihitung, berbeda dari cache/log/unggahan/session runtime yang dikecualikan.
- `.gitignore` root melindungi konfigurasi lokal, dependensi, build, dan data runtime; `.env.example` memuat nilai kosong/contoh untuk instalasi. Dotfile root sumber lain bila ditambahkan menjadi BASE, sedangkan .env tetap diabaikan.
- `README.md` dan `laporan.md` adalah panduan/catatan project; `prompt.md` memuat lima prompt impor commit untuk tiap anggota, sedangkan `docs/MODULES.md` serta enam manifest mendokumentasikan kepemilikan. Semuanya BASE; penulisan prompt tidak menjalankan commit atau push.

### Tabel database dan relasi Eloquent

| Tabel | Fungsi dan relasi aktual |
| --- | --- |
| `users` | Username/email unik; `User::rentals()` adalah `hasMany(Rental)` melalui `rentals.user_id`. Trait Spatie menyediakan relasi role/permission yang skemanya milik Modul 1. |
| `password_reset_tokens`, `sessions` | Token memakai email sebagai primary key. Session memiliki indeks `user_id` nullable tanpa foreign key database yang dideklarasikan; tidak ada model bisnis khusus. |
| `cache`, `cache_locks` | Penyimpanan cache/lock framework, tanpa model bisnis aplikasi. |
| `jobs`, `job_batches`, `failed_jobs` | Infrastruktur antrean; belum ada job bisnis buatan aplikasi. |

### Ketergantungan

Memakai paket dari lock file. Bootstrap merujuk CheckRole milik Modul 1; relasi User menuju Rental dipakai setelah Modul 3 tersedia. DatabaseSeeder lengkap baru dijalankan setelah skema/seeder Modul 1–4 tersedia; BASE bukan aplikasi bisnis mandiri.

### Daftar file (56)

Manifest: `docs/modules/base.txt`.

```text
.env.example
.gitignore
README.md
app/Http/Controllers/Controller.php
app/Models/User.php
app/Providers/AppServiceProvider.php
artisan
bootstrap/app.php
bootstrap/cache/.gitignore
bootstrap/providers.php
composer.json
composer.lock
config/app.php
config/auth.php
config/cache.php
config/database.php
config/filesystems.php
config/logging.php
config/mail.php
config/queue.php
config/services.php
config/session.php
database/factories/UserFactory.php
database/migrations/0001_01_01_000000_create_users_table.php
database/migrations/0001_01_01_000001_create_cache_table.php
database/migrations/0001_01_01_000002_create_jobs_table.php
database/seeders/DatabaseSeeder.php
docs/MODULES.md
docs/modules/base.txt
docs/modules/modul-1.txt
docs/modules/modul-2.txt
docs/modules/modul-3.txt
docs/modules/modul-4.txt
docs/modules/modul-5.txt
laporan.md
package-lock.json
package.json
phpunit.xml
prompt.md
public/.htaccess
public/index.php
routes/console.php
storage/app/.gitignore
storage/app/private/.gitignore
storage/app/public/.gitignore
storage/framework/.gitignore
storage/framework/cache/.gitignore
storage/framework/cache/data/.gitignore
storage/framework/cache/locks/.gitignore
storage/framework/sessions/.gitignore
storage/framework/testing/.gitignore
storage/framework/views/.gitignore
storage/logs/.gitignore
tests/TestCase.php
tests/Unit/ExampleTest.php
vite.config.js
```

## Modul 1 — Auth, role, dan user

Modul ini mengelola registrasi, login dengan username atau email, logout, kata sandi, profil, CRUD pengguna, serta role/permission Spatie. Username dan email diperiksa unik, akun baru mendapat role penyewa, dan akses dibatasi melalui CheckRole serta middleware permission.

### Fungsi file dan alur nyata

- Sembilan controller `Auth/` mengatur session, registrasi, konfirmasi/ubah/reset kata sandi, dan endpoint verifikasi email. `LoginRequest` membatasi percobaan login; `routes/auth.php`, enam view auth, dan enam tes auth melengkapi alurnya.
- `UserController`/`SaveUserRequest` mengatur CRUD, pencarian/pagination, sinkronisasi role, perlindungan akun aktif dan superadmin terakhir. `ProfileController`/`ProfileUpdateRequest` beserta view/tes profil mengatur akun sendiri dan pemeriksaan riwayat sebelum penghapusan.
- `RoleController`/`SaveRoleRequest`, dua view role, `CheckRole`, migrasi permission, serta `RoleSeeder` mengelola otorisasi lintas fitur. `UserSeeder` mengisi akun demo; model Role/Permission berasal dari paket Spatie, bukan model aplikasi tersendiri.
- Redirect empat role awal sudah tersedia. Endpoint verifikasi email ada, tetapi User tidak mengimplementasikan `MustVerifyEmail` sehingga verifikasi email tidak dianggap syarat wajib aplikasi.
- Email reset password dan endpoint verifikasi tetap milik Modul 1. Email transaksi dengan queue merupakan rencana Modul 5 yang belum memiliki implementasi.

### Tabel database dan relasi Eloquent

| Tabel | Fungsi dan relasi aktual |
| --- | --- |
| `users`, `password_reset_tokens`, `sessions` | Dipakai auth/profil; skema dan model User dimiliki BASE. `User::rentals()` dipakai untuk pemeriksaan riwayat. |
| `roles`, `permissions` | Model paket Spatie dengan guard `web`; role dan permission terhubung melalui `role_has_permissions`. |
| `model_has_roles`, `model_has_permissions`, `role_has_permissions` | Trait HasRoles menyediakan relasi polimorfik User ke role/permission; role memiliki banyak permission melalui pivot. |
| `rentals`, `payments`, `return_records` | Penghapusan akun membaca rental dan referensi pemeriksa `payments.verified_by`/`return_records.checked_by`. Ini konsumsi tabel Modul 3/4, bukan kepemilikan tambahan. |

### Ketergantungan

Membutuhkan BASE untuk User, session, broker password, DB, dan paket Spatie; memakai layout Modul 5. Pemeriksaan histori akun membaca Modul 3/4. Nama route dashboard dan permission disepakati bersama pemilik domain.

### Daftar file (42)

Manifest: `docs/modules/modul-1.txt`.

```text
app/Http/Controllers/Auth/AuthenticatedSessionController.php
app/Http/Controllers/Auth/ConfirmablePasswordController.php
app/Http/Controllers/Auth/EmailVerificationNotificationController.php
app/Http/Controllers/Auth/EmailVerificationPromptController.php
app/Http/Controllers/Auth/NewPasswordController.php
app/Http/Controllers/Auth/PasswordController.php
app/Http/Controllers/Auth/PasswordResetLinkController.php
app/Http/Controllers/Auth/RegisteredUserController.php
app/Http/Controllers/Auth/VerifyEmailController.php
app/Http/Controllers/ProfileController.php
app/Http/Controllers/RoleController.php
app/Http/Controllers/UserController.php
app/Http/Middleware/CheckRole.php
app/Http/Requests/Auth/LoginRequest.php
app/Http/Requests/ProfileUpdateRequest.php
app/Http/Requests/SaveRoleRequest.php
app/Http/Requests/SaveUserRequest.php
database/migrations/2026_12_13_171947_create_permission_tables.php
database/migrations/2026_12_22_092355_grant_permissions_required_by_application_routes.php
database/migrations/2026_12_28_230002_grant_new_feature_permissions.php
database/seeders/RoleSeeder.php
database/seeders/UserSeeder.php
resources/views/auth/confirm-password.blade.php
resources/views/auth/forgot-password.blade.php
resources/views/auth/login.blade.php
resources/views/auth/register.blade.php
resources/views/auth/reset-password.blade.php
resources/views/auth/verify-email.blade.php
resources/views/profile/edit.blade.php
resources/views/profile/partials/delete-user-form.blade.php
resources/views/profile/partials/update-password-form.blade.php
resources/views/profile/partials/update-profile-information-form.blade.php
resources/views/roles/index.blade.php
resources/views/roles/permission-fields.blade.php
routes/auth.php
tests/Feature/Auth/AuthenticationTest.php
tests/Feature/Auth/EmailVerificationTest.php
tests/Feature/Auth/PasswordConfirmationTest.php
tests/Feature/Auth/PasswordResetTest.php
tests/Feature/Auth/PasswordUpdateTest.php
tests/Feature/Auth/RegistrationTest.php
tests/Feature/ProfileTest.php
```

## Modul 2 — Master data dan katalog

Modul ini mengelola kategori, barang, stok, tarif, spesifikasi opsional, dan foto melalui Storage, serta katalog publik dengan pencarian, filter, dan pagination. Ulasan ditempatkan di sini sebagai pelengkap informasi barang dengan prasyarat rental milik pengguna sudah dikembalikan.

### Fungsi file dan alur nyata

- `CategoryController`/`SaveCategoryRequest` mengatur CRUD dan slug unik; kategori berisi barang tidak dapat dihapus. `ItemController`/`SaveItemRequest` mengatur inventaris, gambar JPEG/PNG/WebP maksimal 4 MB, pembersihan/penggantian berkas, dan batas pengurangan stok terhadap puncak reservasi.
- `CatalogController::home()` memasok data landing Modul 5. `index()` mencari nama/merek/deskripsi melalui `q`, menyaring kategori serta tanggal, dan melakukan pagination 12 barang; `show()` menampilkan spesifikasi, kalender, serta pagination/sortir ulasan. Pencarian header menuju katalog, bukan indeks gabungan semua tabel.
- `Item.php` menyediakan scope/relasi ketersediaan dan accessor gambar. Prioritas foto: unggahan Storage → foto produk menurut slug nama → gambar kategori/placeholder; semua `gear-*.jpg`, placeholder, dan `images/products/` dimiliki Modul 2.
- `ItemReviewController`/`ItemReview`, migrasi, view review, dan tes mengatur rating 1–5 serta satu ulasan per pasangan rental/barang. Hak pemilik dan status `returned` diperiksa kembali dalam transaksi.
- Factory kategori/barang, tiga seeder katalog, empat migrasi domain, tiga view katalog/ulasan, dan tiga tes domain melengkapi modul. Tes inventaris juga mencakup user, tetapi file tetap satu pemilik.

### Tabel database dan relasi Eloquent

| Tabel | Fungsi dan relasi aktual |
| --- | --- |
| `categories` | `Category::items()` adalah `hasMany(Item)`; slug unik. |
| `items` | `Item::category()` adalah `belongsTo(Category)`; foreign key membatasi penghapusan kategori. Menyimpan stok, tarif, foto, kapasitas/berat/dimensi opsional. |
| `items`, `rentals`, `rental_items` | `Item::rentals()` adalah `belongsToMany(Rental, rental_items)` dengan pivot `qty`, `price_per_day`, `subtotal`, timestamps; skema transaksi milik Modul 3. |
| `item_reviews` | `Item::reviews()` adalah `hasMany(ItemReview)`; `ItemReview::item()`/`rental()` adalah `belongsTo`. Pasangan rental/item unik; penulis lewat `review.rental.user`, tanpa kolom user_id pada ulasan. |
| `users` | Identitas penulis ulasan/pemilik rental dibaca lewat relasi rental; model/skema milik BASE. |

### Ketergantungan

Membutuhkan BASE untuk DB/Storage serta Modul 1 untuk permission dan identitas pengulas. Katalog memakai Rental/RentalAvailability Modul 3; ulasan membutuhkan status hasil pengembalian Modul 4. Layout, komponen kartu, kalender JavaScript, pencarian header, dan pagination visual memakai Modul 5.

### Daftar file (42)

Manifest: `docs/modules/modul-2.txt`.

```text
app/Http/Controllers/CatalogController.php
app/Http/Controllers/CategoryController.php
app/Http/Controllers/ItemController.php
app/Http/Controllers/ItemReviewController.php
app/Http/Requests/SaveCategoryRequest.php
app/Http/Requests/SaveItemRequest.php
app/Models/Category.php
app/Models/Item.php
app/Models/ItemReview.php
database/factories/CategoryFactory.php
database/factories/ItemFactory.php
database/migrations/2026_12_13_171527_create_categories_table.php
database/migrations/2026_12_13_171528_create_items_table.php
database/migrations/2026_12_21_155900_create_item_reviews_table.php
database/migrations/2026_12_28_000000_add_optional_specifications_to_items_table.php
database/seeders/AdditionalItemSeeder.php
database/seeders/CategorySeeder.php
database/seeders/ItemSeeder.php
public/images/gear-cook.jpg
public/images/gear-light.jpg
public/images/gear-pack.jpg
public/images/gear-sleep.jpg
public/images/gear-tent.jpg
public/images/item-placeholder.jpg
public/images/products/bantal-tiup.jpg
public/images/products/carrier-45-liter.jpg
public/images/products/carrier-60-liter.jpg
public/images/products/carrier-80-liter.jpg
public/images/products/cooler-box-25-liter.jpg
public/images/products/daypack-20-liter.jpg
public/images/products/dry-bag-15-liter.jpg
public/images/products/gps-genggam.jpg
public/images/products/grill-bbq-lipat.jpg
public/images/products/hammock-parasut.jpg
public/images/products/headlamp-led-rechargeable.jpg
public/images/products/jeriken-lipat-10-liter.jpg
resources/views/catalog/index.blade.php
resources/views/catalog/show.blade.php
resources/views/reviews/create.blade.php
tests/Feature/CatalogTest.php
tests/Feature/InventoryManagementTest.php
tests/Feature/ItemReviewTest.php
```

## Modul 3 — Pemesanan sewa

Modul ini mengelola pesanan, tanggal/jumlah barang, pemeriksaan stok, perhitungan harga server, snapshot tarif, dan relasi rental_items dalam transaksi database. Implementasi memakai RentalController, SaveRentalRequest, serta RentalAvailability; tidak ada file RentalService atau StoreRentalRequest.

### Fungsi file dan alur nyata

- `SaveRentalRequest` mengatur izin, pemilik, tanggal, barang berbeda, kuantitas, dan status; total/kode tidak diterima dari klien. Penyewa hanya dapat mengubah pesanan sendiri yang masih pending dan belum memiliki pembayaran.
- `RentalController::saveRental()` memakai `DB::transaction(..., 3)` dan `lockForUpdate()`. Stok diuji terhadap puncak reservasi serentak berstatus pending/approved/rented; reservasi yang tidak bertumpuk tidak dijumlahkan sebagai beban serentak.
- Durasi inklusif: subtotal = jumlah × tarif harian × (selisih tanggal + 1). Tarif disimpan sebagai snapshot pada pivot; rental dan `items()->sync()` disimpan pada transaksi yang sama.
- `RentalAvailability::availabilityByDay()` menghasilkan stok per tanggal untuk kalender katalog. Rental, factory, dan dua migrasi membentuk data transaksi; view rental index/form serta RentalPaymentManagementTest dimiliki Modul 3 meskipun mencakup pembayaran/QR.
- Daftar histori rental memiliki q/status/pagination, tanpa filter tanggal. `RentalController` juga memuat scan/resolveScan/handover milik domain Modul 4; perubahan melalui pemilik Modul 3.
- `RentalSeeder` membuat rental sekaligus Payment/ReturnRecord demo sehingga baru dijalankan setelah Modul 4 tersedia.

### Tabel database dan relasi Eloquent

| Tabel | Fungsi dan relasi aktual |
| --- | --- |
| `rentals` | Kode unik, pemilik, tanggal, total, status. `Rental::user()` adalah `belongsTo(User)`. |
| `rental_items` | Pasangan rental/item unik, menyimpan qty/price_per_day/subtotal/timestamps. `Rental::items()` adalah `belongsToMany(Item, rental_items)`; tidak ada model pivot aplikasi tersendiri. |
| `payments`, `return_records` | `Rental::payment()` dan `returnRecord()` adalah `hasOne`; domain dimiliki Modul 4. |
| `fine_payments`, `item_reviews` | `Rental::finePayments()` dan `reviews()` adalah `hasMany`; domain masing-masing Modul 4 dan Modul 2. |
| `users`, `items` | Sumber pemilik, stok, tarif; foreign key membatasi penghapusan user/item yang masih direferensikan. |

### Ketergantungan

Membutuhkan BASE untuk DB/transaksi dan User, Modul 1 untuk auth/izin, dan Modul 2 untuk barang/harga. Relasi, index, penguncian sesudah pembayaran, serta seeder juga membaca Modul 4. Form/modal/layout memakai Modul 5.

### Daftar file (11)

Manifest: `docs/modules/modul-3.txt`.

```text
app/Http/Controllers/RentalController.php
app/Http/Requests/SaveRentalRequest.php
app/Models/Rental.php
app/Services/RentalAvailability.php
database/factories/RentalFactory.php
database/migrations/2026_12_13_171529_create_rentals_table.php
database/migrations/2026_12_13_171530_create_rental_items_table.php
database/seeders/RentalSeeder.php
resources/views/rentals/form.blade.php
resources/views/rentals/index.blade.php
tests/Feature/RentalPaymentManagementTest.php
```

## Modul 4 — Pembayaran dan pengembalian

Modul ini menangani unggahan bukti bayar, verifikasi kasir, serah terima, pemeriksaan pengembalian, dan pembayaran denda/kerusakan. QR tampil pada daftar rental dan dipindai melalui halaman khusus; bagian logika/tampilan di file Modul 3/5 tetap dikoordinasikan melalui pemilik file tersebut.

### Fungsi file dan alur nyata

- PaymentController/SavePaymentRequest/Payment, factory/migrasi, dan view payments menangani satu pembayaran utama per rental. Nominal berasal dari rental; bukti di disk public direktori payments; unggahan penyewa pending dan penolakan wajib beralasan.
- Verifikasi pembayaran tidak otomatis menyetujui rental. `RentalController::handover()` memeriksa permission dan status approved lalu mengubah status menjadi rented; method ini belum memeriksa status pembayaran.
- ReturnController/SaveReturnRequest adalah alur aktif: waktu kembali dari server, denda = hari kalender terlambat × jumlah (tarif snapshot harian × kuantitas). Kerusakan diisi pemeriksa dengan nilai nonnegatif; catatan retur dan status returned disimpan dalam satu transaksi.
- FinePaymentController/SaveFinePaymentRequest/FinePayment beserta migrasi/view mencatat jenis fine atau damage berdasarkan nominal pemeriksaan. Pembayaran terverifikasi dikunci; bukti tambahan di fine-payments dan foto kondisi di returns.
- `rentals/scan` memakai kode manual atau kamera. QR SVG pada `rentals/index` memuat kode rental melalui Simple QrCode; kamera memakai BarcodeDetector dari JavaScript Modul 5. Tidak ditemukan tiket PDF terpisah.
- ReturnManagementTest menguji denda, akses, foto, status, dan pemeriksaan ganda. ReturnRecordController, SaveReturnRecordRequest, serta returns/form adalah implementasi alternatif yang belum terhubung sebagai alur aktif; tetap dipetakan dan tidak dihapus.

### Tabel database dan relasi Eloquent

| Tabel | Fungsi dan relasi aktual |
| --- | --- |
| `payments` | Rental_id unik; `Payment::rental()` adalah belongsTo(Rental); `verifier()` adalah belongsTo(User, verified_by), nullable/nullOnDelete. |
| `return_records` | Rental_id unik; waktu kembali, hari terlambat, denda, kerusakan, catatan, foto, pemeriksa. `ReturnRecord::rental()` adalah belongsTo(Rental); `checker()` adalah belongsTo(User, checked_by), restrictOnDelete. |
| `fine_payments` | Pasangan rental_id/type unik; `FinePayment::rental()` dan `verifier()` adalah belongsTo. Ada maksimal satu pembayaran per jenis fine/damage pada rental. |
| `rentals`, `rental_items`, `items`, `users` | Sumber kode/status, snapshot tarif/jumlah, informasi barang, kasir/pemeriksa. Tidak ada tabel tiket atau tabel denda tersendiri. |

### Ketergantungan

Membutuhkan BASE untuk transaksi/Storage, Modul 1 untuk izin/verifier/checker, Modul 2 untuk barang, dan Modul 3 untuk rental/pivot/snapshot/kode/status. Layout/JS kamera dari Modul 5. Perubahan tiket, scan, dan handover pada RentalController/rentals index diajukan ke Modul 3.

### Daftar file (23)

Manifest: `docs/modules/modul-4.txt`.

```text
app/Http/Controllers/FinePaymentController.php
app/Http/Controllers/PaymentController.php
app/Http/Controllers/ReturnController.php
app/Http/Controllers/ReturnRecordController.php
app/Http/Requests/SaveFinePaymentRequest.php
app/Http/Requests/SavePaymentRequest.php
app/Http/Requests/SaveReturnRecordRequest.php
app/Http/Requests/SaveReturnRequest.php
app/Models/FinePayment.php
app/Models/Payment.php
app/Models/ReturnRecord.php
database/factories/PaymentFactory.php
database/migrations/2026_12_13_171531_create_payments_table.php
database/migrations/2026_12_13_171532_create_return_records_table.php
database/migrations/2026_12_28_230001_create_fine_payments_table.php
resources/views/fine-payments/form.blade.php
resources/views/fine-payments/index.blade.php
resources/views/payments/form.blade.php
resources/views/payments/index.blade.php
resources/views/rentals/return-form.blade.php
resources/views/rentals/scan.blade.php
resources/views/returns/form.blade.php
tests/Feature/ReturnManagementTest.php
```

## Modul 5 — Dashboard, laporan, dan tampilan

Modul ini memiliki dashboard, grafik aktivitas, landing page, layout/komponen bersama, dark mode, dan aset antarmuka. Chart.js, ekspor PDF/CSV, filter tanggal histori, serta email transaksi melalui queue tetap lingkup rencana modul ini, tetapi implementasinya belum ditemukan saat audit.

### Fungsi file dan alur nyata

- DashboardController memasok statistik per role, lima rental terbaru, agregat 12 bulan, dan distribusi status. Grafik Blade memakai batang HTML/CSS, tanpa Chart.js; nilai grafik menjumlah total pesanan, bukan penerimaan pembayaran terverifikasi.
- `routes/web.php` dimiliki Modul 5 sebagai integrator route semua domain. Welcome, camp-hero, favicon/robots, class AppLayout/GuestLayout, semua layout, dan override pagination membentuk antarmuka bersama; favicon saat ini kosong tetapi tetap dihitung.
- Semua components, termasuk item-card dan auth-session-status, dimiliki Modul 5. Dua view manage adalah CRUD generik pengguna/kategori/barang dan tidak dibagi ke beberapa grup.
- app.css menyimpan Tailwind/tema/responsivitas. app.js mendaftarkan Alpine, tema/localStorage, modal, kalender stok/pemilihan tanggal, serta pemindai QR; bagian domain dikoordinasikan dengan Modul 2–4.
- Feature/ExampleTest menguji landing, sedangkan NewFeatureTest menguji integrasi role, grafik, pembayaran tambahan, scan, dan handover. Dokumentasi README/laporan/dokumen modul dimiliki BASE.
- Belum ada route/controller/view ekspor atau email transaksi/job queue. Dompdf dan permission export_reports hanya dependensi/izin; config mail/queue tetap BASE, email auth tetap Modul 1.

### Tabel database dan relasi Eloquent

| Tabel yang dibaca | Fungsi dan relasi aktual |
| --- | --- |
| `users`, `items`, `rentals`, `payments` | Statistik dashboard; daftar terbaru memakai Rental::user(), items(), payment(). Grafik dikelompokkan menurut bulan/status dan menjumlah rentals.total_price. |
| `categories`, `item_reviews`, `rental_items` | Landing/kartu barang mengonsumsi Item::category(), reviews(), rentals() dari data CatalogController Modul 2. |
| `return_records`, `fine_payments` | Tampilan bersama/tes integrasi mengonsumsi Rental::returnRecord()/finePayments(). |
| Tidak ada tabel baru milik Modul 5 | Tidak ada model/migrasi dashboard atau laporan khusus. Infrastruktur mail/queue tetap BASE. |

### Ketergantungan

Mengintegrasikan BASE dan Modul 1–4: identitas/izin, katalog, rental, pembayaran, dan pengembalian. Sebaliknya view modul lain memakai layout/komponen Modul 5; kerangka/kontrak UI perlu disepakati awal meskipun penyelesaian dashboard/laporan berada terakhir.

### Daftar file (41)

Manifest: `docs/modules/modul-5.txt`.

```text
app/Http/Controllers/DashboardController.php
app/View/Components/AppLayout.php
app/View/Components/GuestLayout.php
public/favicon.ico
public/images/camp-hero.jpg
public/robots.txt
resources/css/app.css
resources/js/app.js
resources/views/components/application-logo.blade.php
resources/views/components/auth-session-status.blade.php
resources/views/components/danger-button.blade.php
resources/views/components/delete-modal.blade.php
resources/views/components/dropdown-link.blade.php
resources/views/components/dropdown.blade.php
resources/views/components/field.blade.php
resources/views/components/flash-message.blade.php
resources/views/components/icon.blade.php
resources/views/components/input-error.blade.php
resources/views/components/input-label.blade.php
resources/views/components/item-card.blade.php
resources/views/components/modal.blade.php
resources/views/components/nav-link.blade.php
resources/views/components/primary-button.blade.php
resources/views/components/responsive-nav-link.blade.php
resources/views/components/secondary-button.blade.php
resources/views/components/status-badge.blade.php
resources/views/components/table.blade.php
resources/views/components/text-input.blade.php
resources/views/dashboard.blade.php
resources/views/layouts/app.blade.php
resources/views/layouts/footer.blade.php
resources/views/layouts/guest.blade.php
resources/views/layouts/head.blade.php
resources/views/layouts/navigation.blade.php
resources/views/manage/form.blade.php
resources/views/manage/index.blade.php
resources/views/vendor/pagination/tailwind.blade.php
resources/views/welcome.blade.php
routes/web.php
tests/Feature/ExampleTest.php
tests/Feature/NewFeatureTest.php
```

## Urutan integrasi yang disarankan

**BASE → Modul 1 → Modul 2 → Modul 3 → Modul 4 → Modul 5.** Ini urutan penyatuan tanggung jawab, bukan klaim bahwa potongan kode saat ini bisa dijalankan secara mandiri.

| Tahap | Alasan |
| --- | --- |
| BASE | Sepakati dependensi, struktur, DB/Storage, model User, skema dasar, dan konfigurasi tes dahulu. Penanggung jawab BASE diambil dari lima anggota, bukan orang keenam. |
| Modul 1 | Identitas, role, permission, dan middleware mendasari otorisasi CRUD serta transaksi. |
| Modul 2 | Kategori/barang/stok/tarif/foto menjadi data acuan pesanan. Sepakati kontrak ketersediaan/ulasan dengan Modul 3/4. |
| Modul 3 | Rental, pivot, snapshot tarif, stok, dan transaksi menjadi landasan pembayaran/pengembalian. |
| Modul 4 | Pembayaran, serah terima, retur, denda, kerusakan, dan QR melengkapi siklus transaksi. |
| Modul 5 | Selesaikan integrasi route, dashboard, laporan yang belum ada, landing, dan tema berdasarkan kontrak domain yang stabil; usulkan pembaruan dokumentasi kepada penanggung jawab BASE. |

Dependensi balik yang perlu diperhitungkan:

- Bootstrap sudah merujuk CheckRole Modul 1; route web dan layout/komponen Modul 5 dibutuhkan fitur lain. Sepakati kerangka dan kontraknya sejak awal, lalu integrasikan perubahan domain melalui pemilik file secara bertahap; penyelesaian fitur Modul 5 tetap terakhir. Audit ini tidak memecah atau memindahkan file.
- Migrasi item_reviews Modul 2 merujuk rentals Modul 3; query katalog/Item juga membaca rental. Modul 2 belum dapat dimigrasi/diuji penuh sebagai potongan mandiri sebelum kontrak dan tabel Modul 3 tersedia.
- Rental memuat relasi pembayaran/retur; CRUD akun memeriksa histori domain lain. Jalankan migrasi lengkap sesuai timestamp asli setelah semua skema tersedia; jangan mengubah nama/timestamp migrasi.
- Seeder lengkap dijalankan sesudah seluruh skema Modul 1–4 tersedia. Pertahankan urutan DatabaseSeeder; RentalSeeder juga menulis Payment dan ReturnRecord, sehingga tidak dijalankan pada tahap Modul 3 saja.

## File lintas modul dan pencegahan konflik merge

Pemilik berikut sama dengan manifest. Kontributor domain lain mengajukan perubahan kepada pemilik file, menyepakati kontrak lebih dulu, dan menyatukan perubahan per file secara bergiliran; tidak membuat salinan atau menambahkan path itu ke manifest lain. Ini saran kerja berikutnya, bukan operasi commit/merge/push yang dilakukan audit.

| File | Pemilik tunggal | Koordinasi untuk menghindari konflik |
| --- | --- | --- |
| `routes/web.php` | Modul 5 | Masing-masing modul mengirim definisi route/nama/middleware; integrator menyatukan per domain. Pertahankan route statis scan sebelum resource/parameter rental. |
| `bootstrap/app.php` | BASE | Modul 1 mengajukan alias role/permission; satu penanggung jawab menyatukan konfigurasi bootstrap. |
| `composer.json`, `composer.lock`, `package.json`, `package-lock.json`, `vite.config.js` | BASE | Perubahan dependensi lewat satu pemilik; manifest dan lock diperbarui bersama, bukan lock diedit manual secara paralel. |
| `app/Models/User.php` dan `database/factories/UserFactory.php` | BASE | Modul 1 mengusulkan atribut auth; Modul 3 mengusulkan relasi rental. Sepakati nama atribut/relasi dahulu. |
| `database/seeders/DatabaseSeeder.php` | BASE | Domain menjaga seeder masing-masing; integrator menjaga urutan dan prasyarat tabel. |
| `database/seeders/RoleSeeder.php`; migrasi `2026_12_22_092355_grant_permissions_required_by_application_routes.php` dan `2026_12_28_230002_grant_new_feature_permissions.php` di `database/migrations/` | Modul 1 | Modul 2–5 mengirim kebutuhan permission, pemilik auth menyatukan nama dan role penerima. |
| `app/Http/Controllers/Auth/AuthenticatedSessionController.php` | Modul 1 | Sepakati nama route dashboard dengan Modul 5. Login empat role awal memakai route bernama langsung; role tambahan memakai fallback route dashboard dinamis. |
| `app/Http/Controllers/UserController.php`, `app/Http/Controllers/ProfileController.php` | Modul 1 | Pemeriksaan histori/audit transaksi disepakati dengan Modul 3/4; pertahankan perlindungan penghapusan akun. |
| `app/Http/Controllers/CatalogController.php` | Modul 2 | Method home memasok landing Modul 5; kalender memakai layanan Modul 3. Sepakati data view/JSON sebelum mengubah query. |
| `app/Models/Item.php` | Modul 2 | Modul 3 meninjau logika reservasi/pivot; Modul 5 memakai accessor gambar/rating/stok. Perubahan scope/relasi melalui pemilik. |
| `app/Http/Controllers/ItemReviewController.php` | Modul 2 | Modul 3/4 menjaga kontrak pemilik dan status returned; batasi ulasan per pasangan rental/item. |
| `app/Services/RentalAvailability.php` | Modul 3 | Hasil layanan stok harian disepakati dengan Modul 2; endpoint katalog mengeluarkan month dan days[{date, available_stock}] untuk JS Modul 5. |
| `app/Http/Controllers/RentalController.php` | Modul 3 | Modul 4 mengajukan scan/resolveScan/handover; Modul 5 mengajukan filter tanggal histori bila dikembangkan. Perubahan method disatukan bergiliran. |
| `app/Http/Requests/SaveRentalRequest.php`, `app/Models/Rental.php` | Modul 3 | Modul 4 meninjau izin handover/relasi pembayaran-retur; Modul 2 meninjau relasi ulasan. Pertahankan kontrak status/pivot. |
| `database/seeders/RentalSeeder.php` | Modul 3 | Modul 4 meninjau data Payment/ReturnRecord; satukan contoh setelah skema lengkap. |
| `resources/views/rentals/index.blade.php` | Modul 3 | Modul 4 mengajukan QR, pembayaran, dan retur; Modul 2 mengajukan tautan ulasan. Pemilik menjaga data dan izin tombol. |
| `resources/js/app.js` | Modul 5 | Modul 2/3 mengajukan kalender/tanggal, Modul 4 mengajukan kamera; sepakati fungsi Alpine yang disentuh dan satukan lewat pemilik. |
| `resources/css/app.css` dan seluruh `resources/views/layouts/`, termasuk `resources/views/layouts/app.blade.php` | Modul 5 | Sepakati tema, navigasi, slot, dan responsivitas; integrator menjaga kontrak pembungkus halaman semua modul. |
| `resources/views/manage/index.blade.php`, `resources/views/manage/form.blade.php` | Modul 5 | Modul 1/2 memasok konfigurasi resource/kolom/field; perubahan template generik disatukan tanpa duplikasi view. |
| Seluruh `resources/views/components/`, khususnya item-card dan auth-session-status | Modul 5 | Sepakati props, event, dan format data. Kartu dipakai landing/katalog; komponen bernama auth tetap komponen tampilan bersama. |
| `resources/views/vendor/pagination/tailwind.blade.php` | Modul 5 | Pagination Modul 1–4 memakai override yang sama; jaga query string/filter saat mengubahnya. |
| `tests/Feature/InventoryManagementTest.php` | Modul 2 | Modul 1 meninjau kasus user/role; Modul 2 menjaga kategori/barang/foto/stok dan fixture bersama. |
| `tests/Feature/CatalogTest.php` | Modul 2 | Juga mencakup landing, dashboard, kalender, dan lanjut sewa; koordinasikan dengan Modul 3/5. |
| `tests/Feature/RentalPaymentManagementTest.php` | Modul 3 | Modul 4 meninjau kasus pembayaran; pemilik menjaga fixture dan alur pesanan. |
| `tests/Feature/NewFeatureTest.php` | Modul 5 | Tes integrasi role/grafik/denda/scan/handover ditinjau pemilik domain terkait. |
| `README.md`, `laporan.md`, `prompt.md`, `docs/MODULES.md`, enam manifest `docs/modules/` | BASE | Inventaris dan manifest diperbarui bersamaan. Petunjuk clone README menggunakan repo Kemahin sesuai verifikasi ulang. |

## File yang penempatannya perlu keputusan

Semua file ambigu sudah diberi satu pemilik. Tabel ini menjelaskan keputusan; jumlah file belum terpetakan tetap **0**.

| File/kelompok | Keputusan dan alasan |
| --- | --- |
| User.php, UserFactory, migrasi users | BASE sebagai model/skema dasar; perilaku auth/CRUD tetap Modul 1. |
| ItemReviewController, ItemReview, migrasi item_reviews, view reviews, ItemReviewTest | Modul 2 sebagai informasi katalog; syarat transaksi selesai mengacu Modul 3/4. |
| RentalAvailability | Modul 3 karena aturan stok per tanggal adalah domain rental, walau pemanggil langsungnya katalog Modul 2. |
| RentalController, rentals/index, RentalSeeder | Modul 3; bagian QR/serah terima/pembayaran/retur dikoordinasikan Modul 4. |
| `app/Http/Controllers/ReturnRecordController.php` | Modul 4; implementasi pengembalian alternatif yang tidak dirujuk route aktif, tetap dihitung. |
| `app/Http/Requests/SaveReturnRecordRequest.php` | Modul 4; validator alternatif yang berbeda dari SaveReturnRequest aktif. |
| `resources/views/returns/form.blade.php` | Modul 4; belum ditemukan pemanggil view/include aktif. Route rentals.returns.store ada tetapi memakai ReturnController/SaveReturnRequest, sehingga nama route tidak membuktikan template ini dipakai. |
| Manage, komponen bersama, JS/CSS, override pagination | Modul 5 karena dipakai lintas halaman; tidak digandakan ke modul pemakai. |
| InventoryManagementTest, RentalPaymentManagementTest, NewFeatureTest | Masing-masing Modul 2, 3, 5, dengan satu pemilik fixture/file untuk tes lintas domain. |
| README.md, laporan.md, prompt.md, docs/MODULES.md, docs/modules/*.txt | BASE sebagai dokumentasi bersama; prompt.md tidak dimasukkan Modul 5. |
| public/favicon.ico, public/robots.txt | Modul 5 sebagai aset publik; favicon kosong tetap dihitung. |
| storage/**/.gitignore, bootstrap/cache/.gitignore | BASE sebagai penyangga struktur, bukan data runtime. |
| Tujuh keluaran audit | BASE sebagai dokumentasi, termasuk manifest yang mencatat dirinya sendiri. |

## Kesesuaian lingkup permintaan dengan implementasi

| Lingkup | Kondisi nyata dan penanggung jawab |
| --- | --- |
| RentalService / StoreRentalRequest | Tidak ada. Peran aktual tersedia pada RentalAvailability, RentalController, SaveRentalRequest milik Modul 3; path fiktif tidak dimasukkan ke manifest. |
| Auth, role, username unik | Sudah ada di Modul 1. Registrasi memakai username lowercase/maksimal 40 karakter, CRUD maksimal 255; catat perbedaan jika diseragamkan nanti. |
| Chart.js | Grafik ada lewat HTML/CSS Blade, tanpa dependency/import Chart.js. Implementasi Chart.js masih pekerjaan Modul 5 jika diwajibkan UAS. |
| Ekspor PDF/CSV | Belum ditemukan route/controller/view ekspor. Dompdf dan permission export_reports baru dependensi/izin; rencana fitur Modul 5. |
| Histori tanggal/status | Histori rental/pembayaran memiliki q/status/pagination. Filter tanggal histori belum ada; tanggal pada katalog/form adalah ketersediaan/pemesanan. Koordinasikan Modul 5 dengan pemilik controller Modul 3/4. |
| Email + queue | Reset password/endpoint verifikasi ada di Modul 1; config mail/queue/tabel jobs adalah BASE. Belum ditemukan email transaksi, custom Mailable/Job/Notification atau dispatch/ShouldQueue; rencana fitur bisnis Modul 5. |
| QR dan pengembalian | QR SVG, halaman scan, handover, retur, denda, kerusakan sudah ada. Tiket PDF terpisah belum ada; alur retur aktif memakai ReturnController. |
| .gitignore / .env.example root | Sudah dibuat pada tindak lanjut dan dimiliki BASE. .env tetap ignored dan tidak dimasukkan manifest sumber. |

## Rekap dan validasi inventaris

| Grup | Jumlah sebelumnya | Jumlah sekarang |
| --- | ---: | ---: |
| BASE | 55 | 56 |
| Modul 1 | 42 | 42 |
| Modul 2 | 42 | 42 |
| Modul 3 | 11 | 11 |
| Modul 4 | 23 | 23 |
| Modul 5 | 41 | 41 |
| **Total** | **214** | **215** |

- Pada pembaruan sebelumnya, sembilan dokumen dipindahkan dari Modul 5 dan dua dotfile ditambahkan ke BASE. Penambahan prompt.md kini membuat BASE **55 + 1 = 56**, sedangkan Modul 5 tetap **41**.
- Total sumber dalam cakupan: **214 + prompt.md = 215**; total path unik enam manifest: **215**.
- File belum terpetakan: **0**; terpetakan ganda: **0**; path fiktif/tidak ada: **0**. .env dan direktori/data yang diabaikan bukan file sumber belum terpetakan.
- Keenam daftar dokumen identik dengan manifest terkait, satu path relatif per baris tanpa komentar. .env.example dan .gitignore dapat dilacak; konfigurasi lokal/rahasia, dependensi, serta hasil build tidak muncul pada daftar kandidat Git.
- Tindak lanjut dotfile membuat dua file konfigurasi contoh/pengabaian; penyusunan prompt menambahkan prompt.md serta memperbarui dokumen pemetaan. Kode aplikasi, README, serta laporan tidak ditulis ulang. Hash .env berubah selama pekerjaan berlangsung tanpa penulisan oleh audit ini, sehingga file lokal yang sedang berubah itu dikecualikan dari klaim hash tetap; .env tidak ditimpa dan tetap ignored.
- Tes aplikasi/build tidak dijalankan; hasil tes lama dalam README/laporan bukan hasil eksekusi audit ini. Pemeriksaan hanya membuktikan kode/konfigurasi yang tersedia, bukan pengiriman email atau interaksi kamera secara langsung.
- Git tetap pada main dengan origin Kemahin; tidak ada commit/push/perubahan history.
