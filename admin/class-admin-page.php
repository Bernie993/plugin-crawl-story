<?php
/**
 * Admin page functionality
 */
class Crawl_Story_Admin_Page {

    /**
     * Add menu page
     */
    public function add_menu_page() {
        add_menu_page(
            __('Crawl Story', 'crawl-story'),
            __('Crawl Story', 'crawl-story'),
            'manage_options',
            'crawl-story',
            array($this, 'render_admin_page'),
            'dashicons-download',
            30
        );
    }

    /**
     * Enqueue admin styles
     */
    public function enqueue_styles($hook) {
        if ($hook !== 'toplevel_page_crawl-story') {
            return;
        }

        wp_enqueue_style(
            'crawl-story-admin',
            CRAWL_STORY_PLUGIN_URL . 'admin/css/admin-style.css',
            array(),
            CRAWL_STORY_VERSION
        );
    }

    /**
     * Enqueue admin scripts
     */
    public function enqueue_scripts($hook) {
        if ($hook !== 'toplevel_page_crawl-story') {
            return;
        }

        wp_enqueue_script(
            'crawl-story-admin',
            CRAWL_STORY_PLUGIN_URL . 'admin/js/admin-script.js',
            array('jquery'),
            CRAWL_STORY_VERSION,
            true
        );

        wp_localize_script('crawl-story-admin', 'crawlStoryAdmin', array(
            'ajaxurl' => admin_url('admin-ajax.php'),
            'nonce'   => wp_create_nonce('crawl_story_nonce'),
            'strings' => array(
                'loading'     => __('Đang tải...', 'crawl-story'),
                'syncing'     => __('Đang đồng bộ...', 'crawl-story'),
                'success'     => __('Thành công!', 'crawl-story'),
                'error'       => __('Có lỗi xảy ra!', 'crawl-story'),
                'select_category' => __('Vui lòng chọn thể loại!', 'crawl-story'),
            ),
        ));
    }

    /**
     * Render admin page
     */
    public function render_admin_page() {
        require_once CRAWL_STORY_PLUGIN_DIR . 'admin/views/admin-page.php';
    }

    /**
     * AJAX: Get categories
     */
    public function ajax_get_categories() {
        check_ajax_referer('crawl_story_nonce', 'nonce');

        if (!current_user_can('manage_options')) {
            wp_send_json_error(array('message' => 'Permission denied'));
        }

        $api_handler = new Crawl_Story_API_Handler();
        $categories = $api_handler->get_categories();

        if (is_wp_error($categories)) {
            wp_send_json_error(array('message' => $categories->get_error_message()));
        }

        wp_send_json_success(array('categories' => $categories));
    }

    /**
     * AJAX: Sync category
     */
    public function ajax_sync_category() {
        check_ajax_referer('crawl_story_nonce', 'nonce');

        if (!current_user_can('manage_options')) {
            wp_send_json_error(array('message' => 'Permission denied'));
        }

        $category_slug = isset($_POST['category_slug']) ? sanitize_text_field($_POST['category_slug']) : '';
        $category_name = isset($_POST['category_name']) ? sanitize_text_field($_POST['category_name']) : '';

        if (empty($category_slug) || empty($category_name)) {
            wp_send_json_error(array('message' => 'Invalid parameters'));
        }

        // Increase execution time for large imports
        set_time_limit(300);

        $crawler = new Crawl_Story_Crawler();
        $results = $crawler->sync_category($category_slug, $category_name);

        if ($results['success']) {
            wp_send_json_success($results);
        } else {
            wp_send_json_error($results);
        }
    }

    /**
     * AJAX: Process missing chapters
     * Process chapters for stories that don't have chapters yet
     */
    public function ajax_process_missing_chapters() {
        check_ajax_referer('crawl_story_nonce', 'nonce');

        if (!current_user_can('manage_options')) {
            wp_send_json_error(array('message' => 'Permission denied'));
        }

        $limit = isset($_POST['limit']) ? intval($_POST['limit']) : 10;
        $category_slug = isset($_POST['category_slug']) ? sanitize_text_field($_POST['category_slug']) : '';

        // Increase execution time for processing chapters
        set_time_limit(3600);

        $crawler = new Crawl_Story_Crawler();
        $results = $crawler->process_missing_chapters($limit, $category_slug);

        if ($results['success']) {
            wp_send_json_success($results);
        } else {
            wp_send_json_error($results);
        }
    }

    /**
     * AJAX: Get stories list
     * Get list of all stories from category (all pages)
     */
    public function ajax_get_stories_list() {
        check_ajax_referer('crawl_story_nonce', 'nonce');

        if (!current_user_can('manage_options')) {
            wp_send_json_error(array('message' => 'Permission denied'));
        }

        $category_slug = isset($_POST['category_slug']) ? sanitize_text_field($_POST['category_slug']) : '';
        $category_name = isset($_POST['category_name']) ? sanitize_text_field($_POST['category_name']) : '';

        if (empty($category_slug) || empty($category_name)) {
            wp_send_json_error(array('message' => 'Invalid parameters'));
        }

        // Increase execution time
        set_time_limit(300);

        $crawler = new Crawl_Story_Crawler();
        $results = $crawler->get_stories_list($category_slug, $category_name);

        if ($results['success']) {
            wp_send_json_success($results);
        } else {
            wp_send_json_error($results);
        }
    }

    /**
     * AJAX: Process single story
     * Process one story completely (create/update + chapters)
     */
    public function ajax_process_single_story() {
        check_ajax_referer('crawl_story_nonce', 'nonce');

        if (!current_user_can('manage_options')) {
            wp_send_json_error(array('message' => 'Permission denied'));
        }

        $story_data = isset($_POST['story_data']) ? json_decode(stripslashes($_POST['story_data']), true) : array();
        $term_id = isset($_POST['term_id']) ? intval($_POST['term_id']) : 0;

        if (empty($story_data) || empty($term_id)) {
            wp_send_json_error(array('message' => 'Invalid parameters'));
        }

        // Set timeout for single story processing
        set_time_limit(600); // 10 minutes per story

        $crawler = new Crawl_Story_Crawler();
        $result = $crawler->process_single_story($story_data, $term_id);

        if ($result['success']) {
            wp_send_json_success($result);
        } else {
            wp_send_json_error($result);
        }
    }
}

