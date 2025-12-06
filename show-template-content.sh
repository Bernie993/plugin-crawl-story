#!/bin/bash

##############################################
# Show template content for copy/paste
# Usage: ./show-template-content.sh
##############################################

TEMPLATE_FILE="templates/single-story.php"

echo "=========================================="
echo "  Single Story Template Content"
echo "=========================================="
echo ""
echo "File: $TEMPLATE_FILE"
echo "Size: $(wc -c < "$TEMPLATE_FILE") bytes"
echo "Lines: $(wc -l < "$TEMPLATE_FILE") lines"
echo ""
echo "=========================================="
echo "  CONTENT START"
echo "=========================================="
echo ""

cat "$TEMPLATE_FILE"

echo ""
echo "=========================================="
echo "  CONTENT END"
echo "=========================================="
echo ""
echo "Instructions:"
echo "1. Copy all content above (từ <?php đến ?>)"
echo "2. SSH vào server: ssh user@live.democode.site"
echo "3. Chạy: nano /path/to/plugin/templates/single-story.php"
echo "4. Paste nội dung vào"
echo "5. Save: Ctrl+O, Enter, Ctrl+X"
echo "6. Set permissions: chmod 644 templates/single-story.php"
echo "7. Test: https://live.democode.site/story/test-slug/"
echo ""

