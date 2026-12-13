# EL-zard

**Website Perusahaan dan Katalog Produk Digital Berbasis Laravel**

EL-zard adalah website perusahaan berbasis Laravel yang dikembangkan sebagai platform digital untuk **EL-zard Digital**. Proyek ini menyediakan sarana untuk memperkenalkan perusahaan, menampilkan katalog produk dan layanan digital, menyajikan informasi detail produk, serta menerima pertanyaan dan permintaan dari pelanggan melalui formulir kontak.

Aplikasi ini dibangun menggunakan Laravel dan PHP, serta dilengkapi dengan sistem penyimpanan pesan kontak yang terintegrasi dengan database.

---

## Gambaran Umum Proyek

EL-zard dirancang sebagai identitas digital perusahaan sekaligus platform informasi produk dan layanan.

Aplikasi ini menyediakan beberapa halaman utama:

- Halaman beranda perusahaan.
- Katalog produk digital.
- Halaman detail produk.
- Formulir kontak untuk pertanyaan pelanggan.
- Penyimpanan pesan kontak ke dalam database.

Proyek ini merupakan pengembangan dari website HTML statis menjadi aplikasi Laravel untuk menyediakan struktur backend yang lebih terorganisasi serta mendukung integrasi database.

## Fitur Utama

### 1. Halaman Beranda

Halaman beranda berfungsi sebagai halaman utama yang memperkenalkan EL-zard Digital kepada pengunjung.

Halaman ini menyediakan informasi perusahaan serta navigasi menuju berbagai bagian website.

Rute:

```text
/
```

### 2. Katalog Produk Digital

Halaman katalog menampilkan berbagai produk dan layanan digital yang ditawarkan oleh perusahaan.

Rute:

```text
/produk
```

### 3. Detail Produk

Pengunjung dapat melihat informasi lebih lengkap mengenai setiap produk melalui halaman detail produk.

Contoh:

```text
/produk-detail?id=company-profile
```

Parameter `id` pada URL digunakan untuk mengidentifikasi produk yang ingin ditampilkan.

### 4. Formulir Kontak

Aplikasi menyediakan formulir kontak bagi pengunjung yang ingin menghubungi perusahaan.

Formulir menerima beberapa data berikut:

| Kolom | Keterangan |
|---|---|
| `name` | Nama pelanggan |
| `email` | Alamat email pelanggan |
| `phone` | Nomor telepon (opsional) |
| `need` | Jenis layanan atau kebutuhan |
| `message` | Pesan atau pertanyaan pelanggan |

Pesan yang dikirim akan divalidasi terlebih dahulu sebelum disimpan ke dalam tabel database `contact_messages`.

Setelah berhasil dikirim, pengunjung akan diarahkan kembali ke halaman beranda dengan notifikasi keberhasilan.

---

## Teknologi yang Digunakan

| Teknologi | Kegunaan |
|---|---|
| PHP 8.3+ | Bahasa pemrograman backend |
| Laravel 13 | Framework pengembangan aplikasi web |
| Composer 2 | Manajemen dependensi PHP |
| SQLite | Database bawaan |
| Eloquent ORM | Pengelolaan interaksi database |
| Blade | Sistem template Laravel |
| HTML | Struktur halaman website |
| CSS | Pengaturan tampilan website |
| JavaScript | Interaksi pada sisi klien |

Proyek ini menggunakan struktur standar aplikasi Laravel dan sistem manajemen dependensi berbasis Composer.

---

## Persyaratan Sistem

Sebelum menginstal EL-zard, pastikan lingkungan pengembangan memenuhi persyaratan berikut:

| Persyaratan | Minimum |
|---|---|
| PHP | 8.3 atau lebih baru |
| Composer | Versi 2 |
| Laravel | 13.x |
| PHP Extensions | Ekstensi yang dibutuhkan Laravel |
| Database | SQLite atau MySQL |
| Web Browser | Browser modern |

Ekstensi PHP yang diperlukan meliputi:

- Ctype
- cURL
- DOM
- Fileinfo
- Filter
- Hash
- Mbstring
- OpenSSL
- PCRE
- PDO
- Session
- Tokenizer
- XML
- Dukungan SQLite (`sqlite3` dan `pdo_sqlite`) apabila menggunakan SQLite.

---

## Struktur Proyek

Repository ini menggunakan arsitektur aplikasi Laravel.

```text
EL-zard/
│
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       └── ContactController.php
│   │
│   └── Models/
│       └── ContactMessage.php
│
├── bootstrap/
│
├── config/
│
├── database/
│
├── public/
│
├── resources/
│   └── views/
│
├── routes/
│   └── web.php
│
├── storage/
│
├── vendor/
│
├── .env
├── .env.example
├── artisan
├── composer.json
├── composer.lock
└── README.md
```

### Penjelasan Direktori dan File

#### `app/`

Berisi logika utama aplikasi, termasuk controller dan model Eloquent.

**`app/Http/Controllers/`**

Berisi controller yang bertanggung jawab menangani HTTP request yang masuk.

File `ContactController.php` digunakan untuk menangani pengiriman formulir kontak, memvalidasi data yang dikirim, dan menyimpan pesan ke database.

**`app/Models/`**

Berisi model Eloquent yang digunakan untuk berinteraksi dengan tabel database.

File `ContactMessage.php` merepresentasikan model data pesan kontak dan menentukan kolom yang dapat diisi secara massal.

#### `bootstrap/`

Berisi file bootstrap aplikasi Laravel.

Direktori ini bertanggung jawab menginisialisasi aplikasi dan mempersiapkan komponen framework.

#### `config/`

Berisi berbagai file konfigurasi aplikasi, termasuk konfigurasi database, aplikasi, session, dan pengaturan Laravel lainnya.

#### `database/`

Berisi berbagai kebutuhan database seperti migration, factory, seeder, serta file database SQLite apabila menggunakan SQLite.

#### `public/`

Merupakan direktori utama yang dapat diakses secara publik melalui web server.

File statis seperti CSS, JavaScript, gambar, dan aset publik lainnya disajikan melalui direktori ini.

#### `resources/views/`

Berisi template tampilan Blade yang digunakan untuk menampilkan halaman website.

Tampilan utama website meliputi halaman beranda, katalog produk, dan detail produk.

#### `routes/`

Berisi definisi rute aplikasi.

File `routes/web.php` digunakan untuk menentukan endpoint HTTP dan menghubungkannya dengan tampilan atau controller yang sesuai.

#### `storage/`

Digunakan untuk menyimpan file yang dihasilkan aplikasi, log, cache, dan berbagai data runtime yang dikelola Laravel.

#### `vendor/`

Berisi dependensi PHP yang diinstal melalui Composer, termasuk framework Laravel.

Direktori ini dibuat secara otomatis oleh Composer dan tidak disarankan untuk diedit secara manual.

#### `artisan`

Merupakan antarmuka command-line bawaan Laravel.

Digunakan untuk menjalankan migration, mengaktifkan server pengembangan, membuat application key, membersihkan cache, dan menjalankan perintah Laravel lainnya.

#### `composer.json`

Berisi informasi proyek, persyaratan PHP, dependensi Laravel, dependensi pengembangan, konfigurasi autoload, serta script Composer.

#### `composer.lock`

Menyimpan versi pasti dari dependensi yang digunakan proyek agar lingkungan instalasi tetap konsisten.

#### `.env.example`

Berisi contoh konfigurasi environment yang digunakan sebagai acuan ketika melakukan instalasi baru.

#### `.env`

Menyimpan variabel environment lokal, application key, serta konfigurasi koneksi database.

File ini tidak boleh diunggah ke repository publik apabila berisi informasi sensitif.

---

## Arsitektur Aplikasi

EL-zard menggunakan siklus request dan response standar Laravel.

Alur umum aplikasi:

```mermaid
flowchart TD
    A["Pengunjung Membuka Website"] --> B["Aplikasi Laravel"]
    B --> C["routes/web.php"]
    C --> D{"Rute yang Diminta"}
    D -->|"GET /"| E["Tampilan home"]
    D -->|"GET /produk"| F["Tampilan produk"]
    D -->|"GET /produk-detail"| G["Tampilan produk-detail"]
    D -->|"POST /kontak"| H["ContactController"]
    H --> I["Validasi Request"]
    I --> J["ContactMessage Model"]
    J --> K[("Database")]
    K --> L["Redirect dengan Pesan Berhasil"]
    E --> M["Respons HTML"]
    F --> M
    G --> M
    L --> M
```

### Siklus Request Aplikasi

1. Pengunjung mengakses URL melalui browser.
2. Laravel menerima HTTP request.
3. Sistem routing memeriksa file `routes/web.php`.
4. Laravel mencari rute yang sesuai dengan request.
5. Rute akan menampilkan Blade view atau menjalankan controller.
6. Aplikasi memproses request sesuai kebutuhan.
7. Laravel mengirimkan response yang sesuai kepada pengunjung.

### Alur Pemrosesan Formulir Kontak

Formulir kontak memiliki alur backend tersendiri:

1. Pengunjung mengisi formulir kontak.
2. Browser mengirimkan POST request ke `/kontak`.
3. Laravel meneruskan request ke `ContactController`.
4. Controller memvalidasi seluruh data yang dikirim.
5. Model `ContactMessage` menyimpan data yang telah divalidasi.
6. Laravel mengarahkan kembali pengunjung ke halaman beranda.
7. Notifikasi keberhasilan ditampilkan kepada pengunjung.

---

## Dokumentasi Rute

Seluruh rute aplikasi didefinisikan dalam file:

```text
routes/web.php
```

Daftar rute yang tersedia:

| Method | URI | Nama Rute | Keterangan |
|---|---|---|---|
| GET | `/` | `home` | Halaman beranda perusahaan |
| GET | `/produk` | `produk.index` | Halaman katalog produk |
| GET | `/produk-detail` | `produk.detail` | Halaman detail produk |
| POST | `/kontak` | `contact.store` | Mengirim formulir kontak |

### Implementasi Rute

```php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContactController;

Route::view('/', 'home')->name('home');

Route::view('/produk', 'produk')->name('produk.index');

Route::view('/produk-detail', 'produk-detail')->name('produk.detail');

Route::post('/kontak', [ContactController::class, 'store'])
    ->name('contact.store');
```

---

## Sistem Pesan Kontak

Fitur pesan kontak diimplementasikan menggunakan controller dan model Eloquent Laravel.

### Controller

Lokasi file:

```text
app/Http/Controllers/ContactController.php
```

Controller bertugas memvalidasi data yang diterima dari formulir.

Contoh validasi:

```php
$validated = $request->validate([
    'name' => ['required', 'string', 'max:120'],
    'email' => ['required', 'email:rfc', 'max:160'],
    'phone' => ['nullable', 'string', 'max:30'],
    'need' => ['required', 'string', 'max:100'],
    'message' => ['required', 'string', 'max:5000'],
]);
```

Setelah proses validasi berhasil, data disimpan menggunakan:

```php
ContactMessage::create($validated);
```

### Model

Lokasi file:

```text
app/Models/ContactMessage.php
```

Model menentukan kolom yang dapat diisi menggunakan mass assignment:

```php
protected $fillable = [
    'name',
    'email',
    'phone',
    'need',
    'message'
];
```

### Struktur Tabel Database

Sistem pesan kontak menggunakan struktur data berikut:

| Kolom | Keterangan |
|---|---|
| `id` | Identitas unik setiap data |
| `name` | Nama pelanggan |
| `email` | Alamat email pelanggan |
| `phone` | Nomor telepon pelanggan |
| `need` | Kebutuhan pelanggan |
| `message` | Isi pesan atau pertanyaan |
| `created_at` | Waktu data dibuat |
| `updated_at` | Waktu data diperbarui |

Tabel tersebut dikelola menggunakan sistem database migration Laravel.

---

## Panduan Instalasi

Bagian ini menjelaskan langkah-langkah instalasi dan menjalankan EL-zard pada lingkungan pengembangan lokal.

### 1. Clone Repository

Buka terminal, kemudian jalankan:

```bash
git clone https://github.com/BIBzzDev/EL-zard.git
```

Masuk ke direktori proyek:

```bash
cd EL-zard
```

### 2. Instal Dependensi

Instal seluruh dependensi Laravel dan PHP menggunakan:

```bash
composer install
```

Composer akan mengunduh dependensi sesuai versi yang tercatat di `composer.lock`.

### 3. Membuat File Environment

Windows CMD:

```cmd
copy .env.example .env
```

PowerShell:

```powershell
Copy-Item .env.example .env
```

Linux atau macOS:

```bash
cp .env.example .env
```

### 4. Membuat Database SQLite

Konfigurasi bawaan menggunakan SQLite.

Windows CMD:

```cmd
type nul > database\database.sqlite
```

PowerShell:

```powershell
New-Item -ItemType File -Path database/database.sqlite -Force
```

Linux atau macOS:

```bash
touch database/database.sqlite
```

### 5. Membuat Application Key

Jalankan perintah:

```bash
php artisan key:generate
```

Laravel akan membuat application key dan menyimpannya ke dalam file `.env`.

### 6. Menjalankan Database Migration

Jalankan:

```bash
php artisan migrate
```

Perintah ini akan membuat tabel database berdasarkan migration yang tersedia di proyek.

### 7. Menjalankan Development Server

Jalankan:

```bash
php artisan serve
```

Aplikasi dapat diakses melalui alamat:

```text
http://127.0.0.1:8000
```

Buka alamat tersebut melalui browser untuk melihat website.

---

## Menjalankan Proyek Menggunakan Windows dan XAMPP

EL-zard dapat dikembangkan menggunakan XAMPP pada sistem operasi Windows.

### Lokasi Instalasi

Letakkan folder proyek di:

```text
C:\xampp\htdocs\EL-zard
```

Buka CMD atau PowerShell dari direktori proyek.

Pastikan PHP dan Composer sudah dapat diakses melalui terminal.

Periksa versi PHP:

```bash
php -v
```

Periksa versi Composer:

```bash
composer -V
```

Selanjutnya, ikuti langkah instalasi berikut:

```bash
composer install
```

```bash
copy .env.example .env
```

Buat database SQLite:

```bash
type nul > database\database.sqlite
```

Buat application key:

```bash
php artisan key:generate
```

Jalankan migration:

```bash
php artisan migrate
```

Jalankan aplikasi:

```bash
php artisan serve
```

Website dapat diakses melalui:

```text
http://127.0.0.1:8000
```

Ketika menggunakan `php artisan serve`, Apache tidak perlu dijalankan melalui XAMPP Control Panel karena Laravel menggunakan development server sendiri.

MySQL juga tidak wajib dijalankan apabila aplikasi menggunakan SQLite.

---

## Konfigurasi Database

### Konfigurasi SQLite (Bawaan)

File `.env.example` secara default menggunakan:

```env
DB_CONNECTION=sqlite
```

File database diharapkan berada di:

```text
database/database.sqlite
```

Pastikan file tersebut sudah tersedia sebelum menjalankan migration.

### Menggunakan MySQL

Jika ingin menggunakan MySQL, buat database terlebih dahulu melalui phpMyAdmin atau command line MySQL.

Kemudian ubah konfigurasi `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=el_zard
DB_USERNAME=root
DB_PASSWORD=
```

Sesuaikan username dan password dengan konfigurasi MySQL lokal.

Setelah konfigurasi diperbarui, jalankan:

```bash
php artisan config:clear
php artisan migrate
```

---

## Perintah Artisan yang Berguna

Laravel menyediakan berbagai perintah Artisan untuk membantu proses pengembangan dan pemeliharaan aplikasi.

| Perintah | Fungsi |
|---|---|
| `php artisan serve` | Menjalankan server lokal |
| `php artisan migrate` | Menjalankan database migration |
| `php artisan migrate:status` | Memeriksa status migration |
| `php artisan migrate:rollback` | Membatalkan batch migration terakhir |
| `php artisan route:list` | Menampilkan seluruh rute aplikasi |
| `php artisan config:clear` | Membersihkan cache konfigurasi |
| `php artisan cache:clear` | Membersihkan cache aplikasi |
| `php artisan view:clear` | Membersihkan cache Blade |
| `php artisan optimize:clear` | Membersihkan seluruh cache optimasi Laravel |
| `php artisan key:generate` | Membuat application encryption key |

---

## Konfigurasi Environment

Konfigurasi lingkungan aplikasi dikelola melalui file `.env`.

Contoh konfigurasi:

```env
APP_NAME="EL-zard Digital"
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

APP_LOCALE=id
APP_FALLBACK_LOCALE=id
APP_FAKER_LOCALE=id_ID

LOG_CHANNEL=stack
LOG_LEVEL=debug

DB_CONNECTION=sqlite

SESSION_DRIVER=file
CACHE_STORE=file
QUEUE_CONNECTION=sync
```

### Penjelasan Konfigurasi

- `APP_NAME` menentukan nama aplikasi.
- `APP_ENV` menentukan lingkungan aplikasi.
- `APP_KEY` digunakan untuk kebutuhan enkripsi aplikasi.
- `APP_DEBUG` mengaktifkan informasi error secara detail selama pengembangan.
- `APP_URL` menentukan alamat utama aplikasi.
- `DB_CONNECTION` menentukan jenis database yang digunakan.
- `SESSION_DRIVER` menentukan metode penyimpanan session.
- `CACHE_STORE` menentukan metode penyimpanan cache.

Untuk deployment ke lingkungan production, gunakan konfigurasi yang sesuai, nonaktifkan mode debug, dan jangan pernah membagikan informasi environment yang bersifat rahasia.

---

## Catatan Pengembangan

Beberapa informasi pada website versi awal masih menggunakan data contoh dan perlu diperbarui sebelum digunakan secara production.

### Nomor WhatsApp

Nomor WhatsApp pada kode JavaScript saat ini masih menggunakan nomor contoh:

```text
6280000000000
```

Ganti nomor tersebut dengan nomor WhatsApp resmi EL-zard Digital sebelum website dipublikasikan.

### Harga Produk

Harga produk yang berasal dari website versi awal masih menggunakan nilai contoh.

Periksa dan sesuaikan seluruh harga produk sebelum digunakan untuk keperluan komersial.

### Resource Eksternal

Beberapa animasi, font, atau ikon mungkin menggunakan resource eksternal.

Koneksi internet dapat diperlukan agar resource tersebut dapat dimuat dengan benar.

### Formulir Kontak

Formulir kontak menyimpan setiap pesan yang dikirim ke database.

Pastikan konfigurasi database sudah benar dan seluruh migration telah dijalankan sebelum menguji fitur tersebut.

---

## Pengujian

Proyek ini menggunakan PHPUnit sebagai dependensi untuk kebutuhan pengujian.

Jalankan seluruh pengujian yang tersedia menggunakan:

```bash
php artisan test
```

Alternatif lainnya:

```bash
vendor/bin/phpunit
```

Kedua perintah tersebut digunakan untuk menjalankan pengujian otomatis pada proyek.

---

## Pertimbangan Keamanan

Sebelum melakukan deployment EL-zard ke lingkungan production, pastikan beberapa hal berikut:

- Atur `APP_ENV=production`.
- Atur `APP_DEBUG=false`.
- Gunakan `APP_KEY` yang aman dan bersifat rahasia.
- Konfigurasikan kredensial database production dengan benar.
- Jangan mengekspos file `.env` atau file sensitif lainnya.
- Perbarui dependensi Composer secara berkala.
- Gunakan HTTPS pada website production.
- Pastikan validasi formulir kontak dan perlindungan CSRF tetap aktif.
- Lakukan pencadangan database secara berkala.

Jangan pernah mengunggah kredensial asli, private key, atau password database production ke repository publik.

---

## Pengembangan Selanjutnya

Beberapa pengembangan yang berpotensi ditambahkan pada versi berikutnya:

- Sistem manajemen produk khusus.
- Katalog produk dinamis yang terintegrasi dengan database.
- Dashboard administrator untuk mengelola produk.
- Dashboard pengelolaan pesan pelanggan.
- Notifikasi email ketika ada pesan baru.
- Fitur pencarian dan penyaringan produk.
- Peningkatan SEO dan pengelolaan metadata.
- Konfigurasi deployment production.
- Pengujian otomatis yang lebih menyeluruh.

Seluruh fitur di atas merupakan rencana pengembangan dan bukan klaim bahwa fitur tersebut sudah tersedia pada versi saat ini.

---

## Repository

GitHub:

https://github.com/BIBzzDev/EL-zard

Clone Repository:

```bash
git clone https://github.com/BIBzzDev/EL-zard.git
```

---

## Pengembang

**BIBzzDev**

GitHub: https://github.com/BIBzzDev

Proyek: EL-zard Digital

---
