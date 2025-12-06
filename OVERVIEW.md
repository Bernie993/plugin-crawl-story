# Plugin Crawl Story - Tổng quan

## 📖 Giới thiệu

Plugin WordPress chuyên nghiệp để crawl dữ liệu truyện tranh từ API [otruyenapi.com](https://otruyenapi.com) và lưu trữ vào WordPress.

## ✨ Tính năng chính

### 1. Custom Post Type & Taxonomy
- **Post Type:** `story` - Quản lý truyện tranh
- **Taxonomy:** `category-story` - Phân loại truyện theo thể loại

### 2. Giao diện Admin
- Menu "Crawl Story" trong WordPress Admin
- Dropdown chọn thể loại truyện
- Nút đồng bộ với progress bar
- Thống kê chi tiết sau khi crawl

### 3. Tự động Crawl
- Lấy danh sách thể loại từ API
- Crawl tất cả truyện theo thể loại đã chọn
- Hỗ trợ pagination (crawl nhiều trang)
- Kiểm tra trùng lặp tự động

### 4. Quản lý hình ảnh
- Download tất cả hình ảnh về server
- Lưu vào WordPress Media Library
- Set featured image tự động
- Lưu hình ảnh chapters

### 5. Dữ liệu đầy đủ
- Tiêu đề truyện
- Mô tả
- Tác giả
- Trạng thái
- Thể loại
- Chapters
- Metadata đầy đủ

## 🏗️ Cấu trúc Plugin

```
plugin-crawl-story/
│
├── plugin-crawl-story.php          # File chính của plugin
│
├── includes/                        # Core classes
│   ├── class-activator.php         # Xử lý khi activate plugin
│   ├── class-deactivator.php       # Xử lý khi deactivate plugin
│   ├── class-plugin.php            # Core plugin class
│   ├── class-post-type.php         # Đăng ký Post Type & Taxonomy
│   ├── class-api-handler.php       # Xử lý API requests
│   ├── class-image-downloader.php  # Download và lưu hình ảnh
│   └── class-crawler.php           # Logic crawl chính
│
├── admin/                           # Admin UI
│   ├── class-admin-page.php        # Admin page controller
│   ├── views/
│   │   └── admin-page.php          # Admin page template
│   ├── css/
│   │   └── admin-style.css         # Admin styles
│   └── js/
│       └── admin-script.js         # Admin JavaScript (AJAX)
│
├── README.md                        # Hướng dẫn chung
├── DEPLOYMENT.md                    # Hướng dẫn deploy chi tiết
├── COMMANDS.md                      # Commands cụ thể
├── OVERVIEW.md                      # File này
└── .gitignore                       # Git ignore
```

## 🔄 Luồng hoạt động

### 1. Khi Activate Plugin
```
activate_crawl_story_plugin()
└── Crawl_Story_Activator::activate()
    ├── Register Post Type 'story'
    ├── Register Taxonomy 'category-story'
    ├── Flush rewrite rules
    └── Create upload directory 'crawl-stories'
```

### 2. Khởi tạo Plugin
```
run_crawl_story_plugin()
└── new Crawl_Story_Plugin()
    └── load_dependencies()
        ├── Load class-post-type.php
        ├── Load class-api-handler.php
        ├── Load class-image-downloader.php
        ├── Load class-crawler.php
        └── Load class-admin-page.php (nếu is_admin)
```

### 3. Load Admin Page
```
User truy cập /wp-admin
└── Admin Menu: "Crawl Story"
    └── Crawl_Story_Admin_Page::render_admin_page()
        ├── Load admin-page.php template
        ├── Enqueue admin-style.css
        └── Enqueue admin-script.js
```

### 4. Load Categories (AJAX)
```javascript
jQuery load page
└── loadCategories()
    └── AJAX: crawl_story_get_categories
        └── PHP: Crawl_Story_Admin_Page::ajax_get_categories()
            └── Crawl_Story_API_Handler::get_categories()
                └── GET https://otruyenapi.com/v1/api/the-loai
                    └── Return danh sách thể loại
```

### 5. Sync Category (AJAX)
```javascript
User click "Đồng bộ"
└── syncCategory()
    └── AJAX: crawl_story_sync_category
        └── PHP: Crawl_Story_Admin_Page::ajax_sync_category()
            └── Crawl_Story_Crawler::sync_category()
                │
                ├── Step 1: Create or get category term
                │   └── create_or_get_category()
                │       └── wp_insert_term() hoặc get_term_by()
                │
                ├── Step 2: Loop through pages
                │   └── Crawl_Story_API_Handler::get_stories_by_category()
                │       └── GET https://otruyenapi.com/v1/api/{slug}?page={page}
                │
                ├── Step 3: For each story
                │   └── create_or_update_story()
                │       │
                │       ├── Check if exists: get_story_by_slug()
                │       │
                │       ├── Get full detail: get_story_detail()
                │       │   └── GET https://otruyenapi.com/v1/api/truyen-tranh/{slug}
                │       │
                │       ├── Create post: wp_insert_post()
                │       │
                │       ├── Set category: wp_set_post_terms()
                │       │
                │       ├── Save meta: save_story_meta()
                │       │   └── update_post_meta() x N
                │       │
                │       ├── Download thumbnail: set_featured_image()
                │       │   └── Crawl_Story_Image_Downloader::download_image()
                │       │       └── download_url() → media_handle_sideload()
                │       │
                │       └── Save chapters: save_chapters()
                │           └── download_chapter_images()
                │               └── For first 5 chapters:
                │                   ├── Get chapter detail: get_chapter_detail()
                │                   │   └── GET https://sv1.otruyencdn.com/v1/api/chapter/{id}
                │                   └── Download each image
                │                       └── download_image()
                │
                └── Step 4: Return statistics
                    └── { total, created, skipped, errors }
```

## 📊 Database Schema

### Post Type: story

```sql
wp_posts
├── post_type = 'story'
├── post_title = Tên truyện
├── post_content = Mô tả + thông tin
├── post_name = slug
└── post_status = 'publish'
```

### Taxonomy: category-story

```sql
wp_terms
├── name = Tên thể loại (Action, Romance, ...)
└── slug = slug thể loại (action, romance, ...)

wp_term_taxonomy
└── taxonomy = 'category-story'
```

### Post Meta

```sql
wp_postmeta
├── _crawl_story_slug                    # Slug từ API
├── _crawl_story_origin_name             # Tên gốc
├── _crawl_story_status                  # Trạng thái (Đang tiến hành, Hoàn thành)
├── _crawl_story_author                  # Tác giả (JSON array)
├── _crawl_story_thumb_url               # URL thumbnail gốc
├── _crawl_story_chapters                # Danh sách chapters (JSON)
├── _crawl_story_chapter_images_{id}     # Hình ảnh của chapter (JSON)
└── _crawl_story_full_data               # Toàn bộ data từ API (JSON)
```

### Attachment Meta (Images)

```sql
wp_postmeta
└── _crawl_story_original_url            # URL gốc của hình ảnh
```

## 🔌 API Endpoints sử dụng

### 1. Get Categories
```
GET https://otruyenapi.com/v1/api/the-loai

Response:
{
  "status": "success",
  "data": {
    "items": [
      {
        "_id": "...",
        "slug": "action",
        "name": "Action"
      },
      ...
    ]
  }
}
```

### 2. Get Stories by Category
```
GET https://otruyenapi.com/v1/api/{slug}?page={page}

Example: https://otruyenapi.com/v1/api/action?page=1

Response:
{
  "status": "success",
  "data": {
    "items": [...],
    "params": {
      "pagination": {
        "currentPage": 1,
        "totalPages": 10
      }
    }
  }
}
```

### 3. Get Story Detail
```
GET https://otruyenapi.com/v1/api/truyen-tranh/{slug}

Example: https://otruyenapi.com/v1/api/truyen-tranh/dao-hai-tac

Response:
{
  "status": "success",
  "data": {
    "item": {
      "name": "Đảo Hải Tặc",
      "slug": "dao-hai-tac",
      "content": "Mô tả...",
      "author": ["Oda Eiichiro"],
      "status": "Đang tiến hành",
      "thumb_url": "https://...",
      "chapters": [...]
    }
  }
}
```

### 4. Get Chapter Detail
```
GET https://sv1.otruyencdn.com/v1/api/chapter/{chapter_id}

Response:
{
  "status": "success",
  "data": {
    "item": {
      "chapter_name": "Chapter 1",
      "chapter_image": [
        {
          "image_page": 1,
          "image_file": "https://..."
        },
        ...
      ]
    }
  }
}
```

## 🎨 UI Components

### Admin Page
- **Header:** Tiêu đề trang
- **Card 1:** Form chọn thể loại và đồng bộ
  - Dropdown select thể loại
  - Button đồng bộ
  - Progress bar
  - Result box với statistics
- **Card 2:** Hướng dẫn sử dụng
- **Card 3:** Thông tin plugin (số Story, số Category)

### CSS Classes
- `.crawl-story-admin` - Container chính
- `.crawl-story-card` - Card component
- `.crawl-story-form` - Form container
- `.crawl-story-select` - Select dropdown
- `.crawl-story-progress` - Progress container
- `.crawl-story-result` - Result container

## 🔐 Security

### 1. Nonce Verification
```php
check_ajax_referer('crawl_story_nonce', 'nonce');
```

### 2. Capability Check
```php
if (!current_user_can('manage_options')) {
    wp_send_json_error('Permission denied');
}
```

### 3. Input Sanitization
```php
$slug = sanitize_text_field($_POST['category_slug']);
```

### 4. Direct Access Prevention
```php
if (!defined('WPINC')) {
    die;
}
```

## ⚡ Performance

### 1. Execution Time
- Set `set_time_limit(300)` - 5 phút cho mỗi sync
- Có thể tăng lên nếu cần

### 2. Memory Management
- WordPress memory limit: 256M
- Max memory limit: 512M

### 3. Pagination
- Crawl từng page một
- Tự động detect tổng số pages

### 4. Image Optimization
- Only download first 5 chapters (configurable)
- Check duplicate images before download
- Save original URL to avoid re-download

### 5. Database Queries
- Use `get_posts()` để check duplicate
- Indexed by `post_name` (slug)

## 🐛 Error Handling

### 1. API Errors
```php
if (is_wp_error($response)) {
    return $response;
}
```

### 2. Image Download Errors
```php
if (is_wp_error($attachment_id)) {
    // Skip and continue
}
```

### 3. Post Creation Errors
```php
if (is_wp_error($post_id) || !$post_id) {
    return 'error';
}
```

### 4. JavaScript Errors
```javascript
.fail(function() {
    showError('Có lỗi xảy ra!');
})
```

## 📝 Logging

### Enable Debug
```php
define('WP_DEBUG', true);
define('WP_DEBUG_LOG', true);
```

### Log Location
```
/wp-content/debug.log
```

## 🚀 Optimization Tips

### 1. Crawl Strategy
- Start with small categories (Cooking, One shot)
- Then crawl larger categories (Action, Romance)
- One category at a time

### 2. Server Configuration
- Increase PHP memory: 256M+
- Increase execution time: 300s+
- Enable `allow_url_fopen`

### 3. Cron Jobs (Optional)
- Setup WP-Cron for auto sync
- Schedule during low-traffic hours

## 🔧 Customization

### Change Chapter Image Limit
```php
// File: includes/class-crawler.php
// Line ~271

// From:
$this->download_chapter_images($post_id, array_slice($chapters_data, 0, 5));

// To (download all):
$this->download_chapter_images($post_id, $chapters_data);
```

### Change Execution Time
```php
// File: admin/class-admin-page.php
// Line ~77

set_time_limit(600); // 10 minutes instead of 5
```

### Add Custom Fields
```php
// File: includes/class-crawler.php
// Method: save_story_meta()

$meta_fields = array(
    '_crawl_story_custom_field' => 'custom_field_key',
    // ...
);
```

## 📚 Hooks & Filters (Future Enhancement)

Có thể thêm hooks và filters cho developers:

```php
// Before sync
do_action('crawl_story_before_sync', $category_slug);

// After sync
do_action('crawl_story_after_sync', $results);

// Filter story data
$story_data = apply_filters('crawl_story_data', $story_data);
```

## 🎯 Future Enhancements

1. **Background Processing:** Sử dụng WP-Cron hoặc Action Scheduler
2. **Incremental Sync:** Chỉ sync truyện mới
3. **Update Existing:** Cập nhật truyện đã có (chapters mới)
4. **Bulk Actions:** Chọn nhiều thể loại cùng lúc
5. **Settings Page:** Cấu hình options (số chapter, timeout, ...)
6. **Dashboard Widget:** Hiển thị thống kê
7. **Export/Import:** Backup và restore data
8. **Multi-language:** Hỗ trợ i18n

## 💡 Best Practices

1. **Always backup** trước khi crawl
2. **Test với thể loại nhỏ** trước
3. **Monitor server resources** khi crawl
4. **Check logs** nếu có lỗi
5. **Don't crawl too frequently** - respect API rate limits

## 📞 Support

Nếu có vấn đề:
1. Check `/wp-content/debug.log`
2. Check browser console (F12)
3. Check PHP error log
4. Enable WP_DEBUG for detailed errors

---

**Version:** 1.0.0  
**Last Updated:** 2025-11-20  
**License:** GPL-2.0+

