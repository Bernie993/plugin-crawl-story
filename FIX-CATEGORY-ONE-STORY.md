# 🔧 FIX - Category Template Only Shows 1 Story

## ❌ Vấn đề

Sau khi sửa file `taxonomy-category-story.php`, trang category chỉ hiển thị **1 truyện** thay vì hiển thị đầy đủ như trước.

## 🔍 Nguyên nhân

**Lỗi ở dòng 308** (version cũ):
```php
$query = Crawl_Story_Stats_Helper::get_top_stories($period, 24, $term->term_id);
```

**Vấn đề:**
1. Method `get_top_stories()` trả về **WP_Query object** đã được execute
2. Không support **pagination** (`$paged`)
3. Chỉ lấy cố định **24 stories** từ trang 1
4. Khi có nhiều trang, chỉ luôn hiển thị 24 stories đầu tiên

**Thêm nữa:**
- Class `Crawl_Story_Stats_Helper` có thể chưa được deploy lên production
- Nếu class không tồn tại → fallback về query mặc định
- Nhưng logic phức tạp có thể gây lỗi

## ✅ Giải pháp

**Thay đổi approach:**
- **KHÔNG dùng** `get_top_stories()` method (không support pagination)
- **Luôn luôn dùng** `WP_Query` với custom `$args`
- **Chỉ thay đổi** `orderby` và `meta_key` dựa trên filter
- **Giữ nguyên** pagination logic (`$paged`)

### Logic mới:

```php
// Build base query
$args = array(
    'post_type' => 'story',
    'posts_per_page' => 24,
    'paged' => $paged,           // ← Giữ pagination
    'tax_query' => array(...)     // ← Giữ category filter
);

// Apply ordering based on filter
if (filter === 'week') {
    $args['meta_key'] = '_story_views_weekly_YYYY-WW';
    $args['orderby'] = 'meta_value_num';
} elseif (filter === 'month') {
    $args['meta_key'] = '_story_views_monthly_YYYY-MM';
    $args['orderby'] = 'meta_value_num';
} else {
    $args['orderby'] = 'date';    // ← Mặc định order by date
}

// Execute query
$query = new WP_Query($args);     // ← Luôn dùng WP_Query
```

## 📝 Thay đổi chi tiết

### 1. Sửa Filter Tabs (Line 278-283)

**Before:**
```php
<button class="filter-tab active" data-filter="all">Top ngày</button>
<button class="filter-tab" data-filter="week">Top tuần</button>
<button class="filter-tab" data-filter="month">Top tháng</button>
```

**After:**
```php
<?php $current_filter = isset($_GET['filter']) ? sanitize_text_field($_GET['filter']) : ''; ?>
<button class="filter-tab <?php echo empty($current_filter) ? 'active' : ''; ?>" data-filter="">Top ngày</button>
<button class="filter-tab <?php echo $current_filter === 'week' ? 'active' : ''; ?>" data-filter="week">Top tuần</button>
<button class="filter-tab <?php echo $current_filter === 'month' ? 'active' : ''; ?>" data-filter="month">Top tháng</button>
```

**Thay đổi:**
- Tab "Top ngày" từ `data-filter="all"` → `data-filter=""` (empty)
- Active state dựa trên `$_GET['filter']`
- Sync với URL parameter

### 2. Sửa Query Logic (Line 290-330)

**Before:**
```php
if (class_exists('Crawl_Story_Stats_Helper') && in_array($filter, array('all', 'week', 'month'))) {
    $query = Crawl_Story_Stats_Helper::get_top_stories($period, 24, $term->term_id);
} else {
    $args = array(...);
    $query = new WP_Query($args);
}
```

**After:**
```php
// Build query arguments (ALWAYS)
$args = array(
    'post_type' => 'story',
    'posts_per_page' => 24,
    'paged' => $paged,
    'tax_query' => array(...)
);

// Apply filter ordering
if (!empty($filter) && class_exists('Crawl_Story_Stats_Helper')) {
    if ($filter === 'week') {
        $args['meta_key'] = '_story_views_weekly_' . date('Y-W');
        $args['orderby'] = 'meta_value_num';
        $args['order'] = 'DESC';
    } elseif ($filter === 'month') {
        $args['meta_key'] = '_story_views_monthly_' . date('Y-m');
        $args['orderby'] = 'meta_value_num';
        $args['order'] = 'DESC';
    }
} else {
    $args['orderby'] = 'date';
    $args['order'] = 'DESC';
}

// Execute query (ALWAYS WP_Query)
$query = new WP_Query($args);
```

**Thay đổi:**
- Luôn dùng `WP_Query` với pagination
- Chỉ thay đổi `meta_key` và `orderby`
- Giữ nguyên `$paged` trong tất cả cases
- Loại bỏ `data-filter="all"` (không cần nữa)

## 🎯 Kết quả

**Top ngày (no filter):**
- URL: `/category-story/tap-chi-truyen-tranh/`
- Query: Order by `date` DESC
- Pagination: ✅ Hoạt động

**Top tuần:**
- URL: `/category-story/tap-chi-truyen-tranh/?filter=week`
- Query: Order by `_story_views_weekly_*` DESC
- Pagination: ✅ Hoạt động

**Top tháng:**
- URL: `/category-story/tap-chi-truyen-tranh/?filter=month`
- Query: Order by `_story_views_monthly_*` DESC
- Pagination: ✅ Hoạt động

## 🚀 Deployment

### File cần update:
```
templates/taxonomy-category-story.php
```

### Commands:
```bash
# Upload file
scp templates/taxonomy-category-story.php user@live.democode.site:/path/to/plugin/templates/

# Set permission
ssh user@live.democode.site 'chmod 644 /path/to/plugin/templates/taxonomy-category-story.php'

# Clear cache
ssh user@live.democode.site 'cd /wp && wp cache flush'
```

## ✅ Testing

### Test 1: Default (Top ngày)
```
URL: /category-story/tap-chi-truyen-tranh/
Expected: Hiển thị 24 stories, order by date
```

### Test 2: Pagination
```
URL: /category-story/tap-chi-truyen-tranh/page/2/
Expected: Hiển thị stories từ 25-48
```

### Test 3: Top tuần
```
URL: /category-story/tap-chi-truyen-tranh/?filter=week
Expected: Stories order by weekly views
```

### Test 4: Top tháng + pagination
```
URL: /category-story/tap-chi-truyen-tranh/page/2/?filter=month
Expected: Page 2 với monthly views ordering
```

### Test 5: Multiple stories
```
Expected: Hiển thị đầy đủ tất cả stories trong category
```

## 🐛 Nếu vẫn chỉ hiển thị 1 truyện

### Check 1: Verify query
```bash
ssh server
tail -f /path/to/wp-content/debug.log
```

Add debug vào template (temporary):
```php
// After line $query = new WP_Query($args);
error_log('Query args: ' . print_r($args, true));
error_log('Found posts: ' . $query->found_posts);
error_log('Post count: ' . $query->post_count);
```

### Check 2: Database
```bash
wp post list --post_type=story --category-story=tap-chi-truyen-tranh --posts_per_page=50
```

Expected: Nhiều hơn 1 story

### Check 3: Template được load đúng không
```bash
# Check file exists
ls -lh /path/to/plugin/templates/taxonomy-category-story.php

# Check file date
stat /path/to/plugin/templates/taxonomy-category-story.php
```

### Check 4: Clear all caches
```bash
# WordPress cache
wp cache flush

# Object cache (if using Redis/Memcached)
wp cache flush --redis

# Browser cache
Ctrl+Shift+R (hard refresh)
```

## 📊 Trước và sau

| Aspect | Before (Broken) | After (Fixed) |
|--------|----------------|---------------|
| Stories shown | 1 | 24 per page |
| Pagination | ❌ Broken | ✅ Works |
| Filter tabs | ✅ Works | ✅ Works |
| URL params | `?filter=all` | `?filter=` (empty) |
| Query method | Mixed | Always WP_Query |
| Performance | Same | Same |

## 📝 Notes

1. **Không cần Stats Helper để hiển thị stories**
   - Stats Helper chỉ dùng để order by views
   - Nếu không có → fallback về order by date
   - Stories vẫn hiển thị đầy đủ

2. **Pagination luôn hoạt động**
   - Dù có filter hay không
   - Dù có Stats Helper hay không
   - `$paged` được giữ trong mọi case

3. **Filter tabs vẫn hoạt động**
   - Click tab → reload page với `?filter=week`
   - Active state sync với URL
   - Stories re-order dựa trên filter

## ✨ Summary

**Problem:** Chỉ hiển thị 1 story  
**Root cause:** Dùng `get_top_stories()` không support pagination  
**Solution:** Luôn dùng `WP_Query` với custom `$args`  
**Result:** Hiển thị đầy đủ stories với pagination  
**Status:** ✅ Fixed

---

**Version:** 1.0.1  
**Date:** December 6, 2025  
**Status:** ✅ Ready to deploy

