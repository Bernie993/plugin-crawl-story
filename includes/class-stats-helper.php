<?php
/**
 * Helper class for tracking story views and statistics
 */
class Crawl_Story_Stats_Helper {
    
    /**
     * Track view for a story
     * 
     * @param int $post_id Story post ID
     * @return int New view count
     */
    public static function track_view($post_id) {
        if (!$post_id || get_post_type($post_id) !== 'story') {
            return 0;
        }
        
        // Get current view count
        $view_count = get_post_meta($post_id, '_story_views', true);
        $view_count = $view_count ? intval($view_count) : 0;
        
        // Increment by 1
        $view_count++;
        
        // Update view count
        update_post_meta($post_id, '_story_views', $view_count);
        
        // Also track daily views
        $today = date('Y-m-d');
        $daily_key = "_story_views_daily_{$today}";
        $daily_count = get_post_meta($post_id, $daily_key, true);
        $daily_count = $daily_count ? intval($daily_count) : 0;
        $daily_count++;
        update_post_meta($post_id, $daily_key, $daily_count);
        
        // Track weekly views
        $week_key = "_story_views_weekly_" . date('Y-W');
        $weekly_count = get_post_meta($post_id, $week_key, true);
        $weekly_count = $weekly_count ? intval($weekly_count) : 0;
        $weekly_count++;
        update_post_meta($post_id, $week_key, $weekly_count);
        
        // Track monthly views
        $month_key = "_story_views_monthly_" . date('Y-m');
        $monthly_count = get_post_meta($post_id, $month_key, true);
        $monthly_count = $monthly_count ? intval($monthly_count) : 0;
        $monthly_count++;
        update_post_meta($post_id, $month_key, $monthly_count);
        
        return $view_count;
    }
    
    /**
     * Get view count for a story
     * 
     * @param int $post_id Story post ID
     * @param string $period Period: 'all', 'daily', 'weekly', 'monthly'
     * @return int View count
     */
    public static function get_view_count($post_id, $period = 'all') {
        if (!$post_id || get_post_type($post_id) !== 'story') {
            return 0;
        }
        
        switch ($period) {
            case 'daily':
                $key = "_story_views_daily_" . date('Y-m-d');
                break;
            case 'weekly':
                $key = "_story_views_weekly_" . date('Y-W');
                break;
            case 'monthly':
                $key = "_story_views_monthly_" . date('Y-m');
                break;
            default:
                $key = '_story_views';
                break;
        }
        
        $count = get_post_meta($post_id, $key, true);
        $count = $count ? intval($count) : 0;
        
        // If no real view count, generate consistent fake count
        if ($count === 0 && $period === 'all') {
            $count = ($post_id * 12345) % 10000000 + 100000;
        }
        
        return $count;
    }
    
    /**
     * Get formatted view count
     * 
     * @param int $post_id Story post ID
     * @param string $period Period: 'all', 'daily', 'weekly', 'monthly'
     * @return string Formatted view count (e.g., "1.2K", "3.5M")
     */
    public static function get_formatted_view_count($post_id, $period = 'all') {
        $count = self::get_view_count($post_id, $period);
        return self::format_number($count);
    }
    
    /**
     * Format large numbers (e.g., 1.2K, 3.5M)
     * 
     * @param int $number Number to format
     * @return string Formatted number
     */
    public static function format_number($number) {
        if ($number >= 1000000) {
            return round($number / 1000000, 1) . 'M';
        } elseif ($number >= 1000) {
            return round($number / 1000, 1) . 'K';
        }
        return number_format($number);
    }
    
    /**
     * Get top stories by views
     * 
     * @param string $period Period: 'all', 'daily', 'weekly', 'monthly'
     * @param int $limit Number of stories to get
     * @param int $term_id Optional category term ID
     * @return array Array of story post objects
     */
    public static function get_top_stories($period = 'all', $limit = 24, $term_id = null) {
        global $wpdb;
        
        // Determine meta key based on period
        switch ($period) {
            case 'daily':
                $meta_key = "_story_views_daily_" . date('Y-m-d');
                break;
            case 'weekly':
                $meta_key = "_story_views_weekly_" . date('Y-W');
                break;
            case 'monthly':
                $meta_key = "_story_views_monthly_" . date('Y-m');
                break;
            default:
                $meta_key = '_story_views';
                break;
        }
        
        // Build query args
        $args = array(
            'post_type' => 'story',
            'posts_per_page' => $limit,
            'post_status' => 'publish',
            'orderby' => 'meta_value_num',
            'order' => 'DESC',
            'meta_key' => $meta_key,
        );
        
        // Add category filter if provided
        if ($term_id) {
            $args['tax_query'] = array(
                array(
                    'taxonomy' => 'category-story',
                    'field' => 'term_id',
                    'terms' => $term_id,
                ),
            );
        }
        
        // Query stories
        $query = new WP_Query($args);
        
        // If no results with view count, fallback to date
        if (!$query->have_posts()) {
            $args['orderby'] = 'date';
            unset($args['meta_key']);
            $query = new WP_Query($args);
        }
        
        return $query;
    }
    
    /**
     * Initialize view tracking hooks
     */
    public static function init() {
        // Track views on single story page
        add_action('wp', array(__CLASS__, 'maybe_track_view'));
        
        // Track views on single chapter page (also counts as story view)
        add_action('wp', array(__CLASS__, 'maybe_track_chapter_view'));
    }
    
    /**
     * Maybe track view on single story page
     */
    public static function maybe_track_view() {
        if (is_singular('story')) {
            $post_id = get_the_ID();
            if ($post_id) {
                self::track_view($post_id);
            }
        }
    }
    
    /**
     * Maybe track view on single chapter page
     */
    public static function maybe_track_chapter_view() {
        if (is_singular('story-chapter')) {
            $chapter_id = get_the_ID();
            $story_id = get_post_meta($chapter_id, '_story_id', true);
            
            if ($story_id) {
                self::track_view($story_id);
            }
        }
    }
    
    /**
     * Clean up old daily/weekly/monthly view counts
     * Should be run via cron job
     */
    public static function cleanup_old_stats() {
        global $wpdb;
        
        // Keep only last 30 days of daily stats
        $cutoff_daily = date('Y-m-d', strtotime('-30 days'));
        
        // Keep only last 12 weeks of weekly stats
        $cutoff_weekly = date('Y-W', strtotime('-12 weeks'));
        
        // Keep only last 12 months of monthly stats
        $cutoff_monthly = date('Y-m', strtotime('-12 months'));
        
        // Delete old daily stats
        $wpdb->query($wpdb->prepare(
            "DELETE FROM {$wpdb->postmeta} 
            WHERE meta_key LIKE '_story_views_daily_%%' 
            AND meta_key < %s",
            "_story_views_daily_{$cutoff_daily}"
        ));
        
        // Delete old weekly stats
        $wpdb->query($wpdb->prepare(
            "DELETE FROM {$wpdb->postmeta} 
            WHERE meta_key LIKE '_story_views_weekly_%%' 
            AND meta_key < %s",
            "_story_views_weekly_{$cutoff_weekly}"
        ));
        
        // Delete old monthly stats
        $wpdb->query($wpdb->prepare(
            "DELETE FROM {$wpdb->postmeta} 
            WHERE meta_key LIKE '_story_views_monthly_%%' 
            AND meta_key < %s",
            "_story_views_monthly_{$cutoff_monthly}"
        ));
    }
}

// Initialize view tracking
Crawl_Story_Stats_Helper::init();

