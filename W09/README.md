# Tugas 9 - Pemrograman Berbasis Kerangka Kerja C

## Deskripsi
Assalamualaikum Warahmatullahi Wabarakatuh,

Pada kuliah pertemuan kesembilan dalam kelas Pemrograman Berbasis Kerangka Kerja kelas C,
Saya mempelajari pengembangan aplikasi web berbasis **PHP 8.2** menggunakan kerangka kerja **CodeIgniter 4**, penerapan arsitektur **MVC (Model-View-Controller)**, konfigurasi **Routing** dan **Filter Autentikasi**, serta perancangan **View** berbasis **Bootstrap 5**. Seluruh latihan dikerjakan dalam satu folder `W09/` dan terbagi menjadi dua bagian:
1. **Hands-on 1 - Latihan 1 (`latihan1_rasa_resto`):** Aplikasi manajemen restoran **Rasa Resto** dengan fitur login, dashboard statistik menu, CRUD menu, serta unggah foto menu ke server.
2. **Hands-on 2 - Latihan 2A (`latihan2a_siakad`) & Latihan 2B (`latihan2b_vaselle`):** Sistem Informasi Akademik (**SIAKAD ITS**) dengan pengelolaan Mahasiswa, Dosen, Mata Kuliah, KRS, konversi nilai otomatis, dan Transkrip IPS/IPK; serta aplikasi e-commerce dekorasi vas (**Vaselle**) dengan alur storefront, keranjang belanja session, checkout simulasi, dan panel admin.

Untuk materi kuliah dapat diakses melalui link [Pengenalan CodeIgniter](https://fajarbaskoro.blogspot.com/2019/02/pbkk-2-pengenalan-framework-code-igniter.html), [MVC dan Routing CI](https://fajarbaskoro.blogspot.com/2021/05/mvc-dan-routing-ci.html), dan [View dengan CodeIgniter](https://fajarbaskoro.blogspot.com/2022/04/pbkk-view-dengan-code-igniter.html).

---

## Langkah Implementasi

### 1. Struktur Proyek (`W09/`)
Ketiga proyek CodeIgniter 4 v4.5.5 disusun terpisah dalam subdirektori yang rapi agar masing-masing aplikasi dapat dijalankan secara independen:

```text
W09/
├── assets/
│   └── (tangkapan layar hasil program)
├── latihan1_rasa_resto/
│   ├── app/
│   │   ├── Config/ (App.php, Database.php, Filters.php, Routes.php)
│   │   ├── Controllers/ (AuthController.php, DashboardController.php, MenuController.php)
│   │   ├── Filters/ (AuthFilter.php)
│   │   ├── Models/ (MenuModel.php, UserModel.php)
│   │   └── Views/ (auth/, dashboard/, layouts/, menu/)
│   ├── public/uploads/menu/
│   ├── .env
│   └── database.sql
├── latihan2a_siakad/
│   ├── app/
│   │   ├── Config/ (App.php, Database.php, Filters.php, Routes.php)
│   │   ├── Controllers/ (Auth, Dashboard, Mahasiswa, Dosen, MataKuliah, Krs, Nilai, Transkrip)
│   │   ├── Filters/ (AuthFilter.php)
│   │   ├── Models/ (User, Mahasiswa, Dosen, MataKuliah, Krs, Nilai)
│   │   └── Views/ (auth/, dashboard/, dosen/, krs/, layouts/, mahasiswa/, matakuliah/, nilai/, transkrip/)
│   ├── .env
│   └── database.sql
├── latihan2b_vaselle/
│   ├── app/
│   │   ├── Config/ (App.php, Database.php, Filters.php, Routes.php)
│   │   ├── Controllers/ (Home, Auth, Cart, Checkout, Order, Admin, AdminProduct, AdminOrder)
│   │   ├── Filters/ (AuthFilter.php, AdminFilter.php)
│   │   ├── Models/ (User, Product, Order, OrderItem)
│   │   └── Views/ (admin/, auth/, cart/, checkout/, home/, layouts/, orders/)
│   ├── public/uploads/products/
│   ├── .env
│   └── database.sql
├── .gitignore
└── README.md
```

- **Screenshot Struktur Proyek di Code Editor**

  ![Struktur Proyek](assets/00_struktur_project.png)

---

### 2. Konfigurasi Environment, Routing & Filter Autentikasi
Setiap aplikasi mengonfigurasi URL dasar, koneksi database MySQL (`MySQLi`), dan *filter* autentikasi untuk melindungi rute yang membutuhkan sesi login. Contoh konfigurasi pada `.env` dan `app/Filters/AuthFilter.php`:

```ini
CI_ENVIRONMENT = development

app.baseURL = 'http://localhost:8081/'
app.indexPage = ''

database.default.hostname = localhost
database.default.database = db_rasa_resto
database.default.username = root
database.default.password =
database.default.DBDriver = MySQLi
database.default.port = 3306
```

```php
// app/Filters/AuthFilter.php
public function before(RequestInterface $request, $arguments = null)
{
    if (! session()->get('logged_in')) {
        return redirect()->to('/login')->with('error', 'Silakan login terlebih dahulu.');
    }
}
```

Filter tersebut didaftarkan sebagai alias `'auth'` di `app/Config/Filters.php`, lalu diterapkan pada grup rute terlindungi di `app/Config/Routes.php`.

---

### 3. Hands-on 1 - Latihan 1: Rasa Resto (`latihan1_rasa_resto`)
1. **Skema Basis Data (`database.sql`):** Membuat database `db_rasa_resto` dengan tabel `users` dan `menus` (`Makanan`, `Minuman`, `Dessert`) lengkap dengan 5 data menu awal.
2. **Model (`MenuModel.php`):** Mengelola tabel `menus` dengan `$useTimestamps = true` dan `$allowedFields = ['nama_menu', 'kategori', 'harga', 'deskripsi', 'foto']`.
3. **Controller & Upload Foto (`MenuController.php`):** Menangani operasi CRUD serta validasi gambar maksimal 2 MB sebelum dipindahkan ke `public/uploads/menu/`:

```php
public function store()
{
    $rules = [
        'nama_menu' => 'required|min_length[2]|max_length[120]',
        'kategori'  => 'required|in_list[Makanan,Minuman,Dessert]',
        'harga'     => 'required|integer|greater_than[0]',
        'foto'      => 'permit_empty|is_image[foto]|max_size[foto,2048]',
    ];

    if (! $this->validate($rules)) {
        return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
    }

    $fotoName = null;
    $file     = $this->request->getFile('foto');
    if ($file && $file->isValid() && ! $file->hasMoved()) {
        $fotoName = $file->getRandomName();
        $file->move(FCPATH . 'uploads/menu', $fotoName);
    }

    (new MenuModel())->insert([
        'nama_menu' => $this->request->getPost('nama_menu'),
        'kategori'  => $this->request->getPost('kategori'),
        'harga'     => (int) $this->request->getPost('harga'),
        'deskripsi' => $this->request->getPost('deskripsi'),
        'foto'      => $fotoName,
    ]);

    return redirect()->to('/menu')->with('success', 'Menu berhasil ditambahkan!');
}
```

4. **Layout & View (`layouts/main.php`, `menu/index.php`):** Mengadopsi tata letak *sidebar* biru ala SB Admin dengan kartu ringkasan kategori pada `DashboardController::index()`.

---

### 4. Hands-on 2 - Latihan 2A: SIAKAD (`latihan2a_siakad`)
1. **Skema Basis Data Relasional (`database.sql`):** Membuat database `db_siakad` dengan 6 tabel (`users`, `mahasiswa`, `dosen`, `mata_kuliah`, `krs`, `nilai`) serta relasi *Foreign Key* berantai (`ON DELETE CASCADE` dan `ON DELETE SET NULL`).
2. **Konversi Nilai Otomatis (`Models/NilaiModel.php`):** Mengubah `nilai_angka` menjadi `nilai_huruf` (`A`, `AB`, `B`, `BC`, `C`, `D`, `E`) dan `bobot` secara konsisten saat input maupun pembaruan nilai:

```php
public static function konversiNilai(float $angka): array
{
    if ($angka >= 86) return ['A', 4.00];
    if ($angka >= 76) return ['AB', 3.50];
    if ($angka >= 66) return ['B', 3.00];
    if ($angka >= 61) return ['BC', 2.50];
    if ($angka >= 56) return ['C', 2.00];
    if ($angka >= 41) return ['D', 1.00];
    return ['E', 0.00];
}
```

3. **Perhitungan IPS & IPK (`Controllers/TranskripController.php`):** Mengelompokkan hasil studi per `semester` dan `tahun_akademik`, lalu menghitung total mutu (`sks * bobot`) untuk memperoleh nilai IPS tiap semester dan IPK kumulatif mahasiswa.

---

### 5. Hands-on 2 - Latihan 2B: Vaselle (`latihan2b_vaselle`)
1. **Skema Basis Data (`database.sql`):** Membuat database `db_vaselle` (`users`, `products`, `orders`, `order_items`) dengan 2 peran berbeda: `admin` dan `customer`.
2. **Pemisahan Hak Akses (`Filters/AdminFilter.php`):** Memastikan rute `/admin/*` hanya dapat diakses oleh akun berstatus `admin`.
3. **Keranjang Session & Checkout Simulasi (`CartController.php` & `CheckoutController.php`):** Menyimpan item keranjang pada `session()->get('cart')` dan memproses pesanan saat checkout sekaligus mengurangi stok produk:

```php
$orderId = $orderModel->insert([
    'user_id'          => session()->get('user_id'),
    'recipient_name'   => $this->request->getPost('recipient_name'),
    'phone'            => $this->request->getPost('phone'),
    'shipping_address' => $this->request->getPost('shipping_address'),
    'notes'            => $this->request->getPost('notes'),
    'payment_method'   => $this->request->getPost('payment_method'),
    'total_amount'     => $total,
    'status'           => 'Pending',
]);
```

4. **Panel Admin (`AdminController.php`, `AdminProductController.php`, `AdminOrderController.php`):** Menampilkan ringkasan metrik toko (termasuk pendapatan dari pesanan berstatus `Selesai`), CRUD katalog produk, serta pembaruan status pesanan.

---

## Panduan Menjalankan Aplikasi

1. Buka `C:\xampp\php\php.ini` dan aktifkan ekstensi `intl` (`extension=intl`).
2. Nyalakan **MySQL** di XAMPP Control Panel dan import ketiga file `database.sql` (`db_rasa_resto`, `db_siakad`, `db_vaselle`).
3. Jalankan masing-masing server lokal dari folder proyek terkait:

| Aplikasi | Folder Proyek | Perintah Jalankan (`spark`) | URL Akses | Akun Login Default |
| :--- | :--- | :--- | :--- | :--- |
| **Latihan 1 - Rasa Resto** | `W09/latihan1_rasa_resto` | `php spark serve --port=8081` | `http://localhost:8081` | `admin` / `admin123` |
| **Latihan 2A - SIAKAD** | `W09/latihan2a_siakad` | `php spark serve --port=8082` | `http://localhost:8082` | `admin` / `admin123` |
| **Latihan 2B - Vaselle** | `W09/latihan2b_vaselle` | `php spark serve --port=8083` | `http://localhost:8083` | Admin: `admin@vaselle.com` / `admin123`<br>Customer: `customer@vaselle.com` / `customer123` |

*(Jika `extension=intl` belum diaktifkan di `php.ini`, gunakan: `C:\xampp\php\php.exe -d extension=intl -S localhost:808X -t public system/rewrite.php`).*

---

## Preview dan Hasil Eksekusi

Berikut adalah tangkapan layar pengujian masing-masing bagian *Hands-on*:

### Bagian 1 - Hands-on 1: Latihan 1 (Rasa Resto)

#### 1. Halaman Autentikasi Pengguna
Tampilan login card **RASA RESTO - Restaurant Management System** sebelum memasuki dashboard aplikasi.

![Login Rasa Resto](assets/01_rasa_login.png)

#### 2. Halaman Utama (Dashboard Rasa Resto)
Tampilan dashboard dengan sidebar navigasi, sapaan pengguna aktif, dan empat kartu statistik ringkasan menu (`Total Menu`, `Makanan`, `Minuman`, `Dessert`).

![Dashboard Rasa Resto](assets/02_rasa_dashboard.png)

#### 3. Halaman Daftar Menu
Menampilkan tabel menu restoran lengkap dengan foto thumbnail, kategori, harga terformat Rupiah, deskripsi, serta tombol aksi Edit dan Hapus.

![Daftar Menu Rasa Resto](assets/03_rasa_daftar_menu.png)

#### 4. Form Tambah Menu (CRUD + Upload Foto)
Pengisian formulir tambah menu baru beserta unggah gambar menu (`max 2 MB`).

![Tambah Menu Rasa Resto](assets/04_rasa_tambah_menu.png)

#### 5. Tampilan Setelah Penambahan Data Menu
Pengalihan kembali ke halaman Daftar Menu dengan notifikasi sukses dan baris data menu baru yang sudah tersimpan di database.

![Setelah CRUD Rasa Resto](assets/05_rasa_after_crud.png)

---

### Bagian 2 - Hands-on 2: Latihan 2A (SIAKAD ITS)

#### 1. Halaman Autentikasi Pengguna
Halaman login **SIAKAD ITS - Sistem Informasi Akademik**.

![Login SIAKAD](assets/06_siakad_login.png)

#### 2. Halaman Utama (Dashboard SIAKAD)
Dashboard utama yang menampilkan ringkasan statistik Mahasiswa, Dosen, dan Mata Kuliah.

![Dashboard SIAKAD](assets/07_siakad_dashboard.png)

#### 3. Halaman Pengelolaan Data Mahasiswa
Tabel manajemen data mahasiswa (NIM, Nama, Jenis Kelamin, Jurusan, Angkatan, Email) beserta fitur tambah, edit, dan hapus.

![Data Mahasiswa SIAKAD](assets/08_siakad_mahasiswa.png)

#### 4. Halaman Pengelolaan Data Dosen
Tabel manajemen data dosen pengampu (NIDN, Nama, Email, Bidang Keahlian).

![Data Dosen SIAKAD](assets/09_siakad_dosen.png)

#### 5. Halaman Pengelolaan Data Mata Kuliah
Tabel katalog mata kuliah beserta SKS, semester, dan relasi dosen pengampu.

![Data Mata Kuliah SIAKAD](assets/10_siakad_matakuliah.png)

#### 6. Halaman Pengelolaan Data KRS
Formulir pengambilan Kartu Rencana Studi (KRS) dan tabel daftar KRS aktif mahasiswa.

![Data KRS SIAKAD](assets/11_siakad_krs.png)

#### 7. Halaman Pengelolaan Data Nilai
Daftar nilai angka dan lencana nilai huruf mahasiswa hasil konversi otomatis sistem.

![Data Nilai SIAKAD](assets/12_siakad_nilai.png)

#### 8. Halaman Daftar Transkrip Mahasiswa
Daftar seluruh mahasiswa dengan tombol akses cepat menuju halaman transkrip masing-masing.

![Daftar Transkrip SIAKAD](assets/13_siakad_transkrip_list.png)

#### 9. Tampilan Detail Transkrip Salah Satu Mahasiswa
Rincian nilai per semester lengkap dengan perhitungan **Total SKS**, **IPS**, dan **IPK Kumulatif**.

![Detail Transkrip SIAKAD](assets/14_siakad_transkrip_detail.png)

---

### Bagian 3 - Hands-on 2: Latihan 2B (Vaselle)

#### 1. Halaman Login Vaselle
Halaman login bergaya minimalis untuk Customer dan Admin Vaselle.

![Login Vaselle](assets/15_vaselle_login.png)

#### 2. Katalog Produk Vaselle (Storefront)
Halaman beranda etalase toko yang menampilkan hero banner dan grid katalog produk vas pilihan.

![Katalog Produk Vaselle](assets/16_vaselle_katalog.png)

#### 3. Halaman Detail Produk
Informasi lengkap produk meliputi kategori, harga, deskripsi, ketersediaan stok, dan tombol tambah ke keranjang.

![Detail Produk Vaselle](assets/17_vaselle_detail_produk.png)

#### 4. Fitur Keranjang Belanja (Shopping Cart)
Pengelolaan kuantitas item dalam keranjang belanja berbasis session beserta perhitungan total otomatis.

![Keranjang Belanja Vaselle](assets/18_vaselle_cart.png)

#### 5. Fitur Checkout Pesanan
Formulir informasi pengiriman, pemilihan metode pembayaran simulasi, dan ringkasan pesanan sebelum konfirmasi.

![Checkout Vaselle](assets/19_vaselle_checkout.png)

#### 6. Dashboard Admin Vaselle
Ringkasan statistik toko (Total Products, Total Orders, Customers, Revenue) untuk administrator.

![Dashboard Admin Vaselle](assets/20_vaselle_admin_dashboard.png)

#### 7. Halaman Pengelolaan Produk oleh Admin
Tabel manajemen katalog produk lengkap dengan status aktif, stok, harga, dan tombol CRUD.

![Manage Products Vaselle](assets/21_vaselle_admin_products.png)

Terimakasih.

---

## Identitas
- **Nama**   : A. Wildan Kevin Assyauqi  
- **NRP**    : 5025241265  
- **Kelas**  : Pemrograman Berbasis Kerangka Kerja - C
