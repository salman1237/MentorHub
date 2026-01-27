# MentorHub

A comprehensive mentorship platform built with Laravel 12, featuring dynamic content management, appointment booking, and email notifications.

## 🚀 Features

### Public Features
- **Dynamic Landing Page** with modern design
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

- **Framework**: Bootstrap 5 (SCSS)
- **Styling**: Custom SCSS with variable-based theming
- **Responsive**: Mobile-first design
- **Modern UI**: Clean layout with professional typography (Instrument Sans/Nunito)

## 🛠️ Technology Stack

- **Backend**: Laravel 12.x
- **Database**: MySQL
- **Frontend**: Blade Templates, Bootstrap 5, Vite
- **Email**: SMTP integration (Gmail ready)
- **Authentication**: Laravel UI / Breeze
- **Storage**: Local file storage for uploads

## 📋 Requirements

- PHP >= 8.2
- Composer
- MySQL >= 8.0
- Node.js & NPM (for asset compilation)
- Mail server (Gmail SMTP or similar)

## ⚙️ Installation

1. **Clone the repository**
   ```bash
   git clone https://github.com/yourusername/mentorHub.git
   cd mentorHub
   ```

2. **Quick Setup (Recommended)**
   This project includes a setup script that handles dependencies, environment, and migrations.
   ```bash
   composer run setup
   ```

   *Or follow manual steps below:*

3. **Install Dependencies**
   ```bash
   composer install
   npm install
   ```

4. **Environment Setup**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

5. **Configure Database**
   Edit `.env` file with your database credentials:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=mentorhub
   DB_USERNAME=root
   DB_PASSWORD=your_password
   ```

6. **Run Migrations and Seed**
   ```bash
   php artisan migrate:fresh --seed
   ```

7. **Link Storage**
   ```bash
   php artisan storage:link
   ```

8. **Start Server**
   ```bash
   npm run dev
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
│   │   ├── Admin/           # Admin panel controllers (Events, News, Mentors, etc.)
│   │   ├── LandingController.php
│   │   └── AppointmentController.php
│   ├── Models/              # Eloquent models
│   └── Mail/                # Email templates
├── database/
│   ├── migrations/          # Database migrations
│   └── seeders/             # Sample data
├── resources/
│   ├── views/
│   │   ├── landing.blade.php
│   │   ├── admin/           # Admin panel views
│   │   └── emails/          # Email templates
│   ├── sass/                # SCSS files (Bootstrap + Custom)
│   └── js/                  # JavaScript files
├── public/
│   └── storage/             # Uploaded files (symlinked)
└── routes/
    └── web.php              # Application routes
```

## 🔐 Security

- Environment variables in `.env`
- Middleware protection for Admin routes
- CSRF protection enabled
- Password hashing with bcrypt
- Input validation on all forms

## 📧 Email Setup

1. Enable 2-factor authentication in your Google Account.
2. Generate an **App Password**:
   - Google Account → Security → 2-Step Verification → App passwords
3. Add credentials to `.env`:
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

## 🤝 Contributing

Contributions are welcome! Please feel free to submit a Pull Request.

## 📝 License

This project is open-source and available under the MIT License.
