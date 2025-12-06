<?php
/**
 * View Debug Logs - Featured Image Related
 * 
 * HOW TO USE:
 * 1. Upload file này vào: wp-content/plugins/plugin-crawl-story/
 * 2. Truy cập: https://dualeotruyenpp.com/wp-content/plugins/plugin-crawl-story/view-logs.php
 */

// Load WordPress
require_once('../../../wp-load.php');

// Security check
if (!current_user_can('manage_options')) {
    wp_die('You do not have permission to access this page.');
}

header('Content-Type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html>
<head>
    <title>View Debug Logs</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            margin: 20px;
            background: #f0f0f1;
        }
        .container {
            max-width: 1400px;
            margin: 0 auto;
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }
        h1 { color: #1d2327; }
        pre {
            background: #1e1e1e;
            color: #d4d4d4;
            padding: 20px;
            border-radius: 4px;
            overflow-x: auto;
            font-size: 12px;
            line-height: 1.6;
            max-height: 600px;
            overflow-y: auto;
        }
        .filters {
            margin: 20px 0;
            padding: 15px;
            background: #f6f7f7;
            border-radius: 4px;
        }
        .filters label {
            margin-right: 20px;
        }
        .info {
            padding: 10px;
            background: #e7f5fe;
            border-left: 4px solid #2271b1;
            margin: 10px 0;
        }
        .error-box {
            padding: 15px;
            background: #fcf0f1;
            border-left: 4px solid #d63638;
            margin: 10px 0;
        }
        .success {
            color: #00a32a;
        }
        .btn {
            display: inline-block;
            padding: 8px 16px;
            background: #2271b1;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            margin-right: 10px;
        }
        .btn:hover {
            background: #135e96;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>📋 Debug Logs - Featured Image</h1>
        
        <div class="info">
            <strong>Logs Location:</strong> <?php echo esc_html(WP_CONTENT_DIR . '/debug.log'); ?>
        </div>

        <div style="margin: 20px 0;">
            <a href="?lines=50" class="btn">Last 50 lines</a>
            <a href="?lines=100" class="btn">Last 100 lines</a>
            <a href="?lines=200" class="btn">Last 200 lines</a>
            <a href="?lines=500" class="btn">Last 500 lines</a>
            <a href="?full=1" class="btn">Full Log</a>
            <a href="?" class="btn">Refresh</a>
        </div>

        <?php
        $log_file = WP_CONTENT_DIR . '/debug.log';
        
        if (!file_exists($log_file)) {
            echo '<div class="error-box">';
            echo '<strong>❌ Debug log not found!</strong><br>';
            echo 'File does not exist: ' . esc_html($log_file) . '<br><br>';
            echo 'To enable debug logging, add to wp-config.php:<br>';
            echo '<pre style="background: #fff; color: #000;">define(\'WP_DEBUG\', true);
define(\'WP_DEBUG_LOG\', true);
define(\'WP_DEBUG_DISPLAY\', false);</pre>';
            echo '</div>';
        } else {
            $file_size = filesize($log_file);
            $file_modified = date('Y-m-d H:i:s', filemtime($log_file));
            
            echo '<div class="info">';
            echo '<strong>File Size:</strong> ' . size_format($file_size) . ' | ';
            echo '<strong>Last Modified:</strong> ' . esc_html($file_modified);
            echo '</div>';
            
            // Get lines
            $lines = file($log_file);
            $total_lines = count($lines);
            
            // Filter by keywords
            $keywords = array('featured', '📸', 'thumb_url', 'set_post_thumbnail', 'Image downloaded', 'attachment', 'Downloading featured');
            
            $filtered_lines = array();
            foreach ($lines as $line) {
                foreach ($keywords as $keyword) {
                    if (stripos($line, $keyword) !== false) {
                        $filtered_lines[] = $line;
                        break;
                    }
                }
            }
            
            echo '<h2>🔍 Filtered Logs (Featured Image Related)</h2>';
            echo '<p>Showing lines containing: <code>' . implode('</code>, <code>', $keywords) . '</code></p>';
            echo '<p><strong>Found:</strong> ' . count($filtered_lines) . ' relevant lines out of ' . $total_lines . ' total lines</p>';
            
            // Determine how many lines to show
            $show_lines = 100;
            if (isset($_GET['lines']) && is_numeric($_GET['lines'])) {
                $show_lines = intval($_GET['lines']);
            }
            
            if (isset($_GET['full'])) {
                $display_lines = $filtered_lines;
            } else {
                $display_lines = array_slice($filtered_lines, -$show_lines);
            }
            
            if (empty($display_lines)) {
                echo '<div class="error-box">';
                echo '<strong>⚠️ No relevant logs found!</strong><br>';
                echo 'This could mean:<br>';
                echo '- No stories have been crawled yet<br>';
                echo '- The new code with logging has not been deployed yet<br>';
                echo '- Need to crawl a story to see the logs<br>';
                echo '</div>';
            } else {
                echo '<p class="success">Showing last ' . count($display_lines) . ' lines:</p>';
                echo '<pre>';
                
                foreach ($display_lines as $line) {
                    // Highlight important parts
                    $line = str_replace('✓', '<span style="color: #4ade80;">✓</span>', $line);
                    $line = str_replace('❌', '<span style="color: #f87171;">❌</span>', $line);
                    $line = str_replace('⚠️', '<span style="color: #fbbf24;">⚠️</span>', $line);
                    $line = str_replace('📸', '<span style="color: #60a5fa;">📸</span>', $line);
                    
                    echo $line;
                }
                
                echo '</pre>';
            }
            
            // Show all recent logs (last 50 lines)
            echo '<hr>';
            echo '<h2>📄 All Recent Logs (Last 50 Lines)</h2>';
            echo '<pre>';
            $recent_lines = array_slice($lines, -50);
            foreach ($recent_lines as $line) {
                $line = str_replace('✓', '<span style="color: #4ade80;">✓</span>', $line);
                $line = str_replace('❌', '<span style="color: #f87171;">❌</span>', $line);
                $line = str_replace('⚠️', '<span style="color: #fbbf24;">⚠️</span>', $line);
                echo htmlspecialchars($line, ENT_QUOTES, 'UTF-8', false);
            }
            echo '</pre>';
        }
        ?>

        <hr>
        <p style="text-align: center; color: #666;">
            <small>Viewed at <?php echo current_time('Y-m-d H:i:s'); ?></small>
        </p>
    </div>
</body>
</html>

