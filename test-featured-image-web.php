<?php
/**
 * Test Featured Image - Web Version
 * 
 * HOW TO USE:
 * 1. Upload file này vào: wp-content/plugins/plugin-crawl-story/
 * 2. Truy cập: https://dualeotruyenpp.com/wp-content/plugins/plugin-crawl-story/test-featured-image-web.php
 */

// Load WordPress
require_once('../../../wp-load.php');

// Check if user is admin (optional security check)
if (!current_user_can('manage_options')) {
    wp_die('You do not have permission to access this page.');
}

// Set content type
header('Content-Type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html>
<head>
    <title>Test Featured Image</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            margin: 20px;
            background: #f0f0f1;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }
        h1 { color: #1d2327; border-bottom: 2px solid #2271b1; padding-bottom: 10px; }
        h2 { color: #2271b1; margin-top: 30px; }
        .test-section { 
            margin: 20px 0; 
            padding: 15px;
            background: #f6f7f7;
            border-left: 4px solid #2271b1;
        }
        .success { color: #00a32a; font-weight: bold; }
        .error { color: #d63638; font-weight: bold; }
        .warning { color: #dba617; font-weight: bold; }
        .info { color: #2271b1; }
        pre { 
            background: #1e1e1e; 
            color: #d4d4d4; 
            padding: 15px; 
            border-radius: 4px; 
            overflow-x: auto;
            font-size: 13px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 10px 0;
        }
        table th, table td {
            padding: 10px;
            text-align: left;
            border: 1px solid #ddd;
        }
        table th {
            background: #2271b1;
            color: white;
        }
        table tr:nth-child(even) {
            background: #f6f7f7;
        }
        .command {
            background: #f0f0f1;
            padding: 10px;
            border-radius: 4px;
            font-family: monospace;
            margin: 10px 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🧪 Test Featured Image Functionality</h1>
        <p><strong>Server:</strong> <?php echo $_SERVER['SERVER_NAME']; ?></p>
        <p><strong>Time:</strong> <?php echo current_time('Y-m-d H:i:s'); ?></p>
        <hr>

        <?php
        // TEST 1: Check classes
        echo '<div class="test-section">';
        echo '<h2>TEST 1: Check Required Classes</h2>';
        
        if (class_exists('Crawl_Story_Image_Downloader')) {
            echo '<p class="success">✓ Crawl_Story_Image_Downloader class exists</p>';
        } else {
            echo '<p class="error">❌ Crawl_Story_Image_Downloader class NOT found</p>';
        }

        if (class_exists('Crawl_Story_Crawler')) {
            echo '<p class="success">✓ Crawl_Story_Crawler class exists</p>';
        } else {
            echo '<p class="error">❌ Crawl_Story_Crawler class NOT found</p>';
        }
        echo '</div>';

        // TEST 2: Check post type support
        echo '<div class="test-section">';
        echo '<h2>TEST 2: Check Post Type Support</h2>';
        
        if (post_type_supports('story', 'thumbnail')) {
            echo '<p class="success">✓ Story post type supports thumbnails</p>';
        } else {
            echo '<p class="error">❌ Story post type does NOT support thumbnails</p>';
            echo '<p class="warning">This needs to be fixed in class-post-type.php</p>';
        }
        echo '</div>';

        // TEST 3: Check upload directory
        echo '<div class="test-section">';
        echo '<h2>TEST 3: Check Upload Directory</h2>';
        
        $upload_dir = wp_upload_dir();
        if ($upload_dir['error'] === false) {
            echo '<p class="success">✓ Upload directory is accessible</p>';
            echo '<p><strong>Path:</strong> <code>' . esc_html($upload_dir['path']) . '</code></p>';
            echo '<p><strong>URL:</strong> <code>' . esc_html($upload_dir['url']) . '</code></p>';
            
            if (is_writable($upload_dir['path'])) {
                echo '<p class="success">✓ Upload directory is writable</p>';
            } else {
                echo '<p class="error">❌ Upload directory is NOT writable</p>';
                echo '<div class="command">chmod 755 -R ' . esc_html($upload_dir['basedir']) . '</div>';
            }
        } else {
            echo '<p class="error">❌ Upload directory error: ' . esc_html($upload_dir['error']) . '</p>';
        }
        echo '</div>';

        // TEST 4: Check recent stories
        echo '<div class="test-section">';
        echo '<h2>TEST 4: Check Recent Stories</h2>';
        
        $stories = get_posts(array(
            'post_type' => 'story',
            'posts_per_page' => 10,
            'orderby' => 'date',
            'order' => 'DESC',
        ));

        if (empty($stories)) {
            echo '<p class="warning">⚠️ No stories found in database</p>';
        } else {
            echo '<p class="info">Found ' . count($stories) . ' recent stories:</p>';
            
            echo '<table>';
            echo '<tr><th>ID</th><th>Title</th><th>Featured Image</th><th>thumb_url Meta</th></tr>';
            
            foreach ($stories as $story) {
                $thumbnail_id = get_post_thumbnail_id($story->ID);
                $thumb_url = get_post_meta($story->ID, '_crawl_story_thumb_url', true);
                
                echo '<tr>';
                echo '<td>#' . $story->ID . '</td>';
                echo '<td>' . esc_html($story->post_title) . '</td>';
                
                if ($thumbnail_id) {
                    $thumbnail_url = wp_get_attachment_url($thumbnail_id);
                    echo '<td class="success">✓ YES<br><small><a href="' . esc_url($thumbnail_url) . '" target="_blank">View</a></small></td>';
                } else {
                    echo '<td class="error">❌ NO</td>';
                }
                
                if ($thumb_url) {
                    echo '<td class="success">✓ <small>' . esc_html(substr($thumb_url, 0, 50)) . '...</small></td>';
                } else {
                    echo '<td class="warning">⚠️ None</td>';
                }
                
                echo '</tr>';
            }
            
            echo '</table>';
            
            // Count stats
            $with_featured = 0;
            $without_featured = 0;
            foreach ($stories as $story) {
                if (get_post_thumbnail_id($story->ID)) {
                    $with_featured++;
                } else {
                    $without_featured++;
                }
            }
            
            echo '<p><strong>Summary:</strong> ' . $with_featured . ' with featured image, ' . $without_featured . ' without</p>';
        }
        echo '</div>';

        // TEST 5: Test image download
        echo '<div class="test-section">';
        echo '<h2>TEST 5: Test Image Download</h2>';
        
        $test_url = 'https://img.otruyenapi.com/uploads/comics/dinh-menh-nham-thumb.jpg';
        echo '<p>Attempting to download test image: <br><code>' . esc_html($test_url) . '</code></p>';

        $image_downloader = new Crawl_Story_Image_Downloader();
        $attachment_id = $image_downloader->download_image($test_url, 0, 'Test Featured Image');

        if (is_wp_error($attachment_id)) {
            echo '<p class="error">❌ Failed to download test image</p>';
            echo '<p class="error">Error: ' . esc_html($attachment_id->get_error_message()) . '</p>';
        } else if ($attachment_id) {
            echo '<p class="success">✓ Successfully downloaded test image</p>';
            echo '<p><strong>Attachment ID:</strong> ' . $attachment_id . '</p>';
            echo '<p><strong>URL:</strong> <a href="' . esc_url(wp_get_attachment_url($attachment_id)) . '" target="_blank">' . esc_html(wp_get_attachment_url($attachment_id)) . '</a></p>';
            
            // Show image
            echo '<p><img src="' . esc_url(wp_get_attachment_url($attachment_id)) . '" style="max-width: 200px; border: 1px solid #ddd;" /></p>';
            
            // Clean up
            wp_delete_attachment($attachment_id, true);
            echo '<p class="info">✓ Test image deleted (cleanup)</p>';
        } else {
            echo '<p class="error">❌ Download returned false/empty</p>';
        }
        echo '</div>';

        // TEST 6: Check debug logging
        echo '<div class="test-section">';
        echo '<h2>TEST 6: Check Debug Logging</h2>';
        
        if (defined('WP_DEBUG') && WP_DEBUG) {
            echo '<p class="success">✓ WP_DEBUG is enabled</p>';
        } else {
            echo '<p class="warning">⚠️ WP_DEBUG is disabled</p>';
        }

        if (defined('WP_DEBUG_LOG') && WP_DEBUG_LOG) {
            echo '<p class="success">✓ WP_DEBUG_LOG is enabled</p>';
            
            $log_file = WP_CONTENT_DIR . '/debug.log';
            if (file_exists($log_file)) {
                echo '<p class="success">✓ debug.log exists</p>';
                echo '<p><strong>Location:</strong> <code>' . esc_html($log_file) . '</code></p>';
                
                if (is_writable($log_file)) {
                    echo '<p class="success">✓ debug.log is writable</p>';
                    
                    // Show last few lines
                    $log_lines = file($log_file);
                    if ($log_lines) {
                        $last_lines = array_slice($log_lines, -20);
                        echo '<p><strong>Last 20 lines of debug.log:</strong></p>';
                        echo '<pre>' . esc_html(implode('', $last_lines)) . '</pre>';
                    }
                } else {
                    echo '<p class="warning">⚠️ debug.log exists but not writable</p>';
                }
            } else {
                echo '<p class="warning">⚠️ debug.log does not exist yet</p>';
            }
        } else {
            echo '<p class="warning">⚠️ WP_DEBUG_LOG is disabled</p>';
            echo '<p>To enable, add to wp-config.php:</p>';
            echo '<pre>define(\'WP_DEBUG\', true);
define(\'WP_DEBUG_LOG\', true);
define(\'WP_DEBUG_DISPLAY\', false);</pre>';
        }
        echo '</div>';

        // Overall summary
        echo '<div class="test-section" style="border-left-color: #00a32a;">';
        echo '<h2>📋 Summary & Next Steps</h2>';
        echo '<ol>';
        echo '<li>If all tests passed, featured image should work correctly</li>';
        echo '<li>Try crawling a new story from WordPress admin</li>';
        echo '<li>Check if featured image appears in the story edit page</li>';
        echo '<li>Monitor debug.log for detailed logs:';
        echo '<div class="command">tail -f ' . esc_html(WP_CONTENT_DIR) . '/debug.log | grep -E "📸|✓|❌"</div>';
        echo '</li>';
        echo '</ol>';
        echo '</div>';
        ?>

        <hr>
        <p style="text-align: center; color: #666;">
            <small>Test completed at <?php echo current_time('Y-m-d H:i:s'); ?></small>
        </p>
    </div>
</body>
</html>

