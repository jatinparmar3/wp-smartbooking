<?php
/**
 * Main plugin class
 */
class WPSB_Plugin {
    
    protected $loader;
    protected $admin;
    protected $public;
    
    public function __construct() {
        $this->load_dependencies();
        $this->setup_admin();
        $this->setup_public();
    }
    
    /**
     * Load required dependencies
     */
    private function load_dependencies() {
        // Core
        require_once WPSB_PLUGIN_DIR . 'includes/class-db.php';
        require_once WPSB_PLUGIN_DIR . 'includes/class-preset.php';
        require_once WPSB_PLUGIN_DIR . 'includes/class-booking.php';
        require_once WPSB_PLUGIN_DIR . 'includes/class-slot.php';
        require_once WPSB_PLUGIN_DIR . 'includes/class-notification.php';
        require_once WPSB_PLUGIN_DIR . 'includes/class-custom-fields.php';
        
        // Admin
        require_once WPSB_PLUGIN_DIR . 'admin/class-admin.php';
        
        // Public
        require_once WPSB_PLUGIN_DIR . 'public/class-public.php';
        require_once WPSB_PLUGIN_DIR . 'public/class-shortcodes.php';
        require_once WPSB_PLUGIN_DIR . 'public/class-ajax.php';
        
        // Loader
        $this->loader = new WPSB_Loader();
    }
    
    /**
     * Setup admin functionality
     */
    private function setup_admin() {
        $this->admin = new WPSB_Admin();
        
        $this->loader->add_action('admin_menu', $this->admin, 'add_admin_menu');
        $this->loader->add_action('admin_init', $this->admin, 'register_settings');
        $this->loader->add_action('admin_enqueue_scripts', $this->admin, 'enqueue_admin_scripts');
    }
    
    /**
     * Setup public functionality
     */
    private function setup_public() {
        $this->public = new WPSB_Public();
        
        $this->loader->add_action('wp_enqueue_scripts', $this->public, 'enqueue_scripts');
        
        // Shortcodes
        $shortcodes = new WPSB_Shortcodes();
        $this->loader->add_action('init', $shortcodes, 'register_shortcodes');
        
        // AJAX
        $ajax = new WPSB_Ajax();
        $this->loader->add_action('wp_ajax_wpsb_get_slots', $ajax, 'get_slots');
        $this->loader->add_action('wp_ajax_nopriv_wpsb_get_slots', $ajax, 'get_slots');
        $this->loader->add_action('wp_ajax_wpsb_submit_booking', $ajax, 'submit_booking');
        $this->loader->add_action('wp_ajax_nopriv_wpsb_submit_booking', $ajax, 'submit_booking');
        $this->loader->add_action('wp_ajax_wpsb_check_slot', $ajax, 'check_slot');
        $this->loader->add_action('wp_ajax_nopriv_wpsb_check_slot', $ajax, 'check_slot');
    }
    
    /**
     * Run the plugin
     */
    public function run() {
        $this->loader->run();
    }
}
