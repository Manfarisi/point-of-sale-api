REST API untuk aplikasi Point of Sale (POS) berbasis Laravel 11 + Sanctum.

## 🛠️ Tech Stack

- **Framework:** Laravel 11
- **Auth:** Laravel Sanctum (Token-based)
- **Database:** MySQL
- **Storage:** Laravel Storage (public disk)

## ✨ Fitur

- Auth (Register, Login, Logout) dengan role admin/kasir
- CRUD Kategori produk
- CRUD Produk (dengan upload foto)
- Transaksi POS (checkout, kurangi stok otomatis, generate invoice)
- Pembatalan transaksi (stok dikembalikan otomatis)
- Laporan penjualan (filter by tanggal)
- Dashboard summary (pendapatan hari ini, bulan ini, produk terlaris)
- Grafik penjualan 7 hari terakhir

## 🚀 Cara Install (Local)

### 1. Clone repository

```bash
git clone https://github.com/username/pos-api.git
cd pos-api
```

### 2. Install dependencies

```bash
composer install
```

### 3. Setup environment

```bash
cp .env.example .env
php artisan key:generate
```

Edit `.env` sesuaikan database:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=pos_db
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Migrate & Seed

```bash
php artisan migrate --seed
```

### 5. Storage link

```bash
php artisan storage:link
```

### 6. Jalankan server

```bash
php artisan serve
```

API berjalan di `http://localhost:8000`

## 📋 API Endpoints

### Auth
| Method | Endpoint | Deskripsi |
|--------|----------|-----------|
| POST | `/api/auth/register` | Register user baru |
| POST | `/api/auth/login` | Login |
| POST | `/api/auth/logout` | Logout (butuh token) |
| GET | `/api/auth/me` | Info user login |

### Kategori (butuh token)
| Method | Endpoint | Deskripsi |
|--------|----------|-----------|
| GET | `/api/categories` | List semua kategori |
| POST | `/api/categories` | Tambah kategori |
| PUT | `/api/categories/{id}` | Update kategori |
| DELETE | `/api/categories/{id}` | Hapus kategori |

### Produk (butuh token)
| Method | Endpoint | Deskripsi |
|--------|----------|-----------|
| GET | `/api/products` | List produk (support ?search & ?category_id) |
| POST | `/api/products` | Tambah produk (support upload foto) |
| PUT | `/api/products/{id}` | Update produk |
| DELETE | `/api/products/{id}` | Hapus produk |

### Transaksi (butuh token)
| Method | Endpoint | Deskripsi |
|--------|----------|-----------|
| GET | `/api/transactions` | List transaksi |
| POST | `/api/transactions` | Buat transaksi baru |
| GET | `/api/transactions/{id}` | Detail transaksi |
| DELETE | `/api/transactions/{id}` | Batalkan transaksi |

### Laporan (butuh token)
| Method | Endpoint | Deskripsi |
|--------|----------|-----------|
| GET | `/api/reports/summary` | Summary dashboard |
| GET | `/api/reports/sales-chart` | Data grafik 7 hari |
| GET | `/api/reports/top-products` | Produk terlaris |
| GET | `/api/reports/transactions` | Laporan by periode |

## 👤 Default Accounts (setelah seeding)

| Role | Email | Password |
|------|-------|----------|
| Admin | admin@pos.com | password123 |
| Kasir | kasir1@pos.com | password123 |
| Kasir | kasir2@pos.com | password123 |
