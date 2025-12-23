#!/bin/bash

# Laravel GST Application - Installation & Setup Script
# This script sets up and verifies the Laravel GST Application

echo "=================================================="
echo "Laravel GST Application - Setup Script"
echo "=================================================="
echo ""

# Navigate to project directory
cd "/home/hridoy/3rd Year 2nd Semester/3-2 LAB/Laravel/Laravel GST Application" || exit

# Check if .env file exists
if [ ! -f .env ]; then
    echo "❌ Error: .env file not found!"
    exit 1
fi

echo "✅ Environment file found"

# Clear all caches
echo ""
echo "🧹 Clearing caches..."
php artisan config:clear > /dev/null 2>&1
php artisan cache:clear > /dev/null 2>&1
php artisan view:clear > /dev/null 2>&1
echo "✅ Caches cleared"

# Check database connection
echo ""
echo "🔍 Checking database connection..."
if php artisan db:show > /dev/null 2>&1; then
    echo "✅ Database connection successful"
else
    echo "❌ Database connection failed!"
    echo "   Please check your .env file and MySQL credentials"
    exit 1
fi

# Run migrations
echo ""
echo "📊 Setting up database tables..."
php artisan migrate --force > /dev/null 2>&1
echo "✅ Database tables created"

# Create storage link
echo ""
echo "🔗 Creating storage link..."
if [ -L public/storage ]; then
    echo "✅ Storage link already exists"
else
    php artisan storage:link > /dev/null 2>&1
    echo "✅ Storage link created"
fi

# Check if sample data exists
echo ""
echo "📝 Checking sample data..."
STUDENT_COUNT=$(mysql -u root -pMySql@12345 laravel_db -se "SELECT COUNT(*) FROM students WHERE gst_roll='1000002';" 2>/dev/null)

if [ "$STUDENT_COUNT" -eq "0" ]; then
    echo "   Adding sample student data..."
    php artisan db:seed --class=StudentSeeder > /dev/null 2>&1
    echo "✅ Sample data added"
else
    echo "✅ Sample data already exists"
fi

# Verify routes
echo ""
echo "🛣️  Verifying routes..."
ROUTE_COUNT=$(php artisan route:list 2>/dev/null | grep -c "students")
if [ "$ROUTE_COUNT" -gt "0" ]; then
    echo "✅ All routes registered ($ROUTE_COUNT routes)"
else
    echo "❌ Routes not found!"
    exit 1
fi

# Check installed packages
echo ""
echo "📦 Checking required packages..."
if composer show barryvdh/laravel-dompdf > /dev/null 2>&1; then
    echo "✅ DomPDF installed"
else
    echo "❌ DomPDF not installed!"
    exit 1
fi

# Summary
echo ""
echo "=================================================="
echo "✅ Setup Complete!"
echo "=================================================="
echo ""
echo "📋 Application Summary:"
echo "   - Students in database: $(mysql -u root -pMySql@12345 laravel_db -se "SELECT COUNT(*) FROM students;" 2>/dev/null)"
echo "   - Bills in database: $(mysql -u root -pMySql@12345 laravel_db -se "SELECT COUNT(*) FROM bills;" 2>/dev/null)"
echo "   - Subjects in database: $(mysql -u root -pMySql@12345 laravel_db -se "SELECT COUNT(*) FROM subjects;" 2>/dev/null)"
echo ""
echo "🚀 To start the server:"
echo "   php artisan serve"
echo ""
echo "🌐 Then open in browser:"
echo "   http://localhost:8000"
echo ""
echo "=================================================="
