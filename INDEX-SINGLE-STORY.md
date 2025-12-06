# 📚 SINGLE STORY TEMPLATE - Complete Guide Index

## 🎯 Bắt đầu từ đây!

Bạn muốn làm gì? Chọn file phù hợp:

### 🚀 Tôi muốn deploy ngay!
👉 Đọc: **`SUMMARY-SINGLE-STORY.md`** (Quick overview)
👉 Chạy: **`./show-template-content.sh`** (Copy content)
👉 Follow: **`DEPLOY-SINGLE-STORY.md`** (Step-by-step)

### 📖 Tôi muốn hiểu template hoạt động thế nào
👉 Đọc: **`SINGLE-STORY-IMPLEMENTATION.md`** (Full details)

### ⚡ Tôi cần reference nhanh
👉 Đọc: **`QUICK-REFERENCE-SINGLE-STORY.md`** (Quick ref)

### 💻 Tôi cần commands để chạy
👉 Đọc: **`COMMANDS-SINGLE-STORY.md`** (All commands)

### 🧪 Tôi muốn test trước
👉 Chạy: **`php test-single-story.php`** (Run tests)

---

## 📁 Files Overview

### 🎨 Template Files
```
templates/
├── single-story.php              # ⭐ Main template (16.6 KB)
├── single-story-chapter.php      # Chapter reading template
└── taxonomy-category-story.php   # Category listing template
```

### 📚 Documentation Files
```
SUMMARY-SINGLE-STORY.md               # ⭐ START HERE - Quick overview
SINGLE-STORY-IMPLEMENTATION.md        # Full implementation guide
DEPLOY-SINGLE-STORY.md                # Deployment instructions
QUICK-REFERENCE-SINGLE-STORY.md       # Quick reference
COMMANDS-SINGLE-STORY.md              # Command reference
INDEX-SINGLE-STORY.md                 # This file
```

### 🔧 Script Files
```
deploy-single-story.sh         # ⭐ Show deployment guide
test-single-story.php          # ⭐ Test template
show-template-content.sh       # ⭐ Show content to copy
```

---

## 🎯 Common Tasks

### Task 1: Deploy lên Production
```bash
# Step 1: Show content
./show-template-content.sh

# Step 2: Copy content từ output

# Step 3: SSH to server
ssh user@live.democode.site

# Step 4: Create file và paste
cd /path/to/plugin
nano templates/single-story.php
# Paste content, Save (Ctrl+O, Enter, Ctrl+X)

# Step 5: Set permissions
chmod 644 templates/single-story.php

# Step 6: Test
# Open: https://live.democode.site/story/any-slug/
```

### Task 2: Test Template Local
```bash
# Run test suite
php test-single-story.php

# Expected output: All tests passed ✅
```

### Task 3: View Deployment Instructions
```bash
# Show full deployment guide
./deploy-single-story.sh

# Or read documentation
cat DEPLOY-SINGLE-STORY.md
```

### Task 4: Troubleshooting
```bash
# On server, check file
ls -la templates/single-story.php

# Check syntax
php -l templates/single-story.php

# View error logs
tail -f wp-content/debug.log
```

---

## 📊 Feature Checklist

### ✅ Template Features
- [x] Dark theme design (#1a1a1a background)
- [x] Responsive layout (desktop + mobile)
- [x] Story thumbnail (300x400px)
- [x] Metadata display (author, status, views, follows)
- [x] Category tags
- [x] 5 action buttons (Donate, Đọc, Theo dõi, Báo lỗi)
- [x] Chapter list (reversed order)
- [x] Breadcrumb navigation
- [x] Facebook Like/Share
- [x] View tracking (Stats Helper)
- [x] XSS protection
- [x] Lazy loading
- [x] Hover effects

### ✅ Technical Features
- [x] Standalone template
- [x] Auto-registered
- [x] Stats integration
- [x] Performance optimized
- [x] Security measures
- [x] SEO friendly

---

## 🗺️ File Relationship Map

```
┌─────────────────────────────────────────┐
│     WordPress Story Post Type           │
│         (post_type = 'story')           │
└──────────────────┬──────────────────────┘
                   │
                   │ triggers
                   ▼
┌─────────────────────────────────────────┐
│   includes/class-plugin.php             │
│   - load_single_template()              │
│   - load_template_include()             │
└──────────────────┬──────────────────────┘
                   │
                   │ loads
                   ▼
┌─────────────────────────────────────────┐
│   templates/single-story.php            │ ← YOU ARE HERE
│   - Display story details               │
│   - Show chapters                       │
│   - Track views                         │
└─────────────────────────────────────────┘
                   │
                   ├─→ Uses includes/class-stats-helper.php
                   ├─→ Gets data from wp_postmeta
                   └─→ Links to single-story-chapter.php
```

---

## 📖 Documentation Reading Order

### For First Time:
1. **`SUMMARY-SINGLE-STORY.md`** - Get overview (5 min)
2. **`DEPLOY-SINGLE-STORY.md`** - Learn how to deploy (10 min)
3. **`COMMANDS-SINGLE-STORY.md`** - See all commands (5 min)
4. **Deploy and test!** (15 min)

### For Deep Understanding:
1. **`SINGLE-STORY-IMPLEMENTATION.md`** - Full technical details
2. **`QUICK-REFERENCE-SINGLE-STORY.md`** - Keep as reference
3. Review template code: `templates/single-story.php`

### For Troubleshooting:
1. **`COMMANDS-SINGLE-STORY.md`** - Troubleshooting section
2. **`DEPLOY-SINGLE-STORY.md`** - Troubleshooting section
3. Check logs on server

---

## 🎨 Template Structure

```php
templates/single-story.php
│
├─ HTML Structure
│  ├─ <!DOCTYPE html>
│  ├─ <head> - Meta tags, title, styles
│  ├─ <body>
│  │  ├─ .single-story-container
│  │  │  ├─ .breadcrumb - Navigation
│  │  │  ├─ .story-info-section
│  │  │  │  ├─ .story-thumbnail-wrapper
│  │  │  │  │  └─ .story-thumbnail - 300x400px image
│  │  │  │  └─ .story-details
│  │  │  │     ├─ .story-title
│  │  │  │     ├─ .story-tags - Categories
│  │  │  │     ├─ .story-meta-list - Metadata
│  │  │  │     ├─ .action-buttons - 5 buttons
│  │  │  │     └─ .social-buttons - FB Like/Share
│  │  │  └─ .chapter-list-section
│  │  │     ├─ .chapter-list-header
│  │  │     └─ .chapter-list - All chapters
│  │  └─ Facebook SDK
│  └─ wp_footer()
│
├─ CSS Styles (Inline)
│  ├─ Reset & Base styles
│  ├─ Container & Layout
│  ├─ Story info section
│  ├─ Buttons & Actions
│  ├─ Chapter list
│  └─ Responsive (@media)
│
└─ PHP Logic
   ├─ Get post data
   ├─ Get metadata
   ├─ Get categories
   ├─ Track views (Stats Helper)
   ├─ Display information
   └─ Loop chapters
```

---

## 🔍 Quick Find

### "Tôi cần..."

| Need | File/Command |
|------|--------------|
| Deploy template | `./show-template-content.sh` + `DEPLOY-SINGLE-STORY.md` |
| Test template | `php test-single-story.php` |
| All commands | `COMMANDS-SINGLE-STORY.md` |
| Quick reference | `QUICK-REFERENCE-SINGLE-STORY.md` |
| Implementation details | `SINGLE-STORY-IMPLEMENTATION.md` |
| Troubleshooting | Check "Troubleshooting" in any doc |
| Change colors | Edit `.btn-*` classes in template |
| Add metadata | Edit `.story-meta-list` in template |
| Customize layout | Edit CSS in `<style>` section |

### "Gặp lỗi..."

| Error | Solution |
|-------|----------|
| Template không hiển thị | Check file exists, permissions 644 |
| PHP syntax error | Run `php -l templates/single-story.php` |
| Chapters không hiển thị | Check `_story_chapters` metadata |
| View không tăng | Check Stats Helper exists |
| CSS không load | Clear browser cache (Ctrl+Shift+R) |
| Permission denied | Run `chmod 644 templates/single-story.php` |

---

## 🎓 Learning Resources

### Understand the Code
1. Open `templates/single-story.php`
2. Read comments in code
3. Check CSS sections
4. Review PHP logic

### Understand WordPress Integration
1. Read `includes/class-plugin.php` (line 115-199)
2. See how templates are registered
3. Check filter priorities

### Understand View Tracking
1. Read `includes/class-stats-helper.php`
2. See how views are counted
3. Check database structure

---

## ✅ Deployment Checklist

### Pre-Deploy
- [x] Template created
- [x] Tests passed
- [x] Documentation complete
- [x] Scripts ready

### Deploy Steps
- [ ] Run `./show-template-content.sh`
- [ ] Copy content
- [ ] SSH to server
- [ ] Create file `templates/single-story.php`
- [ ] Paste content
- [ ] Set permissions `chmod 644`
- [ ] Test on browser

### Post-Deploy
- [ ] Verify template loads
- [ ] Check responsive design
- [ ] Test all buttons
- [ ] Verify chapter links
- [ ] Monitor view tracking
- [ ] Check error logs
- [ ] Clear caches

---

## 🆘 Support

### Documentation
- 📖 Read docs in order above
- 💻 Try commands in `COMMANDS-SINGLE-STORY.md`
- 🔍 Search this index for keywords

### Debugging
```bash
# Enable debug mode
nano wp-config.php
# Add: define('WP_DEBUG', true);

# Watch logs
tail -f wp-content/debug.log
```

### Common Issues
1. **Template not showing** → Check file path and permissions
2. **PHP errors** → Check syntax with `php -l`
3. **Missing data** → Check metadata in database
4. **CSS issues** → Clear all caches

---

## 📊 Stats

- **Total Files Created**: 7
- **Template Size**: 16.27 KB
- **Documentation**: 4 files
- **Scripts**: 3 files
- **Features Implemented**: 13+
- **Test Coverage**: 10 test cases
- **Estimated Deploy Time**: 15 minutes

---

## 🎉 Quick Start (TL;DR)

```bash
# 1. Test local
php test-single-story.php

# 2. Show content to copy
./show-template-content.sh

# 3. Copy output and SSH to server
ssh user@live.democode.site

# 4. Create file and paste
nano /path/to/plugin/templates/single-story.php

# 5. Set permissions
chmod 644 templates/single-story.php

# 6. Test
# Visit: https://live.democode.site/story/any-slug/

# 7. Done! 🎉
```

---

**Created**: December 6, 2025  
**Status**: ✅ Ready for Production  
**Version**: 1.0.0  

**Main Template**: `templates/single-story.php`  
**Main Doc**: `SUMMARY-SINGLE-STORY.md`  
**Deploy Guide**: `DEPLOY-SINGLE-STORY.md`  

**Start Deploying Now** → Follow `SUMMARY-SINGLE-STORY.md` 🚀

