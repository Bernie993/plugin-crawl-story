<?php
/**
 * Debug: Check if code is actually updated
 */

echo "<h1>🔍 Debug Code Status</h1>";

$file_path = __DIR__ . '/includes/class-crawler.php';

if (!file_exists($file_path)) {
    echo "<p style='color:red;'>❌ File not found: $file_path</p>";
    exit;
}

echo "<p>✓ File exists: $file_path</p>";
echo "<p><strong>File size:</strong> " . filesize($file_path) . " bytes</p>";
echo "<p><strong>Last modified:</strong> " . date('Y-m-d H:i:s', filemtime($file_path)) . "</p>";

$content = file_get_contents($file_path);

// Check for new code marker
if (strpos($content, "API returns 'image' field") !== false) {
    echo "<h2 style='color:green;'>✅ NEW CODE DETECTED!</h2>";
} else {
    echo "<h2 style='color:red;'>❌ OLD CODE STILL PRESENT!</h2>";
}

// Find the relevant section
$lines = explode("\n", $content);
$found_sections = 0;

echo "<h2>Code Sections Found:</h2>";

foreach ($lines as $num => $line) {
    // Look for the image download section
    if (stripos($line, 'Download and set featured image') !== false || 
        stripos($line, '$image_url') !== false ||
        stripos($line, "story_detail['thumb_url']") !== false ||
        stripos($line, "story_detail['image']") !== false) {
        
        echo "<hr>";
        echo "<h3>Section " . (++$found_sections) . " - Line " . ($num + 1) . ":</h3>";
        echo "<pre style='background:#f5f5f5; padding:15px; overflow-x:auto;'>";
        
        // Show 10 lines of context
        $start = max(0, $num - 2);
        $end = min(count($lines), $num + 10);
        
        for ($i = $start; $i < $end; $i++) {
            $line_num = $i + 1;
            $line_content = htmlspecialchars($lines[$i]);
            
            if ($i == $num) {
                echo "<strong style='color:blue;'>→ $line_num: $line_content</strong>\n";
            } else {
                echo "  $line_num: $line_content\n";
            }
        }
        
        echo "</pre>";
    }
}

if ($found_sections == 0) {
    echo "<p style='color:red;'>⚠️ Could not find image download sections!</p>";
}

echo "<hr>";
echo "<h2>Search for specific patterns:</h2>";

$patterns = [
    "thumb_url" => substr_count($content, "thumb_url"),
    "story_detail['image']" => substr_count($content, "story_detail['image']"),
    "story_detail['thumb_url']" => substr_count($content, "story_detail['thumb_url']"),
    '$image_url' => substr_count($content, '$image_url'),
    "API returns 'image'" => substr_count($content, "API returns 'image'"),
];

echo "<table border='1' cellpadding='10' style='border-collapse:collapse;'>";
echo "<tr><th>Pattern</th><th>Count</th><th>Status</th></tr>";

foreach ($patterns as $pattern => $count) {
    $status = $count > 0 ? "✓ Found" : "❌ Not found";
    $color = $count > 0 ? "green" : "red";
    echo "<tr>";
    echo "<td><code>" . htmlspecialchars($pattern) . "</code></td>";
    echo "<td>$count</td>";
    echo "<td style='color:$color;'>$status</td>";
    echo "</tr>";
}

echo "</table>";

echo "<hr>";
echo "<p><strong>PHP Version:</strong> " . PHP_VERSION . "</p>";
echo "<p><strong>PHP OpCache Enabled:</strong> " . (function_exists('opcache_get_status') && opcache_get_status() ? "Yes" : "No") . "</p>";

if (function_exists('opcache_get_status')) {
    $status = opcache_get_status();
    if ($status && isset($status['opcache_statistics'])) {
        echo "<p><strong>OpCache Hits:</strong> " . $status['opcache_statistics']['hits'] . "</p>";
        echo "<p><strong>OpCache Misses:</strong> " . $status['opcache_statistics']['misses'] . "</p>";
    }
}

