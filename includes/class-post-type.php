<?php
/**
 * Register Custom Post Type and Taxonomy
 */
class Crawl_Story_Post_Type {

    /**
     * Register Story post type
     */
    public function register_post_type() {
        $labels = array(
            'name'                  => _x('Stories', 'Post Type General Name', 'crawl-story'),
            'singular_name'         => _x('Story', 'Post Type Singular Name', 'crawl-story'),
            'menu_name'             => __('Stories', 'crawl-story'),
            'name_admin_bar'        => __('Story', 'crawl-story'),
            'archives'              => __('Story Archives', 'crawl-story'),
            'attributes'            => __('Story Attributes', 'crawl-story'),
            'parent_item_colon'     => __('Parent Story:', 'crawl-story'),
            'all_items'             => __('All Stories', 'crawl-story'),
            'add_new_item'          => __('Add New Story', 'crawl-story'),
            'add_new'               => __('Add New', 'crawl-story'),
            'new_item'              => __('New Story', 'crawl-story'),
            'edit_item'             => __('Edit Story', 'crawl-story'),
            'update_item'           => __('Update Story', 'crawl-story'),
            'view_item'             => __('View Story', 'crawl-story'),
            'view_items'            => __('View Stories', 'crawl-story'),
            'search_items'          => __('Search Story', 'crawl-story'),
            'not_found'             => __('Not found', 'crawl-story'),
            'not_found_in_trash'    => __('Not found in Trash', 'crawl-story'),
        );

        $args = array(
            'label'                 => __('Story', 'crawl-story'),
            'description'           => __('Stories crawled from API', 'crawl-story'),
            'labels'                => $labels,
            'supports'              => array('title', 'editor', 'thumbnail', 'custom-fields'),
            'taxonomies'            => array('category-story'),
            'hierarchical'          => false,
            'public'                => true,
            'show_ui'               => true,
            'show_in_menu'          => true,
            'menu_position'         => 5,
            'menu_icon'             => 'dashicons-book-alt',
            'show_in_admin_bar'     => true,
            'show_in_nav_menus'     => true,
            'can_export'            => true,
            'has_archive'           => true,
            'exclude_from_search'   => false,
            'publicly_queryable'    => true,
            'capability_type'       => 'post',
            'show_in_rest'          => true,
        );

        register_post_type('story', $args);
    }

    /**
     * Register Category Story taxonomy
     */
    public function register_taxonomy() {
        $labels = array(
            'name'                       => _x('Story Categories', 'Taxonomy General Name', 'crawl-story'),
            'singular_name'              => _x('Story Category', 'Taxonomy Singular Name', 'crawl-story'),
            'menu_name'                  => __('Story Categories', 'crawl-story'),
            'all_items'                  => __('All Categories', 'crawl-story'),
            'parent_item'                => __('Parent Category', 'crawl-story'),
            'parent_item_colon'          => __('Parent Category:', 'crawl-story'),
            'new_item_name'              => __('New Category Name', 'crawl-story'),
            'add_new_item'               => __('Add New Category', 'crawl-story'),
            'edit_item'                  => __('Edit Category', 'crawl-story'),
            'update_item'                => __('Update Category', 'crawl-story'),
            'view_item'                  => __('View Category', 'crawl-story'),
            'separate_items_with_commas' => __('Separate categories with commas', 'crawl-story'),
            'add_or_remove_items'        => __('Add or remove categories', 'crawl-story'),
            'choose_from_most_used'      => __('Choose from the most used', 'crawl-story'),
            'popular_items'              => __('Popular Categories', 'crawl-story'),
            'search_items'               => __('Search Categories', 'crawl-story'),
            'not_found'                  => __('Not Found', 'crawl-story'),
        );

        $args = array(
            'labels'                     => $labels,
            'hierarchical'               => true,
            'public'                     => true,
            'show_ui'                    => true,
            'show_admin_column'          => true,
            'show_in_nav_menus'          => true,
            'show_tagcloud'              => true,
            'show_in_rest'               => true,
        );

        register_taxonomy('category-story', array('story'), $args);
    }

    /**
     * Register Chapter post type
     */
    public function register_chapter_post_type() {
        $labels = array(
            'name'                  => _x('Chapters', 'Post Type General Name', 'crawl-story'),
            'singular_name'         => _x('Chapter', 'Post Type Singular Name', 'crawl-story'),
            'menu_name'             => __('Chapters', 'crawl-story'),
            'all_items'             => __('All Chapters', 'crawl-story'),
            'add_new_item'          => __('Add New Chapter', 'crawl-story'),
            'edit_item'             => __('Edit Chapter', 'crawl-story'),
            'view_item'             => __('View Chapter', 'crawl-story'),
        );

        $args = array(
            'label'                 => __('Chapter', 'crawl-story'),
            'labels'                => $labels,
            'supports'              => array('title', 'editor', 'custom-fields'),
            'hierarchical'          => false,
            'public'                => true,
            'show_ui'               => true,
            'show_in_menu'          => 'edit.php?post_type=story',
            'show_in_rest'          => true,
            'has_archive'           => false,
            'rewrite'               => array('slug' => 'chapter'),
        );

        register_post_type('story-chapter', $args);
    }
}

