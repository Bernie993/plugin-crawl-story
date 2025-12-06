# ✅ CHECKLIST - Featured Image Fix

## 📦 1. Deploy Code
- [ ] Upload hoặc git pull code mới lên server
- [ ] Verify files đã được update:
  - `includes/class-crawler.php`
  - `includes/class-image-downloader.php`
  - `test-featured-image-web.php`
  - `view-logs.php`
  - `test-crawl-single.php`

## 🧪 2. Run Tests

### Test 1: System Check
- [ ] Truy cập: https://dualeotruyenpp.com/wp-content/plugins/plugin-crawl-story/test-featured-image-web.php
- [ ] Kết quả TEST 1: ✓ Classes exist
- [ ] Kết quả TEST 2: ✓ Post type supports thumbnails
- [ ] Kết quả TEST 3: ✓ Upload directory writable
- [ ] Kết quả TEST 4: Xem số stories có/không có featured image
- [ ] Kết quả TEST 5: ✓ Test download success
- [ ] Kết quả TEST 6: ✓ Debug logging enabled

### Test 2: Crawl Single Story
- [ ] Truy cập: https://dualeotruyenpp.com/wp-content/plugins/plugin-crawl-story/test-crawl-single.php?slug=dinh-menh-nham
- [ ] Crawl thành công
- [ ] Featured image hiển thị trong kết quả
- [ ] Click "Edit Story" link để xem trong WordPress admin
- [ ] Featured image có trong sidebar bên phải

### Test 3: Check Logs
- [ ] Truy cập: https://dualeotruyenpp.com/wp-content/plugins/plugin-crawl-story/view-logs.php
- [ ] Thấy logs có 📸 emoji
- [ ] Thấy logs có ✓ (success)
- [ ] KHÔNG thấy ❌ (errors)

## 📋 3. Verify in WordPress Admin

- [ ] Login WordPress admin: https://dualeotruyenpp.com/wp-admin
- [ ] Vào Posts > Stories > All Stories
- [ ] Mở một story vừa crawl
- [ ] Featured Image có trong sidebar bên phải
- [ ] Click "Set featured image" nếu muốn xem image
- [ ] Image hiển thị đúng

## 📸 4. Collect Screenshots

Chụp lại screenshots của:
- [ ] test-featured-image-web.php (all tests)
- [ ] test-crawl-single.php (showing featured image)
- [ ] view-logs.php (showing successful logs)
- [ ] WordPress admin story edit page (showing featured image sidebar)

Hoặc đơn giản:
- [ ] Confirm: Featured image đã work? YES / NO

## 📤 5. Send Results

Gửi cho tôi:
- [ ] Screenshots (nếu có)
- [ ] Hoặc copy/paste logs quan trọng
- [ ] Hoặc chỉ cần confirm: "Featured image đã work" ✅

## 🔧 Troubleshooting (nếu có lỗi)

### Nếu test-featured-image-web.php báo lỗi:

❌ Upload directory not writable:
```bash
chmod 755 -R /www/wwwroot/dualeotruyenpp.com/wp-content/uploads
```

❌ Debug logging not enabled:
→ Add to wp-config.php:
```php
define('WP_DEBUG', true);
define('WP_DEBUG_LOG', true);
define('WP_DEBUG_DISPLAY', false);
```

❌ Test download failed:
→ Check network/firewall/SSL
→ Send error message to me

### Nếu crawl OK nhưng không có featured image:

1. Check logs trong view-logs.php
2. Tìm các dòng có:
   - ⚠️ No thumb_url found → API không có thumb_url
   - ❌ Failed to download → Lỗi download
   - ❌ set_post_thumbnail failed → Lỗi set (rare)
3. Gửi logs cho tôi

---

## ✨ Success Criteria

Coi như THÀNH CÔNG khi:
- ✅ test-featured-image-web.php: All tests pass
- ✅ test-crawl-single.php: Featured image appears
- ✅ view-logs.php: Shows 📸 and ✓ logs
- ✅ WordPress admin: Featured image visible

Nếu đạt được 4 điều trên → HOÀN THÀNH! 🎉

---

## 📞 Need Help?

Nếu gặp vấn đề:
1. Check tất cả boxes trên
2. Note lại box nào FAIL
3. Screenshot hoặc copy error message
4. Gửi cho tôi

Tôi sẽ debug tiếp dựa trên thông tin bạn cung cấp.

---

**Created:** 2024-12-06  
**Status:** Ready to test  
**Files:** 8 files updated/created

