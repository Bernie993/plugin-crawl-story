# Commands Reference - Single Story Template

## 📋 Tổng hợp commands để deploy template

### 1️⃣ Kiểm tra local (trước khi deploy)

```bash
# Vào thư mục project
cd /Users/quy.nguyen/Desktop/dualeotruyenpp.com

# Test template
php test-single-story.php

# Xem hướng dẫn deployment
./deploy-single-story.sh

# Xem content để copy
./show-template-content.sh
```

### 2️⃣ Deploy lên Production Server

#### 📝 Cách 1: Copy-Paste Content (RECOMMENDED)

```bash
# Trên máy LOCAL - Hiển thị content để copy
./show-template-content.sh

# Copy toàn bộ content hiển thị ra

# SSH vào production server
ssh quy@live.democode.site  # Thay username và domain

# Vào thư mục plugin (tìm đường dẫn chính xác)
cd /var/www/html/wp-content/plugins/dualeotruyenpp.com
# Hoặc
cd /home/username/public_html/wp-content/plugins/dualeotruyenpp.com

# Tạo file template (nếu chưa có thư mục templates thì tạo)
mkdir -p templates
nano templates/single-story.php

# Paste content đã copy vào
# Ctrl+O để save, Enter, Ctrl+X để exit

# Set permissions
chmod 644 templates/single-story.php

# Verify file
ls -la templates/single-story.php
cat templates/single-story.php | head -20  # Xem 20 dòng đầu
```

#### 🚀 Cách 2: SCP Upload

```bash
# Trên máy LOCAL
cd /Users/quy.nguyen/Desktop/dualeotruyenpp.com

# Upload file (thay username và đường dẫn)
scp templates/single-story.php quy@live.democode.site:/var/www/html/wp-content/plugins/dualeotruyenpp.com/templates/

# Sau đó SSH vào server để set permissions
ssh quy@live.democode.site
cd /var/www/html/wp-content/plugins/dualeotruyenpp.com
chmod 644 templates/single-story.php
```

### 3️⃣ Sau khi deploy (trên server)

```bash
# Kiểm tra file đã upload
ls -la templates/single-story.php
# Kỳ vọng: -rw-r--r-- 1 user user 16658 Dec 6 ... single-story.php

# Kiểm tra PHP syntax
php -l templates/single-story.php
# Kỳ vọng: No syntax errors detected

# Kiểm tra class-plugin.php có đăng ký template
grep -n "single-story.php" includes/class-plugin.php
# Kỳ vọng: Thấy references đến file này

# Flush rewrite rules (nếu có WP-CLI)
wp rewrite flush --path=/var/www/html

# Hoặc không có WP-CLI thì:
# Vào WordPress Admin > Settings > Permalinks > Click "Save Changes"

# Clear cache (nếu có)
wp cache flush --path=/var/www/html
# Hoặc clear cache qua plugin
```

### 4️⃣ Testing trên Production

```bash
# Test bằng cURL
curl -I https://live.democode.site/story/test-slug/
# Kỳ vọng: HTTP/1.1 200 OK

# Xem full HTML
curl https://live.democode.site/story/test-slug/ | head -100

# Check for specific elements
curl https://live.democode.site/story/test-slug/ | grep "single-story-container"
curl https://live.democode.site/story/test-slug/ | grep "story-thumbnail"
curl https://live.democode.site/story/test-slug/ | grep "chapter-list"
```

### 5️⃣ Troubleshooting Commands

#### ❌ Nếu template không hiển thị

```bash
# 1. Kiểm tra file tồn tại
ls -la templates/single-story.php

# 2. Kiểm tra permissions
stat templates/single-story.php

# 3. Fix permissions nếu sai
chmod 644 templates/single-story.php
chown www-data:www-data templates/single-story.php  # hoặc user:user

# 4. Kiểm tra PHP errors
tail -f /var/www/html/wp-content/debug.log

# 5. Kiểm tra web server errors
tail -f /var/log/nginx/error.log   # Nginx
tail -f /var/log/apache2/error.log # Apache

# 6. Test PHP syntax
php -l templates/single-story.php

# 7. Kiểm tra WordPress có thấy file không
find /var/www/html/wp-content/plugins/dualeotruyenpp.com -name "single-story.php"
```

#### 🐛 Enable Debug Mode

```bash
# Edit wp-config.php
nano /var/www/html/wp-config.php

# Thêm hoặc sửa dòng:
define('WP_DEBUG', true);
define('WP_DEBUG_LOG', true);
define('WP_DEBUG_DISPLAY', false);
define('SCRIPT_DEBUG', true);

# Save và kiểm tra lại
tail -f /var/www/html/wp-content/debug.log
```

#### 📊 Check Database

```bash
# Login MySQL/MariaDB
mysql -u username -p database_name

# Kiểm tra stories tồn tại
SELECT ID, post_title, post_type FROM wp_posts WHERE post_type = 'story' LIMIT 10;

# Kiểm tra metadata
SELECT * FROM wp_postmeta WHERE post_id = [STORY_ID] AND meta_key LIKE '_story_%';

# Check chapters
SELECT * FROM wp_postmeta WHERE post_id = [STORY_ID] AND meta_key = '_story_chapters';

# Exit MySQL
exit;
```

### 6️⃣ Monitoring Commands

```bash
# Watch error logs real-time
tail -f /var/www/html/wp-content/debug.log

# Watch web server logs
tail -f /var/log/nginx/access.log
tail -f /var/log/nginx/error.log

# Check PHP-FPM logs (if using)
tail -f /var/log/php7.4-fpm.log  # Adjust PHP version

# Monitor disk space
df -h

# Check file exists in real-time
watch -n 1 'ls -la templates/single-story.php'
```

### 7️⃣ Cache Clearing Commands

```bash
# WordPress Object Cache
wp cache flush --path=/var/www/html

# Opcache (PHP)
php -r "opcache_reset();"

# Nginx cache (if configured)
sudo rm -rf /var/cache/nginx/*
sudo systemctl restart nginx

# Apache cache
sudo a2enmod expires
sudo systemctl restart apache2

# Redis cache (if used)
redis-cli FLUSHALL

# Browser cache
# Ctrl + Shift + R trong browser
```

### 8️⃣ Performance Check

```bash
# Check page load time
time curl https://live.democode.site/story/test-slug/ > /dev/null

# Check file size
du -h templates/single-story.php

# Count lines
wc -l templates/single-story.php

# Check with Lighthouse (if installed)
lighthouse https://live.democode.site/story/test-slug/ --output json
```

### 9️⃣ Rollback Commands (nếu có vấn đề)

```bash
# Backup file hiện tại
cp templates/single-story.php templates/single-story.php.backup

# Restore from backup
cp templates/single-story.php.backup templates/single-story.php

# Xóa file (để WordPress dùng default)
rm templates/single-story.php

# Restore từ version control (nếu có git)
git checkout templates/single-story.php
```

### 🔟 Quick Test Checklist

```bash
# Run all checks in one go
echo "=== File Check ===" && \
ls -la templates/single-story.php && \
echo -e "\n=== PHP Syntax ===" && \
php -l templates/single-story.php && \
echo -e "\n=== Integration ===" && \
grep -n "single-story.php" includes/class-plugin.php && \
echo -e "\n=== Permissions ===" && \
stat templates/single-story.php && \
echo -e "\n=== All checks passed! ==="
```

## 📝 Command Summary Table

| Task | Command |
|------|---------|
| **Test local** | `php test-single-story.php` |
| **Show content** | `./show-template-content.sh` |
| **Deploy guide** | `./deploy-single-story.sh` |
| **Upload via SCP** | `scp templates/single-story.php user@server:/path/` |
| **SSH to server** | `ssh user@live.democode.site` |
| **Create file** | `nano templates/single-story.php` |
| **Set permissions** | `chmod 644 templates/single-story.php` |
| **Check syntax** | `php -l templates/single-story.php` |
| **Flush rewrite** | `wp rewrite flush --path=/path` |
| **Clear cache** | `wp cache flush --path=/path` |
| **View logs** | `tail -f wp-content/debug.log` |
| **Test with curl** | `curl https://site.com/story/slug/` |

## 🎯 One-Liner Quick Deploy

```bash
# Assuming you're in project directory and have SSH access
./show-template-content.sh && echo "==> Copy content above, then SSH and paste into nano templates/single-story.php"
```

## ✅ Success Verification

```bash
# Run this on server after deploy
echo "File exists:" && ls -la templates/single-story.php && \
echo -e "\nPHP syntax OK:" && php -l templates/single-story.php && \
echo -e "\nPermissions OK:" && stat -c "%a" templates/single-story.php && \
echo -e "\n✅ All checks passed! Template is ready."
```

---

**Lưu ý quan trọng:**
- Thay thế `quy@live.democode.site` bằng user và domain thực tế
- Thay đổi đường dẫn `/var/www/html` nếu WordPress ở vị trí khác
- Backup file cũ trước khi deploy
- Test trên một story trước khi áp dụng toàn bộ

**Documentation:**
- `SINGLE-STORY-IMPLEMENTATION.md` - Full implementation guide
- `DEPLOY-SINGLE-STORY.md` - Detailed deployment guide
- `QUICK-REFERENCE-SINGLE-STORY.md` - Quick reference

**Scripts:**
- `test-single-story.php` - Test template locally
- `deploy-single-story.sh` - Show deployment instructions
- `show-template-content.sh` - Display content for copy-paste

