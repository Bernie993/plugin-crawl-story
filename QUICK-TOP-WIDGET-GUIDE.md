# 🚀 QUICK GUIDE - Top Widget Shortcode

## ✅ Đã hoàn thành

1. ✅ **Fix header category** - Hiển thị đúng tên category thay vì "TRUYỆN MANGA"
2. ✅ **Tạo widget shortcode** - Top ngày/tuần/tháng cho sidebar

---

## 📦 Files mới

1. **`includes/class-top-widget-shortcode.php`** (NEW)
2. **`includes/class-plugin.php`** (UPDATED)
3. **`templates/taxonomy-category-story.php`** (UPDATED)

---

## 🚀 Deploy (3 bước)

```bash
# 1. Upload files
scp includes/class-top-widget-shortcode.php user@live.democode.site:/path/to/plugin/includes/
scp includes/class-plugin.php user@live.democode.site:/path/to/plugin/includes/
scp templates/taxonomy-category-story.php user@live.democode.site:/path/to/plugin/templates/

# 2. Set permissions
ssh user@live.democode.site 'chmod 644 /path/to/plugin/includes/*.php /path/to/plugin/templates/*.php'

# 3. Clear cache
ssh user@live.democode.site 'cd /wp && wp cache flush'
```

---

## 💻 Cách dùng Shortcode

### Cơ bản (trong Widget)

1. Vào **Appearance > Widgets**
2. Thêm **Text** hoặc **HTML** widget vào Sidebar
3. Paste:
   ```
   [top_stories_widget]
   ```
4. Save

### Với tùy chọn

```
[top_stories_widget period="daily" limit="10"]
[top_stories_widget period="weekly" limit="5" category="manga"]
[top_stories_widget period="monthly" limit="10" show_tabs="yes"]
```

### Trong template PHP

```php
<?php echo do_shortcode('[top_stories_widget]'); ?>
```

---

## ⚙️ Parameters

| Tham số | Mặc định | Giá trị | Mô tả |
|---------|----------|---------|-------|
| `period` | `daily` | `daily`, `weekly`, `monthly` | Loại top |
| `limit` | `10` | Số nguyên | Số truyện |
| `category` | `` | Slug | Filter category |
| `show_tabs` | `yes` | `yes`, `no` | Hiện tabs |
| `title` | `` | Text | Tiêu đề |

---

## 📝 Ví dụ thực tế

### Sidebar "Top Manga Tuần"
```
[top_stories_widget period="weekly" limit="10" category="manga"]
```

### Widget đơn giản với tabs
```
[top_stories_widget]
```

### Widget không tabs, có title
```
[top_stories_widget period="daily" limit="5" show_tabs="no" title="Mới Cập Nhật"]
```

---

## 🎨 Kết quả

Widget sẽ hiển thị:

```
┌──────────────────────────┐
│ [Top ngày][Top tuần][...] │ ← Tabs
├──────────────────────────┤
│ 1 [IMG] Story Title       │
│         👁️ 123K  📚 45 Ch  │
├──────────────────────────┤
│ 2 [IMG] Story Title       │
│         👁️ 98K   📚 32 Ch  │
└──────────────────────────┘
```

- Dark theme (#2a2a2a)
- Red active tabs (#8b0000)
- Rank badges với gradient
- Responsive mobile

---

## ✅ Test

1. **Add widget:**
   - Appearance > Widgets
   - Add Text widget
   - Paste shortcode
   - View frontend

2. **Test tabs:**
   - Click "Top tuần"
   - Page reloads
   - Stories change
   - Tab stays active

3. **Test categories:**
   ```
   [top_stories_widget category="manga"]
   ```

---

## 🐛 Quick Fix

### Widget không hiển thị
```bash
wp cache flush
```

### Check class loaded
```bash
wp eval 'var_dump(class_exists("Crawl_Story_Top_Widget_Shortcode"));'
```

---

## 📚 Full Documentation

Xem chi tiết: **`TOP-WIDGET-SHORTCODE-README.md`**

---

**Version:** 1.0.0  
**Status:** ✅ Ready to use  

**Happy coding! 🎉**

