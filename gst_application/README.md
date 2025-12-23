# Laravel GST Application

A Laravel-based web application for managing undergraduate admissions with acknowledgement slip generation and PDF download capabilities.

## Features

- **Student Management**: Create, read, update, and delete student records
- **Admission Slip Generation**: Generate and view admission acknowledgement slips
- **PDF Download**: Download admission slips as PDF files
- **Bill Management**: Track student bills with status (pending/paid)
- **Subject Selection**: Manage student subject choices
- **Photo Upload**: Upload student photographs
- **Responsive UI**: Built with Bootstrap 5 for mobile-friendly interface

## Project Structure

```
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       ├── StudentController.php       # Student CRUD operations
│   │       └── AdmissionSlipController.php # Admission slip and PDF generation
│   └── Models/
│       ├── Student.php
│       ├── Bill.php
│       └── Subject.php
├── database/
│   ├── migrations/
│   │   ├── create_students_table.php
│   │   ├── create_bills_table.php
│   │   └── create_subjects_table.php
│   └── seeders/
│       └── StudentSeeder.php
├── resources/
│   └── views/
│       ├── layouts/
│       │   └── app.blade.php              # Main layout template
│       ├── students/
│       │   ├── index.blade.php            # Students list
│       │   ├── create.blade.php           # Create student form
│       │   ├── show.blade.php             # Student details
│       │   └── edit.blade.php             # Edit student form
│       └── admission-slip/
│           ├── view.blade.php             # HTML admission slip
│           └── pdf.blade.php              # PDF template
├── routes/
│   └── web.php                            # Application routes
└── .env                                   # Environment configuration
```

## Requirements

- PHP >= 8.1
- Laravel 11.x
- MySQL >= 5.7
- Composer

## Installation

### 1. Navigate to Project Directory

```bash
cd "/home/hridoy/3rd Year 2nd Semester/3-2 LAB/Laravel/Laravel GST Application"
```

### 2. Install Dependencies

```bash
composer install
```

### 3. Environment Configuration

The `.env` file is pre-configured with:
- **Database**: MySQL with credentials
- **Mail**: Gmail SMTP configuration
- **App Settings**: Local development environment

If you need to update any settings, the credentials are:
- DB Host: 127.0.0.1
- DB Port: 3306
- DB Name: laravel_db
- DB User: root
- DB Password: MySql@12345

### 4. Database Setup

Run migrations to create tables:

```bash
php artisan migrate
```

### 5. Seed Sample Data (Optional)

To populate the database with sample student data:

```bash
php artisan db:seed --class=StudentSeeder
```

### 6. Start Development Server

```bash
php artisan serve
```

The application will be available at: `http://localhost:8000`

## Usage

### Navigation

- **Home**: `/` redirects to `/students`
- **Students List**: `/students` - View all students
- **Add Student**: `/students/create` - Create new student
- **View Student**: `/students/{id}` - View student details
- **Edit Student**: `/students/{id}/edit` - Edit student information
- **Delete Student**: DELETE `/students/{id}` - Remove student record

### Admission Slip

- **View Slip**: `/admission-slip/{id}/view` - View HTML admission slip
- **Download PDF**: `/admission-slip/{id}/download` - Download PDF file
- **Print**: `/admission-slip/{id}/print` - Print-friendly version

## Database Schema

### Students Table

| Column | Type | Description |
|--------|------|-------------|
| id | bigint | Primary key |
| gst_roll | string | GST Roll (unique) |
| candidate_name | string | Student's full name |
| father_name | string | Father's name |
| mother_name | string | Mother's name |
| unit | string | Academic unit |
| quota | string | Admission quota |
| photo_path | string | Path to student photo |
| last_modified | timestamp | Last modification timestamp |
| created_at | timestamp | Record creation time |
| updated_at | timestamp | Record update time |

### Bills Table

| Column | Type | Description |
|--------|------|-------------|
| id | bigint | Primary key |
| student_id | bigint | Foreign key to students |
| bill_no | string | Unique bill number |
| amount | decimal | Bill amount |
| status | enum | 'pending' or 'paid' |
| created_at | timestamp | Record creation time |
| updated_at | timestamp | Record update time |

### Subjects Table

| Column | Type | Description |
|--------|------|-------------|
| id | bigint | Primary key |
| student_id | bigint | Foreign key to students |
| subject_name | string | Name of subject |
| choice_order | integer | Choice order (1-6) |
| created_at | timestamp | Record creation time |
| updated_at | timestamp | Record update time |

## Key Models

### Student Model

Relationships:
- `bills()` - One-to-many relationship with Bill model
- `subjects()` - One-to-many relationship with Subject model

### Bill Model

Relationships:
- `student()` - Belongs-to relationship with Student model

### Subject Model

Relationships:
- `student()` - Belongs-to relationship with Student model

## Controllers

### StudentController

Standard RESTful controller with methods:
- `index()` - List all students
- `create()` - Show create form
- `store()` - Save new student
- `show()` - Display student details
- `edit()` - Show edit form
- `update()` - Update student record
- `destroy()` - Delete student record

### AdmissionSlipController

Methods:
- `view()` - Display HTML admission slip
- `downloadPdf()` - Generate and download PDF
- `print()` - Show print-friendly slip

## PDF Generation

The application uses **barryvdh/laravel-dompdf** for PDF generation. PDF files include:
- Student information
- GST roll (displayed in boxes)
- Bill details
- Subject choice order
- Payment instructions

## File Upload

Student photos are uploaded to `storage/app/public/photos/`. Make sure to create a symbolic link:

```bash
php artisan storage:link
```

## Troubleshooting

### Database Connection Issues

Verify MySQL credentials in `.env`

### Table Already Exists

If migrations fail due to existing tables:

```bash
php artisan migrate:refresh --force
```

### PDF Download Not Working

Ensure public storage is accessible:

```bash
php artisan storage:link
```

## License

This project is open source and available under the MIT License.

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework. You can also check out [Laravel Learn](https://laravel.com/learn), where you will be guided through building a modern Laravel application.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Redberry](https://redberry.international/laravel-development)**
- **[Active Logic](https://activelogic.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
