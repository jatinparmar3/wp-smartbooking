<?php
/**
 * Database operations class
 */
class WPSB_DB {
    
    /**
     * Get booking by ID
     */
    public static function get_booking($booking_id) {
        global $wpdb;
        return $wpdb->get_row(
            $wpdb->prepare(
                "SELECT * FROM {$wpdb->prefix}wpsb_bookings WHERE id = %d",
                $booking_id
            )
        );
    }
    
    /**
     * Get all bookings for a preset
     */
    public static function get_bookings_by_preset($preset_id, $date = null) {
        global $wpdb;
        
        $query = "SELECT * FROM {$wpdb->prefix}wpsb_bookings WHERE preset_id = %d";
        $params = array($preset_id);
        
        if ($date) {
            $query .= " AND booking_date = %s";
            $params[] = $date;
        }
        
        $query .= " ORDER BY booking_date DESC, booking_time DESC";
        
        return $wpdb->get_results($wpdb->prepare($query, $params));
    }
    
    /**
     * Insert new booking
     */
    public static function insert_booking($data) {
        global $wpdb;
        
        $insert_data = array(
            'preset_id'      => isset($data['preset_id']) ? intval($data['preset_id']) : 0,
            'booking_date'   => isset($data['booking_date']) ? sanitize_text_field($data['booking_date']) : '',
            'booking_time'   => isset($data['booking_time']) ? sanitize_text_field($data['booking_time']) : '',
            'customer_name'  => isset($data['customer_name']) ? sanitize_text_field($data['customer_name']) : '',
            'customer_email' => isset($data['customer_email']) ? sanitize_email($data['customer_email']) : '',
            'customer_phone' => isset($data['customer_phone']) ? sanitize_text_field($data['customer_phone']) : '',
            'booking_data'   => isset($data['booking_data']) ? wp_json_encode($data['booking_data']) : '{}',
            'status'         => isset($data['status']) ? sanitize_text_field($data['status']) : 'pending',
            'user_id'        => get_current_user_id()
        );
        
        $wpdb->insert(
            "{$wpdb->prefix}wpsb_bookings",
            $insert_data,
            array('%d', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%d')
        );
        
        return $wpdb->insert_id;
    }
    
    /**
     * Update booking
     */
    public static function update_booking($booking_id, $data) {
        global $wpdb;
        
        $update_data = array();
        
        if (isset($data['status'])) {
            $update_data['status'] = sanitize_text_field($data['status']);
        }
        
        if (isset($data['booking_data'])) {
            $update_data['booking_data'] = wp_json_encode($data['booking_data']);
        }
        
        if (!empty($update_data)) {
            return $wpdb->update(
                "{$wpdb->prefix}wpsb_bookings",
                $update_data,
                array('id' => intval($booking_id)),
                array('%s'),
                array('%d')
            );
        }
        
        return false;
    }
    
    /**
     * Delete booking
     */
    public static function delete_booking($booking_id) {
        global $wpdb;
        
        return $wpdb->delete(
            "{$wpdb->prefix}wpsb_bookings",
            array('id' => intval($booking_id)),
            array('%d')
        );
    }
    
    /**
     * Check if slot is available
     */
    public static function check_slot_availability($preset_id, $date, $time) {
        global $wpdb;
        
        $bookings = $wpdb->get_var(
            $wpdb->prepare(
                "SELECT COUNT(*) FROM {$wpdb->prefix}wpsb_bookings 
                WHERE preset_id = %d AND booking_date = %s AND booking_time = %s AND status != 'cancelled'",
                $preset_id, $date, $time
            )
        );
        
        return $bookings === 0 || $bookings === '0';
    }
    
    /**
     * Get slots for a date
     */
    public static function get_slots_by_date($preset_id, $date) {
        global $wpdb;
        
        return $wpdb->get_results(
            $wpdb->prepare(
                "SELECT * FROM {$wpdb->prefix}wpsb_slots 
                WHERE preset_id = %d AND slot_date = %s 
                ORDER BY slot_time ASC",
                $preset_id, $date
            )
        );
    }
    
    /**
     * Check if date is holiday
     */
    public static function is_holiday($preset_id, $date) {
        global $wpdb;
        
        $holiday = $wpdb->get_var(
            $wpdb->prepare(
                "SELECT COUNT(*) FROM {$wpdb->prefix}wpsb_holidays 
                WHERE preset_id = %d AND holiday_date = %s",
                $preset_id, $date
            )
        );
        
        return $holiday > 0;
    }
}
