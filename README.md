# 📺 Display Informasi - Solo Technopark

Sistem informasi display digital untuk menampilkan jadwal kegiatan, carousel gambar, video, dan background dengan admin panel untuk manajemen konten.

## ✨ Fitur

### 🖥️ Display Page
- **Jadwal Kegiatan**: Tampilan jadwal dengan auto-scroll infinite loop
- **Carousel Images**: Slide show gambar dengan caption
- **Video Player**: Pemutar video dengan kontrol otomatis
- **Background Images**: Background dinamis yang dapat diubah
- **Real-time Clock**: Jam digital real-time
- **Responsive Design**: Tampilan optimal di berbagai ukuran layar

### 🛠️ Admin Panel
- **Dashboard**: Overview statistik data
- **Manajemen Jadwal**: CRUD lengkap untuk jadwal kegiatan
- **Manajemen Carousel**: Upload dan kelola gambar carousel
- **Manajemen Video**: Upload dan kelola video
- **Manajemen Background**: Upload dan kelola background image
- **Status Aktif/Nonaktif**: Kontrol visibilitas konten
- **Drag & Drop Upload**: Upload file dengan mudah
- **Preview**: Preview gambar/video sebelum menyimpan

## 🛠️ Tech Stack

- **Backend**: PHP 7.4+
- **Database**: MySQL 5.7+ / MariaDB
- **Frontend**: HTML5, CSS3, JavaScript (Vanilla)
- **Server**: Apache/Nginx (Laragon, XAMPP, dll)

## 📋 Requirements

- PHP 7.4 atau lebih tinggi
- MySQL 5.7+ atau MariaDB 10.3+
- Apache/Nginx web server
- Extension PHP: `mysqli`, `gd` (untuk image processing)

## 🚀 Installation

### 1. Clone Repository

```bash
git clone https://github.com/yourusername/display-informasi.git
cd display-informasi
```

### 2. Setup Database

1. Buat database baru di MySQL:
```sql
CREATE DATABASE display_informasi;
```

2. Import file `database.sql`:
```bash
mysql -u root -p display_informasi < database.sql
```

Atau melalui phpMyAdmin:
- Buka phpMyAdmin
- Pilih database `display_informasi`
- Klik tab "Import"
- Pilih file `database.sql`
- Klik "Go"

### 3. Konfigurasi Database

Edit file `config.php` dan sesuaikan dengan konfigurasi database Anda:

```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'display_informasi');
```

### 4. Setup Web Server

#### Menggunakan Laragon/XAMPP:
1. Copy folder project ke `C:\laragon\www\` atau `C:\xampp\htdocs\`
2. Akses melalui browser: `http://localhost/display-informasi/`

#### Menggunakan Nginx:
1. Setup virtual host untuk project
2. Point document root ke folder project
3. Pastikan PHP-FPM sudah dikonfigurasi

### 5. Set Permissions (Linux/Mac)

```bash
chmod -R 755 uploads/
chmod -R 755 assets/
```

## 📁 Project Structure

```
display-informasi/
├── admin/                    # Admin panel
│   ├── index.php            # Main admin entry point
│   └── pages/               # Admin pages
│       ├── dashboard.php    # Dashboard page
│       ├── jadwal.php       # Jadwal management
│       ├── carousel.php     # Carousel management
│       ├── video.php        # Video management
│       └── background.php   # Background management
├── assets/                   # Static assets
│   ├── css/
│   │   └── admin.css        # Admin panel styles
│   └── js/
│       └── admin.js         # Admin panel scripts
├── uploads/                  # Uploaded files
│   ├── images/              # Carousel images
│   ├── videos/              # Video files
│   └── backgrounds/         # Background images
├── config.php                # Database configuration
├── functions.php             # Helper functions
├── index.php                 # Main display page
├── crud.php                  # CRUD API for jadwal
├── carousel_api.php          # Carousel API
├── video_api.php             # Video API
├── background_api.php        # Background API
├── database.sql              # Database schema
└── README.md                 # This file
```

## 🎯 Usage

### Display Page

Akses halaman utama untuk melihat display:
```
http://localhost/display-informasi/
```

### Admin Panel

Akses admin panel untuk mengelola konten:
```
http://localhost/display-informasi/admin/
```

#### Menu Admin:
- **Dashboard**: Overview statistik
- **Jadwal Kegiatan**: Kelola jadwal kegiatan
- **Carousel**: Kelola gambar carousel
- **Video**: Kelola video
- **Background Foto**: Kelola background image

## 🔌 API Endpoints

### Jadwal API (`crud.php`)
- `POST /crud.php?action=create` - Create jadwal
- `POST /crud.php?action=update&id={id}` - Update jadwal
- `POST /crud.php?action=delete&id={id}` - Delete jadwal
- `GET /crud.php?action=read&id={id}` - Get jadwal by ID

### Carousel API (`carousel_api.php`)
- `POST /carousel_api.php` - Create carousel
- `PUT /carousel_api.php?id={id}` - Update carousel
- `DELETE /carousel_api.php?id={id}` - Delete carousel
- `GET /carousel_api.php?id={id}` - Get carousel by ID

### Video API (`video_api.php`)
- `POST /video_api.php` - Create video
- `PUT /video_api.php?id={id}` - Update video
- `DELETE /video_api.php?id={id}` - Delete video
- `GET /video_api.php?id={id}` - Get video by ID

### Background API (`background_api.php`)
- `POST /background_api.php` - Create background
- `PUT /background_api.php?id={id}` - Update background
- `DELETE /background_api.php?id={id}` - Delete background
- `GET /background_api.php?id={id}` - Get background by ID

## 🎨 Features Detail

### Auto-Scroll Jadwal
- Infinite loop scrolling
- Smooth animation
- Pause on hover
- Responsive design

### Carousel
- Auto-play dengan transisi smooth
- Support multiple images
- Customizable order
- Active/inactive status

### Video Player
- Auto-play support
- Custom thumbnail
- Full screen support
- Responsive player

### Admin Panel
- Modern UI design
- Custom checkbox styling
- Status badges
- Drag & drop file upload
- Image/video preview
- Real-time validation

## 🔒 Security Notes

- Pastikan folder `uploads/` tidak dapat diakses langsung (gunakan `.htaccess` jika perlu)
- Validasi semua input dari user
- Gunakan prepared statements untuk query database
- Jangan expose `config.php` ke public
- Gunakan HTTPS di production

## 🐛 Troubleshooting

### Database Connection Error
- Pastikan MySQL service berjalan
- Cek konfigurasi di `config.php`
- Pastikan database sudah dibuat

### Upload File Gagal
- Cek permission folder `uploads/`
- Pastikan `php.ini` setting `upload_max_filesize` cukup besar
- Cek `post_max_size` di `php.ini`

### Display Tidak Muncul
- Cek console browser untuk error JavaScript
- Pastikan semua file CSS dan JS ter-load
- Cek path file di `functions.php`

## 📝 License

This project is open source and available under the [MIT License](LICENSE).

## 👥 Contributing

Contributions are welcome! Please feel free to submit a Pull Request.

## 📧 Contact

For questions or support, please open an issue on GitHub.

---

**Made with ❤️ for Solo Technopark**
