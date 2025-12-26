# MentorHub

A comprehensive mentorship platform built with Laravel 11, featuring dynamic content management, appointment booking, and email notifications.

## 🚀 Features

### Public Features
- **Dynamic Landing Page** with modern dark theme design
- **Events Management** - Display upcoming events with dates and venues
- **Activities Showcase** - Highlight programs and workshops
- **News Section** - Latest announcements and updates
- **Services/Courses** - Dynamic service offerings
- **Mentor Directory** - Browse experienced mentors with profiles
- **Appointment Booking** - Easy appointment request system
- **Email Notifications** - Automated confirmation and status update emails

### Admin Panel
- **Dashboard** with statistics and quick actions
- **Mentor Management** - Full CRUD with image uploads
- **Appointment Management** - View, update status, and manage requests
- **Events Management** - Create and manage events with dates/venues
- **Activities Management** - Manage activity cards
- **News Management** - Publish news and announcements
- **Services Management** - Configure service offerings
- **Page Content** - Edit hero, about, and other content sections
- **Email Notifications** - Automatic emails on status changes

## 🎨 Design

- **Color Scheme**: Blue (#4294CE) and Orange (#E98E3B) with dark theme
- **Responsive**: Mobile-friendly design
- **Modern UI**: Glassmorphism, gradients, and smooth animations
- **Professional**: Clean, premium appearance

## 🛠️ Technology Stack

- **Backend**: Laravel 11
- **Database**: MySQL
- **Frontend**: Blade Templates, Vanilla CSS, JavaScript
- **Email**: Gmail SMTP integration
- **Authentication**: Laravel Breeze
- **Storage**: Local file storage for uploads

## 📋 Requirements

- PHP >= 8.2
- Composer
- MySQL >= 8.0
- Node.js & NPM (for assets)
- Mail server (Gmail SMTP configured)

## ⚙️ Installation

1. **Clone the repository**
```bash
git clone https://github.com/yourusername/mentorHub.git
cd mentorHub
```

2. **Install dependencies**
```bash
composer install
npm install
```

3. **Environment setup**
```bash
cp .env.example .env
php artisan key:generate
```

4. **Configure database**
Edit `.env` file:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=mentorhub
DB_USERNAME=root
DB_PASSWORD=your_password
```

5. **Configure email (Gmail)**
Edit `.env` file:
```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your-app-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS="noreply@mentorhub.com"
MAIL_FROM_NAME="${APP_NAME}"
```

6. **Run migrations and seed**
```bash
php artisan migrate:fresh --seed
```

7. **Link storage**
```bash
php artisan storage:link
```

8. **Build assets** (optional)
```bash
npm run dev
```

9. **Start server**
```bash
php artisan serve
```

Visit: `http://localhost:8000`

## 👤 Default Admin Credentials

After seeding:
- **Email**: admin@mentorhub.com
- **Password**: admin123

⚠️ **Change these credentials in production!**

## 📂 Project Structure

```
mentorHub/
├── app/
│   ├── Http/Controllers/
│   │   ├── Admin/           # Admin panel controllers
│   │   ├── LandingController.php
│   │   └── AppointmentController.php
│   ├── Models/              # Eloquent models
│   └── Mail/                # Email templates
├── database/
│   ├── migrations/          # Database migrations
│   └── seeders/             # Sample data
├── resources/
│   └── views/
│       ├── landing.blade.php
│       ├── admin/           # Admin panel views
│       └── emails/          # Email templates
├── public/
│   ├── css/                 # Stylesheets
│   ├── js/                  # JavaScript files
│   └── storage/             # Uploaded files (symlinked)
└── routes/
    └── web.php              # Application routes
```

## 🔐 Security

- Environment variables in `.env` (not in repo)
- Admin middleware protection
- CSRF protection enabled
- Password hashing with bcrypt
- Email validation and sanitization

## 📧 Email Setup

1. Enable 2-factor authentication in Gmail
2. Generate App Password:
   - Google Account → Security → 2-Step Verification → App passwords
3. Copy 16-character password to `.env` (no spaces)
4. Test emails work after configuration

## 🗃️ Database Modules

- **users** - Authentication and admin access
- **mentors** - Mentor profiles with images
- **appointments** - Booking requests with status
- **events** - Event listings with dates/venues
- **activities** - Activity cards
- **news** - News articles
- **services** - Service offerings
- **page_contents** - Dynamic content sections

## 🎯 Usage

### Admin Panel (`/admin`)
1. Login with admin credentials
2. Manage all content from dashboard
3. Upload images (max 2MB)
4. Set display order for sorting
5. Toggle active/inactive status

### Public Landing Page (`/`)
- Browse all active content
- Book appointments
- View events, activities, news
- Contact via appointment form

## 🚀 Deployment

1. Set up production database
2. Configure `.env` for production
3. Run migrations: `php artisan migrate --force`
4. Optimize: `php artisan optimize`
5. Link storage: `php artisan storage:link`
6. Set permissions for `storage` and `bootstrap/cache`

## 📝 License

This project is open-source and available under the [MIT License](LICENSE).

## 🤝 Contributing

Contributions are welcome! Please feel free to submit a Pull Request.

## 📧 Support

For issues or questions, please open an issue on GitHub.

## 🙏 Acknowledgments

- Laravel Framework
- Bootstrap for admin panel
- Google Fonts (Inter)

---

**Built with ❤️ using Laravel**
