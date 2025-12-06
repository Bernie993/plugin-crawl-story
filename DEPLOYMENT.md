# Hướng dẫn Deploy Plugin lên Production Server

## Dành cho: live.democode.site

---

## Bước 1: Chuẩn bị file trên máy local

Đảm bảo bạn có đầy đủ các file sau trong thư mục `plugin-crawl-story`:

```
plugin-crawl-story/
├── plugin-crawl-story.php
├── README.md
├── DEPLOYMENT.md
├── .gitignore
├── includes/
│   ├── class-activator.php
│   ├── class-deactivator.php
│   ├── class-plugin.php
│   ├── class-post-type.php
│   ├── class-api-handler.php
│   ├── class-image-downloader.php
│   └── class-crawler.php
└── admin/
    ├── class-admin-page.php
    ├── css/
    │   └── admin-style.css
    ├── js/
    │   └── admin-script.js
    └── views/
        └── admin-page.php
```

---

## Bước 2: Đóng gói plugin

### Cách 1: Tạo file ZIP (Khuyến nghị)

Chạy lệnh sau trên máy local:

```bash
cd /Users/quy.nguyen/Desktop/BL555
zip -r plugin-crawl-story.zip plugin-crawl-story/ -x "*.git*" -x "*.DS_Store" -x "*node_modules*"
```

File `plugin-crawl-story.zip` sẽ được tạo ra.

### Cách 2: Sử dụng Git (Nếu có)

```bash
cd /Users/quy.nguyen/Desktop/BL555/plugin-crawl-story
git init
git add .
git commit -m "Initial commit"
```

---

## Bước 3: Upload lên server

### Phương án A: Upload qua WordPress Admin (Dễ nhất)

1. **Đăng nhập WordPress Admin** tại `https://live.democode.site/wp-admin`

2. **Vào Plugins → Add New → Upload Plugin**

3. **Chọn file** `plugin-crawl-story.zip`

4. **Click "Install Now"**

5. **Click "Activate Plugin"**

✅ **Xong!** Plugin đã được cài đặt và kích hoạt.

---

### Phương án B: Upload qua FTP/SFTP

1. **Kết nối FTP/SFTP** đến server `live.democode.site`

2. **Điều hướng đến thư mục plugins:**
   ```
   /path/to/wordpress/wp-content/plugins/
   ```

3. **Upload thư mục** `plugin-crawl-story` vào đây

4. **Đảm bảo cấu trúc như sau:**
   ```
   wp-content/plugins/plugin-crawl-story/
   └── (tất cả files của plugin)
   ```

5. **Đăng nhập WordPress Admin**

6. **Vào Plugins → Installed Plugins**

7. **Tìm "Crawl Story Plugin" và click "Activate"**

---

### Phương án C: Upload qua SSH (Cho advanced users)

```bash
# 1. SSH vào server
ssh username@live.democode.site

# 2. Điều hướng đến thư mục plugins
cd /path/to/wordpress/wp-content/plugins/

# 3. Upload file ZIP (từ máy local)
# Trên máy local, chạy:
scp plugin-crawl-story.zip username@live.democode.site:/path/to/wordpress/wp-content/plugins/

# 4. Trở lại SSH, giải nén
cd /path/to/wordpress/wp-content/plugins/
unzip plugin-crawl-story.zip

# 5. Kiểm tra quyền
ls -la plugin-crawl-story/

# 6. Nếu cần, cấp quyền phù hợp
chown -R www-data:www-data plugin-crawl-story/
chmod -R 755 plugin-crawl-story/

# 7. Kích hoạt plugin qua WP-CLI (nếu có)
wp plugin activate plugin-crawl-story

# Hoặc kích hoạt qua WordPress Admin
```

---

## Bước 4: Kiểm tra sau khi cài đặt

### 4.1. Kiểm tra menu admin

1. Đăng nhập WordPress Admin
2. Kiểm tra xem có menu **"Crawl Story"** xuất hiện không
3. Kiểm tra xem có menu **"Stories"** xuất hiện không

### 4.2. Kiểm tra Post Type và Taxonomy

Chạy lệnh SQL hoặc kiểm tra qua WP-CLI:

```bash
# Kiểm tra post type
wp post-type list

# Kiểm tra taxonomy
wp taxonomy list
```

Hoặc kiểm tra trực tiếp:
- Vào **Stories** → **All Stories**
- Vào **Stories** → **Story Categories**

### 4.3. Kiểm tra quyền thư mục uploads

```bash
# SSH vào server
cd /path/to/wordpress/wp-content/

# Kiểm tra quyền
ls -la | grep uploads

# Nếu chưa đúng, cấp quyền:
chmod 755 uploads/
chown -R www-data:www-data uploads/

# Kiểm tra thư mục crawl-stories
ls -la uploads/ | grep crawl-stories
```

---

## Bước 5: Sử dụng plugin

### 5.1. Vào trang Crawl Story

1. Click vào menu **"Crawl Story"**
2. Đợi danh sách thể loại load (vài giây)

### 5.2. Chọn thể loại và đồng bộ

1. Chọn một thể loại từ dropdown (ví dụ: "Action")
2. Click nút **"Đồng bộ"**
3. Confirm trong dialog
4. Đợi quá trình crawl hoàn tất (có thể mất 1-5 phút tùy số lượng truyện)

### 5.3. Xem kết quả

Sau khi hoàn tất, bạn sẽ thấy:
- **Thống kê:** Tổng số truyện, số tạo mới, số bỏ qua, số lỗi
- **Truyện mới** trong **Stories → All Stories**
- **Chuyên mục mới** trong **Stories → Story Categories**

---

## Troubleshooting

### Lỗi: "Plugin không hiển thị"

**Nguyên nhân:** File structure không đúng

**Giải pháp:**
```bash
# Kiểm tra file chính
ls -la /path/to/wp-content/plugins/plugin-crawl-story/plugin-crawl-story.php

# File này PHẢI tồn tại và có header plugin
head -20 /path/to/wp-content/plugins/plugin-crawl-story/plugin-crawl-story.php
```

### Lỗi: "Cannot load categories"

**Nguyên nhân:** Server không thể kết nối API hoặc firewall chặn

**Giải pháp:**
```bash
# Test API từ server
curl -I https://otruyenapi.com/v1/api/the-loai

# Nếu không được, kiểm tra firewall
# Kiểm tra allow_url_fopen
php -i | grep allow_url_fopen
```

### Lỗi: "Cannot download images"

**Nguyên nhân:** Không có quyền ghi vào thư mục uploads

**Giải pháp:**
```bash
# Cấp quyền cho thư mục uploads
chmod 755 /path/to/wp-content/uploads
chown -R www-data:www-data /path/to/wp-content/uploads

# Tạo thư mục crawl-stories nếu chưa có
mkdir -p /path/to/wp-content/uploads/crawl-stories
chmod 755 /path/to/wp-content/uploads/crawl-stories
chown www-data:www-data /path/to/wp-content/uploads/crawl-stories
```

### Lỗi: "Maximum execution time exceeded"

**Nguyên nhân:** Timeout khi crawl nhiều truyện

**Giải pháp 1 - Tăng timeout trong PHP:**
```bash
# Edit php.ini
sudo nano /etc/php/7.4/fpm/php.ini

# Tìm và sửa:
max_execution_time = 300

# Restart PHP-FPM
sudo service php7.4-fpm restart
```

**Giải pháp 2 - Crawl từng thể loại nhỏ:**
- Chọn thể loại có ít truyện trước (như "Cooking", "One shot")
- Tránh crawl các thể loại lớn như "Action", "Romance" lúc đầu

### Lỗi: "Allowed memory size exhausted"

**Nguyên nhân:** Hết memory khi xử lý nhiều hình ảnh

**Giải pháp:**
```php
// Edit wp-config.php
define('WP_MEMORY_LIMIT', '256M');
define('WP_MAX_MEMORY_LIMIT', '512M');
```

---

## Commands hữu ích trên Production

### Kiểm tra plugin status
```bash
wp plugin list | grep crawl
```

### Kích hoạt plugin
```bash
wp plugin activate plugin-crawl-story
```

### Vô hiệu hóa plugin
```bash
wp plugin deactivate plugin-crawl-story
```

### Xóa plugin (cẩn thận!)
```bash
wp plugin delete plugin-crawl-story
```

### Xem danh sách Stories
```bash
wp post list --post_type=story
```

### Xem danh sách Categories
```bash
wp term list category-story
```

### Xóa tất cả Stories (reset - cẩn thận!)
```bash
wp post delete $(wp post list --post_type=story --format=ids) --force
```

### Kiểm tra logs lỗi
```bash
# PHP error log
tail -f /var/log/php7.4-fpm.log

# WordPress debug log (nếu bật WP_DEBUG)
tail -f /path/to/wp-content/debug.log

# Apache/Nginx error log
tail -f /var/log/nginx/error.log
# hoặc
tail -f /var/log/apache2/error.log
```

---

## Bật Debug Mode (Khi gặp lỗi)

Edit file `wp-config.php`:

```php
// Bật debug
define('WP_DEBUG', true);
define('WP_DEBUG_LOG', true);
define('WP_DEBUG_DISPLAY', false);
@ini_set('display_errors', 0);

// Script debug
define('SCRIPT_DEBUG', true);
```

Sau đó kiểm tra log tại:
```
/path/to/wp-content/debug.log
```

---

## Backup trước khi deploy

### Backup database
```bash
wp db export backup-before-crawl-plugin.sql
```

### Backup files
```bash
cd /path/to/wordpress
tar -czf backup-before-crawl-plugin.tar.gz wp-content/
```

---

## Liên hệ hỗ trợ

Nếu gặp vấn đề không giải quyết được:

1. Kiểm tra `/wp-content/debug.log`
2. Kiểm tra PHP error log
3. Kiểm tra browser console (F12)
4. Gửi thông tin lỗi để được hỗ trợ

---

## Checklist Deploy

- [ ] Backup database
- [ ] Backup files
- [ ] Upload plugin
- [ ] Kích hoạt plugin
- [ ] Kiểm tra menu Crawl Story xuất hiện
- [ ] Kiểm tra menu Stories xuất hiện
- [ ] Test crawl 1 thể loại nhỏ
- [ ] Kiểm tra hình ảnh được download về
- [ ] Kiểm tra post được tạo thành công
- [ ] Kiểm tra taxonomy được tạo thành công

---

**Chúc bạn deploy thành công! 🚀**

