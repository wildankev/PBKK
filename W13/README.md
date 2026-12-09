# Tugas 13 - Pemrograman Berbasis Kerangka Kerja C

## Deskripsi
Assalamualaikum Warahmatullahi Wabarakatuh,

Pada kuliah pertemuan ketiga belas dalam kelas Pemrograman Berbasis Kerangka Kerja kelas C,
Saya mempelajari pengenalan kerangka kerja **Laravel** (versi `12.76.0`) di atas **PHP 8.2.12**, instalasi **Composer** serta **Laravel Installer** secara global pada sistem operasi Windows, pemahaman struktur direktori proyek Laravel, konfigurasi **Routing** pada `routes/web.php`, serta penerapan **Blade Template Engine**. Pada pertemuan ini, mahasiswa ditugaskan untuk membuat proyek awal Laravel yang menampilkan sapaan **"Hello Bro!"** baik secara langsung melalui *route closure* maupun melalui *Blade View*.

Untuk materi kuliah dapat diakses melalui link [berikut](https://fajarbaskoro.blogspot.com/2019/04/pbkk-laravel.html).

---

## Langkah Implementasi

### 1. Instalasi Composer & Laravel Secara Global
1. Mengaktifkan ekstensi `intl` dan `zip` pada `C:\xampp\php\php.ini`.
2. Menginstal **Composer** (`2.11.3`) secara global pada `C:\Users\wilda\AppData\Local\Composer\bin` dan mendaftarkan jalur `php`, `Composer\bin`, serta `Composer\vendor\bin` ke variabel environment `PATH`.
3. Menginstal **Laravel Installer** (`5.33.0`) secara global melalui Composer agar perintah `laravel` dapat dipanggil dari direktori mana saja:
   ```powershell
   composer global require laravel/installer
   ```
4. Menginisialisasi proyek Laravel baru di dalam folder `W13/`:
   ```powershell
   composer create-project laravel/laravel W13
   ```

---

### 2. Struktur Proyek Laravel (`W13/`)
Struktur dasar proyek Laravel memisahkan definisi rute (`routes/`), logika controller (`app/Http/Controllers/`), serta tampilan antarmuka berbasis Blade (`resources/views/`):

```text
W13/
├── app/
│   ├── Http/Controllers/
│   └── Models/
├── assets/
│   ├── 01_laravel_welcome.png
│   ├── 02_hello_bro.png
│   └── 03_hello_blade.png
├── bootstrap/
├── config/
├── database/
├── public/
├── resources/
│   └── views/
│       ├── hello.blade.php
│       └── welcome.blade.php
├── routes/
│   └── web.php
├── storage/
├── artisan
├── composer.json
└── README.md
```

---

### 3. Konfigurasi Routing (`routes/web.php`)
Memodifikasi file `routes/web.php` untuk menambahkan tiga rute utama: rute akar `/` yang mengembalikan teks `'Hello Bro!'` secara langsung, rute `/welcome` untuk menampilkan halaman bawaan Laravel, serta rute dinamis `/hello/{nama?}` yang meneruskan parameter ke *Blade View*:

```php
<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return 'Hello Bro!';
});

Route::get('/welcome', function () {
    return view('welcome');
});

Route::get('/hello/{nama?}', function (string $nama = 'Bro') {
    return view('hello', ['nama' => $nama]);
});
```

---

### 4. Implementasi Blade View (`resources/views/hello.blade.php`)
Membuat view `hello.blade.php` menggunakan **Bootstrap 5** dan sintaks ekspresi Blade (`{{ $nama }}`, `{{ app()->version() }}`, `{{ PHP_VERSION }}`) untuk menampilkan halaman sapaan dinamis beserta tautan navigasi cepat antarrute:

```html
<div class="card hello-card p-4 p-md-5 m-3">
    <div class="card-body">
        <span class="badge badge-laravel rounded-pill px-3 py-2 mb-3">LARAVEL BLADE VIEW - PBKK C 2026</span>
        <h1 class="display-5 fw-bold text-dark mb-2">Hello Bro, {{ $nama }}!</h1>
        <p class="text-muted mb-4">
            Halaman ini dirender menggunakan <strong>Blade Template Engine</strong> pada kerangka kerja Laravel melalui parameter rute dinamis <code>/hello/{nama?}</code>.
        </p>

        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="p-3 rounded bg-light border">
                    <div class="small text-muted">Kelas</div>
                    <div class="fw-bold">PBKK C - 2026</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-3 rounded bg-light border">
                    <div class="small text-muted">Laravel Version</div>
                    <div class="fw-bold">v{{ app()->version() }}</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-3 rounded bg-light border">
                    <div class="small text-muted">PHP Version</div>
                    <div class="fw-bold">{{ PHP_VERSION }}</div>
                </div>
            </div>
        </div>
    </div>
</div>
```

---

### 5. Menjalankan Server Lokal (`php artisan serve`)
Jalankan server pengembangan bawaan Laravel dari dalam direktori `W13/`:
```powershell
php artisan serve --port=8093
```
Lalu akses:
- `http://127.0.0.1:8093/` -> output plain text `Hello Bro!`
- `http://127.0.0.1:8093/welcome` -> halaman selamat datang bawaan Laravel
- `http://127.0.0.1:8093/hello/Kevin` -> halaman Blade dinamis `Hello Bro, Kevin!`

---

## Preview dan Hasil Eksekusi

### 1. Halaman Welcome Default Laravel (`/welcome`)
Tampilan awal halaman bawaan instalasi Laravel `v12.76.0` yang berjalan melalui `php artisan serve`.

![Laravel Welcome](assets/01_laravel_welcome.png)

### 2. Output Route Dasar Hello Bro (`/`)
Hasil eksekusi *route closure* pada `routes/web.php` yang mengembalikan respons `'Hello Bro!'` di browser.

![Hello Bro Route](assets/02_hello_bro.png)

### 3. Halaman Blade View Dinamis (`/hello/Kevin`)
Tampilan halaman `hello.blade.php` yang menerima parameter rute dinamis `Kevin` dan menampilkan informasi versi Laravel serta PHP.

![Hello Bro Blade View](assets/03_hello_blade.png)

Terimakasih.

---

## Identitas
- **Nama**   : A. Wildan Kevin Assyauqi  
- **NRP**    : 5025241265  
- **Kelas**  : Pemrograman Berbasis Kerangka Kerja - C
