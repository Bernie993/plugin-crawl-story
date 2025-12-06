# 🔧 FIX: Featured Image Issue - Wrong Field Name

## 🎯 VẤN ĐỀ ĐÃ TÌM RA!

Qua screenshots bạn gửi, tôi đã tìm ra nguyên nhân:

### ❌ Vấn đề:
- Code đang tìm field `thumb_url` từ API response
- Nhưng API thực tế trả về field `image` với full URL
- Kết quả: Code lấy được filename (`dinh-menh-nham-thumb.jpg`) thay vì full URL
- Download thất bại vì không phải URL hợp lệ

### ✅ Đã sửa:
Thay đổi code để:
1. Ưu tiên lấy field `image` (full URL từ API)
2. Fallback về `thumb_url` nếu có (backward compatibility)
3. Log thêm available fields nếu không tìm thấy

## 📦 FILES ĐÃ CẬP NHẬT

### `includes/class-crawler.php`
- **Line 177-195:** Sửa logic lấy featured image (trong `process_single_story`)
- **Line 446-464:** Sửa logic lấy featured image (trong `create_or_update_story`)
- **Line 535-545:** Sửa save meta để lưu `image` field thay vì `thumb_url`

## 🚀 DEPLOY LÊN SERVER

### Cách 1: Git Pull (Khuyên dùng)
```bash
cd /www/wwwroot/dualeotruyenpp.com/wp-content/plugins/plugin-crawl-story
git pull
```

### Cách 2: Upload qua FTP
Upload file này:
- `includes/class-crawler.php`

## ✅ TEST NGAY

### Bước 1: Xóa cache cũ (optional)
Vào WordPress admin, xóa story "Định Mệnh Nhầm" cũ để test lại từ đầu.

### Bước 2: Crawl lại story
```
https://dualeotruyenpp.com/wp-content/plugins/plugin-crawl-story/test-crawl-single.php?slug=dinh-menh-nham
```

### Bước 3: Kiểm tra kết quả
Lần này bạn sẽ thấy:
- ✅ Featured image xuất hiện trong test page
- ✅ Logs cho thấy: "✓ Image downloaded successfully"
- ✅ Logs cho thấy: "✓ set_post_thumbnail() succeeded"
- ✅ WordPress admin story edit page có featured image

### Bước 4: Xem logs
```
https://dualeotruyenpp.com/wp-content/plugins/plugin-crawl-story/view-logs.php
```

Bây giờ logs sẽ show:
```
📸 Downloading featured image for story #15023: https://img.otruyenapi.com/uploads/comics/dinh-menh-nham-thumb.jpg
set_featured_image() called for post #15023 with URL: https://img.otruyenapi.com/...
✓ Image downloaded successfully, attachment ID: 16278
✓ set_post_thumbnail() succeeded for post #15023
✓ Verified: Featured image is set correctly
✓ Featured image set successfully: attachment #16278
```

## 🎉 KẾT QUẢ MONG ĐỢI

### Trước khi sửa:
```
⚠️ Downloading featured image: dinh-menh-nham-thumb.jpg  ← Chỉ có filename!
❌ Failed to download: A valid URL was not provided
```

### Sau khi sửa:
```
✓ Downloading featured image: https://img.otruyenapi.com/uploads/comics/dinh-menh-nham-thumb.jpg
✓ Image downloaded successfully: attachment ID: 16278
✓ Featured image set successfully
```

## 📊 VERIFY THÀNH CÔNG

Check các điểm sau:
- [ ] test-crawl-single.php hiển thị ảnh featured image
- [ ] WordPress admin story edit page có featured image trong sidebar
- [ ] view-logs.php cho thấy "✓ Image downloaded successfully"
- [ ] Không còn lỗi "A valid URL was not provided"

## 🔍 TECHNICAL DETAILS

### Thay đổi trong code:

**Trước:**
```php
if (isset($story_detail['thumb_url']) && !empty($story_detail['thumb_url'])) {
    $this->image_downloader->set_featured_image($post_id, $story_detail['thumb_url']);
}
```

**Sau:**
```php
// API returns 'image' field with full URL
$image_url = isset($story_detail['image']) ? $story_detail['image'] : 
             (isset($story_detail['thumb_url']) ? $story_detail['thumb_url'] : '');

if (!empty($image_url)) {
    error_log("📸 Downloading featured image for story #$post_id: {$image_url}");
    $featured_result = $this->image_downloader->set_featured_image($post_id, $image_url);
    // ... more logging
}
```

### API Response Structure:
```json
{
  "data": {
    "item": {
      "name": "Định Mệnh Nhầm",
      "slug": "dinh-menh-nham",
      "image": "https://img.otruyenapi.com/uploads/comics/dinh-menh-nham-thumb.jpg",  ← Đây!
      "thumb_url": "comics/dinh-menh-nham-thumb.jpg",  ← Chỉ có relative path
      ...
    }
  }
}
```

Code bây giờ ưu tiên lấy `image` (full URL) thay vì `thumb_url` (relative path).

## 📤 SAU KHI TEST

Gửi cho tôi:
1. Screenshot của test-crawl-single.php (có ảnh featured image hiển thị)
2. Confirm: Featured image đã work ✅
3. (Optional) Screenshot WordPress admin showing featured image

---

**LƯU Ý:** Sau khi deploy code mới, tất cả stories mới crawl sẽ tự động có featured image. Stories cũ có thể re-crawl để update featured image.

**Deploy ngay và test thôi! 🚀**

