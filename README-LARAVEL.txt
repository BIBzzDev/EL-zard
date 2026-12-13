PT JAGAT DIGITAL INDONESIA — LARAVEL

Migrasi dari website HTML ke Laravel:
- Beranda: /
- Katalog produk: /produk
- Detail produk: /produk-detail?id=company-profile
- Form kontak tersimpan ke tabel contact_messages.
- CSS, JavaScript, dan gambar dipindahkan ke public/.

PERSYARATAN
- PHP 8.3 atau lebih baru
- Composer 2
- Ekstensi PHP umum Laravel aktif (ctype, curl, dom, fileinfo, filter,
  hash, mbstring, openssl, pcre, PDO, session, tokenizer, xml, sqlite3/pdo_sqlite)

CARA MENJALANKAN DI WINDOWS + XAMPP
1. Extract folder digital-laravel ke C:\xampp\htdocs\
2. Buka CMD pada folder digital-laravel.
3. Jalankan:
   composer install
4. Buat file .env:
   copy .env.example .env
5. Buat database SQLite kosong:
   type nul > database\database.sqlite
6. Generate application key:
   php artisan key:generate
7. Jalankan migrasi:
   php artisan migrate
8. Jalankan server:
   php artisan serve
9. Buka:
   http://127.0.0.1:8000

CATATAN
- Untuk halaman website, tidak perlu menyalakan Apache XAMPP jika memakai
  `php artisan serve`. MySQL juga tidak diperlukan karena konfigurasi awal
  menggunakan SQLite.
- Jika ingin memakai MySQL, ubah DB_CONNECTION=mysql dan isi DB_HOST,
  DB_PORT, DB_DATABASE, DB_USERNAME, DB_PASSWORD di .env, lalu buat
  database terlebih dahulu dan jalankan `php artisan migrate`.
- Nomor WhatsApp pada file JS masih nomor contoh 6280000000000.
  Ganti dengan nomor WhatsApp bisnis yang benar.
- Harga produk di source awal merupakan harga contoh.
- Animasi/font/icon eksternal tetap memerlukan koneksi internet.
