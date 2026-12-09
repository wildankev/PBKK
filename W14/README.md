# Tugas 14 - Pemrograman Berbasis Kerangka Kerja C

Assalamualaikum Warahmatullahi Wabarakatuh,

Pada pertemuan minggu ke-14 mata kuliah **Pemrograman Berbasis Kerangka Kerja (PBKK) - C**, diimplementasikan aplikasi **TIKETIN (Online Ticket Booking & Management System)** menggunakan **CodeIgniter 4**, **MySQL (`db_ticketin`)**, dan **Bootstrap 5**. Aplikasi ini dibangun sesuai spesifikasi pada referensi materi kuliah yang dapat diakses melalui tautan [berikut](https://fajarbaskoro.blogspot.com/2026/12/latihan-framework-ticketin-code-igniter.html).

Sistem TIKETIN memisahkan hak akses menjadi tiga peran utama (`customer`, `officer`, dan `admin`) untuk mengelola katalog acara dari 5 kategori event, pemesanan dan pembayaran simulasi, penerbitan E-Ticket otomatis, validasi check-in di gerbang masuk, hingga dashboard laporan penjualan pengelola.

---

## Langkah Implementasi

### 1. Struktur Proyek `W14`

```text
W14/
|-- app/
|   |-- Config/
|   |   |-- App.php
|   |   |-- Database.php
|   |   |-- Filters.php
|   |   `-- Routes.php
|   |-- Controllers/
|   |   |-- AdminBookingController.php
|   |   |-- AdminController.php
|   |   |-- AdminEventController.php
|   |   |-- AuthController.php
|   |   |-- BookingController.php
|   |   |-- HomeController.php
|   |   `-- ValidationController.php
|   |-- Filters/
|   |   |-- AuthFilter.php
|   |   `-- RoleFilter.php
|   |-- Models/
|   |   |-- BookingModel.php
|   |   |-- CategoryModel.php
|   |   |-- ETicketModel.php
|   |   |-- EventModel.php
|   |   |-- TicketTypeModel.php
|   |   `-- UserModel.php
|   `-- Views/
|       |-- admin/
|       |   |-- bookings/index.php
|       |   |-- dashboard.php
|       |   `-- events/
|       |       |-- form.php
|       |       `-- index.php
|       |-- auth/
|       |   |-- login.php
|       |   `-- register.php
|       |-- customer/
|       |   |-- bookings.php
|       |   `-- tickets.php
|       |-- home/
|       |   |-- detail.php
|       |   `-- index.php
|       |-- layouts/
|       |   |-- admin.php
|       |   `-- main.php
|       `-- officer/
|           `-- validate.php
|-- assets/
|   |-- 01_home_katalog_events.png
|   |-- 02_event_detail_booking.png
|   |-- 03_login.png
|   |-- 04_customer_bookings.png
|   |-- 05_customer_eticket.png
|   |-- 06_officer_validate.png
|   |-- 07_admin_dashboard.png
|   |-- 08_admin_events_crud.png
|   `-- 09_admin_bookings.png
|-- public/
|-- system/
|-- writable/
|-- .env
|-- database.sql
|-- README.md
`-- spark
```

### 2. Perancangan Basis Data (`database.sql`)

Skema database `db_ticketin` terdiri atas 6 tabel relasional: `users`, `categories`, `events`, `ticket_types`, `bookings`, dan `e_tickets`. Setiap acara memiliki kategori tiket terpisah (`Regular` dan `VIP`) beserta pelacakan `quota` dan `sold`, sedangkan E-Ticket diterbitkan per jumlah tiket yang dibeli dengan kode unik dan status `valid` atau `used`:

```sql
CREATE TABLE ticket_types (
    id INT AUTO_INCREMENT PRIMARY KEY,
    event_id INT NOT NULL,
    name VARCHAR(80) NOT NULL,
    price INT NOT NULL,
    quota INT NOT NULL,
    sold INT NOT NULL DEFAULT 0,
    CONSTRAINT fk_ticket_event FOREIGN KEY (event_id) REFERENCES events(id) ON DELETE CASCADE
);

CREATE TABLE bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    booking_code VARCHAR(40) NOT NULL UNIQUE,
    user_id INT NOT NULL,
    event_id INT NOT NULL,
    ticket_type_id INT NOT NULL,
    quantity INT NOT NULL,
    total_price INT NOT NULL,
    payment_method VARCHAR(50) NOT NULL DEFAULT 'Transfer Bank (Simulasi)',
    status ENUM('pending', 'paid', 'cancelled') NOT NULL DEFAULT 'pending',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_bookings_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    CONSTRAINT fk_bookings_event FOREIGN KEY (event_id) REFERENCES events(id) ON DELETE CASCADE,
    CONSTRAINT fk_bookings_type FOREIGN KEY (ticket_type_id) REFERENCES ticket_types(id) ON DELETE RESTRICT
);

CREATE TABLE e_tickets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    booking_id INT NOT NULL,
    ticket_code VARCHAR(50) NOT NULL UNIQUE,
    attendee_name VARCHAR(120) NOT NULL,
    status ENUM('valid', 'used') NOT NULL DEFAULT 'valid',
    checked_in_at DATETIME NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_eticket_booking FOREIGN KEY (booking_id) REFERENCES bookings(id) ON DELETE CASCADE
);
```

File `database.sql` juga menyertakan 3 akun awal (`admin`, `officer`, `customer`), 5 kategori event (`Seminar & Workshop`, `Konser & Pertunjukan`, `Kegiatan Pendidikan`, `Festival & Pameran`, `Kegiatan Komunitas`), 5 data acara aktif beserta tier tiket `Regular` dan `VIP`, serta 1 sampel E-Ticket aktif (`TKT-ITS-2026001`) untuk pengujian validasi.

### 3. Autentikasi, Filter RBAC, dan Routing

Perlindungan rute diimplementasikan menggunakan dua custom filter pada `app/Filters/`, yaitu `AuthFilter` (`'auth'`) dan `RoleFilter` (`'role'`), yang dipasang per grup rute di `app/Config/Routes.php`.

- `app/Filters/AuthFilter.php` memeriksa sesi `logged_in` dan mengarahkan pengunjung yang belum login kembali ke `/login`.
- `app/Filters/RoleFilter.php` membatasi akses halaman sesuai argumen peran (`admin` atau `officer`):

```php
public function before(RequestInterface $request, $arguments = null)
{
    if (! session()->get('logged_in')) {
        return redirect()->to('/login')->with('error', 'Silakan login terlebih dahulu.');
    }

    $role = (string) session()->get('role');
    if ($arguments && ! in_array($role, $arguments, true)) {
        return redirect()->to('/')->with('error', 'Akses ditolak untuk peran akun Anda.');
    }
}
```

- `app/Config/Routes.php` membagi rute ke dalam area publik, customer (`auth`), officer (`auth` + `role:admin,officer`), dan admin (`auth` + `role:admin`):

```php
$routes->get('/', 'HomeController::index');
$routes->get('/events/(:segment)', 'HomeController::detail/$1');

$routes->group('', ['filter' => 'auth'], static function ($routes) {
    $routes->post('bookings/store', 'BookingController::store');
    $routes->get('my-bookings', 'BookingController::myBookings');
    $routes->post('my-bookings/pay/(:num)', 'BookingController::pay/$1');
    $routes->get('my-tickets', 'BookingController::myTickets');
});

$routes->group('officer', ['filter' => ['auth', 'role:admin,officer']], static function ($routes) {
    $routes->get('validate', 'ValidationController::index');
    $routes->post('validate', 'ValidationController::verify');
});

$routes->group('admin', ['filter' => ['auth', 'role:admin']], static function ($routes) {
    $routes->get('/', 'AdminController::dashboard');
    $routes->get('events', 'AdminEventController::index');
    // ... CRUD event & manajemen status booking
});
```

### 4. Pemesanan Tiket & Penerbitan E-Ticket (`BookingController.php`)

Pada `BookingController::store()`, sistem menghitung sisa kuota tiket (`$ticket['quota'] - $ticket['sold']`), membuat kode booking unik `BKG-YYYYMMDD-XXXX` berstatus `pending`, dan memperbarui jumlah `sold` pada tabel `ticket_types`. Setelah pengguna menekan tombol bayar simulasi melalui `BookingController::pay(int $id)`, status pesanan berubah menjadi `paid` dan sistem otomatis menerbitkan E-Ticket sebanyak `quantity` pada tabel `e_tickets`:

```php
$bookingModel->update($id, ['status' => 'paid']);

$existingCount = $eTicketModel->where('booking_id', $id)->countAllResults();
if ($existingCount === 0) {
    $attendeeName = (string) session()->get('name');
    for ($i = 1; $i <= (int) $booking['quantity']; $i++) {
        $code = 'TKT-' . strtoupper(substr(md5($booking['booking_code'] . '-' . $i . '-' . microtime()), 0, 8));
        $eTicketModel->insert([
            'booking_id'    => $id,
            'ticket_code'   => $code,
            'attendee_name' => $attendeeName,
            'status'        => 'valid',
        ]);
    }
}
```

### 5. Validasi Check-in Officer (`ValidationController.php`)

Petugas gerbang (`officer`) atau `admin` memverifikasi kode tiket di halaman `/officer/validate`. Tiket berstatus `valid` diubah menjadi `used` beserta timestamp `checked_in_at`, sedangkan tiket yang tidak ditemukan atau sudah pernah dipakai akan ditolak dengan pesan galat:

```php
public function verify()
{
    $code         = strtoupper(trim((string) $this->request->getPost('ticket_code')));
    $eTicketModel = new ETicketModel();
    $ticket       = $eTicketModel->getByCodeDetailed($code);

    if (! $ticket) {
        return redirect()->to('/officer/validate')
            ->with('error', 'Kode tiket "' . $code . '" tidak ditemukan atau tidak valid.');
    }

    if ($ticket['status'] === 'used') {
        return redirect()->to('/officer/validate')
            ->with('error', 'Tiket "' . $code . '" sudah pernah check-in pada ' . $ticket['checked_in_at'] . '.')
            ->with('checked_ticket', $ticket);
    }

    $now = date('Y-m-d H:i:s');
    $eTicketModel->update($ticket['id'], [
        'status'        => 'used',
        'checked_in_at' => $now,
    ]);
    // ...
}
```

### 6. Dashboard & Manajemen Pengelola (`AdminController.php`)

Pada `AdminController::dashboard()`, pengelola mendapatkan ringkasan total acara, total pemesanan, total tiket terjual, total pendapatan dari transaksi `paid`, serta rekap penjualan per acara dengan query join `categories` dan `ticket_types`:

```php
$soldRow = $ticketModel->selectSum('sold')->first();
$revRow  = $bookingModel->selectSum('total_price')->where('status', 'paid')->first();

$eventSales = $eventModel->select('events.title, events.event_date, categories.name AS category_name, COALESCE(SUM(ticket_types.sold), 0) AS sold_count, COALESCE(SUM(ticket_types.sold * ticket_types.price), 0) AS est_revenue')
    ->join('categories', 'categories.id = events.category_id')
    ->join('ticket_types', 'ticket_types.event_id = events.id', 'left')
    ->groupBy('events.id')
    ->orderBy('sold_count', 'DESC')
    ->findAll();
```

---

## Panduan Menjalankan Aplikasi

1. Pastikan layanan **MySQL / MariaDB** dan **PHP (>= 8.1 dengan ekstensi `intl` dan `mysqli` aktif)** sudah berjalan.
2. Impor file `database.sql` ke MySQL untuk membuat database `db_ticketin` beserta seluruh tabel dan data awal:
   ```bash
   mysql -u root < database.sql
   ```
3. Sesuaikan konfigurasi koneksi database pada `.env` atau `app/Config/Database.php` bila port atau kredensial MySQL berbeda dari default (`127.0.0.1`, user `root`, password kosong, database `db_ticketin`).
4. Jalankan server pengembangan CodeIgniter 4 pada port `8094` dari dalam direktori `W14`:
   ```bash
   php spark serve --port=8094
   ```
   atau menggunakan built-in PHP server:
   ```bash
   php -S localhost:8094 -t public system/rewrite.php
   ```
5. Buka browser dan akses `http://localhost:8094`.

### Akun Demo Sistem

| Peran | Email | Password | Akses Utama |
| :--- | :--- | :--- | :--- |
| **Customer** | `customer@ticketin.id` | `customer123` | Pesan tiket, pembayaran simulasi, lihat E-Ticket (`/my-bookings`, `/my-tickets`) |
| **Officer** | `officer@ticketin.id` | `admin123` | Validasi & check-in kode E-Ticket di gerbang (`/officer/validate`) |
| **Admin** | `admin@ticketin.id` | `admin123` | Dashboard laporan, CRUD acara & kuota tiket, manajemen status booking (`/admin`) |

---

## Preview dan Hasil Eksekusi

### 1. Halaman Katalog Acara (`/`)
Menampilkan hero pencarian acara, filter 5 kategori event, harga terendah per acara, dan sisa kuota tiket tersedia.

![Home Katalog Events](assets/01_home_katalog_events.png)

### 2. Halaman Detail Acara & Form Pemesanan (`/events/its-tech-summit-2026`)
Menampilkan deskripsi lengkap acara, jadwal dan lokasi, tabel kategori tiket (`Regular` & `VIP`), serta form pemesanan tiket.

![Event Detail & Booking](assets/02_event_detail_booking.png)

### 3. Halaman Login (`/login`)
Halaman autentikasi pengguna dengan pengalihan otomatis sesuai peran akun (`customer`, `officer`, atau `admin`).

![Halaman Login](assets/03_login.png)

### 4. Riwayat Pemesanan Customer (`/my-bookings`)
Daftar transaksi pemesanan milik pengguna beserta status `pending` / `paid` dan tombol konfirmasi pembayaran simulasi.

![Customer Bookings](assets/04_customer_bookings.png)

### 5. Halaman E-Ticket Customer (`/my-tickets`)
Kartu E-Ticket digital dengan kode unik tiket (`TKT-...`), kode QR visual, status `VALID`, serta detail acara dan pemegang tiket.

![Customer E-Tickets](assets/05_customer_eticket.png)

### 6. Validasi Check-in Officer (`/officer/validate`)
Konsol Officer untuk memeriksa dan melakukan check-in kode E-Ticket (`TKT-ITS-2026001`) sehingga status berubah menjadi `USED` dan tercatat pada riwayat check-in.

![Officer Check-in Validation](assets/06_officer_validate.png)

### 7. Dashboard Pengelola Admin (`/admin`)
Ringkasan KPI (`Total Acara`, `Total Pemesanan`, `Tiket Terjual`, `Total Pendapatan`) serta tabel laporan penjualan tiket per acara.

![Admin Dashboard](assets/07_admin_dashboard.png)

### 8. Kelola Acara Admin (`/admin/events`)
Halaman manajemen daftar acara lengkap dengan kategori, jadwal, total kuota terjual, status publikasi, dan aksi tambah/ubah/hapus acara.

![Admin Kelola Acara](assets/08_admin_events_crud.png)

### 9. Manajemen Pemesanan Admin (`/admin/bookings`)
Daftar seluruh transaksi pemesanan masuk dari pelanggan beserta fitur pengubahan status pesanan oleh Admin.

![Admin Pemesanan](assets/09_admin_bookings.png)

---

Terimakasih.

## Identitas
- **Nama**: A. Wildan Kevin Assyauqi
- **NRP**: 5025241265
- **Kelas**: Pemrograman Berbasis Kerangka Kerja - C
