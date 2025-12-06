## Hướng dẫn test giao diện Category Story

### Files đã tạo:

1. ✅ `templates/taxonomy-category-story.php` - Template chính cho trang category
2. ✅ `includes/class-stats-helper.php` - Helper class để tracking views
3. ✅ `deploy-category-template.sh` - Script hướng dẫn deploy

### Bước 1: Upload files lên server production

Sử dụng các lệnh sau để upload files:

```bash
# Upload template
scp templates/taxonomy-category-story.php user@live.democode.site:/path/to/wp-content/plugins/plugin-crawl-story/templates/

# Upload stats helper
scp includes/class-stats-helper.php user@live.democode.site:/path/to/wp-content/plugins/plugin-crawl-story/includes/

# Upload main plugin file (đã update)
scp includes/class-plugin.php user@live.democode.site:/path/to/wp-content/plugins/plugin-crawl-story/includes/
```

### Bước 2: Kiểm tra files đã upload thành công

```bash
ssh user@live.democode.site
ls -la /path/to/wp-content/plugins/plugin-crawl-story/templates/
ls -la /path/to/wp-content/plugins/plugin-crawl-story/includes/
```

### Bước 3: Set permissions

```bash
ssh user@live.democode.site 'chmod 644 /path/to/wp-content/plugins/plugin-crawl-story/templates/taxonomy-category-story.php'
ssh user@live.democode.site 'chmod 644 /path/to/wp-content/plugins/plugin-crawl-story/includes/class-stats-helper.php'
ssh user@live.democode.site 'chmod 644 /path/to/wp-content/plugins/plugin-crawl-story/includes/class-plugin.php'
```

### Bước 4: Clear cache

```bash
# Nếu sử dụng WP-CLI
ssh user@live.democode.site 'cd /path/to/wp && wp cache flush'

# Nếu không có WP-CLI, xóa cache qua PHP
ssh user@live.democode.site 'cd /path/to/wp && php -r "require \"wp-load.php\"; wp_cache_flush();"'
```

### Bước 5: Truy cập trang category để xem kết quả

Truy cập URL dạng:
- `https://live.democode.site/category-story/manga/`
- `https://live.democode.site/category-story/ten-category/`

### Các tính năng đã implement:

1. ✅ **Grid Layout**: Hiển thị truyện dạng lưới như trong ảnh
2. ✅ **Story Cards**: Mỗi card bao gồm:
   - Thumbnail ảnh bìa
   - Label overlay (tên category)
   - Thống kê views và comments
   - Tiêu đề truyện (tối đa 2 dòng)
   - Chapter mới nhất
   - Thời gian cập nhật
3. ✅ **Filter Tabs**: Top ngày, Top tuần, Top tháng (có hoạt động)
4. ✅ **Category Banner**: Hiển thị tên category
5. ✅ **Responsive**: Tự động điều chỉnh số cột theo màn hình
6. ✅ **Pagination**: Phân trang kết quả
7. ✅ **Hover Effects**: Hiệu ứng khi di chuột qua card
8. ✅ **View Tracking**: Tự động track views khi user xem story/chapter

### View Tracking System:

Class `Crawl_Story_Stats_Helper` cung cấp:

- **Automatic tracking**: Tự động track views khi user xem story hoặc chapter
- **Multiple periods**: Track theo ngày, tuần, tháng
- **Top stories**: Lấy top stories theo từng period
- **Efficient storage**: Tự động cleanup stats cũ

#### API Usage:

```php
// Track a view manually
Crawl_Story_Stats_Helper::track_view($post_id);

// Get view count
$views = Crawl_Story_Stats_Helper::get_view_count($post_id, 'all'); // 'all', 'daily', 'weekly', 'monthly'

// Get formatted view count (1.2K, 3.5M, etc.)
$formatted = Crawl_Story_Stats_Helper::get_formatted_view_count($post_id, 'daily');

// Get top stories
$query = Crawl_Story_Stats_Helper::get_top_stories('weekly', 24, $term_id);
```

### Filter Tabs:

- **Top ngày**: Hiển thị stories với views cao nhất trong ngày
- **Top tuần**: Hiển thị stories với views cao nhất trong tuần
- **Top tháng**: Hiển thị stories với views cao nhất trong tháng

Click vào tab sẽ reload trang với query parameter `?filter=all|week|month`

### Tùy chỉnh:

#### Thay đổi số lượng truyện trên mỗi trang:

Tìm dòng trong file `taxonomy-category-story.php`:
```php
'posts_per_page' => 24, // Đổi thành 12, 36, 48...
```

#### Thay đổi màu sắc theme:

Tìm các biến CSS trong file template:
```css
background-color: #8b0000; /* Màu đỏ chủ đạo */
background-color: #1a1a1a; /* Màu nền tối */
background-color: #2a2a2a; /* Màu nền card */
color: #4a90e2; /* Màu accent xanh */
```

#### Setup cron job để cleanup old stats:

Thêm vào `wp-cron.php` hoặc server cron:

```php
// Run weekly cleanup
if (!wp_next_scheduled('crawl_story_cleanup_stats')) {
    wp_schedule_event(time(), 'weekly', 'crawl_story_cleanup_stats');
}

add_action('crawl_story_cleanup_stats', function() {
    if (class_exists('Crawl_Story_Stats_Helper')) {
        Crawl_Story_Stats_Helper::cleanup_old_stats();
    }
});
```

Hoặc via server cron (crontab):

```bash
# Chạy mỗi tuần vào lúc 3 giờ sáng Chủ nhật
0 3 * * 0 cd /path/to/wp && wp eval 'if (class_exists("Crawl_Story_Stats_Helper")) { Crawl_Story_Stats_Helper::cleanup_old_stats(); }'
```

### Troubleshooting:

1. **Nếu không hiển thị template mới:**
   - Kiểm tra file permissions: `chmod 644 taxonomy-category-story.php`
   - Flush rewrite rules: Vào WordPress Admin > Settings > Permalinks > Save Changes
   - Kiểm tra log: `tail -f /path/to/wp-content/debug.log`

2. **Nếu ảnh không hiển thị:**
   - Kiểm tra featured image đã được set chưa
   - Xem log image downloader để biết ảnh có tải thành công không
   - Verify URL ảnh trong database

3. **Nếu không có dữ liệu:**
   - Kiểm tra đã crawl stories vào category này chưa
   - Verify taxonomy term đã được tạo chưa: `wp term list category-story`
   - Kiểm tra relationship: `wp post list --post_type=story --fields=ID,title,terms`

4. **Nếu filter tabs không hoạt động:**
   - Kiểm tra JavaScript console có lỗi không
   - Verify class `Crawl_Story_Stats_Helper` đã được load chưa
   - Kiểm tra query vars được set đúng chưa

5. **Nếu view count không tăng:**
   - Verify stats helper class được load trong `class-plugin.php`
   - Kiểm tra hooks được register: `wp eval 'var_dump(has_action("wp", array("Crawl_Story_Stats_Helper", "maybe_track_view")));'`
   - Xem log để debug: Add `error_log()` vào `track_view()` method

### Testing Commands:

```bash
# List all categories
wp term list category-story --format=table

# List stories in a category
wp post list --post_type=story --category-story=manga --fields=ID,title,post_date

# Check view counts
wp post meta list POST_ID --keys=_story_views,_story_views_daily_*

# Manually set view count for testing
wp post meta update POST_ID _story_views 123456

# Flush cache
wp cache flush

# Check if template is being used
wp eval 'echo locate_template("taxonomy-category-story.php");'
```

### Performance Tips:

1. **Enable object caching**: Cài Redis hoặc Memcached để cache query results
2. **Optimize images**: Sử dụng WebP format và lazy loading
3. **Add CDN**: Serve static assets qua CDN
4. **Database indexes**: Thêm index cho meta_key `_story_views*`:

```sql
ALTER TABLE wp_postmeta ADD INDEX idx_meta_key_value (meta_key, meta_value(10));
```

