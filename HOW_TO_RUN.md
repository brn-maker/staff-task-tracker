# 🚀 STAFF TASK TRACKER - HOW TO RUN LOCALLY

## ⏱️ Time Required: 5-10 minutes

Complete end-to-end setup guide for running on your local machine.

---

## 📋 Prerequisites

Before starting, verify you have:

- **PHP 7.4+** → Run: `php --version`
- **MySQL 5.7+** or **MariaDB** → Run: `mysql --version`
- **Composer** → Run: `composer --version`

If any are missing, install them first:

### macOS (Homebrew)
```bash
brew install php mysql composer
```

### Windows
- **PHP**: Download from https://www.php.net/downloads.php
- **MySQL**: Download from https://dev.mysql.com/downloads/
- **Composer**: Download from https://getcomposer.org/

### Linux (Ubuntu/Debian)
```bash
sudo apt-get install php mysql-server composer
```

---

## 🛠️ Setup Steps (5 minutes)

### Step 1: Navigate to Project
```bash
cd /path/to/staff-task-tracker
```

### Step 2: Install PHP Dependencies
```bash
composer install
```
This downloads **TCPDF** to `/vendor/`. Wait ~30 seconds.

**Expected output:**
```
Loading composer repositories with package information
Installing dependencies...
...
Successfully installed TCPDF v6.4.x
```

### Step 3: Start MySQL Service

**macOS/Linux:**
```bash
# Start MySQL
mysql.server start
# Or if using Homebrew services:
brew services start mysql
```

**Windows (Command Prompt as Admin):**
```bash
net start MySQL80
```

**XAMPP/MAMP:**
- Open XAMPP/MAMP Control Panel
- Click "Start" next to Apache and MySQL

### Step 4: Create Database

**Option A: Command Line (All Platforms)**
```bash
mysql -u root -p
```
When prompted for password, press Enter (default password is empty on XAMPP/MAMP).

Then in the MySQL prompt:
```sql
CREATE DATABASE staff_task_tracker CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
EXIT;
```

**Option B: phpMyAdmin (Easier)**
1. Open http://localhost/phpmyadmin (XAMPP) or http://localhost:8888/phpmyadmin (MAMP)
2. Click "Databases" tab
3. Create new database: `staff_task_tracker`
4. Set charset: `utf8mb4_unicode_ci`
5. Click Create

### Step 5: Import Database Schema

```bash
mysql -u root -p staff_task_tracker < sql/schema.sql
```

Press Enter when prompted (empty password by default).

**What this does:**
- Creates `users` table (with 2 admins, 4 staff)
- Creates `tasks` table (with 10 sample tasks)
- Creates `task_attachments` table
- Imports seed data
- All passwords pre-hashed with `password123`

**Verify it worked:**
```bash
mysql -u root -p staff_task_tracker
> SHOW TABLES;
> SELECT COUNT(*) FROM users;
> EXIT;
```

Should show: `users`, `tasks`, `task_attachments` tables with 6 users.

### Step 6: Start PHP Server

```bash
cd public
php -S localhost:8000
```

**Expected output:**
```
Development Server (http://localhost:8000)
Listening on http://localhost:8000
Press Ctrl-C to quit
```

### Step 7: Open Browser

Visit: **http://localhost:8000/login.php**

You should see the login page with the purple gradient header.

---

## 🔑 Demo Login Credentials

All passwords: **`password123`**

### Admin User
- **Email**: `admin@example.com`
- **Password**: `password123`
- Can: Create tasks, filter, sort, export PDF, update status

### Staff Users (pick one)
- **Email**: `john@example.com`
- **Email**: `jane@example.com`
- **Email**: `bob@example.com`
- **Email**: `alice@example.com`
- **Password**: `password123` (same for all)
- Can: View assigned tasks only, view details, download attachments

---

## ✅ Quick Verification

After login, verify these features work:

### As Admin:
1. ✅ See all 10 tasks on dashboard
2. ✅ Click "+ New Task" → Multi-step form appears
3. ✅ Fill Step 1 (title: "Test Task", priority: High, due date: pick tomorrow)
4. ✅ Fill Step 2 (assign to John Doe)
5. ✅ Skip Step 3 (no file)
6. ✅ Click "Create Task" → Redirects to dashboard
7. ✅ Click task status dropdown → Changes instantly (AJAX)
8. ✅ Use Status filter dropdown → Tasks filtered (no page reload)
9. ✅ Click column header (e.g., "Priority") → Sorts ascending
10. ✅ Click "Export PDF" → Downloads task_report_YYYY-MM-DD.pdf
11. ✅ Click "Logout" → Redirected to login page

### As Staff:
1. ✅ Log in as john@example.com
2. ✅ See only tasks assigned to John (fewer than 10)
3. ✅ Click "View" on a task → See task details
4. ✅ No "+ New Task" button (admin only)
5. ✅ No "Export PDF" button (admin only)
6. ✅ Cannot change status (admin only)

---

## 🌐 Alternative Servers (Instead of `php -S`)

### Using XAMPP (Windows/Mac)

1. **Copy project to htdocs:**
   ```
   C:\xampp\htdocs\staff-task-tracker   (Windows)
   /Applications/XAMPP/htdocs/staff-task-tracker   (Mac)
   ```

2. **Start Apache & MySQL** in XAMPP Control Panel

3. **Visit**: http://localhost/staff-task-tracker/public/login.php

### Using MAMP (Mac)

1. **Copy project to htdocs:**
   ```
   /Applications/MAMP/htdocs/staff-task-tracker
   ```

2. **Start MAMP** → Click "Start Servers"

3. **Visit**: http://localhost:8888/staff-task-tracker/public/login.php

### Using Nginx (Advanced)

Configure `/etc/nginx/sites-available/default`:
```nginx
server {
    listen 80;
    server_name localhost;
    root /path/to/staff-task-tracker/public;
    index login.php;
    
    location ~ \.php$ {
        fastcgi_pass 127.0.0.1:9000;
        fastcgi_index index.php;
        include fastcgi_params;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
    }
}
```

Then restart Nginx: `sudo systemctl restart nginx`

---

## 🔧 Configuration (If Needed)

### Default Database Settings

Located in `/includes/config.php`:

```php
define('DB_HOST', 'localhost');    // MySQL server
define('DB_USER', 'root');         // MySQL user
define('DB_PASS', '');             // MySQL password (empty by default)
define('DB_NAME', 'staff_task_tracker');
```

**If your MySQL setup is different:**

1. Open `/includes/config.php`
2. Change DB_USER, DB_PASS, or DB_HOST as needed
3. Save
4. Restart PHP server (Ctrl+C, then `php -S localhost:8000` again)

### Common Database Passwords

**XAMPP**: Usually empty (`''`)  
**MAMP**: Usually empty (`''`)  
**WAMP**: Usually empty (`''`)  
**Custom MySQL**: Whatever you set during installation

---

## 🐛 Troubleshooting

### "Cannot connect to MySQL"
```
Error: SQLSTATE[HY000] [2002] No such file or directory
```
**Solution:**
- Make sure MySQL is running: `mysql.server start`
- Check credentials in `/includes/config.php`
- Try: `mysql -u root -p` to verify MySQL works

### "Database not found"
```
Error: SQLSTATE[HY000] [1049] Unknown database 'staff_task_tracker'
```
**Solution:**
- Run: `mysql -u root -p staff_task_tracker < sql/schema.sql`
- Verify: `mysql -u root -p -e "SHOW DATABASES;"`

### "Port 8000 already in use"
```
Fatal error: Address already in use
```
**Solution:**
```bash
# Try different port
cd public
php -S localhost:8001

# Or kill process using port 8000
lsof -i :8000
kill -9 <PID>
```

### "TCPDF not found"
```
Error: Failed opening required '/vendor/autoload.php'
```
**Solution:**
```bash
# Install dependencies
composer install
```

### "File permission denied" for uploads
```
Warning: move_uploaded_file(...) failed
```
**Solution:**
```bash
chmod 755 uploads/
chmod 755 logs/
```

### "404 Not Found" when visiting URL
```
The requested resource could not be found
```
**Solution:**
- Verify you're visiting: `http://localhost:8000/login.php`
- Check PHP server is running (should see output in terminal)
- Check `/public/` folder exists
- Check `.htaccess` is in `/public/`

### Login doesn't work
- Check database was imported: `mysql -u root staff_task_tracker -e "SELECT * FROM users;"`
- Try credentials: `admin@example.com` / `password123`
- Check `/logs/error.log` for details

---

## 📝 First-Time Testing Checklist

After startup, test these in order:

- [ ] Can access http://localhost:8000/login.php
- [ ] Can log in with admin@example.com
- [ ] Dashboard loads with 10 tasks
- [ ] Can filter by status (no page reload)
- [ ] Can sort by column (click header)
- [ ] Can create new task (multi-step form)
- [ ] Can export PDF (file downloads)
- [ ] Can log out (redirects to login)
- [ ] Can log in as staff (john@example.com)
- [ ] Staff sees only assigned tasks
- [ ] Staff cannot create tasks (no button)

---

## 🛑 Stop/Restart

### Stop PHP Server
Press `Ctrl+C` in terminal

### Restart PHP Server
```bash
cd public
php -S localhost:8000
```

### Stop MySQL
```bash
mysql.server stop
# or
brew services stop mysql
# or
sudo systemctl stop mysql
```

---

## 📚 Documentation

After running, read these files:

1. **README.md** — Full documentation (design decisions, security, troubleshooting)
2. **QUICKSTART.md** — 5-minute setup (different platforms)
3. **IMPLEMENTATION.md** — Architecture deep-dive (code organization, security measures)
4. **PROJECT_SUMMARY.txt** — Complete feature overview

---

## 🎯 What to Show in Interviews

1. **Run the app**: Show login, dashboard, filtering, task creation
2. **Show the code**: Open `/includes/config.php` → Explain DB connection
3. **Explain architecture**: Describe prepared statements, error handling
4. **Test a feature**: Create a task, filter results, show file upload
5. **Discuss design**: Explain why sessions > JWT for this use case

---

## 🚨 Production Checklist (Before Deploying)

- [ ] Change DB password in `/includes/config.php`
- [ ] Set `DEBUG = false` in `/includes/config.php`
- [ ] Enable HTTPS and set `session.cookie_secure = 1`
- [ ] Configure proper file permissions
- [ ] Set up MySQL backups
- [ ] Review error logs regularly
- [ ] Set up SSL certificates
- [ ] Use strong database passwords
- [ ] Disable directory listing in Apache
- [ ] Keep PHP/MySQL updated

---

## ❓ Still Having Issues?

1. **Check PHP version**: `php --version` (need 7.4+)
2. **Check MySQL is running**: `mysql -u root -p -e "SELECT 1;"`
3. **Check files exist**: `ls -la` should show public/, includes/, sql/
4. **Check database**: `mysql -u root staff_task_tracker -e "SELECT COUNT(*) FROM users;"`
5. **Check permissions**: `ls -la uploads/ logs/`
6. **Check logs**: `tail -f logs/error.log`

---

**Ready? Visit http://localhost:8000/login.php and let's go! 🚀**

Need more help? See README.md or QUICKSTART.md
