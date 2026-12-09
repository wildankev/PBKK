# Tugas Pertemuan 9 - CodeIgniter 4 (MVC, Routing & View)

Dokumentasi tugas pemrograman mingguan mata kuliah **Pemrograman Berbasis Kerangka Kerja (PBKK) Kelas C - 2026**, Departemen Teknik Informatika, Fakultas Teknologi Elektro dan Informatika Cerdas, Institut Teknologi Sepuluh Nopember Surabaya.

Untuk materi kuliah dapat diakses melalui link [Pengenalan CodeIgniter](https://fajarbaskoro.blogspot.com/2019/02/pbkk-2-pengenalan-framework-code-igniter.html), [MVC dan Routing CI](https://fajarbaskoro.blogspot.com/2021/05/mvc-dan-routing-ci.html), dan [View dengan CodeIgniter](https://fajarbaskoro.blogspot.com/2022/04/pbkk-view-dengan-code-igniter.html).

---

## Deskripsi

Tugas pertemuan ke-9 ini membahas pengenalan kerangka kerja **CodeIgniter 4**, penerapan arsitektur **MVC (Model-View-Controller)**, konfigurasi **Routing** dan **Filter Autentikasi**, serta perancangan **View** berbasis Bootstrap 5. Seluruh latihan dikerjakan dalam satu folder tugas `W09/` dan terbagi menjadi dua bagian utama:

1. **Hands-on 1 - Latihan 1 (Rasa Resto):**
   - Membangun aplikasi **Rasa Resto - Restaurant Management System** berbasis CodeIgniter 4 dan MySQL (`db_rasa_resto`).
   - Menerapkan sistem autentikasi pengguna (`AuthController`, `AuthFilter`), halaman dashboard statistik menu, pengelolaan daftar menu restoran (CRUD), serta unggah foto menu.

2. **Hands-on 2 - Latihan 2A (SIAKAD) & Latihan 2B (Vaselle):**
   - **Latihan 2A - SIAKAD ITS:** Sistem Informasi Akademik berbasis CodeIgniter 4 dan MySQL (`db_siakad`) yang mengelola data Mahasiswa, Dosen, Mata Kuliah, Kartu Rencana Studi (KRS), Input & Konversi Nilai Otomatis, serta halaman Transkrip Nilai dengan perhitungan IPS per semester dan IPK kumulatif.
   - **Latihan 2B - Vaselle:** Aplikasi e-commerce dekorasi vas dan home decor (`db_vaselle`) dengan pemisahan hak akses **Customer** (jelajah katalog, detail produk, keranjang belanja berbasis session, checkout simulasi, riwayat pesanan) dan **Admin** (dashboard metrik toko, CRUD produk, manajemen status pesanan).

---

## Struktur Proyek

```text
W09/
├── assets/
│   └── .gitkeep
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
│   │   ├── Controllers/ (AuthController, DashboardController, MahasiswaController, DosenController, MataKuliahController, KrsController, NilaiController, TranskripController)
│   │   ├── Filters/ (AuthFilter.php)
│   │   ├── Models/ (UserModel, MahasiswaModel, DosenModel, MataKuliahModel, KrsModel, NilaiModel)
│   │   └── Views/ (auth/, dashboard/, dosen/, krs/, layouts/, mahasiswa/, matakuliah/, nilai/, transkrip/)
│   ├── .env
│   └── database.sql
├── latihan2b_vaselle/
│   ├── app/
│   │   ├── Config/ (App.php, Database.php, Filters.php, Routes.php)
│   │   ├── Controllers/ (HomeController, AuthController, CartController, CheckoutController, OrderController, AdminController, AdminProductController, AdminOrderController)
│   │   ├── Filters/ (AuthFilter.php, AdminFilter.php)
│   │   ├── Models/ (UserModel, ProductModel, OrderModel, OrderItemModel)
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

## Panduan Menjalankan Aplikasi

### 1. Prasyarat Lingkungan (XAMPP PHP 8.2 + MySQL)
1. Buka file `C:\xampp\php\php.ini` dan pastikan ekstensi **`intl`** sudah aktif dengan menghapus tanda `;` pada baris:
   ```ini
   extension=intl
   ```
   *(Catatan: Apabila belum ingin mengubah `php.ini`, server lokal tetap dapat dijalankan langsung menggunakan flag `-d extension=intl` seperti pada contoh perintah alternatif di bawah).*
2. Nyalakan modul **MySQL** melalui XAMPP Control Panel (pastikan berjalan pada host `localhost` port `3306` dengan user `root` tanpa password, atau sesuaikan file `.env` pada masing-masing proyek).

### 2. Import Database SQL
Import ketiga file skema dan data awal ke MySQL melalui phpMyAdmin atau terminal XAMPP:
- [`latihan1_rasa_resto/database.sql`](latihan1_rasa_resto/database.sql) -> menghasilkan database `db_rasa_resto`
- [`latihan2a_siakad/database.sql`](latihan2a_siakad/database.sql) -> menghasilkan database `db_siakad`
- [`latihan2b_vaselle/database.sql`](latihan2b_vaselle/database.sql) -> menghasilkan database `db_vaselle`

### 3. Menjalankan Server Lokal & Akun Login Default

| Aplikasi | Folder Proyek | Perintah Jalankan (`spark`) | URL Akses | Akun Login Default |
| :--- | :--- | :--- | :--- | :--- |
| **Latihan 1 - Rasa Resto** | `W09/latihan1_rasa_resto` | `php spark serve --port=8081` | `http://localhost:8081` | `admin` / `admin123` |
| **Latihan 2A - SIAKAD** | `W09/latihan2a_siakad` | `php spark serve --port=8082` | `http://localhost:8082` | `admin` / `admin123` |
| **Latihan 2B - Vaselle** | `W09/latihan2b_vaselle` | `php spark serve --port=8083` | `http://localhost:8083` | Admin: `admin@vaselle.com` / `admin123`<br>Customer: `customer@vaselle.com` / `customer123` |

*Alternatif apabila `extension=intl` belum diaktifkan di `php.ini` (dijalankan di dalam folder proyek masing-masing):*
```powershell
C:\xampp\php\php.exe -d extension=intl -S localhost:8081 -t public system/rewrite.php
```

---

## Ringkasan Arsitektur & Fitur Aplikasi

### 1. Hands-on 1 - Latihan 1: Rasa Resto (`latihan1_rasa_resto`)
- **Konfigurasi & Routing:** Mengamankan rute `/dashboard` dan `/menu/*` dengan `AuthFilter` agar pengguna yang belum login diarahkan ke `/login`.
- **Manajemen Menu (CRUD + Upload):** Mendukung penambahan, pengubahan, dan penghapusan menu makanan, minuman, serta dessert lengkap dengan validasi unggah foto maksimal 2 MB ke `public/uploads/menu/`.
- **Dashboard Statistik:** Menghitung ringkasan jumlah seluruh menu berdasarkan kategori secara langsung dari tabel `menus`.

### 2. Hands-on 2A - Latihan 2A: SIAKAD (`latihan2a_siakad`)
- **Master Data Akademik:** CRUD lengkap untuk entitas `mahasiswa`, `dosen`, dan `mata_kuliah` (relasi pengampu `dosen_id`).
- **KRS & Input Nilai Otomatis:** Pengambilan KRS per semester dengan pencegahan duplikasi, serta input `nilai_angka` yang otomatis mengonversi ke `nilai_huruf` (`A`, `AB`, `B`, `BC`, `C`, `D`, `E`) dan `bobot` (`0.00 - 4.00`).
- **Transkrip Nilai & IPK:** Halaman detail transkrip per mahasiswa mengelompokkan mata kuliah per tahun akademik dan semester, lengkap dengan perhitungan otomatis **IPS** dan **IPK**.

### 3. Hands-on 2B - Latihan 2B: Vaselle (`latihan2b_vaselle`)
- **Role-Based Access Control:** Menggunakan `AuthFilter` (pelanggan terautentikasi) dan `AdminFilter` (khusus pengelola toko pada rute `/admin/*`).
- **Alur Belanja Customer:** Storefront publik bergaya minimalis, detail produk dengan stok real-time, keranjang belanja berbasis session, serta checkout dengan metode pembayaran simulasi (*Transfer Bank (Simulasi)* dan *Cash on Delivery (COD)*) yang langsung mengurangi stok dan mencatat transaksi ke `orders` dan `order_items`.
- **Panel Admin:** Ringkasan total produk, total pesanan, jumlah pelanggan, serta total pendapatan dari pesanan berstatus `Selesai`, ditambah pengelolaan produk dan pembaruan status pesanan.

---

## Preview dan Hasil Eksekusi

Berikut adalah dokumentasi tangkapan layar hasil pengujian aplikasi yang dibagi sesuai bagian Hands-on:

---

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
