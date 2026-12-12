# LayarNusantara — Sistem Manajemen & Reservasi Bioskop & Teater Independen

## 1. Nama & Deskripsi Aplikasi
**LayarNusantara** adalah aplikasi web berbasis Laravel untuk mengelola jadwal penayangan film independen, dokumenter, dan pertunjukan teater panggung serta sistem reservasi kursi interaktif. Aplikasi ini menerapkan 14 konsep Pemrograman Berorientasi Objek (PBO) menggunakan custom class (`app/Domain`, `app/Interfaces`, `app/Services`, `app/Traits`, `app/Exceptions`) untuk mencegah *double-booking* kursi, menghitung tarif kursi secara polimorfik, dan memvalidasi kuota kode promo.

## 2. Identitas Mahasiswa
- **Nama:** ZAHRA NAILA FAUZIAH
- **NPM / NIM:** 2025606601046
- **Email:** 2025606601046@student.umpri.ac.id
- **Kelas:** B Semester 3
- **Nomor & Tema Project:** 05 — Sistem Reservasi Bioskop & Teater

## 3. Teknologi yang Digunakan
- **PHP:** 8.2+
- **Framework:** Laravel 11 / 12
- **Database:** MySQL (XAMPP)
- **Frontend:** Blade Template, Tailwind CSS, JavaScript

## 4. Daftar Fitur Aplikasi
1. **Autentikasi & Multi-Role:** Login dan Logout dengan pemisahan hak akses **Kurator (Admin)** dan **Penonton (User)**.
2. **Dashboard Statistik:** Ringkasan jumlah karya tayang, jadwal aktif, total tiket terjual, dan pendapatan.
3. **Operasi CRUD Utama:** Pengelolaan data Karya (Film/Teater), Studio, Jadwal Tayang, Kode Promo, dan Reservasi.
4. **Pemilihan Kursi Interaktif (Fitur Unik):** Peta kursi real-time (*Premiere* & *Reguler*) dengan penguncian transaksi database (`DB::transaction`) agar kursi tidak terpesan ganda.
5. **Sistem Kode Promo & E-Ticket:** Perhitungan diskon otomatis (`DESEMBER20`), pembuatan kode booking unik, dan fitur Check-In penonton oleh Kurator.
6. **Pencarian, Filter & Laporan:** Filter katalog berdasarkan kategori karya serta rekapitulasi laporan reservasi.

## 5. Pemetaan Implementasi 14 Materi PBO
| No. | Konsep PBO | Implementasi Class & Letak File |
| :--- | :--- | :--- |
| **1–2** | Class & Object | `app/Domain/TheaterSeat.php`, `RegularSeat.php`, `PremiereSeat.php`, `app/Services/ReservationService.php`, `app/Models/Film.php` |
| **3** | Constructor | `__construct()` pada `app/Http/Controllers/ReservationController.php` dan `app/Domain/TheaterSeat.php` |
| **4** | Method | Fungsi bisnis pada `app/Services/ReservationService.php` (`createReservation()`, kalkulasi & validasi promo) |
| **5** | Encapsulation | Modifier `private` & `protected` + getter/setter pada `app/Domain/TheaterSeat.php` & `PremiereSeat.php` |
| **6** | Abstraction | `app/Domain/TheaterSeat.php` sebagai kerangka dasar tipe kursi yang tidak dapat diinstansiasi langsung |
| **7** | Inheritance | `abstract class TheaterSeat` diturunkan ke `RegularSeat` dan `PremiereSeat` (`extends`) di `app/Domain/` |
| **8–9** | Polymorphism & Overriding | Overriding method `calculatePrice()` dan `getCategoryLabel()` pada `RegularSeat` vs `PremiereSeat` |
| **10** | Interface | `app/Interfaces/SeatPricingInterface.php` diimplementasikan (`implements`) oleh `TheaterSeat` |
| **11** | Relasi Antarkelas | Inheritance (`extends`/`implements`), Composition (`Reservation`–`ReservationSeat`), Association/Aggregation (`Film`–`Schedule`–`Studio`) |
| **12** | Exception Handling | Custom Exception `app/Exceptions/SeatAlreadyBookedException.php` dan blok `try-catch` pada transaksi reservasi |
| **13** | Collection Framework | Penggunaan Laravel `Collection` (`collect()`, `map()`, `filter()`, `sum()`) di `ReservationService.php` |
| **14** | Prinsip SOLID & Publikasi | Pemisahan Controller–Service (SRP), perluasan subclass tanpa ubah kode lama (OCP/LSP), unit test, & 14 commit bertahap |

## 6. Panduan Instalasi & Konfigurasi Database
1. `git clone https://github.com/2025606601046-hub/pbo-laravel-05-bioskop.git && cd pbo-laravel-05-bioskop`
2. `composer install`
3. `cp .env.example .env && php artisan key:generate`
4. Buat database MySQL `pbo_laravel_bioskop`, sesuaikan `.env`, lalu jalankan `php artisan migrate:fresh --seed`
   - **Admin:** `admin@layarnusantara.id` | `password123`
   - **User:** `user@layarnusantara.id` | `password123`
5. `php artisan serve`

## 7. Screenshot Tampilan Aplikasi
### 1. Halaman Login LayarNusantara
<img width="877" height="532" alt="Cuplikan layar 2026-12-12 100936" src="https://github.com/user-attachments/assets/a60a6a57-bd15-4e31-95db-5654d28cc83b" />

### 2. Halaman Katalog Tayang & Pertunjukan
<img width="953" height="519" alt="Cuplikan layar 2026-12-12 101057" src="https://github.com/user-attachments/assets/a570a274-2572-407a-b43f-5718e36b7002" />

### 3. Peta Pemilihan Kursi Interaktif & Promo
<img width="955" height="495" alt="Cuplikan layar 2026-12-12 101920" src="https://github.com/user-attachments/assets/cfcfe93d-7201-4a42-a751-c7c54bb91e9a" />

### 4. Halaman E-Ticket / Digital Boarding Pass
<img width="941" height="506" alt="Cuplikan layar 2026-12-12 102324" src="https://github.com/user-attachments/assets/d2c652ff-c591-421f-acec-38d80a1582f8" />

### 5. Tampilan Cetak PDF E-Ticket
<img width="776" height="489" alt="Cuplikan layar 2026-12-12 102715" src="https://github.com/user-attachments/assets/fcbb883d-10da-42e0-8754-8fc4c18170f2" />

### 6. Dashboard Kurator & Operasional Teater (Admin)
<img width="941" height="495" alt="Cuplikan layar 2026-12-12 103310" src="https://github.com/user-attachments/assets/d8f758c1-1718-445a-883f-9393d382ecda" />

### 7. Halaman Manajemen CRUD Jadwal Tayang & Pertunjukan
<img width="949" height="502" alt="Cuplikan layar 2026-12-12 103452" src="https://github.com/user-attachments/assets/8d7cbbf9-d2ff-4187-9848-8f09baefbcf5" />


## 8. Tautan Video YouTube Demonstrasi
- **Link Video YouTube:** https://youtu.be/7C7YK8wcZ-A
