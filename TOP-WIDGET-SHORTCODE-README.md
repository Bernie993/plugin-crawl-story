# 📊 Top Stories Widget Shortcode - Hướng dẫn sử dụng

## 🎯 Mục đích

Tạo widget "Top ngày/tuần/tháng" để hiển thị ở sidebar hoặc bất kỳ vị trí nào trong WordPress.

---

## 📦 Files đã tạo/cập nhật

1. **`includes/class-top-widget-shortcode.php`** (NEW) - Widget shortcode class
2. **`includes/class-plugin.php`** (UPDATED) - Load shortcode class
3. **`templates/taxonomy-category-story.php`** (UPDATED) - Hiển thị đúng tên category

---

## 🚀 Cách sử dụng Shortcode

### Cú pháp cơ bản

```
[top_stories_widget]
```

### Với tất cả tùy chọn

```
[top_stories_widget period="daily" limit="10" category="manga" show_tabs="yes" title=""]
```

---

## ⚙️ Tham số (Parameters)

| Tham số | Mặc định | Giá trị | Mô tả |
|---------|----------|---------|-------|
| `period` | `daily` | `daily`, `weekly`, `monthly` | Period để hiển thị top stories |
| `limit` | `10` | Số nguyên | Số lượng truyện hiển thị |
| `category` | `` | Slug category | Filter theo category (optional) |
| `show_tabs` | `yes` | `yes`, `no` | Hiển thị tabs filter hay không |
| `title` | `` | Text | Tiêu đề custom (khi không dùng tabs) |

---

## 📝 Ví dụ sử dụng

### 1. Widget cơ bản với tabs (Sidebar)

```
[top_stories_widget]
```

**Kết quả:**
- Hiển thị 10 truyện
- Có tabs "Top ngày", "Top tuần", "Top tháng"
- Tất cả categories

### 2. Top ngày với 5 truyện

```
[top_stories_widget period="daily" limit="5"]
```

**Kết quả:**
- Chỉ 5 truyện
- Mặc định hiển thị daily
- Vẫn có tabs để switch

### 3. Top tuần cho category Manga

```
[top_stories_widget period="weekly" limit="10" category="manga"]
```

**Kết quả:**
- 10 truyện từ category Manga
- Hiển thị weekly views
- Có tabs để switch

### 4. Widget không có tabs (với title)

```
[top_stories_widget period="monthly" limit="8" show_tabs="no" title="Top Manga Tháng"]
```

**Kết quả:**
- 8 truyện
- Không có tabs
- Có title "Top Manga Tháng"

### 5. Multiple widgets khác nhau

```
[top_stories_widget period="daily" limit="5" title="Mới cập nhật" show_tabs="no"]

[top_stories_widget period="weekly" limit="5" category="manga" title="Manga hot tuần" show_tabs="no"]

[top_stories_widget period="monthly" limit="10" show_tabs="yes"]
```

---

## 🎨 Widget Design

### Layout Structure

```
┌─────────────────────────────┐
│  [Top ngày] [Top tuần] [...] │  ← Tabs (nếu show_tabs=yes)
├─────────────────────────────┤
│  1  [IMG]  Title             │
│             👁️ 123,456  📚 45 │
├─────────────────────────────┤
│  2  [IMG]  Title             │
│             👁️ 98,765  📚 32  │
├─────────────────────────────┤
│  ...                         │
└─────────────────────────────┘
```

### Colors

- Background: `#2a2a2a` (dark gray)
- Active tab: `#8b0000` (dark red)
- Rank badge: Gradient red
- Text: `#fff` (white)
- Meta: `#999` (gray)

### Responsive

- Desktop: Full width trong sidebar
- Mobile: Adjust font sizes và spacing

---

## 📍 Vị trí sử dụng

### 1. WordPress Widget (Sidebar)

**Cách thêm:**

1. Vào **Appearance > Widgets**
2. Thêm widget **"Text"** hoặc **"HTML"** vào sidebar
3. Paste shortcode vào:
   ```
   [top_stories_widget period="daily" limit="10"]
   ```
4. Save

### 2. Trong Post/Page Content

Paste shortcode trực tiếp vào editor:

```
[top_stories_widget period="weekly" limit="5" category="manga"]
```

### 3. Trong Template PHP

```php
<?php echo do_shortcode('[top_stories_widget period="daily" limit="10"]'); ?>
```

### 4. Trong Theme Functions

```php
// Add to functions.php
add_action('wp_footer', function() {
    echo do_shortcode('[top_stories_widget period="daily" limit="5"]');
});
```

---

## 🔧 Customization

### Thay đổi màu sắc

Edit file `includes/class-top-widget-shortcode.php`, tìm method `get_widget_css()`:

```php
.top-stories-widget {
    background-color: #2a2a2a;  // Đổi màu nền widget
    ...
}

.top-widget-tab.active {
    background-color: #8b0000;  // Đổi màu tab active
    ...
}

.top-widget-rank {
    background: linear-gradient(135deg, #8b0000, #5a0000);  // Đổi màu rank
    ...
}
```

### Thay đổi kích thước thumbnail

```php
.top-widget-thumb {
    width: 60px;    // Đổi width
    height: 80px;   // Đổi height
    ...
}
```

### Thêm CSS custom

Trong theme của bạn:

```css
.top-stories-widget {
    box-shadow: 0 4px 12px rgba(0,0,0,0.3);
}

.top-widget-story-title {
    font-family: 'Your Font';
}
```

---

## 🧪 Testing

### Test trong Widget

1. Go to **Appearance > Widgets**
2. Add **Text** widget
3. Paste: `[top_stories_widget]`
4. View frontend sidebar

### Test với parameters

```
[top_stories_widget period="daily" limit="3" show_tabs="no" title="Test Widget"]
```

Expected:
- 3 stories
- No tabs
- Title "Test Widget"

### Test tabs functionality

1. Click "Top tuần"
2. Page should reload
3. Stories should change
4. Tab should stay active

---

## 📊 Data Source

Widget lấy data từ:

1. **Crawl_Story_Stats_Helper** (nếu có) - Real view tracking
2. **Fallback**: WordPress meta queries hoặc date-based

### View Count Priority

1. `_story_views_daily_YYYY-MM-DD` (daily)
2. `_story_views_weekly_YYYY-WW` (weekly)
3. `_story_views_monthly_YYYY-MM` (monthly)
4. `_story_views` (all time)
5. Generated number (fallback)

---

## 🐛 Troubleshooting

### Widget không hiển thị

**Check:**
```bash
# File exists?
ls -lh includes/class-top-widget-shortcode.php

# Class loaded?
wp eval 'var_dump(class_exists("Crawl_Story_Top_Widget_Shortcode"));'
```

### Styles không apply

**Solution:**
- Clear WordPress cache
- Clear browser cache
- Check if inline styles are output

### Tabs không hoạt động

**Check:**
- JavaScript console for errors
- Make sure jQuery is loaded (WordPress default)

### Không có data

**Check:**
```bash
# Stories exist?
wp post list --post_type=story --posts_per_page=5

# Views data exists?
wp post meta list POST_ID --keys=_story_views*
```

---

## 📦 Deployment

### Upload files

```bash
# Upload shortcode class
scp includes/class-top-widget-shortcode.php user@server:/path/to/plugin/includes/

# Upload updated plugin class
scp includes/class-plugin.php user@server:/path/to/plugin/includes/

# Upload updated template (nếu chưa)
scp templates/taxonomy-category-story.php user@server:/path/to/plugin/templates/
```

### Set permissions

```bash
ssh user@server 'chmod 644 /path/to/plugin/includes/class-top-widget-shortcode.php'
ssh user@server 'chmod 644 /path/to/plugin/includes/class-plugin.php'
```

### Clear cache

```bash
ssh user@server 'cd /wp && wp cache flush'
```

### Test

1. Vào WordPress Admin
2. Go to Appearance > Widgets
3. Add shortcode
4. View frontend

---

## 💡 Use Cases

### Use Case 1: Sidebar "Top Manga Tuần"

```
[top_stories_widget period="weekly" limit="10" category="manga" title="Top Manga Tuần" show_tabs="no"]
```

### Use Case 2: Homepage với tabs

```
[top_stories_widget period="daily" limit="15" show_tabs="yes"]
```

### Use Case 3: Category-specific sidebar

```php
<?php
// In sidebar.php
if (is_tax('category-story', 'manga')) {
    echo do_shortcode('[top_stories_widget category="manga" limit="10"]');
} elseif (is_tax('category-story', 'manhwa')) {
    echo do_shortcode('[top_stories_widget category="manhwa" limit="10"]');
}
?>
```

### Use Case 4: Multiple widgets trong 1 trang

```
<div class="row">
  <div class="col-md-4">
    [top_stories_widget period="daily" limit="5" title="Hot Hôm Nay" show_tabs="no"]
  </div>
  <div class="col-md-4">
    [top_stories_widget period="weekly" limit="5" title="Nổi Bật Tuần" show_tabs="no"]
  </div>
  <div class="col-md-4">
    [top_stories_widget period="monthly" limit="5" title="Top Tháng" show_tabs="no"]
  </div>
</div>
```

---

## 🎓 Advanced Usage

### Custom wrapper

```php
// In your theme
function my_custom_top_widget() {
    ?>
    <div class="custom-widget-wrapper">
        <h2 class="custom-title">Truyện Nổi Bật</h2>
        <?php echo do_shortcode('[top_stories_widget period="weekly" limit="10" show_tabs="no"]'); ?>
    </div>
    <?php
}
```

### Conditional display

```php
// Only show on specific pages
if (is_front_page() || is_home()) {
    echo do_shortcode('[top_stories_widget]');
}
```

### Dynamic parameters

```php
$current_cat = get_queried_object();
if ($current_cat && isset($current_cat->slug)) {
    echo do_shortcode('[top_stories_widget category="' . $current_cat->slug . '"]');
}
```

---

## 📈 Performance

### Caching recommendations

Widget tự động sử dụng WordPress query caching. Để improve:

```php
// Add to functions.php
add_action('init', function() {
    if (class_exists('Crawl_Story_Stats_Helper')) {
        // Queries will be cached automatically by WordPress
        // Optional: Add transient caching
    }
});
```

### Load optimization

Widget CSS chỉ load khi shortcode được sử dụng (conditional loading).

---

## ✅ Checklist

Deploy checklist:

- [ ] Upload `class-top-widget-shortcode.php`
- [ ] Upload updated `class-plugin.php`
- [ ] Upload updated `taxonomy-category-story.php`
- [ ] Set permissions (644)
- [ ] Clear cache
- [ ] Test shortcode trong widget
- [ ] Test tabs switching
- [ ] Test với categories khác nhau
- [ ] Test responsive mobile
- [ ] Verify styles apply correctly

---

## 📞 Summary

**Created:**
- ✅ Widget shortcode class
- ✅ Inline CSS styling
- ✅ Tab switching functionality
- ✅ Responsive design
- ✅ Multiple instances support

**Usage:**
```
[top_stories_widget period="daily" limit="10"]
```

**Where to use:**
- WordPress Widgets (Sidebar)
- Post/Page content
- Template PHP files
- Theme functions

**Next steps:**
1. Upload files to production
2. Add shortcode to widgets
3. Test functionality
4. Enjoy! 🎉

---

**Version:** 1.0.0  
**Date:** December 6, 2025  
**Status:** ✅ Ready to use

