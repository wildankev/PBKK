# Tugas 11 - Pemrograman Berbasis Kerangka Kerja C

## Deskripsi
Assalamualaikum Warahmatullahi Wabarakatuh,

Pada kuliah pertemuan kesebelas dalam kelas Pemrograman Berbasis Kerangka Kerja kelas C,
Saya mengembangkan aplikasi **ShopEase** dari [W10 - Landing Page ShopEase](https://github.com/wildankev/PBKK/tree/main/W10) agar seluruh data kategori dan produk tidak lagi menggunakan array statis di controller, melainkan terhubung ke basis data relasional **MySQL** (`db_shopease`) melalui lapisan **Model** pada **CodeIgniter 4**. Selain menyajikan katalog dinamis pada halaman utama, aplikasi dilengkapi halaman manajemen produk (`ProductController`) untuk menambah, mengubah, dan menghapus produk dari basis data.

Untuk materi kuliah dapat diakses melalui link [Model pada CI](https://fajarbaskoro.blogspot.com/2022/04/pbkk-model-pada-ci.html) dan [CRUD dalam CI](https://fajarbaskoro.blogspot.com/2021/05/crud-dalam-ci.html).

---

## Langkah Implementasi

### 1. Struktur Proyek (`W11/`)
Menambahkan file `database.sql`, folder `app/Models/` (`CategoryModel.php`, `ProductModel.php`), `ProductController.php`, dan tampilan `admin/products/`:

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
│   └── (tangkapan layar hasil program)
├── database.sql
├── .env
├── .gitignore
└── README.md
```

- **Screenshot Struktur Proyek di Code Editor**

  ![Struktur Proyek W11](assets/00_struktur_project.png)

---

### 2. Skema Database Relasional (`database.sql`)
Basis data `db_shopease` dirancang dengan relasi $1:N$ antara tabel `categories` (4 kategori awal) dan `products` (5 produk awal):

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

```sql
CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT NOT NULL,
    name VARCHAR(150) NOT NULL,
    description TEXT NULL,
    price INT NOT NULL,
    stock INT NOT NULL DEFAULT 0,
    image VARCHAR(255) NULL,
    status ENUM('active', 'inactive') NOT NULL DEFAULT 'active',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_products_category FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
);
```

---

### 3. Implementasi Model CodeIgniter 4 (`app/Models/`)
Dua kelas model didefinisikan dengan mengaktifkan `$useTimestamps = true` dan menentukan `$allowedFields` untuk *mass-assignment protection*:

```php
// app/Models/CategoryModel.php
class CategoryModel extends Model
{
    protected $table         = 'categories';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['name', 'slug', 'description'];
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
}
```

Pada `ProductModel.php`, ditambahkan method `getWithCategory()` yang melakukan `JOIN` ke tabel `categories` agar nama kategori langsung tersedia pada setiap baris produk:

```php
// app/Models/ProductModel.php
public function getWithCategory()
{
    return $this->select('products.*, categories.name AS category_name')
        ->join('categories', 'categories.id = products.category_id')
        ->orderBy('products.id', 'ASC')
        ->findAll();
}
```

---

### 4. Integrasi Model pada Controller & Routing
- **`HomeController::index()`:** Memanggil `CategoryModel` dan `ProductModel` (dengan filter `status = 'active'`) untuk mengisi etalase storefront secara dinamis.
- **`ProductController.php`:** Menginisialisasi kedua model di `__construct()` dan menyediakan endpoint `/products`, `/products/create`, `/products/store`, `/products/edit/(:num)`, `/products/update/(:num)`, serta `/products/delete/(:num)` lengkap dengan validasi input:

```php
public function store()
{
    $rules = [
        'category_id' => 'required|integer',
        'name'        => 'required|min_length[2]|max_length[150]',
        'price'       => 'required|integer|greater_than[0]',
        'stock'       => 'required|integer|greater_than_equal_to[0]',
        'status'      => 'required|in_list[active,inactive]',
    ];

    if (! $this->validate($rules)) {
        return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
    }

    $this->productModel->insert([
        'category_id' => (int) $this->request->getPost('category_id'),
        'name'        => $this->request->getPost('name'),
        'description' => $this->request->getPost('description'),
        'price'       => (int) $this->request->getPost('price'),
        'stock'       => (int) $this->request->getPost('stock'),
        'status'      => $this->request->getPost('status'),
    ]);

    return redirect()->to('/products')->with('success', 'Product berhasil ditambahkan ke database!');
}
```

---

## Panduan Menjalankan Aplikasi

1. Aktifkan `extension=intl` pada `C:\xampp\php\php.ini`.
2. Nyalakan **MySQL** di XAMPP dan import [`database.sql`](database.sql) untuk membentuk database `db_shopease`.
3. Jalankan server pengembangan CodeIgniter 4 dari direktori `W11/`:
   ```powershell
   C:\xampp\php\php.exe spark serve --port=8091
   ```
   *(Atau jika `extension=intl` belum aktif di `php.ini`: `C:\xampp\php\php.exe -d extension=intl -S localhost:8091 -t public system/rewrite.php`)*.
4. Akses `http://localhost:8091` untuk katalog dinamis atau `http://localhost:8091/products` untuk halaman manajemen produk.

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
