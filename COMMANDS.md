# Commands để Deploy Plugin lên live.democode.site

## 📦 Bước 1: Tạo file ZIP trên máy local

```bash
cd /Users/quy.nguyen/Desktop/BL555
zip -r plugin-crawl-story.zip plugin-crawl-story/ -x "*.git*" -x "*.DS_Store"
```

**Kết quả:** File `plugin-crawl-story.zip` được tạo tại `/Users/quy.nguyen/Desktop/BL555/`

---

## 🚀 Bước 2: Upload lên server (Chọn 1 trong 3 cách)

### Cách 1: Upload qua WordPress Admin (Khuyến nghị ⭐)

**Bạn không cần chạy command, chỉ cần:**

1. Mở trình duyệt, truy cập: `https://live.democode.site/wp-admin`
2. Login vào WordPress Admin
3. Vào: **Plugins** → **Add New** → **Upload Plugin**
4. Click **"Choose File"** → Chọn file `plugin-crawl-story.zip`
5. Click **"Install Now"**
6. Sau khi cài xong, click **"Activate Plugin"**

✅ **Xong! Không cần SSH hay FTP.**

---

### Cách 2: Upload qua SCP (Nếu có SSH access)

**Chạy trên máy local (Terminal):**

```bash
# Upload file ZIP lên server
scp /Users/quy.nguyen/Desktop/BL555/plugin-crawl-story.zip username@live.democode.site:/tmp/
```

**Sau đó SSH vào server và chạy:**

```bash
# SSH vào server
ssh username@live.democode.site

# Di chuyển đến thư mục plugins
cd /path/to/wordpress/wp-content/plugins/

# Giải nén plugin
unzip /tmp/plugin-crawl-story.zip

# Xóa file ZIP tạm
rm /tmp/plugin-crawl-story.zip

# Cấp quyền
chown -R www-data:www-data plugin-crawl-story/
chmod -R 755 plugin-crawl-story/

# Kích hoạt plugin (nếu có WP-CLI)
wp plugin activate plugin-crawl-story
```

---

### Cách 3: Upload qua FTP (Nếu không có SSH)

**Sử dụng FileZilla hoặc FTP client:**

1. Kết nối FTP đến `live.democode.site`
2. Điều hướng đến: `/wp-content/plugins/`
3. Upload thư mục `plugin-crawl-story` (đã giải nén) vào đây
4. Vào WordPress Admin → Plugins → Activate "Crawl Story Plugin"

---

## ✅ Bước 3: Kiểm tra sau khi cài đặt

### Kiểm tra qua WordPress Admin:

1. Vào: `https://live.democode.site/wp-admin`
2. Kiểm tra xem có menu **"Crawl Story"** không
3. Kiểm tra xem có menu **"Stories"** không

### Kiểm tra qua SSH (Optional):

```bash
# SSH vào server
ssh username@live.democode.site

# Kiểm tra plugin đã được cài đúng chưa
ls -la /path/to/wordpress/wp-content/plugins/plugin-crawl-story/

# Kiểm tra plugin có active không (nếu có WP-CLI)
wp plugin list | grep crawl

# Kiểm tra quyền thư mục uploads
ls -la /path/to/wordpress/wp-content/ | grep uploads

# Nếu thư mục uploads chưa có quyền đúng, cấp quyền:
chmod 755 /path/to/wordpress/wp-content/uploads/
chown -R www-data:www-data /path/to/wordpress/wp-content/uploads/
```

---

## 🧪 Bước 4: Test plugin

### Test qua WordPress Admin:

1. Click vào menu **"Crawl Story"**
2. Đợi danh sách thể loại load (5-10 giây)
3. Chọn thể loại: **"Cooking"** (thể loại nhỏ để test)
4. Click **"Đồng bộ"**
5. Đợi kết quả (1-2 phút)
6. Kiểm tra kết quả:
   - Số truyện đã crawl
   - Vào **Stories** → **All Stories** để xem truyện mới
   - Vào **Stories** → **Story Categories** để xem chuyên mục mới

### Test API từ server (Optional):

```bash
# SSH vào server
ssh username@live.democode.site

# Test API có hoạt động không
curl -I https://otruyenapi.com/v1/api/the-loai

# Kết quả mong đợi: HTTP/2 200
```

---

## 🔧 Troubleshooting Commands

### Nếu gặp lỗi "Cannot load categories":

```bash
# Kiểm tra allow_url_fopen
ssh username@live.democode.site
php -i | grep allow_url_fopen

# Kết quả phải là: allow_url_fopen => On => On
# Nếu Off, edit php.ini và bật lên
```

### Nếu gặp lỗi "Cannot download images":

```bash
# Kiểm tra và cấp quyền thư mục uploads
ssh username@live.democode.site
cd /path/to/wordpress/wp-content/

# Cấp quyền
chmod 755 uploads/
chown -R www-data:www-data uploads/

# Tạo thư mục crawl-stories
mkdir -p uploads/crawl-stories
chmod 755 uploads/crawl-stories
chown www-data:www-data uploads/crawl-stories
```

### Nếu gặp lỗi "Maximum execution time":

```bash
# Tăng timeout trong php.ini
ssh username@live.democode.site
sudo nano /etc/php/7.4/fpm/php.ini

# Tìm và sửa:
# max_execution_time = 300

# Restart PHP-FPM
sudo service php7.4-fpm restart
```

### Nếu gặp lỗi "Memory exhausted":

**Edit file wp-config.php trên server:**

```bash
ssh username@live.democode.site
nano /path/to/wordpress/wp-config.php

# Thêm trước dòng "/* That's all, stop editing! */"
# define('WP_MEMORY_LIMIT', '256M');
# define('WP_MAX_MEMORY_LIMIT', '512M');

# Save và thoát (Ctrl+X, Y, Enter)
```

---

## 📊 Commands hữu ích

### Xem danh sách Stories đã crawl:

```bash
ssh username@live.democode.site
wp post list --post_type=story --format=table
```

### Xem danh sách Categories:

```bash
wp term list category-story --format=table
```

### Đếm số lượng Stories:

```bash
wp post list --post_type=story --format=count
```

### Xem thông tin plugin:

```bash
wp plugin get plugin-crawl-story
```

### Vô hiệu hóa plugin (nếu cần):

```bash
wp plugin deactivate plugin-crawl-story
```

### Kích hoạt lại plugin:

```bash
wp plugin activate plugin-crawl-story
```

### Xem logs lỗi:

```bash
# PHP-FPM log
tail -f /var/log/php7.4-fpm.log

# WordPress debug log (nếu đã bật WP_DEBUG)
tail -f /path/to/wordpress/wp-content/debug.log

# Nginx error log
tail -f /var/log/nginx/error.log
```

---

## 🗑️ Uninstall Commands (Nếu cần xóa plugin)

```bash
# SSH vào server
ssh username@live.democode.site

# Vô hiệu hóa plugin
wp plugin deactivate plugin-crawl-story

# Xóa plugin
wp plugin delete plugin-crawl-story

# Xóa tất cả Stories (nếu muốn reset)
wp post delete $(wp post list --post_type=story --format=ids) --force

# Xóa tất cả Story Categories
wp term list category-story --field=term_id | xargs -I {} wp term delete category-story {}
```

---

## 📋 Quick Start Checklist

Copy và paste từng lệnh theo thứ tự:

```bash
# === TRÊN MÁY LOCAL ===
cd /Users/quy.nguyen/Desktop/BL555
zip -r plugin-crawl-story.zip plugin-crawl-story/ -x "*.git*" -x "*.DS_Store"

# === SAU ĐÓ ===
# Option 1: Upload qua WordPress Admin (Dễ nhất)
#   → Vào https://live.democode.site/wp-admin
#   → Plugins → Add New → Upload Plugin
#   → Chọn file plugin-crawl-story.zip
#   → Install Now → Activate

# Option 2: Upload qua SCP + SSH
scp /Users/quy.nguyen/Desktop/BL555/plugin-crawl-story.zip username@live.democode.site:/tmp/
ssh username@live.democode.site

cd /path/to/wordpress/wp-content/plugins/
unzip /tmp/plugin-crawl-story.zip
rm /tmp/plugin-crawl-story.zip
chown -R www-data:www-data plugin-crawl-story/
chmod -R 755 plugin-crawl-story/
wp plugin activate plugin-crawl-story

# === KIỂM TRA ===
wp plugin list | grep crawl
wp post-type list | grep story
wp taxonomy list | grep category-story

# === TEST ===
# Vào https://live.democode.site/wp-admin
# Click menu "Crawl Story"
# Chọn thể loại "Cooking" → Đồng bộ
# Đợi và kiểm tra kết quả
```

---

## 🎯 Lưu ý quan trọng

1. **Khuyến nghị dùng Cách 1** (Upload qua WordPress Admin) - đơn giản nhất
2. **Backup trước khi deploy:**
   ```bash
   ssh username@live.democode.site
   wp db export backup-$(date +%Y%m%d).sql
   ```
3. **Test với thể loại nhỏ trước** (Cooking, One shot) rồi mới crawl thể loại lớn (Action, Romance)
4. **Monitor resource usage** khi crawl nhiều truyện
5. **Không crawl quá nhiều thể loại cùng lúc** để tránh timeout

---

**Nếu gặp bất kỳ lỗi nào, gửi cho tôi nội dung trong:**
- `/wp-content/debug.log`
- Browser console (F12 → Console tab)
- PHP error log

**Chúc bạn deploy thành công! 🎉**

