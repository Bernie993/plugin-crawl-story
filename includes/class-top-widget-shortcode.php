<?php
/**
 * Top Stories Widget Shortcode
 * 
 * Usage:
 * [top_stories_widget period="daily" limit="10" category="manga"]
 * [top_stories_widget period="weekly" limit="5"]
 * [top_stories_widget period="monthly" limit="10"]
 */

class Crawl_Story_Top_Widget_Shortcode {
    
    /**
     * Initialize shortcode
     */
    public static function init() {
        add_shortcode('top_stories_widget', array(__CLASS__, 'render_widget'));
        add_action('wp_enqueue_scripts', array(__CLASS__, 'enqueue_styles'));
    }
    
    /**
     * Enqueue widget styles
     */
    public static function enqueue_styles() {
        // Only load if shortcode is being used
        if (has_shortcode(get_post()->post_content ?? '', 'top_stories_widget')) {
            wp_add_inline_style('wp-block-library', self::get_widget_css());
        }
    }
    
    /**
     * Render widget shortcode
     * 
     * @param array $atts Shortcode attributes
     * @return string HTML output
     */
    public static function render_widget($atts) {
        $atts = shortcode_atts(array(
            'period' => 'daily',        // daily, weekly, monthly
            'limit' => 10,              // Number of stories to show
            'category' => '',           // Category slug (optional)
            'show_tabs' => 'yes',       // Show filter tabs (yes/no)
            'title' => '',              // Custom title (optional)
        ), $atts);
        
        // Validate period
        $valid_periods = array('daily', 'weekly', 'monthly');
        if (!in_array($atts['period'], $valid_periods)) {
            $atts['period'] = 'daily';
        }
        
        // Get term ID if category specified
        $term_id = null;
        if (!empty($atts['category'])) {
            $term = get_term_by('slug', $atts['category'], 'category-story');
            if ($term && !is_wp_error($term)) {
                $term_id = $term->term_id;
            }
        }
        
        // Get current filter from URL
        $current_period = isset($_GET['top_period']) ? sanitize_text_field($_GET['top_period']) : $atts['period'];
        if (!in_array($current_period, $valid_periods)) {
            $current_period = $atts['period'];
        }
        
        // Start output buffering
        ob_start();
        
        // Generate unique ID for this widget
        $widget_id = 'top-stories-' . uniqid();
        
        ?>
        <div class="top-stories-widget" id="<?php echo esc_attr($widget_id); ?>">
            <?php if ($atts['show_tabs'] === 'yes') : ?>
                <!-- Filter Tabs -->
                <div class="top-widget-tabs">
                    <button class="top-widget-tab <?php echo $current_period === 'daily' ? 'active' : ''; ?>" 
                            data-period="daily" 
                            data-widget="<?php echo esc_attr($widget_id); ?>">
                        Top ngày
                    </button>
                    <button class="top-widget-tab <?php echo $current_period === 'weekly' ? 'active' : ''; ?>" 
                            data-period="weekly" 
                            data-widget="<?php echo esc_attr($widget_id); ?>">
                        Top tuần
                    </button>
                    <button class="top-widget-tab <?php echo $current_period === 'monthly' ? 'active' : ''; ?>" 
                            data-period="monthly" 
                            data-widget="<?php echo esc_attr($widget_id); ?>">
                        Top tháng
                    </button>
                </div>
            <?php elseif (!empty($atts['title'])) : ?>
                <h3 class="top-widget-title"><?php echo esc_html($atts['title']); ?></h3>
            <?php endif; ?>
            
            <!-- Stories List -->
            <div class="top-widget-stories" data-period="<?php echo esc_attr($current_period); ?>">
                <?php self::render_stories_list($current_period, $atts['limit'], $term_id); ?>
            </div>
        </div>
        
        <?php if ($atts['show_tabs'] === 'yes') : ?>
        <script>
        (function() {
            const widgetId = '<?php echo esc_js($widget_id); ?>';
            const widget = document.getElementById(widgetId);
            if (!widget) return;
            
            const tabs = widget.querySelectorAll('.top-widget-tab');
            const storiesList = widget.querySelector('.top-widget-stories');
            
            tabs.forEach(tab => {
                tab.addEventListener('click', function() {
                    const period = this.dataset.period;
                    
                    // Update active tab
                    tabs.forEach(t => t.classList.remove('active'));
                    this.classList.add('active');
                    
                    // Show loading
                    storiesList.style.opacity = '0.5';
                    
                    // Update URL (optional)
                    const url = new URL(window.location.href);
                    url.searchParams.set('top_period', period);
                    window.history.replaceState({}, '', url);
                    
                    // Reload stories via AJAX (if available) or page reload
                    setTimeout(() => {
                        window.location.reload();
                    }, 300);
                });
            });
        })();
        </script>
        <?php endif; ?>
        
        <?php
        return ob_get_clean();
    }
    
    /**
     * Render stories list
     * 
     * @param string $period Period (daily, weekly, monthly)
     * @param int $limit Number of stories
     * @param int|null $term_id Category term ID
     */
    private static function render_stories_list($period, $limit, $term_id = null) {
        // Get stories using stats helper if available
        if (class_exists('Crawl_Story_Stats_Helper')) {
            $query = Crawl_Story_Stats_Helper::get_top_stories($period, $limit, $term_id);
        } else {
            // Fallback to date-based query
            $args = array(
                'post_type' => 'story',
                'posts_per_page' => $limit,
                'orderby' => 'date',
                'order' => 'DESC',
            );
            
            if ($term_id) {
                $args['tax_query'] = array(
                    array(
                        'taxonomy' => 'category-story',
                        'field' => 'term_id',
                        'terms' => $term_id,
                    ),
                );
            }
            
            $query = new WP_Query($args);
        }
        
        if ($query->have_posts()) :
            $counter = 1;
            while ($query->have_posts()) : $query->the_post();
                $post_id = get_the_ID();
                
                // Get thumbnail
                $thumbnail_url = get_the_post_thumbnail_url($post_id, 'thumbnail');
                if (!$thumbnail_url) {
                    $thumbnail_url = 'https://via.placeholder.com/80x107?text=No+Image';
                }
                
                // Get view count
                if (class_exists('Crawl_Story_Stats_Helper')) {
                    $view_count = Crawl_Story_Stats_Helper::get_view_count($post_id, $period);
                } else {
                    $view_count = get_post_meta($post_id, '_story_views', true);
                    if (!$view_count) {
                        $view_count = ($post_id * 12345) % 1000000 + 10000;
                    }
                }
                
                // Get chapters count
                $chapters_count = get_post_meta($post_id, '_story_chapters_count', true);
                $chapters_count = $chapters_count ? intval($chapters_count) : 0;
                
                ?>
                <div class="top-widget-item">
                    <span class="top-widget-rank"><?php echo $counter; ?></span>
                    <a href="<?php the_permalink(); ?>" class="top-widget-link">
                        <div class="top-widget-thumb">
                            <img src="<?php echo esc_url($thumbnail_url); ?>" alt="<?php the_title_attribute(); ?>" loading="lazy">
                        </div>
                        <div class="top-widget-info">
                            <h4 class="top-widget-story-title"><?php the_title(); ?></h4>
                            <div class="top-widget-meta">
                                <span class="top-widget-views">👁️ <?php echo number_format($view_count); ?></span>
                                <?php if ($chapters_count > 0) : ?>
                                    <span class="top-widget-chapters">📚 <?php echo $chapters_count; ?> Ch</span>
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
            <div class="top-widget-empty">
                <p>Chưa có truyện nào.</p>
            </div>
            <?php
        endif;
    }
    
    /**
     * Get widget CSS
     * 
     * @return string CSS code
     */
    private static function get_widget_css() {
        return "
        /* Top Stories Widget Styles */
        .top-stories-widget {
            background-color: #2a2a2a;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
        }
        
        /* Widget Tabs */
        .top-widget-tabs {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
            border-bottom: 2px solid #1a1a1a;
            padding-bottom: 15px;
        }
        
        .top-widget-tab {
            background: none;
            border: none;
            color: #999;
            font-size: 14px;
            font-weight: 500;
            padding: 8px 16px;
            cursor: pointer;
            transition: all 0.3s;
            border-radius: 4px;
            flex: 1;
        }
        
        .top-widget-tab:hover {
            color: #fff;
            background-color: #1a1a1a;
        }
        
        .top-widget-tab.active {
            color: #fff;
            background-color: #8b0000;
        }
        
        /* Widget Title */
        .top-widget-title {
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 20px;
            color: #fff;
            padding-bottom: 15px;
            border-bottom: 2px solid #1a1a1a;
        }
        
        /* Stories List */
        .top-widget-stories {
            transition: opacity 0.3s;
        }
        
        .top-widget-item {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            margin-bottom: 15px;
            padding-bottom: 15px;
            border-bottom: 1px solid #1a1a1a;
        }
        
        .top-widget-item:last-child {
            margin-bottom: 0;
            padding-bottom: 0;
            border-bottom: none;
        }
        
        .top-widget-rank {
            display: flex;
            align-items: center;
            justify-content: center;
            min-width: 28px;
            height: 28px;
            background: linear-gradient(135deg, #8b0000, #5a0000);
            color: #fff;
            border-radius: 4px;
            font-weight: 700;
            font-size: 14px;
            flex-shrink: 0;
        }
        
        .top-widget-link {
            display: flex;
            gap: 12px;
            text-decoration: none;
            color: inherit;
            flex: 1;
            transition: opacity 0.3s;
        }
        
        .top-widget-link:hover {
            opacity: 0.8;
        }
        
        .top-widget-thumb {
            width: 60px;
            height: 80px;
            border-radius: 4px;
            overflow: hidden;
            background-color: #1a1a1a;
            flex-shrink: 0;
        }
        
        .top-widget-thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .top-widget-info {
            flex: 1;
            min-width: 0;
        }
        
        .top-widget-story-title {
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 8px;
            color: #fff;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            text-overflow: ellipsis;
            line-height: 1.4;
        }
        
        .top-widget-meta {
            display: flex;
            gap: 12px;
            font-size: 12px;
            color: #999;
        }
        
        .top-widget-views,
        .top-widget-chapters {
            display: flex;
            align-items: center;
            gap: 4px;
        }
        
        .top-widget-empty {
            text-align: center;
            padding: 40px 20px;
            color: #999;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .top-stories-widget {
                padding: 15px;
            }
            
            .top-widget-tabs {
                gap: 5px;
            }
            
            .top-widget-tab {
                font-size: 13px;
                padding: 6px 12px;
            }
            
            .top-widget-thumb {
                width: 50px;
                height: 67px;
            }
            
            .top-widget-story-title {
                font-size: 13px;
            }
        }
        ";
    }
}

// Initialize shortcode
Crawl_Story_Top_Widget_Shortcode::init();

