/**
 * Admin JavaScript for Crawl Story Plugin
 */

(function($) {
    'use strict';

    $(document).ready(function() {
        const $categorySelect = $('#story-category');
        const $categorySpinner = $('#category-spinner');
        const $btnSync = $('#btn-sync');
        const $syncProgress = $('#sync-progress');
        const $syncResult = $('#sync-result');

        // Configuration
        const AJAX_TIMEOUT = 600000; // 10 minutes per story (was unlimited)
        const MAX_RETRIES = 3; // Retry failed requests up to 3 times
        const RETRY_DELAY = 2000; // 2 seconds delay between retries

        /**
         * Load categories from API
         */
        function loadCategories() {
            $categorySpinner.addClass('is-active');
            $categorySelect.prop('disabled', true);

            $.ajax({
                url: crawlStoryAdmin.ajaxurl,
                type: 'POST',
                timeout: 30000, // 30 seconds for loading categories
                data: {
                    action: 'crawl_story_get_categories',
                    nonce: crawlStoryAdmin.nonce
                },
                success: function(response) {
                    if (response.success) {
                        const categories = response.data.categories;
                        
                        $categorySelect.empty();
                        $categorySelect.append('<option value="">-- Chọn thể loại --</option>');
                        
                        $.each(categories, function(index, category) {
                            $categorySelect.append(
                                $('<option></option>')
                                    .val(category.slug)
                                    .text(category.name)
                                    .data('name', category.name)
                            );
                        });
                        
                        $categorySelect.prop('disabled', false);
                    } else {
                        showError('Không thể tải danh sách thể loại: ' + response.data.message);
                    }
                },
                error: function(xhr, status, error) {
                    let errorMsg = 'Có lỗi xảy ra khi tải danh sách thể loại!';
                    if (status === 'timeout') {
                        errorMsg += ' (Timeout)';
                    } else if (xhr.responseText) {
                        errorMsg += ' (' + error + ')';
                    }
                    showError(errorMsg);
                },
                complete: function() {
                    $categorySpinner.removeClass('is-active');
                }
            });
        }

        /**
         * Sync category - NEW APPROACH
         * Step 1: Get list of all stories
         * Step 2: Process each story one by one with AJAX (with retry mechanism)
         */
        let storiesList = [];
        let currentStoryIndex = 0;
        let termId = 0;
        let stats = {
            total: 0,
            created: 0,
            updated: 0,
            errors: 0,
            totalChapters: 0
        };

        function syncCategory() {
            const categorySlug = $categorySelect.val();
            const categoryName = $categorySelect.find(':selected').data('name');

            if (!categorySlug) {
                alert(crawlStoryAdmin.strings.select_category);
                return;
            }

            // Confirm
            if (!confirm('Bạn có chắc chắn muốn đồng bộ thể loại "' + categoryName + '"?\n\nQuá trình này sẽ xử lý TẤT CẢ truyện trong thể loại (có thể mất nhiều giờ).\n\nBạn có thể rời khỏi trang này, quá trình sẽ tiếp tục chạy ở background.')) {
                return;
            }

            // Reset variables
            storiesList = [];
            currentStoryIndex = 0;
            termId = 0;
            stats = {
                total: 0,
                created: 0,
                updated: 0,
                errors: 0,
                totalChapters: 0
            };

            // Show progress
            $syncResult.hide();
            $syncProgress.show();
            $('.stories-progress-list').empty();
            $('.progress-text .current-story').text('0');
            $('.progress-text .total-stories').text('?');
            $('.progress-text .progress-percent').text('(0%)');
            $('.progress-bar-fill').css('width', '0%');
            
            $btnSync.prop('disabled', true);
            $categorySelect.prop('disabled', true);

            // Step 1: Get list of all stories
            $.ajax({
                url: crawlStoryAdmin.ajaxurl,
                type: 'POST',
                timeout: 120000, // 2 minutes for getting stories list
                data: {
                    action: 'crawl_story_get_stories_list',
                    nonce: crawlStoryAdmin.nonce,
                    category_slug: categorySlug,
                    category_name: categoryName
                },
                success: function(response) {
                    if (response.success) {
                        storiesList = response.data.stories;
                        termId = response.data.term_id;
                        stats.total = response.data.total_stories;
                        
                        $('.progress-text .total-stories').text(stats.total);
                        
                        console.log('✓ Fetched stories list:', stats.total, 'stories');
                        
                        // Start processing stories one by one
                        processNextStory();
                    } else {
                        showError('Lỗi lấy danh sách truyện: ' + (response.data.message || 'Unknown error'));
                        $syncProgress.hide();
                        $btnSync.prop('disabled', false);
                        $categorySelect.prop('disabled', false);
                    }
                },
                error: function(xhr, status, error) {
                    let errorMsg = 'Có lỗi xảy ra khi lấy danh sách truyện: ';
                    if (status === 'timeout') {
                        errorMsg += 'Request timeout (quá 2 phút)';
                    } else {
                        errorMsg += error;
                    }
                    showError(errorMsg);
                    $syncProgress.hide();
                    $btnSync.prop('disabled', false);
                    $categorySelect.prop('disabled', false);
                }
            });
        }

        /**
         * Process next story in the list
         */
        function processNextStory() {
            // Check if all stories processed
            if (currentStoryIndex >= storiesList.length) {
                // All done!
                showFinalResult();
                return;
            }

            const storyData = storiesList[currentStoryIndex];
            const storySlug = storyData.slug || '';
            const storyName = storyData.name || 'Untitled';

            // Update progress
            const progress = Math.round(((currentStoryIndex + 1) / stats.total) * 100);
            $('.progress-bar-fill').css('width', progress + '%');
            $('.progress-text .current-story').text(currentStoryIndex + 1);
            $('.progress-text .progress-percent').text('(' + progress + '%)');

            // Add progress item for this story
            const progressItemId = 'story-progress-' + currentStoryIndex;
            const progressItem = $('<div></div>')
                .attr('id', progressItemId)
                .addClass('story-progress-item')
                .css({
                    'padding': '10px',
                    'margin-bottom': '5px',
                    'border-left': '3px solid #0073aa',
                    'background': '#f0f0f1'
                })
                .html(
                    '<strong>' + (currentStoryIndex + 1) + '. ' + storyName + '</strong><br>' +
                    '<span class="status">⏳ Đang đồng bộ...</span> ' +
                    '<span class="chapters"></span>'
                );

            $('.stories-progress-list').append(progressItem);
            
            // Scroll to bottom
            $('.stories-progress-list').scrollTop($('.stories-progress-list')[0].scrollHeight);

            // Process this story with retry mechanism
            processStoryWithRetry(storyData, progressItemId, 0);
        }

        /**
         * Process a single story with retry mechanism
         * @param {Object} storyData - Story data from API
         * @param {string} progressItemId - DOM ID for progress item
         * @param {number} retryCount - Current retry attempt (0 = first attempt)
         */
        function processStoryWithRetry(storyData, progressItemId, retryCount) {
            const storySlug = storyData.slug || '';
            const storyName = storyData.name || 'Untitled';

            // Update status if this is a retry
            if (retryCount > 0) {
                $('#' + progressItemId)
                    .css('border-left-color', '#ff9800')
                    .find('.status')
                    .html('🔄 Thử lại lần ' + retryCount + '/' + MAX_RETRIES + '...');
                
                console.log('Retrying story:', storyName, '- Attempt', retryCount + 1);
            }

            // Process this story
            $.ajax({
                url: crawlStoryAdmin.ajaxurl,
                type: 'POST',
                timeout: AJAX_TIMEOUT, // 10 minutes timeout
                data: {
                    action: 'crawl_story_process_single_story',
                    nonce: crawlStoryAdmin.nonce,
                    story_data: JSON.stringify(storyData),
                    term_id: termId
                },
                success: function(response) {
                    if (response.success) {
                        const data = response.data;
                        
                        // Update stats
                        if (data.action === 'created') {
                            stats.created++;
                        } else if (data.action === 'updated') {
                            stats.updated++;
                        }
                        stats.totalChapters += data.chapters_count || 0;

                        // Update progress item - SUCCESS
                        $('#' + progressItemId)
                            .css('border-left-color', '#46b450')
                            .find('.status')
                            .html('✅ Xong' + (retryCount > 0 ? ' (sau ' + (retryCount + 1) + ' lần thử)' : ''));
                        
                        $('#' + progressItemId)
                            .find('.chapters')
                            .html('(' + (data.chapters_count || 0) + ' chapters)');

                        console.log('✓ Processed story:', storyName, '-', data.chapters_count, 'chapters');
                        
                        // Move to next story
                        moveToNextStory();
                    } else {
                        // Server returned error
                        const errorMessage = response.data.message || 'Unknown error';
                        
                        // Check if should retry
                        if (retryCount < MAX_RETRIES) {
                            // Retry after delay
                            console.warn('⚠ Error processing story:', storyName, '-', errorMessage, '- Will retry');
                            setTimeout(function() {
                                processStoryWithRetry(storyData, progressItemId, retryCount + 1);
                            }, RETRY_DELAY);
                        } else {
                            // Max retries reached - mark as error
                            stats.errors++;
                            
                            $('#' + progressItemId)
                                .css('border-left-color', '#dc3232')
                                .find('.status')
                                .html('❌ Lỗi: ' + errorMessage + ' (đã thử ' + (retryCount + 1) + ' lần)');

                            console.error('✗ Failed processing story after', (retryCount + 1), 'attempts:', storyName, '-', errorMessage);
                            
                            // Move to next story
                            moveToNextStory();
                        }
                    }
                },
                error: function(xhr, status, error) {
                    // AJAX error (timeout, network error, etc.)
                    let errorMessage = error;
                    
                    if (status === 'timeout') {
                        errorMessage = 'Timeout (quá ' + (AJAX_TIMEOUT / 1000) + 's)';
                    } else if (status === 'error') {
                        errorMessage = 'Lỗi kết nối';
                    } else if (status === 'abort') {
                        errorMessage = 'Request bị hủy';
                    }
                    
                    // Check if should retry
                    if (retryCount < MAX_RETRIES) {
                        // Retry after delay
                        console.warn('⚠ AJAX error processing story:', storyName, '-', errorMessage, '- Will retry');
                        setTimeout(function() {
                            processStoryWithRetry(storyData, progressItemId, retryCount + 1);
                        }, RETRY_DELAY);
                    } else {
                        // Max retries reached - mark as error
                        stats.errors++;
                        
                        $('#' + progressItemId)
                            .css('border-left-color', '#dc3232')
                            .find('.status')
                            .html('❌ Lỗi: ' + errorMessage + ' (đã thử ' + (retryCount + 1) + ' lần)');

                        console.error('✗ AJAX error after', (retryCount + 1), 'attempts:', storyName, '-', errorMessage);
                        
                        // Move to next story
                        moveToNextStory();
                    }
                }
            });
        }

        /**
         * Move to next story after current story is complete
         */
        function moveToNextStory() {
            currentStoryIndex++;
            
            // Small delay before next request (500ms)
            setTimeout(processNextStory, 500);
        }

        /**
         * Show final result after all stories processed
         */
        function showFinalResult() {
            $syncProgress.hide();
            
            const successRate = stats.total > 0 ? Math.round(((stats.created + stats.updated) / stats.total) * 100) : 0;
            
            showSuccess(
                sprintf(
                    'Hoàn thành đồng bộ %d truyện!\n' +
                    'Tỷ lệ thành công: %d%% | Tổng chapters: %d',
                    stats.total,
                    successRate,
                    stats.totalChapters
                ),
                stats
            );
            
            $btnSync.prop('disabled', false);
            $categorySelect.prop('disabled', false);

            console.log('=== SYNC COMPLETE ===');
            console.log('Stats:', stats);
        }

        /**
         * Simple sprintf replacement
         */
        function sprintf(str) {
            const args = Array.prototype.slice.call(arguments, 1);
            let i = 0;
            return str.replace(/%[sd]/g, function() {
                return args[i++];
            });
        }

        /**
         * Show success message
         */
        function showSuccess(message, statsData) {
            const $notice = $syncResult.find('.notice');
            const $resultMessage = $syncResult.find('.result-message');
            const $resultStats = $syncResult.find('.result-stats');

            $notice.removeClass('notice-error').addClass('notice-success');
            $resultMessage.text(message);

            if (statsData) {
                $resultStats.find('.stat-total').text(statsData.total || 0);
                $resultStats.find('.stat-created').text(statsData.created || 0);
                $resultStats.find('.stat-updated').text(statsData.updated || 0);
                $resultStats.find('.stat-errors').text(statsData.errors || 0);
                $resultStats.find('.stat-chapters').text(statsData.totalChapters || 0);
                $resultStats.show();
            } else {
                $resultStats.hide();
            }

            $syncResult.show();

            // Scroll to result
            $('html, body').animate({
                scrollTop: $syncResult.offset().top - 100
            }, 500);
        }

        /**
         * Show error message
         */
        function showError(message) {
            const $notice = $syncResult.find('.notice');
            const $resultMessage = $syncResult.find('.result-message');
            const $resultStats = $syncResult.find('.result-stats');

            $notice.removeClass('notice-success').addClass('notice-error');
            $resultMessage.text(message);
            $resultStats.hide();

            $syncResult.show();

            // Scroll to result
            $('html, body').animate({
                scrollTop: $syncResult.offset().top - 100
            }, 500);
        }

        /**
         * Process missing chapters
         */
        const $missingCategory = $('#missing-chapters-category');
        const $missingLimit = $('#missing-chapters-limit');
        const $btnProcessMissing = $('#btn-process-missing');
        const $missingProgress = $('#missing-progress');
        const $missingResult = $('#missing-result');

        function processMissingChapters() {
            const limit = parseInt($missingLimit.val()) || 10;
            const categorySlug = $missingCategory.val();

            // Confirm
            const confirmMsg = categorySlug 
                ? `Xử lý chapters cho tối đa ${limit} stories trong thể loại "${$missingCategory.find(':selected').text()}"?\n\nQuá trình này có thể mất 10-60 phút tùy số lượng.`
                : `Xử lý chapters cho tối đa ${limit} stories (tất cả thể loại)?\n\nQuá trình này có thể mất 10-60 phút tùy số lượng.`;

            if (!confirm(confirmMsg)) {
                return;
            }

            // Show progress
            $missingResult.hide();
            $missingProgress.show();
            $btnProcessMissing.prop('disabled', true);
            $missingLimit.prop('disabled', true);
            $missingCategory.prop('disabled', true);

            $.ajax({
                url: crawlStoryAdmin.ajaxurl,
                type: 'POST',
                timeout: 3600000, // 1 hour timeout for processing missing chapters
                data: {
                    action: 'crawl_story_process_missing_chapters',
                    nonce: crawlStoryAdmin.nonce,
                    limit: limit,
                    category_slug: categorySlug
                },
                success: function(response) {
                    if (response.success) {
                        showMissingSuccess(response.data.message, response.data.stats);
                    } else {
                        showMissingError(response.data.message || 'Có lỗi xảy ra!');
                    }
                },
                error: function(xhr, status, error) {
                    let errorMsg = 'Có lỗi xảy ra: ';
                    if (status === 'timeout') {
                        errorMsg += 'Request timeout (quá 1 giờ)';
                    } else {
                        errorMsg += error;
                    }
                    showMissingError(errorMsg);
                },
                complete: function() {
                    $missingProgress.hide();
                    $btnProcessMissing.prop('disabled', false);
                    $missingLimit.prop('disabled', false);
                    $missingCategory.prop('disabled', false);
                }
            });
        }

        function showMissingSuccess(message, stats) {
            const $notice = $missingResult.find('.notice');
            const $resultMessage = $missingResult.find('.result-message');
            const $resultStats = $missingResult.find('.result-stats');

            $notice.removeClass('notice-error').addClass('notice-success');
            $resultMessage.text(message);

            if (stats) {
                $resultStats.find('.stat-total-checked').text(stats.total_checked);
                $resultStats.find('.stat-without-chapters').text(stats.without_chapters);
                $resultStats.find('.stat-processed').text(stats.processed);
                $resultStats.find('.stat-errors').text(stats.errors);
                $resultStats.show();
            } else {
                $resultStats.hide();
            }

            $missingResult.show();

            // Scroll to result
            $('html, body').animate({
                scrollTop: $missingResult.offset().top - 100
            }, 500);
        }

        function showMissingError(message) {
            const $notice = $missingResult.find('.notice');
            const $resultMessage = $missingResult.find('.result-message');
            const $resultStats = $missingResult.find('.result-stats');

            $notice.removeClass('notice-success').addClass('notice-error');
            $resultMessage.text(message);
            $resultStats.hide();

            $missingResult.show();

            // Scroll to result
            $('html, body').animate({
                scrollTop: $missingResult.offset().top - 100
            }, 500);
        }

        /**
         * Event handlers
         */
        $btnSync.on('click', syncCategory);
        $btnProcessMissing.on('click', processMissingChapters);

        /**
         * Load categories for missing chapters dropdown
         */
        function loadCategoriesForMissing() {
            const $spinner = $('#missing-category-spinner');
            
            $spinner.addClass('is-active');
            $missingCategory.prop('disabled', true);
            
            $.ajax({
                url: crawlStoryAdmin.ajaxurl,
                type: 'POST',
                timeout: 30000, // 30 seconds
                data: {
                    action: 'crawl_story_get_categories',
                    nonce: crawlStoryAdmin.nonce
                },
                success: function(response) {
                    if (response.success) {
                        const categories = response.data.categories;
                        
                        // Clear existing options and add default
                        $missingCategory.empty();
                        $missingCategory.append('<option value="">-- Tất cả thể loại --</option>');
                        
                        // Add category options
                        $.each(categories, function(index, category) {
                            $missingCategory.append(
                                $('<option></option>')
                                    .val(category.slug)
                                    .text(category.name)
                            );
                        });
                        
                        $missingCategory.prop('disabled', false);
                    } else {
                        console.error('Failed to load categories:', response.data.message);
                        $missingCategory.empty();
                        $missingCategory.append('<option value="">Lỗi tải thể loại</option>');
                    }
                },
                error: function(xhr, status, error) {
                    console.error('AJAX error loading categories:', error);
                    $missingCategory.empty();
                    $missingCategory.append('<option value="">Lỗi tải thể loại</option>');
                },
                complete: function() {
                    $spinner.removeClass('is-active');
                }
            });
        }

        /**
         * Initialize
         */
        loadCategories();
        loadCategoriesForMissing();
    });

})(jQuery);
