<?php
/**
 * Plugin Name: Crawl Story Plugin
 * Plugin URI: https://live.democode.site
 * Description: Plugin crawl dữ liệu truyện tranh từ otruyenapi.com cho WordPress
 * Version: 1.0.0
 * Author: Harry Nguyen
 * License: GPL-2.0+
 * Text Domain: crawl-story
 */

// If this file is called directly, abort.
if (!defined('WPINC')) {
    die;
}

// Define plugin constants
define('CRAWL_STORY_VERSION', '1.0.0');
define('CRAWL_STORY_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('CRAWL_STORY_PLUGIN_URL', plugin_dir_url(__FILE__));
define('CRAWL_STORY_PLUGIN_BASENAME', plugin_basename(__FILE__));

// API endpoints
define('CRAWL_STORY_API_BASE', 'https://otruyenapi.com/v1/api');
define('CRAWL_STORY_API_CHAPTER', 'https://sv1.otruyencdn.com/v1/api/chapter');

/**
 * The code that runs during plugin activation.
 */
function activate_crawl_story_plugin() {
    require_once CRAWL_STORY_PLUGIN_DIR . 'includes/class-activator.php';
    Crawl_Story_Activator::activate();
}

/**
 * The code that runs during plugin deactivation.
 */
function deactivate_crawl_story_plugin() {
    require_once CRAWL_STORY_PLUGIN_DIR . 'includes/class-deactivator.php';
    Crawl_Story_Deactivator::deactivate();
}

register_activation_hook(__FILE__, 'activate_crawl_story_plugin');
register_deactivation_hook(__FILE__, 'deactivate_crawl_story_plugin');

/**
 * Begins execution of the plugin.
 */
function run_crawl_story_plugin() {
    require_once CRAWL_STORY_PLUGIN_DIR . 'includes/class-plugin.php';
    $plugin = new Crawl_Story_Plugin();
    $plugin->run();
}

run_crawl_story_plugin();

