<?php
/**
 * Admin page template
 */

if (!defined('ABSPATH')) {
    exit;
}
?>

<div class="wrap crawl-story-admin">
    <h1><?php echo esc_html(get_admin_page_title()); ?></h1>

    <div class="crawl-story-container">
        <div class="crawl-story-card">
            <h2>Chọn thể loại truyện để đồng bộ</h2>
            
            <div class="crawl-story-form">
                <div class="form-group">
                    <label for="story-category">Thể loại:</label>
                    <select id="story-category" class="crawl-story-select">
                        <option value="">-- Chọn thể loại --</option>
                    </select>
                    <span class="spinner" id="category-spinner"></span>
                </div>

                <div class="form-group">
                    <button type="button" id="btn-sync" class="button button-primary button-large">
                        <span class="dashicons dashicons-update"></span>
                        Đồng bộ
                    </button>
                </div>

                <div id="sync-progress" class="crawl-story-progress" style="display: none;">
                    <h3>Đang đồng bộ truyện...</h3>
                    <div class="progress-bar">
                        <div class="progress-bar-fill"></div>
                    </div>
                    <p class="progress-text">
                        <span class="current-story">0</span>/<span class="total-stories">0</span> truyện
                        <span class="progress-percent">(0%)</span>
                    </p>
                    
                    <div class="stories-progress-list" style="max-height: 400px; overflow-y: auto; margin-top: 20px; border: 1px solid #ddd; padding: 15px; background: #fff;">
                        <!-- Progress items will be added here by JavaScript -->
                    </div>
                </div>

                <div id="sync-result" class="crawl-story-result" style="display: none;">
                    <div class="notice">
                        <p class="result-message"></p>
                    </div>
                    <div class="result-stats">
                        <h3>Thống kê:</h3>
                        <ul>
                            <li>Tổng số truyện: <strong class="stat-total">0</strong></li>
                            <li>Tạo mới: <strong class="stat-created">0</strong></li>
                            <li>Cập nhật: <strong class="stat-updated">0</strong></li>
                            <li>Lỗi: <strong class="stat-errors">0</strong></li>
                            <li>Tổng chapters: <strong class="stat-chapters">0</strong></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <div class="crawl-story-card" style="background: #fff3cd; border-left: 4px solid #ffc107;">
            <h2>🔧 Xử lý Chapters cho Stories chưa có Chapters</h2>
            <p><strong>Chức năng này giúp xử lý chapters cho các stories đã được tạo nhưng chưa có chapters.</strong></p>
            <p>Sử dụng khi: Phase 3 bị timeout hoặc lỗi, stories đã được tạo nhưng chưa có chapters.</p>
            
            <div class="crawl-story-form">
                <div class="form-group">
                    <label for="missing-chapters-limit">Số lượng stories mỗi lần xử lý:</label>
                    <input type="number" id="missing-chapters-limit" value="10" min="1" max="50" style="width: 80px;">
                    <small>Khuyến nghị: 10-20 stories/lần để tránh timeout</small>
                </div>

                <div class="form-group">
                    <label for="missing-chapters-category">Lọc theo thể loại (tùy chọn):</label>
                    <select id="missing-chapters-category" class="crawl-story-select">
                        <option value="">Đang tải...</option>
                    </select>
                    <span class="spinner" id="missing-category-spinner"></span>
                </div>

                <div class="form-group">
                    <button type="button" id="btn-process-missing" class="button button-secondary button-large">
                        <span class="dashicons dashicons-admin-tools"></span>
                        Xử lý Chapters
                    </button>
                </div>

                <div id="missing-progress" class="crawl-story-progress" style="display: none;">
                    <div class="progress-bar">
                        <div class="progress-bar-fill"></div>
                    </div>
                    <p class="progress-text">Đang xử lý chapters...</p>
                </div>

                <div id="missing-result" class="crawl-story-result" style="display: none;">
                    <div class="notice">
                        <p class="result-message"></p>
                    </div>
                    <div class="result-stats" style="display: none;">
                        <h3>Thống kê:</h3>
                        <ul>
                            <li>Đã kiểm tra: <strong class="stat-total-checked">0</strong> stories</li>
                            <li>Không có chapters: <strong class="stat-without-chapters">0</strong></li>
                            <li>Đã xử lý: <strong class="stat-processed">0</strong></li>
                            <li>Lỗi: <strong class="stat-errors">0</strong></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <div class="crawl-story-card">
            <h2>Hướng dẫn sử dụng</h2>
            <ol>
                <li>Chọn thể loại truyện từ danh sách</li>
                <li>Click nút "Đồng bộ" để bắt đầu crawl dữ liệu</li>
                <li>Plugin sẽ tự động:
                    <ul>
                        <li>Tạo chuyên mục tương ứng trong Category Story</li>
                        <li>Crawl tất cả truyện của thể loại đó</li>
                        <li>Tải về và lưu tất cả hình ảnh vào thư viện</li>
                        <li>Tạo bài viết Story với đầy đủ thông tin</li>
                    </ul>
                </li>
                <li>Nếu thể loại đã tồn tại, chỉ crawl thêm các truyện mới chưa có</li>
            </ol>
        </div>

        <div class="crawl-story-card">
            <h2>Thông tin</h2>
            <table class="crawl-story-info-table">
                <tr>
                    <td><strong>Tổng số Story:</strong></td>
                    <td><?php echo wp_count_posts('story')->publish; ?></td>
                </tr>
                <tr>
                    <td><strong>Tổng số Category:</strong></td>
                    <td><?php echo wp_count_terms('category-story'); ?></td>
                </tr>
                <tr>
                    <td><strong>API Endpoint:</strong></td>
                    <td><code><?php echo CRAWL_STORY_API_BASE; ?></code></td>
                </tr>
            </table>
        </div>
    </div>
</div>

