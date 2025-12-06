# HƯỚNG DẪN KIỂM TRA VÀ SỬA LỖI FEATURED IMAGE

## 📋 TÓM TẮT VẤN ĐỀ
Featured image (ảnh đại diện) của truyện không được lưu khi crawl từ API.

## ✅ ĐÃ THỰC HIỆN
1. **Cải thiện logging** trong `includes/class-crawler.php`:
   - Log chi tiết khi download featured image
   - Log URL của ảnh
   - Log kết quả thành công/thất bại
   
2. **Cải thiện method set_featured_image()** trong `includes/class-image-downloader.php`:
   - Thêm error handling tốt hơn
   - Log từng bước của quá trình
   - Verify sau khi set xem có thành công không

3. **Tạo test script** để kiểm tra nhanh: `test-featured-image.php`

## 🚀 CÁC BƯỚC THỰC HIỆN TRÊN SERVER

### BƯỚC 1: Deploy code mới lên server

Trên local machine (macOS):
```bash
cd /Users/quy.nguyen/Desktop/dualeotruyenpp.com

# Commit changes
git add .
git commit -m "Fix featured image download with detailed logging"
git push origin main
```

Trên production server (live.democode.site):
```bash
# SSH vào server
ssh user@live.democode.site

# Navigate to plugin directory
cd /path/to/wordpress/wp-content/plugins/plugin-crawl-story

# Pull latest code
git pull origin main

# Verify files updated
ls -la includes/class-crawler.php
ls -la includes/class-image-downloader.php
```

### BƯỚC 2: Chạy test script để kiểm tra

**Option A: Dùng WP-CLI (khuyên dùng)**
```bash
cd /path/to/wordpress
wp eval-file wp-content/plugins/plugin-crawl-story/test-featured-image.php
```

**Option B: Truy cập qua browser**
```
https://live.democode.site/wp-content/plugins/plugin-crawl-story/test-featured-image.php
```

**Kết quả mong đợi:**
```
TEST 1: ✓ Classes exist
TEST 2: ✓ Story post type supports thumbnails
TEST 3: ✓ Upload directory writable
TEST 4: Check existing stories (xem có bao nhiêu story có/không có featured image)
TEST 5: ✓ Test download image success
TEST 6: ✓ Debug logging enabled
```

### BƯỚC 3: Test crawl 1 truyện mới

**Via WordPress Admin:**
1. Truy cập: https://live.democode.site/wp-admin
2. Vào menu: Crawl Story (hoặc tên menu của plugin)
3. Nhập slug của một truyện để test, ví dụ: `than-y-dao-su`
4. Click crawl

**Via WP-CLI (nếu có):**
```bash
# Tạo file test để crawl 1 truyện
cat > test-single-crawl.php << 'EOF'
<?php
require_once('wp-load.php');
require_once('wp-content/plugins/plugin-crawl-story/includes/class-api-handler.php');
require_once('wp-content/plugins/plugin-crawl-story/includes/class-image-downloader.php');
require_once('wp-content/plugins/plugin-crawl-story/includes/class-crawler.php');

$crawler = new Crawl_Story_Crawler();

// Test với truyện "Định Mệnh Nhầm"
$result = $crawler->process_single_story(
    array('slug' => 'dinh-menh-nham'),
    1  // term_id, dùng 1 hoặc category ID bất kỳ
);

print_r($result);
EOF

wp eval-file test-single-crawl.php
```

### BƯỚC 4: Theo dõi logs real-time

Mở terminal khác và chạy:
```bash
# Theo dõi tất cả logs
tail -f /path/to/wordpress/wp-content/debug.log

# Hoặc filter chỉ logs liên quan featured image
tail -f /path/to/wordpress/wp-content/debug.log | grep -E "📸|featured|thumb_url|✓ Image|✓ set_post_thumbnail|❌|⚠️"
```

### BƯỚC 5: Kiểm tra kết quả

#### A. Kiểm tra trong WordPress Admin
1. Vào: Posts > Stories > All Stories
2. Tìm truyện vừa crawl
3. Click edit story
4. Xem sidebar bên phải có "Featured Image" không

#### B. Kiểm tra trong database (nếu cần)
```bash
wp db query "
SELECT 
    p.ID, 
    p.post_title, 
    pm.meta_value as featured_image_id,
    pm2.meta_value as thumb_url
FROM wp_posts p
LEFT JOIN wp_postmeta pm ON p.ID = pm.post_id AND pm.meta_key = '_thumbnail_id'
LEFT JOIN wp_postmeta pm2 ON p.ID = pm2.post_id AND pm2.meta_key = '_crawl_story_thumb_url'
WHERE p.post_type = 'story'
ORDER BY p.ID DESC
LIMIT 10;
"
```

#### C. Kiểm tra bằng code
```bash
wp eval '
$stories = get_posts(array("post_type" => "story", "posts_per_page" => 5));
foreach ($stories as $story) {
    $thumb_id = get_post_thumbnail_id($story->ID);
    $status = $thumb_id ? "✓ HAS" : "❌ NO";
    echo "$status - #{$story->ID}: {$story->post_title}\n";
    if ($thumb_id) {
        echo "  URL: " . wp_get_attachment_url($thumb_id) . "\n";
    }
}
'
```

## 🔍 PHÂN TÍCH LOGS

### Logs thành công sẽ như thế này:
```
📸 Downloading featured image for story #123: https://img.otruyenapi.com/uploads/comics/truyen-abc-thumb.jpg
set_featured_image() called for post #123 with URL: https://...
✓ Image downloaded successfully, attachment ID: 456
✓ Setting as featured image...
✓ set_post_thumbnail() succeeded for post #123
✓ Verified: Featured image is set correctly
✓ Featured image set successfully: attachment #456
```

### Nếu có lỗi, logs sẽ cho biết:

**Lỗi 1: Không có thumb_url trong API**
```
⚠️ No thumb_url found in story detail for story #123
```
→ Cần kiểm tra API response, có thể field có tên khác

**Lỗi 2: Download image thất bại**
```
❌ Failed to download featured image: [error message]
```
→ Kiểm tra URL có accessible không, firewall, SSL cert, etc.

**Lỗi 3: Set thumbnail thất bại**
```
✓ Image downloaded successfully, attachment ID: 456
❌ set_post_thumbnail() returned false for post #123
```
→ Kiểm tra post type có support thumbnail không

## 🔧 TROUBLESHOOTING

### Problem 1: Test script báo post type không support thumbnail
```bash
# Check current supports
wp eval 'var_dump(post_type_supports("story", "thumbnail"));'

# Nếu trả về false, thêm support:
wp eval 'add_post_type_support("story", "thumbnail");'

# Hoặc flush rewrite rules
wp rewrite flush
```

### Problem 2: Upload directory không writable
```bash
# Check permissions
ls -la /path/to/wordpress/wp-content/uploads

# Fix permissions
sudo chown -R www-data:www-data /path/to/wordpress/wp-content/uploads
sudo chmod -R 755 /path/to/wordpress/wp-content/uploads
```

### Problem 3: Debug log không có gì
Kiểm tra wp-config.php có các dòng sau không:
```php
define('WP_DEBUG', true);
define('WP_DEBUG_LOG', true);
define('WP_DEBUG_DISPLAY', false);
@ini_set('display_errors', 0);
```

### Problem 4: Không download được image từ external URL
```bash
# Test từ server
curl -I https://img.otruyenapi.com/uploads/comics/test-thumb.jpg

# Nếu bị SSL error
curl -k -I https://... 

# Check PHP có thể download không
wp eval '
$url = "https://img.otruyenapi.com/uploads/comics/dinh-menh-nham-thumb.jpg";
$tmp = download_url($url);
if (is_wp_error($tmp)) {
    echo "Error: " . $tmp->get_error_message();
} else {
    echo "Success: $tmp";
    unlink($tmp);
}
'
```

## 📊 GỬI KẾT QUẢ VỀ

Sau khi test, vui lòng gửi cho tôi:

1. **Output của test script:**
```bash
wp eval-file test-featured-image.php > test-output.txt
# Gửi nội dung file test-output.txt
```

2. **Logs khi crawl 1 truyện:**
```bash
# Copy các dòng log liên quan featured image
grep -E "📸|featured|thumb_url|attachment" /path/to/wordpress/wp-content/debug.log | tail -50
```

3. **Sample API response:**
```bash
curl "https://otruyenapi.com/v1/api/truyen-tranh/dinh-menh-nham" > sample-api.json
# Gửi nội dung file sample-api.json (hoặc một phần)
```

4. **Screenshot từ WordPress admin** showing:
   - Story edit page với featured image sidebar
   - Hoặc stories list page

5. **Kết quả check database:**
```bash
wp db query "SELECT COUNT(*) as total_stories, 
  SUM(CASE WHEN pm.meta_value IS NOT NULL THEN 1 ELSE 0 END) as with_featured,
  SUM(CASE WHEN pm.meta_value IS NULL THEN 1 ELSE 0 END) as without_featured
FROM wp_posts p 
LEFT JOIN wp_postmeta pm ON p.ID = pm.post_id AND pm.meta_key = '_thumbnail_id'
WHERE p.post_type = 'story' AND p.post_status = 'publish';"
```

## 📝 NOTES

- Code đã được cải thiện với logging chi tiết
- Featured image sẽ được download và lưu vào WordPress media library
- Mỗi image chỉ download 1 lần (check duplicate bằng meta `_crawl_story_original_url`)
- Nếu crawl lại cùng 1 truyện, featured image sẽ được update (re-download nếu cần)

## ⚡ QUICK COMMANDS

```bash
# Deploy code
cd /path/to/plugin && git pull

# Run test
wp eval-file test-featured-image.php

# Watch logs
tail -f wp-content/debug.log | grep featured

# Check stories
wp eval 'foreach(get_posts(array("post_type"=>"story","posts_per_page"=>5)) as $p) echo ($t=get_post_thumbnail_id($p->ID))?"✓":"❌"," #$p->ID: $p->post_title\n";'

# Count stories with/without featured
wp db query "SELECT 
  COUNT(*) as total,
  SUM(CASE WHEN pm.meta_value IS NOT NULL THEN 1 ELSE 0 END) as has_featured
FROM wp_posts p 
LEFT JOIN wp_postmeta pm ON p.ID=pm.post_id AND pm.meta_key='_thumbnail_id'
WHERE p.post_type='story';"
```

