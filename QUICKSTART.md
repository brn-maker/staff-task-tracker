# ⚡ Quick Start Guide

Get the Staff Task Tracker running in 5 minutes.

## Prerequisites
- PHP 7.4+ (check: `php --version`)
- MySQL (check: `mysql --version`)
- Composer (download: https://getcomposer.org/)

## 5-Minute Setup

### Step 1: Install Dependencies
```bash
cd staff-task-tracker
composer install
```

### Step 2: Create Database
```bash
mysql -u root -p
CREATE DATABASE staff_task_tracker CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
EXIT;
```

### Step 3: Import Schema
```bash
mysql -u root -p staff_task_tracker < sql/schema.sql
```

### Step 4: Start PHP Server
```bash
cd public
php -S localhost:8000
```

### Step 5: Login
Visit: **http://localhost:8000/login.php**

Use demo credentials:
- Admin: `admin@example.com` / `password123`
- Staff: `john@example.com` / `password123`

---

## XAMPP Setup (Windows/Mac)

1. **Start XAMPP**: Open XAMPP Control Panel, start Apache & MySQL
2. **Place files**: Copy to `htdocs/staff-task-tracker`
3. **Install Composer**: `composer install` in project root
4. **Create DB**: Open phpMyAdmin (http://localhost/phpmyadmin)
   - Create database: `staff_task_tracker`
   - Import: `sql/schema.sql`
5. **Visit**: http://localhost/staff-task-tracker/public/login.php

---

## MAMP Setup (Mac)

1. **Start MAMP**: Click Start Servers
2. **Place files**: Copy to `/Applications/MAMP/htdocs/staff-task-tracker`
3. **Install Composer**: `composer install` in project root
4. **Create DB**: Open phpMyAdmin (http://localhost:8888/phpmyadmin)
   - Create database: `staff_task_tracker`
   - Import: `sql/schema.sql`
5. **Visit**: http://localhost:8888/staff-task-tracker/public/login.php

---

## Features to Test

✅ **Login**: Try admin and staff accounts  
✅ **Create Task**: Admin → "+ New Task" button (3-step form)  
✅ **Filter**: Admin dashboard → Filter by Status/Staff  
✅ **Sort**: Click column headers to sort  
✅ **Update Status**: Click status dropdown on any task  
✅ **Export PDF**: Admin → "Export PDF" button  
✅ **View Task**: Click "View" on any task row  
✅ **Upload File**: In task creation, step 3  
✅ **Logout**: Top right corner  

---

## Troubleshooting

| Problem | Solution |
|---------|----------|
| "Database connection failed" | Check MySQL is running, verify credentials in `/includes/config.php` |
| Port 8000 already in use | Try: `php -S localhost:8001` |
| TCPDF not found | Run: `composer install` |
| Permission denied (uploads/logs) | Run: `chmod 755 uploads logs` |
| Sessions not saving | Check `/tmp` is writable or reconfigure `session.save_path` in `php.ini` |

---

For detailed documentation, see **README.md** ✨
