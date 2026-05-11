# Sertifikat Online FIK UI

Sistem manajemen sertifikat online untuk Fakultas Ilmu Komputer - Universitas Indonesia.

## 🚀 Fitur Utama

### Public (Tanpa Login)
- ✅ Form pengajuan sertifikat (4 file upload + Excel)
- ✅ Pencarian sertifikat yang telah diterbitkan
- ✅ Verifikasi validitas sertifikat
- ✅ Cek status pengajuan berdasarkan email

### Admin Panel (Login Required)
- ✅ Dashboard dengan statistik lengkap
- ✅ Kelola acara (CRUD + template upload)
- ✅ Review & approve/reject pengajuan
- ✅ Notifikasi revisi via WhatsApp/Email
- ✅ Import Excel untuk bulk certificate creation
- ✅ Upload sertifikat final
- ✅ Download semua file dari submission

## 📋 Requirements

- PHP 8.2+
- Composer
- MySQL 8.0+ / PostgreSQL
- Node.js & NPM (optional, untuk assets)

## ⚙️ Instalasi

### 1. Clone / Setup Project
```bash
cd sertifikat-fikui-v2
```

### 2. Install Dependencies
```bash
composer install
```

### 3. Setup Environment
```bash
cp .env.example .env
```

Edit `.env` dan sesuaikan konfigurasi database:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sertifikat_fikui_v2
DB_USERNAME=root
DB_PASSWORD=your_password
```

### 4. Generate App Key
```bash
php artisan key:generate
```

### 5. Run Migrations
```bash
php artisan migrate
```

### 6. Seed Database
```bash
php artisan db:seed
```

Default admin credentials:
- **Email:** admin@fik.ui.ac.id
- **Password:** admin123

### 7. Create Storage Link
```bash
php artisan storage:link
```

### 8. Run Development Server
```bash
php artisan serve
```

Akses aplikasi:
- **Homepage:** http://localhost:8000
- **Admin Panel:** http://localhost:8000/admin

## 📁 Struktur Database

### Tables
- `users` - Admin users
- `events` - Master data acara/kegiatan
- `submissions` - Pengajuan sertifikat dari user
- `certificates` - Individual certificate records
- `languages` - Bahasa sertifikat (ID/EN)
- `participant_roles` - Peran peserta (Ketua, Sekretaris, dll)
- `submission_logs` - Activity log
- `sessions`, `cache`, `jobs` - Laravel defaults

## 🎨 Tech Stack

- **Backend:** Laravel 11
- **Frontend:** Blade Templates + Tailwind CSS
- **Database:** MySQL 8.0+
- **QR Code:** chillerlan/php-qrcode (GD-based)
- **Excel:** maatwebsite/excel
- **Images:** intervention/image

## 🔐 Security Notes

- Hanya admin yang bisa login ke admin panel
- User public tidak perlu login untuk mengajukan sertifikat
- Semua file disimpan dengan nama terenkripsi
- Session driver: database
- CSRF protection enabled

## 📝 License

MIT License

---

**Developed for FIK UI - Fakultas Ilmu Komputer, Universitas Indonesia**
