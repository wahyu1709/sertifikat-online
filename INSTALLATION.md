# Installation Guide - Sertifikat Online FIK UI

## Prerequisites

Pastikan server Anda memiliki:
- PHP 8.2 atau lebih baru
- Composer
- MySQL 8.0 atau PostgreSQL 13+
- Node.js 16+ (optional, untuk asset compilation)

## Step-by-Step Installation

### 1. Clone/Setup Project

```bash
cd /path/to/your/webroot
# Jika menggunakan git:
git clone <repository-url> sertifikat-fikui-v2
cd sertifikat-fikui-v2
```

### 2. Install Dependencies

```bash
# Install PHP dependencies
composer install

# Install Node dependencies (optional)
npm install
npm run build
```

### 3. Environment Configuration

```bash
# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate
```

Edit file `.env` dengan konfigurasi database Anda:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sertifikat_fikui_v2
DB_USERNAME=root
DB_PASSWORD=your_password

MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your-app-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@fik.ui.ac.id
MAIL_FROM_NAME="Sertifikat Online FIK UI"
```

### 4. Create Database

```bash
# Via MySQL CLI
mysql -u root -p
CREATE DATABASE sertifikat_fikui_v2;
EXIT;
```

### 5. Run Migrations & Seeders

```bash
# Run database migrations
php artisan migrate

# Seed initial data (admin users, languages, roles)
php artisan db:seed
```

### 6. Setup Storage

```bash
# Create storage directories
mkdir -p storage/app/public/qrcodes
mkdir -p storage/app/public/submissions
mkdir -p storage/app/public/templates
mkdir -p storage/app/public/certificates
mkdir -p storage/app/public/temp

# Set permissions
chmod -R 775 storage

# Create symbolic link
php artisan storage:link
```

### 7. Configure Web Server

#### Apache (.htaccess sudah included)

```apache
DocumentRoot /path/to/sertifikat-fikui-v2/public
<Directory /path/to/sertifikat-fikui-v2/public>
    AllowOverride All
    Require all granted
</Directory>
```

#### Nginx

```nginx
server {
    listen 80;
    server_name sertifikat-fikui.local;
    root /path/to/sertifikat-fikui-v2/public;

    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";

    index index.php;

    charset utf-8;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }

    error_page 404 /index.php;

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

### 8. Run Development Server (Optional)

```bash
# For development only
php artisan serve
```

Access at: http://localhost:8000

### 9. Queue Workers (Optional)

```bash
# Start queue worker for background jobs
php artisan queue:work
```

## Default Credentials

After running `php artisan db:seed`, you can login with:

**Super Admin:**
- Email: `admin@fik.ui.ac.id`
- Password: `admin123`

**Admin:**
- Email: `sertifikat@fik.ui.ac.id`
- Password: `admin123`

## Post-Installation Checklist

- [ ] Database migrations successful
- [ ] Storage directories have correct permissions
- [ ] .env file configured correctly
- [ ] Email settings configured (for notifications)
- [ ] Test admin login
- [ ] Test public submission form
- [ ] Verify QR code generation works
- [ ] Test Excel import functionality

## Troubleshooting

### Permission Issues

```bash
# Fix storage permissions
sudo chown -R www-data:www-data storage
sudo chmod -R 775 storage
```

### Cache Issues

```bash
# Clear all caches
php artisan optimize:clear

# Clear specific caches
php artisan config:clear
php artisan cache:clear
php artisan route:clear
php artisan view:clear
```

### Database Connection Error

1. Verify `.env` database credentials
2. Check MySQL/PostgreSQL is running
3. Verify database exists
4. Test connection: `php artisan tinker` then `DB::connection()->getPdo()`

## Production Deployment

For production deployment, run:

```bash
# Optimize for production
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Or use Laravel Deploy script
composer deploy
```

## Support

For issues or questions, please contact the development team.

---

**Happy Deploying! 🚀**
