# Crawl Story Plugin for WordPress

Plugin WordPress để crawl dữ liệu truyện tranh từ API otruyenapi.com

## Tính năng

- ✅ Tạo Custom Post Type "Story" và Taxonomy "Category-story"
- ✅ Giao diện admin để chọn thể loại và đồng bộ dữ liệu
- ✅ Tự động crawl truyện từ API theo thể loại
- ✅ Tự động tải và lưu hình ảnh về server WordPress
- ✅ Tự động tạo/cập nhật chuyên mục
- ✅ Kiểm tra trùng lặp, không tạo truyện đã tồn tại
- ✅ Hỗ trợ phân trang để crawl tất cả truyện

## Cài đặt

### Trên Production Server (live.democode.site)

1. **Tải plugin lên server:**

```bash
# SSH vào server
cd /path/to/wordpress/wp-content/plugins/

# Tạo thư mục plugin
mkdir plugin-crawl-story

# Copy tất cả file từ thư mục local vào thư mục plugin trên server
# Hoặc sử dụng FTP/SFTP để upload
```

2. **Kiểm tra cấu trúc thư mục:**

```
wp-content/plugins/plugin-crawl-story/
├── plugin-crawl-story.php
├── README.md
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

3. **Cấp quyền cho thư mục:**

```bash
# Đảm bảo WordPress có quyền ghi vào thư mục uploads
chmod 755 /path/to/wordpress/wp-content/uploads
chown www-data:www-data /path/to/wordpress/wp-content/uploads -R
```

4. **Kích hoạt plugin:**

- Đăng nhập vào WordPress Admin
- Vào **Plugins** → **Installed Plugins**
- Tìm "Crawl Story Plugin" và click **Activate**

## Sử dụng

1. **Truy cập trang Crawl Story:**
   - Vào menu **Crawl Story** trong WordPress Admin

2. **Chọn thể loại và đồng bộ:**
   - Chọn thể loại truyện từ dropdown
   - Click nút **Đồng bộ**
   - Đợi quá trình hoàn tất

3. **Xem kết quả:**
   - Sau khi đồng bộ xong, bạn sẽ thấy thống kê:
     - Tổng số truyện đã xử lý
     - Số truyện tạo mới
     - Số truyện bỏ qua (đã tồn tại)
     - Số lỗi (nếu có)

4. **Quản lý truyện:**
   - Vào **Stories** → **All Stories** để xem danh sách truyện
   - Vào **Stories** → **Story Categories** để quản lý chuyên mục

## API Endpoints

Plugin sử dụng các API sau:

- **Danh sách thể loại:** `https://otruyenapi.com/v1/api/the-loai`
- **Danh sách truyện:** `https://otruyenapi.com/v1/api/{slug}?page={page}`
- **Chi tiết truyện:** `https://otruyenapi.com/v1/api/truyen-tranh/{slug}`
- **Chi tiết chapter:** `https://sv1.otruyencdn.com/v1/api/chapter/{id_chapter}`

## Cấu trúc dữ liệu

### Post Type: Story

- **Post Type:** `story`
- **Hỗ trợ:** Title, Editor, Thumbnail, Custom Fields
- **Meta Fields:**
  - `_crawl_story_slug`: Slug từ API
  - `_crawl_story_origin_name`: Tên gốc
  - `_crawl_story_status`: Trạng thái
  - `_crawl_story_author`: Tác giả
  - `_crawl_story_thumb_url`: URL ảnh thumbnail gốc
  - `_crawl_story_chapters`: Dữ liệu chapters (JSON)
  - `_crawl_story_chapter_images_{id}`: Hình ảnh chapter (JSON)
  - `_crawl_story_full_data`: Toàn bộ dữ liệu từ API (JSON)

### Taxonomy: Category Story

- **Taxonomy:** `category-story`
- **Hierarchical:** Yes
- **Slug:** Giống với slug từ API

## Lưu ý quan trọng

### 1. Thời gian thực thi

Plugin đã set `set_time_limit(300)` (5 phút) cho mỗi lần đồng bộ. Nếu thể loại có quá nhiều truyện, có thể cần tăng giới hạn này trong file `includes/class-crawler.php`:

```php
// Tăng thời gian thực thi lên 10 phút
set_time_limit(600);
```

### 2. Giới hạn bộ nhớ

Nếu gặp lỗi memory, tăng memory limit trong `wp-config.php`:

```php
define('WP_MEMORY_LIMIT', '256M');
define('WP_MAX_MEMORY_LIMIT', '512M');
```

### 3. Download hình ảnh

Plugin tự động download hình ảnh của:
- Thumbnail truyện (featured image)
- Hình ảnh trong 5 chapter đầu tiên (để tránh timeout)

Nếu muốn download tất cả chapter, sửa trong `includes/class-crawler.php`:

```php
// Từ
$this->download_chapter_images($post_id, array_slice($chapters_data, 0, 5));

// Thành
$this->download_chapter_images($post_id, $chapters_data);
```

### 4. Crawl theo lô

Đối với thể loại có nhiều truyện, nên:
- Crawl từng thể loại một
- Chờ mỗi lần đồng bộ hoàn tất trước khi chạy tiếp
- Theo dõi disk space và memory usage

### 5. Cron Job (Tùy chọn)

Để tự động đồng bộ định kỳ, có thể thêm WP-Cron hoặc setup cron job trên server.

## Troubleshooting

### Plugin không hiển thị trong danh sách

- Kiểm tra file `plugin-crawl-story.php` có header đúng không
- Kiểm tra quyền file: `chmod 644 plugin-crawl-story.php`

### Không tải được danh sách thể loại

- Kiểm tra server có thể kết nối internet
- Kiểm tra firewall/security rules
- Kiểm tra API endpoint có hoạt động: `curl https://otruyenapi.com/v1/api/the-loai`

### Lỗi khi download hình ảnh

- Kiểm tra thư mục `wp-content/uploads` có quyền ghi
- Kiểm tra disk space
- Kiểm tra `allow_url_fopen` enabled trong PHP

### Timeout khi đồng bộ

- Tăng `max_execution_time` trong php.ini
- Giảm số lượng chapter download trong lần đầu
- Crawl từng thể loại nhỏ trước

## Yêu cầu hệ thống

- WordPress 5.0 trở lên
- PHP 7.2 trở lên
- MySQL 5.6 trở lên
- `allow_url_fopen` enabled
- Extension: curl, json, mbstring

## Hỗ trợ

Nếu gặp vấn đề, vui lòng:
1. Kiểm tra PHP error log
2. Bật WP_DEBUG trong wp-config.php
3. Kiểm tra console trong trình duyệt (F12)

## Changelog

### Version 1.0.0
- Initial release
- Crawl stories by category
- Auto download images
- Create taxonomy automatically
- Check duplicate stories

## License

GPL-2.0+

## Author

Developed for live.democode.site

