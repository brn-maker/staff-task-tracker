# 📋 Staff Task Tracker

A portfolio project showcasing raw PHP and MySQL fundamentals without frameworks. Built to demonstrate:
- Secure authentication with session management
- PDO with prepared statements for all database queries
- Multi-step form handling with client-side validation
- AJAX-powered filtering and real-time updates
- File uploads with security validation
- PDF report generation
- Proper error handling and logging

## Tech Stack

- **Backend**: PHP 7/8 (procedural with OOP where appropriate)
- **Database**: MySQL (normalized 3rd normal form)
- **Frontend**: HTML/CSS (minimal, no frameworks) + jQuery for AJAX
- **PDF Export**: TCPDF
- **No frameworks, ORMs, or query builders** – all code written from scratch

## Features

### 1. Authentication & Authorization
- ✅ Email/password login with `password_hash()`
- ✅ Session-based auth with session regeneration on login
- ✅ Two roles: admin and staff with role-based access control
- ✅ Protected routes with automatic redirection
- ✅ Session timeout handling

### 2. Dashboard
- **Admin view**: All tasks with AJAX filtering by status/staff member and sortable columns
- **Staff view**: Only their assigned tasks
- Real-time status updates via AJAX (no page reload)
- Sortable columns (click header to sort ascending/descending)

### 3. Multi-Step Task Creation (Admin Only)
- **Step 1**: Enter task details (title, description, priority, due date)
- **Step 2**: Assign to staff member
- **Step 3**: Optional file attachment
- Client-side validation before each step
- AJAX submission on final step
- Prevents data loss if validation fails

### 4. File Management
- Upload PDF, JPG, PNG only (max 5MB)
- MIME type validation
- Randomized filenames to prevent path traversal
- Stored outside webroot (secure)
- Download with access control

### 5. PDF Export (Admin Only)
- Generate reports grouped by task status
- Includes staff name, due date, priority
- Professional formatting with company header

### 6. Error Handling & Logging
- Try-catch on all database operations
- User-friendly error messages (no SQL exposed)
- Errors logged to `/logs/error.log` (not shown to users)

## Database Schema

```sql
-- Normalized 3NF schema with foreign keys and indexes
users (id, name, email, password_hash, role, created_at)
tasks (id, title, description, assigned_to, status, priority, due_date, created_by, created_at)
task_attachments (id, task_id, file_path, file_name, uploaded_at)
```

See `/sql/schema.sql` for full schema with indexes and seed data.

## Folder Structure

```
staff-task-tracker/
├── public/                 # Web root - entry points
│   ├── api/
│   │   ├── tasks.php      # AJAX endpoints (filter, sort, create, update)
│   │   ├── export-pdf.php # PDF generation
│   │   └── download.php   # File downloads
│   ├── login.php          # Login page
│   ├── dashboard.php      # Main dashboard
│   ├── task-create.php    # Multi-step task creation
│   ├── task-view.php      # Task details page
│   └── logout.php         # Logout handler
├── includes/              # Shared PHP code
│   ├── config.php         # DB connection, constants
│   ├── auth.php           # Authentication functions
│   ├── task.php           # Task management functions
│   └── upload.php         # File upload handlers
├── uploads/               # Uploaded files (outside webroot ideally)
├── logs/                  # Error logs
├── vendor/                # Composer packages (TCPDF only)
├── sql/
│   └── schema.sql         # Database schema + seed data
├── composer.json          # PHP dependencies
└── README.md              # This file
```

## Setup Instructions

### Requirements
- PHP 7.4+ (or PHP 8.x)
- MySQL 5.7+ or MariaDB
- Composer (for TCPDF)
- Web server (Apache with mod_rewrite or built-in PHP server)

### Local Setup (XAMPP/MAMP Instructions)

#### 1. **Install XAMPP or MAMP**
   - **XAMPP**: Download from https://www.apachefriends.org/
   - **MAMP**: Download from https://www.mamp.info/

#### 2. **Clone/Extract Project**
   ```bash
   cd /path/to/projects
   # Extract the archive or clone the repository
   ```

#### 3. **Install Dependencies (Composer)**
   ```bash
   cd /path/to/staff-task-tracker
   composer install
   ```
   This installs TCPDF in `/vendor/`.

#### 4. **Create Database**
   Open phpMyAdmin (http://localhost/phpmyadmin):
   ```sql
   CREATE DATABASE staff_task_tracker CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```

#### 5. **Import Schema**
   In phpMyAdmin:
   - Select `staff_task_tracker` database
   - Go to "Import" tab
   - Upload `/sql/schema.sql`
   - Click Import

   **Or via command line:**
   ```bash
   mysql -u root -p staff_task_tracker < sql/schema.sql
   ```

#### 6. **Update Database Config (if needed)**
   Edit `/includes/config.php`:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_USER', 'root');
   define('DB_PASS', '');  // Your XAMPP/MAMP password
   define('DB_NAME', 'staff_task_tracker');
   ```

#### 7. **Configure Web Server**

   **Option A: Built-in PHP Server (Quickest)**
   ```bash
   cd public
   php -S localhost:8000
   ```
   Visit: http://localhost:8000/login.php

   **Option B: XAMPP**
   ```
   Copy project to: C:\xampp\htdocs\staff-task-tracker  (Windows)
                 or /Applications/XAMPP/htdocs/staff-task-tracker  (Mac)
   Visit: http://localhost/staff-task-tracker/public/login.php
   ```

   **Option C: MAMP**
   ```
   Copy project to: /Applications/MAMP/htdocs/staff-task-tracker
   Visit: http://localhost:8888/staff-task-tracker/public/login.php
   ```

#### 8. **File Permissions**
   Make sure `/uploads` and `/logs` directories are writable:
   ```bash
   chmod 755 uploads logs
   ```

#### 9. **Access the Application**
   - Login page: http://localhost:8000/login.php (or your configured URL)

### Demo Login Credentials

All passwords: **`password123`**

**Admin User:**
- Email: `admin@example.com`
- Role: Admin (can create tasks, filter, export PDF)

**Staff Users:**
- Email: `john@example.com` (John Doe)
- Email: `jane@example.com` (Jane Smith)
- Email: `bob@example.com` (Bob Wilson)
- Email: `alice@example.com` (Alice Brown)

## Design Decisions

### Why Sessions Over JWT?

For this portfolio project, **session-based authentication** is more appropriate than JWT for these reasons:

1. **Simplicity & Security**: Sessions are handled server-side, eliminating JWT token expiration risks and token revocation complexity. Perfect for demonstrating core security fundamentals.

2. **Logout Effectiveness**: Sessions can be immediately invalidated on logout. JWTs would require token blacklisting or waiting for expiration.

3. **Role-Based Access Control**: Roles are stored in `$_SESSION`, allowing instant role changes without reissuing tokens.

4. **Session Timeout**: The app implements a 1-hour timeout that resets on activity. JWTs would require client-side refresh logic.

5. **CSRF Protection**: Easy to implement with session tokens, which is demonstrated in the multi-step form.

6. **This is a Local/Intranet App**: The app is designed for internal staff use on a local network. Sessions are perfectly suited for this context.

**JWT Trade-offs**: JWT would add complexity (token refresh logic, blacklisting) without benefit for this use case. For a distributed API or mobile app, JWT would be the right choice.

### Multi-Step Form Data Preservation

The multi-step form is designed to **prevent data loss**:

1. **Client-Side State**: Form data is stored in the DOM (`value` attributes), not in the database. If a step fails validation, the data remains.

2. **Step-by-Step Validation**: Each step validates before allowing the next. This gives immediate feedback.

3. **AJAX Submission**: The entire form is submitted as one atomic operation on Step 3, so either all data is saved or none.

4. **No Session Storage**: We avoid storing incomplete forms in sessions, which adds complexity and potential conflicts.

5. **Visual Feedback**: The step indicator shows progress, reassuring users their data is safe.

### Security Considerations

- **Prepared Statements**: All database queries use PDO prepared statements with parameterized queries. Zero concatenation.
- **Password Hashing**: `password_hash(PASSWORD_DEFAULT)` ensures salted hashing.
- **Session Regeneration**: Session ID is regenerated on login to prevent fixation attacks.
- **CSRF Tokens**: Generated in forms and validated on submission.
- **File Upload Validation**: Extension and MIME type checks, plus randomized filenames.
- **Access Control**: `requireAdmin()` and `requireLogin()` helpers enforce role-based access.
- **Error Logging**: Errors logged to files, not displayed to users.
- **SQL Injection Prevention**: Prepared statements eliminate injection attacks.

## Testing the Application

### 1. Login as Admin
- Email: `admin@example.com` / Password: `password123`
- See all tasks, create new tasks, filter, sort, export PDF

### 2. Create a Task (Admin Only)
- Click "New Task" button
- Fill Step 1 (title, description, priority, due date)
- Fill Step 2 (assign to staff member)
- Fill Step 3 (optional file upload)
- Click "Create Task" – AJAX submission

### 3. Filter & Sort (Admin Only)
- Use Status and Staff dropdowns to filter
- Click column headers to sort (click again to reverse order)
- No page reloads – AJAX only

### 4. Update Task Status (Admin Only)
- Click the status dropdown on any task row
- Select new status – AJAX updates immediately

### 5. View Task Details
- Click "View" on any task
- See full details, attachments, metadata

### 6. Export PDF (Admin Only)
- Click "Export PDF" button
- Download report grouped by status with task summaries

### 7. Login as Staff
- Email: `john@example.com` / Password: `password123`
- See only assigned tasks
- Cannot create tasks or access admin features
- Can view task details and download attachments

### 8. Logout
- Click "Logout" – session destroyed, redirected to login

## Common Issues & Troubleshooting

### "Database connection failed"
- Check MySQL is running (XAMPP/MAMP Control Panel)
- Verify credentials in `/includes/config.php`
- Confirm database exists: `show databases;` in MySQL

### "Composer install fails"
- Ensure Composer is installed: `composer --version`
- If not: https://getcomposer.org/download
- Run from project root: `composer install`

### "Permission denied" on uploads/logs
- Run: `chmod 755 uploads logs`
- Or use XAMPP/MAMP file manager

### Sessions not persisting
- Check `session.save_path` in `php.ini`
- Ensure `/tmp` (Linux) or `%TMP%` (Windows) is writable
- Try: `php -r "echo session_save_path();"`

### TCPDF not loading
- Run: `composer install` in project root
- Check `/vendor/autoload.php` exists
- Verify `/vendor/` is not in `.gitignore`

## Code Quality Standards

- **No frameworks**: Zero Laravel/Symfony. All routing and logic written from scratch.
- **PDO only**: No query builders, no ORMs. Pure prepared statements.
- **Error handling**: Try-catch blocks on all I/O with logging.
- **Readable code**: Comments on complex logic, clear function names, consistent formatting.
- **Security-first**: Input validation, prepared queries, password hashing, session security.

## Author Notes

This project was built as a portfolio submission to demonstrate:
- Understanding of PHP fundamentals and security best practices
- Ability to architect and build a complete web application from scratch
- Knowledge of database design (3NF normalization, foreign keys, indexes)
- Frontend skills (vanilla HTML/CSS/JavaScript, AJAX, form validation)
- Professional code organization and documentation

It serves as a foundation for building more complex applications while showcasing the core skills employers value.

---

**Enjoy building! 🚀**
