<?php
/**
 * Template for displaying Category Story taxonomy archive
 */

// Get current term
$term = get_queried_object();
$category_name = $term->name;

get_header();
?>

<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo esc_html($category_name); ?> - <?php bloginfo('name'); ?></title>
    <?php wp_head(); ?>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
            background-color: #1a1a1a;
            color: #ffffff;
        }

        .story-category-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 20px;
        }

        /* Two Column Layout */
        .content-wrapper {
            display: grid;
            grid-template-columns: 1fr 350px;
            gap: 30px;
            margin-top: 30px;
        }

        .main-content {
            min-width: 0;
        }

        .sidebar {
            position: sticky;
            top: 20px;
            height: fit-content;
        }

        /* Header */
        .site-header {
            display: flex;
            align-items: center;
            padding: 20px 0;
            margin-bottom: 20px;
        }

        .site-logo {
            font-size: 24px;
            font-weight: bold;
            color: #4a90e2;
            margin-right: 30px;
            text-decoration: none;
        }

        .site-logo::before {
            content: "📚";
            margin-right: 10px;
        }

        .site-title {
            font-size: 20px;
            font-weight: 500;
        }

        /* Filter Tabs */
        .filter-tabs {
            display: flex;
            gap: 15px;
            margin-bottom: 30px;
            padding: 15px 0;
            border-bottom: 2px solid #2a2a2a;
        }

        .filter-tab {
            background: none;
            border: none;
            color: #999;
            font-size: 16px;
            font-weight: 500;
            padding: 10px 20px;
            cursor: pointer;
            transition: all 0.3s;
            border-radius: 5px;
        }

        .filter-tab:hover {
            color: #fff;
            background-color: #2a2a2a;
        }

        .filter-tab.active {
            color: #fff;
            background-color: #8b0000;
        }

        /* Category Banner */
        .category-banner {
            background: linear-gradient(135deg, #8b0000 0%, #5a0000 100%);
            padding: 20px 30px;
            margin-bottom: 30px;
            border-radius: 8px;
        }

        .category-banner h1 {
            font-size: 18px;
            font-weight: 500;
        }

        /* Stories Grid */
        .stories-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }

        .story-card {
            position: relative;
            background-color: #2a2a2a;
            border-radius: 8px;
            overflow: hidden;
            transition: transform 0.3s, box-shadow 0.3s;
            cursor: pointer;
        }

        .story-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.5);
        }

        .story-card a {
            text-decoration: none;
            color: inherit;
        }

        .story-thumbnail {
            position: relative;
            width: 100%;
            padding-bottom: 133%;
            overflow: hidden;
            background-color: #1a1a1a;
        }

        .story-thumbnail img {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .story-label {
            position: absolute;
            top: 10px;
            left: 10px;
            background-color: rgba(255, 87, 34, 0.9);
            color: white;
            padding: 4px 12px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 600;
            z-index: 2;
        }

        .story-stats {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: linear-gradient(to top, rgba(0, 0, 0, 0.8), transparent);
            padding: 40px 10px 10px;
            display: flex;
            justify-content: space-between;
            font-size: 12px;
            color: #fff;
            z-index: 2;
        }

        .stat-item {
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .story-info {
            padding: 15px;
        }

        .story-title {
            font-size: 15px;
            font-weight: 600;
            margin-bottom: 8px;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            text-overflow: ellipsis;
            line-height: 1.4;
            min-height: 42px;
            color: #fff;
        }

        .story-meta {
            display: flex;
            justify-content: space-between;
            font-size: 13px;
            color: #999;
        }

        .story-chapter {
            color: #4a90e2;
        }

        .story-time {
            color: #999;
        }

        /* Pagination */
        .pagination {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-top: 40px;
        }

        .pagination a,
        .pagination span {
            padding: 10px 15px;
            background-color: #2a2a2a;
            color: #fff;
            text-decoration: none;
            border-radius: 5px;
            transition: all 0.3s;
        }

        .pagination a:hover {
            background-color: #8b0000;
        }

        .pagination .current {
            background-color: #8b0000;
        }

        /* Loading Spinner */
        .loading {
            text-align: center;
            padding: 40px;
            color: #999;
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .content-wrapper {
                grid-template-columns: 1fr;
            }

            .sidebar {
                position: static;
                margin-top: 40px;
            }
        }

        @media (max-width: 768px) {
            .stories-grid {
                grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
                gap: 15px;
            }

            .story-title {
                font-size: 14px;
            }

            .filter-tabs {
                overflow-x: auto;
                white-space: nowrap;
            }
        }

        /* Sidebar Top Widget Styles */
        .sidebar-widget {
            background-color: #2a2a2a;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
        }

        .sidebar-widget-title {
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 20px;
            color: #fff;
            padding-bottom: 15px;
            border-bottom: 2px solid #1a1a1a;
        }

        .sidebar-tabs {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
            border-bottom: 2px solid #1a1a1a;
            padding-bottom: 15px;
        }

        .sidebar-tab {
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

        .sidebar-tab:hover {
            color: #fff;
            background-color: #1a1a1a;
        }

        .sidebar-tab.active {
            color: #fff;
            background-color: #8b0000;
        }

        .sidebar-stories {
            transition: opacity 0.3s;
        }

        .sidebar-story-item {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            margin-bottom: 15px;
            padding-bottom: 15px;
            border-bottom: 1px solid #1a1a1a;
        }

        .sidebar-story-item:last-child {
            margin-bottom: 0;
            padding-bottom: 0;
            border-bottom: none;
        }

        .sidebar-rank {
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

        .sidebar-story-link {
            display: flex;
            gap: 12px;
            text-decoration: none;
            color: inherit;
            flex: 1;
            transition: opacity 0.3s;
        }

        .sidebar-story-link:hover {
            opacity: 0.8;
        }

        .sidebar-thumb {
            width: 60px;
            height: 80px;
            border-radius: 4px;
            overflow: hidden;
            background-color: #1a1a1a;
            flex-shrink: 0;
        }

        .sidebar-thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .sidebar-story-info {
            flex: 1;
            min-width: 0;
        }

        .sidebar-story-title {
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

        .sidebar-story-meta {
            display: flex;
            gap: 12px;
            font-size: 12px;
            color: #999;
        }

        .sidebar-views,
        .sidebar-chapters {
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .sidebar-empty {
            text-align: center;
            padding: 40px 20px;
            color: #999;
        }
    </style>
</head>

<body>
    <div class="story-category-container">
        <!-- Header -->
        <div class="site-header">
            <a href="<?php echo home_url(); ?>" class="site-logo"><?php echo strtoupper(esc_html($category_name)); ?></a>
        </div>

        <!-- Two Column Layout -->
        <div class="content-wrapper">
            <!-- Main Content -->
            <div class="main-content">
                <!-- Stories Grid -->
                <div class="stories-grid">
            <?php
            // Get filter from URL
            $filter = isset($_GET['filter']) ? sanitize_text_field($_GET['filter']) : '';
            
            // Get stories in this category
            $paged = (get_query_var('paged')) ? get_query_var('paged') : 1;
            
            // Build query arguments
            $args = array(
                'post_type' => 'story',
                'posts_per_page' => 24,
                'paged' => $paged,
                'tax_query' => array(
                    array(
                        'taxonomy' => 'category-story',
                        'field' => 'term_id',
                        'terms' => $term->term_id,
                    ),
                ),
            );
            
            // Apply filter if Stats Helper is available
            if (!empty($filter) && class_exists('Crawl_Story_Stats_Helper')) {
                if ($filter === 'week') {
                    $date_key = '_story_views_weekly_' . date('Y-W');
                } elseif ($filter === 'month') {
                    $date_key = '_story_views_monthly_' . date('Y-m');
                } else {
                    $date_key = '';
                }
                
                if (!empty($date_key)) {
                    $args['meta_key'] = $date_key;
                    $args['orderby'] = 'meta_value_num';
                    $args['order'] = 'DESC';
                }
            } else {
                // Default ordering by date
                $args['orderby'] = 'date';
                $args['order'] = 'DESC';
            }

            $query = new WP_Query($args);

            if ($query->have_posts()) :
                while ($query->have_posts()) : $query->the_post();
                    $post_id = get_the_ID();
                    
                    // Get story metadata
                    $chapters_count = get_post_meta($post_id, '_story_chapters_count', true);
                    $chapters_count = $chapters_count ? intval($chapters_count) : 0;
                    
                    // Get view count (use helper if available)
                    if (class_exists('Crawl_Story_Stats_Helper')) {
                        $view_count = Crawl_Story_Stats_Helper::get_view_count($post_id);
                    } else {
                        $view_count = get_post_meta($post_id, '_story_views', true);
                        if (!$view_count) {
                            $view_count = ($post_id * 12345) % 10000000 + 100000;
                        }
                    }
                    
                    // Get comment count (use real if available, otherwise generate)
                    $comment_count = get_comments_number($post_id);
                    if ($comment_count == 0) {
                        $comment_count = ($post_id * 67) % 1000 + 1;
                    }
                    
                    // Get thumbnail
                    $thumbnail_url = get_the_post_thumbnail_url($post_id, 'medium');
                    if (!$thumbnail_url) {
                        $thumbnail_url = 'https://via.placeholder.com/250x330?text=No+Image';
                    }
                    
                    // Get latest chapter info
                    $chapters = get_post_meta($post_id, '_story_chapters', true);
                    $latest_chapter = '';
                    if (is_array($chapters) && !empty($chapters)) {
                        $latest_chapter = $chapters[count($chapters) - 1]['name'] ?? '';
                    }
                    
                    // Get post time
                    $post_time = human_time_diff(get_the_time('U'), current_time('timestamp'));
                    
                    // Get category for label
                    $categories = get_the_terms($post_id, 'category-story');
                    $category_label = '';
                    if ($categories && !is_wp_error($categories)) {
                        $category_label = strtoupper($categories[0]->name);
                    }
                    ?>
                    
                    <div class="story-card">
                        <a href="<?php the_permalink(); ?>">
                            <div class="story-thumbnail">
                                <?php if ($category_label): ?>
                                    <span class="story-label"><?php echo esc_html($category_label); ?></span>
                                <?php endif; ?>
                                
                                <img src="<?php echo esc_url($thumbnail_url); ?>" alt="<?php the_title_attribute(); ?>" loading="lazy">
                                
                                <div class="story-stats">
                                    <span class="stat-item">
                                        👁️ <?php echo number_format($view_count); ?>
                                    </span>
                                    <span class="stat-item">
                                        💬 <?php echo number_format($comment_count); ?>
                                    </span>
                                </div>
                            </div>
                            
                            <div class="story-info">
                                <h3 class="story-title"><?php the_title(); ?></h3>
                                <div class="story-meta">
                                    <span class="story-chapter">
                                        <?php echo $latest_chapter ? esc_html($latest_chapter) : 'Chapter ' . $chapters_count; ?>
                                    </span>
                                    <span class="story-time">
                                        <?php echo $post_time; ?> trước
                                    </span>
                                </div>
                            </div>
                        </a>
                    </div>
                    
                <?php
                endwhile;
            else :
                ?>
                <div class="loading">
                    <p>Không có truyện nào trong danh mục này.</p>
                </div>
            <?php
            endif;
            ?>
                </div>

                <!-- Pagination -->
                <?php if ($query->max_num_pages > 1) : ?>
                    <div class="pagination">
                        <?php
                        echo paginate_links(array(
                            'total' => $query->max_num_pages,
                            'current' => $paged,
                            'prev_text' => '« Trước',
                            'next_text' => 'Sau »',
                            'type' => 'plain',
                        ));
                        ?>
                    </div>
                <?php endif; ?>

                <?php wp_reset_postdata(); ?>
            </div>
            <!-- End Main Content -->

            <!-- Sidebar -->
            <aside class="sidebar">
                <!-- Top Stories Widget -->
                <div class="sidebar-widget" id="top-stories-sidebar">
                    <h3 class="sidebar-widget-title">Top Truyện</h3>
                    
                    <!-- Sidebar Tabs -->
                    <div class="sidebar-tabs">
                        <button class="sidebar-tab active" data-period="daily">Top ngày</button>
                        <button class="sidebar-tab" data-period="weekly">Top tuần</button>
                        <button class="sidebar-tab" data-period="monthly">Top tháng</button>
                    </div>
                    
                    <!-- Sidebar Stories List -->
                    <div class="sidebar-stories" data-category="<?php echo esc_attr($term->term_id); ?>">
                        <?php
                        // Get top stories for sidebar (daily by default)
                        $sidebar_args = array(
                            'post_type' => 'story',
                            'posts_per_page' => 10,
                            'tax_query' => array(
                                array(
                                    'taxonomy' => 'category-story',
                                    'field' => 'term_id',
                                    'terms' => $term->term_id,
                                ),
                            ),
                            'orderby' => 'date',
                            'order' => 'DESC',
                        );
                        
                        $sidebar_query = new WP_Query($sidebar_args);
                        
                        if ($sidebar_query->have_posts()) :
                            $counter = 1;
                            while ($sidebar_query->have_posts()) : $sidebar_query->the_post();
                                $sidebar_post_id = get_the_ID();
                                
                                // Get thumbnail
                                $sidebar_thumbnail = get_the_post_thumbnail_url($sidebar_post_id, 'thumbnail');
                                if (!$sidebar_thumbnail) {
                                    $sidebar_thumbnail = 'https://via.placeholder.com/60x80?text=No+Image';
                                }
                                
                                // Get view count
                                $sidebar_views = get_post_meta($sidebar_post_id, '_story_views', true);
                                if (!$sidebar_views) {
                                    $sidebar_views = ($sidebar_post_id * 12345) % 1000000 + 10000;
                                }
                                
                                // Get chapters count
                                $sidebar_chapters = get_post_meta($sidebar_post_id, '_story_chapters_count', true);
                                $sidebar_chapters = $sidebar_chapters ? intval($sidebar_chapters) : 0;
                                ?>
                                <div class="sidebar-story-item">
                                    <span class="sidebar-rank"><?php echo $counter; ?></span>
                                    <a href="<?php the_permalink(); ?>" class="sidebar-story-link">
                                        <div class="sidebar-thumb">
                                            <img src="<?php echo esc_url($sidebar_thumbnail); ?>" alt="<?php the_title_attribute(); ?>" loading="lazy">
                                        </div>
                                        <div class="sidebar-story-info">
                                            <h4 class="sidebar-story-title"><?php the_title(); ?></h4>
                                            <div class="sidebar-story-meta">
                                                <span class="sidebar-views">👁️ <?php echo number_format($sidebar_views); ?></span>
                                                <?php if ($sidebar_chapters > 0) : ?>
                                                    <span class="sidebar-chapters">📚 <?php echo $sidebar_chapters; ?></span>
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
                        ?>
                    </div>
                </div>
            </aside>
            <!-- End Sidebar -->
        </div>
        <!-- End Two Column Layout -->
    </div>

    <script>
        // Filter tabs functionality (main content)
        document.querySelectorAll('.filter-tab').forEach(tab => {
            tab.addEventListener('click', function() {
                // Remove active class from all tabs
                document.querySelectorAll('.filter-tab').forEach(t => t.classList.remove('active'));
                
                // Add active class to clicked tab
                this.classList.add('active');
                
                // Get filter type
                const filter = this.dataset.filter;
                console.log('Filtering by:', filter);
                
                // Reload page with filter parameter
                const currentUrl = new URL(window.location.href);
                if (filter) {
                    currentUrl.searchParams.set('filter', filter);
                } else {
                    currentUrl.searchParams.delete('filter');
                }
                
                // Redirect to filtered page
                window.location.href = currentUrl.toString();
            });
        });
        
        // Check URL for filter parameter on page load
        window.addEventListener('DOMContentLoaded', function() {
            const urlParams = new URLSearchParams(window.location.search);
            const filter = urlParams.get('filter');
            
            if (filter) {
                const filterTab = document.querySelector(`[data-filter="${filter}"]`);
                if (filterTab) {
                    document.querySelectorAll('.filter-tab').forEach(t => t.classList.remove('active'));
                    filterTab.classList.add('active');
                }
            }
        });

        // Sidebar tabs functionality
        document.querySelectorAll('.sidebar-tab').forEach(tab => {
            tab.addEventListener('click', function() {
                const period = this.dataset.period;
                const categoryId = document.querySelector('.sidebar-stories').dataset.category;
                
                // Update active tab
                document.querySelectorAll('.sidebar-tab').forEach(t => t.classList.remove('active'));
                this.classList.add('active');
                
                // Show loading
                const storiesContainer = document.querySelector('.sidebar-stories');
                storiesContainer.style.opacity = '0.5';
                
                // Build AJAX URL
                const ajaxUrl = '<?php echo admin_url('admin-ajax.php'); ?>';
                const data = new FormData();
                data.append('action', 'get_top_stories_sidebar');
                data.append('period', period);
                data.append('category_id', categoryId);
                
                // Fetch data
                fetch(ajaxUrl, {
                    method: 'POST',
                    body: data
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        storiesContainer.innerHTML = data.data.html;
                    }
                    storiesContainer.style.opacity = '1';
                })
                .catch(error => {
                    console.error('Error:', error);
                    storiesContainer.style.opacity = '1';
                });
            });
        });
    </script>

    <?php wp_footer(); ?>
</body>
</html>

<?php
// Don't call get_footer() if you don't want theme footer
// get_footer();
?>

