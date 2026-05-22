<?php
/**
 * Admin functionality class
 */
class WPSB_Admin {
    
    /**
     * Add admin menu
     */
    public function add_admin_menu() {
        add_menu_page(
            __('WP SmartBooking', 'wp-smartbooking'),
            __('Bookings', 'wp-smartbooking'),
            'manage_options',
            'wp-smartbooking',
            array($this, 'dashboard_page'),
            'dashicons-calendar',
            25
        );
        
        // Rename the first submenu item from "Bookings" to "Dashboard"
        add_submenu_page(
            'wp-smartbooking',
            __('Dashboard', 'wp-smartbooking'),
            __('Dashboard', 'wp-smartbooking'),
            'manage_options',
            'wp-smartbooking',
            array($this, 'dashboard_page')
        );
        
        add_submenu_page(
            'wp-smartbooking',
            __('All Bookings', 'wp-smartbooking'),
            __('All Bookings', 'wp-smartbooking'),
            'manage_options',
            'wp-smartbooking-bookings',
            array($this, 'bookings_page')
        );
        
        add_submenu_page(
            'wp-smartbooking',
            __('Presets', 'wp-smartbooking'),
            __('Presets', 'wp-smartbooking'),
            'manage_options',
            'wp-smartbooking-presets',
            array($this, 'presets_page')
        );
        
        add_submenu_page(
            'wp-smartbooking',
            __('Settings', 'wp-smartbooking'),
            __('Settings', 'wp-smartbooking'),
            'manage_options',
            'wp-smartbooking-settings',
            array($this, 'settings_page')
        );
    }
    
    /**
     * Dashboard page callback
     */
    public function dashboard_page() {
        if (!current_user_can('manage_options')) {
            wp_die(__('Access denied', 'wp-smartbooking'));
        }
        
        include WPSB_PLUGIN_DIR . 'admin/partials/dashboard.php';
    }
    
    /**
     * Register settings
     */
    public function register_settings() {
        register_setting('wpsb_settings_group', 'wpsb_settings');
    }
    
    /**
     * Bookings page callback
     */
    public function bookings_page() {
        if (!current_user_can('manage_options')) {
            wp_die(__('Access denied', 'wp-smartbooking'));
        }
        include WPSB_PLUGIN_DIR . 'admin/partials/bookings.php';
    }
    
    /**
     * Presets page callback
     */
    public function presets_page() {
        if (!current_user_can('manage_options')) {
            wp_die(__('Access denied', 'wp-smartbooking'));
        }
        include WPSB_PLUGIN_DIR . 'admin/partials/presets.php';
    }
    
    /**
     * Settings page callback
     */
    public function settings_page() {
        if (!current_user_can('manage_options')) {
            wp_die(__('Access denied', 'wp-smartbooking'));
        }
        include WPSB_PLUGIN_DIR . 'admin/partials/settings.php';
    }
    
    /**
     * Enqueue admin scripts - only on plugin pages
     */
    public function enqueue_admin_scripts($hook) {
        // Only load on our plugin pages
        $plugin_pages = array(
            'toplevel_page_wp-smartbooking',
            'bookings_page_wp-smartbooking-bookings',
            'bookings_page_wp-smartbooking-presets',
            'bookings_page_wp-smartbooking-settings',
        );
        
        $is_plugin_page = false;
        foreach ($plugin_pages as $page) {
            if (strpos($hook, 'wp-smartbooking') !== false) {
                $is_plugin_page = true;
                break;
            }
        }
        
        if (!$is_plugin_page) {
            return;
        }
        
        // Google Fonts - Inter
        wp_enqueue_style('google-fonts-inter', 'https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap', array(), null);
        
        // Plugin admin styles
        wp_enqueue_style('wpsb-admin-style', WPSB_PLUGIN_URL . 'assets/css/admin-style.css', array(), WPSB_VERSION);
        
        // Plugin admin scripts
        wp_enqueue_script('wpsb-admin-script', WPSB_PLUGIN_URL . 'assets/js/admin-script.js', array('jquery'), WPSB_VERSION, true);
        
        // Localize
        wp_localize_script('wpsb-admin-script', 'WPSB_Admin', array(
            'ajax_url' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('wpsb_admin_nonce'),
            'i18n' => array(
                'confirm_delete' => __('Are you sure you want to delete this?', 'wp-smartbooking'),
                'loading' => __('Loading...', 'wp-smartbooking'),
                'error' => __('An error occurred. Please try again.', 'wp-smartbooking'),
                'copied' => __('Copied!', 'wp-smartbooking'),
            )
        ));
    }
}
