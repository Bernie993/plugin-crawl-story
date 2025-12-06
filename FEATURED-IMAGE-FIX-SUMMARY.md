# Featured Image Fix - Summary

## Vấn đề
Featured image không được lưu khi crawl truyện.

## Đã sửa
1. ✅ Thêm detailed logging trong `class-crawler.php` (2 vị trí: line 176-189 và 433-446)
2. ✅ Cải thiện `set_featured_image()` method trong `class-image-downloader.php` với:
   - Better error handling
   - Step-by-step logging
   - Verification after setting

## Files đã thay đổi
- `includes/class-crawler.php` 
- `includes/class-image-downloader.php`

## Files mới tạo
- `test-featured-image.php` - Script test nhanh
- `TEST-FEATURED-IMAGE.md` - Hướng dẫn chi tiết
- `INSTRUCTIONS-FEATURED-IMAGE.md` - Hướng dẫn đầy đủ cho production

## Cần làm tiếp (trên server)

### 1. Deploy code
```bash
cd /path/to/plugin
git pull
```

### 2. Test 
```bash
wp eval-file test-featured-image.php
```

### 3. Crawl thử 1 truyện và xem logs
```bash
tail -f wp-content/debug.log | grep -E "📸|✓|❌"
```

### 4. Gửi về:
- Output của test script
- Logs khi crawl
- Screenshot hoặc confirm featured image có hiển thị không

## Expected Log Output

**Nếu thành công:**
```
📸 Downloading featured image for story #123: https://img.otruyenapi.com/...
✓ Image downloaded successfully, attachment ID: 456
✓ set_post_thumbnail() succeeded for post #123
✓ Verified: Featured image is set correctly
✓ Featured image set successfully: attachment #456
```

**Nếu có lỗi, logs sẽ cho biết chính xác:**
- `⚠️ No thumb_url found` → API không có thumb_url
- `❌ Failed to download` → Lỗi download (network, SSL, permissions)
- `❌ set_post_thumbnail() returned false` → Post type issue

## Quick Test Command

```bash
# All-in-one command để test
cd /path/to/wordpress && \
wp eval-file wp-content/plugins/plugin-crawl-story/test-featured-image.php && \
echo "\n--- Checking existing stories ---" && \
wp eval 'foreach(get_posts(array("post_type"=>"story","posts_per_page"=>5)) as $p) { $t=get_post_thumbnail_id($p->ID); echo ($t?"✓":"❌")." #$p->ID: $p->post_title"; if($t) echo " - ".wp_get_attachment_url($t); echo "\n"; }'
```

---

**Đọc chi tiết:** `INSTRUCTIONS-FEATURED-IMAGE.md`

