# ⚡ QUICK GUIDE - Featured Image Fix

## 🎯 Làm gì bây giờ?

### Bước 1: Upload code lên server
```bash
cd /www/wwwroot/dualeotruyenpp.com/wp-content/plugins/plugin-crawl-story
git pull
```

Hoặc upload các file sau qua FTP:
- `includes/class-crawler.php`
- `includes/class-image-downloader.php`
- `test-featured-image-web.php`
- `view-logs.php`
- `test-crawl-single.php`

### Bước 2: Chạy test
Mở trình duyệt, truy cập:
```
https://dualeotruyenpp.com/wp-content/plugins/plugin-crawl-story/test-featured-image-web.php
```

Xem có lỗi gì không. Nếu tất cả đều ✓ thì OK.

### Bước 3: Test crawl 1 truyện
```
https://dualeotruyenpp.com/wp-content/plugins/plugin-crawl-story/test-crawl-single.php?slug=dinh-menh-nham
```

Xem featured image có hiển thị không.

### Bước 4: Xem logs
```
https://dualeotruyenpp.com/wp-content/plugins/plugin-crawl-story/view-logs.php
```

Tìm các dòng có 📸, ✓, ❌

### Bước 5: Gửi kết quả về
- Screenshot 3 trang trên
- Hoặc chỉ cần confirm: Featured image có work không?

---

## ❓ Nếu vẫn không work

Gửi cho tôi:
1. Screenshot của test-featured-image-web.php
2. Copy logs từ view-logs.php (các dòng có featured)
3. Mô tả vấn đề

---

## 📚 Đọc chi tiết
- `FEATURED-IMAGE-README.md` - Full documentation
- `INSTRUCTIONS-NO-WPCLI.md` - Detailed instructions

## 🔗 Quick Links

Test Suite:
https://dualeotruyenpp.com/wp-content/plugins/plugin-crawl-story/test-featured-image-web.php

View Logs:
https://dualeotruyenpp.com/wp-content/plugins/plugin-crawl-story/view-logs.php

Test Crawl:
https://dualeotruyenpp.com/wp-content/plugins/plugin-crawl-story/test-crawl-single.php?slug=dinh-menh-nham

