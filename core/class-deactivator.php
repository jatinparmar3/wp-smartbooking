<?php
/**
 * Plugin deactivation class
 */
class WPSB_Deactivator {
    
    public static function deactivate() {
        // Flush rewrite rules
        flush_rewrite_rules();
        
        // Optional: remove plugin data on deactivation
        // Uncomment the line below to delete all plugin data
        // self::remove_data();
    }
    
    /**
     * Remove plugin data from database
     */
    private static function remove_data() {
        global $wpdb;
        
        // Drop tables
        $wpdb->query("DROP TABLE IF EXISTS {$wpdb->prefix}wpsb_bookings");
        $wpdb->query("DROP TABLE IF EXISTS {$wpdb->prefix}wpsb_slots");
        $wpdb->query("DROP TABLE IF EXISTS {$wpdb->prefix}wpsb_presets");
        $wpdb->query("DROP TABLE IF EXISTS {$wpdb->prefix}wpsb_custom_fields");
        $wpdb->query("DROP TABLE IF EXISTS {$wpdb->prefix}wpsb_holidays");
        
        // Remove options
        delete_option('wpsb_settings');
    }
}
