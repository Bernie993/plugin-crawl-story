#!/bin/bash

# =======================================================================
# WATCH LOGS - Theo dõi logs real-time khi crawl
# =======================================================================

echo "=========================================="
echo "   THEO DÕI LOGS REAL-TIME"
echo "=========================================="
echo ""
echo "Đang theo dõi logs... (Ctrl+C để dừng)"
echo ""

# Theo dõi logs và filter
tail -f /www/wwwroot/dualeotruyenpp.com/wp-content/debug.log | grep --line-buffered -E "PHASE|save_chapters|Processing chapter|Saved metadata|Created new chapter|Chapter exists|Total chapters|Story [0-9]+/[0-9]+|FINAL"

