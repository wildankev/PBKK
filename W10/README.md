# Tugas 10 - Pemrograman Berbasis Kerangka Kerja C

## Deskripsi
Assalamualaikum Warahmatullahi Wabarakatuh,

Pada kuliah pertemuan kesepuluh dalam kelas Pemrograman Berbasis Kerangka Kerja kelas C,
Saya mempelajari perancangan antarmuka halaman depan aplikasi e-commerce (**Landing Page ShopEase**) menggunakan kerangka kerja **CodeIgniter 4** dengan pola arsitektur **MVC (Model-View-Controller)**, konfigurasi **Routing**, serta tata letak responsif berbasis **Bootstrap 5**. Pada tahap ini, data kategori dan daftar produk unggulan masih dikelola menggunakan array simulasi (*dummy data*) di dalam *Controller* sebelum diintegrasikan dengan basis data MySQL pada pertemuan berikutnya.

Untuk materi kuliah dapat diakses melalui link [MVC dan Routing CI](https://fajarbaskoro.blogspot.com/2021/05/mvc-dan-routing-ci.html) dan [View dengan CodeIgniter](https://fajarbaskoro.blogspot.com/2022/04/pbkk-view-dengan-code-igniter.html).

---

## Langkah Implementasi

### 1. Struktur Proyek (`W10/`)
Proyek dibangun dengan memisahkan file konfigurasi rute, logika controller, dan file tampilan antarmuka pada direktori `app/Views/frontend/`:

```text
W10/
├── app/
│   ├── Config/
│   │   ├── App.php
│   │   └── Routes.php
│   ├── Controllers/
│   │   ├── BaseController.php
│   │   └── HomeController.php
│   └── Views/
│       └── frontend/
│           ├── home.php
│           ├── about.php
│           └── contact.php
├── assets/
│   └── (tangkapan layar hasil program)
├── public/
├── system/
├── .env
├── .gitignore
└── README.md
```

- **Screenshot Struktur Proyek di Code Editor**

  ![Struktur Proyek W10](assets/00_struktur_project.png)

---

### 2. Konfigurasi Aplikasi & Routing (`App.php` & `Routes.php`)
Konfigurasi base URL diarahkan ke `http://localhost:8090/` dengan `$indexPage = ''` pada `.env` dan `app/Config/App.php` agar URL bersih tanpa `index.php`. Selanjutnya, tiga rute publik didaftarkan pada `app/Config/Routes.php`:

```php
<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'HomeController::index');
$routes->get('/about', 'HomeController::about');
$routes->get('/contact', 'HomeController::contact');
```

---

### 3. Implementasi Controller & Data Simulasi (`app/Controllers/HomeController.php`)
`HomeController` bertugas menyiapkan array data kategori (`Electronics`, `Fashion`, `Accessories`, `Home & Living`) dan 4 produk unggulan (*Wireless Headphone*, *Classic Sneakers*, *Smart Watch*, *Minimalist Backpack*) pada method `index()`, serta menyediakan method `about()` dan `contact()` untuk halaman informasi statis:

```php
public function index()
{
    $categories = [
        [
            'name'  => 'Electronics',
            'icon'  => 'bi-laptop',
            'count' => '24+ Items',
            'desc'  => 'Smart gadgets, audio gear, and daily tech essentials.',
        ],
        // ... kategori Fashion, Accessories, Home & Living
    ];

    $products = [
        [
            'name'     => 'Wireless Headphone',
            'category' => 'Electronics',
            'price'    => 299000,
            'badge'    => 'Best Seller',
            'icon'     => 'bi-headphones',
        ],
        // ... produk Classic Sneakers, Smart Watch, Minimalist Backpack
    ];

    return view('frontend/home', [
        'title'      => 'ShopEase - Shopping Made Simple and Easy',
        'categories' => $categories,
        'products'   => $products,
    ]);
}
```

---

### 4. Implementasi View & Layout Bootstrap 5 (`app/Views/frontend/`)
Lapisan *View* merender data dari `HomeController` menggunakan perulangan PHP dan fungsi `esc()` untuk keamanan XSS:
1. **`frontend/home.php`:** Terdiri dari *Navigation Bar* (`ShopEase.` + menu + kolom pencarian), *Hero Section* (*"Shopping made simple and easy."* + kartu promo *SALE 50%*), seksi *Shop by Category*, *Featured Products*, *Promotion Banner* hijau zamrud, serta *Footer*.
2. **`frontend/about.php` & `frontend/contact.php`:** Halaman profil perusahaan (*Our Purpose*) dan informasi kontak dukungan pelanggan (`support@shopease.example`) lengkap dengan tombol navigasi kembali ke beranda.

```php
<?php foreach ($products as $prod): ?>
    <div class="col-md-3">
        <div class="prod-card p-3 h-100 d-flex flex-column">
            <div class="prod-thumb mb-3 position-relative">
                <i class="bi <?= esc($prod['icon']) ?> display-3"></i>
                <span class="badge bg-success position-absolute top-0 end-0 m-2"><?= esc($prod['badge']) ?></span>
            </div>
            <span class="small text-uppercase fw-bold text-success mb-1"><?= esc($prod['category']) ?></span>
            <h5 class="fw-bold text-dark mb-2"><?= esc($prod['name']) ?></h5>
            <div class="mt-auto pt-2 border-top d-flex justify-content-between align-items-center">
                <span class="fw-bold text-dark fs-6">Rp <?= number_format((int) $prod['price'], 0, ',', '.') ?></span>
                <button type="button" class="btn btn-sm btn-emerald">Detail</button>
            </div>
        </div>
    </div>
<?php endforeach; ?>
```

---

## Panduan Menjalankan Aplikasi

1. Pastikan ekstensi `intl` aktif di `C:\xampp\php\php.ini` (`extension=intl`).
2. Jalankan server lokal CodeIgniter 4 dari dalam direktori `W10/`:
   ```powershell
   C:\xampp\php\php.exe spark serve --port=8090
   ```
   *(Atau jika `extension=intl` belum diaktifkan di `php.ini`: `C:\xampp\php\php.exe -d extension=intl -S localhost:8090 -t public system/rewrite.php`)*.
3. Akses `http://localhost:8090` melalui browser.

---

## Preview dan Hasil Eksekusi

### 1. Halaman Utama (Hero & Kategori Produk)
Menampilkan bilah navigasi (*Home, Categories, Products, About, Contact*, serta kolom pencarian), bagian *Hero* bertajuk *"Shopping made simple and easy."*, kartu promosi *SALE 50%*, dan seksi *Shop by Category*.

![Homepage dan Kategori](assets/01_home_hero_category.png)

### 2. Seksi Featured Products & Promotion Banner
Menampilkan empat kartu produk unggulan dengan kategori, lencana promosi, harga terformat Rupiah, serta spanduk promosi hijau zamrud *"Everything You Need, All in One Place."*

![Featured Products](assets/02_featured_products.png)

### 3. Footer Halaman
Bagian kaki halaman memuat ringkasan merek *ShopEase.*, tautan navigasi *Explore* dan *Information*, serta hak cipta tahun 2026.

![Footer ShopEase](assets/03_footer.png)

### 4. Halaman About Us (`/about`)
Halaman profil aplikasi ShopEase dengan bagian *Our Purpose* dan tombol kembali ke beranda.

![Halaman About](assets/04_about.png)

### 5. Halaman Contact Us (`/contact`)
Halaman informasi kontak dukungan pelanggan (`support@shopease.example`) beserta jam layanan.

![Halaman Contact](assets/05_contact.png)

Terimakasih.

---

## Identitas
- **Nama**   : A. Wildan Kevin Assyauqi  
- **NRP**    : 5025241265  
- **Kelas**  : Pemrograman Berbasis Kerangka Kerja - C
