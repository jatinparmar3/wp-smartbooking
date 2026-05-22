<?php
/**
 * AJAX handler class
 */
class WPSB_Ajax {
    
    /**
     * Get available slots for a date
     */
    public function get_slots() {
        // Verify nonce - check both possible field names
        if (!check_ajax_referer('wpsb_public_nonce', '_wpnonce', false) && 
            !check_ajax_referer('wpsb_public_nonce', 'nonce', false)) {
            wp_send_json_error(array('message' => __('Security check failed', 'wp-smartbooking')));
        }
        
        if (!isset($_POST['preset_id']) || !isset($_POST['date'])) {
            wp_send_json_error(array('message' => __('Missing parameters', 'wp-smartbooking')));
        }
        
        $preset_id = intval($_POST['preset_id']);
        $date = sanitize_text_field($_POST['date']);
        
        // Validate preset
        $preset = WPSB_Preset::get_preset($preset_id);
        if (!$preset) {
            wp_send_json_error(array('message' => __('Invalid preset', 'wp-smartbooking')));
        }
        
        // Validate date format
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
            wp_send_json_error(array('message' => __('Invalid date format', 'wp-smartbooking')));
        }
        
        // Don't allow past dates
        if (strtotime($date) < strtotime('today')) {
            wp_send_json_error(array('message' => __('Cannot select past dates', 'wp-smartbooking')));
        }
        
        // Get slots
        $slots = WPSB_Slot::generate_slots($preset_id, $date);
        
        wp_send_json_success(array(
            'slots' => $slots,
            'date' => $date,
            'preset_id' => $preset_id
        ));
    }
    
    /**
     * Check if a specific slot is available
     */
    public function check_slot() {
        if (!check_ajax_referer('wpsb_public_nonce', '_wpnonce', false) && 
            !check_ajax_referer('wpsb_public_nonce', 'nonce', false)) {
            wp_send_json_error(array('message' => __('Security check failed', 'wp-smartbooking')));
        }
        
        if (!isset($_POST['preset_id']) || !isset($_POST['date']) || !isset($_POST['time'])) {
            wp_send_json_error(array('message' => __('Missing parameters', 'wp-smartbooking')));
        }
        
        $preset_id = intval($_POST['preset_id']);
        $date = sanitize_text_field($_POST['date']);
        $time = sanitize_text_field($_POST['time']);
        
        // Check availability
        $available = WPSB_Slot::is_slot_available($preset_id, $date, $time);
        
        wp_send_json_success(array(
            'available' => $available,
            'date' => $date,
            'time' => $time
        ));
    }
    
    /**
     * Submit booking
     */
    public function submit_booking() {
        // Verify nonce
        if (!check_ajax_referer('wpsb_public_nonce', '_wpnonce', false) && 
            !check_ajax_referer('wpsb_public_nonce', 'nonce', false)) {
            wp_send_json_error(array('message' => __('Security check failed. Please refresh the page.', 'wp-smartbooking')));
        }
        
        if (!isset($_POST['preset_id']) || !isset($_POST['booking_date']) || !isset($_POST['booking_time']) || !isset($_POST['customer_name']) || !isset($_POST['customer_email'])) {
            wp_send_json_error(array('message' => __('Missing required fields', 'wp-smartbooking')));
        }
        
        // Check auto-confirm setting
        $settings = get_option('wpsb_settings', array());
        $auto_confirm = isset($settings['booking_auto_confirm']) ? intval($settings['booking_auto_confirm']) : 0;
        
        // Prepare booking data
        $booking_data = array(
            'preset_id' => intval($_POST['preset_id']),
            'booking_date' => sanitize_text_field($_POST['booking_date']),
            'booking_time' => sanitize_text_field($_POST['booking_time']),
            'customer_name' => sanitize_text_field($_POST['customer_name']),
            'customer_email' => sanitize_email($_POST['customer_email']),
            'customer_phone' => isset($_POST['customer_phone']) ? sanitize_text_field($_POST['customer_phone']) : '',
            'status' => $auto_confirm ? 'confirmed' : 'pending',
        );
        
        // Collect custom fields
        $custom_fields_data = array();
        
        // Handle custom fields sent as JSON string
        if (isset($_POST['custom_fields']) && is_string($_POST['custom_fields'])) {
            $decoded = json_decode(stripslashes($_POST['custom_fields']), true);
            if (is_array($decoded)) {
                foreach ($decoded as $key => $value) {
                    $custom_fields_data[sanitize_text_field($key)] = sanitize_text_field($value);
                }
            }
        }
        // Handle custom fields sent as array
        elseif (isset($_POST['custom_fields']) && is_array($_POST['custom_fields'])) {
            foreach ($_POST['custom_fields'] as $key => $value) {
                $custom_fields_data[sanitize_text_field($key)] = sanitize_text_field($value);
            }
        }
        
        // Also collect individual booking_field_ inputs
        foreach ($_POST as $key => $value) {
            if (strpos($key, 'booking_field_') === 0 && !empty($value)) {
                $custom_fields_data[sanitize_text_field($key)] = sanitize_text_field($value);
            }
        }
        
        $booking_data['booking_data'] = $custom_fields_data;
        
        // Create booking
        $result = WPSB_Booking::create_booking($booking_data);
        
        if ($result['success']) {
            // Also notify admin
            if (isset($result['booking_id'])) {
                WPSB_Notification::notify_admin($result['booking_id']);
            }
            wp_send_json_success($result);
        } else {
            wp_send_json_error($result);
        }
    }
}
