# Perpustakaan Web (PHP OOP + MySQL)

Aplikasi perpustakaan berbasis PHP (OOP) dan MySQL dengan 2 role:
- User: lihat buku, pinjam, lihat daftar pinjaman, kembalikan buku.
- Admin: kelola buku, lihat data user, lihat data peminjaman.

UI menggunakan Bootstrap 5.

## Fitur Utama

- Login user dan admin.
- Registrasi user.
- Home user menampilkan list buku dalam card.
- Klik `Pinjam` langsung meminjam buku (tanpa verifikasi booking).
- Dashboard user menampilkan daftar pinjaman dalam card + tombol pengembalian.
- Dashboard admin menampilkan kartu navigasi ke:
  - Kelola Buku
  - Data Pinjaman
  - Data User
- List data pada halaman admin ditampilkan dalam tabel.

## Tech Stack

### Backend
- **PHP**: 8.0+ (menggunakan namespace, type declarations)
- **MySQL**: Database management
- **OOP Architecture**: Models, Controllers, Base Classes
- **Session Management**: Native PHP sessions dengan SessionManager class

### Frontend
- **Bootstrap 5.3.0**: CSS framework untuk responsive design
- **Font Awesome 6.0.0**: Icon library
- **Custom CSS**: Global stylesheet + inline page-specific styles
- **Vanilla JavaScript**: Untuk interaktivitas (dropdown, alerts)

### Server Requirements
- **XAMPP/LAMPP/WAMP**: Atau web server lain dengan:
  - Apache 2.4+
  - PHP 8.0+
  - MySQL 5.7+ atau MariaDB 10.3+
  - Extension: mysqli, session, file_uploads enabled

## Struktur Folder dan File

```
perpus/
│
├── index.php                          # Main router / entry point
├── README.md                          # Dokumentasi project
│
├── app/                               # Application layer
│   ├── config/                        # Configuration files
│   │   ├── conn.php                   # Database connection
│   │   ├── helpers.php                # Helper functions (url, asset, redirect, dd)
│   │   └── SessionManager.php         # Session management class
│   │
│   ├── models/                        # Data models (namespace: app\models)
│   │   ├── BaseModel.php              # Abstract base model + IAuthenticatable interface
│   │   ├── user.php                   # User model (authenticate, register, getByEmail)
│   │   ├── admin.php                  # Admin model (authenticate, getByEmail)
│   │   ├── buku.php                   # Buku model (updateStatus, getAvailableBooks)
│   │   └── peminjaman.php             # Peminjaman model (getPinjamanByUser, getByBukuId)
│   │
│   └── controllers/                   # Business logic controllers (namespace: app\controllers)
│       ├── user_controllers.php       # UserController (login, register, logout)
│       ├── admin_controllers.php      # AdminController (login, logout)
│       ├── buku_controllers.php       # BukuController (getAllBuku, getBukuById, createBuku, updateBuku, deleteBuku)
│       └── peminjaman_controllers.php # PeminjamanController (pinjam, kembalikan, getAllPinjaman)
│
└── public/                            # Public accessible files
    ├── index.php                      # (jika ada duplicate di public/)
    ├── login.php                      # User login page
    ├── register.php                   # User registration page
    ├── logout.php                     # User logout handler
    ├── home.php                       # User home (list buku)
    │
    ├── css/                           # Stylesheets
    │   └── style.css                  # Global stylesheet
    │
    ├── uploads/                       # Upload directory
    │   └── covers/                    # Book cover images
    │       ├── .gitkeep               # Keep folder in git
    │       └── cover_*.jpg            # Uploaded cover files
    │
    ├── user/                          # User dashboard area
    │   ├── dashboard.php              # User dashboard (statistics)
    │   └── pinjaman.php               # User borrowing list
    │
    └── admin/                         # Admin area
        ├── login.php                  # Admin login page
        ├── logout.php                 # Admin logout handler
        ├── dashboard.php              # Admin dashboard (navigation cards)
        ├── buku.php                   # Book list & management
        ├── tambah_buku.php            # Add new book form
        ├── edit_buku.php              # Edit book form
        ├── pinjaman.php               # Borrowing list management
        └── user.php                   # User list management
```

### Penjelasan Struktur

**Root Level:**
- `index.php` - Router utama yang handle action: login, pinjam, kembalikan
- `README.md` - Dokumentasi lengkap project

**app/config/** - Configuration & utilities (global namespace):
- `conn.php` - Koneksi MySQL via mysqli
- `helpers.php` - Helper functions: `url()`, `asset()`, `redirect()`, `dd()`
- `SessionManager.php` - Session wrapper class

**app/models/** - Data layer dengan namespace `app\models`:
- `BaseModel.php` - Abstract class dengan CRUD methods
- `user.php` - Autentikasi user, registrasi, get by email
- `admin.php` - Autentikasi admin, get by email
- `buku.php` - CRUD buku, update status
- `peminjaman.php` - CRUD peminjaman, get by user/buku

**app/controllers/** - Business logic dengan namespace `app\controllers`:
- `user_controllers.php` - UserController untuk login, register, logout user
- `admin_controllers.php` - AdminController untuk login, logout admin
- `buku_controllers.php` - BukuController untuk manage buku
- `peminjaman_controllers.php` - PeminjamanController untuk pinjam & kembalikan

**public/** - Web accessible files:
- Root public files: login, register, logout, home untuk user
- `css/` - Global styles + Bootstrap overrides
- `uploads/covers/` - Book cover upload directory
- `user/` - User dashboard & pinjaman pages
- `admin/` - Complete admin panel (login, dashboard, CRUD pages)

## Struktur Database (yang dipakai aplikasi)

### Tabel `user`
- `id_user` (PK, AI)
- `nama`
- `email`
- `pass`
- `no_tlp`

### Tabel `admin`
- `id_admin` (PK, AI)
- `nama`
- `email`
- `pass`

### Tabel `buku`
- `id_buku` (PK, AI)
- `nama_buku`
- `deskripsi`
- `penulis`
- `status` ENUM('tersedia','booking','dipinjam')
- `cover`

### Tabel `peminjaman`
- `id_pinjaman` (PK, AI)
- `id_buku` (FK ke `buku.id_buku`)
- `id_user` (FK ke `user.id_user`)
- `tgl_pinjaman`
- `tgl_deadline`

Catatan:
- Aplikasi saat ini tidak memakai tabel verifikasi tambahan.
- Alur pinjam langsung membuat data di `peminjaman` dan mengubah status buku ke `dipinjam`.

### Namespace Convention
Aplikasi menggunakan konvensi namespace **huruf kecil (lowercase)**:
- Models: `namespace app\models;`
- Controllers: `namespace app\controllers;`
- Config: Tidak menggunakan namespace (global namespace)

Contoh penggunaan di public files:
```php
use app\controllers\BukuController;
use app\controllers\UserController;
```

### Struktur File

**Base Model:**
- `app/models/BaseModel.php` - Abstract base model + interface IAuthenticatable

**Models:**
- `app/models/user.php` - Model User (namespace: app\models)
- `app/models/admin.php` - Model Admin (namespace: app\models)
- `app/models/buku.php` - Model Buku (namespace: app\models)
- `app/models/peminjaman.php` - Model Peminjaman (namespace: app\models)

**Controllers:**
- `app/controllers/user_controllers.php` - UserController (namespace: app\controllers)
- `app/controllers/admin_controllers.php` - AdminController (namespace: app\controllers)
- `app/controllers/buku_controllers.php` - BukuController (namespace: app\controllers)
- `app/controllers/peminjaman_controllers.php` - PeminjamanController (namespace: app\controllers)

**Config dan Utilitas:**
- `app/config/conn.php` - Koneksi database MySQL
- `app/config/SessionManager.php` - Session manager (global namespace)
- `app/config/helpers.php` - Helper functions (global namespace)

**Public Assets:**
- `public/css/style.css` - Global stylesheet
- `public/uploads/covers/` - Folder upload cover buku
- Setiap halaman PHP juga memiliki inline `<style>` block untuk styling spesifik halaman

## Cara Menjalankan

1. Simpan project di folder web server, contoh:
   - `d:\xampp\htdocs\perpus`

2. Buat database MySQL (misal `perpus`) lalu impor struktur tabel sesuai skema di atas.

3. Atur koneksi DB di file:
   - `app/config/conn.php`

4. Jalankan Apache + MySQL dari XAMPP.

5. Akses aplikasi:
   - `http://localhost/perpus/` - Route utama (index.php)
   - atau `http://localhost/perpus/public/login.php` - Direct access

## Routing & Entry Point

### index.php (Main Router)
File `index.php` di root berfungsi sebagai router utama untuk beberapa action:
- `?action=login` - Process login user
- `?action=pinjam&id=X` - Pinjam buku
- `?action=kembalikan&id=X` - Kembalikan buku
- Default: redirect ke `public/home.php`

Instantiation controller di index.php menggunakan dynamic class string:
```php
$userControllerClass = 'app' . '\\' . 'controllers' . '\\' . 'UserController';
$userController = new $userControllerClass($conn);
```

### Direct Access Files
File-file di folder `public/` dapat diakses langsung:
- `public/login.php` - Login page user
- `public/register.php` - Register page user
- `public/home.php` - Home page user (list buku)
- `public/admin/login.php` - Login page admin
- dst.

## CSS Architecture

### Global Stylesheet
- File: `public/css/style.css`
- Contains: Base styles, Bootstrap overrides, card styles, form controls, navbar, tables, badges
- Loaded via `asset('css/style.css')` helper

### Inline Styles
Setiap halaman PHP memiliki inline `<style>` block untuk styling spesifik halaman tersebut:
- Gradient backgrounds untuk navbar
- Custom button colors
- Page-specific card designs
- Responsive layouts

### CDN Dependencies
- Bootstrap 5.3.0: `https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css`
- Font Awesome 6.0.0: `https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css`

## Informasi Login

### User
- Dibuat lewat registrasi (`public/register.php`) atau gunakan akun default berikut:
- Email: `user@user.com`
- Pass: `test123`

### Admin
- Login lewat `public/admin/login.php`
- Email: `admin@admin.com`
- Pass: `admin123`

## Metode Autentikasi

### User Authentication
- File: `app/models/user.php`
- Method: `authenticate($email, $password)`
- Password: **Plain text** dengan perbandingan menggunakan `hash_equals()`
- Tidak menggunakan password_hash atau password_verify
- Method `register()` menyimpan password langsung tanpa hashing

### Admin Authentication  
- File: `app/models/admin.php`
- Method: `authenticate($email, $password)`
- Password: **Plain text** dengan perbandingan menggunakan `hash_equals()`
- Autentikasi langsung ke database tanpa enkripsi

### Session Management
- Class: `SessionManager` (global namespace)
- Location: `app/config/SessionManager.php`
- Methods:
  - `start()` - Memulai session
  - `set($key, $value)` - Set session value
  - `get($key)` - Get session value
  - `isLoggedIn()` - Cek user/admin login
  - `isUser()` - Cek user login
  - `isAdmin()` - Cek admin login
  - `destroy()` - Destroy session

## Halaman Penting

### User
- `public/login.php`
- `public/register.php`
- `public/home.php`
- `public/user/dashboard.php`
- `public/user/pinjaman.php`

### Admin
- `public/admin/login.php`
- `public/admin/dashboard.php`
- `public/admin/buku.php`
- `public/admin/tambah_buku.php`
- `public/admin/edit_buku.php`
- `public/admin/pinjaman.php`
- `public/admin/user.php`

## Operasi Database

### BaseModel Methods
Semua model extend `BaseModel` yang menyediakan:
- `query($sql)` - Execute raw SQL query
- `getAll()` - Get all records from table
- `getById($id)` - Get single record by ID
- `insert($data)` - Insert new record
- `update($id, $data)` - Update existing record
- `delete($id)` - Delete record
- `escape($value)` - Escape string untuk SQL injection prevention

### Specific Model Methods

**User Model:**
- `authenticate($email, $password)` - Autentikasi user
- `getByEmail($email)` - Get user by email
- `register($data)` - Register user baru

**Admin Model:**
- `authenticate($email, $password)` - Autentikasi admin
- `getByEmail($email)` - Get admin by email

**Buku Model:**
- `updateStatus($id, $status)` - Update status buku (tersedia/booking/dipinjam)
- `getAvailableBooks()` - Get buku dengan status 'tersedia'
- Custom query methods untuk filtering

**Peminjaman Model:**
- `getPinjamanByUser($userId)` - Get pinjaman by user ID
- `getByBukuId($bukuId)` - Get pinjaman by buku ID
- Custom join queries untuk data relasi

## Upload & Assets

### Book Covers
- Location: `public/uploads/covers/`
- Format: Random filename dengan extension asli (e.g., `cover_69afa410b6e58.jpg`)
- Upload handled in: `public/admin/tambah_buku.php` dan `public/admin/edit_buku.php`
- Allowed extensions: jpg, jpeg, png, gif
- Display via: `asset('uploads/covers/' . $cover)`

### Helper Functions
File `app/config/helpers.php` provides:
- `url($path)` - Generate absolute URL
- `asset($path)` - Generate asset URL
- `redirect($url)` - PHP header redirect
- `dd($data)` - Dump and die untuk debugging
