# Sistem Pembayaran Listrik Native PHP

Sebuah aplikasi web untuk sistem pembayaran listrik yang dikembangkan menggunakan PHP native dengan MySQL sebagai database. Sistem ini memiliki tiga tingkat akses: Admin, Kasir, dan Login umum.

## 📋 Fitur Utama

### 🔑 Autentikasi
- Sistem login dengan session management
- Remember me functionality
- Multi-level access (Admin & Kasir)

### 👥 Manajemen Admin
- **Pelanggan Management**: Tambah, edit, hapus, dan lihat data pelanggan
- **Tarif Management**: Kelola tarif listrik
- **Laporan**: Laporan pelanggan dan tarif

### 💰 Manajemen Kasir
- **Pelanggan**: Manajemen data pelanggan
- **Penggunaan Listrik**: Input dan kelola penggunaan listrik
- **Pembayaran**: Proses pembayaran listrik
- **Struk**: Generate struk pembayaran

### 📊 Laporan & Dokumentasi
- Laporan dalam format PDF menggunakan FPDF
- Struk pembayaran otomatis

## 🛠️ Teknologi yang Digunakan

- **Backend**: PHP Native
- **Database**: MySQL
- **Frontend**: HTML, CSS, Bootstrap 3.x
- **JavaScript**: jQuery + jQuery UI
- **PDF Generator**: FPDF
- **Web Server**: Apache/Nginx (kompatibel dengan Laragon)

## 📁 Struktur Direktori

```
├── admin/              # Panel administrasi
│   ├── assets/        # Assets untuk admin
│   ├── css/           # Styling admin
│   ├── images/        # Gambar admin
│   └── js/            # JavaScript admin
├── kasir/             # Panel kasir
│   ├── assets/        # Assets untuk kasir
│   ├── css/           # Styling kasir
│   └── js/            # JavaScript kasir
├── img/               # Gambar umum
├── js/                # JavaScript umum
├── index.php          # Halaman login utama
├── config.php         # Konfigurasi database
├── koneksi.php        # File koneksi database
└── listrikfikri (3).sql  # Database dump
```

## ⚡ Instalasi & Setup

### Prerequisites
- Web server (Apache/Nginx)
- PHP 7.0 atau lebih tinggi
- MySQL/MariaDB
- Laragon/XAMPP/WAMPP (untuk development)

### Langkah Instalasi

1. **Clone Repository**
   ```bash
   git clone https://github.com/daisukifh/Sistem-Pembayaran-Listrik-Native.git
   cd Sistem-Pembayaran-Listrik-Native
   ```

2. **Setup Database**
   - Buat database baru dengan nama `listrikfikri`
   - Import file `listrikfikri (3).sql` ke database

3. **Konfigurasi Database**
   - Edit file `config.php` sesuai dengan pengaturan database Anda:
   ```php
   $dbhost = 'localhost';    # Host database
   $dbuser = 'root';         # Username database
   $dbpass = '';             # Password database
   $dbname = 'listrikfikri'; # Nama database
   ```

4. **Setup Web Server**
   - Pindahkan folder project ke directory web server (htdocs/www)
   - Atau konfigurasikan virtual host sesuai kebutuhan

5. **Akses Aplikasi**
   - Buka browser dan akses `http://localhost/nama-folder-project`
   - Login dengan kredensial yang ada di database

## 🔧 Konfigurasi

### Database Configuration
File konfigurasi utama berada di `config.php`:

```php
$url    = 'http://localhost/login';  # URL aplikasi
$dbhost = 'localhost';               # Database host
$dbuser = 'root';                    # Database username
$dbpass = '';                        # Database password
$dbname = 'listrikfikri';            # Database name
```

### Web Server Configuration
Aplikasi ini kompatibel dengan:
- Apache (dengan mod_rewrite)
- Nginx
- Laragon
- XAMPP/WAMPP

## 👤 Default Users

Cek database untuk user default atau buat user baru melalui SQL:

```sql
-- Contoh insert user (sesuaikan dengan struktur tabel di database)
INSERT INTO users (username, password, level) VALUES 
('admin', 'admin123', 'admin'),
('kasir', 'kasir123', 'kasir');
```

## 🔒 Keamanan

- Session-based authentication
- SQL injection protection (gunakan prepared statements untuk pengembangan selanjutnya)
- Role-based access control

## 📝 TODO / Pengembangan Selanjutnya

- [ ] Migrasi dari mysql_* functions ke PDO/MySQLi
- [ ] Implementasi prepared statements
- [ ] Responsive design improvement
- [ ] Validasi input yang lebih ketat
- [ ] Password encryption/hashing
- [ ] Backup database otomatis
- [ ] REST API endpoints

## 🤝 Contributing

1. Fork repository ini
2. Buat branch untuk fitur baru (`git checkout -b feature/AmazingFeature`)
3. Commit perubahan (`git commit -m 'Add some AmazingFeature'`)
4. Push ke branch (`git push origin feature/AmazingFeature`)
5. Buat Pull Request

## 📄 License

Project ini adalah open source. Silakan gunakan dan modifikasi sesuai kebutuhan.

## 👨‍💻 Developer

- **GitHub**: [@daisukifh](https://github.com/daisukifh)

## 📞 Support

Jika Anda mengalami masalah atau memiliki pertanyaan, silakan buat issue di repository GitHub ini.

---

⭐ **Jangan lupa untuk memberikan star pada repository ini jika bermanfaat!**