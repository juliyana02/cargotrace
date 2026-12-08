# CargoTrace

Sistem Informasi Manajemen dan Pelacakan Pengiriman Barang Berbasis Web
Proyek UAS Web Programming — **Juliyana (NIM 250180021)**, Universitas Malikussaleh.

Dibangun dengan **Laravel 12 (PHP)** dan database **SQLite** (satu file, tanpa perlu MySQL).

## Empat Peran Pengguna + Halaman Publik

| Peran | Akun demo | Yang bisa dilakukan |
|-------|-----------|---------------------|
| **Admin** | admin@cargotrace.test | Semua fitur: kelola pengiriman, produk, kurir, pelanggan, ekspedisi, lokasi, laporan, audit log, cuaca, kurs |
| **Pelanggan** | pelanggan@cargotrace.test | Daftar akun sendiri, belanja dari katalog produk, kirim barang, pilih moda, lacak paket miliknya, laporkan kendala |
| **Staf Gudang** | gudang@cargotrace.test | Catat paket diterima, transit, dan keluar dari gudang/hub; lihat daftar paket di gudang |
| **Kurir** | kurir@cargotrace.test | Lihat tugas yang ditugaskan, update status pengantaran, riwayat, laporkan kendala, peta rute tugas |
| **Publik (tanpa login)** | halaman /lacak | Cek status paket lewat nomor resi (nama pengirim disamarkan) |

Kata sandi semua akun demo: `password`

Hak akses dijaga di sisi server (middleware `role`). Pelanggan hanya melihat pengiriman miliknya, kurir hanya tugas miliknya, dan halaman admin menampilkan 403 bagi peran lain.

## Fitur

**Admin**
- Dashboard: kartu statistik, grafik status, grafik keterlambatan per ekspedisi, tren 14 hari, peta rute, aktivitas terbaru
- Peta Pengiriman: peta layar penuh semua rute aktif + lokasi/pelabuhan
- Shipments: CRUD, tugaskan kurir, filter, pagination, export CSV
- Tracking: pencarian nomor resi, timeline, peta, update status
- Exceptions: kelola kendala, tandai selesai (badge jumlah kendala terbuka di menu)
- Sumber Daya: Carriers, Lokasi & Pelabuhan, Manajemen Pengguna, Reports (filter, export, cetak)
- Intelijen Global: Monitoring Cuaca (Open-Meteo) dan Kurs & Nilai Tukar (ExchangeRate-API) + kalkulator
- Sistem: Audit Logs, Notifications, Profil

**Pelanggan:** dashboard, Katalog Produk (bergambar), Keranjang, Checkout pengiriman, Kirim Barang Sendiri, Pengiriman Saya, Lacak Paket, Laporkan Kendala, notifikasi, profil.

**Staf Gudang:** dashboard antrean paket, Paket di Gudang, Catat Paket (terima, transit, keluar, tahan), Lacak Paket, Laporkan Kendala.

**Moda transportasi:** setiap pengiriman memakai moda Udara (pesawat), Laut (kapal), atau Darat (truk). Ongkos kirim dan estimasi waktu dihitung dari jarak, berat, dan moda. Pelanggan melihat perbandingan ketiga moda secara langsung saat memilih.

**Katalog produk:** produk dikelola admin (gambar, harga, stok, berat). Pelanggan memilih produk sebagai isi paket; checkout otomatis membuat pengiriman dan mengurangi stok. Tidak ada sistem pembayaran karena fokus sistem adalah pengiriman.

**Pelacakan publik:** buka `/lacak`, masukkan nomor resi tanpa login.

**Kurir:** dashboard + peta rute, Tugas Pengiriman, Riwayat Pengantaran, update status, laporkan kendala, notifikasi, profil.

Notifikasi otomatis: pengiriman baru, tugas baru untuk kurir, perubahan status, kendala baru/selesai, pelanggan baru.

## Kebutuhan

- PHP 8.2+ (XAMPP terbaru cukup) dan Composer
- Ekstensi PHP aktif di `php.ini`: `pdo_sqlite`, `sqlite3`, `mbstring`, `openssl`, `fileinfo`, `zip`
- Internet: untuk `composer install`, grafik (Chart.js), peta (Leaflet), cuaca, dan kurs

## Cara Menjalankan (Windows)

1. Ekstrak zip, masuk ke folder `cargotrace`.
2. Klik dua kali **`setup.bat`** (cukup sekali). Setelah itu cukup **`run.bat`**.
3. Buka http://127.0.0.1:8000

Manual (VS Code Terminal, di dalam folder `cargotrace`):

```bash
composer install
php artisan migrate:fresh --seed
php artisan serve
```

Pindah dari versi lama: salin folder `vendor` dari proyek lama ke folder baru agar tidak perlu `composer install` lagi, lalu wajib jalankan `php artisan migrate:fresh --seed` karena struktur database bertambah (data lama akan diganti data contoh).

## Struktur Proyek

```
app/Http/Controllers   Auth, Dashboard, Shipment, Tracking, Exception, Carrier, Location, User, Product,
                       Audit, Notification, Profile, Map, Intel, Report, PublicTracking,
                       CustomerPortal, CustomerShop, CourierPortal, WarehousePortal
app/Http/Middleware    EnsureRole (pembatas akses per peran)
app/Models             User, Carrier, Shipment, ShipmentItem, Product, TrackingEvent, ShipmentException, Location, AuditLog, UserNotification
app/Support            Menu (menu per peran), Pricing (ongkir + ETA per moda), Audit, Notify, Cities, Csv, Icons
database/migrations    users, carriers, shipments, tracking_events, shipment_exceptions, locations, audit_logs, user_notifications
database/seeders       1 admin, 4 pelanggan, 3 kurir, 1 staf gudang, 12 produk, 4 ekspedisi, 12 lokasi, 42 pengiriman, kendala, notifikasi, audit log
resources/views        layout, auth, dan halaman tiap peran
routes/web.php         seluruh rute (dikelompokkan per peran)
```

## Catatan

- Reset data ke kondisi awal: `php artisan migrate:fresh --seed`
- Koordinat lokasi di data contoh adalah perkiraan.
- Port 8000 terpakai: `php artisan serve --port=8080`
- GitHub: `.env` dan file `.sqlite` sudah di `.gitignore`; folder `vendor` tidak perlu di-commit.
