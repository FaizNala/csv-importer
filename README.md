# Import Pesanan CSV

Aplikasi Laravel + Inertia (React) untuk mengimpor pesanan dari file CSV. Dibuat sebagai jawaban technical test Full Stack Developer dengan SQLite.

## Persyaratan

- PHP 8.4+
- Composer
- Node.js + npm
- SQLite (aktif di PHP)

## Menjalankan Lokal

```bash
composer install
npm install
```

Buat file `.env` dari `.env.example`:

```bash
# Linux / macOS
cp .env.example .env
```

```powershell
# Windows (PowerShell)
Copy-Item .env.example .env
```

Generate application key:

```bash
php artisan key:generate
```

Konfigurasi SQLite: pastikan `.env` berisi

```
DB_CONNECTION=sqlite
DB_DATABASE=<absolut-path-ke-\database\database.sqlite>
```

lalu buat file `database/database.sqlite` (kosong) jika belum ada:

```bash
# Linux / macOS
touch database/database.sqlite
```

```powershell
# Windows (PowerShell)
New-Item database\database.sqlite
```

Build Frontend:

```bash
npm run build
```

Migrasi dan jalankan:

```bash
php artisan migrate
php artisan serve
```

Aplikasi berjalan di `http://localhost:8000`.

## Cara Menggunakan

1. Buka halaman utama → klik **Import CSV**.
2. Pilih file CSV dengan kolom `order_number, sku, qty, price`, lalu klik **Import**.
3. Hasilnya ditampilkan di halaman utama: total, berhasil, gagal, dan detail per baris gagal.

Contoh isi CSV (`technical_test_orders.csv` tersedia di repo):

```
order_number,sku,qty,price
ORD001,FRB01,2,75000
ORD002,RTN01,1,100000
```
