# Tugas 12 - Pemrograman Berbasis Kerangka Kerja C

## Deskripsi
Assalamualaikum Warahmatullahi Wabarakatuh,

Pada kuliah pertemuan kedua belas dalam kelas Pemrograman Berbasis Kerangka Kerja kelas C,
Saya menyempurnakan proyek **ShopEase** dari rangkaian tugas sebelumnya ([W10 - Landing Page ShopEase](https://github.com/wildankev/PBKK/tree/main/W10) dan [W11 - Model Lanjutan ShopEase](https://github.com/wildankev/PBKK/tree/main/W11)) dengan mengimplementasikan operasi **CRUD (Create, Read, Update, Delete)** lengkap untuk modul **Categories**, **Products**, dan **Employees**, serta menambahkan fitur **Admin Authentication** berbasis session dan proteksi rute menggunakan **Filter** CodeIgniter 4.

Untuk materi kuliah dapat diakses melalui link [CRUD dalam CI](https://fajarbaskoro.blogspot.com/2021/05/crud-dalam-ci.html) dan [Model pada CI](https://fajarbaskoro.blogspot.com/2022/04/pbkk-model-pada-ci.html).

---

## Langkah Implementasi

### 1. Struktur Proyek (`W12/`)
Proyek dilengkapi dengan `AuthFilter`, empat kelas Model (`UserModel`, `CategoryModel`, `ProductModel`, `EmployeeModel`), enam Controller, serta layout terpisah antara storefront publik dan panel administrasi:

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
│   └── (tangkapan layar hasil program)
├── database.sql
├── .env
├── .gitignore
└── README.md
```

- **Screenshot Struktur Proyek di Code Editor**

  ![Struktur Proyek W12](assets/00_struktur_project.png)

---

### 2. Skema Basis Data (`database.sql`)
Basis data `db_shopease_crud` mencakup tabel `users` (akun admin), `categories`, `products`, dan tabel baru `employees` dengan constraint `UNIQUE` pada `employee_code` dan `email`:

```sql
CREATE TABLE employees (
    id INT AUTO_INCREMENT PRIMARY KEY,
    employee_code VARCHAR(30) NOT NULL UNIQUE,
    name VARCHAR(120) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE,
    phone VARCHAR(30) NULL,
    position VARCHAR(100) NOT NULL,
    address TEXT NULL,
    hire_date DATE NULL,
    status ENUM('Active', 'Inactive') NOT NULL DEFAULT 'Active',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
```

---

### 3. Autentikasi Admin & Proteksi Rute (`AuthController.php`, `AuthFilter.php`, `Routes.php`)
- **`AuthController::attemptLogin()`:** Mendukung login menggunakan `username` atau `email` sekaligus memverifikasi password dengan `password_verify()`.
- **`AuthFilter.php`:** Mencegat setiap permintaan ke grup rute `/admin/*` jika session `logged_in` belum aktif:

```php
// app/Controllers/AuthController.php
$user = $userModel->groupStart()
    ->where('username', $identifier)
    ->orWhere('email', $identifier)
    ->groupEnd()
    ->first();

if (! $user || ! password_verify($password, $user['password'])) {
    return redirect()->back()->withInput()->with('error', 'Username/Email atau password salah.');
}

session()->set([
    'user_id'   => $user['id'],
    'username'  => $user['username'],
    'email'     => $user['email'],
    'name'      => $user['name'],
    'role'      => $user['role'],
    'logged_in' => true,
]);

return redirect()->to('/admin')->with('success', 'Login berhasil. Selamat datang di ShopEase.');
```

```php
// app/Config/Routes.php
$routes->group('admin', ['filter' => 'auth'], static function ($routes) {
    $routes->get('/', 'AdminController::index');
    $routes->get('categories', 'CategoryController::index');
    // ... rute CRUD categories, products, dan employees
});
```

---

### 4. Model & CRUD Karyawan (`EmployeeModel.php` & `EmployeeController.php`)
`EmployeeModel` mengatur akses tabel `employees` dengan timestamp otomatis, sedangkan `EmployeeController` menerapkan validasi keunikan `employee_code` dan `email` baik saat penambahan (`store`) maupun pembaruan (`update` dengan pengecualian ID baris aktif):

```php
// app/Models/EmployeeModel.php
class EmployeeModel extends Model
{
    protected $table         = 'employees';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = [
        'employee_code', 'name', 'email', 'phone',
        'position', 'address', 'hire_date', 'status',
    ];
    protected $useTimestamps = true;
}
```

```php
// app/Controllers/EmployeeController.php (validasi store)
$rules = [
    'employee_code' => 'required|is_unique[employees.employee_code]|max_length[30]',
    'name'          => 'required|min_length[2]|max_length[120]',
    'email'         => 'required|valid_email|is_unique[employees.email]|max_length[120]',
    'position'      => 'required|max_length[100]',
    'status'        => 'required|in_list[Active,Inactive]',
];
```

---

### 5. Dashboard Admin & Layout Terpadu (`AdminController.php` & `layouts/admin.php`)
`AdminController::index()` menghitung jumlah data kategori, produk, dan karyawan langsung dari model masing-masing, lalu menampilkannya dalam tiga kartu ringkasan interaktif pada `admin/dashboard.php` yang mewarisi template navbar terpusat di `layouts/admin.php`.

---

## Panduan Menjalankan Aplikasi

1. Aktifkan `extension=intl` pada `C:\xampp\php\php.ini`.
2. Nyalakan **MySQL** di XAMPP dan import [`database.sql`](database.sql) untuk membuat `db_shopease_crud`.
3. Jalankan server pengembangan CodeIgniter 4 dari direktori `W12/`:
   ```powershell
   C:\xampp\php\php.exe spark serve --port=8092
   ```
   *(Atau jika `extension=intl` belum aktif di `php.ini`: `C:\xampp\php\php.exe -d extension=intl -S localhost:8092 -t public system/rewrite.php`)*.
4. Akses `http://localhost:8092/login` lalu login menggunakan akun default:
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
