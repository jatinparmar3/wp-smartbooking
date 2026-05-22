<?php
/**
 * Booking management class
 */
class WPSB_Booking {
    
    /**
     * Create booking with validation
     */
    public static function create_booking($data) {
        // Validate required fields
        if (empty($data['preset_id']) || empty($data['booking_date']) || empty($data['booking_time']) || empty($data['customer_name']) || empty($data['customer_email'])) {
            return array(
                'success' => false,
                'message' => __('All required fields must be filled', 'wp-smartbooking')
            );
        }
        
        $preset_id = intval($data['preset_id']);
        $booking_date = sanitize_text_field($data['booking_date']);
        $booking_time = sanitize_text_field($data['booking_time']);
        
        // Check if date is in future
        if (strtotime($booking_date) < strtotime('today')) {
            return array(
                'success' => false,
                'message' => __('Booking date must be in future', 'wp-smartbooking')
            );
        }
        
        // Check if is holiday
        if (WPSB_DB::is_holiday($preset_id, $booking_date)) {
            return array(
                'success' => false,
                'message' => __('Selected date is a holiday', 'wp-smartbooking')
            );
        }
        
        // Check slot availability
        if (!WPSB_DB::check_slot_availability($preset_id, $booking_date, $booking_time)) {
            return array(
                'success' => false,
                'message' => __('Selected time slot is not available', 'wp-smartbooking')
            );
        }
        
        // Insert booking
        $booking_id = WPSB_DB::insert_booking($data);
        
        if ($booking_id) {
            // Send notifications
            WPSB_Notification::send_confirmation($booking_id);
            
            return array(
                'success' => true,
                'message' => __('Booking confirmed successfully!', 'wp-smartbooking'),
                'booking_id' => $booking_id
            );
        }
        
        return array(
            'success' => false,
            'message' => __('Failed to create booking', 'wp-smartbooking')
        );
    }
    
    /**
     * Get booking details
     */
    public static function get_booking($booking_id) {
        $booking = WPSB_DB::get_booking($booking_id);
        
        if (!$booking) {
            return null;
        }
        
        $booking->booking_data = json_decode($booking->booking_data, true);
        return $booking;
    }
    
    /**
     * Update booking status
     */
    public static function update_status($booking_id, $status) {
        $valid_statuses = array('pending', 'confirmed', 'cancelled', 'completed');
        
        if (!in_array($status, $valid_statuses)) {
            return false;
        }
        
        $result = WPSB_DB::update_booking($booking_id, array('status' => $status));
        
        if ($result) {
            WPSB_Notification::send_status_update($booking_id, $status);
        }
        
        return $result;
    }
    
    /**
     * Cancel booking
     */
    public static function cancel_booking($booking_id, $reason = '') {
        $booking = WPSB_DB::get_booking($booking_id);
        
        if (!$booking || $booking->status === 'cancelled') {
            return false;
        }
        
        return self::update_status($booking_id, 'cancelled');
    }
    
    /**
     * Get booking statistics
     */
    public static function get_stats($preset_id) {
        global $wpdb;
        
        $total = $wpdb->get_var(
            $wpdb->prepare(
                "SELECT COUNT(*) FROM {$wpdb->prefix}wpsb_bookings WHERE preset_id = %d",
                $preset_id
            )
        );
        
        $pending = $wpdb->get_var(
            $wpdb->prepare(
                "SELECT COUNT(*) FROM {$wpdb->prefix}wpsb_bookings WHERE preset_id = %d AND status = 'pending'",
                $preset_id
            )
        );
        
        $confirmed = $wpdb->get_var(
            $wpdb->prepare(
                "SELECT COUNT(*) FROM {$wpdb->prefix}wpsb_bookings WHERE preset_id = %d AND status = 'confirmed'",
                $preset_id
            )
        );
        
        $today = $wpdb->get_var(
            $wpdb->prepare(
                "SELECT COUNT(*) FROM {$wpdb->prefix}wpsb_bookings WHERE preset_id = %d AND booking_date = %s",
                $preset_id, current_time('Y-m-d')
            )
        );
        
        return array(
            'total' => intval($total),
            'pending' => intval($pending),
            'confirmed' => intval($confirmed),
            'today' => intval($today)
        );
    }
}
