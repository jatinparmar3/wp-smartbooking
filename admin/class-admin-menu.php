<?php
/**
 * Admin menu pages
 */
class WPSB_Admin_Menu {
    
    /**
     * Add menu pages with proper page callbacks
     */
    public function add_menu_pages() {
        // Override submenu page callbacks
        global $submenu;
        
        // All Bookings page
        add_action('load-toplevel_page_wp-smartbooking-bookings', array($this, 'bookings_page'));
        
        // Presets page
        add_action('load-toplevel_page_wp-smartbooking-presets', array($this, 'presets_page'));
        
        // Settings page
        add_action('load-toplevel_page_wp-smartbooking-settings', array($this, 'settings_page'));
    }
    
    /**
     * Bookings page
     */
    public function bookings_page() {
        if (!current_user_can('manage_options')) {
            wp_die(__('Access denied', 'wp-smartbooking'));
        }
        
        $page = isset($_GET['page']) ? sanitize_text_field($_GET['page']) : '';
        
        if ($page === 'wp-smartbooking-bookings') {
            include WPSB_PLUGIN_DIR . 'admin/partials/bookings.php';
        }
    }
    
    /**
     * Presets page
     */
    public function presets_page() {
        if (!current_user_can('manage_options')) {
            wp_die(__('Access denied', 'wp-smartbooking'));
        }
        
        $page = isset($_GET['page']) ? sanitize_text_field($_GET['page']) : '';
        
        if ($page === 'wp-smartbooking-presets') {
            include WPSB_PLUGIN_DIR . 'admin/partials/presets.php';
        }
    }
    
    /**
     * Settings page
     */
    public function settings_page() {
        if (!current_user_can('manage_options')) {
            wp_die(__('Access denied', 'wp-smartbooking'));
        }
        
        $page = isset($_GET['page']) ? sanitize_text_field($_GET['page']) : '';
        
        if ($page === 'wp-smartbooking-settings') {
            include WPSB_PLUGIN_DIR . 'admin/partials/settings.php';
        }
    }
}
