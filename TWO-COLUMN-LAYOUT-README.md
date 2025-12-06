# 🎨 TWO-COLUMN LAYOUT - Category Template với Sidebar

## ✅ Đã hoàn thành

Đã sửa template `taxonomy-category-story.php` để có layout 2 cột:
- **Bên trái**: Danh sách truyện (grid)
- **Bên phải**: Sidebar với widget "Top ngày/tuần/tháng"

---

## 📦 Files đã cập nhật

1. **`templates/taxonomy-category-story.php`** - Thêm layout 2 cột + sidebar
2. **`includes/class-plugin.php`** - Thêm AJAX handler cho sidebar

---

## 🎨 Layout Structure

```
┌─────────────────────────────────────────────────────────┐
│  HEADER                                                  │
│  📚 TẠP CHÍ TRUYỆN TRANH                                 │
├─────────────────────────────────────────────────────────┤
│  [Top ngày] [Top tuần] [Top tháng]                       │
├─────────────────────────────────────────────────────────┤
│  Banner: Tạp chí truyện tranh - Truyện tranh của Nhật   │
├─────────────────────────────────────────────────────────┤
│                                                           │
│  ┌───────────────────────────┬─────────────────────────┐│
│  │ MAIN CONTENT (70%)        │  SIDEBAR (30%)          ││
│  │                           │                         ││
│  │  ┌───┐ ┌───┐ ┌───┐       │  ┌───────────────────┐ ││
│  │  │   │ │   │ │   │       │  │ TOP TRUYỆN        │ ││
│  │  └───┘ └───┘ └───┘       │  ├───────────────────┤ ││
│  │                           │  │ [Top ngày]        │ ││
│  │  ┌───┐ ┌───┐ ┌───┐       │  │ [Top tuần]        │ ││
│  │  │   │ │   │ │   │       │  │ [Top tháng]       │ ││
│  │  └───┘ └───┘ └───┘       │  ├───────────────────┤ ││
│  │                           │  │ 1 [img] Title     │ ││
│  │  ┌───┐ ┌───┐ ┌───┐       │  │   👁️ 123K 📚 45   │ ││
│  │  │   │ │   │ │   │       │  ├───────────────────┤ ││
│  │  └───┘ └───┘ └───┘       │  │ 2 [img] Title     │ ││
│  │                           │  │   👁️ 98K  📚 32   │ ││
│  │  [Pagination]             │  ├───────────────────┤ ││
│  │                           │  │ 3 [img] Title     │ ││
│  │                           │  │ ...               │ ││
│  └───────────────────────────┴─────────────────────────┘│
└─────────────────────────────────────────────────────────┘
```

---

## 🎯 Features

### Main Content (Bên trái)
- ✅ Grid layout stories (3-4 cột)
- ✅ Filter tabs (Top ngày/tuần/tháng) cho main content
- ✅ Pagination
- ✅ Responsive

### Sidebar (Bên phải)
- ✅ Widget "Top Truyện"
- ✅ 3 tabs: Top ngày, Top tuần, Top tháng
- ✅ Hiển thị 10 stories
- ✅ Rank badges (1-10)
- ✅ Thumbnail + title + views + chapters
- ✅ **Sticky sidebar** (scroll theo trang)
- ✅ **AJAX loading** (không reload page)

---

## 🔧 Technical Details

### CSS Grid Layout

```css
.content-wrapper {
    display: grid;
    grid-template-columns: 1fr 350px;  /* 70% + 30% */
    gap: 30px;
}

.sidebar {
    position: sticky;   /* Sticky sidebar */
    top: 20px;
    height: fit-content;
}
```

### Responsive Breakpoints

```css
@media (max-width: 1024px) {
    .content-wrapper {
        grid-template-columns: 1fr;  /* Single column */
    }
    
    .sidebar {
        position: static;  /* No sticky on mobile */
        margin-top: 40px;
    }
}
```

### Main Content Grid

Desktop:
- Grid: `repeat(auto-fill, minmax(250px, 1fr))`
- Columns: 3-4 tùy screen width
- Gap: 25px

Mobile:
- Grid: `repeat(auto-fill, minmax(150px, 1fr))`
- Columns: 2
- Gap: 15px

### Sidebar Width

- Desktop: **350px** fixed width
- Tablet/Mobile: **100%** (below main content)

---

## 💡 AJAX Implementation

### Sidebar Tabs Click Flow

1. User clicks "Top tuần" trong sidebar
2. JavaScript bắt event
3. Send AJAX request:
   ```javascript
   POST /wp-admin/admin-ajax.php
   {
       action: 'get_top_stories_sidebar',
       period: 'weekly',
       category_id: 123
   }
   ```
4. Server xử lý và trả về HTML
5. Replace content trong `.sidebar-stories`
6. No page reload!

### AJAX Handler

File: `includes/class-plugin.php`

Method: `ajax_get_top_stories_sidebar()`

- Get period (daily/weekly/monthly)
- Get category_id
- Build WP_Query
- Apply meta_key ordering nếu có Stats Helper
- Return HTML via `wp_send_json_success()`

---

## 📊 Data Flow

### Main Content Filter
- Click tab → **Reload page** với `?filter=week`
- Full page refresh
- Pagination preserved

### Sidebar Filter
- Click tab → **AJAX request**
- No page reload
- Instant content update
- Independent from main content

---

## 🎨 Styling Details

### Sidebar Widget

```css
.sidebar-widget {
    background-color: #2a2a2a;
    border-radius: 8px;
    padding: 20px;
}

.sidebar-widget-title {
    font-size: 18px;
    border-bottom: 2px solid #1a1a1a;
    padding-bottom: 15px;
}
```

### Sidebar Tabs

```css
.sidebar-tab {
    flex: 1;
    padding: 8px 16px;
    font-size: 14px;
}

.sidebar-tab.active {
    background-color: #8b0000;
    color: #fff;
}
```

### Story Item

```css
.sidebar-story-item {
    display: flex;
    gap: 12px;
    padding-bottom: 15px;
    border-bottom: 1px solid #1a1a1a;
}

.sidebar-rank {
    background: linear-gradient(135deg, #8b0000, #5a0000);
    width: 28px;
    height: 28px;
    border-radius: 4px;
}

.sidebar-thumb {
    width: 60px;
    height: 80px;
}
```

---

## 🚀 Deployment

### Files cần upload

```bash
# 1. Template với sidebar
scp templates/taxonomy-category-story.php user@live.democode.site:/path/to/plugin/templates/

# 2. Plugin với AJAX handler
scp includes/class-plugin.php user@live.democode.site:/path/to/plugin/includes/
```

### Set permissions

```bash
ssh user@live.democode.site 'chmod 644 /path/to/plugin/templates/*.php /path/to/plugin/includes/*.php'
```

### Clear cache

```bash
ssh user@live.democode.site 'cd /wp && wp cache flush'
```

---

## ✅ Testing Checklist

### Desktop (>1024px)
- [ ] 2 cột hiển thị đúng (main + sidebar)
- [ ] Sidebar sticky khi scroll
- [ ] Main content grid 3-4 cột
- [ ] Sidebar width 350px

### Tablet (768-1024px)
- [ ] Vẫn 2 cột hoặc chuyển 1 cột
- [ ] Sidebar không sticky
- [ ] Main content grid adjust

### Mobile (<768px)
- [ ] 1 cột (sidebar xuống dưới)
- [ ] Main content grid 2 cột
- [ ] Tabs scrollable horizontal

### Sidebar Functionality
- [ ] Click "Top tuần" → AJAX load
- [ ] Content update không reload page
- [ ] Active tab changes
- [ ] Loading opacity effect

### Main Content
- [ ] Filter tabs hoạt động
- [ ] Pagination hoạt động
- [ ] Stories display correctly

---

## 🐛 Troubleshooting

### Sidebar không sticky

**Check CSS:**
```css
.sidebar {
    position: sticky;  /* Phải có */
    top: 20px;         /* Phải có */
}
```

### AJAX không hoạt động

**Check console:**
```javascript
console.log(ajaxUrl);  // Should output admin-ajax.php URL
```

**Check handler registered:**
```bash
wp eval 'var_dump(has_action("wp_ajax_get_top_stories_sidebar"));'
```

### Sidebar xuống dưới trên desktop

**Check screen width:**
```css
@media (max-width: 1024px) {
    /* Chỉ apply khi < 1024px */
}
```

### Layout broken

**Check grid columns:**
```css
.content-wrapper {
    grid-template-columns: 1fr 350px;  /* Check this */
}
```

---

## 📱 Responsive Behavior

| Screen Size | Layout | Main Grid | Sidebar Position |
|-------------|--------|-----------|------------------|
| >1024px | 2 columns | 3-4 cols | Sticky right |
| 768-1024px | 1 column | 3 cols | Below main |
| <768px | 1 column | 2 cols | Below main |

---

## 💡 Customization

### Change sidebar width

```css
.content-wrapper {
    grid-template-columns: 1fr 400px;  /* Thay 350px → 400px */
}
```

### Change number of sidebar stories

```php
'posts_per_page' => 15,  // Thay 10 → 15
```

### Remove sticky sidebar

```css
.sidebar {
    position: static;  /* Thay sticky → static */
}
```

### Change sidebar tabs order

```html
<button class="sidebar-tab active" data-period="weekly">Top tuần</button>
<button class="sidebar-tab" data-period="daily">Top ngày</button>
<button class="sidebar-tab" data-period="monthly">Top tháng</button>
```

---

## 🎯 Comparison

### Trước (Old)

```
┌─────────────────────────────────┐
│  HEADER                         │
│  [Top ngày][Top tuần][Top tháng]│
│  Banner                         │
├─────────────────────────────────┤
│  ┌───┐ ┌───┐ ┌───┐ ┌───┐       │
│  │   │ │   │ │   │ │   │       │
│  └───┘ └───┘ └───┘ └───┘       │
│                                 │
│  ┌───┐ ┌───┐ ┌───┐ ┌───┐       │
│  │   │ │   │ │   │ │   │       │
│  └───┘ └───┘ └───┘ └───┘       │
│                                 │
│  [Pagination]                   │
└─────────────────────────────────┘
```

### Sau (New)

```
┌───────────────────────────────────────────┐
│  HEADER + TABS + BANNER                   │
├────────────────────────┬──────────────────┤
│  MAIN CONTENT          │  SIDEBAR         │
│  ┌───┐ ┌───┐ ┌───┐    │  ┌─────────────┐ │
│  │   │ │   │ │   │    │  │ TOP TRUYỆN  │ │
│  └───┘ └───┘ └───┘    │  │ [Tabs]      │ │
│                        │  │ 1. Story    │ │
│  ┌───┐ ┌───┐ ┌───┐    │  │ 2. Story    │ │
│  │   │ │   │ │   │    │  │ 3. Story    │ │
│  └───┘ └───┘ └───┘    │  │ ...         │ │
│                        │  └─────────────┘ │
│  [Pagination]          │  (sticky)        │
└────────────────────────┴──────────────────┘
```

---

## ✨ Summary

**Layout:**
- ✅ 2 columns: Main (70%) + Sidebar (30%)
- ✅ Responsive: Mobile = 1 column

**Main Content:**
- ✅ Grid stories
- ✅ Filter tabs
- ✅ Pagination

**Sidebar:**
- ✅ Top 10 stories
- ✅ 3 tabs: ngày/tuần/tháng
- ✅ AJAX loading
- ✅ Sticky position

**Files:**
- `templates/taxonomy-category-story.php` (UPDATED)
- `includes/class-plugin.php` (UPDATED)

---

**Version:** 1.1.0  
**Date:** December 6, 2025  
**Status:** ✅ Ready to deploy

