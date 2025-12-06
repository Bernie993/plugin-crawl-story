# 🔧 Featured Image Fix - Complete Package

## 📦 Files Included

### Core Files (Updated)
- `includes/class-crawler.php` - Added detailed logging for featured image download
- `includes/class-image-downloader.php` - Improved error handling and verification

### Test & Debug Tools (New)
- `test-featured-image-web.php` - Web-based test suite
- `view-logs.php` - View filtered debug logs in browser
- `test-crawl-single.php` - Crawl a single story and check featured image
- `INSTRUCTIONS-NO-WPCLI.md` - Complete instructions for servers without WP-CLI

## 🚀 Quick Start (3 Steps)

### 1. Upload Files to Server
Upload these files to: `/www/wwwroot/dualeotruyenpp.com/wp-content/plugins/plugin-crawl-story/`

**Via Git:**
```bash
cd /www/wwwroot/dualeotruyenpp.com/wp-content/plugins/plugin-crawl-story
git pull
```

**Via FTP/SFTP:**
- Upload all updated files maintaining directory structure

### 2. Run Test Suite
Open in browser:
```
https://dualeotruyenpp.com/wp-content/plugins/plugin-crawl-story/test-featured-image-web.php
```

Check all tests pass ✓

### 3. Test Crawl
Option A - Crawl via test page:
```
https://dualeotruyenpp.com/wp-content/plugins/plugin-crawl-story/test-crawl-single.php?slug=dinh-menh-nham
```

Option B - Crawl via WordPress admin:
- Go to admin panel
- Use your crawl interface
- Crawl any story
- Check if featured image appears

## 🔍 Tools Overview

### 📋 test-featured-image-web.php
**Purpose:** System health check  
**URL:** `https://dualeotruyenpp.com/wp-content/plugins/plugin-crawl-story/test-featured-image-web.php`  
**Checks:**
- Classes exist
- Post type supports thumbnails
- Upload directory writable
- Existing stories status
- Test image download
- Debug logging enabled

### 📄 view-logs.php
**Purpose:** View debug logs in browser  
**URL:** `https://dualeotruyenpp.com/wp-content/plugins/plugin-crawl-story/view-logs.php`  
**Features:**
- Filters logs for featured image keywords
- Shows last 50/100/200/500 lines
- Syntax highlighting
- Real-time updates

### 🧪 test-crawl-single.php
**Purpose:** Test crawl one story  
**URL:** `https://dualeotruyenpp.com/wp-content/plugins/plugin-crawl-story/test-crawl-single.php?slug=STORY_SLUG`  
**Features:**
- Crawl single story
- Check featured image immediately
- Show all meta data
- Display image preview
- Link to edit story

## 📊 Expected Results

### If Successful (in logs):
```
📸 Downloading featured image for story #123: https://img.otruyenapi.com/...
✓ Image downloaded successfully, attachment ID: 456
✓ set_post_thumbnail() succeeded for post #123
✓ Verified: Featured image is set correctly
```

### Common Issues:

**Issue 1: No thumb_url**
```
⚠️ No thumb_url found in story detail for story #123
```
→ API doesn't return thumb_url for this story

**Issue 2: Download failed**
```
❌ Failed to download featured image: [error message]
```
→ Network/SSL/firewall/permissions issue

**Issue 3: Set failed**
```
❌ set_post_thumbnail() returned false
```
→ Post type doesn't support thumbnails (shouldn't happen)

## 🔧 Troubleshooting

### Upload Directory Not Writable
```bash
cd /www/wwwroot/dualeotruyenpp.com
chmod 755 -R wp-content/uploads
chown www-data:www-data -R wp-content/uploads
```

### Debug Logging Not Enabled
Add to `wp-config.php` (before `/* That's all, stop editing! */`):
```php
define('WP_DEBUG', true);
define('WP_DEBUG_LOG', true);
define('WP_DEBUG_DISPLAY', false);
@ini_set('display_errors', 0);
```

### Can't Download External Images
```bash
# Test from server
curl -I https://img.otruyenapi.com/uploads/comics/dinh-menh-nham-thumb.jpg
```

If blocked, may need to:
- Whitelist domain in firewall
- Fix SSL certificates
- Enable `allow_url_fopen` in PHP

## 📤 What to Send Back

After testing, please provide:

1. **Screenshot of test-featured-image-web.php** showing all test results
2. **Screenshot or copy of logs** from view-logs.php
3. **Screenshot of test-crawl-single.php** showing featured image (or not)
4. **Confirmation:** Featured image working? YES/NO

## 🎯 Success Criteria

✅ test-featured-image-web.php: All tests pass  
✅ test-crawl-single.php: Featured image appears  
✅ WordPress admin: Featured image shows in story list and edit page  
✅ view-logs.php: Shows successful download logs

## 📞 Support

If any issues:
1. Run all three test tools
2. Send screenshots + logs
3. Describe what's not working

---

## 📝 Technical Details

### What Changed?

**class-crawler.php:**
- Added logging before/after featured image download (lines 176-189, 433-446)
- Logs URL being downloaded
- Logs success/failure with attachment ID
- Logs if thumb_url is missing

**class-image-downloader.php:**
- Enhanced `set_featured_image()` method
- Logs each step of the process
- Verifies image was set correctly
- Returns attachment ID or false

### How It Works

1. Story detail is fetched from API
2. If `thumb_url` exists in response:
   - Download image to WordPress media library
   - Set as post thumbnail
   - Verify it was set
   - Log everything
3. If no `thumb_url`:
   - Log warning
   - Continue without featured image

### Logging Keywords

Search logs for:
- `📸` - Featured image download started
- `✓` - Success markers
- `❌` - Error markers
- `⚠️` - Warning markers
- `featured` - General featured image mentions
- `thumb_url` - API field
- `set_post_thumbnail` - Function calls
- `attachment` - Media library operations

---

**Good luck! 🚀**

