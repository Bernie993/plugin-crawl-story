# HƯỚNG DẪN KIỂM TRA FEATURED IMAGE - KHÔNG CẦN WP-CLI

## 📋 VẤN ĐỀ
Featured image không được lưu khi crawl truyện.

## ✅ ĐÃ SỬA
Code đã được cải thiện với logging chi tiết để debug.

## 🚀 CÁC BƯỚC THỰC HIỆN

### BƯỚC 1: Upload code lên server

**Trên máy local (nếu dùng Git):**
```bash
cd /Users/quy.nguyen/Desktop/dualeotruyenpp.com
git add .
git commit -m "Fix featured image with detailed logging"
git push
```

**Trên server:**
```bash
cd /www/wwwroot/dualeotruyenpp.com/wp-content/plugins/plugin-crawl-story
git pull
```

**Hoặc upload manual** các file sau qua FTP/SFTP:
- `includes/class-crawler.php`
- `includes/class-image-downloader.php`  
- `test-featured-image-web.php` (file mới)

### BƯỚC 2: Chạy test qua browser

Truy cập URL sau trong browser:
```
https://dualeotruyenpp.com/wp-content/plugins/plugin-crawl-story/test-featured-image-web.php
```

**Trang test sẽ kiểm tra:**
- ✓ Classes có tồn tại không
- ✓ Post type có support thumbnail không
- ✓ Upload directory có writable không
- ✓ Danh sách stories hiện tại (có/không có featured image)
- ✓ Test download 1 image thử
- ✓ Debug logging có enable không

### BƯỚC 3: Xem kết quả test

Chụp lại screenshot của trang test hoặc copy toàn bộ nội dung và gửi cho tôi.

**Nếu thấy lỗi gì**, sửa theo hướng dẫn trên trang.

### BƯỚC 4: Crawl 1 truyện để test thực tế

1. Vào WordPress Admin: `https://dualeotruyenpp.com/wp-admin`
2. Vào menu plugin crawl (Crawl Story hoặc tên menu bạn đặt)
3. Chọn crawl 1 truyện mới (hoặc re-crawl truyện cũ)
4. Sau khi crawl xong, vào: **Posts > Stories > All Stories**
5. Mở story vừa crawl
6. Xem sidebar bên phải có **Featured Image** không

### BƯỚC 5: Xem logs chi tiết

#### Option A: Xem qua file manager/FTP
1. Mở file: `wp-content/debug.log`
2. Tìm các dòng có: `📸`, `featured`, `✓`, `❌`
3. Copy các dòng liên quan gửi cho tôi

#### Option B: Xem qua SSH (nếu có access)
```bash
cd /www/wwwroot/dualeotruyenpp.com
tail -100 wp-content/debug.log | grep -E "featured|📸|✓|❌"
```

#### Option C: Xem qua PHP script
Tạo file `view-logs.php` trong thư mục plugin:

```php
<?php
require_once('../../../wp-load.php');
if (!current_user_can('manage_options')) die('No access');

$log_file = WP_CONTENT_DIR . '/debug.log';
if (file_exists($log_file)) {
    $lines = file($log_file);
    $filtered = array_filter($lines, function($line) {
        return strpos($line, 'featured') !== false 
            || strpos($line, '📸') !== false
            || strpos($line, 'thumb_url') !== false;
    });
    echo '<pre>';
    echo htmlspecialchars(implode('', array_slice($filtered, -50)));
    echo '</pre>';
} else {
    echo 'debug.log not found';
}
```

Sau đó truy cập: `https://dualeotruyenpp.com/wp-content/plugins/plugin-crawl-story/view-logs.php`

## 🔍 LOGS MONG ĐỢI

### Nếu thành công:
```
📸 Downloading featured image for story #123: https://img.otruyenapi.com/...
set_featured_image() called for post #123 with URL: https://...
✓ Image downloaded successfully, attachment ID: 456
✓ set_post_thumbnail() succeeded for post #123
✓ Verified: Featured image is set correctly
✓ Featured image set successfully: attachment #456
```

### Nếu có lỗi:

**Lỗi 1: Không có thumb_url**
```
⚠️ No thumb_url found in story detail for story #123
```
→ API không trả về thumb_url, cần check API response

**Lỗi 2: Download thất bại**
```
❌ Failed to download featured image: [error message]
```
→ Vấn đề network, SSL, firewall, hoặc permissions

**Lỗi 3: Set thumbnail thất bại**
```
✓ Image downloaded successfully, attachment ID: 456
❌ set_post_thumbnail() returned false
```
→ Post type không support thumbnail (nhưng đã check rồi nên không nên xảy ra)

## 🔧 SỬA LỖI THƯỜNG GẶP

### Lỗi: Upload directory không writable
```bash
cd /www/wwwroot/dualeotruyenpp.com
chmod 755 -R wp-content/uploads
chown www-data:www-data -R wp-content/uploads
# Hoặc
chown nginx:nginx -R wp-content/uploads
```

### Lỗi: Debug log không có
Thêm vào `wp-config.php` (trước dòng `/* That's all, stop editing! */`):
```php
define('WP_DEBUG', true);
define('WP_DEBUG_LOG', true);
define('WP_DEBUG_DISPLAY', false);
@ini_set('display_errors', 0);
```

### Lỗi: Không download được image external
Test thử:
```bash
curl -I https://img.otruyenapi.com/uploads/comics/dinh-menh-nham-thumb.jpg
```

Nếu bị chặn, có thể cần:
- Whitelist domain trong firewall
- Fix SSL certificates
- Check PHP `allow_url_fopen` setting

## 📤 GỬI KẾT QUẢ VỀ

Sau khi test xong, gửi cho tôi:

1. **Screenshot trang test** (`test-featured-image-web.php`)
2. **Logs liên quan featured image** (copy từ debug.log hoặc qua view-logs.php)
3. **Screenshot** một story edit page showing featured image sidebar
4. **Hoặc confirm**: Featured image có hiển thị không (YES/NO)

## 🎯 QUICK CHECK

Sau khi crawl 1 truyện, check nhanh bằng cách:

1. Vào **Posts > Stories** 
2. Trong list view, xem cột thumbnail có ảnh không
3. Hoặc click edit story, xem sidebar bên phải

**Nếu có ảnh** → ✅ SOLVED!

**Nếu không có ảnh** → Gửi logs cho tôi để debug tiếp

---

## 📝 ALTERNATIVE: Test bằng PHP trực tiếp

Nếu muốn test crawl 1 truyện cụ thể, tạo file `test-crawl-single.php`:

```php
<?php
require_once('../../../wp-load.php');
if (!current_user_can('manage_options')) die('No access');

require_once('includes/class-api-handler.php');
require_once('includes/class-image-downloader.php');
require_once('includes/class-crawler.php');

// Test crawl
$crawler = new Crawl_Story_Crawler();
$result = $crawler->process_single_story(
    array('slug' => 'dinh-menh-nham'), // Thay slug của truyện muốn test
    1  // term_id
);

echo '<pre>';
print_r($result);
echo '</pre>';

// Check featured image
if ($result['success']) {
    $stories = get_posts(array(
        'name' => 'dinh-menh-nham',
        'post_type' => 'story',
        'posts_per_page' => 1
    ));
    
    if (!empty($stories)) {
        $story = $stories[0];
        $thumb_id = get_post_thumbnail_id($story->ID);
        
        echo '<hr>';
        echo '<h2>Featured Image Check:</h2>';
        if ($thumb_id) {
            echo '<p style="color:green;">✓ Featured image exists!</p>';
            echo '<p>URL: ' . wp_get_attachment_url($thumb_id) . '</p>';
            echo '<img src="' . wp_get_attachment_url($thumb_id) . '" style="max-width:300px;" />';
        } else {
            echo '<p style="color:red;">❌ No featured image</p>';
        }
    }
}
```

Upload và truy cập: `https://dualeotruyenpp.com/wp-content/plugins/plugin-crawl-story/test-crawl-single.php`

---

**Bất kỳ vấn đề gì, gửi logs và screenshots cho tôi!**

