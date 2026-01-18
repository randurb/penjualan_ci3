# SISTEM PENJUALAN - CodeIgniter 3

Sistem manajemen penjualan terpadu dengan CodeIgniter 3 dan AdminLTE Template.

## 📋 Fitur Utama

- **Manajemen Produk**: Tambah, edit, hapus data produk dengan kategori
- **Manajemen Pelanggan**: Data pelanggan dengan tipe retail/wholesale
- **Manajemen Penjualan**: Proses penjualan dengan detail item
- **Dashboard**: Statistik penjualan harian, produk, dan pelanggan
- **Landing Page**: Halaman depan yang menarik untuk presentasi

## 🗄️ Database

### Tabel Utama:
1. **categories** - Kategori Produk
2. **products** - Data Produk
3. **customers** - Data Pelanggan
4. **sales** - Transaksi Penjualan
5. **sales_items** - Detail Item Penjualan
6. **stock_movements** - Tracking Stok Produk

### Setup Database:

1. Buka SQLyog atau MySQL Client
2. Buat database baru:
```sql
CREATE DATABASE penjualan;
```

3. Jalankan SQL script di file `database.sql`:
```sql
-- Import dari file database.sql
```

Atau copy-paste isi file `database.sql` ke SQLyog Query window.

## 📂 Struktur Folder

```
application/
├── controllers/
│   ├── Welcome.php      (Dashboard & Landing)
│   ├── Products.php     (CRUD Produk)
│   ├── Customers.php    (CRUD Pelanggan)
│   └── Sales.php        (CRUD Penjualan)
├── models/
│   ├── Product_model.php
│   ├── Category_model.php
│   ├── Customer_model.php
│   ├── Sales_model.php
│   └── Sales_item_model.php
├── views/
│   ├── landing.php               (Halaman Depan)
│   ├── dashboard.php             (Dashboard)
│   ├── templates/
│   │   ├── header.php           (Navbar & Sidebar)
│   │   └── footer.php           (Footer & Scripts)
│   ├── products/
│   │   ├── index.php
│   │   ├── create.php
│   │   └── edit.php
│   ├── customers/
│   │   ├── index.php
│   │   ├── create.php
│   │   └── edit.php
│   └── sales/
│       ├── index.php
│       ├── create.php
│       └── view.php
```

## 🚀 Cara Menjalankan

### 1. Via PHP Built-in Server:
```powershell
cd d:\Apk\laragon\www\SISTEM_PENJUALAN
php -S localhost:8000
```

Akses: `http://localhost:8000`

### 2. Via Laragon:
- Buka Laragon > Klik Apache Start
- Akses: `http://localhost/SISTEM_PENJUALAN`

## 📝 Routes

```
GET  /                          → Landing Page
GET  /welcome/dashboard         → Dashboard
GET  /products                  → List Produk
GET  /products/create           → Form Tambah Produk
POST /products/store            → Simpan Produk
GET  /products/edit/:id         → Form Edit Produk
POST /products/update/:id       → Update Produk
GET  /products/delete/:id       → Hapus Produk

GET  /customers                 → List Pelanggan
GET  /customers/create          → Form Tambah Pelanggan
POST /customers/store           → Simpan Pelanggan
GET  /customers/edit/:id        → Form Edit Pelanggan
POST /customers/update/:id      → Update Pelanggan
GET  /customers/delete/:id      → Hapus Pelanggan

GET  /sales                     → List Penjualan
GET  /sales/create              → Form Tambah Penjualan
POST /sales/store               → Simpan Penjualan
GET  /sales/view/:id            → Detail Penjualan
GET  /sales/delete/:id          → Hapus Penjualan
```

## 🎨 Template

- **AdminLTE 3** - UI Framework
- **Bootstrap 4** - CSS Framework
- **FontAwesome 6** - Icon Library
- **jQuery 3** - JavaScript Library

## 🔧 Konfigurasi

### Database Config (`application/config/database.php`):
```php
$db['default'] = array(
    'hostname' => 'localhost',
    'username' => 'root',
    'password' => '',
    'database' => 'penjualan',
    'dbdriver' => 'mysqli'
);
```

### Base URL Config (`application/config/config.php`):
```php
$config['base_url'] = 'http://localhost:8000/';
```

## 📖 Model Methods

### Product_model
- `get_all()` - Ambil semua produk
- `get_by_id($id)` - Ambil produk by ID
- `get_active()` - Ambil produk aktif
- `get_low_stock()` - Ambil produk stok rendah
- `get_next_code()` - Generate kode produk otomatis

### Customer_model
- `get_all()` - Ambil semua pelanggan
- `get_by_id($id)` - Ambil pelanggan by ID
- `get_active()` - Ambil pelanggan aktif
- `get_next_code()` - Generate kode pelanggan otomatis

### Sales_model
- `get_all()` - Ambil semua penjualan
- `get_by_id($id)` - Ambil penjualan by ID
- `get_items($sales_id)` - Ambil detail item penjualan
- `get_next_invoice()` - Generate nomor invoice otomatis
- `get_today_sales()` - Penjualan hari ini
- `get_total_sales_today()` - Total penjualan hari ini

## 💡 Catatan Penting

1. **Autoload Session & Form Validation**: Sudah dikonfigurasi di `autoload.php`
2. **Database**: Belum autoload (disable untuk menghindari error), load manual di controller
3. **User ID**: Saat ini hardcoded ke 1, integrate dengan session login later
4. **Validasi**: Gunakan CodeIgniter Form Validation Library
5. **Security**: Implement CSRF protection dan sanitasi input

## 🔐 Keamanan

- CSRF Protection (belum aktif, uncomment di config)
- XSS Prevention (htmlspecialchars di views)
- SQL Injection Prevention (Query Builder)
- Input Validation (Form Validation Library)

## 📌 TODO / Fitur Tambahan

- [ ] Authentication & Authorization
- [ ] Session Management
- [ ] API Endpoints
- [ ] Report Generation (PDF)
- [ ] Discount Management
- [ ] Payment Integration
- [ ] Stock Adjustment
- [ ] Purchase Orders
- [ ] Supplier Management
- [ ] Unit Testing

## 👨‍💻 Pengembang

Sistem Penjualan v1.0
Build dengan CodeIgniter 3.1.13

---

Untuk pertanyaan atau bantuan, silakan hubungi developer.
