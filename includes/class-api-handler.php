<?php
/**
 * Handle API requests
 */
class Crawl_Story_API_Handler {

    /**
     * Get all categories from API
     */
    public function get_categories() {
        $url = CRAWL_STORY_API_BASE . '/the-loai';
        $response = $this->make_request($url);
        
        if (is_wp_error($response)) {
            return $response;
        }
        
        $body = json_decode($response, true);
        
        if ($body['status'] === 'success' && isset($body['data']['items'])) {
            return $body['data']['items'];
        }
        
        return new WP_Error('api_error', 'Failed to get categories');
    }

    /**
     * Get stories by category
     */
    public function get_stories_by_category($slug, $page = 1) {
        $url = CRAWL_STORY_API_BASE . '/the-loai/' . $slug . '?page=' . $page;
        $response = $this->make_request($url);
        
        if (is_wp_error($response)) {
            return $response;
        }
        
        $body = json_decode($response, true);
        
        if ($body['status'] === 'success' && isset($body['data']['items'])) {
            return array(
                'items' => $body['data']['items'],
                'params' => isset($body['data']['params']) ? $body['data']['params'] : array(),
            );
        }
        
        return new WP_Error('api_error', 'Failed to get stories');
    }

    /**
     * Get story detail
     */
    public function get_story_detail($slug) {
        $url = CRAWL_STORY_API_BASE . '/truyen-tranh/' . $slug;
        $response = $this->make_request($url);
        
        if (is_wp_error($response)) {
            return $response;
        }
        
        $body = json_decode($response, true);
        
        if ($body['status'] === 'success' && isset($body['data']['item'])) {
            $item = $body['data']['item'];
            
            // Extract image from seoOnPage.seoSchema if available
            if (isset($body['data']['seoOnPage']['seoSchema']['image'])) {
                $item['image'] = $body['data']['seoOnPage']['seoSchema']['image'];
            }
            
            return $item;
        }
        
        return new WP_Error('api_error', 'Failed to get story detail');
    }

    /**
     * Get chapter detail
     */
    public function get_chapter_detail($chapter_id) {
        $url = CRAWL_STORY_API_CHAPTER . '/' . $chapter_id;
        $response = $this->make_request($url);
        
        if (is_wp_error($response)) {
            return $response;
        }
        
        $body = json_decode($response, true);
        
        if ($body['status'] === 'success' && isset($body['data'])) {
            // Return the whole data object including domain_cdn and item
            return $body['data'];
        }
        
        return new WP_Error('api_error', 'Failed to get chapter detail');
    }

    /**
     * Make HTTP request
     */
    private function make_request($url) {
        $response = wp_remote_get($url, array(
            'timeout' => 30,
            'headers' => array(
                'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36',
            ),
        ));

        if (is_wp_error($response)) {
            return $response;
        }

        $code = wp_remote_retrieve_response_code($response);
        
        if ($code !== 200) {
            return new WP_Error('http_error', 'HTTP Error: ' . $code);
        }

        return wp_remote_retrieve_body($response);
    }
}

