#!/bin/bash

# Script để test category template trên production server
# Run: ./test-category-template.sh

# Colors
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
BLUE='\033[0;34m'
NC='\033[0m' # No Color

echo -e "${GREEN}╔════════════════════════════════════════╗${NC}"
echo -e "${GREEN}║  Category Template Test Suite         ║${NC}"
echo -e "${GREEN}╔════════════════════════════════════════╗${NC}\n"

# Thông tin server (user cần điền)
echo -e "${YELLOW}⚠️  Vui lòng cập nhật thông tin server trong script này trước khi chạy!${NC}\n"

SERVER_USER="user"
SERVER_HOST="live.democode.site"
SERVER_PATH="/path/to/wp-content/plugins/plugin-crawl-story"
WP_PATH="/path/to/wp"

echo -e "${BLUE}Server: ${SERVER_USER}@${SERVER_HOST}${NC}"
echo -e "${BLUE}Plugin Path: ${SERVER_PATH}${NC}\n"

# Test 1: Kiểm tra file tồn tại
echo -e "${YELLOW}Test 1: Kiểm tra files đã được upload...${NC}"

FILES=(
    "templates/taxonomy-category-story.php"
    "includes/class-stats-helper.php"
    "includes/class-plugin.php"
)

for file in "${FILES[@]}"; do
    echo -n "  Checking $file... "
    # Uncomment để test thật:
    # ssh ${SERVER_USER}@${SERVER_HOST} "test -f ${SERVER_PATH}/${file}" && echo -e "${GREEN}✓${NC}" || echo -e "${RED}✗${NC}"
    echo -e "${YELLOW}(Chưa test - uncomment dòng ssh)${NC}"
done

# Test 2: Kiểm tra permissions
echo -e "\n${YELLOW}Test 2: Kiểm tra file permissions...${NC}"

for file in "${FILES[@]}"; do
    echo -n "  Checking $file permissions... "
    # Uncomment để test thật:
    # PERMS=$(ssh ${SERVER_USER}@${SERVER_HOST} "stat -c '%a' ${SERVER_PATH}/${file}")
    # if [ "$PERMS" == "644" ]; then
    #     echo -e "${GREEN}✓ ($PERMS)${NC}"
    # else
    #     echo -e "${RED}✗ ($PERMS - should be 644)${NC}"
    # fi
    echo -e "${YELLOW}(Chưa test - uncomment dòng ssh)${NC}"
done

# Test 3: Kiểm tra class đã được load
echo -e "\n${YELLOW}Test 3: Kiểm tra class Stats Helper đã được load...${NC}"
echo -n "  Checking Crawl_Story_Stats_Helper class... "
# Uncomment để test thật:
# ssh ${SERVER_USER}@${SERVER_HOST} "cd ${WP_PATH} && wp eval 'echo class_exists(\"Crawl_Story_Stats_Helper\") ? \"yes\" : \"no\";'" 2>/dev/null | grep -q "yes" && echo -e "${GREEN}✓${NC}" || echo -e "${RED}✗${NC}"
echo -e "${YELLOW}(Chưa test - uncomment dòng ssh)${NC}"

# Test 4: List categories
echo -e "\n${YELLOW}Test 4: Liệt kê categories có sẵn...${NC}"
# Uncomment để test thật:
# ssh ${SERVER_USER}@${SERVER_HOST} "cd ${WP_PATH} && wp term list category-story --fields=term_id,name,slug --format=table" 2>/dev/null
echo -e "${YELLOW}(Chưa test - uncomment dòng ssh)${NC}"

# Test 5: Kiểm tra template được sử dụng
echo -e "\n${YELLOW}Test 5: Kiểm tra template có được load không...${NC}"
# Uncomment để test thật:
# CATEGORIES=$(ssh ${SERVER_USER}@${SERVER_HOST} "cd ${WP_PATH} && wp term list category-story --field=slug" 2>/dev/null)
# for cat in $CATEGORIES; do
#     echo -n "  Testing category: $cat... "
#     RESPONSE=$(curl -s -o /dev/null -w "%{http_code}" "https://${SERVER_HOST}/category-story/${cat}/")
#     if [ "$RESPONSE" == "200" ]; then
#         echo -e "${GREEN}✓ (HTTP $RESPONSE)${NC}"
#     else
#         echo -e "${RED}✗ (HTTP $RESPONSE)${NC}"
#     fi
# done
echo -e "${YELLOW}(Chưa test - uncomment dòng curl)${NC}"

# Test 6: Kiểm tra view count có hoạt động
echo -e "\n${YELLOW}Test 6: Kiểm tra view tracking...${NC}"
echo -n "  Checking if view tracking hooks are registered... "
# Uncomment để test thật:
# ssh ${SERVER_USER}@${SERVER_HOST} "cd ${WP_PATH} && wp eval 'echo has_action(\"wp\", array(\"Crawl_Story_Stats_Helper\", \"maybe_track_view\")) !== false ? \"yes\" : \"no\";'" 2>/dev/null | grep -q "yes" && echo -e "${GREEN}✓${NC}" || echo -e "${RED}✗${NC}"
echo -e "${YELLOW}(Chưa test - uncomment dòng ssh)${NC}"

# Test 7: Sample view counts
echo -e "\n${YELLOW}Test 7: Sample view counts từ database...${NC}"
# Uncomment để test thật:
# ssh ${SERVER_USER}@${SERVER_HOST} "cd ${WP_PATH} && wp post list --post_type=story --fields=ID,title --posts_per_page=5 --format=table" 2>/dev/null
echo -e "${YELLOW}(Chưa test - uncomment dòng ssh)${NC}"

# Summary
echo -e "\n${GREEN}╔════════════════════════════════════════╗${NC}"
echo -e "${GREEN}║  Test Suite Complete                   ║${NC}"
echo -e "${GREEN}╚════════════════════════════════════════╝${NC}\n"

echo -e "${BLUE}📝 Các bước tiếp theo:${NC}"
echo "  1. Cập nhật thông tin server trong script này"
echo "  2. Uncomment các dòng test muốn chạy"
echo "  3. Run lại script để test"
echo "  4. Truy cập browser để xem kết quả UI"
echo ""

echo -e "${BLUE}🌐 URL để test:${NC}"
echo "  https://${SERVER_HOST}/category-story/[category-slug]/"
echo ""

echo -e "${BLUE}📚 Xem thêm tài liệu:${NC}"
echo "  - CATEGORY-TEMPLATE-README.md"
echo "  - deploy-category-template.sh"
echo ""

