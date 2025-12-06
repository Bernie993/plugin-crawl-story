<?php
/**
 * Fired during plugin deactivation
 */
class Crawl_Story_Deactivator {

    /**
     * Deactivation tasks
     */
    public static function deactivate() {
        // Flush rewrite rules
        flush_rewrite_rules();
    }
}

