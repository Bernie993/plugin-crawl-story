<?php
/**
 * Fired during plugin activation
 */
class Crawl_Story_Activator {

    /**
     * Activation tasks
     */
    public static function activate() {
        // Register post type and taxonomy
        require_once CRAWL_STORY_PLUGIN_DIR . 'includes/class-post-type.php';
        $post_type = new Crawl_Story_Post_Type();
        $post_type->register_post_type();
        $post_type->register_taxonomy();
        
        // Flush rewrite rules
        flush_rewrite_rules();
        
        // Create upload directory for stories
        $upload_dir = wp_upload_dir();
        $story_dir = $upload_dir['basedir'] . '/crawl-stories';
        if (!file_exists($story_dir)) {
            wp_mkdir_p($story_dir);
        }
    }
}

