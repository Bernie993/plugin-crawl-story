#!/bin/bash

##############################################
# Deploy Single Story Template Script
# Description: Deploy template hiển thị chi tiết truyện lên production
##############################################

# Colors
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
BLUE='\033[0;34m'
NC='\033[0m' # No Color

# Script directory
SCRIPT_DIR="$( cd "$( dirname "${BASH_SOURCE[0]}" )" && pwd )"

echo -e "${BLUE}================================================${NC}"
echo -e "${BLUE}  Deploy Single Story Template${NC}"
echo -e "${BLUE}================================================${NC}"
echo ""

# Step 1: Check if template file exists
echo -e "${YELLOW}[Step 1]${NC} Kiểm tra file template..."
if [ ! -f "$SCRIPT_DIR/templates/single-story.php" ]; then
    echo -e "${RED}✗ Lỗi: File templates/single-story.php không tồn tại!${NC}"
    exit 1
fi
echo -e "${GREEN}✓ File template tồn tại${NC}"
echo ""

# Step 2: Check class-plugin.php
echo -e "${YELLOW}[Step 2]${NC} Kiểm tra file class-plugin.php..."
if [ ! -f "$SCRIPT_DIR/includes/class-plugin.php" ]; then
    echo -e "${RED}✗ Lỗi: File includes/class-plugin.php không tồn tại!${NC}"
    exit 1
fi
echo -e "${GREEN}✓ File class-plugin.php tồn tại${NC}"
echo ""

# Step 3: Show files to deploy
echo -e "${YELLOW}[Step 3]${NC} Danh sách files cần deploy:"
echo -e "  ${BLUE}→${NC} templates/single-story.php"
echo ""

# Step 4: Show deployment instructions
echo -e "${YELLOW}[Step 4]${NC} Hướng dẫn deploy lên production server:"
echo ""
echo -e "${GREEN}Cách 1: Sử dụng SCP (từ máy local)${NC}"
echo -e "  ${BLUE}cd $SCRIPT_DIR${NC}"
echo -e "  ${BLUE}scp templates/single-story.php user@live.democode.site:/path/to/wordpress/wp-content/plugins/dualeotruyenpp.com/templates/${NC}"
echo ""
echo -e "${GREEN}Cách 2: Sử dụng FTP/SFTP${NC}"
echo -e "  1. Kết nối FTP/SFTP đến server"
echo -e "  2. Upload file: templates/single-story.php"
echo -e "  3. Destination: wp-content/plugins/dualeotruyenpp.com/templates/"
echo ""
echo -e "${GREEN}Cách 3: Copy trực tiếp trên server${NC}"
echo -e "  1. SSH vào server: ${BLUE}ssh user@live.democode.site${NC}"
echo -e "  2. Vào thư mục plugin: ${BLUE}cd /path/to/wordpress/wp-content/plugins/dualeotruyenpp.com${NC}"
echo -e "  3. Tạo/Edit file: ${BLUE}nano templates/single-story.php${NC}"
echo -e "  4. Copy nội dung từ file local vào"
echo ""

# Step 5: Post-deployment steps
echo -e "${YELLOW}[Step 5]${NC} Các bước sau khi deploy:"
echo ""
echo -e "${GREEN}Trên Production Server:${NC}"
echo -e "  1. Kiểm tra file permissions:"
echo -e "     ${BLUE}cd /path/to/wordpress/wp-content/plugins/dualeotruyenpp.com${NC}"
echo -e "     ${BLUE}chmod 644 templates/single-story.php${NC}"
echo ""
echo -e "  2. Flush rewrite rules (nếu cần):"
echo -e "     ${BLUE}wp rewrite flush --path=/path/to/wordpress${NC}"
echo -e "     Hoặc vào: ${BLUE}WordPress Admin > Settings > Permalinks > Save${NC}"
echo ""
echo -e "  3. Clear cache (nếu có):"
echo -e "     ${BLUE}wp cache flush --path=/path/to/wordpress${NC}"
echo ""
echo -e "  4. Test template:"
echo -e "     Truy cập: ${BLUE}https://live.democode.site/story/ten-truyen-bat-ky/${NC}"
echo ""

# Step 6: Testing checklist
echo -e "${YELLOW}[Step 6]${NC} Testing Checklist:"
echo ""
echo -e "  [ ] Template hiển thị đúng trên desktop"
echo -e "  [ ] Template hiển thị đúng trên mobile"
echo -e "  [ ] Ảnh bìa hiển thị đúng"
echo -e "  [ ] Metadata hiển thị đúng (author, status, views, follows)"
echo -e "  [ ] Tags/Categories hiển thị"
echo -e "  [ ] Nút 'Đọc từ đầu' hoạt động"
echo -e "  [ ] Nút 'Đọc tập mới' hoạt động"
echo -e "  [ ] Danh sách chương hiển thị"
echo -e "  [ ] Links đến chapter hoạt động"
echo -e "  [ ] Facebook Like/Share buttons hiển thị"
echo -e "  [ ] Breadcrumb navigation đúng"
echo ""

# Step 7: Troubleshooting
echo -e "${YELLOW}[Step 7]${NC} Troubleshooting:"
echo ""
echo -e "${GREEN}Nếu template không hiển thị:${NC}"
echo -e "  1. Kiểm tra file tồn tại:"
echo -e "     ${BLUE}ls -la templates/single-story.php${NC}"
echo ""
echo -e "  2. Kiểm tra PHP errors:"
echo -e "     ${BLUE}tail -f /path/to/wordpress/wp-content/debug.log${NC}"
echo ""
echo -e "  3. Kiểm tra web server errors:"
echo -e "     ${BLUE}tail -f /var/log/nginx/error.log${NC}"
echo -e "     ${BLUE}tail -f /var/log/apache2/error.log${NC}"
echo ""
echo -e "  4. Clear all caches:"
echo -e "     - Browser cache (Ctrl+Shift+R)"
echo -e "     - WordPress cache plugin"
echo -e "     - Server cache (Redis/Memcached)"
echo ""

# Step 8: Features overview
echo -e "${YELLOW}[Step 8]${NC} Tính năng template:"
echo ""
echo -e "  ${GREEN}✓${NC} Hiển thị ảnh bìa truyện (300x400px)"
echo -e "  ${GREEN}✓${NC} Thông tin metadata đầy đủ"
echo -e "  ${GREEN}✓${NC} Tags và categories"
echo -e "  ${GREEN}✓${NC} Action buttons (Donate, Đọc, Theo dõi, Báo lỗi)"
echo -e "  ${GREEN}✓${NC} Danh sách chương với thời gian"
echo -e "  ${GREEN}✓${NC} Facebook Like/Share integration"
echo -e "  ${GREEN}✓${NC} Breadcrumb navigation"
echo -e "  ${GREEN}✓${NC} Responsive design"
echo -e "  ${GREEN}✓${NC} View tracking (tích hợp Stats Helper)"
echo -e "  ${GREEN}✓${NC} Modern dark theme"
echo ""

# Final message
echo -e "${BLUE}================================================${NC}"
echo -e "${GREEN}✓ Hoàn tất chuẩn bị deployment${NC}"
echo -e "${BLUE}================================================${NC}"
echo ""
echo -e "${YELLOW}Tài liệu chi tiết:${NC} DEPLOY-SINGLE-STORY.md"
echo ""
echo -e "${YELLOW}Lưu ý quan trọng:${NC}"
echo -e "  - Template này standalone, không cần theme hỗ trợ"
echo -e "  - Tự động tích hợp với Stats Helper (nếu có)"
echo -e "  - View counter sẽ tăng tự động khi user truy cập"
echo -e "  - Không cần cấu hình thêm"
echo ""
echo -e "${GREEN}Chúc bạn deploy thành công! 🚀${NC}"
echo ""

