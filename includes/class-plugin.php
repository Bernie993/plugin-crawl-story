<?php
/**
 * The core plugin class
 */
class Crawl_Story_Plugin {

    /**
     * The loader that's responsible for maintaining and registering all hooks.
     */
    protected $loader;

    /**
     * The unique identifier of this plugin.
     */
    protected $plugin_name;

    /**
     * The current version of the plugin.
     */
    protected $version;

    /**
     * Define the core functionality of the plugin.
     */
    public function __construct() {
        $this->version = CRAWL_STORY_VERSION;
        $this->plugin_name = 'crawl-story';

        $this->load_dependencies();
        $this->register_post_types();
        $this->define_admin_hooks();
        $this->define_public_hooks();
    }

    /**
     * Load the required dependencies for this plugin.
     */
    private function load_dependencies() {
        // Core classes
        require_once CRAWL_STORY_PLUGIN_DIR . 'includes/class-post-type.php';
        require_once CRAWL_STORY_PLUGIN_DIR . 'includes/class-api-handler.php';
        require_once CRAWL_STORY_PLUGIN_DIR . 'includes/class-image-downloader.php';
        require_once CRAWL_STORY_PLUGIN_DIR . 'includes/class-crawler.php';
        
        // Stats helper (for view tracking)
        if (file_exists(CRAWL_STORY_PLUGIN_DIR . 'includes/class-stats-helper.php')) {
            require_once CRAWL_STORY_PLUGIN_DIR . 'includes/class-stats-helper.php';
        }
        
        // Top widget shortcode
        if (file_exists(CRAWL_STORY_PLUGIN_DIR . 'includes/class-top-widget-shortcode.php')) {
            require_once CRAWL_STORY_PLUGIN_DIR . 'includes/class-top-widget-shortcode.php';
        }
        
        // Admin classes
        if (is_admin()) {
            require_once CRAWL_STORY_PLUGIN_DIR . 'admin/class-admin-page.php';
            
            // Only load debug page if file exists
            if (file_exists(CRAWL_STORY_PLUGIN_DIR . 'admin/class-debug-page.php')) {
                require_once CRAWL_STORY_PLUGIN_DIR . 'admin/class-debug-page.php';
            }
            
            // Only load chapter recrawler if file exists
            if (file_exists(CRAWL_STORY_PLUGIN_DIR . 'includes/class-chapter-recrawler.php')) {
                require_once CRAWL_STORY_PLUGIN_DIR . 'includes/class-chapter-recrawler.php';
            }
            
            require_once CRAWL_STORY_PLUGIN_DIR . 'includes/class-chapters-metabox.php';
        }
    }

    /**
     * Register post types and taxonomies (for both admin and frontend)
     */
    private function register_post_types() {
        // Register post type and taxonomy
        $post_type = new Crawl_Story_Post_Type();
        add_action('init', array($post_type, 'register_post_type'));
        add_action('init', array($post_type, 'register_taxonomy'));
        add_action('init', array($post_type, 'register_chapter_post_type'));
    }

    /**
     * Register all of the hooks related to the admin area functionality.
     */
    private function define_admin_hooks() {
        if (!is_admin()) {
            return;
        }

        // Register admin page
        $admin_page = new Crawl_Story_Admin_Page();
        add_action('admin_menu', array($admin_page, 'add_menu_page'));
        add_action('admin_enqueue_scripts', array($admin_page, 'enqueue_styles'));
        add_action('admin_enqueue_scripts', array($admin_page, 'enqueue_scripts'));
        
        // Register AJAX handlers
        add_action('wp_ajax_crawl_story_get_categories', array($admin_page, 'ajax_get_categories'));
        add_action('wp_ajax_crawl_story_sync_category', array($admin_page, 'ajax_sync_category'));
        add_action('wp_ajax_crawl_story_process_missing_chapters', array($admin_page, 'ajax_process_missing_chapters'));
        add_action('wp_ajax_crawl_story_get_stories_list', array($admin_page, 'ajax_get_stories_list'));
        add_action('wp_ajax_crawl_story_process_single_story', array($admin_page, 'ajax_process_single_story'));
        
        // Register debug page (only if class exists)
        if (class_exists('Crawl_Story_Debug_Page')) {
            $debug_page = new Crawl_Story_Debug_Page();
            add_action('admin_menu', array($debug_page, 'add_menu_page'));
        }
        
        // Register chapters metabox
        new Crawl_Story_Chapters_Metabox();
    }

    /**
     * Register all of the hooks related to the public-facing functionality.
     */
    private function define_public_hooks() {
        // Load custom templates with high priority
        add_filter('single_template', array($this, 'load_single_template'), 99);
        add_filter('taxonomy_template', array($this, 'load_taxonomy_template'), 99);
        add_filter('template_include', array($this, 'load_template_include'), 99);
        
        // AJAX handler for sidebar top stories
        add_action('wp_ajax_get_top_stories_sidebar', array($this, 'ajax_get_top_stories_sidebar'));
        add_action('wp_ajax_nopriv_get_top_stories_sidebar', array($this, 'ajax_get_top_stories_sidebar'));
    }

    /**
     * Load custom template for single posts
     */
    public function load_single_template($template) {
        global $post;

        if ($post) {
            // Template for story-chapter
            if ($post->post_type === 'story-chapter') {
                $plugin_template = CRAWL_STORY_PLUGIN_DIR . 'templates/single-story-chapter.php';
                
                if (file_exists($plugin_template)) {
                    return $plugin_template;
                }
            }
            
            // Template for story
            if ($post->post_type === 'story') {
                $plugin_template = CRAWL_STORY_PLUGIN_DIR . 'templates/single-story.php';
                
                if (file_exists($plugin_template)) {
                    return $plugin_template;
                }
            }
        }

        return $template;
    }

    /**
     * Load custom template for taxonomy
     */
    public function load_taxonomy_template($template) {
        // Template for category-story taxonomy
        if (is_tax('category-story')) {
            $plugin_template = CRAWL_STORY_PLUGIN_DIR . 'templates/taxonomy-category-story.php';
            
            if (file_exists($plugin_template)) {
                return $plugin_template;
            }
        }

        return $template;
    }

    /**
     * Override template include (highest priority)
     */
    public function load_template_include($template) {
        global $post;

        // For story post type
        if (is_singular('story')) {
            $plugin_template = CRAWL_STORY_PLUGIN_DIR . 'templates/single-story.php';
            
            if (file_exists($plugin_template)) {
                return $plugin_template;
            }
        }

        // For story-chapter post type
        if (is_singular('story-chapter')) {
            $plugin_template = CRAWL_STORY_PLUGIN_DIR . 'templates/single-story-chapter.php';
            
            if (file_exists($plugin_template)) {
                return $plugin_template;
            }
        }

        // For category-story taxonomy
        if (is_tax('category-story')) {
            $plugin_template = CRAWL_STORY_PLUGIN_DIR . 'templates/taxonomy-category-story.php';
            
            if (file_exists($plugin_template)) {
                return $plugin_template;
            }
        }

        return $template;
    }

    /**
     * AJAX handler for sidebar top stories
     */
    public function ajax_get_top_stories_sidebar() {
        $period = isset($_POST['period']) ? sanitize_text_field($_POST['period']) : 'daily';
        $category_id = isset($_POST['category_id']) ? intval($_POST['category_id']) : 0;
        
        // Build query args
        $args = array(
            'post_type' => 'story',
            'posts_per_page' => 10,
            'orderby' => 'date',
            'order' => 'DESC',
        );
        
        // Add category filter if provided
        if ($category_id > 0) {
            $args['tax_query'] = array(
                array(
                    'taxonomy' => 'category-story',
                    'field' => 'term_id',
                    'terms' => $category_id,
                ),
            );
        }
        
        // Apply period filter if Stats Helper is available
        if (class_exists('Crawl_Story_Stats_Helper')) {
            $date_key = '';
            if ($period === 'weekly') {
                $date_key = '_story_views_weekly_' . date('Y-W');
            } elseif ($period === 'monthly') {
                $date_key = '_story_views_monthly_' . date('Y-m');
            } elseif ($period === 'daily') {
                $date_key = '_story_views_daily_' . date('Y-m-d');
            }
            
            if (!empty($date_key)) {
                $args['meta_key'] = $date_key;
                $args['orderby'] = 'meta_value_num';
                $args['order'] = 'DESC';
            }
        }
        
        // Execute query
        $query = new WP_Query($args);
        
        // Build HTML
        ob_start();
        
        if ($query->have_posts()) :
            $counter = 1;
            while ($query->have_posts()) : $query->the_post();
                $post_id = get_the_ID();
                
                // Get thumbnail
                $thumbnail_url = get_the_post_thumbnail_url($post_id, 'thumbnail');
                if (!$thumbnail_url) {
                    $thumbnail_url = 'https://via.placeholder.com/60x80?text=No+Image';
                }
                
                // Get view count
                $view_count = get_post_meta($post_id, '_story_views', true);
                if (!$view_count) {
                    $view_count = ($post_id * 12345) % 1000000 + 10000;
                }
                
                // Get chapters count
                $chapters_count = get_post_meta($post_id, '_story_chapters_count', true);
                $chapters_count = $chapters_count ? intval($chapters_count) : 0;
                ?>
                <div class="sidebar-story-item">
                    <span class="sidebar-rank"><?php echo $counter; ?></span>
                    <a href="<?php the_permalink(); ?>" class="sidebar-story-link">
                        <div class="sidebar-thumb">
                            <img src="<?php echo esc_url($thumbnail_url); ?>" alt="<?php the_title_attribute(); ?>" loading="lazy">
                        </div>
                        <div class="sidebar-story-info">
                            <h4 class="sidebar-story-title"><?php the_title(); ?></h4>
                            <div class="sidebar-story-meta">
                                <span class="sidebar-views">👁️ <?php echo number_format($view_count); ?></span>
                                <?php if ($chapters_count > 0) : ?>
                                    <span class="sidebar-chapters">📚 <?php echo $chapters_count; ?></span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </a>
                </div>
                <?php
                $counter++;
            endwhile;
            wp_reset_postdata();
        else :
            ?>
            <div class="sidebar-empty">
                <p>Chưa có truyện nào.</p>
            </div>
            <?php
        endif;
        
        $html = ob_get_clean();
        
        wp_send_json_success(array('html' => $html));
    }

    /**
     * Run the loader to execute all of the hooks with WordPress.
     */
    public function run() {
        // Plugin is running
    }

    /**
     * The name of the plugin used to uniquely identify it.
     */
    public function get_plugin_name() {
        return $this->plugin_name;
    }

    /**
     * Retrieve the version number of the plugin.
     */
    public function get_version() {
        return $this->version;
    }
}

