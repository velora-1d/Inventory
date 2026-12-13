<p align="center">
  <img src="docs/assets/velora-logo.jpg" alt="Velora ID" width="180" />
</p>

# Velora Inventory Warehouse

**Velora Inventory** adalah sistem manajemen inventaris dan logistik multi-gudang berbasis web yang modern, aman, dan responsif. Dibangun dengan **Laravel 13**, **Vue.js 3**, **Inertia.js 2**, **Tailwind CSS 4**, **MySQL 8.0 / TiDB**, serta dilengkapi konfigurasi **Docker** untuk deployment produksi.

Dikembangkan oleh **Velora ID** - *Your Digital Solution Partner*.

---

## Preview aplikasi dan stack

Tampilan `/login` diambil dari aplikasi lokal pada 13 Desember 2026, tanpa login atau data operasional. Integrasi eksternal dan alur setelah login belum diuji pada preview ini.

![Preview Velora Inventory Warehouse](docs/assets/ui-preview.png)

### Stack diagram

![Stack Velora Inventory Warehouse](docs/assets/stack-diagram.png)

Diagram menunjukkan dependensi yang dideklarasikan di `package.json` dan `composer.json`. Garis putus-putus menunjukkan hubungan dependensi, bukan bukti panggilan runtime atau deployment.

| Komponen | Versi/rentang pada manifest |
|---|---|
| Vue | `^3.4.0` |
| Laravel | `^13.8` |
| Eloquent | `^13.8` |
| Tailwind CSS | `^4.3.2` |
| Vite | `^8.0.0` |

Lihat [hasil verifikasi preview](docs/VERIFICATION.md) dan [sumber aset diagram](docs/ASSET-SOURCES.md). Folder paket ini bernama `Velora-Inventory-Warehouse`; nama remote GitHub pada panduan clone mengikuti repositori asal.

## Fitur Utama

### 1. Dashboard & Analitik Real-Time
* **KPI Summary**: Ringkasan total produk aktif, nilai persediaan, transaksi draf, dan stok kritis.
* **Tren Transaksi**: Grafik analitik pergerakan barang masuk dan keluar.
* **Alert Stok Minimum**: Pemantauan produk dengan stok di bawah batas minimum.
* **Log Aktivitas**: Riwayat mutasi stok terbaru di halaman utama.

### 2. Master Data Terintegrasi
* **Data Barang**: Pengelolaan SKU, kategori, satuan dasar/beli/jual, harga beli/jual rata-rata tertimbang (*weighted average*), batas stok minimum, dan optimasi foto produk (WebP 800×800).
* **Kategori & Satuan**: Pengelompokan barang dan satuan operasional.
* **Supplier & Gudang / Lokasi**: Manajemen mitra penyedia dan multi-gudang (`GD-UTAMA`, `GD-CABANG`, dll).

### 3. Modul Transaksi Stok (Draft & Confirmed)
* **Barang Masuk & Barang Keluar**: Pencatatan transaksi dengan status *Draft* dan *Completed* serta rollback (*unconfirm*) yang aman dari stok negatif.
* **Transfer Stok Antar Gudang**: Pemindahan stok antar gudang dengan validasi ketersediaan stok sumber.
* **Stock Opname**: Penyesuaian stok fisik dengan stok sistem dan pencatatan selisih ke buku besar stok.
* **Retur Barang**: Pencatatan retur masuk (*return_in*) dan retur keluar ke supplier (*return_out*).

### 4. Laporan Logistik & Nilai Aset
* **Kartu Stok (`reports/ledger`)**: Mutasi mendetail per barang dan gudang.
* **Mutasi Barang (`reports/mutations`)**: Ringkasan agregat barang masuk dan keluar per periode.
* **Nilai Persediaan (`reports/valuation`)**: Estimasi valuasi aset berdasarkan harga rata-rata.
* **Laporan Stok Minimum (`reports/low-stock`)**: Daftar barang kritis dan di bawah minimum.
* **Print-to-PDF**: Dukungan gaya cetak profesional untuk seluruh laporan.

### 5. Manajemen Hak Akses, Keamanan & Isolasi Gudang
* **RBAC Matrix**: Manajemen Role & Permission berbasis `spatie/laravel-permission` (proteksi role bawaan dan validasi izin di seluruh route `GET/POST/PUT/PATCH/DELETE`).
* **Isolasi Gudang**: Staff yang ditugaskan ke gudang tertentu (`warehouse_id`) hanya dapat melihat, membuat, mengubah, menghapus, mengonfirmasi, atau membatalkan transaksi pada gudangnya sendiri.
* **Role Switch PIN**: Pengalihan tampilan role khusus Admin dengan verifikasi PIN 6-digit.
* **Pengaturan Notifikasi & Log Viewer**: Konfigurasi notifikasi per user dan akses Log Viewer yang dibatasi khusus Admin.

---

## Tech Stack (Berdasarkan Manifest)

* **Back-End**: Laravel Framework `^13.8` (PHP `^8.3`), Laravel Sanctum `^4.0`, Spatie Laravel Permission `^8.3`, Intervention Image `^4.2`
* **Front-End**: Vue.js `^3.4.0` (Composition API, TypeScript `^5.6.3`), Inertia.js `^2.0.0`
* **Styling & Build**: Tailwind CSS `^4.3.2`, Vite `^8.0.0`
* **Database**: MySQL 8.0 / MariaDB / TiDB (SQLite `:memory:` untuk automated testing)
* **Containerization**: Docker & Docker Compose (PHP-FPM + Nginx + Supervisor)

---

## System Requirements

* PHP >= 8.3 (dengan ekstensi `pdo_mysql`, `mbstring`, `openssl`, `gd` untuk WebP/image processing, `xml`, `ctype`, `json`)
* Composer >= 2.x
* Node.js >= 20 & NPM
* MySQL 8.0+ (atau database kompatibel)

---

## Panduan Instalasi Lokal

1. **Clone repositori**:
   ```bash
   git clone --branch commercial https://github.com/velora-1d/Inventory.git
   cd Inventory
   ```

2. **Instal dependensi PHP & JavaScript**:
   ```bash
   composer install
   npm ci --ignore-scripts
   ```

3. **Salin konfigurasi environment**:
   ```bash
   cp .env.example .env
   ```
   Atur koneksi database (`DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`) dan `APP_URL` di `.env`.

4. **Generate application key & storage link**:
   ```bash
   php artisan key:generate
   php artisan storage:link
   ```

5. **Jalankan migrasi database**:
   ```bash
   php artisan migrate
   ```

6. **Seed Role & Permission (wajib untuk production & local)**:
   ```bash
   php artisan db:seed --class=RoleAndPermissionSeeder
   ```

7. **(Opsional - Local/Testing saja) Seed Data Demo**:
   `InventoryMasterSeeder` dibatasi hanya untuk environment `local`/`testing` pada database kosong, dan mewajibkan variabel `INVENTORY_DEMO_PASSWORD` minimal 16 karakter (tidak ada password default yang di-hardcode):
   ```bash
   INVENTORY_DEMO_PASSWORD="GantiPasswordDemoMinimal16Karakter" php artisan db:seed
   ```
   Akun demo yang dibuat saat seeding:
   * `admin@inventory.com` (Admin - seluruh gudang)
   * `staff.utama@inventory.com` (Staff Gudang - Gudang Utama)
   * `staff.cabang@inventory.com` (Staff Gudang - Gudang Cabang)

8. **Build asset frontend & jalankan server**:
   ```bash
   npm run build
   php artisan serve
   ```
   Akses aplikasi di **`http://127.0.0.1:8000`**.

---

## Testing & Quality Assurance

Jalankan test suite PHPUnit (menggunakan SQLite `:memory:` sesuai `phpunit.xml`):
```bash
php artisan test
```

Jalankan type-check & production build frontend:
```bash
npm run build
```

Jalankan linter frontend:
```bash
npm run lint
```

---

## Panduan Deployment Docker

1. **Siapkan `.env`** dengan konfigurasi production (`APP_ENV=production`, `APP_DEBUG=false`, `APP_KEY` yang valid, serta kredensial database produksi).
2. **Build dan jalankan container**:
   ```bash
   docker-compose up -d --build
   ```
3. **Jalankan migrasi & seeder permission**:
   ```bash
   docker-compose exec app php artisan migrate --force
   docker-compose exec app php artisan db:seed --class=RoleAndPermissionSeeder --force
   ```
4. Buat akun Admin awal melalui Tinker atau form registrasi yang sesuai sebelum menonaktifkan registrasi publik jika diperlukan.

---

## Troubleshooting

* **Gagal upload foto produk**: Pastikan ekstensi PHP `gd` aktif dan `php artisan storage:link` sudah dijalankan (atau konfigurasi S3/R2 lengkap jika `FILESYSTEM_DISK=s3`).
* **Demo seeder gagal**: Pastikan `APP_ENV=local` atau `testing`, database masih kosong, dan `INVENTORY_DEMO_PASSWORD` diset minimal 16 karakter.
* **403 saat mengakses transaksi gudang lain**: Pastikan akun user memiliki `warehouse_id = null` (Admin) atau mengakses transaksi milik gudangnya sendiri.

---

## Lisensi

* Kode sumber aplikasi komersial ini dilisensikan di bawah ketentuan **[COMMERCIAL-LICENSE.md](COMMERCIAL-LICENSE.md)** (Copyright © 2026 Velora ID).
* Komponen open-source pihak ketiga tetap tunduk pada lisensi masing-masing sebagaimana tercantum di **[THIRD-PARTY-NOTICES.md](THIRD-PARTY-NOTICES.md)**.

---

## Support & Kontak Velora ID

* **Brand**: Velora ID (*Your Digital Solution Partner*)
* **Website**: [https://ve-lora.my.id](https://ve-lora.my.id)
* **GitHub**: [velora-1d](https://github.com/velora-1d)
* **WhatsApp**: `085117776596`
* **Email**: `velora648@gmail.com`
* **Lokasi**: Bandung, Indonesia
