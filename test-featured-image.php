<?php
/**
 * Test script to check featured image functionality
 * 
 * HOW TO USE:
 * 1. Upload file này lên server vào thư mục plugin
 * 2. Chạy: wp eval-file test-featured-image.php
 * 3. Hoặc access qua browser: yourdomain.com/wp-content/plugins/plugin-crawl-story/test-featured-image.php
 */

// Load WordPress if running standalone
if (!defined('ABSPATH')) {
    require_once('../../../wp-load.php');
}

echo "========================================\n";
echo "TEST FEATURED IMAGE FUNCTIONALITY\n";
echo "========================================\n\n";

// Test 1: Check if classes exist
echo "TEST 1: Checking if required classes exist...\n";
if (class_exists('Crawl_Story_Image_Downloader')) {
    echo "✓ Crawl_Story_Image_Downloader class exists\n";
} else {
    echo "❌ Crawl_Story_Image_Downloader class NOT found\n";
}

if (class_exists('Crawl_Story_Crawler')) {
    echo "✓ Crawl_Story_Crawler class exists\n";
} else {
    echo "❌ Crawl_Story_Crawler class NOT found\n";
}
echo "\n";

// Test 2: Check if post type supports thumbnail
echo "TEST 2: Checking if 'story' post type supports thumbnails...\n";
if (post_type_supports('story', 'thumbnail')) {
    echo "✓ Story post type supports thumbnails\n";
} else {
    echo "❌ Story post type does NOT support thumbnails\n";
    echo "   This needs to be fixed in class-post-type.php\n";
}
echo "\n";

// Test 3: Check upload directory
echo "TEST 3: Checking upload directory...\n";
$upload_dir = wp_upload_dir();
if ($upload_dir['error'] === false) {
    echo "✓ Upload directory is accessible\n";
    echo "   Path: " . $upload_dir['path'] . "\n";
    echo "   URL: " . $upload_dir['url'] . "\n";
    
    if (is_writable($upload_dir['path'])) {
        echo "✓ Upload directory is writable\n";
    } else {
        echo "❌ Upload directory is NOT writable\n";
        echo "   Run: chmod 755 -R " . $upload_dir['basedir'] . "\n";
    }
} else {
    echo "❌ Upload directory error: " . $upload_dir['error'] . "\n";
}
echo "\n";

// Test 4: Check recent stories and their featured images
echo "TEST 4: Checking recent stories for featured images...\n";
$stories = get_posts(array(
    'post_type' => 'story',
    'posts_per_page' => 5,
    'orderby' => 'date',
    'order' => 'DESC',
));

if (empty($stories)) {
    echo "⚠️ No stories found in database\n";
} else {
    echo "Found " . count($stories) . " recent stories:\n\n";
    
    foreach ($stories as $story) {
        echo "Story: " . $story->post_title . " (#" . $story->ID . ")\n";
        
        $thumbnail_id = get_post_thumbnail_id($story->ID);
        if ($thumbnail_id) {
            $thumbnail_url = wp_get_attachment_url($thumbnail_id);
            echo "  ✓ HAS featured image: $thumbnail_url\n";
        } else {
            echo "  ❌ NO featured image\n";
            
            // Check if thumb_url meta exists
            $thumb_url = get_post_meta($story->ID, '_crawl_story_thumb_url', true);
            if ($thumb_url) {
                echo "     But _crawl_story_thumb_url meta exists: $thumb_url\n";
                echo "     → Featured image should have been downloaded from this URL\n";
            } else {
                echo "     No _crawl_story_thumb_url meta found either\n";
            }
        }
        echo "\n";
    }
}

// Test 5: Try to download a test image
echo "TEST 5: Testing image download functionality...\n";
$test_url = 'https://img.otruyenapi.com/uploads/comics/dinh-menh-nham-thumb.jpg';
echo "Attempting to download test image: $test_url\n";

$image_downloader = new Crawl_Story_Image_Downloader();
$attachment_id = $image_downloader->download_image($test_url, 0, 'Test Featured Image');

if (is_wp_error($attachment_id)) {
    echo "❌ Failed to download test image\n";
    echo "   Error: " . $attachment_id->get_error_message() . "\n";
} else if ($attachment_id) {
    echo "✓ Successfully downloaded test image\n";
    echo "   Attachment ID: $attachment_id\n";
    echo "   URL: " . wp_get_attachment_url($attachment_id) . "\n";
    
    // Clean up test image
    echo "   Cleaning up test image...\n";
    wp_delete_attachment($attachment_id, true);
    echo "   ✓ Test image deleted\n";
} else {
    echo "❌ Download returned false/empty\n";
}
echo "\n";

// Test 6: Check debug.log status
echo "TEST 6: Checking debug logging...\n";
if (defined('WP_DEBUG') && WP_DEBUG) {
    echo "✓ WP_DEBUG is enabled\n";
} else {
    echo "⚠️ WP_DEBUG is disabled\n";
}

if (defined('WP_DEBUG_LOG') && WP_DEBUG_LOG) {
    echo "✓ WP_DEBUG_LOG is enabled\n";
    
    $log_file = WP_CONTENT_DIR . '/debug.log';
    if (file_exists($log_file)) {
        echo "✓ debug.log exists at: $log_file\n";
        if (is_writable($log_file)) {
            echo "✓ debug.log is writable\n";
        } else {
            echo "⚠️ debug.log exists but not writable\n";
        }
    } else {
        echo "⚠️ debug.log does not exist yet\n";
    }
} else {
    echo "⚠️ WP_DEBUG_LOG is disabled\n";
    echo "   To enable logging, add to wp-config.php:\n";
    echo "   define('WP_DEBUG', true);\n";
    echo "   define('WP_DEBUG_LOG', true);\n";
    echo "   define('WP_DEBUG_DISPLAY', false);\n";
}
echo "\n";

echo "========================================\n";
echo "TEST COMPLETE\n";
echo "========================================\n";

// Summary
echo "\nSUMMARY:\n";
echo "- If all tests pass, featured image should work correctly\n";
echo "- Check debug.log for detailed logs when crawling stories\n";
echo "- Use: tail -f wp-content/debug.log | grep '📸\\|✓\\|❌'\n";

