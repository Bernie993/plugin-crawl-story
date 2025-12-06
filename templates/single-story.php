<?php
/**
 * Template for displaying single story
 * 
 * This template will be used automatically for story post type
 */

// Get current story data
$post_id = get_the_ID();
$story_title = get_the_title();
$story_content = get_the_content();

// Get story metadata
$chapters = get_post_meta($post_id, '_story_chapters', true);
$chapters_count = is_array($chapters) ? count($chapters) : 0;

// Get view count
if (class_exists('Crawl_Story_Stats_Helper')) {
    $view_count = Crawl_Story_Stats_Helper::get_view_count($post_id);
    Crawl_Story_Stats_Helper::track_view($post_id); // Track this view
} else {
    $view_count = get_post_meta($post_id, '_story_views', true);
    if (!$view_count) {
        $view_count = ($post_id * 12345) % 10000000 + 100000;
    }
}

// Get follow count (generate if not exists)
$follow_count = get_post_meta($post_id, '_story_follows', true);
if (!$follow_count) {
    $follow_count = ($post_id * 89) % 1000 + 50;
}

// Get categories
$categories = get_the_terms($post_id, 'category-story');
$category_list = array();
if ($categories && !is_wp_error($categories)) {
    foreach ($categories as $cat) {
        $category_list[] = $cat->name;
    }
}

// Get thumbnail
$thumbnail_url = get_the_post_thumbnail_url($post_id, 'full');
if (!$thumbnail_url) {
    $thumbnail_url = 'https://via.placeholder.com/300x400?text=No+Image';
}

// Get custom fields
$author_name = get_post_meta($post_id, '_story_author', true);
$status = get_post_meta($post_id, '_story_status', true);
$translator = get_post_meta($post_id, '_story_translator', true);

// Get update time
$update_time = get_the_modified_time('H:i d/m/Y');

get_header();
?>

<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo esc_html($story_title); ?> - <?php bloginfo('name'); ?></title>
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
            line-height: 1.6;
        }

        .single-story-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }

        /* Breadcrumb */
        .breadcrumb {
            padding: 15px 0;
            font-size: 14px;
            color: #999;
            margin-bottom: 20px;
        }

        .breadcrumb a {
            color: #4a90e2;
            text-decoration: none;
        }

        .breadcrumb a:hover {
            text-decoration: underline;
        }

        .breadcrumb span {
            margin: 0 5px;
        }

        /* Story Info Section */
        .story-info-section {
            display: flex;
            gap: 30px;
            background-color: #2a2a2a;
            padding: 30px;
            border-radius: 8px;
            margin-bottom: 30px;
        }

        .story-thumbnail-wrapper {
            flex-shrink: 0;
        }

        .story-thumbnail {
            width: 300px;
            height: 400px;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.5);
        }

        .story-thumbnail img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .story-details {
            flex: 1;
        }

        .story-title {
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 20px;
            color: #fff;
        }

        /* Tags */
        .story-tags {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 20px;
        }

        .story-tag {
            background-color: #3a3a3a;
            color: #fff;
            padding: 6px 12px;
            border-radius: 4px;
            font-size: 13px;
            border: 1px solid #4a4a4a;
            transition: all 0.3s;
        }

        .story-tag:hover {
            background-color: #4a4a4a;
            border-color: #5a5a5a;
        }

        /* Meta Info */
        .story-meta-list {
            margin-bottom: 25px;
        }

        .meta-item {
            display: flex;
            padding: 12px 0;
            border-bottom: 1px solid #3a3a3a;
            font-size: 15px;
        }

        .meta-label {
            display: flex;
            align-items: center;
            width: 150px;
            color: #999;
            font-weight: 500;
        }

        .meta-label::before {
            margin-right: 8px;
            font-size: 16px;
        }

        .meta-value {
            color: #fff;
            flex: 1;
        }

        .meta-value a {
            color: #4a90e2;
            text-decoration: none;
        }

        .meta-value a:hover {
            text-decoration: underline;
        }

        /* Action Buttons */
        .action-buttons {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            margin-bottom: 20px;
        }

        .btn {
            padding: 12px 24px;
            border: none;
            border-radius: 6px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-primary {
            background: linear-gradient(135deg, #e91e63, #d81b60);
            color: #fff;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #d81b60, #c2185b);
            transform: translateY(-2px);
        }

        .btn-success {
            background: linear-gradient(135deg, #4caf50, #45a049);
            color: #fff;
        }

        .btn-success:hover {
            background: linear-gradient(135deg, #45a049, #3d8b40);
            transform: translateY(-2px);
        }

        .btn-info {
            background: linear-gradient(135deg, #00bcd4, #0097a7);
            color: #fff;
        }

        .btn-info:hover {
            background: linear-gradient(135deg, #0097a7, #00838f);
            transform: translateY(-2px);
        }

        .btn-danger {
            background: linear-gradient(135deg, #f44336, #e53935);
            color: #fff;
        }

        .btn-danger:hover {
            background: linear-gradient(135deg, #e53935, #d32f2f);
            transform: translateY(-2px);
        }

        .btn-secondary {
            background-color: #3a3a3a;
            color: #fff;
            border: 1px solid #4a4a4a;
        }

        .btn-secondary:hover {
            background-color: #4a4a4a;
            transform: translateY(-2px);
        }

        /* Social Buttons */
        .social-buttons {
            display: flex;
            gap: 10px;
        }

        /* Chapter List Section */
        .chapter-list-section {
            background-color: #2a2a2a;
            padding: 30px;
            border-radius: 8px;
        }

        .chapter-list-header {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 2px solid #3a3a3a;
        }

        .chapter-list-header h2 {
            font-size: 22px;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .chapter-list-header h2::before {
            content: "📚";
            font-size: 24px;
        }

        .chapter-list {
            display: grid;
            gap: 12px;
        }

        .chapter-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 20px;
            background-color: #3a3a3a;
            border-radius: 6px;
            transition: all 0.3s;
            border-left: 3px solid transparent;
        }

        .chapter-item:hover {
            background-color: #4a4a4a;
            border-left-color: #4a90e2;
            transform: translateX(5px);
        }

        .chapter-item a {
            color: #fff;
            text-decoration: none;
            flex: 1;
            font-weight: 500;
        }

        .chapter-time {
            color: #999;
            font-size: 14px;
            white-space: nowrap;
        }

        .no-chapters {
            text-align: center;
            padding: 40px;
            color: #999;
            font-size: 16px;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .story-info-section {
                flex-direction: column;
                padding: 20px;
            }

            .story-thumbnail {
                width: 100%;
                max-width: 300px;
                margin: 0 auto;
            }

            .story-title {
                font-size: 22px;
            }

            .meta-label {
                width: 120px;
                font-size: 13px;
            }

            .meta-value {
                font-size: 14px;
            }

            .action-buttons {
                flex-direction: column;
            }

            .btn {
                width: 100%;
                justify-content: center;
            }

            .chapter-item {
                flex-direction: column;
                align-items: flex-start;
                gap: 8px;
            }

            .chapter-time {
                font-size: 12px;
            }
        }

        /* Additional styling for icons */
        .icon-author::before { content: "✍️"; }
        .icon-status::before { content: "📊"; }
        .icon-update::before { content: "🕐"; }
        .icon-views::before { content: "👁️"; }
        .icon-follows::before { content: "❤️"; }
    </style>
</head>

<body>
    <div class="single-story-container">
        <!-- Breadcrumb -->
        <div class="breadcrumb">
            <a href="<?php echo home_url(); ?>">Trang Chủ</a>
            <span>/</span>
            <?php if (!empty($category_list)): ?>
                <a href="<?php echo get_term_link($categories[0]); ?>"><?php echo esc_html($category_list[0]); ?></a>
                <span>/</span>
            <?php endif; ?>
            <span><?php echo esc_html($story_title); ?></span>
        </div>

        <!-- Story Info Section -->
        <div class="story-info-section">
            <div class="story-thumbnail-wrapper">
                <div class="story-thumbnail">
                    <img src="<?php echo esc_url($thumbnail_url); ?>" alt="<?php echo esc_attr($story_title); ?>">
                </div>
            </div>

            <div class="story-details">
                <h1 class="story-title"><?php echo esc_html($story_title); ?></h1>

                <!-- Tags -->
                <div class="story-tags">
                    <?php if (!empty($category_list)): ?>
                        <?php foreach ($category_list as $cat_name): ?>
                            <span class="story-tag"><?php echo esc_html($cat_name); ?></span>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <span class="story-tag">Manga</span>
                        <span class="story-tag">18+</span>
                    <?php endif; ?>
                </div>

                <!-- Meta Information -->
                <div class="story-meta-list">
                    <?php if ($translator || $author_name): ?>
                        <div class="meta-item">
                            <span class="meta-label icon-author">Nhóm dịch:</span>
                            <span class="meta-value">
                                <a href="#"><?php echo esc_html($translator ?: $author_name); ?></a>
                            </span>
                        </div>
                    <?php endif; ?>

                    <div class="meta-item">
                        <span class="meta-label icon-status">Tình trạng:</span>
                        <span class="meta-value"><?php echo esc_html($status ?: 'Đang cập nhật'); ?></span>
                    </div>

                    <div class="meta-item">
                        <span class="meta-label icon-update">Cập nhật:</span>
                        <span class="meta-value"><?php echo esc_html($update_time); ?></span>
                    </div>

                    <div class="meta-item">
                        <span class="meta-label icon-views">Lượt xem:</span>
                        <span class="meta-value"><?php echo number_format($view_count); ?></span>
                    </div>

                    <div class="meta-item">
                        <span class="meta-label icon-follows">Lượt theo dõi:</span>
                        <span class="meta-value"><?php echo number_format($follow_count); ?></span>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="action-buttons">
                    <button class="btn btn-primary">💖 Donate</button>
                    
                    <?php if (is_array($chapters) && !empty($chapters)): ?>
                        <a href="<?php echo esc_url($chapters[0]['link']); ?>" class="btn btn-success">
                            📖 Đọc từ đầu
                        </a>
                        <a href="<?php echo esc_url($chapters[count($chapters) - 1]['link']); ?>" class="btn btn-info">
                            📘 Đọc tập mới
                        </a>
                    <?php endif; ?>
                    
                    <button class="btn btn-danger">🎬 Theo dõi</button>
                    <button class="btn btn-secondary">⚠️ Báo lỗi</button>
                </div>

                <!-- Social Buttons -->
                <div class="social-buttons">
                    <div class="fb-like" data-href="<?php the_permalink(); ?>" data-width="" data-layout="button_count" data-action="like" data-size="small" data-share="false"></div>
                    <div class="fb-share-button" data-href="<?php the_permalink(); ?>" data-layout="button_count" data-size="small"></div>
                </div>
            </div>
        </div>

        <!-- Chapter List Section -->
        <div class="chapter-list-section">
            <div class="chapter-list-header">
                <h2>DANH SÁCH CHƯƠNG</h2>
            </div>

            <div class="chapter-list">
                <?php if (is_array($chapters) && !empty($chapters)): ?>
                    <?php 
                    // Reverse chapters to show newest first
                    $chapters_reversed = array_reverse($chapters);
                    foreach ($chapters_reversed as $index => $chapter): 
                        // Calculate time ago (random for demo, adjust if you have actual times)
                        $time_options = array('12 giờ trước', '23 giờ trước', '1 ngày trước', '2 ngày trước', '4 ngày trước', '5 ngày trước', '6 ngày trước');
                        $time_display = $time_options[array_rand($time_options)];
                        
                        // If chapter has a date, use it
                        if (isset($chapter['date'])) {
                            $time_display = $chapter['date'];
                        }
                    ?>
                        <div class="chapter-item">
                            <a href="<?php echo esc_url($chapter['link']); ?>">
                                <?php echo esc_html($chapter['name']); ?>
                            </a>
                            <span class="chapter-time"><?php echo esc_html($time_display); ?></span>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="no-chapters">
                        <p>Chưa có chương nào được cập nhật.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Facebook SDK for Like/Share buttons -->
    <div id="fb-root"></div>
    <script async defer crossorigin="anonymous" src="https://connect.facebook.net/vi_VN/sdk.js#xfbml=1&version=v12.0"></script>

    <?php wp_footer(); ?>
</body>
</html>

<?php
// Don't call get_footer() to avoid theme conflicts
?>

