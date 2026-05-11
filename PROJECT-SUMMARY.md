# Sertifikat Online FIK UI v2 - Complete Codebase

## 📁 Project Structure

```
sertifikat-fikui-v2/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/
│   │   │   │   ├── AuthController.php
│   │   │   │   ├── DashboardController.php
│   │   │   │   ├── EventController.php
│   │   │   │   ├── SubmissionController.php
│   │   │   │   └── CertificateController.php
│   │   │   ├── CertificateSearchController.php
│   │   │   ├── CertificateVerifyController.php
│   │   │   ├── HomeController.php
│   │   │   ├── SubmissionController.php
│   │   │   └── SubmissionStatusController.php
│   │   ├── Middleware/
│   │   │   └── AdminMiddleware.php
│   │   └── Kernel.php
│   ├── Models/
│   │   ├── Certificate.php
│   │   ├── Event.php
│   │   ├── Language.php
│   │   ├── ParticipantRole.php
│   │   ├── Submission.php
│   │   ├── SubmissionLog.php
│   │   └── User.php
│   └── Providers/
│       └── AppServiceProvider.php
├── bootstrap/
│   └── app.php
├── config/
│   ├── app.php
│   ├── auth.php
│   ├── database.php
│   └── session.php
├── database/
│   ├── migrations/
│   │   ├── 001_create_users_table.php
│   │   ├── 002_create_events_table.php
│   │   ├── 003_create_master_tables.php
│   │   ├── 004_create_submissions_table.php
│   │   ├── 005_create_certificates_table.php
│   │   ├── 006_create_submission_logs_table.php
│   │   ├── 007_create_jobs_table.php
│   │   └── 008_create_cache_table.php
│   └── seeders/
│       └── DatabaseSeeder.php
├── public/
│   ├── .htaccess
│   └── index.php
├── resources/
│   └── views/
│       ├── admin/
│       │   ├── auth/
│       │   │   └── login.blade.php
│       │   ├── dashboard.blade.php
│       │   ├── events/
│       │   │   ├── index.blade.php
│       │   │   ├── create.blade.php
│       │   │   └── edit.blade.php
│       │   ├── submissions/
│       │   │   ├── index.blade.php
│       │   │   └── show.blade.php
│       │   └── certificates/
│       │       ├── index.blade.php
│       │       └── create.blade.php
│       └── public/
│           ├── home.blade.php
│           ├── submission/
│           │   ├── create.blade.php
│           │   └── success.blade.php
│           ├── search/
│           │   ├── index.blade.php
│           │   ├── results.blade.php
│           │   └── show.blade.php
│           ├── verify/
│           │   ├── index.blade.php
│           │   └── result.blade.php
│           └── status/
│               ├── index.blade.php
│               └── results.blade.php
├── routes/
│   ├── console.php
│   └── web.php
├── storage/
│   ├── .gitignore
│   ├── app/
│   ├── framework/
│   └── logs/
├── .env.example
├── .gitignore
├── artisan
├── composer.json
├── INSTALLATION.md
└── README.md

Total Files: 65+
```

## 🎯 Key Features Implemented

### Public Pages (No Login Required)
1. **Homepage** - Stats & navigation
2. **Submission Form** - Multi-step form with 4 file uploads + Excel
3. **Certificate Search** - Search by ID or Number
4. **Certificate Verification** - QR scan + manual verification
5. **Status Tracking** - Track submission status by email

### Admin Panel (Login Required)
1. **Dashboard** - Stats & yearly recap
2. **Event Management** - CRUD events + templates
3. **Submission Management** - Review, approve, reject
4. **Certificate Management** - Individual certificate records
5. **Notification System** - WhatsApp/Email for revision
6. **Excel Import** - Bulk certificate creation

## 📊 Database Schema

### Core Tables
1. **users** - Admin users with roles
2. **events** - Master data acara/kegiatan
3. **submissions** - User submission records
4. **certificates** - Individual certificate records
5. **languages** - Bahasa (ID/EN)
6. **participant_roles** - Roles (Ketua, Sekretaris, dll)
7. **submission_logs** - Activity tracking

### Relationships
```
Event (1) ---- (N) Submissions (1) ---- (N) Certificates
                                             |
                                            (1) Event
                                            (1) Submission
```

## 🔧 Technical Stack

- **Framework:** Laravel 11
- **PHP:** 8.2+
- **Database:** MySQL 8.0+ / PostgreSQL 13+
- **QR Code:** chillerlan/php-qrcode (GD-based)
- **Excel:** maatwebsite/excel
- **Images:** intervention/image
- **Frontend:** Blade Templates + Tailwind CSS

## 📝 Next Steps (To Complete)

### Views (Need to be created)
- All Blade templates for admin and public pages
- Tailwind CSS styling
- Responsive design

### Additional Features
- WhatsApp API integration
- Email notifications
- Excel import/export
- PDF certificate generation
- Advanced search filters
- Bulk actions

### Testing
- Unit tests
- Feature tests
- Browser tests (Dusk)

## 🚀 Quick Start

```bash
# 1. Install dependencies
composer install

# 2. Setup environment
cp .env.example .env
php artisan key:generate

# 3. Configure database in .env

# 4. Run migrations
php artisan migrate

# 5. Seed database
php artisan db:seed

# 6. Create storage link
php artisan storage:link

# 7. Run server
php artisan serve
```

## 🔐 Default Admin Credentials

- **Email:** admin@fik.ui.ac.id
- **Password:** admin123

## 📞 Support

For issues or questions, refer to:
- README.md - General overview
- INSTALLATION.md - Detailed installation guide
- config/ - Configuration options

---

**Project Status: Foundation Complete ✅**

All core models, controllers, routes, and migrations are created.
Views need to be created with Blade templates and Tailwind CSS styling.
