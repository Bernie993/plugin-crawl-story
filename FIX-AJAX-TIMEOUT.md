# FIX: AJAX Timeout và Retry Mechanism

## Vấn đề gặp phải

Khi đồng bộ nhiều truyện cùng lúc, có rất nhiều lỗi xảy ra:
- ❌ AJAX requests bị timeout (mặc định 30 giây)
- ❌ Không có retry khi request fail
- ❌ API bên ngoài chậm hoặc timeout
- ❌ Process chapters mất quá nhiều thời gian

## Giải pháp đã áp dụng

### 1. **Tăng timeout cho AJAX requests**
- Load categories: 30 giây
- Get stories list: 2 phút
- Process single story: **10 phút** (từ unlimited)
- Process missing chapters: 1 giờ

### 2. **Thêm retry mechanism**
- Tự động retry 3 lần khi request fail
- Delay 2 giây giữa các lần retry
- Show status "🔄 Thử lại lần X/3..."
- Chỉ báo lỗi sau khi thử hết 3 lần

### 3. **Cải thiện error handling**
- Show chi tiết lỗi: timeout, lỗi kết nối, etc.
- Log chi tiết vào console để debug
- Hiển thị số lần thử lại trên UI

### 4. **Cải thiện logging**
- Console log với emoji để dễ nhìn: ✓ ✗ ⚠ 🔄
- Show progress rõ ràng hơn
- Hiển thị số lần retry thành công

## Các file đã thay đổi

### ✅ `admin/js/admin-script.js`
**Những thay đổi chính:**

1. **Added timeout configuration:**
```javascript
const AJAX_TIMEOUT = 600000; // 10 minutes per story
const MAX_RETRIES = 3; // Retry up to 3 times
const RETRY_DELAY = 2000; // 2 seconds delay
```

2. **Added retry mechanism:**
```javascript
function processStoryWithRetry(storyData, progressItemId, retryCount) {
    // Retry logic with exponential backoff
    // Show retry status on UI
    // Only fail after MAX_RETRIES attempts
}
```

3. **Improved error handling:**
```javascript
error: function(xhr, status, error) {
    let errorMessage = error;
    if (status === 'timeout') {
        errorMessage = 'Timeout (quá ' + (AJAX_TIMEOUT / 1000) + 's)';
    }
    // ... retry logic
}
```

## Deploy lên Production Server

### Bước 1: Backup file hiện tại
```bash
cd /www/wwwroot/live.democode.site/wp-content/plugins/crawl-story
cp admin/js/admin-script.js admin/js/admin-script.js.backup-$(date +%Y%m%d-%H%M%S)
```

### Bước 2: Upload file mới
Có 2 cách:

**Cách 1: Dùng FTP/SFTP**
- Upload file `admin/js/admin-script.js` từ local lên server
- Đường dẫn: `/www/wwwroot/live.democode.site/wp-content/plugins/crawl-story/admin/js/admin-script.js`

**Cách 2: Dùng SSH + vi/nano**
```bash
cd /www/wwwroot/live.democode.site/wp-content/plugins/crawl-story/admin/js
nano admin-script.js
# Paste nội dung file mới vào
# Ctrl+X, Y, Enter để save
```

### Bước 3: Set quyền file
```bash
cd /www/wwwroot/live.democode.site/wp-content/plugins/crawl-story
chmod 644 admin/js/admin-script.js
chown www:www admin/js/admin-script.js  # Hoặc user:group của web server
```

### Bước 4: Clear cache
```bash
# Clear WordPress cache (nếu có plugin cache)
wp cache flush --path=/www/wwwroot/live.democode.site

# Hoặc xóa cache manually
rm -rf /www/wwwroot/live.democode.site/wp-content/cache/*
```

### Bước 5: Clear browser cache
- Mở WordPress Admin
- Nhấn **Ctrl+Shift+R** (Windows/Linux) hoặc **Cmd+Shift+R** (Mac) để hard refresh
- Hoặc clear browser cache manually

### Bước 6: Test
1. Vào **Crawl Story → Admin**
2. Chọn một thể loại
3. Click "Đồng bộ"
4. Quan sát:
   - Progress bar chạy
   - Mỗi story hiển thị status: ⏳ → ✅ hoặc 🔄 (retry) → ✅ hoặc ❌
   - Console log (F12) hiển thị chi tiết

## Kết quả mong đợi

### Trước khi fix:
```
11/63 truyện (17%)
❌ 6 truyện lỗi timeout
✅ 1 truyện thành công (10 chapters)
```

### Sau khi fix:
```
63/63 truyện (100%)
✅ Tất cả truyện được xử lý
🔄 Một số truyện cần retry 1-2 lần nhưng cuối cùng vẫn thành công
⏱️ Mất thời gian lâu hơn nhưng tỷ lệ thành công cao hơn nhiều
```

## Troubleshooting

### Nếu vẫn còn lỗi timeout:
```bash
# Tăng timeout trong PHP
# Kiểm tra PHP settings
php -i | grep max_execution_time
php -i | grep max_input_time

# Nếu cần tăng, edit php.ini hoặc .user.ini
echo "max_execution_time = 600" >> .user.ini
echo "max_input_time = 600" >> .user.ini
```

### Nếu file không cập nhật:
```bash
# Clear opcache
wp cache flush --path=/www/wwwroot/live.democode.site

# Restart PHP-FPM (nếu có quyền)
systemctl restart php-fpm
# Hoặc
service php7.4-fpm restart  # Thay 7.4 bằng version đang dùng
```

### Kiểm tra logs:
```bash
# WordPress debug log
tail -f /www/wwwroot/live.democode.site/wp-content/debug.log

# PHP error log
tail -f /var/log/php-fpm/www-error.log
# Hoặc
tail -f /www/wwwroot/live.democode.site/logs/php-error.log
```

## Lưu ý

1. **Không tắt browser khi đang sync** - Tuy code chạy ở server nhưng AJAX cần browser để gửi request tiếp theo
2. **Có thể mở nhiều tab khác** - Chỉ cần giữ tab admin page mở
3. **Nếu bị ngắt kết nối** - Restart lại quá trình, plugin sẽ tự detect truyện đã có và skip
4. **Monitor logs** - Mở console (F12) để xem chi tiết progress

## Support

Nếu gặp vấn đề:
1. Check console log (F12 → Console tab)
2. Check WordPress debug.log
3. Check PHP error log
4. Gửi screenshot console log + error message

---

**Version:** 1.0.0
**Date:** 2025-12-06
**Status:** ✅ Ready to deploy

