# GadgetSwap — Modul 9–11
Project PHP MVC awal dipindahkan ke Laravel 12. Tema GadgetSwap dipertahankan; nama tabel `programs`, model `Program`, kolom `nama` dan `deskripsi`, serta endpoint mengikuti contoh PresidentKu. Folder legacy menyimpan kode awal dan tidak diakses melalui public.

## Instalasi (Mac/Linux)
Butuh PHP 8.2+, Composer 2, ekstensi PHP Laravel termasuk pdo_sqlite, mbstring, XML, DOM, curl. Internet diperlukan untuk Composer.
```sh
composer install
cp .env.example .env
php artisan key:generate
php artisan jwt:secret
touch database/database.sqlite
php artisan migrate --seed
php artisan serve
```
Windows PowerShell: ganti `cp` dengan `Copy-Item` dan `touch` dengan `New-Item database/database.sqlite -ItemType File` (jika belum ada).
Buka http://127.0.0.1:8000 dan http://127.0.0.1:8000/program. Tidak perlu npm.
Akun demo lokal: user@example.com / password. Jangan gunakan akun ini di produksi. Web CRUD sengaja terbuka untuk demo modul 9; API dilindungi JWT. Jangan deploy ke publik tanpa autentikasi web dan penggantian akun demo.

## Demo dan checklist
- Week 9: `php artisan migrate:status`; lihat database SQLite dengan DB Browser; tabel programs berisi id, nama, deskripsi, timestamps. Buka Program Management, tambah, lihat, edit, hapus; cek homepage ikut berubah. Model `app/Models/Program.php` memakai fillable dan Eloquent. Migration di database/migrations.
- Week 10: `php artisan route:list`; controller web dan API terpisah; FormRequest memvalidasi required, string, max. Coba form kosong dan data valid. API GET/POST/PUT/PATCH/DELETE, JSON 200/201/404/422. Karena hasil akhir modul 11, API membutuhkan token.
- Week 11: import `postman/GadgetSwap.postman_collection.json`, jalankan Collection Runner berurutan. Login menghasilkan JWT, token otomatis disimpan; cek valid token 200, tanpa token 401, token invalid 401, logout dan token lama 401. Middleware `JwtRequired`, guard api JWT, User implements JWTSubject. Token TTL 60 menit.
- Git: salin project ke clone repository milikmu (jangan hapus .git), lalu `git add .`, `git commit -m "Complete modules 9-11"`, `git push`. Belum dilakukan karena akses repository tidak tersedia. Jangan commit .env atau database lokal.

## Review
Week 9: Migration membuat skema; Model merepresentasikan tabel; Eloquent ORM mengelola data; all() mengambil semua, find(1) mengambil satu ID atau null; CRUD adalah create/read/update/delete. Data program tidak hard-code di view, melainkan dibaca dari database.
Week 10: Controller menerima Request dan mengatur proses; Route menghubungkan URL dan method; validation menolak input salah; HTML untuk browser, JSON untuk client API; HTTP method menentukan operasi; 200 sukses, 201 dibuat, 404 tidak ditemukan, 422 validasi gagal. Alur user → route → controller/validation → model/Eloquent → database → response.
Week 11: Authentication memverifikasi identitas. Session menyimpan status di server, token dikirim client pada setiap request. JWT terdiri dari header, payload, signature; cocok untuk REST API karena kredensial tidak perlu dikirim ulang. Token diperoleh dari login dan dikirim melalui Authorization: Bearer TOKEN. Middleware memeriksa token sebelum controller; token hilang/invalid ditolak 401. Protected route hanya menerima token valid.

## Status verifikasi
PHP syntax lint dijalankan pada source PHP. Instalasi Composer, migration, browser dan Postman belum dapat dijalankan di lingkungan pembuatan karena Composer, ekstensi SQLite dan akses jaringan tidak tersedia. Jalankan langkah di atas dan collection untuk verifikasi runtime. Vendor dan composer.lock belum tersedia; Composer akan membuatnya saat instalasi.
