<?php
/**
 * Download and save images to WordPress media library
 */
class Crawl_Story_Image_Downloader {

    /**
     * Download image from URL and save to media library
     */
    public function download_image($image_url, $post_id = 0, $title = '') {
        if (empty($image_url)) {
            return new WP_Error('empty_url', 'Image URL is empty');
        }

        // Check if image already exists
        $existing_id = $this->get_attachment_by_url($image_url);
        if ($existing_id) {
            return $existing_id;
        }

        require_once(ABSPATH . 'wp-admin/includes/file.php');
        require_once(ABSPATH . 'wp-admin/includes/media.php');
        require_once(ABSPATH . 'wp-admin/includes/image.php');

        // Download file to temp location
        $tmp = download_url($image_url);

        if (is_wp_error($tmp)) {
            return $tmp;
        }

        // Get file extension
        $file_array = array();
        $file_array['name'] = basename($image_url);
        
        // If no file name, generate one
        if (empty($file_array['name'])) {
            $file_array['name'] = 'image-' . time() . '.jpg';
        }
        
        $file_array['tmp_name'] = $tmp;

        // Upload to media library
        $id = media_handle_sideload($file_array, $post_id, $title);

        // Clean up temp file
        if (file_exists($tmp)) {
            @unlink($tmp);
        }

        if (is_wp_error($id)) {
            return $id;
        }

        // Save original URL as meta
        update_post_meta($id, '_crawl_story_original_url', $image_url);

        return $id;
    }

    /**
     * Download multiple images
     */
    public function download_images($image_urls, $post_id = 0) {
        $attachment_ids = array();

        foreach ($image_urls as $url) {
            $attachment_id = $this->download_image($url, $post_id);
            
            if (!is_wp_error($attachment_id)) {
                $attachment_ids[] = $attachment_id;
            }
        }

        return $attachment_ids;
    }

    /**
     * Check if attachment exists by original URL
     */
    private function get_attachment_by_url($url) {
        global $wpdb;

        $attachment_id = $wpdb->get_var($wpdb->prepare(
            "SELECT post_id FROM {$wpdb->postmeta} 
            WHERE meta_key = '_crawl_story_original_url' 
            AND meta_value = %s 
            LIMIT 1",
            $url
        ));

        return $attachment_id ? intval($attachment_id) : false;
    }

    /**
     * Set featured image for post
     */
    public function set_featured_image($post_id, $image_url) {
        error_log("set_featured_image() called for post #$post_id with URL: $image_url");
        
        $attachment_id = $this->download_image($image_url, $post_id, 'Featured Image');
        
        if (is_wp_error($attachment_id)) {
            error_log("❌ Failed to download featured image: " . $attachment_id->get_error_message());
            return false;
        }
        
        if (!$attachment_id) {
            error_log("❌ download_image returned false/empty for featured image");
            return false;
        }
        
        error_log("✓ Image downloaded successfully, attachment ID: $attachment_id. Setting as featured image...");
        
        $result = set_post_thumbnail($post_id, $attachment_id);
        
        if ($result) {
            error_log("✓ set_post_thumbnail() succeeded for post #$post_id");
            
            // Verify it was set
            $verify = get_post_thumbnail_id($post_id);
            if ($verify == $attachment_id) {
                error_log("✓ Verified: Featured image is set correctly");
            } else {
                error_log("⚠️ Warning: Verification failed. Expected $attachment_id, got $verify");
            }
        } else {
            error_log("❌ set_post_thumbnail() returned false for post #$post_id");
        }
        
        return $attachment_id;
    }
}

