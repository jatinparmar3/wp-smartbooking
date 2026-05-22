<?php
/**
 * Plugin Name: WP SmartBooking
 * Plugin URI: https://smartbooking.local
 * Description: Universal booking system for doctors, salons, coaches, photographers, and more
 * Version: 1.0.0
 * Author: Jatin Parmar
 * Author URI: https://jatinparmar.com
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: wp-smartbooking
 * Domain Path: /languages
 */

// Exit if accessed directly
if (!defined('ABSPATH')) {
    exit;
}

// Define plugin constants
define('WPSB_VERSION', '1.1.0');
define('WPSB_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('WPSB_PLUGIN_URL', plugin_dir_url(__FILE__));
define('WPSB_PLUGIN_FILE', __FILE__);

// Include core plugin files
require_once WPSB_PLUGIN_DIR . 'core/class-activator.php';
require_once WPSB_PLUGIN_DIR . 'core/class-deactivator.php';
require_once WPSB_PLUGIN_DIR . 'core/class-loader.php';
require_once WPSB_PLUGIN_DIR . 'core/class-plugin.php';

// Register activation and deactivation hooks
register_activation_hook(__FILE__, array('WPSB_Activator', 'activate'));
register_deactivation_hook(__FILE__, array('WPSB_Deactivator', 'deactivate'));

// Load plugin
add_action('plugins_loaded', function() {
    $plugin = new WPSB_Plugin();
    $plugin->run();
});
