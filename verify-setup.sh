#!/bin/bash

echo "╔════════════════════════════════════════════════════════════════╗"
echo "║   STAFF TASK TRACKER - SETUP VERIFICATION SCRIPT              ║"
echo "╚════════════════════════════════════════════════════════════════╝"
echo

# Check PHP
echo "📋 Checking PHP..."
if command -v php &> /dev/null; then
    PHP_VERSION=$(php --version | grep -oP 'PHP \K[0-9.]+')
    echo "   ✅ PHP $PHP_VERSION installed"
else
    echo "   ❌ PHP not found. Please install PHP 7.4+"
    exit 1
fi

# Check MySQL
echo
echo "📋 Checking MySQL..."
if command -v mysql &> /dev/null; then
    MYSQL_VERSION=$(mysql --version | grep -oP '[0-9]+\.[0-9]+')
    echo "   ✅ MySQL/MariaDB installed"
else
    echo "   ⚠️  MySQL client not found (OK if using XAMPP/MAMP)"
fi

# Check Composer
echo
echo "📋 Checking Composer..."
if command -v composer &> /dev/null; then
    echo "   ✅ Composer installed"
else
    echo "   ⚠️  Composer not found. Run:"
    echo "      curl -sS https://getcomposer.org/installer | php"
    echo "      sudo mv composer.phar /usr/local/bin/composer"
fi

# Check directory structure
echo
echo "📋 Checking directory structure..."
DIRS=("public" "includes" "sql" "uploads" "logs" "vendor")
for dir in "${DIRS[@]}"; do
    if [ -d "$dir" ]; then
        echo "   ✅ /$dir exists"
    else
        echo "   ❌ /$dir missing"
    fi
done

# Check key files
echo
echo "📋 Checking key files..."
FILES=("public/login.php" "public/dashboard.php" "includes/config.php" "sql/schema.sql" "composer.json")
for file in "${FILES[@]}"; do
    if [ -f "$file" ]; then
        echo "   ✅ $file exists"
    else
        echo "   ❌ $file missing"
    fi
done

# Summary
echo
echo "╔════════════════════════════════════════════════════════════════╗"
echo "║                      NEXT STEPS                                ║"
echo "╚════════════════════════════════════════════════════════════════╝"
echo
echo "1️⃣  Install dependencies:"
echo "    $ composer install"
echo
echo "2️⃣  Create database:"
echo "    $ mysql -u root -p"
echo "    > CREATE DATABASE staff_task_tracker;"
echo "    > EXIT;"
echo
echo "3️⃣  Import schema:"
echo "    $ mysql -u root -p staff_task_tracker < sql/schema.sql"
echo
echo "4️⃣  Start PHP server:"
echo "    $ cd public"
echo "    $ php -S localhost:8000"
echo
echo "5️⃣  Open browser:"
echo "    http://localhost:8000/login.php"
echo
echo "Demo credentials:"
echo "   Admin: admin@example.com / password123"
echo "   Staff: john@example.com / password123"
echo
echo "For detailed setup: See README.md or QUICKSTART.md"
echo
