# Quick Start Guide - Laravel GST Application

## What's Included

This Laravel GST Application is fully configured and ready to use with the following:

✅ **Database**: Configured for MySQL (laravel_db)  
✅ **Models**: Student, Bill, Subject with relationships  
✅ **Controllers**: StudentController & AdmissionSlipController  
✅ **Views**: Complete UI with Bootstrap 5  
✅ **Routes**: All RESTful routes configured  
✅ **PDF Generation**: DomPDF library installed  
✅ **Sample Data**: Seeder with example student  

## Quick Start (3 Steps)

### Step 1: Start the Server
```bash
cd "/home/hridoy/3rd Year 2nd Semester/3-2 LAB/Laravel/Laravel GST Application"
php artisan serve
```

### Step 2: Open in Browser
Visit: `http://localhost:8000`

### Step 3: View Sample Data
The application comes with sample student data already seeded:
- GST Roll: 1000002
- Student: SUMAIYA RAHMAN OISHY
- Bills: 2 (Pending: 500, Paid: 1000)
- Subjects: 6 (Mathematics, Management, etc.)

## Main Features

### 👥 Student Management
- **List Students**: `/students`
- **Add Student**: `/students/create`
- **View Details**: `/students/{id}`
- **Edit**: `/students/{id}/edit`
- **Delete**: `/students/{id}`

### 📄 Admission Slip
- **View HTML**: `/admission-slip/{id}/view`
- **Download PDF**: `/admission-slip/{id}/download`
- **Print Version**: `/admission-slip/{id}/print`

### 💾 Data Entry
When creating a student, you can add:
- Personal info (Name, Father, Mother, Unit, Quota)
- Photo upload
- Multiple bills with amounts and status
- Up to 6 subject choices with order

## Database

All tables are already created:
- `students` - Student information
- `bills` - Bill details
- `subjects` - Subject selections
- `users` - User accounts
- Plus Laravel system tables

## Important Files

| File | Purpose |
|------|---------|
| `.env` | Configuration (DB credentials ready) |
| `routes/web.php` | All routes defined |
| `app/Models/` | Student, Bill, Subject models |
| `app/Http/Controllers/` | Request handlers |
| `resources/views/` | UI templates |
| `database/migrations/` | Database schema |
| `database/seeders/StudentSeeder.php` | Sample data |

## Useful Commands

```bash
# Start development server
php artisan serve

# Run migrations
php artisan migrate

# Seed sample data
php artisan db:seed

# See all routes
php artisan route:list

# Create storage link for file uploads
php artisan storage:link

# Clear cache
php artisan cache:clear
```

## File Uploads

Student photos are stored in:
```
storage/app/public/photos/
```

Access them via:
```
/storage/photos/filename
```

Make sure symbolic link exists:
```bash
php artisan storage:link
```

## Database Credentials

If you need to access MySQL directly:
```
Host: 127.0.0.1
Port: 3306
Database: laravel_db
Username: root
Password: MySql@12345
```

## PDF Download

To download admission slip as PDF:
1. Go to student details page
2. Click "Download PDF" button
3. File will be: `admission-slip-{GST_ROLL}.pdf`

The PDF includes:
- Student information with photo
- Bills table
- Subject choices
- Payment instructions

## Adding More Students

1. Go to `/students/create`
2. Fill in student details
3. Upload photo (optional)
4. Add bills (click "Add Bill" for multiple)
5. Add subjects (click "Add Subject" for multiple)
6. Click "Create Student"

## Editing Student Data

1. Go to Students list `/students`
2. Click "Edit" button on any student
3. Update information
4. Click "Update Student"

Note: GST Roll cannot be changed once created.

## Deleting Students

1. Go to Students list `/students`
2. Click "Delete" button
3. Confirm deletion
4. All related bills and subjects are automatically deleted

## Troubleshooting

**Server won't start:**
```bash
# Check if port 8000 is in use
sudo lsof -i :8000
# Kill process if needed
kill -9 <PID>
```

**Database connection error:**
- Verify MySQL is running
- Check credentials in `.env`
- Run: `php artisan migrate`

**PDF download not working:**
- Run: `php artisan storage:link`
- Check public/storage folder exists

**Page shows errors:**
- Run: `php artisan cache:clear`
- Run: `php artisan config:cache`

## Need Help?

Check the complete README.md for detailed documentation.

---

**Project Ready!** 🚀 Start using the application now.
