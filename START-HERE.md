# 🚀 BẮT ĐẦU TẠI ĐÂY - Plugin Crawl Story

## ✅ Plugin đã được tạo thành công!

Chúc mừng! Plugin WordPress để crawl truyện tranh từ otruyenapi.com đã được tạo xong với đầy đủ tính năng bạn yêu cầu.

---

## 📦 Bạn có gì trong tay?

### Cấu trúc Plugin hoàn chỉnh:

```
plugin-crawl-story/
├── 📄 plugin-crawl-story.php       # File chính
├── 📂 includes/                     # 7 core classes
├── 📂 admin/                        # Admin UI (PHP, CSS, JS)
├── 📖 README.md                     # Hướng dẫn tổng quan
├── 🚀 DEPLOYMENT.md                 # Hướng dẫn deploy chi tiết
├── 💻 COMMANDS.md                   # Commands cụ thể để chạy
├── 📊 OVERVIEW.md                   # Tài liệu kỹ thuật
└── 👉 START-HERE.md                 # File này
```

### ✨ Tính năng đã hoàn thành:

✅ Custom Post Type "Story"  
✅ Custom Taxonomy "Category-story"  
✅ Menu admin "Crawl Story"  
✅ Giao diện chọn thể loại và đồng bộ  
✅ Crawl truyện từ API (có pagination)  
✅ Tự động download và lưu hình ảnh về server  
✅ Kiểm tra trùng lặp  
✅ Thống kê sau khi crawl  
✅ AJAX với progress bar  
✅ Error handling  
✅ Security (nonce, capability check)  

---

## 🎯 3 BƯỚC ĐỂ SỬ DỤNG

### BƯỚC 1: Tạo file ZIP

Mở Terminal và chạy:

```bash
cd /Users/quy.nguyen/Desktop/BL555
zip -r plugin-crawl-story.zip plugin-crawl-story/ -x "*.git*" -x "*.DS_Store"
```

📦 File `plugin-crawl-story.zip` sẽ được tạo ra.

---

### BƯỚC 2: Upload lên live.democode.site

**Cách đơn giản nhất (Khuyến nghị):**

1. Mở trình duyệt: `https://live.democode.site/wp-admin`
2. Login vào WordPress Admin
3. Vào: **Plugins** → **Add New** → **Upload Plugin**
4. Chọn file `plugin-crawl-story.zip`
5. Click **"Install Now"**
6. Click **"Activate Plugin"**

✅ **Xong!**

---

### BƯỚC 3: Sử dụng plugin

1. Vào menu **"Crawl Story"** (menu mới xuất hiện sau khi activate)
2. Đợi danh sách thể loại load (5-10 giây)
3. Chọn thể loại (ví dụ: "Cooking" - thể loại nhỏ để test)
4. Click nút **"Đồng bộ"**
5. Confirm trong popup
6. Đợi kết quả (1-5 phút tùy số lượng truyện)
7. Kiểm tra kết quả:
   - Thống kê: Tổng/Tạo mới/Bỏ qua/Lỗi
   - Vào **Stories** → **All Stories** để xem truyện
   - Vào **Stories** → **Story Categories** để xem chuyên mục

---

## 📚 TÀI LIỆU HƯỚNG DẪN

### Đọc theo thứ tự này:

| File | Mục đích | Dành cho |
|------|----------|----------|
| **START-HERE.md** | Bắt đầu nhanh | Mọi người ⭐ |
| **README.md** | Tổng quan và troubleshooting | User |
| **COMMANDS.md** | Commands cụ thể để chạy | User (production) ⭐⭐ |
| **DEPLOYMENT.md** | Hướng dẫn deploy chi tiết | Admin |
| **OVERVIEW.md** | Tài liệu kỹ thuật | Developer |

**Khuyến nghị:** Đọc **COMMANDS.md** nếu bạn đang deploy lên production server.

---

## 🔥 QUICK START (Copy & Paste)

```bash
# 1. Tạo ZIP
cd /Users/quy.nguyen/Desktop/BL555
zip -r plugin-crawl-story.zip plugin-crawl-story/ -x "*.git*" -x "*.DS_Store"

# 2. Upload qua WordPress Admin
# → Vào: https://live.democode.site/wp-admin
# → Plugins → Add New → Upload Plugin
# → Chọn file plugin-crawl-story.zip
# → Install Now → Activate

# 3. Test
# → Vào menu "Crawl Story"
# → Chọn "Cooking" → Đồng bộ
# → Kiểm tra kết quả
```

---

## ⚠️ LƯU Ý QUAN TRỌNG

### Trước khi bắt đầu:

1. ✅ **Backup database** trước khi crawl
2. ✅ **Test với thể loại nhỏ trước** (Cooking, One shot)
3. ✅ **Đừng crawl quá nhiều thể loại cùng lúc**
4. ✅ **Monitor server resources** (CPU, Memory, Disk)

### Yêu cầu server:

- PHP 7.2+
- WordPress 5.0+
- `allow_url_fopen` enabled
- Memory: 256M+
- Execution time: 300s+

---

## 🐛 NẾU GẶP LỖI

### Lỗi: "Plugin không hiển thị"
→ Kiểm tra cấu trúc file, đảm bảo `plugin-crawl-story.php` ở đúng vị trí

### Lỗi: "Cannot load categories"
→ Kiểm tra server có thể connect internet, test API:
```bash
curl -I https://otruyenapi.com/v1/api/the-loai
```

### Lỗi: "Cannot download images"
→ Cấp quyền thư mục uploads:
```bash
chmod 755 /path/to/wp-content/uploads/
chown -R www-data:www-data /path/to/wp-content/uploads/
```

### Lỗi: "Maximum execution time exceeded"
→ Tăng timeout trong php.ini:
```ini
max_execution_time = 300
```

### Lỗi: "Memory exhausted"
→ Tăng memory trong wp-config.php:
```php
define('WP_MEMORY_LIMIT', '256M');
define('WP_MAX_MEMORY_LIMIT', '512M');
```

**→ Chi tiết hơn trong README.md**

---

## 📊 API ENDPOINTS

Plugin sử dụng 4 API endpoints:

1. **Thể loại:** `https://otruyenapi.com/v1/api/the-loai`
2. **Danh sách truyện:** `https://otruyenapi.com/v1/api/{slug}?page={page}`
3. **Chi tiết truyện:** `https://otruyenapi.com/v1/api/truyen-tranh/{slug}`
4. **Chi tiết chapter:** `https://sv1.otruyencdn.com/v1/api/chapter/{id}`

---

## 💾 DỮ LIỆU LƯU TRỮ

### Post Type: `story`
- Title: Tên truyện
- Content: Mô tả + thông tin
- Thumbnail: Ảnh bìa
- Meta: Tác giả, trạng thái, chapters, ...

### Taxonomy: `category-story`
- Tự động tạo từ thể loại API
- Hierarchical (có thể tạo sub-category)

### Images
- Lưu vào WordPress Media Library
- Đường dẫn: `/wp-content/uploads/`
- Có meta lưu URL gốc để tránh download lại

---

## 🎨 GIAO DIỆN

### Admin Page
- **Modern design** với cards và progress bar
- **Responsive** trên mobile
- **User-friendly** với hướng dẫn rõ ràng
- **Real-time feedback** với AJAX

### Post Type UI
- Tích hợp hoàn toàn với WordPress
- Hỗ trợ REST API
- Có archive page
- Có taxonomy filter

---

## 🔐 BẢO MẬT

- ✅ Nonce verification cho AJAX
- ✅ Capability check (`manage_options`)
- ✅ Input sanitization
- ✅ SQL injection prevention (sử dụng WP functions)
- ✅ XSS prevention (escape output)
- ✅ Direct file access prevention

---

## ⚡ PERFORMANCE

### Đã tối ưu:
- Check duplicate trước khi tạo post
- Check duplicate image trước khi download
- Pagination để tránh load quá nhiều data
- Download chỉ 5 chapter đầu (có thể config)
- Set execution time limit phù hợp

### Có thể cải thiện thêm:
- Background processing với WP-Cron
- Queue system với Action Scheduler
- CDN cho images
- Lazy load images

---

## 🎓 HỌC THÊM

### Code Structure:
- **OOP Design:** Mỗi class có trách nhiệm riêng
- **WordPress Coding Standards:** Tuân thủ standards
- **Security Best Practices:** Apply đầy đủ
- **Documentation:** Comment đầy đủ trong code

### Mở rộng thêm:
- Đọc `OVERVIEW.md` để hiểu cách hoạt động
- Xem code trong các class để học WordPress development
- Tham khảo hooks để customize

---

## 📞 SUPPORT

### Nếu cần trợ giúp:

1. **Đọc tài liệu** trong các file .md
2. **Bật debug** trong wp-config.php:
   ```php
   define('WP_DEBUG', true);
   define('WP_DEBUG_LOG', true);
   ```
3. **Check logs:**
   - `/wp-content/debug.log`
   - Browser console (F12)
   - PHP error log

4. **Gửi thông tin lỗi:**
   - Error message
   - Debug log
   - Console log
   - Server info (PHP version, WP version)

---

## ✅ CHECKLIST

Trước khi deploy:
- [ ] Đã đọc START-HERE.md
- [ ] Đã đọc COMMANDS.md
- [ ] Đã backup database
- [ ] Đã test thể loại nhỏ trước

Sau khi deploy:
- [ ] Plugin active thành công
- [ ] Menu "Crawl Story" hiển thị
- [ ] Menu "Stories" hiển thị
- [ ] Load được danh sách thể loại
- [ ] Test crawl 1 thể loại thành công
- [ ] Hình ảnh được download về

---

## 🎉 KẾT LUẬN

Plugin đã sẵn sàng để sử dụng! Chỉ cần:

1. ✅ Tạo ZIP
2. ✅ Upload lên WordPress
3. ✅ Activate
4. ✅ Crawl thôi!

**Chúc bạn thành công! 🚀**

---

## 📮 NEXT STEPS

Sau khi deploy và test thành công:

1. Crawl các thể loại bạn cần
2. Customize giao diện nếu muốn
3. Tạo cron job để auto sync (optional)
4. Monitor và optimize performance
5. Enjoy! 🎊

---

**Version:** 1.0.0  
**Created:** 2025-11-20  
**Platform:** WordPress 5.0+  
**License:** GPL-2.0+

---

**📖 ĐỌC TIẾP:**
- → [COMMANDS.md](COMMANDS.md) - Commands để deploy
- → [README.md](README.md) - Hướng dẫn chi tiết
- → [OVERVIEW.md](OVERVIEW.md) - Tài liệu kỹ thuật

