# 🎪 Event Desa - Sistem Manajemen Event Digital

<p align="center">
  <img src="https://img.shields.io/badge/Laravel-12.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" alt="Laravel">
  <img src="https://img.shields.io/badge/PHP-8.2%2B-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP">
  <img src="https://img.shields.io/badge/MySQL-8.0-4479A1?style=for-the-badge&logo=mysql&logoColor=white" alt="MySQL">
  <img src="https://img.shields.io/badge/Bootstrap-5.3-7952B3?style=for-the-badge&logo=bootstrap&logoColor=white" alt="Bootstrap">
</p>

## 📋 Tentang Proyek

**Event Desa** adalah sistem manajemen event digital yang dirancang khusus untuk memudahkan pengelolaan acara di tingkat desa dan komunitas. Aplikasi ini menyediakan platform terpadu untuk registrasi peserta, booking stand/booth, manajemen tiket, dan sistem pembayaran digital.

### 🎯 Tujuan Proyek

-   Digitalisasi pengelolaan event di tingkat desa
-   Mempermudah proses registrasi dan pembayaran
-   Meningkatkan transparansi dan akuntabilitas event
-   Memberikan pengalaman yang user-friendly bagi organizer dan peserta

## ✨ Fitur Utama

### 👥 **Manajemen User & Autentikasi**

-   🔐 Multi-role system (Super Admin, Admin, User)
-   📧 Email verification & password reset
-   🛡️ Secure authentication dengan middleware protection

### 🎪 **Manajemen Event**

-   📅 Kalender event interaktif
-   🖼️ Upload gambar dan dokumentasi event
-   📍 Integrasi Google Maps untuk lokasi
-   📱 Responsive design untuk semua device

### 🎫 **Sistem Tiket & Registrasi**

-   🎟️ Generate tiket dengan QR Code
-   📋 Form registrasi yang customizable
-   ✅ QR Scanner untuk check-in peserta
-   📊 Real-time tracking kapasitas peserta

### 🏪 **Booking Stand/Booth**

-   🛒 Sistem booking stand untuk vendor
-   💰 Manajemen harga dan ketersediaan
-   📄 Kontrak dan regulasi stand digital

### 💳 **Payment Gateway**

-   💴 Integrasi Midtrans untuk pembayaran
-   🏧 Support Virtual Account (BCA, BNI, BRI, Mandiri)
-   💸 E-wallet (GoPay, OVO, DANA, ShopeePay)
-   💳 Credit/Debit Card payment

### 📧 **Notifikasi & Komunikasi**

-   ✉️ Email notifications otomatis
-   🔔 Status updates real-time
-   📋 Export data ke Excel/CSV/PDF

### 📊 **Dashboard & Analytics**

-   📈 Dashboard admin dengan statistik real-time
-   📊 Reports dan analytics
-   🎯 Monitoring performa event

## 🛠️ Teknologi yang Digunakan

### **Backend**

-   **Laravel 12.x** - PHP Framework
-   **PHP 8.2+** - Programming Language
-   **MySQL 8.0** - Database
-   **Midtrans** - Payment Gateway

### **Frontend**

-   **Mazer Template** - Admin Dashboard
-   **Bootstrap 5.3** - CSS Framework
-   **jQuery** - JavaScript Library
-   **HTML5QRCode** - QR Scanner
-   **DataTables** - Interactive Tables

### **Libraries & Packages**

-   **Maatwebsite/Excel** - Excel Export/Import
-   **DomPDF** - PDF Generation
-   **SimpleSoftwareIO/QR-Code** - QR Code Generator
-   **Facebook Graph SDK** - Social Media Integration

## 🚀 Instalasi & Setup

### **Prerequisites**

```bash
- PHP 8.2 atau lebih tinggi
- Composer
- Node.js & NPM
- MySQL 8.0
- Web Server (Apache/Nginx)
```

### **1. Clone Repository**

```bash
git clone https://github.com/your-username/event-desa.git
cd event-desa
```

### **2. Install Dependencies**

```bash
# Install PHP dependencies
composer install

# Install Node.js dependencies
npm install
```

### **3. Environment Setup**

```bash
# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate

# Generate storage link
php artisan storage:link
```

### **4. Database Setup**

```bash
# Configure database in .env file
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=event_desa
DB_USERNAME=your_username
DB_PASSWORD=your_password

# Run migrations and seeders
php artisan migrate --seed
```

### **5. Midtrans Configuration**

```bash
# Add to .env file
MIDTRANS_SERVER_KEY=your_server_key
MIDTRANS_CLIENT_KEY=your_client_key
MIDTRANS_IS_PRODUCTION=false
MIDTRANS_MERCHANT_ID=your_merchant_id
```

### **6. Email Configuration**

```bash
# Add to .env file
MAIL_MAILER=smtp
MAIL_HOST=your_smtp_host
MAIL_PORT=587
MAIL_USERNAME=your_email
MAIL_PASSWORD=your_password
MAIL_ENCRYPTION=tls
```

### **7. Run Application**

```bash
# Start development server
php artisan serve

# Build assets (optional)
npm run build
```

## 🔐 Default Login Credentials

### **Super Admin**

-   **Email:** superadmin@localhost.com
-   **User ID:** superadmin
-   **Password:** password123

### **Admin**

-   **Email:** admin@example.com
-   **User ID:** 1
-   **Password:** 1

### **User**

-   **Email:** user@example.com
-   **User ID:** 2
-   **Password:** 2

## 📁 Struktur Project

```
event-desa/
├── app/
│   ├── Console/Commands/         # Artisan commands
│   ├── Exports/                 # Excel export classes
│   ├── Http/
│   │   ├── Controllers/         # Controllers
│   │   └── Middleware/          # Custom middleware
│   ├── Mail/                    # Email templates
│   ├── Models/                  # Eloquent models
│   └── Services/                # Business logic services
├── database/
│   ├── migrations/              # Database migrations
│   └── seeders/                 # Database seeders
├── public/
│   ├── mazer/                   # Admin template assets
│   └── template/                # Public template assets
├── resources/
│   └── views/                   # Blade templates
└── routes/
    └── web.php                  # Web routes
```

## 🎮 Cara Penggunaan

### **Untuk Administrator:**

1. Login sebagai admin/super admin
2. Akses dashboard admin di `/admin/dashboard`
3. Kelola event, user, dan data sistem
4. Monitor analytics dan generate reports

### **Untuk Organizer Event:**

1. Buat event baru dengan informasi lengkap
2. Set up form registrasi dan tiket
3. Konfigurasi stand/booth (jika ada)
4. Monitor registrasi dan pembayaran

### **Untuk Peserta:**

1. Browse event yang tersedia
2. Registrasi dan pilih tiket
3. Lakukan pembayaran melalui gateway
4. Terima tiket digital dengan QR Code

## 🧪 Testing

```bash
# Run unit tests
php artisan test

# Run specific test
php artisan test --filter=EventTest

# Run with coverage
php artisan test --coverage
```

## 🔒 Keamanan

-   ✅ CSRF Protection pada semua form
-   ✅ SQL Injection protection dengan Eloquent ORM
-   ✅ XSS protection dengan Blade escaping
-   ✅ Authentication & Authorization middleware
-   ✅ Input validation dan sanitization
-   ✅ Secure file upload handling

## 📊 Performance

-   ⚡ Database query optimization
-   🗄️ Caching strategy untuk data yang sering diakses
-   📦 Asset bundling dan minification
-   🖼️ Image optimization dan compression

## 🤝 Kontribusi

Kami menerima kontribusi dari siapa saja! Silakan:

1. Fork repository ini
2. Buat branch untuk fitur baru (`git checkout -b feature/amazing-feature`)
3. Commit perubahan (`git commit -m 'Add amazing feature'`)
4. Push ke branch (`git push origin feature/amazing-feature`)
5. Buat Pull Request

## 📄 Lisensi

Proyek ini dilisensikan di bawah [MIT License](LICENSE).

## 📞 Support & Contact

-   **Developer:** [Your Name]
-   **Email:** your.email@example.com
-   **GitHub:** [@yourusername](https://github.com/yourusername)

## 🙏 Acknowledgments

-   Laravel Framework Team
-   Mazer Template by [Saugi](https://github.com/zuramai/mazer)
-   Midtrans Payment Gateway
-   Bootstrap Team
-   Semua kontributor open source yang terlibat

---

⭐ **Jika proyek ini bermanfaat, jangan lupa berikan star di GitHub!**
