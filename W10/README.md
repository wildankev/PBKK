# Tugas Pertemuan 10 - Landing Page ShopEase (CodeIgniter 4)

Dokumentasi tugas pemrograman mingguan mata kuliah **Pemrograman Berbasis Kerangka Kerja (PBKK) Kelas C - 2026**, Departemen Teknik Informatika, Fakultas Teknologi Elektro dan Informatika Cerdas, Institut Teknologi Sepuluh Nopember Surabaya.

Untuk materi kuliah dapat diakses melalui link [MVC dan Routing CI](https://fajarbaskoro.blogspot.com/2021/05/mvc-dan-routing-ci.html) dan [View dengan CodeIgniter](https://fajarbaskoro.blogspot.com/2022/04/pbkk-view-dengan-code-igniter.html).

---

## Deskripsi

Tugas pertemuan ke-10 ini berfokus pada perancangan **Landing Page E-Commerce ShopEase** menggunakan **CodeIgniter 4** dengan penerapan pola arsitektur **MVC (Model-View-Controller)** serta tata letak antarmuka responsif berbasis **Bootstrap 5**. Pada tahap awal ini, data kategori dan produk unggulan masih dikirim sebagai data simulasi (*dummy array*) dari `HomeController` ke layer View sebelum terhubung ke basis data pada pertemuan selanjutnya.

---

## Struktur Proyek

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
│   ├── 00_struktur_project.png
│   ├── 01_home_hero_category.png
│   ├── 02_featured_products.png
│   ├── 03_footer.png
│   ├── 04_about.png
│   └── 05_contact.png
├── public/
├── system/
├── .env
├── .gitignore
└── README.md
```

- **Screenshot Struktur Proyek**

  ![Struktur Proyek W10](assets/00_struktur_project.png)

---

## Ringkasan Routing, Controller & View

1. **Routing (`app/Config/Routes.php`):**
   - `GET /` -> `HomeController::index`
   - `GET /about` -> `HomeController::about`
   - `GET /contact` -> `HomeController::contact`
2. **Controller (`app/Controllers/HomeController.php`):**
   - `index()` menyiapkan 4 kategori (`Electronics`, `Fashion`, `Accessories`, `Home & Living`) serta 4 produk unggulan (*Wireless Headphone*, *Classic Sneakers*, *Smart Watch*, *Minimalist Backpack*) untuk dirender pada `frontend/home.php`.
   - `about()` dan `contact()` merender halaman informasi statis `frontend/about.php` dan `frontend/contact.php`.

---

## Panduan Menjalankan Aplikasi

1. Buka `C:\xampp\php\php.ini` dan aktifkan ekstensi `intl` (`extension=intl`), atau jalankan PHP dengan flag `-d extension=intl`.
2. Jalankan server pengembangan CodeIgniter 4 dari dalam direktori `W10/`:
   ```powershell
   C:\xampp\php\php.exe spark serve --port=8090
   ```
   *(Atau jika `extension=intl` belum diaktifkan di `php.ini`)*:
   ```powershell
   C:\xampp\php\php.exe -d extension=intl -S localhost:8090 -t public system/rewrite.php
   ```
3. Akses `http://localhost:8090` pada peramban.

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
