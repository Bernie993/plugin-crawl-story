# Hướng Dẫn Deploy Template Single Story

## Mô tả
Template hiển thị chi tiết truyện với giao diện đẹp, hiện đại bao gồm:
- Ảnh bìa truyện
- Thông tin metadata (tác giả, trạng thái, lượt xem, lượt theo dõi)
- Tags/Categories
- Các nút hành động (Donate, Đọc từ đầu, Đọc tập mới, Theo dõi, Báo lỗi)
- Danh sách chương với thời gian cập nhật
- Facebook Like/Share buttons
- Breadcrumb navigation
- Responsive design

## File đã tạo
```
templates/single-story.php    # Template hiển thị chi tiết truyện
```

## Các bước Deploy trên Production Server

### Bước 1: Upload file template
```bash
# SSH vào server
ssh user@live.democode.site

# Vào thư mục plugin
cd /path/to/wordpress/wp-content/plugins/dualeotruyenpp.com

# Upload file template (từ máy local)
# Trên máy local, chạy:
scp templates/single-story.php user@live.democode.site:/path/to/wordpress/wp-content/plugins/dualeotruyenpp.com/templates/
```

### Bước 2: Kiểm tra file permissions
```bash
# Trên server
cd /path/to/wordpress/wp-content/plugins/dualeotruyenpp.com/templates/
ls -la single-story.php

# Đảm bảo có quyền đọc
chmod 644 single-story.php
```

### Bước 3: Verify template đã được đăng ký
Template đã được tự động đăng ký trong `includes/class-plugin.php` qua các filter:
- `single_template` (line 115)
- `template_include` (line 117)

### Bước 4: Flush rewrite rules (nếu cần)
```bash
# Trên server, chạy WP-CLI (nếu có)
wp rewrite flush --path=/path/to/wordpress

# HOẶC vào WordPress Admin Dashboard
# Settings > Permalinks > Click "Save Changes" (không cần thay đổi gì)
```

### Bước 5: Test template
1. Truy cập vào bất kỳ trang chi tiết truyện nào
2. Kiểm tra giao diện có hiển thị đúng như mong đợi
3. Test responsive trên mobile
4. Test các buttons và links

## Tính năng chính

### 1. Hiển thị thông tin truyện
- **Ảnh bìa**: 300x400px với shadow effect
- **Tiêu đề**: Font size 28px, bold
- **Tags**: Hiển thị tất cả categories
- **Metadata**:
  - Nhóm dịch / Tác giả
  - Tình trạng (Đang cập nhật / Hoàn thành)
  - Thời gian cập nhật
  - Lượt xem (tích hợp Stats Helper)
  - Lượt theo dõi

### 2. Action Buttons
- **Donate**: Nút màu hồng với icon 💖
- **Đọc từ đầu**: Link đến chương đầu tiên
- **Đọc tập mới**: Link đến chương mới nhất
- **Theo dõi**: Nút màu đỏ với icon 🎬
- **Báo lỗi**: Nút màu xám với icon ⚠️

### 3. Danh sách chương
- Hiển thị theo thứ tự mới nhất lên đầu
- Mỗi chương có:
  - Tên chương (link đến trang đọc)
  - Thời gian cập nhật
- Hover effect khi di chuột
- Border bên trái khi hover

### 4. Social Integration
- Facebook Like button
- Facebook Share button

### 5. Responsive Design
- Desktop: Layout 2 cột (thumbnail + details)
- Mobile: Layout 1 cột (thumbnail trên, details dưới)
- Buttons full width trên mobile

## Customization

### Thay đổi màu sắc
Edit file `templates/single-story.php`:

```css
/* Primary color - nút chính */
.btn-primary {
    background: linear-gradient(135deg, #e91e63, #d81b60);
}

/* Success color - nút đọc */
.btn-success {
    background: linear-gradient(135deg, #4caf50, #45a049);
}

/* Background color */
body {
    background-color: #1a1a1a;
}

.story-info-section {
    background-color: #2a2a2a;
}
```

### Thêm/Bớt meta fields
Edit section "Meta Information":

```php
<div class="meta-item">
    <span class="meta-label icon-custom">Label mới:</span>
    <span class="meta-value"><?php echo esc_html(get_post_meta($post_id, '_custom_field', true)); ?></span>
</div>
```

### Thay đổi số lượng cột
Edit CSS:

```css
@media (min-width: 769px) {
    .story-info-section {
        display: grid;
        grid-template-columns: 300px 1fr; /* thumbnail 300px, details còn lại */
    }
}
```

## Troubleshooting

### Template không hiển thị
1. Kiểm tra file có tồn tại: `ls -la templates/single-story.php`
2. Kiểm tra permissions: `chmod 644 templates/single-story.php`
3. Clear cache (nếu có plugin cache)
4. Flush rewrite rules

### Lỗi PHP
```bash
# Kiểm tra error log
tail -f /path/to/wordpress/wp-content/debug.log

# Hoặc server error log
tail -f /var/log/nginx/error.log
tail -f /var/log/apache2/error.log
```

### Chapter không hiển thị
Kiểm tra metadata của story:
```bash
wp post meta get POST_ID _story_chapters --path=/path/to/wordpress
```

### Stats không hoạt động
Kiểm tra file `includes/class-stats-helper.php` có tồn tại không:
```bash
ls -la includes/class-stats-helper.php
```

## Testing Checklist

- [ ] Template hiển thị đúng trên desktop
- [ ] Template hiển thị đúng trên mobile
- [ ] Ảnh bìa hiển thị đúng
- [ ] Các metadata hiển thị đúng
- [ ] Tags/Categories hiển thị đúng
- [ ] Nút "Đọc từ đầu" hoạt động
- [ ] Nút "Đọc tập mới" hoạt động
- [ ] Danh sách chương hiển thị đúng
- [ ] Link đến chapter hoạt động
- [ ] Facebook Like/Share buttons hiển thị
- [ ] Breadcrumb navigation đúng
- [ ] Responsive design hoạt động tốt
- [ ] View counter được tăng khi truy cập

## Compatibility

- ✅ WordPress 5.0+
- ✅ PHP 7.0+
- ✅ Responsive design
- ✅ Tích hợp Stats Helper (tự động detect)
- ✅ Không cần theme đặc biệt
- ✅ Standalone template (không dựa vào get_header/get_footer)

## Notes

- Template này **standalone**, không cần theme hỗ trợ
- Tự động tăng view count khi có Stats Helper
- Sử dụng metadata từ crawler (không cần cài đặt thêm)
- Facebook SDK được load để hỗ trợ Like/Share buttons
- Breadcrumb tự động dựa trên category đầu tiên

## Support

Nếu có vấn đề, kiểm tra:
1. WordPress error log
2. Browser console (F12)
3. Network tab (F12) để xem requests failed
4. PHP error log trên server

