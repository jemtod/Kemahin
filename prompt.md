# Lima prompt commit KemahIn

Salin **satu blok prompt sesuai akun sendiri** ke Codex atau Copilot Agent di VS Code. Pembuatan file ini tidak menjalankan commit atau push; izin commit/push di dalam blok berlaku ketika anggota menjalankan prompt tersebut nanti.

Saya menempatkan pemilik repo, `jemtod`, sebagai orang pertama. Pembagian anggota lain mengikuti nama pada foto, dengan ejaan `ubayxx` yang sudah dikonfirmasi. Ini pembagian tugas impor file yang sudah ada, bukan pembuatan ulang kode atau pengubahan author commit milik orang lain.

| Giliran | Akun GitHub | Lingkup | File | Commit yang diharapkan |
| --- | --- | --- | ---: | ---: |
| 1 | jemtod | BASE, kemudian Modul 1 | 56 + 42 = 98 | 2 |
| 2 | adhipermana23 | Modul 2 | 42 | 1 |
| 3 | bambranggg | Modul 3 | 11 | 1 |
| 4 | parakaaa | Modul 4 | 23 | 1 |
| 5 | ubayxx | Modul 5 | 41 | 1 |
| **Total** | **5 orang** | **BASE + 5 modul** | **215** | **6** |

Jalankan bergiliran: **jemtod selesai push → adhipermana23 → bambranggg → parakaaa → ubayxx**. Jangan menjalankan lima proses push secara bersamaan. Pada foto, parakaaa dan ubayxx masih memiliki undangan pending; jika belum diterima, terima undangan repo melalui akun masing-masing sebelum menjalankan bagiannya.

Setiap anggota perlu membuka **salinan sumber project lengkap dengan versi yang sama** di VS Code, termasuk `prompt.md` dan `docs/modules/*.txt` terbaru. Clone repo kosong atau repo yang baru berisi BASE belum menyediakan kode modul yang belum diimpor. Jika perlu membagikan salinan kode, jangan sertakan `.git`, `.env`/varian rahasia, `auth.json`, dependensi, build, atau data runtime; `.env.example` tetap ikut. File aplikasi dan aset yang tercantum pada manifest harus tersedia.

Semua prompt memakai **clone kerja terpisah**, sehingga sumber lengkap yang masih untracked tidak ditimpa oleh pull. Status Git folder sumber dapat tetap untracked setelah push; hasil commit berada pada clone kerja dan GitHub. Agent harus melaporkan lokasi clone, yang tetap disimpan setelah pekerjaan selesai.

Manifest menjadi batas mutlak kepemilikan. Dokumentasi dan `prompt.md` masuk BASE; `routes/web.php`, `resources/views/manage/*`, layout, komponen, serta JS/CSS bersama tetap Modul 5. File pengembalian alternatif Modul 4 tetap ikut manifest dan tidak dihapus. Fitur yang belum ada tidak dibuat saat impor ini.

## Prompt 1 — jemtod: BASE + Auth, role, dan user

Salin seluruh blok berikut.

```text
Saya menjalankan tugas ini sebagai anggota GitHub jemtod pada project Laravel KemahIn. Bantu saya mengimpor file existing milik bagian saya, membuat commit dengan identitas saya sendiri, lalu push ke repo Kemahin.

BAGIAN SAYA
- Ini giliran pertama. Akun push diharapkan jemtod; pastikan memakai akun saya, bukan akun anggota lain.
- Lingkup commit pertama: docs/modules/base.txt, berisi 56 path, termasuk README.md, laporan.md, dokumen/manifes modul, .gitignore, .env.example, dan prompt.md.
- Pesan commit pertama: chore(base): import fondasi dan dokumentasi KemahIn
- Lingkup commit kedua: docs/modules/modul-1.txt, berisi 42 path auth/role/user.
- Pesan commit kedua: feat(auth): import autentikasi role dan pengguna
- Total lingkup saya 98 path pada dua commit terpisah; jangan menggabungkan BASE dan Modul 1 menjadi satu commit, dan jangan ikut memasukkan Modul 2–5.
- Periksa kondisi remote yang sebenarnya. Jika masih kosong, clone biasa dapat memberi peringatan empty repository; itu bukan kegagalan. Jika HEAD clone belum memiliki commit dan branch awal bukan main, atur unborn branch menjadi main hanya pada clone tersebut, misalnya git symbolic-ref HEAD refs/heads/main. Jangan melakukan ini pada repo yang sudah memiliki commit.
- Jika main sudah berisi hasil impor sebelumnya, ikuti main yang ada tanpa membuat root history lain. Jika main belum ada tetapi ada branch berisi commit lain, berhenti dan laporkan. Untuk hasil yang sudah identik, jangan membuat ulang commit; jika berbeda, laporkan tanpa menimpanya.
- Salin dan stage BASE dahulu dengan docs/modules/base.txt, validasi lalu commit. Baru kemudian salin dan stage Modul 1 dengan docs/modules/modul-1.txt, validasi lalu commit. Lakukan push setelah kedua bagian selesai/terverifikasi sudah ada.
- Setelah push berhasil, laporkan bahwa adhipermana23 dapat menjalankan Prompt 2. Jangan mengirim pesan kepada siapa pun atas nama saya.

ATURAN KERJA
- Repo tujuan hanya https://github.com/jemtod/Kemahin.git, branch main. Saya mengizinkan commit dan push yang disebutkan di prompt ini setelah pemeriksaan bersih; jangan berhenti hanya untuk menawarkan rencana atau meminta izin yang sama lagi.
- Folder project yang sedang dibuka adalah SUMBER. Catat path absolutnya dan perlakukan sebagai read-only: jangan mengubah file, index, remote, branch, konfigurasi, atau history Git folder sumber. Jangan menjalankan pull di folder sumber, dan jangan membawa history lama dari sana.
- Buat clone baru di direktori sementara OS/lokasi lain yang boleh ditulis, di luar folder sumber. Jangan menggunakan direktori tujuan yang sudah berisi pekerjaan. Gunakan git clone biasa; jangan memakai --branch main ketika remote belum mempunyai branch. Kerjakan seluruh operasi penulisan Git berikutnya hanya di clone baru ini dan laporkan path-nya.
- Periksa origin, branch, status, history singkat, serta akun GitHub yang dipakai untuk push. Bila gh tersedia, gunakan pemeriksaan akun aktif tanpa --show-token; jangan menampilkan/menyimpan token atau memasukkan token pada URL. Jika undangan belum diterima atau akses tulis belum tersedia, jelaskan kendalanya.
- Author dan committer harus identitas asli saya. Periksa git config user.name dan user.email; keduanya tidak harus sama dengan teks username GitHub. Jika identitas/akun tidak jelas atau belum tersedia, tanyakan nama/email milik saya atau minta login akun yang benar. Jangan menggunakan --author, GIT_AUTHOR_*/GIT_COMMITTER_*, identitas anggota lain, tanggal palsu, konfigurasi global, atau trailer Co-authored-by otomatis. Jika perlu, konfigurasi identitas hanya secara lokal pada clone kerja dengan data saya yang sudah diketahui/diberikan.
- Baca docs/MODULES.md dan keenam manifest dari SUMBER. Path sumber dan clone harus berbeda. Untuk anggota selain orang pertama, semua manifest pada clone harus sama dengan versi sumber; jika berbeda, laporkan dan berhenti tanpa menimpanya.
- Salin hanya file yang tercantum dalam manifest lingkup saya, satu path relatif per baris. Gunakan penyalinan per file, bukan seluruh folder. Pastikan path tidak absolut, tidak mengandung .., menunjuk file yang ada, dan tidak keluar dari sumber lewat symlink. Pertahankan isi file; jangan mengedit kode, menambah fitur, menghapus kode alternatif, atau memindahkan kepemilikan.
- Jangan menyalin .git, .env/varian rahasia, auth.json, direktori lingkungan, dependensi ROOT /vendor/ dan /node_modules/, hasil /public/build/, atau data runtime. Jangan menganggap setiap direktori bernama vendor sebagai dependensi: resources/views/vendor/pagination/tailwind.blade.php adalah source Modul 5 yang harus ikut sesuai manifest. .env.example dan file .gitignore penyangga pada manifest juga boleh ikut. Jangan menampilkan isi file rahasia. Jika suatu path manifest ternyata ignored, laporkan ketidaksesuaian; jangan memakai git add -f.
- Jika file lingkup saya sudah ada pada clone dan identik dengan sumber, biarkan. Jika sudah ada tetapi isinya berbeda, laporkan perbedaannya dan berhenti; jangan menimpa kontribusi yang telah masuk. Perhitungkan normalisasi line ending Git saat membandingkan isi. Jangan mengarang file yang tidak ada di sumber.
- Sebelum staging, pastikan index clone bersih. Untuk setiap commit gunakan git --literal-pathspecs add --pathspec-from-file=docs/modules/base.txt untuk commit BASE dan git --literal-pathspecs add --pathspec-from-file=docs/modules/modul-1.txt untuk commit Modul 1, bukan git add ., git add -A, atau staging folder secara luas.
- Periksa git diff --cached --name-only, --stat, dan --check. Path staged harus tepat perubahan yang diharapkan dari manifest commit itu, tidak boleh ada path di luar lingkup atau penghapusan. Ringkas hasil staged sebelum commit. Jika tidak ada perubahan karena semua sudah identik, jangan membuat commit kosong. Jika --check menemukan masalah pada kode sumber, laporkan tanpa memformat ulang atau mengubahnya diam-diam.
- Lakukan commit baru sesuai urutan dan pesan yang diberikan. Jangan memakai amend, reset, rebase, clean, force push, penggabungan history lama, atau tindakan lain yang menulis ulang/menghapus history. Jangan mengubah branch protection. Bila perlindungan branch mengharuskan PR, laporkan dan minta keputusan sebelum mengganti alur.
- Catat tip origin/main saat mulai. Sebelum push, cek ulang tip main di remote. Jika berubah karena pihak lain atau push ditolak non-fast-forward, simpan clone dan laporkan; jangan mencoba menyelesaikannya dengan overwrite/history rewrite.
- Sesudah commit yang diperlukan selesai, push biasa dengan git push -u origin main, lalu verifikasi bahwa refs/heads/main di remote sama dengan HEAD clone. Jangan mengklaim push berhasil jika command atau verifikasinya gagal. Jangan hapus clone setelah selesai.
- Ini impor snapshot kode yang sudah tersedia. Jangan memasang dependensi, menjalankan migrasi, membuat .env/kunci, atau memperbaiki aplikasi dalam tugas ini. Aplikasi belum lengkap pada impor parsial karena ada dependensi balik antar modul; laporkan bahwa tes aplikasi/build tidak dijalankan, tanpa mengklaim semua tes lulus.

HASIL YANG HARUS DILAPORKAN
- Akun push, identitas author/committer, path sumber dan clone, branch, manifest, dan jumlah file yang benar-benar masuk setiap commit.
- SHA dan pesan setiap commit baru; jika dilewati karena sudah identik, jelaskan tanpa membuat commit kosong.
- Hasil push dan verifikasi SHA remote, atau kendala autentikasi/giliran/konflik/proteksi yang sebenarnya.
- Kepastian bahwa sumber tidak ditulis ulang dan tidak ada file di luar lingkup yang ikut commit. Jangan menampilkan token atau isi .env.
```

## Prompt 2 — adhipermana23: Master data, katalog, dan ulasan

Salin seluruh blok berikut.

```text
Saya menjalankan tugas ini sebagai anggota GitHub adhipermana23 pada project Laravel KemahIn. Bantu saya mengimpor file existing milik bagian saya, membuat commit dengan identitas saya sendiri, lalu push ke repo Kemahin.

BAGIAN SAYA
- Ini giliran 2; mulai setelah jemtod mengonfirmasi push bagiannya berhasil. Akun push diharapkan adhipermana23; gunakan identitas saya sendiri.
- Lingkup satu commit saya hanya docs/modules/modul-2.txt, berisi 42 path.
- Pesan commit: feat(catalog): import master data katalog dan ulasan
- Sebelum menyalin, pastikan origin/main sudah memiliki commit serta semua path dari manifest prasyarat berikut sebagai file tracked: docs/modules/base.txt, docs/modules/modul-1.txt. Pastikan branch clone main mengikuti origin/main. Jika prasyarat belum lengkap, berhenti dan sebut giliran yang belum selesai; jangan mengambil alih commit modul orang lain.
- Jangan menyalin atau stage BASE maupun modul lain, meskipun file-file itu tersedia pada sumber. Manifest menjadi acuan, bukan perkiraan dari nama folder/controller.
- Salin hanya file manifest modul saya, stage memakai docs/modules/modul-2.txt, periksa isi index, buat satu commit jika ada perubahan, lalu push main sesuai aturan di bawah.
- Setelah push berhasil, laporkan bahwa bambranggg dapat menjalankan Prompt 3. Jangan mengirim pesan kepada siapa pun atas nama saya.

ATURAN KERJA
- Repo tujuan hanya https://github.com/jemtod/Kemahin.git, branch main. Saya mengizinkan commit dan push yang disebutkan di prompt ini setelah pemeriksaan bersih; jangan berhenti hanya untuk menawarkan rencana atau meminta izin yang sama lagi.
- Folder project yang sedang dibuka adalah SUMBER. Catat path absolutnya dan perlakukan sebagai read-only: jangan mengubah file, index, remote, branch, konfigurasi, atau history Git folder sumber. Jangan menjalankan pull di folder sumber, dan jangan membawa history lama dari sana.
- Buat clone baru di direktori sementara OS/lokasi lain yang boleh ditulis, di luar folder sumber. Jangan menggunakan direktori tujuan yang sudah berisi pekerjaan. Gunakan git clone biasa; jangan memakai --branch main ketika remote belum mempunyai branch. Kerjakan seluruh operasi penulisan Git berikutnya hanya di clone baru ini dan laporkan path-nya.
- Periksa origin, branch, status, history singkat, serta akun GitHub yang dipakai untuk push. Bila gh tersedia, gunakan pemeriksaan akun aktif tanpa --show-token; jangan menampilkan/menyimpan token atau memasukkan token pada URL. Jika undangan belum diterima atau akses tulis belum tersedia, jelaskan kendalanya.
- Author dan committer harus identitas asli saya. Periksa git config user.name dan user.email; keduanya tidak harus sama dengan teks username GitHub. Jika identitas/akun tidak jelas atau belum tersedia, tanyakan nama/email milik saya atau minta login akun yang benar. Jangan menggunakan --author, GIT_AUTHOR_*/GIT_COMMITTER_*, identitas anggota lain, tanggal palsu, konfigurasi global, atau trailer Co-authored-by otomatis. Jika perlu, konfigurasi identitas hanya secara lokal pada clone kerja dengan data saya yang sudah diketahui/diberikan.
- Baca docs/MODULES.md dan keenam manifest dari SUMBER. Path sumber dan clone harus berbeda. Untuk anggota selain orang pertama, semua manifest pada clone harus sama dengan versi sumber; jika berbeda, laporkan dan berhenti tanpa menimpanya.
- Salin hanya file yang tercantum dalam manifest lingkup saya, satu path relatif per baris. Gunakan penyalinan per file, bukan seluruh folder. Pastikan path tidak absolut, tidak mengandung .., menunjuk file yang ada, dan tidak keluar dari sumber lewat symlink. Pertahankan isi file; jangan mengedit kode, menambah fitur, menghapus kode alternatif, atau memindahkan kepemilikan.
- Jangan menyalin .git, .env/varian rahasia, auth.json, direktori lingkungan, dependensi ROOT /vendor/ dan /node_modules/, hasil /public/build/, atau data runtime. Jangan menganggap setiap direktori bernama vendor sebagai dependensi: resources/views/vendor/pagination/tailwind.blade.php adalah source Modul 5 yang harus ikut sesuai manifest. .env.example dan file .gitignore penyangga pada manifest juga boleh ikut. Jangan menampilkan isi file rahasia. Jika suatu path manifest ternyata ignored, laporkan ketidaksesuaian; jangan memakai git add -f.
- Jika file lingkup saya sudah ada pada clone dan identik dengan sumber, biarkan. Jika sudah ada tetapi isinya berbeda, laporkan perbedaannya dan berhenti; jangan menimpa kontribusi yang telah masuk. Perhitungkan normalisasi line ending Git saat membandingkan isi. Jangan mengarang file yang tidak ada di sumber.
- Sebelum staging, pastikan index clone bersih. Untuk setiap commit gunakan git --literal-pathspecs add --pathspec-from-file=docs/modules/modul-2.txt, bukan git add ., git add -A, atau staging folder secara luas.
- Periksa git diff --cached --name-only, --stat, dan --check. Path staged harus tepat perubahan yang diharapkan dari manifest commit itu, tidak boleh ada path di luar lingkup atau penghapusan. Ringkas hasil staged sebelum commit. Jika tidak ada perubahan karena semua sudah identik, jangan membuat commit kosong. Jika --check menemukan masalah pada kode sumber, laporkan tanpa memformat ulang atau mengubahnya diam-diam.
- Lakukan commit baru sesuai urutan dan pesan yang diberikan. Jangan memakai amend, reset, rebase, clean, force push, penggabungan history lama, atau tindakan lain yang menulis ulang/menghapus history. Jangan mengubah branch protection. Bila perlindungan branch mengharuskan PR, laporkan dan minta keputusan sebelum mengganti alur.
- Catat tip origin/main saat mulai. Sebelum push, cek ulang tip main di remote. Jika berubah karena pihak lain atau push ditolak non-fast-forward, simpan clone dan laporkan; jangan mencoba menyelesaikannya dengan overwrite/history rewrite.
- Sesudah commit yang diperlukan selesai, push biasa dengan git push -u origin main, lalu verifikasi bahwa refs/heads/main di remote sama dengan HEAD clone. Jangan mengklaim push berhasil jika command atau verifikasinya gagal. Jangan hapus clone setelah selesai.
- Ini impor snapshot kode yang sudah tersedia. Jangan memasang dependensi, menjalankan migrasi, membuat .env/kunci, atau memperbaiki aplikasi dalam tugas ini. Aplikasi belum lengkap pada impor parsial karena ada dependensi balik antar modul; laporkan bahwa tes aplikasi/build tidak dijalankan, tanpa mengklaim semua tes lulus.

HASIL YANG HARUS DILAPORKAN
- Akun push, identitas author/committer, path sumber dan clone, branch, manifest, dan jumlah file yang benar-benar masuk setiap commit.
- SHA dan pesan setiap commit baru; jika dilewati karena sudah identik, jelaskan tanpa membuat commit kosong.
- Hasil push dan verifikasi SHA remote, atau kendala autentikasi/giliran/konflik/proteksi yang sebenarnya.
- Kepastian bahwa sumber tidak ditulis ulang dan tidak ada file di luar lingkup yang ikut commit. Jangan menampilkan token atau isi .env.
```

## Prompt 3 — bambranggg: Pemesanan dan ketersediaan sewa

Salin seluruh blok berikut.

```text
Saya menjalankan tugas ini sebagai anggota GitHub bambranggg pada project Laravel KemahIn. Bantu saya mengimpor file existing milik bagian saya, membuat commit dengan identitas saya sendiri, lalu push ke repo Kemahin.

BAGIAN SAYA
- Ini giliran 3; mulai setelah adhipermana23 mengonfirmasi push bagiannya berhasil. Akun push diharapkan bambranggg; gunakan identitas saya sendiri.
- Lingkup satu commit saya hanya docs/modules/modul-3.txt, berisi 11 path.
- Pesan commit: feat(rentals): import pemesanan dan ketersediaan sewa
- Sebelum menyalin, pastikan origin/main sudah memiliki commit serta semua path dari manifest prasyarat berikut sebagai file tracked: docs/modules/base.txt, docs/modules/modul-1.txt, docs/modules/modul-2.txt. Pastikan branch clone main mengikuti origin/main. Jika prasyarat belum lengkap, berhenti dan sebut giliran yang belum selesai; jangan mengambil alih commit modul orang lain.
- Jangan menyalin atau stage BASE maupun modul lain, meskipun file-file itu tersedia pada sumber. Manifest menjadi acuan, bukan perkiraan dari nama folder/controller.
- Salin hanya file manifest modul saya, stage memakai docs/modules/modul-3.txt, periksa isi index, buat satu commit jika ada perubahan, lalu push main sesuai aturan di bawah.
- Setelah push berhasil, laporkan bahwa parakaaa dapat menjalankan Prompt 4. Jangan mengirim pesan kepada siapa pun atas nama saya.

ATURAN KERJA
- Repo tujuan hanya https://github.com/jemtod/Kemahin.git, branch main. Saya mengizinkan commit dan push yang disebutkan di prompt ini setelah pemeriksaan bersih; jangan berhenti hanya untuk menawarkan rencana atau meminta izin yang sama lagi.
- Folder project yang sedang dibuka adalah SUMBER. Catat path absolutnya dan perlakukan sebagai read-only: jangan mengubah file, index, remote, branch, konfigurasi, atau history Git folder sumber. Jangan menjalankan pull di folder sumber, dan jangan membawa history lama dari sana.
- Buat clone baru di direktori sementara OS/lokasi lain yang boleh ditulis, di luar folder sumber. Jangan menggunakan direktori tujuan yang sudah berisi pekerjaan. Gunakan git clone biasa; jangan memakai --branch main ketika remote belum mempunyai branch. Kerjakan seluruh operasi penulisan Git berikutnya hanya di clone baru ini dan laporkan path-nya.
- Periksa origin, branch, status, history singkat, serta akun GitHub yang dipakai untuk push. Bila gh tersedia, gunakan pemeriksaan akun aktif tanpa --show-token; jangan menampilkan/menyimpan token atau memasukkan token pada URL. Jika undangan belum diterima atau akses tulis belum tersedia, jelaskan kendalanya.
- Author dan committer harus identitas asli saya. Periksa git config user.name dan user.email; keduanya tidak harus sama dengan teks username GitHub. Jika identitas/akun tidak jelas atau belum tersedia, tanyakan nama/email milik saya atau minta login akun yang benar. Jangan menggunakan --author, GIT_AUTHOR_*/GIT_COMMITTER_*, identitas anggota lain, tanggal palsu, konfigurasi global, atau trailer Co-authored-by otomatis. Jika perlu, konfigurasi identitas hanya secara lokal pada clone kerja dengan data saya yang sudah diketahui/diberikan.
- Baca docs/MODULES.md dan keenam manifest dari SUMBER. Path sumber dan clone harus berbeda. Untuk anggota selain orang pertama, semua manifest pada clone harus sama dengan versi sumber; jika berbeda, laporkan dan berhenti tanpa menimpanya.
- Salin hanya file yang tercantum dalam manifest lingkup saya, satu path relatif per baris. Gunakan penyalinan per file, bukan seluruh folder. Pastikan path tidak absolut, tidak mengandung .., menunjuk file yang ada, dan tidak keluar dari sumber lewat symlink. Pertahankan isi file; jangan mengedit kode, menambah fitur, menghapus kode alternatif, atau memindahkan kepemilikan.
- Jangan menyalin .git, .env/varian rahasia, auth.json, direktori lingkungan, dependensi ROOT /vendor/ dan /node_modules/, hasil /public/build/, atau data runtime. Jangan menganggap setiap direktori bernama vendor sebagai dependensi: resources/views/vendor/pagination/tailwind.blade.php adalah source Modul 5 yang harus ikut sesuai manifest. .env.example dan file .gitignore penyangga pada manifest juga boleh ikut. Jangan menampilkan isi file rahasia. Jika suatu path manifest ternyata ignored, laporkan ketidaksesuaian; jangan memakai git add -f.
- Jika file lingkup saya sudah ada pada clone dan identik dengan sumber, biarkan. Jika sudah ada tetapi isinya berbeda, laporkan perbedaannya dan berhenti; jangan menimpa kontribusi yang telah masuk. Perhitungkan normalisasi line ending Git saat membandingkan isi. Jangan mengarang file yang tidak ada di sumber.
- Sebelum staging, pastikan index clone bersih. Untuk setiap commit gunakan git --literal-pathspecs add --pathspec-from-file=docs/modules/modul-3.txt, bukan git add ., git add -A, atau staging folder secara luas.
- Periksa git diff --cached --name-only, --stat, dan --check. Path staged harus tepat perubahan yang diharapkan dari manifest commit itu, tidak boleh ada path di luar lingkup atau penghapusan. Ringkas hasil staged sebelum commit. Jika tidak ada perubahan karena semua sudah identik, jangan membuat commit kosong. Jika --check menemukan masalah pada kode sumber, laporkan tanpa memformat ulang atau mengubahnya diam-diam.
- Lakukan commit baru sesuai urutan dan pesan yang diberikan. Jangan memakai amend, reset, rebase, clean, force push, penggabungan history lama, atau tindakan lain yang menulis ulang/menghapus history. Jangan mengubah branch protection. Bila perlindungan branch mengharuskan PR, laporkan dan minta keputusan sebelum mengganti alur.
- Catat tip origin/main saat mulai. Sebelum push, cek ulang tip main di remote. Jika berubah karena pihak lain atau push ditolak non-fast-forward, simpan clone dan laporkan; jangan mencoba menyelesaikannya dengan overwrite/history rewrite.
- Sesudah commit yang diperlukan selesai, push biasa dengan git push -u origin main, lalu verifikasi bahwa refs/heads/main di remote sama dengan HEAD clone. Jangan mengklaim push berhasil jika command atau verifikasinya gagal. Jangan hapus clone setelah selesai.
- Ini impor snapshot kode yang sudah tersedia. Jangan memasang dependensi, menjalankan migrasi, membuat .env/kunci, atau memperbaiki aplikasi dalam tugas ini. Aplikasi belum lengkap pada impor parsial karena ada dependensi balik antar modul; laporkan bahwa tes aplikasi/build tidak dijalankan, tanpa mengklaim semua tes lulus.

HASIL YANG HARUS DILAPORKAN
- Akun push, identitas author/committer, path sumber dan clone, branch, manifest, dan jumlah file yang benar-benar masuk setiap commit.
- SHA dan pesan setiap commit baru; jika dilewati karena sudah identik, jelaskan tanpa membuat commit kosong.
- Hasil push dan verifikasi SHA remote, atau kendala autentikasi/giliran/konflik/proteksi yang sebenarnya.
- Kepastian bahwa sumber tidak ditulis ulang dan tidak ada file di luar lingkup yang ikut commit. Jangan menampilkan token atau isi .env.
```

## Prompt 4 — parakaaa: Pembayaran dan pengembalian

Salin seluruh blok berikut.

```text
Saya menjalankan tugas ini sebagai anggota GitHub parakaaa pada project Laravel KemahIn. Bantu saya mengimpor file existing milik bagian saya, membuat commit dengan identitas saya sendiri, lalu push ke repo Kemahin.

BAGIAN SAYA
- Ini giliran 4; mulai setelah bambranggg mengonfirmasi push bagiannya berhasil. Akun push diharapkan parakaaa; gunakan identitas saya sendiri.
- Lingkup satu commit saya hanya docs/modules/modul-4.txt, berisi 23 path.
- Pesan commit: feat(payments): import pembayaran dan pengembalian
- Sebelum menyalin, pastikan origin/main sudah memiliki commit serta semua path dari manifest prasyarat berikut sebagai file tracked: docs/modules/base.txt, docs/modules/modul-1.txt, docs/modules/modul-2.txt, docs/modules/modul-3.txt. Pastikan branch clone main mengikuti origin/main. Jika prasyarat belum lengkap, berhenti dan sebut giliran yang belum selesai; jangan mengambil alih commit modul orang lain.
- Jangan menyalin atau stage BASE maupun modul lain, meskipun file-file itu tersedia pada sumber. Manifest menjadi acuan, bukan perkiraan dari nama folder/controller.
- Salin hanya file manifest modul saya, stage memakai docs/modules/modul-4.txt, periksa isi index, buat satu commit jika ada perubahan, lalu push main sesuai aturan di bawah.
- Kedua controller/request/template pengembalian yang aktif maupun alternatif tetap disalin jika ada pada manifest. Jangan menghapus ReturnRecordController, SaveReturnRecordRequest, atau returns/form.blade.php, dan jangan mengedit RentalController/rentals index yang dimiliki Modul 3.
- Setelah push berhasil, laporkan bahwa ubayxx dapat menjalankan Prompt 5. Jangan mengirim pesan kepada siapa pun atas nama saya.

ATURAN KERJA
- Repo tujuan hanya https://github.com/jemtod/Kemahin.git, branch main. Saya mengizinkan commit dan push yang disebutkan di prompt ini setelah pemeriksaan bersih; jangan berhenti hanya untuk menawarkan rencana atau meminta izin yang sama lagi.
- Folder project yang sedang dibuka adalah SUMBER. Catat path absolutnya dan perlakukan sebagai read-only: jangan mengubah file, index, remote, branch, konfigurasi, atau history Git folder sumber. Jangan menjalankan pull di folder sumber, dan jangan membawa history lama dari sana.
- Buat clone baru di direktori sementara OS/lokasi lain yang boleh ditulis, di luar folder sumber. Jangan menggunakan direktori tujuan yang sudah berisi pekerjaan. Gunakan git clone biasa; jangan memakai --branch main ketika remote belum mempunyai branch. Kerjakan seluruh operasi penulisan Git berikutnya hanya di clone baru ini dan laporkan path-nya.
- Periksa origin, branch, status, history singkat, serta akun GitHub yang dipakai untuk push. Bila gh tersedia, gunakan pemeriksaan akun aktif tanpa --show-token; jangan menampilkan/menyimpan token atau memasukkan token pada URL. Jika undangan belum diterima atau akses tulis belum tersedia, jelaskan kendalanya.
- Author dan committer harus identitas asli saya. Periksa git config user.name dan user.email; keduanya tidak harus sama dengan teks username GitHub. Jika identitas/akun tidak jelas atau belum tersedia, tanyakan nama/email milik saya atau minta login akun yang benar. Jangan menggunakan --author, GIT_AUTHOR_*/GIT_COMMITTER_*, identitas anggota lain, tanggal palsu, konfigurasi global, atau trailer Co-authored-by otomatis. Jika perlu, konfigurasi identitas hanya secara lokal pada clone kerja dengan data saya yang sudah diketahui/diberikan.
- Baca docs/MODULES.md dan keenam manifest dari SUMBER. Path sumber dan clone harus berbeda. Untuk anggota selain orang pertama, semua manifest pada clone harus sama dengan versi sumber; jika berbeda, laporkan dan berhenti tanpa menimpanya.
- Salin hanya file yang tercantum dalam manifest lingkup saya, satu path relatif per baris. Gunakan penyalinan per file, bukan seluruh folder. Pastikan path tidak absolut, tidak mengandung .., menunjuk file yang ada, dan tidak keluar dari sumber lewat symlink. Pertahankan isi file; jangan mengedit kode, menambah fitur, menghapus kode alternatif, atau memindahkan kepemilikan.
- Jangan menyalin .git, .env/varian rahasia, auth.json, direktori lingkungan, dependensi ROOT /vendor/ dan /node_modules/, hasil /public/build/, atau data runtime. Jangan menganggap setiap direktori bernama vendor sebagai dependensi: resources/views/vendor/pagination/tailwind.blade.php adalah source Modul 5 yang harus ikut sesuai manifest. .env.example dan file .gitignore penyangga pada manifest juga boleh ikut. Jangan menampilkan isi file rahasia. Jika suatu path manifest ternyata ignored, laporkan ketidaksesuaian; jangan memakai git add -f.
- Jika file lingkup saya sudah ada pada clone dan identik dengan sumber, biarkan. Jika sudah ada tetapi isinya berbeda, laporkan perbedaannya dan berhenti; jangan menimpa kontribusi yang telah masuk. Perhitungkan normalisasi line ending Git saat membandingkan isi. Jangan mengarang file yang tidak ada di sumber.
- Sebelum staging, pastikan index clone bersih. Untuk setiap commit gunakan git --literal-pathspecs add --pathspec-from-file=docs/modules/modul-4.txt, bukan git add ., git add -A, atau staging folder secara luas.
- Periksa git diff --cached --name-only, --stat, dan --check. Path staged harus tepat perubahan yang diharapkan dari manifest commit itu, tidak boleh ada path di luar lingkup atau penghapusan. Ringkas hasil staged sebelum commit. Jika tidak ada perubahan karena semua sudah identik, jangan membuat commit kosong. Jika --check menemukan masalah pada kode sumber, laporkan tanpa memformat ulang atau mengubahnya diam-diam.
- Lakukan commit baru sesuai urutan dan pesan yang diberikan. Jangan memakai amend, reset, rebase, clean, force push, penggabungan history lama, atau tindakan lain yang menulis ulang/menghapus history. Jangan mengubah branch protection. Bila perlindungan branch mengharuskan PR, laporkan dan minta keputusan sebelum mengganti alur.
- Catat tip origin/main saat mulai. Sebelum push, cek ulang tip main di remote. Jika berubah karena pihak lain atau push ditolak non-fast-forward, simpan clone dan laporkan; jangan mencoba menyelesaikannya dengan overwrite/history rewrite.
- Sesudah commit yang diperlukan selesai, push biasa dengan git push -u origin main, lalu verifikasi bahwa refs/heads/main di remote sama dengan HEAD clone. Jangan mengklaim push berhasil jika command atau verifikasinya gagal. Jangan hapus clone setelah selesai.
- Ini impor snapshot kode yang sudah tersedia. Jangan memasang dependensi, menjalankan migrasi, membuat .env/kunci, atau memperbaiki aplikasi dalam tugas ini. Aplikasi belum lengkap pada impor parsial karena ada dependensi balik antar modul; laporkan bahwa tes aplikasi/build tidak dijalankan, tanpa mengklaim semua tes lulus.

HASIL YANG HARUS DILAPORKAN
- Akun push, identitas author/committer, path sumber dan clone, branch, manifest, dan jumlah file yang benar-benar masuk setiap commit.
- SHA dan pesan setiap commit baru; jika dilewati karena sudah identik, jelaskan tanpa membuat commit kosong.
- Hasil push dan verifikasi SHA remote, atau kendala autentikasi/giliran/konflik/proteksi yang sebenarnya.
- Kepastian bahwa sumber tidak ditulis ulang dan tidak ada file di luar lingkup yang ikut commit. Jangan menampilkan token atau isi .env.
```

## Prompt 5 — ubayxx: Dashboard dan tampilan bersama

Salin seluruh blok berikut.

```text
Saya menjalankan tugas ini sebagai anggota GitHub ubayxx pada project Laravel KemahIn. Bantu saya mengimpor file existing milik bagian saya, membuat commit dengan identitas saya sendiri, lalu push ke repo Kemahin.

BAGIAN SAYA
- Ini giliran 5; mulai setelah parakaaa mengonfirmasi push bagiannya berhasil. Akun push diharapkan ubayxx; gunakan identitas saya sendiri.
- Lingkup satu commit saya hanya docs/modules/modul-5.txt, berisi 41 path.
- Pesan commit: feat(ui): import dashboard dan tampilan bersama
- Sebelum menyalin, pastikan origin/main sudah memiliki commit serta semua path dari manifest prasyarat berikut sebagai file tracked: docs/modules/base.txt, docs/modules/modul-1.txt, docs/modules/modul-2.txt, docs/modules/modul-3.txt, docs/modules/modul-4.txt. Pastikan branch clone main mengikuti origin/main. Jika prasyarat belum lengkap, berhenti dan sebut giliran yang belum selesai; jangan mengambil alih commit modul orang lain.
- Jangan menyalin atau stage BASE maupun modul lain, meskipun file-file itu tersedia pada sumber. Manifest menjadi acuan, bukan perkiraan dari nama folder/controller.
- Salin hanya file manifest modul saya, stage memakai docs/modules/modul-5.txt, periksa isi index, buat satu commit jika ada perubahan, lalu push main sesuai aturan di bawah.
- routes/web.php, view manage, layout, komponen, CSS/JS bersama memang milik Modul 5 dan harus ikut sesuai manifest. README/laporan/dokumen modul/prompt.md sudah milik BASE; jangan commit ulang sebagai Modul 5. Jangan menambahkan Chart.js, ekspor, atau email transaksi yang belum ada.
- Sebelum push, selain memeriksa commit sendiri, cocokkan gabungan keenam manifest dengan git ls-files pada clone setelah staging: target akhirnya 215 path unik, tanpa file hilang, duplikat manifest, atau file tambahan di luar manifest. Bila tidak cocok, laporkan dan jangan menambahkan file modul lain untuk menutup selisih.

ATURAN KERJA
- Repo tujuan hanya https://github.com/jemtod/Kemahin.git, branch main. Saya mengizinkan commit dan push yang disebutkan di prompt ini setelah pemeriksaan bersih; jangan berhenti hanya untuk menawarkan rencana atau meminta izin yang sama lagi.
- Folder project yang sedang dibuka adalah SUMBER. Catat path absolutnya dan perlakukan sebagai read-only: jangan mengubah file, index, remote, branch, konfigurasi, atau history Git folder sumber. Jangan menjalankan pull di folder sumber, dan jangan membawa history lama dari sana.
- Buat clone baru di direktori sementara OS/lokasi lain yang boleh ditulis, di luar folder sumber. Jangan menggunakan direktori tujuan yang sudah berisi pekerjaan. Gunakan git clone biasa; jangan memakai --branch main ketika remote belum mempunyai branch. Kerjakan seluruh operasi penulisan Git berikutnya hanya di clone baru ini dan laporkan path-nya.
- Periksa origin, branch, status, history singkat, serta akun GitHub yang dipakai untuk push. Bila gh tersedia, gunakan pemeriksaan akun aktif tanpa --show-token; jangan menampilkan/menyimpan token atau memasukkan token pada URL. Jika undangan belum diterima atau akses tulis belum tersedia, jelaskan kendalanya.
- Author dan committer harus identitas asli saya. Periksa git config user.name dan user.email; keduanya tidak harus sama dengan teks username GitHub. Jika identitas/akun tidak jelas atau belum tersedia, tanyakan nama/email milik saya atau minta login akun yang benar. Jangan menggunakan --author, GIT_AUTHOR_*/GIT_COMMITTER_*, identitas anggota lain, tanggal palsu, konfigurasi global, atau trailer Co-authored-by otomatis. Jika perlu, konfigurasi identitas hanya secara lokal pada clone kerja dengan data saya yang sudah diketahui/diberikan.
- Baca docs/MODULES.md dan keenam manifest dari SUMBER. Path sumber dan clone harus berbeda. Untuk anggota selain orang pertama, semua manifest pada clone harus sama dengan versi sumber; jika berbeda, laporkan dan berhenti tanpa menimpanya.
- Salin hanya file yang tercantum dalam manifest lingkup saya, satu path relatif per baris. Gunakan penyalinan per file, bukan seluruh folder. Pastikan path tidak absolut, tidak mengandung .., menunjuk file yang ada, dan tidak keluar dari sumber lewat symlink. Pertahankan isi file; jangan mengedit kode, menambah fitur, menghapus kode alternatif, atau memindahkan kepemilikan.
- Jangan menyalin .git, .env/varian rahasia, auth.json, direktori lingkungan, dependensi ROOT /vendor/ dan /node_modules/, hasil /public/build/, atau data runtime. Jangan menganggap setiap direktori bernama vendor sebagai dependensi: resources/views/vendor/pagination/tailwind.blade.php adalah source Modul 5 yang harus ikut sesuai manifest. .env.example dan file .gitignore penyangga pada manifest juga boleh ikut. Jangan menampilkan isi file rahasia. Jika suatu path manifest ternyata ignored, laporkan ketidaksesuaian; jangan memakai git add -f.
- Jika file lingkup saya sudah ada pada clone dan identik dengan sumber, biarkan. Jika sudah ada tetapi isinya berbeda, laporkan perbedaannya dan berhenti; jangan menimpa kontribusi yang telah masuk. Perhitungkan normalisasi line ending Git saat membandingkan isi. Jangan mengarang file yang tidak ada di sumber.
- Sebelum staging, pastikan index clone bersih. Untuk setiap commit gunakan git --literal-pathspecs add --pathspec-from-file=docs/modules/modul-5.txt, bukan git add ., git add -A, atau staging folder secara luas.
- Periksa git diff --cached --name-only, --stat, dan --check. Path staged harus tepat perubahan yang diharapkan dari manifest commit itu, tidak boleh ada path di luar lingkup atau penghapusan. Ringkas hasil staged sebelum commit. Jika tidak ada perubahan karena semua sudah identik, jangan membuat commit kosong. Jika --check menemukan masalah pada kode sumber, laporkan tanpa memformat ulang atau mengubahnya diam-diam.
- Lakukan commit baru sesuai urutan dan pesan yang diberikan. Jangan memakai amend, reset, rebase, clean, force push, penggabungan history lama, atau tindakan lain yang menulis ulang/menghapus history. Jangan mengubah branch protection. Bila perlindungan branch mengharuskan PR, laporkan dan minta keputusan sebelum mengganti alur.
- Catat tip origin/main saat mulai. Sebelum push, cek ulang tip main di remote. Jika berubah karena pihak lain atau push ditolak non-fast-forward, simpan clone dan laporkan; jangan mencoba menyelesaikannya dengan overwrite/history rewrite.
- Sesudah commit yang diperlukan selesai, push biasa dengan git push -u origin main, lalu verifikasi bahwa refs/heads/main di remote sama dengan HEAD clone. Jangan mengklaim push berhasil jika command atau verifikasinya gagal. Jangan hapus clone setelah selesai.
- Ini impor snapshot kode yang sudah tersedia. Jangan memasang dependensi, menjalankan migrasi, membuat .env/kunci, atau memperbaiki aplikasi dalam tugas ini. Aplikasi belum lengkap pada impor parsial karena ada dependensi balik antar modul; laporkan bahwa tes aplikasi/build tidak dijalankan, tanpa mengklaim semua tes lulus.

HASIL YANG HARUS DILAPORKAN
- Akun push, identitas author/committer, path sumber dan clone, branch, manifest, dan jumlah file yang benar-benar masuk setiap commit.
- SHA dan pesan setiap commit baru; jika dilewati karena sudah identik, jelaskan tanpa membuat commit kosong.
- Hasil push dan verifikasi SHA remote, atau kendala autentikasi/giliran/konflik/proteksi yang sebenarnya.
- Kepastian bahwa sumber tidak ditulis ulang dan tidak ada file di luar lingkup yang ikut commit. Jangan menampilkan token atau isi .env.
```

