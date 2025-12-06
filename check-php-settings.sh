#!/bin/bash

# =======================================================================
# CHECK PHP SETTINGS - Kiểm tra cấu hình PHP
# =======================================================================

echo "=========================================="
echo "   KIỂM TRA CẤU HÌNH PHP"
echo "=========================================="
echo ""

# Get PHP version
PHP_VERSION=$(php -v | head -n 1)
echo "PHP Version: $PHP_VERSION"
echo ""

# Check max_execution_time
echo "1. Kiểm tra max_execution_time..."
MAX_EXEC=$(php -r "echo ini_get('max_execution_time');")
echo "   Current: ${MAX_EXEC} seconds"
if [ "$MAX_EXEC" -lt "7200" ] && [ "$MAX_EXEC" != "0" ]; then
    echo "   ⚠️  WARNING: Quá thấp! Cần ít nhất 7200 seconds (2 hours)"
    echo "   → Cần update php.ini hoặc php-fpm config"
else
    echo "   ✓ OK"
fi
echo ""

# Check memory_limit
echo "2. Kiểm tra memory_limit..."
MEMORY_LIMIT=$(php -r "echo ini_get('memory_limit');")
echo "   Current: $MEMORY_LIMIT"
echo ""

# Check post_max_size
echo "3. Kiểm tra post_max_size..."
POST_MAX=$(php -r "echo ini_get('post_max_size');")
echo "   Current: $POST_MAX"
echo ""

# Check upload_max_filesize
echo "4. Kiểm tra upload_max_filesize..."
UPLOAD_MAX=$(php -r "echo ini_get('upload_max_filesize');")
echo "   Current: $UPLOAD_MAX"
echo ""

# Find php.ini location
echo "5. Vị trí file php.ini..."
PHP_INI=$(php -r "echo php_ini_loaded_file();")
if [ -n "$PHP_INI" ]; then
    echo "   $PHP_INI"
else
    echo "   ⚠️  Không tìm thấy php.ini!"
fi
echo ""

# Find php-fpm config location
echo "6. Vị trí php-fpm config..."
if [ -f "/etc/php-fpm.d/www.conf" ]; then
    echo "   /etc/php-fpm.d/www.conf"
elif [ -f "/etc/php/7.4/fpm/pool.d/www.conf" ]; then
    echo "   /etc/php/7.4/fpm/pool.d/www.conf"
elif [ -f "/etc/php/8.0/fpm/pool.d/www.conf" ]; then
    echo "   /etc/php/8.0/fpm/pool.d/www.conf"
elif [ -f "/etc/php/8.1/fpm/pool.d/www.conf" ]; then
    echo "   /etc/php/8.1/fpm/pool.d/www.conf"
elif [ -f "/etc/php/8.2/fpm/pool.d/www.conf" ]; then
    echo "   /etc/php/8.2/fpm/pool.d/www.conf"
else
    echo "   ⚠️  Không tìm thấy php-fpm config!"
fi
echo ""

echo "=========================================="
echo "   KHUYẾN NGHỊ"
echo "=========================================="
echo ""
echo "Để crawl stories với nhiều chapters, cần:"
echo ""
echo "1. max_execution_time = 7200  (2 hours)"
echo "2. memory_limit = 512M"
echo "3. post_max_size = 100M"
echo "4. upload_max_filesize = 100M"
echo ""
echo "Cách update:"
echo "1. Sửa file php.ini:"
echo "   vi $PHP_INI"
echo ""
echo "2. Thêm/sửa các dòng:"
echo "   max_execution_time = 7200"
echo "   memory_limit = 512M"
echo "   post_max_size = 100M"
echo "   upload_max_filesize = 100M"
echo ""
echo "3. Restart PHP-FPM:"
echo "   systemctl restart php-fpm"
echo ""
echo "=========================================="

