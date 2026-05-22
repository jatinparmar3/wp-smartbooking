<?php
/**
 * Preset management class
 */
class WPSB_Preset {
    
    // Built-in presets
    const PRESETS = array(
        'doctor' => array(
            'name' => 'Doctor / Clinic',
            'icon' => '👨‍⚕️',
            'description' => 'Perfect for doctors, clinics, and medical appointments',
            'fields' => array(
                'patient_name' => array('label' => 'Patient Name', 'type' => 'text', 'required' => true),
                'symptoms' => array('label' => 'Symptoms/Reason', 'type' => 'textarea', 'required' => false),
            )
        ),
        'salon' => array(
            'name' => 'Salon / Spa',
            'icon' => '💇',
            'description' => 'For salons, spas, and beauty services',
            'fields' => array(
                'client_name' => array('label' => 'Client Name', 'type' => 'text', 'required' => true),
                'service' => array('label' => 'Service', 'type' => 'select', 'required' => true),
                'preferred_staff' => array('label' => 'Preferred Staff', 'type' => 'select', 'required' => false),
            )
        ),
        'coaching' => array(
            'name' => 'Tutor / Coaching',
            'icon' => '🎓',
            'description' => 'For tutors, coaching, and educational services',
            'fields' => array(
                'student_name' => array('label' => 'Student Name', 'type' => 'text', 'required' => true),
                'subject' => array('label' => 'Subject', 'type' => 'text', 'required' => true),
                'grade_level' => array('label' => 'Grade Level', 'type' => 'text', 'required' => false),
            )
        ),
        'photography' => array(
            'name' => 'Photography',
            'icon' => '📸',
            'description' => 'For photographers and photography sessions',
            'fields' => array(
                'client_name' => array('label' => 'Client Name', 'type' => 'text', 'required' => true),
                'package' => array('label' => 'Package Type', 'type' => 'select', 'required' => true),
                'event_type' => array('label' => 'Event Type', 'type' => 'text', 'required' => false),
            )
        ),
        'turf' => array(
            'name' => 'Sports Turf / Court',
            'icon' => '⚽',
            'description' => 'For sports fields, courts, and turf bookings',
            'fields' => array(
                'player_name' => array('label' => 'Player Name', 'type' => 'text', 'required' => true),
                'number_of_players' => array('label' => 'Number of Players', 'type' => 'number', 'required' => true),
                'game_type' => array('label' => 'Game Type', 'type' => 'text', 'required' => false),
            )
        ),
        'restaurant' => array(
            'name' => 'Restaurant Reservation',
            'icon' => '🍽',
            'description' => 'For restaurant and dining reservations',
            'fields' => array(
                'guest_name' => array('label' => 'Guest Name', 'type' => 'text', 'required' => true),
                'party_size' => array('label' => 'Party Size', 'type' => 'number', 'required' => true),
                'dietary_preferences' => array('label' => 'Dietary Preferences', 'type' => 'text', 'required' => false),
            )
        ),
        'homeservice' => array(
            'name' => 'Home Services',
            'icon' => '🔧',
            'description' => 'For plumbing, electrical, cleaning, and home services',
            'fields' => array(
                'customer_name' => array('label' => 'Customer Name', 'type' => 'text', 'required' => true),
                'service_type' => array('label' => 'Service Type', 'type' => 'select', 'required' => true),
                'address' => array('label' => 'Service Address', 'type' => 'textarea', 'required' => true),
            )
        ),
        'carservice' => array(
            'name' => 'Car Service / Mechanic',
            'icon' => '🚗',
            'description' => 'For car service centers and mechanics',
            'fields' => array(
                'customer_name' => array('label' => 'Customer Name', 'type' => 'text', 'required' => true),
                'vehicle_type' => array('label' => 'Vehicle Type', 'type' => 'text', 'required' => true),
                'service_type' => array('label' => 'Service Type', 'type' => 'text', 'required' => true),
            )
        ),
    );
    
    /**
     * Get all presets
     */
    public static function get_all_presets() {
        global $wpdb;
        return $wpdb->get_results("SELECT * FROM {$wpdb->prefix}wpsb_presets WHERE is_active = 1 ORDER BY name ASC");
    }
    
    /**
     * Get preset by ID
     */
    public static function get_preset($preset_id) {
        global $wpdb;
        return $wpdb->get_row(
            $wpdb->prepare(
                "SELECT * FROM {$wpdb->prefix}wpsb_presets WHERE id = %d",
                intval($preset_id)
            )
        );
    }
    
    /**
     * Get preset by slug
     */
    public static function get_preset_by_slug($slug) {
        global $wpdb;
        return $wpdb->get_row(
            $wpdb->prepare(
                "SELECT * FROM {$wpdb->prefix}wpsb_presets WHERE slug = %s AND is_active = 1",
                sanitize_text_field($slug)
            )
        );
    }
    
    /**
     * Create preset
     */
    public static function create_preset($preset_key) {
        if (!isset(self::PRESETS[$preset_key])) {
            return false;
        }
        
        // Check if preset already exists
        $existing = self::get_preset_by_slug($preset_key);
        if ($existing) {
            return $existing->id;
        }
        
        global $wpdb;
        $preset = self::PRESETS[$preset_key];
        
        $wpdb->insert(
            "{$wpdb->prefix}wpsb_presets",
            array(
                'name'        => $preset['name'],
                'slug'        => $preset_key,
                'description' => $preset['description'],
                'icon'        => $preset['icon'],
            ),
            array('%s', '%s', '%s', '%s')
        );
        
        $preset_id = $wpdb->insert_id;
        
        if (!$preset_id) {
            return false;
        }
        
        // Add custom fields for this preset
        $order = 0;
        foreach ($preset['fields'] as $field_key => $field_config) {
            $field_config['name'] = $field_key;
            $field_config['order'] = $order++;
            WPSB_Custom_Fields::add_field($preset_id, $field_config);
        }
        
        return $preset_id;
    }
    
    /**
     * Delete preset and its related data
     */
    public static function delete_preset($preset_id) {
        global $wpdb;
        $preset_id = intval($preset_id);
        
        // Delete custom fields
        $wpdb->delete(
            "{$wpdb->prefix}wpsb_custom_fields",
            array('preset_id' => $preset_id),
            array('%d')
        );
        
        // Delete holidays
        $wpdb->delete(
            "{$wpdb->prefix}wpsb_holidays",
            array('preset_id' => $preset_id),
            array('%d')
        );
        
        // Delete slots
        $wpdb->delete(
            "{$wpdb->prefix}wpsb_slots",
            array('preset_id' => $preset_id),
            array('%d')
        );
        
        // Delete preset
        return $wpdb->delete(
            "{$wpdb->prefix}wpsb_presets",
            array('id' => $preset_id),
            array('%d')
        );
    }
    
    /**
     * Update preset settings
     */
    public static function update_preset_settings($preset_id, $settings) {
        global $wpdb;
        
        $update_data = array();
        $format = array();
        
        if (isset($settings['working_hours_start'])) {
            $update_data['working_hours_start'] = sanitize_text_field($settings['working_hours_start']);
            $format[] = '%s';
        }
        
        if (isset($settings['working_hours_end'])) {
            $update_data['working_hours_end'] = sanitize_text_field($settings['working_hours_end']);
            $format[] = '%s';
        }
        
        if (isset($settings['slot_duration'])) {
            $update_data['slot_duration'] = intval($settings['slot_duration']);
            $format[] = '%d';
        }
        
        if (isset($settings['max_bookings_per_slot'])) {
            $update_data['max_bookings_per_slot'] = intval($settings['max_bookings_per_slot']);
            $format[] = '%d';
        }
        
        if (isset($settings['break_time_start'])) {
            $update_data['break_time_start'] = sanitize_text_field($settings['break_time_start']);
            $format[] = '%s';
        }
        
        if (isset($settings['break_time_end'])) {
            $update_data['break_time_end'] = sanitize_text_field($settings['break_time_end']);
            $format[] = '%s';
        }
        
        if (!empty($update_data)) {
            return $wpdb->update(
                "{$wpdb->prefix}wpsb_presets",
                $update_data,
                array('id' => intval($preset_id)),
                $format,
                array('%d')
            );
        }
        
        return false;
    }
    
    /**
     * Get built-in preset config
     */
    public static function get_builtin_preset($preset_key) {
        return isset(self::PRESETS[$preset_key]) ? self::PRESETS[$preset_key] : null;
    }
}
