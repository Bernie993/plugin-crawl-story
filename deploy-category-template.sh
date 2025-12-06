#!/bin/bash

# Script để deploy template lên production server
# Sử dụng: ./deploy-category-template.sh

# Màu sắc cho output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
NC='\033[0m' # No Color

echo -e "${GREEN}=== Deploy Category Template ===${NC}\n"

# Kiểm tra file tồn tại
TEMPLATE_FILE="templates/taxonomy-category-story.php"

if [ ! -f "$TEMPLATE_FILE" ]; then
    echo -e "${RED}❌ Không tìm thấy file: $TEMPLATE_FILE${NC}"
    exit 1
fi

echo -e "${YELLOW}File cần deploy:${NC}"
echo "  - $TEMPLATE_FILE"
echo ""

# Hướng dẫn user
echo -e "${YELLOW}📝 Hướng dẫn deploy:${NC}\n"

echo "1️⃣  Kết nối SSH vào server production:"
echo -e "${GREEN}ssh user@live.democode.site${NC}\n"

echo "2️⃣  Tạo thư mục backup (nếu chưa có):"
echo -e "${GREEN}mkdir -p /path/to/backups/$(date +%Y%m%d)${NC}\n"

echo "3️⃣  Backup template cũ (nếu có):"
echo -e "${GREEN}cp /path/to/wp-content/plugins/plugin-crawl-story/templates/taxonomy-category-story.php /path/to/backups/$(date +%Y%m%d)/ 2>/dev/null || echo 'No old file to backup'${NC}\n"

echo "4️⃣  Upload file mới từ máy local:"
echo -e "${GREEN}scp $TEMPLATE_FILE user@live.democode.site:/path/to/wp-content/plugins/plugin-crawl-story/templates/${NC}\n"

echo "5️⃣  Set permissions cho file:"
echo -e "${GREEN}ssh user@live.democode.site 'chmod 644 /path/to/wp-content/plugins/plugin-crawl-story/templates/taxonomy-category-story.php'${NC}\n"

echo "6️⃣  Clear WordPress cache:"
echo -e "${GREEN}ssh user@live.democode.site 'cd /path/to/wp && wp cache flush'${NC}\n"

echo "7️⃣  Test kết quả:"
echo -e "${GREEN}curl -I https://live.democode.site/category-story/manga/${NC}\n"

echo -e "${YELLOW}📋 Kiểm tra checklist:${NC}"
echo "  ☐ Đã backup file cũ"
echo "  ☐ Đã upload file mới"
echo "  ☐ Đã set permissions đúng (644)"
echo "  ☐ Đã clear cache"
echo "  ☐ Đã test trên browser"
echo ""

echo -e "${GREEN}✅ Xong! Chạy các lệnh trên để deploy.${NC}"

