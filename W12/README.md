# Tugas Pertemuan 12 - CRUD ShopEase & Admin Authentication (CodeIgniter 4)

Dokumentasi tugas pemrograman mingguan mata kuliah **Pemrograman Berbasis Kerangka Kerja (PBKK) Kelas C - 2026**, Departemen Teknik Informatika, Fakultas Teknologi Elektro dan Informatika Cerdas, Institut Teknologi Sepuluh Nopember Surabaya.

Untuk materi kuliah dapat diakses melalui link [CRUD dalam CI](https://fajarbaskoro.blogspot.com/2021/05/crud-dalam-ci.html) dan [Model pada CI](https://fajarbaskoro.blogspot.com/2022/04/pbkk-model-pada-ci.html).  
Tugas ini merupakan kelanjutan dari rangkaian proyek ShopEase sebelumnya: [W10 - Landing Page ShopEase](https://github.com/wildankev/PBKK/tree/main/W10) dan [W11 - Model Lanjutan ShopEase](https://github.com/wildankev/PBKK/tree/main/W11).

---

## Deskripsi

Tugas pertemuan ke-12 menyempurnakan aplikasi **ShopEase** menjadi sistem administrasi penuh berbasis web menggunakan **CodeIgniter 4** dan **MySQL** (`db_shopease_crud`). Seluruh pengelolaan data kini dapat dilakukan langsung melalui panel admin yang dilindungi oleh autentikasi berbasis session:

1. **Authentication & Route Protection:**
   - Implementasi `AuthController` untuk login menggunakan *Username* atau *Email* dengan verifikasi hash `password_verify()`.
   - Perlindungan seluruh rute `/admin/*` melalui `AuthFilter` agar hanya administrator terautentikasi yang dapat mengakses halaman dashboard dan operasi CRUD.
2. **Full CRUD Tiga Entitas:**
   - **Categories (`CategoryController` & `CategoryModel`):** CRUD kategori produk dengan pembuatan *slug* unik otomatis.
   - **Products (`ProductController` & `ProductModel`):** CRUD katalog produk beserta relasi kategori, stok, harga, dan status aktif.
   - **Employees (`EmployeeController` & `EmployeeModel`):** CRUD data karyawan (`employee_code`, `name`, `email`, `phone`, `position`, `hire_date`, `address`, `status`) dengan validasi keunikan kode karyawan dan email.

---

## Struktur Proyek

```text
W12/
├── app/
│   ├── Config/ (App.php, Database.php, Filters.php, Routes.php)
│   ├── Controllers/
│   │   ├── HomeController.php
│   │   ├── AuthController.php
│   │   ├── AdminController.php
│   │   ├── CategoryController.php
│   │   ├── ProductController.php
│   │   └── EmployeeController.php
│   ├── Filters/
│   │   └── AuthFilter.php
│   ├── Models/
│   │   ├── UserModel.php
│   │   ├── CategoryModel.php
│   │   ├── ProductModel.php
│   │   └── EmployeeModel.php
│   └── Views/
│       ├── admin/ (dashboard.php, categories/, products/, employees/)
│       ├── auth/login.php
│       ├── frontend/ (home.php, about.php, contact.php)
│       └── layouts/admin.php
├── assets/
│   ├── 00_struktur_project.png
│   ├── 01_admin_login.png
│   ├── 02_admin_dashboard.png
│   ├── 03_categories_crud.png
│   ├── 04_products_crud.png
│   ├── 05_employees_list.png
│   ├── 06_employee_create_form.png
│   └── 07_employee_after_crud.png
├── database.sql
├── .env
├── .gitignore
└── README.md
```

- **Screenshot Struktur Proyek**

  ![Struktur Proyek W12](assets/00_struktur_project.png)

---

## Panduan Menjalankan Aplikasi

1. Aktifkan `extension=intl` pada `C:\xampp\php\php.ini` (atau gunakan flag `-d extension=intl`).
2. Nyalakan **MySQL** di XAMPP dan import [`database.sql`](database.sql) untuk membuat `db_shopease_crud` beserta akun admin, kategori, produk, dan karyawan awal.
3. Jalankan server pengembangan CodeIgniter 4 dari direktori `W12/`:
   ```powershell
   C:\xampp\php\php.exe spark serve --port=8092
   ```
   *(Atau jika `extension=intl` belum aktif di `php.ini`)*:
   ```powershell
   C:\xampp\php\php.exe -d extension=intl -S localhost:8092 -t public system/rewrite.php
   ```
4. Akses `http://localhost:8092/login` lalu masuk menggunakan akun default:
   - **Username / Email:** `admin` atau `admin@shopease.example`
   - **Password:** `admin123`

---

## Preview dan Hasil Eksekusi

### 1. Halaman Login Admin (`/login`)
Antarmuka login panel administrator **ShopEase.** dengan verifikasi kredensial ke tabel `users`.

![Login Admin ShopEase](assets/01_admin_login.png)

### 2. Dashboard Admin (`/admin`)
Menampilkan notifikasi sukses login serta tiga kartu metrik utama (`Product Categories`, `Products`, dan `Employees`).

![Dashboard Admin ShopEase](assets/02_admin_dashboard.png)

### 3. Manajemen Kategori (`/admin/categories`)
Tabel daftar kategori produk lengkap dengan tombol tambah, edit, dan hapus kategori.

![Categories CRUD](assets/03_categories_crud.png)

### 4. Manajemen Produk (`/admin/products`)
Tabel manajemen produk yang bergabung dengan nama kategori dan kontrol status produk.

![Products CRUD](assets/04_products_crud.png)

### 5. Halaman Daftar Karyawan (`/admin/employees`)
Menampilkan data karyawan awal beserta tombol `+ Add Employee` dan aksi ubah/hapus.

![Employees List](assets/05_employees_list.png)

### 6. Formulir Tambah Karyawan Baru (`/admin/employees/create`)
Pengisian formulir `Add New Employee` dengan validasi keunikan `employee_code` dan `email`.

![Add Employee Form](assets/06_employee_create_form.png)

### 7. Tampilan Setelah CRUD Penambahan Karyawan
Data karyawan baru (`EMP-003` - `A. Wildan Kevin`) berhasil disimpan ke tabel `employees` dengan pesan konfirmasi hijau.

![After Employee CRUD](assets/07_employee_after_crud.png)

Terimakasih.

---

## Identitas
- **Nama**   : A. Wildan Kevin Assyauqi  
- **NRP**    : 5025241265  
- **Kelas**  : Pemrograman Berbasis Kerangka Kerja - C
