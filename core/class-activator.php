<?php
/**
 * Plugin activation class
 */
class WPSB_Activator {
    
    public static function activate() {
        // Create database tables
        self::create_tables();
        
        // Create plugin options
        self::setup_options();
        
        // Flush rewrite rules
        flush_rewrite_rules();
    }
    
    private static function create_tables() {
        global $wpdb;
        $charset_collate = $wpdb->get_charset_collate();
        
        // Bookings table
        $bookings_table = "CREATE TABLE IF NOT EXISTS {$wpdb->prefix}wpsb_bookings (
            id BIGINT(20) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            user_id BIGINT(20),
            preset_id INT(11),
            booking_date DATE NOT NULL,
            booking_time TIME NOT NULL,
            customer_name VARCHAR(255) NOT NULL,
            customer_email VARCHAR(255) NOT NULL,
            customer_phone VARCHAR(20),
            booking_data LONGTEXT,
            status VARCHAR(50) DEFAULT 'pending',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            KEY user_id (user_id),
            KEY preset_id (preset_id),
            KEY booking_date (booking_date),
            KEY status (status)
        ) $charset_collate;";
        
        // Slots table
        $slots_table = "CREATE TABLE IF NOT EXISTS {$wpdb->prefix}wpsb_slots (
            id BIGINT(20) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            preset_id INT(11),
            slot_date DATE NOT NULL,
            slot_time TIME NOT NULL,
            duration INT(11) DEFAULT 30,
            max_bookings INT(11) DEFAULT 1,
            is_booked TINYINT(1) DEFAULT 0,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            KEY preset_id (preset_id),
            KEY slot_date (slot_date),
            KEY slot_time (slot_time)
        ) $charset_collate;";
        
        // Presets table
        $presets_table = "CREATE TABLE IF NOT EXISTS {$wpdb->prefix}wpsb_presets (
            id INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(255) NOT NULL,
            slug VARCHAR(255) UNIQUE,
            description TEXT,
            icon VARCHAR(100),
            working_hours_start TIME DEFAULT '09:00:00',
            working_hours_end TIME DEFAULT '18:00:00',
            slot_duration INT(11) DEFAULT 30,
            max_bookings_per_slot INT(11) DEFAULT 1,
            break_time_start TIME,
            break_time_end TIME,
            is_active TINYINT(1) DEFAULT 1,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        ) $charset_collate;";
        
        // Custom fields table
        $fields_table = "CREATE TABLE IF NOT EXISTS {$wpdb->prefix}wpsb_custom_fields (
            id BIGINT(20) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            preset_id INT(11),
            field_label VARCHAR(255) NOT NULL,
            field_name VARCHAR(255) NOT NULL,
            field_type VARCHAR(50) NOT NULL,
            is_required TINYINT(1) DEFAULT 0,
            options LONGTEXT,
            field_order INT(11) DEFAULT 0,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            KEY preset_id (preset_id)
        ) $charset_collate;";
        
        // Holidays table
        $holidays_table = "CREATE TABLE IF NOT EXISTS {$wpdb->prefix}wpsb_holidays (
            id BIGINT(20) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            preset_id INT(11),
            holiday_date DATE NOT NULL,
            reason VARCHAR(255),
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            KEY preset_id (preset_id),
            KEY holiday_date (holiday_date)
        ) $charset_collate;";
        
        require_once ABSPATH . 'wp-admin/includes/upgrade.php';
        
        dbDelta($bookings_table);
        dbDelta($slots_table);
        dbDelta($presets_table);
        dbDelta($fields_table);
        dbDelta($holidays_table);
    }
    
    private static function setup_options() {
        // Set default options
        if (!get_option('wpsb_settings')) {
            update_option('wpsb_settings', array(
                'email_notifications' => 1,
                'whatsapp_notifications' => 1,
                'timezone' => get_option('timezone_string'),
                'date_format' => 'd-m-Y',
                'time_format' => 'H:i'
            ));
        }
    }
}
