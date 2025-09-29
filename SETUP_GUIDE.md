# Setup Guide - Event Desa Application

Panduan instalasi dan konfigurasi untuk aplikasi Event Desa.

## Prerequisites

-   PHP >= 8.1
-   Composer
-   Node.js & NPM
-   MySQL Database
-   Web Server (Apache/Nginx) atau gunakan built-in server Laravel

## Installation Steps

1. **Clone repository dan install dependencies**

    ```bash
    git clone <repository-url>
    cd event-desa
    composer install
    npm install
    ```

2. **Setup Environment File**

    ```bash
    cp .env.example .env
    php artisan key:generate
    ```

3. **Database Setup**

    - Buat database MySQL dengan nama `event_desa`
    - Jalankan migrasi:

    ```bash
    php artisan migrate
    php artisan db:seed
    ```

4. **Build Assets**
    ```bash
    npm run build
    ```

## Environment Configuration

Setelah menyalin `.env.example` ke `.env`, Anda perlu mengonfigurasi beberapa layanan eksternal:

### 1. Database Configuration

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=event_desa
DB_USERNAME=your_db_username
DB_PASSWORD=your_db_password
```

### 2. Midtrans Payment Gateway

Daftar di [Midtrans](https://midtrans.com/) dan dapatkan kredensial:

```env
MIDTRANS_SERVER_KEY=your_midtrans_server_key
MIDTRANS_CLIENT_KEY=your_midtrans_client_key
MIDTRANS_IS_PRODUCTION=false  # true untuk production
MIDTRANS_MERCHANT_ID=your_merchant_id
```

### 3. Email Configuration (Gmail SMTP)

Setup App Password di Gmail dan gunakan:

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your_email@gmail.com
MAIL_PASSWORD=your_app_password  # Bukan password Gmail biasa
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS="noreply@eventdesa.com"
MAIL_FROM_NAME="Event Desa"
```

### 4. YouTube API

Dapatkan API Key dari [Google Developers Console](https://console.developers.google.com/):

```env
YOUTUBE_API_KEY=your_youtube_api_key
```

### 5. Google OAuth (Login dengan Google)

Setup di [Google Cloud Console](https://console.cloud.google.com/):

```env
GOOGLE_CLIENT_ID=your_google_client_id
GOOGLE_CLIENT_SECRET=your_google_client_secret
GOOGLE_REDIRECT_URI=http://127.0.0.1:8000/login/google/callback
```

### 6. Facebook Integration

Daftar di [Facebook Developers](https://developers.facebook.com/):

```env
FACEBOOK_APP_ID=your_facebook_app_id
FACEBOOK_APP_SECRET=your_facebook_app_secret
```

### 7. WhatsApp API (Fonnte)

Daftar di [Fonnte.com](https://fonnte.com/):

```env
FONNTE_TOKEN=your_fonnte_token
FONNTE_BASE_URL=https://api.fonnte.com
FONNTE_DEVICE=your_device_id
```

## Running the Application

### Development

```bash
php artisan serve
npm run dev
```

### Production

```bash
npm run build
# Setup web server pointing to public/ directory
```

## Important Security Notes

1. **Jangan commit file `.env`** ke repository
2. Ganti semua default keys dan passwords
3. Gunakan HTTPS di production
4. Set `APP_DEBUG=false` di production
5. Set `APP_ENV=production` di production

## Troubleshooting

### Permission Issues

```bash
chmod -R 775 storage/
chmod -R 775 bootstrap/cache/
```

### Clear Cache

```bash
php artisan config:clear
php artisan cache:clear
php artisan view:clear
php artisan route:clear
```

## Support

Jika mengalami kesulitan dalam setup, silakan hubungi developer atau buka issue di repository.
