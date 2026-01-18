# 🔐 SISTEM LOGIN LENGKAP

Dokumentasi sistem login dengan session tracking dan multi-device management.

## 📋 Alur Login

```
1. User akses halaman
   ↓
2. Controller cek session via require_login()
   ↓
3. JIKA ada session valid (xusers_log) → lanjut ke halaman
   JIKA tidak → redirect ke /auth/login
   ↓
4. Form login dengan validasi username & password
   ↓
5. Cek user di xusers dengan status=1 (aktif)
   ↓
6. Jika password cocok:
   - Cek apakah sudah ada session di browser lain
   - JIKA ada → tampilkan modal konfirmasi
   - JIKA tidak → langsung login
   ↓
7. Insert xusers_log dengan browser_id (IP + User Agent)
   ↓
8. Set session user_id, username, browser_id
   ↓
9. Redirect ke /welcome/dashboard
```

## 📁 File-file Yang Dibuat

### Controllers
- **Auth.php** - Handler login/logout dan session management

### Views
- **auth/login.php** - Form login
- **auth/confirm_login.php** - Modal konfirmasi multi-session

### Helpers
- **Auth_helper.php** - Fungsi helper: is_logged_in(), require_login(), get_current_user()

### Database
- **xusers_log_update.sql** - Create/update struktur xusers_log

## 🔑 Helper Functions

### `require_login()`
Wajib dipanggil di constructor setiap controller yang butuh login:

```php
public function __construct()
{
    parent::__construct();
    $this->load->helper(['url', 'auth']);
    
    // Check session - jika tidak login, redirect ke /auth/login
    require_login();
}
```

### `is_logged_in()`
Cek apakah user sudah login:

```php
if (is_logged_in()) {
    echo "User sudah login";
} else {
    echo "Belum login";
}
```

### `get_current_user()`
Ambil data user yang login:

```php
$user = get_current_user();
echo $user->username;
echo $user->email;
```

### `check_session_valid()`
Validasi session apakah masih valid di xusers_log:

```php
if (check_session_valid()) {
    echo "Session valid";
} else {
    echo "Session invalid/expired";
}
```

## 📝 Session Data

Setelah login, session berisi:

```php
$_SESSION['user_id']      // ID user (dari xusers.id)
$_SESSION['username']     // Username
$_SESSION['email']        // Email
$_SESSION['browser_id']   // ID unik browser (md5 IP + User Agent)
$_SESSION['login_time']   // Waktu login
```

## 🗄️ Database Structure

### Tabel: xusers (sudah ada)
- Menyimpan data user dengan password terenkripsi
- Status `isinactive` = 0 untuk aktif

### Tabel: xusers_log (perlu update)
```sql
id              INT - Primary Key
userid          INT - FK ke xusers.id
sessionid       VARCHAR(255) - MD5(IP + UserAgent)
ip_address      VARCHAR(50) - IP address user
user_agent      TEXT - Browser info
login_at        TIMESTAMP - Waktu login
logout_at       TIMESTAMP - Waktu logout (NULL jika masih aktif)
```

## 🔄 Routes

```
GET    /auth/index              → Form login
POST   /auth/login              → Process login
GET    /auth/confirm_login      → Modal konfirmasi multi-session
POST   /auth/do_confirm_login   → Confirm logout sessions lain & login
GET    /auth/logout             → Logout current session
```

## 🛡️ Fitur Keamanan

1. **Password Hashing**
   - Gunakan `password_hash()` saat create user
   - Verifikasi dengan `password_verify()`

2. **Session Validation**
   - Session disimpan di xusers_log
   - Setiap request dicek validitasnya
   - Jika invalid, user di-logout otomatis

3. **Browser Tracking**
   - Setiap session punya ID unik dari IP + User Agent
   - User hanya bisa login 1 device sekaligus
   - Login di device baru = logout device lama

4. **CSRF Protection**
   - Uncomment di `config.php` jika perlu
   - Token otomatis di form

## ⚙️ Setup Instructions

### 1. Update Database

Run SQL script di SQLyog:

```sql
-- Buka file xusers_log_update.sql dan jalankan
```

### 2. Test Password User

Login menggunakan akun yang sudah ada:

```
Username: (sesuai di xusers)
Password: password sudah di-hash, gunakan password_hash() saat create
```

Jika belum ada user test, create dulu:

```php
$password = password_hash('password123', PASSWORD_BCRYPT);
// Insert ke xusers dengan password ini
```

### 3. Access Login Page

```
http://localhost:8000/auth/login
```

## 🔐 Password Management

### Hash Password (saat create user)
```php
$password = password_hash('password123', PASSWORD_BCRYPT);

$data = [
    'username' => 'admin',
    'password' => $password,
    'email' => 'admin@example.com'
];

$this->db->insert('xusers', $data);
```

### Verify Password (saat login)
```php
if (password_verify($input_password, $hashed_password)) {
    // Password benar
}
```

## 📊 Session Flow

```
Login Request
    ↓
Validate Username & Password
    ↓
Check Status = 1 (Active)
    ↓
Check Active Sessions
    ├─ Ada → Show Confirmation Modal
    └─ Tidak → Direct Login
    ↓
Delete Old Sessions (jika konfirmasi)
    ↓
Create New Session
    ├─ Set Session Data
    ├─ Insert xusers_log
    └─ Redirect Dashboard
    ↓
Dashboard (Protected)
    ↓
Logout
    ├─ Delete from xusers_log
    └─ Destroy Session
```

## 🚀 Testing Login

### Test Case 1: Login Normal
1. Akses `/auth/login`
2. Masukkan username & password
3. Berhasil login → redirect dashboard

### Test Case 2: Login 2 Device
1. Login di browser 1 → berhasil
2. Login di browser 2 dengan akun sama
3. Muncul modal konfirmasi
4. Click "Lanjutkan Login" → session browser 1 dihapus
5. Browser 1 akan logout otomatis (session tidak valid)

### Test Case 3: Access Protected Page
1. Tanpa login, akses `/welcome/dashboard`
2. Akan redirect ke `/auth/login`

### Test Case 4: Logout
1. Login → dashboard
2. Click "Logout" → redirect login
3. Coba akses dashboard → redirect login

## 📝 Notes

- **Password Hash**: Gunakan `PASSWORD_BCRYPT` untuk keamanan
- **Session ID**: Unique per device, jadi 1 user = banyak session di banyak device
- **Activity Log**: Data login disimpan di xusers_log untuk audit trail
- **IP Tracking**: Setiap login dicatat IP dan User Agent
- **Browser Detection**: Bisa gunakan library `Mobile_Detect` untuk parse user agent

## 🔧 Troubleshooting

### "Call to undefined function require_login()"
→ Pastikan load helper di constructor:
```php
$this->load->helper(['url', 'auth']);
```

### Session tidak tersimpan
→ Pastikan database connected dan xusers_log table ada

### Lupa password user?
→ Generate password baru dengan password_hash(), update di database:
```sql
UPDATE xusers SET password='[hashed_password]' WHERE id=[user_id];
```

### User tidak bisa login meski password benar
→ Cek `isinactive` di xusers, harus = 0 (aktif)

---

Sistem login sudah lengkap dan siap digunakan! 🎉
