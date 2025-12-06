<?php
/**
 * Test Crawl Single Story - With Featured Image Check
 * 
 * HOW TO USE:
 * 1. Upload file này vào: wp-content/plugins/plugin-crawl-story/
 * 2. Truy cập: https://dualeotruyenpp.com/wp-content/plugins/plugin-crawl-story/test-crawl-single.php?slug=dinh-menh-nham
 * 3. Thay đổi slug trong URL để test truyện khác
 */

// Load WordPress
require_once('../../../wp-load.php');

// Security check
if (!current_user_can('manage_options')) {
    wp_die('You do not have permission to access this page.');
}

// Load required classes
require_once('includes/class-api-handler.php');
require_once('includes/class-image-downloader.php');
require_once('includes/class-crawler.php');

header('Content-Type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html>
<head>
    <title>Test Crawl Single Story</title>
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
        h1 { color: #1d2327; }
        h2 { color: #2271b1; margin-top: 30px; }
        .success { color: #00a32a; font-weight: bold; }
        .error { color: #d63638; font-weight: bold; }
        .warning { color: #dba617; font-weight: bold; }
        .info { color: #2271b1; }
        pre {
            background: #f6f7f7;
            padding: 15px;
            border-radius: 4px;
            overflow-x: auto;
            border: 1px solid #ddd;
        }
        .section {
            margin: 20px 0;
            padding: 15px;
            background: #f6f7f7;
            border-left: 4px solid #2271b1;
            border-radius: 4px;
        }
        .featured-image {
            max-width: 300px;
            border: 2px solid #ddd;
            border-radius: 4px;
            margin: 10px 0;
        }
        form {
            margin: 20px 0;
            padding: 20px;
            background: #e7f5fe;
            border-radius: 4px;
        }
        input[type="text"] {
            padding: 8px 12px;
            width: 400px;
            font-size: 14px;
            border: 1px solid #8c8f94;
            border-radius: 4px;
        }
        button {
            padding: 8px 20px;
            background: #2271b1;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
        }
        button:hover {
            background: #135e96;
        }
        .result-box {
            margin: 20px 0;
            padding: 20px;
            background: white;
            border: 2px solid #2271b1;
            border-radius: 4px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🧪 Test Crawl Single Story</h1>
        
        <form method="GET">
            <label for="slug"><strong>Story Slug:</strong></label><br>
            <input type="text" name="slug" id="slug" value="<?php echo esc_attr(isset($_GET['slug']) ? $_GET['slug'] : 'dinh-menh-nham'); ?>" placeholder="Enter story slug (e.g., dinh-menh-nham)">
            <button type="submit">Crawl Story</button>
        </form>

        <div class="section">
            <strong>Examples:</strong>
            <ul>
                <li><a href="?slug=dinh-menh-nham">dinh-menh-nham</a></li>
                <li><a href="?slug=than-y-dao-su">than-y-dao-su</a></li>
                <li><a href="?slug=toan-cau-cao-vo">toan-cau-cao-vo</a></li>
            </ul>
        </div>

        <?php
        if (isset($_GET['slug']) && !empty($_GET['slug'])) {
            $slug = sanitize_text_field($_GET['slug']);
            
            echo '<div class="result-box">';
            echo '<h2>🔄 Processing Story: ' . esc_html($slug) . '</h2>';
            echo '<p><em>This may take a while if the story has many chapters...</em></p>';
            
            // Flush output
            if (ob_get_level() > 0) {
                ob_flush();
            }
            flush();
            
            $start_time = microtime(true);
            
            try {
                $crawler = new Crawl_Story_Crawler();
                
                // Get or create a test category
                $term = get_term_by('slug', 'test-category', 'category-story');
                if (!$term) {
                    $term_result = wp_insert_term('Test Category', 'category-story', array('slug' => 'test-category'));
                    $term_id = is_wp_error($term_result) ? 1 : $term_result['term_id'];
                } else {
                    $term_id = $term->term_id;
                }
                
                echo '<p class="info">Using category term ID: ' . $term_id . '</p>';
                
                // Process the story
                $result = $crawler->process_single_story(
                    array('slug' => $slug),
                    $term_id
                );
                
                $end_time = microtime(true);
                $duration = round($end_time - $start_time, 2);
                
                echo '<hr>';
                echo '<h3>📊 Crawl Result</h3>';
                echo '<p><strong>Duration:</strong> ' . $duration . ' seconds</p>';
                
                if ($result['success']) {
                    echo '<p class="success">✓ SUCCESS!</p>';
                    echo '<p><strong>Message:</strong> ' . esc_html($result['message']) . '</p>';
                    echo '<p><strong>Story Title:</strong> ' . esc_html($result['story_title']) . '</p>';
                    echo '<p><strong>Chapters Count:</strong> ' . esc_html($result['chapters_count']) . '</p>';
                    echo '<p><strong>Action:</strong> ' . esc_html($result['action']) . '</p>';
                } else {
                    echo '<p class="error">❌ FAILED</p>';
                    echo '<p><strong>Message:</strong> ' . esc_html($result['message']) . '</p>';
                }
                
                echo '<details>';
                echo '<summary><strong>Raw Result (click to expand)</strong></summary>';
                echo '<pre>' . print_r($result, true) . '</pre>';
                echo '</details>';
                
                // Now check if story exists and has featured image
                echo '<hr>';
                echo '<h3>🖼️ Featured Image Check</h3>';
                
                $story = get_posts(array(
                    'name' => $slug,
                    'post_type' => 'story',
                    'post_status' => 'any',
                    'posts_per_page' => 1,
                ));
                
                if (!empty($story)) {
                    $story = $story[0];
                    echo '<p><strong>Story ID:</strong> #' . $story->ID . '</p>';
                    echo '<p><strong>Story Title:</strong> ' . esc_html($story->post_title) . '</p>';
                    echo '<p><strong>Story URL:</strong> <a href="' . get_permalink($story->ID) . '" target="_blank">' . get_permalink($story->ID) . '</a></p>';
                    echo '<p><strong>Edit URL:</strong> <a href="' . get_edit_post_link($story->ID) . '" target="_blank">Edit Story</a></p>';
                    
                    // Check featured image
                    $thumbnail_id = get_post_thumbnail_id($story->ID);
                    
                    if ($thumbnail_id) {
                        echo '<p class="success">✅ FEATURED IMAGE EXISTS!</p>';
                        echo '<p><strong>Attachment ID:</strong> ' . $thumbnail_id . '</p>';
                        
                        $thumbnail_url = wp_get_attachment_url($thumbnail_id);
                        echo '<p><strong>Image URL:</strong> <a href="' . esc_url($thumbnail_url) . '" target="_blank">' . esc_url($thumbnail_url) . '</a></p>';
                        
                        echo '<p><strong>Preview:</strong></p>';
                        echo '<img src="' . esc_url($thumbnail_url) . '" class="featured-image" alt="Featured Image" />';
                    } else {
                        echo '<p class="error">❌ NO FEATURED IMAGE</p>';
                        
                        // Check if thumb_url meta exists
                        $thumb_url = get_post_meta($story->ID, '_crawl_story_thumb_url', true);
                        if ($thumb_url) {
                            echo '<p class="warning">⚠️ However, _crawl_story_thumb_url meta exists: <code>' . esc_html($thumb_url) . '</code></p>';
                            echo '<p>This means the API returned a thumb_url but it was not downloaded/set properly.</p>';
                        } else {
                            echo '<p class="warning">⚠️ No _crawl_story_thumb_url meta found either</p>';
                            echo '<p>This means the API did not return a thumb_url for this story.</p>';
                        }
                    }
                    
                    // Show all meta
                    echo '<hr>';
                    echo '<h3>📋 Story Meta Data</h3>';
                    $meta = get_post_meta($story->ID);
                    
                    $important_meta = array(
                        '_thumbnail_id',
                        '_crawl_story_thumb_url',
                        '_crawl_story_slug',
                        '_story_chapters_count',
                    );
                    
                    echo '<table border="1" cellpadding="8" cellspacing="0" style="border-collapse: collapse; width: 100%;">';
                    echo '<tr><th>Meta Key</th><th>Meta Value</th></tr>';
                    
                    foreach ($important_meta as $key) {
                        $value = isset($meta[$key][0]) ? $meta[$key][0] : '-';
                        echo '<tr>';
                        echo '<td><strong>' . esc_html($key) . '</strong></td>';
                        echo '<td>' . esc_html($value) . '</td>';
                        echo '</tr>';
                    }
                    
                    echo '</table>';
                    
                } else {
                    echo '<p class="error">❌ Story not found in database!</p>';
                    echo '<p>Slug searched: <code>' . esc_html($slug) . '</code></p>';
                }
                
                // Link to logs
                echo '<hr>';
                echo '<h3>📋 View Logs</h3>';
                echo '<p><a href="view-logs.php" target="_blank" style="color: #2271b1; text-decoration: underline;">View Debug Logs</a></p>';
                
            } catch (Exception $e) {
                echo '<p class="error">❌ EXCEPTION OCCURRED</p>';
                echo '<p><strong>Error:</strong> ' . esc_html($e->getMessage()) . '</p>';
                echo '<pre>' . esc_html($e->getTraceAsString()) . '</pre>';
            }
            
            echo '</div>';
        } else {
            echo '<div class="section">';
            echo '<p>Enter a story slug and click "Crawl Story" to start.</p>';
            echo '</div>';
        }
        ?>

        <hr>
        <p style="text-align: center; color: #666;">
            <small>Time: <?php echo current_time('Y-m-d H:i:s'); ?></small>
        </p>
    </div>
</body>
</html>

