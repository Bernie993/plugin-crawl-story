#!/bin/bash

# ================================================================
# COMPLETE DEPLOYMENT COMMANDS - Category Template
# ================================================================
# 
# Instructions: 
# 1. Update the variables below with your server info
# 2. Run this script: ./complete-deploy.sh
# 3. Or copy-paste commands one by one
#
# ================================================================

# ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
# 🔧 CONFIGURATION - UPDATE THESE VALUES
# ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━

SERVER_USER="user"
SERVER_HOST="live.democode.site"
PLUGIN_PATH="/var/www/html/wp-content/plugins/plugin-crawl-story"
WP_PATH="/var/www/html"
LOCAL_PATH="/Users/quy.nguyen/Desktop/dualeotruyenpp.com"

# ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
# 📦 STEP 1: CREATE BACKUP
# ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━

echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━"
echo "📦 STEP 1: Creating backup..."
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━"

BACKUP_DATE=$(date +%Y%m%d_%H%M%S)
BACKUP_DIR="backup_${BACKUP_DATE}"

ssh ${SERVER_USER}@${SERVER_HOST} << EOF
    mkdir -p ${PLUGIN_PATH}/backups/${BACKUP_DIR}
    
    # Backup existing files if they exist
    [ -f ${PLUGIN_PATH}/templates/taxonomy-category-story.php ] && \
        cp ${PLUGIN_PATH}/templates/taxonomy-category-story.php ${PLUGIN_PATH}/backups/${BACKUP_DIR}/
    
    [ -f ${PLUGIN_PATH}/includes/class-stats-helper.php ] && \
        cp ${PLUGIN_PATH}/includes/class-stats-helper.php ${PLUGIN_PATH}/backups/${BACKUP_DIR}/
    
    [ -f ${PLUGIN_PATH}/includes/class-plugin.php ] && \
        cp ${PLUGIN_PATH}/includes/class-plugin.php ${PLUGIN_PATH}/backups/${BACKUP_DIR}/
    
    echo "✓ Backup created at: ${PLUGIN_PATH}/backups/${BACKUP_DIR}"
EOF

# ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
# 📤 STEP 2: UPLOAD FILES
# ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━

echo ""
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━"
echo "📤 STEP 2: Uploading files..."
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━"

echo "Uploading taxonomy-category-story.php..."
scp ${LOCAL_PATH}/templates/taxonomy-category-story.php \
    ${SERVER_USER}@${SERVER_HOST}:${PLUGIN_PATH}/templates/

echo "Uploading class-stats-helper.php..."
scp ${LOCAL_PATH}/includes/class-stats-helper.php \
    ${SERVER_USER}@${SERVER_HOST}:${PLUGIN_PATH}/includes/

echo "Uploading class-plugin.php..."
scp ${LOCAL_PATH}/includes/class-plugin.php \
    ${SERVER_USER}@${SERVER_HOST}:${PLUGIN_PATH}/includes/

echo "✓ All files uploaded"

# ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
# 🔐 STEP 3: SET PERMISSIONS
# ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━

echo ""
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━"
echo "🔐 STEP 3: Setting permissions..."
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━"

ssh ${SERVER_USER}@${SERVER_HOST} << EOF
    chmod 644 ${PLUGIN_PATH}/templates/taxonomy-category-story.php
    chmod 644 ${PLUGIN_PATH}/includes/class-stats-helper.php
    chmod 644 ${PLUGIN_PATH}/includes/class-plugin.php
    
    echo "✓ Permissions set to 644"
    
    # Verify permissions
    echo ""
    echo "Verifying permissions:"
    ls -lh ${PLUGIN_PATH}/templates/taxonomy-category-story.php
    ls -lh ${PLUGIN_PATH}/includes/class-stats-helper.php
    ls -lh ${PLUGIN_PATH}/includes/class-plugin.php
EOF

# ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
# 🧹 STEP 4: CLEAR CACHE
# ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━

echo ""
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━"
echo "🧹 STEP 4: Clearing cache..."
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━"

ssh ${SERVER_USER}@${SERVER_HOST} << EOF
    cd ${WP_PATH}
    
    # Try WP-CLI first
    if command -v wp &> /dev/null; then
        echo "Using WP-CLI..."
        wp cache flush --allow-root
        echo "✓ Cache flushed via WP-CLI"
    else
        echo "WP-CLI not found, using PHP..."
        php -r "require 'wp-load.php'; wp_cache_flush(); echo '✓ Cache flushed via PHP\n';"
    fi
EOF

# ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
# ✅ STEP 5: VERIFY INSTALLATION
# ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━

echo ""
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━"
echo "✅ STEP 5: Verifying installation..."
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━"

ssh ${SERVER_USER}@${SERVER_HOST} << EOF
    cd ${WP_PATH}
    
    echo "Checking files exist..."
    [ -f ${PLUGIN_PATH}/templates/taxonomy-category-story.php ] && echo "✓ Template file exists" || echo "✗ Template file missing"
    [ -f ${PLUGIN_PATH}/includes/class-stats-helper.php ] && echo "✓ Stats helper exists" || echo "✗ Stats helper missing"
    [ -f ${PLUGIN_PATH}/includes/class-plugin.php ] && echo "✓ Plugin class exists" || echo "✗ Plugin class missing"
    
    echo ""
    echo "Checking PHP class loads..."
    if command -v wp &> /dev/null; then
        wp eval 'echo class_exists("Crawl_Story_Stats_Helper") ? "✓ Stats Helper class loaded\n" : "✗ Stats Helper class NOT loaded\n";' --allow-root
    fi
    
    echo ""
    echo "Listing categories..."
    if command -v wp &> /dev/null; then
        wp term list category-story --fields=term_id,name,slug --format=table --allow-root
    fi
EOF

# ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
# 🧪 STEP 6: TEST ENDPOINTS
# ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━

echo ""
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━"
echo "🧪 STEP 6: Testing endpoints..."
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━"

# Get list of categories from server
CATEGORIES=$(ssh ${SERVER_USER}@${SERVER_HOST} "cd ${WP_PATH} && wp term list category-story --field=slug --allow-root 2>/dev/null" | head -3)

if [ ! -z "$CATEGORIES" ]; then
    echo "Testing category pages..."
    for cat in $CATEGORIES; do
        URL="https://${SERVER_HOST}/category-story/${cat}/"
        echo -n "Testing: $URL ... "
        HTTP_CODE=$(curl -s -o /dev/null -w "%{http_code}" "$URL")
        if [ "$HTTP_CODE" == "200" ]; then
            echo "✓ (HTTP $HTTP_CODE)"
        else
            echo "✗ (HTTP $HTTP_CODE)"
        fi
    done
else
    echo "No categories found to test"
fi

# ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
# 📊 DEPLOYMENT SUMMARY
# ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━

echo ""
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━"
echo "📊 DEPLOYMENT SUMMARY"
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━"

echo ""
echo "✅ Deployment completed!"
echo ""
echo "Backup location: ${PLUGIN_PATH}/backups/${BACKUP_DIR}"
echo ""
echo "Next steps:"
echo "  1. Open browser and visit category pages"
echo "  2. Test filter tabs (Top ngày, tuần, tháng)"
echo "  3. Check responsive design on mobile"
echo "  4. Verify view tracking is working"
echo ""
echo "Test URLs:"
if [ ! -z "$CATEGORIES" ]; then
    for cat in $CATEGORIES; do
        echo "  - https://${SERVER_HOST}/category-story/${cat}/"
    done
else
    echo "  - https://${SERVER_HOST}/category-story/[category-slug]/"
fi
echo ""
echo "Documentation:"
echo "  - QUICK-START-CATEGORY.md - Quick reference"
echo "  - CATEGORY-IMPLEMENTATION-SUMMARY.md - Full docs"
echo "  - CATEGORY-TEMPLATE-README.md - Detailed guide"
echo "  - VISUAL-DESIGN-REFERENCE.md - Design specs"
echo ""
echo "If issues occur:"
echo "  - Check: tail -f ${WP_PATH}/wp-content/debug.log"
echo "  - Rollback: cp ${PLUGIN_PATH}/backups/${BACKUP_DIR}/* back to original locations"
echo ""
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━"

