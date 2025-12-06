<?php
/**
 * Debug: Check actual API response structure
 */

// Load WordPress
require_once('../../../wp-load.php');

// Load required classes
require_once('includes/class-api-handler.php');

echo "<h1>🔍 Debug API Response Structure</h1>";

$slug = isset($_GET['slug']) ? sanitize_text_field($_GET['slug']) : 'ma-ke-chuyen';

echo "<p><strong>Testing story:</strong> $slug</p>";

$api_handler = new Crawl_Story_API_Handler();
$story_detail = $api_handler->get_story_detail($slug);

if (is_wp_error($story_detail)) {
    echo "<p style='color:red;'>❌ Error: " . $story_detail->get_error_message() . "</p>";
    exit;
}

echo "<h2>✅ API Response Retrieved</h2>";

// Check for image fields
echo "<h3>Image-related Fields:</h3>";
echo "<table border='1' cellpadding='10' style='border-collapse:collapse;'>";
echo "<tr><th>Field Name</th><th>Value</th><th>Type</th></tr>";

$image_fields = ['image', 'thumb_url', 'thumbnail', 'cover', 'thumb', 'og_image'];

foreach ($image_fields as $field) {
    $value = isset($story_detail[$field]) ? $story_detail[$field] : 'NOT FOUND';
    $type = isset($story_detail[$field]) ? gettype($story_detail[$field]) : '-';
    
    $color = isset($story_detail[$field]) ? 'green' : 'red';
    
    echo "<tr>";
    echo "<td><strong>" . htmlspecialchars($field) . "</strong></td>";
    echo "<td style='color:$color;'>" . htmlspecialchars(substr($value, 0, 100)) . "</td>";
    echo "<td>$type</td>";
    echo "</tr>";
}

echo "</table>";

// Show the logic from our code
echo "<h3>Our Code Logic:</h3>";
echo "<pre style='background:#f5f5f5; padding:15px;'>";
echo "// This is what our code does:\n";
echo '$image_url = isset($story_detail[\'image\']) ? $story_detail[\'image\'] : ';
echo '(isset($story_detail[\'thumb_url\']) ? $story_detail[\'thumb_url\'] : \'\');' . "\n\n";

$image_url = isset($story_detail['image']) ? $story_detail['image'] : (isset($story_detail['thumb_url']) ? $story_detail['thumb_url'] : '');

echo "Result: " . htmlspecialchars($image_url);
echo "</pre>";

// Check if it's a valid URL
if (!empty($image_url)) {
    if (filter_var($image_url, FILTER_VALIDATE_URL)) {
        echo "<p style='color:green;'>✅ Result is a VALID URL</p>";
    } else {
        echo "<p style='color:red;'>❌ Result is NOT a valid URL (just a filename/path)</p>";
    }
}

// Show all top-level keys
echo "<h3>All Available Top-Level Keys:</h3>";
echo "<pre style='background:#f5f5f5; padding:15px; max-height:300px; overflow-y:auto;'>";
print_r(array_keys($story_detail));
echo "</pre>";

// Show nested structure for og_image
if (isset($story_detail['og_image']) && is_array($story_detail['og_image'])) {
    echo "<h3>og_image structure (nested):</h3>";
    echo "<pre style='background:#f5f5f5; padding:15px;'>";
    print_r($story_detail['og_image']);
    echo "</pre>";
}

// Show first 50 lines of full response
echo "<h3>Full API Response (first 50 lines):</h3>";
echo "<details>";
echo "<summary>Click to expand</summary>";
echo "<pre style='background:#f5f5f5; padding:15px; max-height:500px; overflow-y:auto;'>";
$json = json_encode($story_detail, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
$lines = explode("\n", $json);
echo htmlspecialchars(implode("\n", array_slice($lines, 0, 50)));
if (count($lines) > 50) {
    echo "\n\n... (truncated, total " . count($lines) . " lines)";
}
echo "</pre>";
echo "</details>";

