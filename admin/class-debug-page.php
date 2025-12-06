<?php
/**
 * Admin Debug Page for Chapter Images
 */
class Crawl_Story_Debug_Page {

    /**
     * Add debug submenu page
     */
    public function add_menu_page() {
        add_submenu_page(
            'crawl-story',
            'Debug Chapters',
            'Debug Chapters',
            'manage_options',
            'crawl-story-debug',
            array($this, 'render_page')
        );
    }

    /**
     * Render debug page
     */
    public function render_page() {
        ?>
        <div class="wrap">
            <h1>🐛 Debug Chapters</h1>
            
            <div class="notice notice-info">
                <p><strong>Công cụ debug:</strong> Kiểm tra chapters có được tạo hay không, và sửa lỗi chapters không có ảnh.</p>
            </div>

            <!-- Tab Navigation -->
            <h2 class="nav-tab-wrapper">
                <a href="#tab-overview" class="nav-tab nav-tab-active" onclick="switchTab(event, 'tab-overview')">Tổng quan</a>
                <a href="#tab-story-check" class="nav-tab" onclick="switchTab(event, 'tab-story-check')">Kiểm tra Story</a>
                <a href="#tab-check" class="nav-tab" onclick="switchTab(event, 'tab-check')">Kiểm tra Images</a>
                <a href="#tab-test-api" class="nav-tab" onclick="switchTab(event, 'tab-test-api')">Test API</a>
                <a href="#tab-recrawl-one" class="nav-tab" onclick="switchTab(event, 'tab-recrawl-one')">Re-crawl 1 Chapter</a>
                <a href="#tab-recrawl-all" class="nav-tab" onclick="switchTab(event, 'tab-recrawl-all')">Re-crawl Tất cả</a>
            </h2>

            <!-- Tab: Overview -->
            <div id="tab-overview" class="tab-content active">
                <h2>📊 Tổng quan Chapters</h2>
                <?php $this->display_overview(); ?>
            </div>

            <!-- Tab: Check Story -->
            <div id="tab-story-check" class="tab-content" style="display:none;">
                <h2>Kiểm tra Story</h2>
                <p>Nhập Story Post ID để kiểm tra chapters của story đó:</p>
                
                <form method="post" action="">
                    <?php wp_nonce_field('debug_check_story'); ?>
                    <input type="hidden" name="action" value="check_story">
                    
                    <table class="form-table">
                        <tr>
                            <th><label for="story_post_id">Story Post ID:</label></th>
                            <td>
                                <input type="number" name="story_post_id" id="story_post_id" class="regular-text" required>
                                <p class="description">Ví dụ: 3126 (lấy từ URL khi edit story trong WordPress admin)</p>
                            </td>
                        </tr>
                    </table>
                    
                    <p>
                        <button type="submit" class="button button-primary">🔍 Kiểm tra Story</button>
                    </p>
                </form>

                <?php
                if (isset($_POST['action']) && $_POST['action'] === 'check_story') {
                    check_admin_referer('debug_check_story');
                    $this->handle_check_story();
                }
                ?>
            </div>

            <!-- Tab: Check Images Status -->
            <div id="tab-check" class="tab-content" style="display:none;">
                <h2>Kiểm tra trạng thái</h2>
                <form method="post" action="">
                    <?php wp_nonce_field('debug_check_status'); ?>
                    <input type="hidden" name="action" value="check_status">
                    <p>
                        <button type="submit" class="button button-primary">
                            🔍 Kiểm tra số chapters không có ảnh
                        </button>
                    </p>
                </form>

                <?php
                if (isset($_POST['action']) && $_POST['action'] === 'check_status') {
                    check_admin_referer('debug_check_status');
                    $this->handle_check_status();
                }
                ?>
            </div>

            <!-- Tab 2: Test API -->
            <div id="tab-test-api" class="tab-content" style="display:none;">
                <h2>Test API Chapter</h2>
                <p>Nhập Chapter Post ID để test API và xem response:</p>
                
                <form method="post" action="">
                    <?php wp_nonce_field('debug_test_api'); ?>
                    <input type="hidden" name="action" value="test_api">
                    
                    <table class="form-table">
                        <tr>
                            <th><label for="chapter_post_id">Chapter Post ID:</label></th>
                            <td>
                                <input type="number" name="chapter_post_id" id="chapter_post_id" class="regular-text" required>
                                <p class="description">Ví dụ: 24484 (lấy từ URL khi edit chapter)</p>
                            </td>
                        </tr>
                    </table>
                    
                    <p>
                        <button type="submit" class="button button-primary">🧪 Test API</button>
                    </p>
                </form>

                <?php
                if (isset($_POST['action']) && $_POST['action'] === 'test_api') {
                    check_admin_referer('debug_test_api');
                    $this->handle_test_api();
                }
                ?>
            </div>

            <!-- Tab 3: Re-crawl One Chapter -->
            <div id="tab-recrawl-one" class="tab-content" style="display:none;">
                <h2>Re-crawl 1 Chapter</h2>
                <p>Nhập Chapter Post ID để download lại ảnh:</p>
                
                <form method="post" action="">
                    <?php wp_nonce_field('debug_recrawl_one'); ?>
                    <input type="hidden" name="action" value="recrawl_one">
                    
                    <table class="form-table">
                        <tr>
                            <th><label for="chapter_id">Chapter Post ID:</label></th>
                            <td>
                                <input type="number" name="chapter_id" id="chapter_id" class="regular-text" required>
                                <p class="description">Ví dụ: 24484</p>
                            </td>
                        </tr>
                    </table>
                    
                    <p>
                        <button type="submit" class="button button-primary">🔄 Re-crawl Chapter</button>
                    </p>
                </form>

                <?php
                if (isset($_POST['action']) && $_POST['action'] === 'recrawl_one') {
                    check_admin_referer('debug_recrawl_one');
                    $this->handle_recrawl_one();
                }
                ?>
            </div>

            <!-- Tab 4: Re-crawl All -->
            <div id="tab-recrawl-all" class="tab-content" style="display:none;">
                <h2>Re-crawl Tất cả Chapters</h2>
                
                <div class="notice notice-warning">
                    <p><strong>⚠️ Cảnh báo:</strong> Quá trình này có thể mất nhiều thời gian. Trang web có thể bị chậm trong lúc xử lý.</p>
                </div>
                
                <form method="post" action="">
                    <?php wp_nonce_field('debug_recrawl_all'); ?>
                    <input type="hidden" name="action" value="recrawl_all">
                    
                    <table class="form-table">
                        <tr>
                            <th><label for="batch_size">Số chapters mỗi lần:</label></th>
                            <td>
                                <input type="number" name="batch_size" id="batch_size" value="10" min="1" max="50" class="small-text">
                                <p class="description">Khuyến nghị: 10-20 chapters</p>
                            </td>
                        </tr>
                        <tr>
                            <th><label for="batch_offset">Bắt đầu từ chapter thứ:</label></th>
                            <td>
                                <input type="number" name="batch_offset" id="batch_offset" value="0" min="0" class="small-text">
                                <p class="description">Để 0 nếu muốn bắt đầu từ đầu</p>
                            </td>
                        </tr>
                    </table>
                    
                    <p>
                        <button type="submit" class="button button-primary button-large">
                            🚀 Bắt đầu Re-crawl (Batch)
                        </button>
                    </p>
                </form>

                <?php
                if (isset($_POST['action']) && $_POST['action'] === 'recrawl_all') {
                    check_admin_referer('debug_recrawl_all');
                    $this->handle_recrawl_all();
                }
                ?>
            </div>

            <style>
                .tab-content {
                    background: #fff;
                    padding: 20px;
                    border: 1px solid #ccd0d4;
                    border-top: none;
                }
                .debug-result {
                    background: #f0f0f1;
                    border-left: 4px solid #2271b1;
                    padding: 15px;
                    margin: 20px 0;
                    font-family: monospace;
                    white-space: pre-wrap;
                    max-height: 600px;
                    overflow-y: auto;
                }
                .debug-result.error {
                    border-left-color: #d63638;
                    background: #fff5f5;
                }
                .debug-result.success {
                    border-left-color: #00a32a;
                    background: #f0f6f0;
                }
            </style>

            <script>
            function switchTab(event, tabId) {
                event.preventDefault();
                
                // Hide all tabs
                var tabs = document.querySelectorAll('.tab-content');
                tabs.forEach(function(tab) {
                    tab.style.display = 'none';
                });
                
                // Remove active class from all nav tabs
                var navTabs = document.querySelectorAll('.nav-tab');
                navTabs.forEach(function(tab) {
                    tab.classList.remove('nav-tab-active');
                });
                
                // Show selected tab
                document.getElementById(tabId).style.display = 'block';
                event.target.classList.add('nav-tab-active');
            }
            </script>
        </div>
        <?php
    }

    /**
     * Display overview
     */
    private function display_overview() {
        // Get counts
        $stories_count = wp_count_posts('story');
        $chapters_count = wp_count_posts('story-chapter');
        
        $total_stories = isset($stories_count->publish) ? $stories_count->publish : 0;
        $total_chapters = isset($chapters_count->publish) ? $chapters_count->publish : 0;
        
        echo '<div class="debug-result">';
        echo "========================================\n";
        echo "TỔNG QUAN DATABASE\n";
        echo "========================================\n\n";
        
        echo "📚 Stories: " . $total_stories . " stories\n";
        echo "📖 Chapters: " . $total_chapters . " chapters\n\n";
        
        if ($total_stories > 0) {
            $avg_chapters = $total_chapters / $total_stories;
            echo "📊 Trung bình: " . number_format($avg_chapters, 1) . " chapters/story\n\n";
        }
        
        // Get some recent stories
        $recent_stories = get_posts(array(
            'post_type' => 'story',
            'posts_per_page' => 5,
            'orderby' => 'date',
            'order' => 'DESC',
        ));
        
        if (!empty($recent_stories)) {
            echo "========================================\n";
            echo "5 STORIES MỚI NHẤT\n";
            echo "========================================\n\n";
            
            foreach ($recent_stories as $story) {
                // Get chapters for this story
                $story_chapters = get_posts(array(
                    'post_type' => 'story-chapter',
                    'post_parent' => $story->ID,
                    'posts_per_page' => -1,
                ));
                
                $chapters_count = count($story_chapters);
                $chapters_meta_count = get_post_meta($story->ID, '_story_chapters_count', true);
                
                echo "📚 [{$story->ID}] {$story->post_title}\n";
                echo "   Chapters trong DB: {$chapters_count}\n";
                echo "   Chapters trong meta: " . ($chapters_meta_count ? $chapters_meta_count : '0') . "\n";
                
                if ($chapters_count == 0) {
                    echo "   ⚠️  WARNING: Không có chapters trong database!\n";
                }
                
                echo "\n";
            }
            
            echo "💡 Tip: Sử dụng tab 'Kiểm tra Story' để xem chi tiết từng story\n";
        }
        
        echo '</div>';
    }

    /**
     * Handle check story
     */
    private function handle_check_story() {
        $story_post_id = intval($_POST['story_post_id']);
        
        echo '<div class="debug-result">';
        echo "========================================\n";
        echo "KIỂM TRA STORY ID: " . $story_post_id . "\n";
        echo "========================================\n\n";
        
        $story = get_post($story_post_id);
        
        if (!$story || $story->post_type !== 'story') {
            echo "❌ Error: Invalid story post ID hoặc không phải là post type 'story'\n";
            echo '</div>';
            return;
        }
        
        echo "Story: " . $story->post_title . "\n";
        echo "Slug: " . $story->post_name . "\n\n";
        
        // Check chapters in database
        echo "========================================\n";
        echo "CHAPTERS TRONG DATABASE\n";
        echo "========================================\n";
        
        $story_chapters = get_posts(array(
            'post_type' => 'story-chapter',
            'post_parent' => $story_post_id,
            'posts_per_page' => -1,
            'orderby' => 'date',
            'order' => 'ASC',
        ));
        
        $db_chapters_count = count($story_chapters);
        echo "Số chapters: " . $db_chapters_count . "\n\n";
        
        if ($db_chapters_count > 0) {
            echo "Danh sách chapters (10 đầu tiên):\n";
            $count = 0;
            foreach ($story_chapters as $chapter) {
                $count++;
                if ($count > 10) break;
                
                $chapter_num = get_post_meta($chapter->ID, '_chapter_number', true);
                $images_count = get_post_meta($chapter->ID, '_chapter_images_count', true);
                
                echo "  [{$chapter->ID}] {$chapter_num} - {$chapter->post_title}\n";
                echo "     Images: " . ($images_count ? $images_count : '0') . "\n";
            }
            
            if ($db_chapters_count > 10) {
                echo "  ... và " . ($db_chapters_count - 10) . " chapters khác\n";
            }
        } else {
            echo "⚠️  KHÔNG có chapters nào trong database!\n";
        }
        
        // Check metadata
        echo "\n========================================\n";
        echo "METADATA CỦA STORY\n";
        echo "========================================\n";
        
        $chapters_count_meta = get_post_meta($story_post_id, '_story_chapters_count', true);
        $chapters_data_meta = get_post_meta($story_post_id, '_story_chapters', true);
        $chapters_full_meta = get_post_meta($story_post_id, '_crawl_story_chapters_full', true);
        
        echo "_story_chapters_count: " . ($chapters_count_meta ? $chapters_count_meta : '0') . "\n";
        echo "_story_chapters: " . (is_array($chapters_data_meta) ? count($chapters_data_meta) . ' items' : '❌ không có') . "\n";
        echo "_crawl_story_chapters_full: " . ($chapters_full_meta ? '✅ có' : '❌ không có') . "\n\n";
        
        // Parse full chapters data
        if ($chapters_full_meta) {
            $full_data = json_decode($chapters_full_meta, true);
            
            if (is_array($full_data)) {
                echo "Số server trong API data: " . count($full_data) . "\n";
                
                $total_chapters_in_api = 0;
                foreach ($full_data as $server) {
                    if (isset($server['server_data']) && is_array($server['server_data'])) {
                        $total_chapters_in_api += count($server['server_data']);
                    }
                }
                
                echo "Tổng số chapters trong API data: " . $total_chapters_in_api . "\n\n";
                
                // Compare
                echo "========================================\n";
                echo "SO SÁNH\n";
                echo "========================================\n";
                echo "Chapters trong API: " . $total_chapters_in_api . "\n";
                echo "Chapters đã tạo trong DB: " . $db_chapters_count . "\n";
                echo "Chênh lệch: " . ($total_chapters_in_api - $db_chapters_count) . " chapters\n\n";
                
                if ($db_chapters_count < $total_chapters_in_api) {
                    echo "⚠️  PHÁT HIỆN VẤN ĐỀ: Chapters không được tạo đầy đủ!\n";
                    echo "Nguyên nhân có thể:\n";
                    echo "  1. Code có giới hạn chỉ tạo 10 chapters đầu tiên (để tránh timeout)\n";
                    echo "  2. Lỗi trong quá trình crawl\n";
                    echo "  3. API không trả về đầy đủ dữ liệu\n\n";
                    echo "💡 Giải pháp: Cần tạo chức năng crawl chapters riêng biệt\n";
                } else if ($db_chapters_count > 0) {
                    echo "✅ Chapters đã được tạo (có thể đã giới hạn số lượng)\n";
                } else {
                    echo "❌ KHÔNG có chapters nào được tạo!\n";
                }
            }
        } else {
            echo "⚠️  Story này không có metadata chapters từ API\n";
            echo "Có thể story được tạo trước khi có chức năng crawl chapters\n";
        }
        
        echo '</div>';
    }

    /**
     * Handle check status
     */
    private function handle_check_status() {
        set_time_limit(120);
        
        echo '<div class="debug-result">';
        echo "========================================\n";
        echo "Đang kiểm tra...\n";
        echo "========================================\n\n";
        
        $recrawler = new Crawl_Story_Chapter_Recrawler();
        $count = $recrawler->get_chapters_need_recrawl_count();
        
        echo "✅ Tổng số chapters cần re-crawl: " . $count . "\n\n";
        
        // Get total chapters
        $total = wp_count_posts('story-chapter');
        $total_published = isset($total->publish) ? $total->publish : 0;
        
        echo "📊 Thống kê:\n";
        echo "   - Tổng chapters: " . $total_published . "\n";
        echo "   - Chapters có ảnh: " . ($total_published - $count) . "\n";
        echo "   - Chapters KHÔNG có ảnh: " . $count . "\n";
        
        if ($count > 0) {
            echo "\n💡 Hành động tiếp theo:\n";
            echo "   → Vào tab 'Re-crawl Tất cả' để download ảnh cho các chapters này.\n";
        } else {
            echo "\n✅ Tất cả chapters đều đã có ảnh!\n";
        }
        
        echo '</div>';
    }

    /**
     * Handle test API
     */
    private function handle_test_api() {
        set_time_limit(120);
        
        $chapter_post_id = intval($_POST['chapter_post_id']);
        
        echo '<div class="debug-result">';
        echo "========================================\n";
        echo "Test API - Chapter ID: " . $chapter_post_id . "\n";
        echo "========================================\n\n";
        
        $chapter = get_post($chapter_post_id);
        
        if (!$chapter || $chapter->post_type !== 'story-chapter') {
            echo "❌ Error: Invalid chapter post ID\n";
            echo '</div>';
            return;
        }
        
        echo "Chapter: " . $chapter->post_title . "\n\n";
        
        // Get metadata
        $chapter_api_id = get_post_meta($chapter_post_id, '_chapter_api_id', true);
        $chapter_api_url = get_post_meta($chapter_post_id, '_chapter_api_url', true);
        
        echo "Metadata:\n";
        echo "  - _chapter_api_id: " . ($chapter_api_id ?: '❌ NOT SET') . "\n";
        echo "  - _chapter_api_url: " . ($chapter_api_url ?: '❌ NOT SET') . "\n\n";
        
        if (empty($chapter_api_id) && empty($chapter_api_url)) {
            echo "❌ Error: Chapter không có API ID hoặc URL\n";
            echo '</div>';
            return;
        }
        
        if (empty($chapter_api_id)) {
            $chapter_api_id = basename($chapter_api_url);
        }
        
        echo "Testing API với ID: " . $chapter_api_id . "\n\n";
        
        $api_handler = new Crawl_Story_API_Handler();
        $response = $api_handler->get_chapter_detail($chapter_api_id);
        
        if (is_wp_error($response)) {
            echo "❌ API Error: " . $response->get_error_message() . "\n";
            echo '</div>';
            return;
        }
        
        echo "✅ API Response OK\n\n";
        
        $item = isset($response['item']) ? $response['item'] : array();
        $domain_cdn = isset($response['domain_cdn']) ? $response['domain_cdn'] : '';
        
        echo "Domain CDN: " . ($domain_cdn ?: '❌ NOT SET') . "\n";
        echo "Chapter Path: " . (isset($item['chapter_path']) ? $item['chapter_path'] : '❌ NOT SET') . "\n";
        echo "Chapter Images: " . (isset($item['chapter_image']) && is_array($item['chapter_image']) ? count($item['chapter_image']) : '0') . " ảnh\n\n";
        
        if (empty($domain_cdn)) {
            echo "❌ Lỗi: API không trả về domain_cdn\n";
        } elseif (!isset($item['chapter_image']) || !is_array($item['chapter_image'])) {
            echo "❌ Lỗi: API không trả về chapter_image\n";
        } elseif (count($item['chapter_image']) === 0) {
            echo "⚠️  Cảnh báo: Chapter này không có ảnh trong API\n";
        } else {
            echo "✅ API structure OK - Có thể download ảnh\n\n";
            
            // Show first image URL
            $chapter_path = isset($item['chapter_path']) ? $item['chapter_path'] : '';
            $first_img = $item['chapter_image'][0];
            $image_file = isset($first_img['image_file']) ? $first_img['image_file'] : '';
            
            if (!empty($image_file)) {
                $full_url = $domain_cdn . $chapter_path . '/' . $image_file;
                echo "Ví dụ URL ảnh đầu tiên:\n";
                echo $full_url . "\n";
            }
        }
        
        echo '</div>';
    }

    /**
     * Handle recrawl one chapter
     */
    private function handle_recrawl_one() {
        set_time_limit(300);
        
        $chapter_id = intval($_POST['chapter_id']);
        
        echo '<div class="debug-result success">';
        echo "========================================\n";
        echo "Re-crawl Chapter ID: " . $chapter_id . "\n";
        echo "========================================\n\n";
        
        $recrawler = new Crawl_Story_Chapter_Recrawler();
        $result = $recrawler->recrawl_chapter_images($chapter_id);
        
        if (is_wp_error($result)) {
            echo "❌ Error: " . $result->get_error_message() . "\n";
            echo '</div>';
            return;
        }
        
        echo "✅ Thành công!\n\n";
        echo "Chapter: " . $result['chapter_title'] . "\n";
        echo "Số ảnh đã download: " . $result['images_count'] . "\n\n";
        echo "🔗 Xem chapter: " . admin_url('post.php?post=' . $chapter_id . '&action=edit') . "\n";
        
        echo '</div>';
    }

    /**
     * Handle recrawl all chapters
     */
    private function handle_recrawl_all() {
        set_time_limit(600);
        
        $batch_size = isset($_POST['batch_size']) ? intval($_POST['batch_size']) : 10;
        $batch_offset = isset($_POST['batch_offset']) ? intval($_POST['batch_offset']) : 0;
        
        echo '<div class="debug-result success">';
        echo "========================================\n";
        echo "Re-crawl Batch\n";
        echo "========================================\n";
        echo "Batch size: " . $batch_size . "\n";
        echo "Offset: " . $batch_offset . "\n\n";
        
        $recrawler = new Crawl_Story_Chapter_Recrawler();
        $result = $recrawler->recrawl_all_chapters($batch_size, $batch_offset);
        
        echo "========================================\n";
        echo "Kết quả:\n";
        echo "========================================\n";
        echo "Tổng chapters trong batch: " . $result['total'] . "\n";
        echo "Đã xử lý: " . $result['processed'] . "\n";
        echo "Lỗi: " . $result['errors'] . "\n\n";
        
        if (!empty($result['chapters'])) {
            echo "Chi tiết:\n";
            echo "----------------------------------------\n";
            foreach ($result['chapters'] as $ch) {
                if ($ch['status'] === 'success') {
                    echo "✅ [{$ch['id']}] {$ch['title']}\n";
                    echo "   Ảnh: {$ch['images_count']}\n";
                } elseif ($ch['status'] === 'error') {
                    echo "❌ [{$ch['id']}] {$ch['title']}\n";
                    echo "   Lỗi: {$ch['message']}\n";
                } elseif ($ch['status'] === 'skipped') {
                    echo "⏭️  [{$ch['id']}] {$ch['title']}\n";
                    echo "   {$ch['message']}\n";
                }
            }
        }
        
        if ($result['total'] === $batch_size) {
            $next_offset = $batch_offset + $batch_size;
            echo "\n========================================\n";
            echo "💡 Còn nhiều chapters cần xử lý!\n";
            echo "----------------------------------------\n";
            echo "Để xử lý batch tiếp theo:\n";
            echo "  - Batch size: " . $batch_size . "\n";
            echo "  - Offset: " . $next_offset . "\n";
            echo "Hoặc refresh trang này và chạy lại với offset = " . $next_offset . "\n";
        } else {
            echo "\n✅ Đã xử lý hết batch này!\n";
        }
        
        echo '</div>';
    }
}



