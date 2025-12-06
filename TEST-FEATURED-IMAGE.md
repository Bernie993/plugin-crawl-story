# Test Featured Image - Hướng dẫn kiểm tra

## Vấn đề
Featured image (ảnh đại diện) của truyện không được lưu khi crawl.

## Đã sửa
1. Thêm logging chi tiết trong `class-crawler.php` để track quá trình download featured image
2. Cải thiện method `set_featured_image()` trong `class-image-downloader.php` với:
   - Log chi tiết từng bước
   - Verify kết quả sau khi set
   - Xử lý error tốt hơn

## Các bước test trên server

### Bước 1: Upload code mới lên server
```bash
# Trên local, commit và push code
cd /Users/quy.nguyen/Desktop/dualeotruyenpp.com
git add includes/class-crawler.php includes/class-image-downloader.php
git commit -m "Add detailed logging for featured image download"
git push

# Trên server, pull code mới
cd /path/to/your/wordpress/wp-content/plugins/plugin-crawl-story
git pull
```

### Bước 2: Test với 1 truyện mới
Crawl 1 truyện mới để test featured image:

1. Vào WordPress Admin > Crawl Story
2. Chọn một thể loại
3. Click "Crawl Stories"
4. Hoặc dùng WP-CLI nếu có:
```bash
# Test crawl 1 truyện cụ thể (ví dụ)
wp eval-file test-single-story.php
```

### Bước 3: Xem logs
```bash
# Xem debug.log của WordPress
tail -f /path/to/wordpress/wp-content/debug.log | grep -E "featured|thumb_url|📸|✓|❌"
```

### Bước 4: Kiểm tra kết quả

#### Trong logs, bạn sẽ thấy:
- `📸 Downloading featured image for story #123: [URL]` - Bắt đầu download
- `✓ Image downloaded successfully, attachment ID: 456` - Download thành công
- `✓ set_post_thumbnail() succeeded for post #123` - Set thành công
- `✓ Verified: Featured image is set correctly` - Xác nhận OK

#### Hoặc nếu có lỗi:
- `⚠️ No thumb_url found in story detail for story #123` - API không trả về thumb_url
- `❌ Failed to download featured image: [Error message]` - Lỗi download
- `❌ set_post_thumbnail() returned false for post #123` - Lỗi set thumbnail

#### Kiểm tra trực tiếp trong WordPress:
1. Vào Posts > Stories > All Stories
2. Mở một truyện vừa crawl
3. Xem có Featured Image ở sidebar bên phải không

#### Kiểm tra bằng code:
```php
// Trên server, chạy WP-CLI hoặc thêm code test
$post_id = 123; // ID của truyện vừa crawl
$thumbnail_id = get_post_thumbnail_id($post_id);
if ($thumbnail_id) {
    echo "✓ Featured image exists: " . wp_get_attachment_url($thumbnail_id) . "\n";
} else {
    echo "❌ No featured image\n";
}
```

### Bước 5: Test với truyện đã tồn tại
Nếu muốn re-crawl truyện cũ để update featured image:
1. Vào WordPress Admin > Stories
2. Tìm truyện muốn update
3. Xóa featured image hiện tại (nếu có)
4. Crawl lại truyện đó

## Các trường hợp lỗi thường gặp

### Case 1: thumb_url không có trong API response
**Log:** `⚠️ No thumb_url found in story detail`

**Giải pháp:**
- Kiểm tra API response xem có field `thumb_url` không
- Có thể field trong API có tên khác (ví dụ: `thumbnail`, `image`, `cover`)
- Gửi cho tôi sample API response để kiểm tra

### Case 2: Download image bị lỗi
**Log:** `❌ Failed to download featured image: [Error]`

**Nguyên nhân có thể:**
- URL image không accessible từ server
- Server chặn download từ domain ngoài
- SSL certificate issues
- Timeout

**Giải pháp:**
- Kiểm tra có thể access URL từ server không: `curl -I [URL]`
- Kiểm tra file permissions trong `wp-content/uploads/`
- Có thể cần whitelist domain của image trong firewall

### Case 3: Download OK nhưng set_post_thumbnail() fail
**Log:** `✓ Image downloaded...` nhưng `❌ set_post_thumbnail() returned false`

**Nguyên nhân:**
- Post type không support thumbnails
- Theme hoặc plugin conflict

**Giải pháp:**
- Verify post type 'story' có enable thumbnail support không
- Check trong `class-post-type.php`

## Cần thêm thông tin

Sau khi test, gửi cho tôi:
1. Logs liên quan đến featured image (copy từ debug.log)
2. Screenshot của story trong WordPress admin (có featured image sidebar)
3. Một sample API response của story detail (để kiểm tra structure)

```bash
# Lấy sample API response
curl "https://otruyenapi.com/v1/api/truyen-tranh/[slug]" > story-api-sample.json
```

