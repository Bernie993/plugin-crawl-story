#!/bin/bash

# =======================================================================
# DEBUG SCRIPT - Kiểm tra chapters của stories
# =======================================================================

echo "=========================================="
echo "   KIỂM TRA CHAPTERS CỦA STORIES"
echo "=========================================="
echo ""

# Lấy Story ID mới nhất
echo "1. Lấy Story ID mới nhất..."
STORY_ID=$(wp post list --post_type=story --posts_per_page=1 --orderby=date --order=DESC --format=ids --path=/www/wwwroot/dualeotruyenpp.com)

if [ -z "$STORY_ID" ]; then
    echo "❌ Không tìm thấy story nào!"
    exit 1
fi

echo "✓ Story ID: $STORY_ID"
echo ""

# Lấy tên story
echo "2. Lấy thông tin story..."
STORY_TITLE=$(wp post get $STORY_ID --field=post_title --path=/www/wwwroot/dualeotruyenpp.com)
echo "   Tên: $STORY_TITLE"
echo ""

# Kiểm tra chapters count
echo "3. Kiểm tra chapters count..."
CHAPTERS_COUNT=$(wp post meta get $STORY_ID _story_chapters_count --path=/www/wwwroot/dualeotruyenpp.com)

if [ -z "$CHAPTERS_COUNT" ]; then
    echo "   ❌ KHÔNG CÓ CHAPTERS (metadata trống)"
else
    echo "   ✓ Chapters count: $CHAPTERS_COUNT"
fi
echo ""

# Đếm số chapter posts thực tế
echo "4. Đếm chapter posts trong DB..."
CHAPTER_POSTS_COUNT=$(wp post list --post_type=story-chapter --post_parent=$STORY_ID --format=count --path=/www/wwwroot/dualeotruyenpp.com)
echo "   Chapter posts: $CHAPTER_POSTS_COUNT"
echo ""

# So sánh
echo "5. So sánh kết quả..."
if [ "$CHAPTERS_COUNT" = "$CHAPTER_POSTS_COUNT" ]; then
    echo "   ✓ KHỚP! Metadata và DB đều có $CHAPTERS_COUNT chapters"
else
    echo "   ❌ KHÔNG KHỚP!"
    echo "   - Metadata: $CHAPTERS_COUNT chapters"
    echo "   - DB có: $CHAPTER_POSTS_COUNT chapter posts"
    echo "   → Cần chạy lại crawl hoặc process missing chapters"
fi
echo ""

# Hiển thị 5 chapters đầu tiên
echo "6. Hiển thị 5 chapters đầu tiên..."
wp post list --post_type=story-chapter --post_parent=$STORY_ID --posts_per_page=5 --format=table --path=/www/wwwroot/dualeotruyenpp.com
echo ""

# Kiểm tra chapter có images không
echo "7. Kiểm tra chapter đầu tiên có images không..."
FIRST_CHAPTER_ID=$(wp post list --post_type=story-chapter --post_parent=$STORY_ID --posts_per_page=1 --format=ids --path=/www/wwwroot/dualeotruyenpp.com)

if [ -n "$FIRST_CHAPTER_ID" ]; then
    IMAGES_COUNT=$(wp post meta get $FIRST_CHAPTER_ID _chapter_images_count --path=/www/wwwroot/dualeotruyenpp.com)
    CONTENT_LENGTH=$(wp post get $FIRST_CHAPTER_ID --field=post_content --path=/www/wwwroot/dualeotruyenpp.com | wc -c)
    
    echo "   Chapter ID: $FIRST_CHAPTER_ID"
    echo "   Images count: ${IMAGES_COUNT:-0}"
    echo "   Content length: $CONTENT_LENGTH bytes"
    
    if [ "$CONTENT_LENGTH" -gt 1000 ]; then
        echo "   ✓ Chapter có nội dung"
    else
        echo "   ❌ Chapter KHÔNG có nội dung (hoặc rất ít)"
    fi
else
    echo "   ❌ Không tìm thấy chapter nào"
fi
echo ""

echo "=========================================="
echo "   HOÀN THÀNH!"
echo "=========================================="

