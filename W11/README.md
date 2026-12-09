# Tugas Pertemuan 11 - Menerapkan Model Lanjutan ShopEase (CodeIgniter 4)

Dokumentasi tugas pemrograman mingguan mata kuliah **Pemrograman Berbasis Kerangka Kerja (PBKK) Kelas C - 2026**, Departemen Teknik Informatika, Fakultas Teknologi Elektro dan Informatika Cerdas, Institut Teknologi Sepuluh Nopember Surabaya.

Untuk materi kuliah dapat diakses melalui link [Model pada CI](https://fajarbaskoro.blogspot.com/2022/04/pbkk-model-pada-ci.html) dan [CRUD dalam CI](https://fajarbaskoro.blogspot.com/2021/05/crud-dalam-ci.html).  
Tugas ini merupakan kelanjutan langsung dari proyek sebelumnya: [W10 - Landing Page ShopEase](https://github.com/wildankev/PBKK/tree/main/W10).

---

## Deskripsi

Tugas pertemuan ke-11 mengembangkan proyek **ShopEase** dari [W10](https://github.com/wildankev/PBKK/tree/main/W10) agar tidak lagi bergantung pada array statis di dalam controller, melainkan terhubung ke basis data relasional **MySQL** (`db_shopease`) melalui layer **Model** pada **CodeIgniter 4**.

Fokus utama pengerjaan mencakup:
1. Perancangan tabel relasional `categories` dan `products` pada file [`database.sql`](database.sql).
2. Implementasi `CategoryModel` dan `ProductModel` dengan dukungan *timestamps* (`created_at`, `updated_at`) dan kueri `JOIN`.
3. Penyajian etalase *Storefront* dinamis dari database melalui `HomeController` serta halaman manajemen produk (*Read, Create, Update, Delete*) melalui `ProductController`.

---

## Struktur Proyek

```text
W11/
├── app/
│   ├── Config/ (App.php, Database.php, Routes.php)
│   ├── Controllers/
│   │   ├── BaseController.php
│   │   ├── HomeController.php
│   │   └── ProductController.php
│   ├── Models/
│   │   ├── CategoryModel.php
│   │   └── ProductModel.php
│   └── Views/
│       ├── admin/products/ (index.php, form.php)
│       └── frontend/ (home.php, about.php, contact.php)
├── assets/
│   ├── 00_struktur_project.png
│   ├── 01_home_dynamic_db.png
│   ├── 02_products_list.png
│   ├── 03_product_create_form.png
│   └── 04_product_after_crud.png
├── database.sql
├── .env
├── .gitignore
└── README.md
```

- **Screenshot Struktur Proyek**

  ![Struktur Proyek W11](assets/00_struktur_project.png)

---

## Skema Database (`db_shopease`)

```text
+-----------------------+              +------------------------------+
|      categories       |              |           products           |
+-----------------------+              +------------------------------+
| PK  id (INT)          |<-------+     | PK  id (INT)                 |
|     name              |        |     | FK  category_id (INT)        |
|     slug (UNIQUE)     |        +---- |     name                     |
|     description       |              |     description              |
|     created_at        |              |     price (INT)              |
|     updated_at        |              |     stock (INT)              |
+-----------------------+              |     image                    |
                                       |     status (active/inactive) |
                                       |     created_at, updated_at   |
                                       +------------------------------+
```

---

## Panduan Menjalankan Aplikasi

1. Aktifkan `extension=intl` pada `C:\xampp\php\php.ini` (atau gunakan flag `-d extension=intl`).
2. Nyalakan **MySQL** di XAMPP dan import [`database.sql`](database.sql) untuk membuat `db_shopease` beserta 4 kategori dan 5 produk awal.
3. Jalankan server pengembangan CodeIgniter 4 dari direktori `W11/`:
   ```powershell
   C:\xampp\php\php.exe spark serve --port=8091
   ```
   *(Atau jika `extension=intl` belum aktif di `php.ini`)*:
   ```powershell
   C:\xampp\php\php.exe -d extension=intl -S localhost:8091 -t public system/rewrite.php
   ```
4. Buka `http://localhost:8091` untuk katalog dinamis atau `http://localhost:8091/products` untuk pengelolaan produk.

---

## Preview dan Hasil Eksekusi

### 1. Halaman Utama Dinamis dari Database (`/`)
Daftar kategori dan produk pada storefront dimuat langsung dari MySQL melalui `CategoryModel` dan `ProductModel`.

![Storefront Dinamis](assets/01_home_dynamic_db.png)

### 2. Halaman Daftar Produk (`/products`)
Menampilkan tabel hasil join antara tabel `products` dan `categories` lengkap dengan stok, status aktif, serta tombol aksi Edit dan Hapus.

![Daftar Produk W11](assets/02_products_list.png)

### 3. Formulir Tambah Produk Baru (`/products/create`)
Pengisian form tambah produk baru (`Mechanical Keyboard`) dengan pilihan kategori dari database.

![Form Tambah Produk](assets/03_product_create_form.png)

### 4. Tampilan Setelah CRUD Penambahan Produk
Pengalihan kembali ke `/products` dengan pesan sukses dan baris produk ke-6 yang telah tersimpan ke tabel `products`.

![Setelah CRUD Produk](assets/04_product_after_crud.png)

Terimakasih.

---

## Identitas
- **Nama**   : A. Wildan Kevin Assyauqi  
- **NRP**    : 5025241265  
- **Kelas**  : Pemrograman Berbasis Kerangka Kerja - C
