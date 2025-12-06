<?php
/**
 * Crawl and save stories
 */
class Crawl_Story_Crawler {

    private $api_handler;
    private $image_downloader;

    public function __construct() {
        $this->api_handler = new Crawl_Story_API_Handler();
        $this->image_downloader = new Crawl_Story_Image_Downloader();
    }

    /**
     * Get list of all stories from category (all pages)
     * This method only fetches the list, does not process stories
     * 
     * @param string $category_slug Category slug
     * @param string $category_name Category name
     * @return array Result with stories list or error
     */
    public function get_stories_list($category_slug, $category_name) {
        $results = array(
            'success' => false,
            'message' => '',
            'stories' => array(),
            'total_pages' => 0,
            'total_stories' => 0,
            'term_id' => 0,
        );

        // Create or get category term
        $term = $this->create_or_get_category($category_slug, $category_name);
        
        if (is_wp_error($term)) {
            $results['message'] = $term->get_error_message();
            return $results;
        }

        $results['term_id'] = $term['term_id'];
        
        error_log('========== FETCHING STORIES LIST ==========');
        
        $all_stories = array();
        $page = 1;
        $total_pages = 1;
        
        // Loop through all pages to get complete list
        while ($page <= $total_pages) {
            error_log("Fetching page $page...");
            
            $response = $this->api_handler->get_stories_by_category($category_slug, $page);
            
            if (is_wp_error($response)) {
                error_log("Error fetching page $page: " . $response->get_error_message());
                break;
            }

            $stories = $response['items'];
            $params = $response['params'];
            
            // Calculate total pages from first response
            if ($page === 1 && isset($params['pagination'])) {
                $pagination = $params['pagination'];
                $total_items = isset($pagination['totalItems']) ? intval($pagination['totalItems']) : 0;
                $items_per_page = isset($pagination['totalItemsPerPage']) ? intval($pagination['totalItemsPerPage']) : 24;
                $total_pages = $total_items > 0 && $items_per_page > 0 ? ceil($total_items / $items_per_page) : 1;
                
                error_log("Total pages to fetch: $total_pages (Total items: $total_items)");
            }
            
            // Add stories to collection
            if (!empty($stories) && is_array($stories)) {
                $all_stories = array_merge($all_stories, $stories);
                error_log("Added " . count($stories) . " stories from page $page. Total collected: " . count($all_stories));
            }
            
            $page++;
            usleep(100000); // 0.1 second delay between pages
        }
        
        error_log("========== FETCHING COMPLETE: Collected " . count($all_stories) . " stories ==========");
        
        if (empty($all_stories)) {
            $results['message'] = 'Không tìm thấy truyện nào trong thể loại này.';
            return $results;
        }

        $results['success'] = true;
        $results['stories'] = $all_stories;
        $results['total_stories'] = count($all_stories);
        $results['total_pages'] = $total_pages;
        $results['message'] = sprintf('Đã lấy danh sách %d truyện từ %d pages', count($all_stories), $total_pages);

        return $results;
    }

    /**
     * Process a single story with all chapters
     * This method processes one story completely (create/update story + all chapters)
     * 
     * @param array $story_data Story data from API
     * @param int $term_id Category term ID
     * @return array Result with status and info
     */
    public function process_single_story($story_data, $term_id) {
        $result = array(
            'success' => false,
            'message' => '',
            'story_title' => '',
            'chapters_count' => 0,
            'action' => '', // 'created', 'updated', 'error'
        );

        $slug = isset($story_data['slug']) ? $story_data['slug'] : '';
        
        if (empty($slug)) {
            $result['message'] = 'Thiếu slug';
            $result['action'] = 'error';
            return $result;
        }

        // Get story detail from API
        $story_detail = $this->api_handler->get_story_detail($slug);
        
        if (is_wp_error($story_detail)) {
            $result['message'] = 'Lỗi lấy thông tin truyện: ' . $story_detail->get_error_message();
            $result['action'] = 'error';
            return $result;
        }

        $result['story_title'] = isset($story_detail['name']) ? $story_detail['name'] : 'Untitled';

        // Check if story exists
        $existing_post = $this->get_story_by_slug($slug);
        
        // Prepare post data
        $post_title = $result['story_title'];
        $post_content = $this->prepare_post_content($story_detail);

        if ($existing_post) {
            // UPDATE existing story
            $post_id = $existing_post->ID;
            
            wp_update_post(array(
                'ID'           => $post_id,
                'post_title'   => $post_title,
                'post_content' => $post_content,
            ));
            
            $result['action'] = 'updated';
        } else {
            // CREATE new story
            $post_id = wp_insert_post(array(
                'post_title'   => $post_title,
                'post_content' => $post_content,
                'post_status'  => 'publish',
                'post_type'    => 'story',
                'post_name'    => $slug,
            ));

            if (is_wp_error($post_id) || !$post_id) {
                $result['message'] = 'Lỗi tạo story post';
                $result['action'] = 'error';
                return $result;
            }
            
            $result['action'] = 'created';
        }

        // Set category
        wp_set_post_terms($post_id, array($term_id), 'category-story');

        // Save story meta data
        $this->save_story_meta($post_id, $story_detail);

        // Download and set featured image
        // API returns 'image' field with full URL, also save as 'thumb_url' for backward compatibility
        $image_url = isset($story_detail['image']) ? $story_detail['image'] : (isset($story_detail['thumb_url']) ? $story_detail['thumb_url'] : '');
        
        if (!empty($image_url)) {
            error_log("📸 Downloading featured image for story #$post_id: {$image_url}");
            $featured_result = $this->image_downloader->set_featured_image($post_id, $image_url);
            if ($featured_result) {
                error_log("✓ Featured image set successfully: attachment #$featured_result");
            } else {
                error_log("❌ Failed to set featured image for story #$post_id");
            }
        } else {
            error_log("⚠️ No image URL found in story detail for story #$post_id");
            error_log("Available fields: " . implode(', ', array_keys($story_detail)));
        }

        // Process chapters
        if (isset($story_detail['chapters']) && is_array($story_detail['chapters'])) {
            $this->save_chapters($post_id, $story_detail['chapters']);
            
            // Get chapters count
            $chapters_count = get_post_meta($post_id, '_story_chapters_count', true);
            $result['chapters_count'] = intval($chapters_count);
        }

        $result['success'] = true;
        $result['message'] = sprintf(
            'Đã %s truyện "%s" với %d chapters',
            $result['action'] === 'created' ? 'tạo mới' : 'cập nhật',
            $result['story_title'],
            $result['chapters_count']
        );

        return $result;
    }

    /**
     * Sync stories by category - TWO PHASE APPROACH (FIXED)
     * Phase 1: Collect all stories from all pages
     * Phase 2: Create/Update stories WITH chapters immediately
     */
    public function sync_category($category_slug, $category_name) {
        // Set longer timeout for the entire process
        set_time_limit(3600); // 1 hour
        ini_set('max_execution_time', 3600);
        ini_set('memory_limit', '512M');
        
        $results = array(
            'success' => false,
            'message' => '',
            'stats' => array(
                'total' => 0,
                'created' => 0,
                'updated' => 0,
                'skipped' => 0,
                'errors' => 0,
                'total_pages' => 0,
                'chapters_processed' => 0,
            ),
        );

        // Create or get category term
        $term = $this->create_or_get_category($category_slug, $category_name);
        
        if (is_wp_error($term)) {
            $results['message'] = $term->get_error_message();
            return $results;
        }

        $term_id = $term['term_id'];
        
        // ========================================
        // PHASE 1: COLLECT ALL STORIES FROM ALL PAGES
        // ========================================
        error_log('========== PHASE 1: Collecting stories from all pages ==========');
        
        $all_stories = array();
        $page = 1;
        $total_pages = 1;
        
        // Loop through all pages
        while ($page <= $total_pages) {
            error_log("Fetching page $page...");
            
            $response = $this->api_handler->get_stories_by_category($category_slug, $page);
            
            if (is_wp_error($response)) {
                error_log("Error fetching page $page: " . $response->get_error_message());
                break;
            }

            $stories = $response['items'];
            $params = $response['params'];
            
            // Calculate total pages from first response
            if ($page === 1 && isset($params['pagination'])) {
                $pagination = $params['pagination'];
                $total_items = isset($pagination['totalItems']) ? intval($pagination['totalItems']) : 0;
                $items_per_page = isset($pagination['totalItemsPerPage']) ? intval($pagination['totalItemsPerPage']) : 24;
                $total_pages = $total_items > 0 && $items_per_page > 0 ? ceil($total_items / $items_per_page) : 1;
                $results['stats']['total_pages'] = $total_pages;
                
                error_log("Total pages to fetch: $total_pages (Total items: $total_items)");
            }
            
            // Add stories to collection
            if (!empty($stories) && is_array($stories)) {
                $all_stories = array_merge($all_stories, $stories);
                error_log("Added " . count($stories) . " stories from page $page. Total collected: " . count($all_stories));
            }
            
            $page++;
            usleep(100000); // 0.1 second delay between pages
        }
        
        error_log("========== PHASE 1 COMPLETE: Collected " . count($all_stories) . " stories ==========");
        
        if (empty($all_stories)) {
            $results['message'] = 'Không tìm thấy truyện nào trong thể loại này.';
            return $results;
        }
        
        // ========================================
        // PHASE 2: CREATE/UPDATE STORIES WITH CHAPTERS
        // ========================================
        error_log('========== PHASE 2: Creating/Updating story posts WITH chapters ==========');
        
        $story_queue = array(); // Store story IDs for chapter processing
        $story_index = 0;
        $total_stories = count($all_stories);
        
        foreach ($all_stories as $story_data) {
            $story_index++;
            $results['stats']['total']++;
            
            $story_slug = isset($story_data['slug']) ? $story_data['slug'] : 'unknown';
            error_log("Processing story $story_index/$total_stories: $story_slug");
            
            // Create or update story WITH processing chapters IMMEDIATELY
            $result = $this->create_or_update_story($story_data, $term_id, true); // true = process chapters
            
            if (is_array($result)) {
                $action = $result['action'];
                $post_id = $result['post_id'];
                
                // Add to queue for chapter processing
                $story_queue[] = array(
                    'post_id' => $post_id,
                    'slug' => isset($story_data['slug']) ? $story_data['slug'] : '',
                );
                
                if ($action === 'created') {
                    $results['stats']['created']++;
                    error_log("✓ Story $story_index/$total_stories: CREATED #$post_id");
                } elseif ($action === 'updated') {
                    $results['stats']['updated']++;
                    error_log("✓ Story $story_index/$total_stories: UPDATED #$post_id");
                }
            } else {
                $results['stats']['errors']++;
                error_log("✗ Story $story_index/$total_stories: ERROR");
            }
        }
        
        error_log("========== PHASE 2 COMPLETE: Processed " . count($story_queue) . " stories WITH CHAPTERS ==========");
        
        $results['success'] = true;
        $results['message'] = sprintf(
            'Đồng bộ thành công! Tổng: %d truyện từ %d pages | Tạo mới: %d, Cập nhật: %d, Lỗi: %d',
            $results['stats']['total'],
            $results['stats']['total_pages'],
            $results['stats']['created'],
            $results['stats']['updated'],
            $results['stats']['errors']
        );

        return $results;
    }

    /**
     * Create or get category term
     */
    private function create_or_get_category($slug, $name) {
        $term = get_term_by('slug', $slug, 'category-story');
        
        if ($term) {
            return array(
                'term_id' => $term->term_id,
                'created' => false,
            );
        }

        $term = wp_insert_term($name, 'category-story', array(
            'slug' => $slug,
        ));

        if (is_wp_error($term)) {
            return $term;
        }

        return array(
            'term_id' => $term['term_id'],
            'created' => true,
        );
    }

    /**
     * Create or update story
     * @param array $story_data Story data from API list
     * @param int $term_id Category term ID
     * @param bool $process_chapters Whether to process chapters immediately (default: true for backward compatibility)
     * @return mixed Action string ('created', 'updated', 'error') or array with post_id and action
     */
    private function create_or_update_story($story_data, $term_id, $process_chapters = true) {
        // Increase timeout for processing stories with chapters - 2 HOURS
        set_time_limit(7200); // 2 hours per story (was 30 minutes)
        
        // Check if story already exists by slug
        $slug = isset($story_data['slug']) ? $story_data['slug'] : '';
        
        if (empty($slug)) {
            return 'error';
        }

        $existing_post = $this->get_story_by_slug($slug);
        
        // Always get full story detail (for both new and existing stories)
        $story_detail = $this->api_handler->get_story_detail($slug);
        
        if (is_wp_error($story_detail)) {
            return 'error';
        }

        // Prepare post data
        $post_title = isset($story_detail['name']) ? $story_detail['name'] : 'Untitled';
        $post_content = $this->prepare_post_content($story_detail);

        // Check if story exists
        if ($existing_post) {
            // UPDATE existing story
            $post_id = $existing_post->ID;
            
            wp_update_post(array(
                'ID'           => $post_id,
                'post_title'   => $post_title,
                'post_content' => $post_content,
            ));
            
            $action = 'updated';
        } else {
            // CREATE new story
            $post_id = wp_insert_post(array(
                'post_title'   => $post_title,
                'post_content' => $post_content,
                'post_status'  => 'publish',
                'post_type'    => 'story',
                'post_name'    => $slug,
            ));

            if (is_wp_error($post_id) || !$post_id) {
                return 'error';
            }
            
            $action = 'created';
        }

        // Set category
        wp_set_post_terms($post_id, array($term_id), 'category-story');

        // Save story meta data
        $this->save_story_meta($post_id, $story_detail);

        // Download and set featured image
        // API returns 'image' field with full URL, also check 'thumb_url' for backward compatibility
        $image_url = isset($story_detail['image']) ? $story_detail['image'] : (isset($story_detail['thumb_url']) ? $story_detail['thumb_url'] : '');
        
        if (!empty($image_url)) {
            error_log("📸 Downloading featured image for story #$post_id: {$image_url}");
            $featured_result = $this->image_downloader->set_featured_image($post_id, $image_url);
            if ($featured_result) {
                error_log("✓ Featured image set successfully: attachment #$featured_result");
            } else {
                error_log("❌ Failed to set featured image for story #$post_id");
            }
        } else {
            error_log("⚠️ No image URL found in story detail for story #$post_id");
            error_log("Available fields: " . implode(', ', array_keys($story_detail)));
        }

        // Optionally save chapters (controlled by parameter)
        if ($process_chapters && isset($story_detail['chapters']) && is_array($story_detail['chapters'])) {
            $this->save_chapters($post_id, $story_detail['chapters']);
        }

        // Return array with post_id if chapters are not processed yet
        if (!$process_chapters) {
            return array(
                'post_id' => $post_id,
                'action' => $action,
            );
        }

        return $action;
    }

    /**
     * Process chapters for a story
     * This method fetches story detail and processes all chapters
     * @param int $post_id Story post ID
     * @param string $slug Story slug
     * @return bool Success status
     */
    private function process_story_chapters($post_id, $slug) {
        if (empty($post_id) || empty($slug)) {
            return false;
        }

        // Get full story detail from API
        $story_detail = $this->api_handler->get_story_detail($slug);
        
        if (is_wp_error($story_detail)) {
            error_log("Failed to get story detail for slug: $slug");
            return false;
        }

        // Check if story has chapters data
        if (!isset($story_detail['chapters']) || !is_array($story_detail['chapters'])) {
            error_log("No chapters found for story: $slug");
            return false;
        }

        // Process all chapters
        $this->save_chapters($post_id, $story_detail['chapters']);
        
        error_log("Successfully processed chapters for story #$post_id ($slug)");
        return true;
    }

    /**
     * Prepare post content from story detail
     */
    private function prepare_post_content($story_detail) {
        $content = '';

        // Add description
        if (isset($story_detail['content']) && !empty($story_detail['content'])) {
            $content .= '<div class="story-description">' . wpautop($story_detail['content']) . '</div>';
        }

        // Add other info
        if (isset($story_detail['author']) && !empty($story_detail['author'])) {
            $authors = is_array($story_detail['author']) ? implode(', ', $story_detail['author']) : $story_detail['author'];
            $content .= '<p><strong>Tác giả:</strong> ' . esc_html($authors) . '</p>';
        }

        if (isset($story_detail['status']) && !empty($story_detail['status'])) {
            $content .= '<p><strong>Trạng thái:</strong> ' . esc_html($story_detail['status']) . '</p>';
        }

        return $content;
    }

    /**
     * Save story meta data
     */
    private function save_story_meta($post_id, $story_detail) {
        $meta_fields = array(
            '_crawl_story_slug' => 'slug',
            '_crawl_story_origin_name' => 'origin_name',
            '_crawl_story_status' => 'status',
            '_crawl_story_author' => 'author',
            '_crawl_story_thumb_url' => 'image', // Save 'image' field from API as thumb_url
            '_crawl_story_sub_docquyen' => 'sub_docquyen',
        );

        foreach ($meta_fields as $meta_key => $data_key) {
            if (isset($story_detail[$data_key])) {
                $value = $story_detail[$data_key];
                if (is_array($value)) {
                    $value = json_encode($value);
                }
                update_post_meta($post_id, $meta_key, $value);
            }
        }

        // Save full data as JSON
        update_post_meta($post_id, '_crawl_story_full_data', json_encode($story_detail));
    }

    /**
     * Save chapters data
     */
    private function save_chapters($post_id, $chapters) {
        error_log("=== save_chapters START for story ID: $post_id ===");
        
        // Increase timeout for long processing - 2 HOURS for stories with many chapters
        set_time_limit(7200); // 2 hours (was 30 minutes)
        $start_time = time();
        
        $chapters_data = array();
        $chapter_count = 0;
        $failed_chapters = 0;
        $total_chapters = 0;
        
        // Count total chapters for logging
        foreach ($chapters as $chapter_group) {
            if (isset($chapter_group['server_data']) && is_array($chapter_group['server_data'])) {
                $total_chapters += count($chapter_group['server_data']);
            }
        }
        error_log("Total chapters to process: $total_chapters");
        error_log("Estimated time: " . ($total_chapters * 15) . " seconds (" . round($total_chapters * 15 / 60, 1) . " minutes)");

        foreach ($chapters as $chapter_group) {
            if (isset($chapter_group['server_data']) && is_array($chapter_group['server_data'])) {
                error_log("Processing chapter group with " . count($chapter_group['server_data']) . " chapters");
                
                foreach ($chapter_group['server_data'] as $chapter) {
                    try {
                        // Check remaining execution time
                        $elapsed = time() - $start_time;
                        $remaining = 7200 - $elapsed;
                        if ($remaining < 300) { // Less than 5 minutes remaining
                            error_log("⚠️ WARNING: Only $remaining seconds remaining! Processed $chapter_count/$total_chapters chapters.");
                            set_time_limit(600); // Add 10 more minutes
                        }
                        
                        $chapter_name = isset($chapter['chapter_name']) ? $chapter['chapter_name'] : '';
                        $chapter_title = isset($chapter['chapter_title']) ? $chapter['chapter_title'] : '';
                        $chapter_api = isset($chapter['chapter_api_data']) ? $chapter['chapter_api_data'] : '';
                        
                        if (empty($chapter_name) || empty($chapter_api)) {
                            error_log("❌ Skipping chapter: empty name or API (name: '$chapter_name', api: '$chapter_api')");
                            $failed_chapters++;
                            continue;
                        }

                        // Extract chapter ID from API URL
                        $chapter_id = basename($chapter_api);
                        error_log("🔄 Processing chapter: $chapter_name (ID: $chapter_id) [" . ($chapter_count + 1) . "/$total_chapters] - Elapsed: {$elapsed}s");

                        // Check if chapter already exists
                        $existing_chapter = $this->get_chapter_by_api_id($chapter_id);
                        
                        $chapter_post_id = false;
                        
                        if ($existing_chapter) {
                            $chapter_post_id = $existing_chapter->ID;
                            error_log("Chapter exists: #$chapter_post_id - Re-downloading images...");
                            
                            // ALWAYS re-download images to ensure content is up-to-date
                            $image_result = $this->download_and_save_chapter_images($chapter_post_id, $chapter_api);
                            if ($image_result === false) {
                                error_log("⚠️ WARNING: Failed to download images for existing chapter #$chapter_post_id");
                            }
                        } else {
                            // Create new chapter post
                            $chapter_post_id = $this->create_chapter_post($post_id, $chapter_name, $chapter_title, $chapter_api, $chapter_id);
                            
                            if ($chapter_post_id) {
                                error_log("✓ Created new chapter: #$chapter_post_id");
                                // Download chapter images and build content
                                $image_result = $this->download_and_save_chapter_images($chapter_post_id, $chapter_api);
                                if ($image_result === false) {
                                    error_log("❌ ERROR: Failed to download images for new chapter #$chapter_post_id");
                                    $failed_chapters++;
                                }
                            } else {
                                error_log("❌ CRITICAL ERROR: Failed to create chapter post for '$chapter_name'");
                                $failed_chapters++;
                            }
                        }
                        
                        // Add to chapters list if chapter exists
                        if ($chapter_post_id) {
                            $chapters_data[] = array(
                                'name' => $chapter_name,
                                'link' => get_permalink($chapter_post_id),
                            );
                            $chapter_count++;
                            
                            // ⚡ LƯU METADATA SAU MỖI CHAPTER để không mất dữ liệu nếu timeout
                            update_post_meta($post_id, '_story_chapters', $chapters_data);
                            update_post_meta($post_id, '_story_chapters_count', count($chapters_data));
                            error_log("✓ Saved metadata after chapter $chapter_count: _story_chapters_count = " . count($chapters_data));
                        }
                        
                    } catch (Exception $e) {
                        error_log("❌ EXCEPTION processing chapter '$chapter_name': " . $e->getMessage());
                        error_log("Stack trace: " . $e->getTraceAsString());
                        $failed_chapters++;
                        continue; // Continue with next chapter even if one fails
                    } catch (Error $e) {
                        error_log("❌ FATAL ERROR processing chapter '$chapter_name': " . $e->getMessage());
                        error_log("Stack trace: " . $e->getTraceAsString());
                        $failed_chapters++;
                        continue;
                    }
                }
            }
        }

        $total_time = time() - $start_time;
        error_log("=== FINAL: Total chapters processed: $chapter_count/$total_chapters (Failed: $failed_chapters) ===");
        error_log("Total processing time: {$total_time} seconds (" . round($total_time / 60, 1) . " minutes)");

        if ($failed_chapters > 0) {
            error_log("⚠️ WARNING: $failed_chapters chapters failed to process!");
        }

        // Save full chapters data (final save)
        update_post_meta($post_id, '_story_chapters', $chapters_data);
        update_post_meta($post_id, '_story_chapters_count', count($chapters_data));
        update_post_meta($post_id, '_crawl_story_chapters_full', json_encode($chapters));
        update_post_meta($post_id, '_story_chapters_failed', $failed_chapters);
        
        error_log("✓ Final saved metadata: _story_chapters_count = " . count($chapters_data) . " (Success: $chapter_count, Failed: $failed_chapters)");
        
        // Also update story to trigger any hooks
        wp_update_post(array(
            'ID' => $post_id,
            'post_modified' => current_time('mysql'),
            'post_modified_gmt' => current_time('mysql', 1),
        ));
        
        error_log("=== save_chapters END ===");
    }

    /**
     * Create chapter post
     */
    private function create_chapter_post($story_post_id, $chapter_name, $chapter_title, $chapter_api, $chapter_id) {
        $story = get_post($story_post_id);
        if (!$story) {
            return false;
        }

        // Create chapter title
        $post_title = $story->post_title . ' - ' . $chapter_name;
        if (!empty($chapter_title)) {
            $post_title .= ': ' . $chapter_title;
        }

        // Create unique slug
        $slug = sanitize_title($story->post_name . '-' . $chapter_name);

        $post_id = wp_insert_post(array(
            'post_title'   => $post_title,
            'post_content' => '', // Will be filled with images
            'post_status'  => 'publish',
            'post_type'    => 'story-chapter',
            'post_name'    => $slug,
            'post_parent'  => $story_post_id,
        ));

        if (is_wp_error($post_id) || !$post_id) {
            return false;
        }

        // Save chapter metadata
        update_post_meta($post_id, '_chapter_number', $chapter_name);
        update_post_meta($post_id, '_chapter_title', $chapter_title);
        update_post_meta($post_id, '_chapter_api_url', $chapter_api);
        update_post_meta($post_id, '_chapter_api_id', $chapter_id);
        update_post_meta($post_id, '_story_id', $story_post_id);

        return $post_id;
    }

    /**
     * Download and save chapter images
     */
    private function download_and_save_chapter_images($chapter_post_id, $chapter_api_url) {
        // Get chapter detail from API
        $chapter_response = $this->api_handler->get_chapter_detail(basename($chapter_api_url));
        
        if (is_wp_error($chapter_response)) {
            return false;
        }

        // Extract chapter detail and domain_cdn
        $chapter_detail = isset($chapter_response['item']) ? $chapter_response['item'] : array();
        $domain_cdn = isset($chapter_response['domain_cdn']) ? $chapter_response['domain_cdn'] : '';

        if (empty($chapter_detail)) {
            return false;
        }

        $content = '<div class="chapter-images-container">';
        $images_downloaded = array();

        // Get chapter path for building full image URLs
        $chapter_path = isset($chapter_detail['chapter_path']) ? $chapter_detail['chapter_path'] : '';

        // Download chapter images
        if (isset($chapter_detail['chapter_image']) && is_array($chapter_detail['chapter_image'])) {
            foreach ($chapter_detail['chapter_image'] as $img) {
                $image_file = isset($img['image_file']) ? $img['image_file'] : '';
                $image_page = isset($img['image_page']) ? $img['image_page'] : 0;

                if (empty($image_file)) {
                    continue;
                }

                // Build full image URL: domain_cdn + chapter_path + image_file
                $domain_cdn_clean = rtrim($domain_cdn, '/');
                $chapter_path_clean = '/' . ltrim($chapter_path, '/');
                $full_image_url = $domain_cdn_clean . $chapter_path_clean . '/' . $image_file;

                // Download image to media library
                $attachment_id = $this->image_downloader->download_image($full_image_url, $chapter_post_id);

                if (!is_wp_error($attachment_id) && $attachment_id) {
                    $image_local_url = wp_get_attachment_url($attachment_id);
                    
                    $images_downloaded[] = array(
                        'page' => $image_page,
                        'attachment_id' => $attachment_id,
                        'url' => $image_local_url,
                        'original_url' => $full_image_url,
                    );

                    // Add image to content
                    $content .= '<div class="chapter-image-wrapper" data-page="' . esc_attr($image_page) . '">';
                    $content .= '<img src="' . esc_url($image_local_url) . '" alt="Page ' . esc_attr($image_page) . '" class="chapter-image" loading="lazy" />';
                    $content .= '</div>';
                }
            }
        }

        $content .= '</div>';

        // Add some CSS for chapter display
        $content .= '<style>
            .chapter-images-container { max-width: 100%; margin: 0 auto; }
            .chapter-image-wrapper { margin-bottom: 5px; text-align: center; }
            .chapter-image { max-width: 100%; height: auto; display: block; margin: 0 auto; }
        </style>';

        // Update chapter post with images
        wp_update_post(array(
            'ID' => $chapter_post_id,
            'post_content' => $content,
        ));

        // Save images metadata
        update_post_meta($chapter_post_id, '_chapter_images', $images_downloaded);
        update_post_meta($chapter_post_id, '_chapter_images_count', count($images_downloaded));

        return true;
    }

    /**
     * Get chapter by API ID
     */
    private function get_chapter_by_api_id($chapter_id) {
        $posts = get_posts(array(
            'post_type' => 'story-chapter',
            'meta_key' => '_chapter_api_id',
            'meta_value' => $chapter_id,
            'posts_per_page' => 1,
        ));

        return !empty($posts) ? $posts[0] : null;
    }


    /**
     * Get story by slug
     */
    private function get_story_by_slug($slug) {
        $posts = get_posts(array(
            'name'           => $slug,
            'post_type'      => 'story',
            'post_status'    => 'any',
            'posts_per_page' => 1,
        ));

        return !empty($posts) ? $posts[0] : null;
    }

    /**
     * Process chapters for stories that don't have chapters yet
     * This is useful if Phase 3 was interrupted or timed out
     * 
     * @param int $limit Number of stories to process in one batch (default: 10)
     * @param string $category_slug Optional category slug to filter stories
     * @return array Results with stats
     */
    public function process_missing_chapters($limit = 10, $category_slug = '') {
        // Set longer timeout
        set_time_limit(3600); // 1 hour
        ini_set('max_execution_time', 3600);
        ini_set('memory_limit', '512M');
        
        $results = array(
            'success' => false,
            'message' => '',
            'stats' => array(
                'total_checked' => 0,
                'without_chapters' => 0,
                'processed' => 0,
                'errors' => 0,
            ),
        );

        error_log('========== PROCESS MISSING CHAPTERS: Started ==========');
        
        // Query args
        $query_args = array(
            'post_type'      => 'story',
            'post_status'    => 'publish',
            'posts_per_page' => -1, // Get all stories
            'fields'         => 'ids', // Only get IDs for efficiency
        );

        // Filter by category if specified
        if (!empty($category_slug)) {
            $term = get_term_by('slug', $category_slug, 'category-story');
            if ($term) {
                $query_args['tax_query'] = array(
                    array(
                        'taxonomy' => 'category-story',
                        'field'    => 'term_id',
                        'terms'    => $term->term_id,
                    ),
                );
            }
        }

        $story_ids = get_posts($query_args);
        $results['stats']['total_checked'] = count($story_ids);
        
        error_log("Found {$results['stats']['total_checked']} stories to check");

        // Find stories without chapters
        $stories_without_chapters = array();
        
        foreach ($story_ids as $story_id) {
            $chapters_count = get_post_meta($story_id, '_story_chapters_count', true);
            
            if (empty($chapters_count) || intval($chapters_count) === 0) {
                $slug = get_post_field('post_name', $story_id);
                $stories_without_chapters[] = array(
                    'post_id' => $story_id,
                    'slug' => $slug,
                );
                
                // Stop if we reached the limit
                if (count($stories_without_chapters) >= $limit) {
                    break;
                }
            }
        }

        $results['stats']['without_chapters'] = count($stories_without_chapters);
        
        if (empty($stories_without_chapters)) {
            $results['success'] = true;
            $results['message'] = sprintf(
                'Tất cả stories đã có chapters! Đã kiểm tra %d stories.',
                $results['stats']['total_checked']
            );
            error_log('========== PROCESS MISSING CHAPTERS: All stories have chapters ==========');
            return $results;
        }

        error_log("Found {$results['stats']['without_chapters']} stories without chapters. Processing batch of " . count($stories_without_chapters) . " stories...");

        // Process chapters for each story
        foreach ($stories_without_chapters as $index => $story_info) {
            $post_id = $story_info['post_id'];
            $slug = $story_info['slug'];
            
            error_log("Processing chapters for story #$post_id ($slug) [" . ($index + 1) . "/" . count($stories_without_chapters) . "]");
            
            // Reset timeout for each story
            set_time_limit(600); // 10 minutes per story
            
            // Process chapters for this story
            $chapter_result = $this->process_story_chapters($post_id, $slug);
            
            if ($chapter_result) {
                $results['stats']['processed']++;
                error_log("Successfully processed chapters for story #$post_id");
            } else {
                $results['stats']['errors']++;
                error_log("Failed to process chapters for story #$post_id");
            }
            
            usleep(100000); // 0.1 second delay between stories
        }

        $results['success'] = true;
        $results['message'] = sprintf(
            'Hoàn thành! Đã kiểm tra: %d stories | Không có chapters: %d | Đã xử lý: %d | Lỗi: %d',
            $results['stats']['total_checked'],
            $results['stats']['without_chapters'],
            $results['stats']['processed'],
            $results['stats']['errors']
        );

        error_log("========== PROCESS MISSING CHAPTERS: Complete ==========");
        error_log("Stats: " . json_encode($results['stats']));

        return $results;
    }
}

