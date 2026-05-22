<?php
/**
 * Notification handling class
 */
class WPSB_Notification {
    
    /**
     * Send booking confirmation email
     */
    public static function send_confirmation($booking_id) {
        $booking = WPSB_DB::get_booking($booking_id);
        
        if (!$booking) {
            return false;
        }
        
        $preset = WPSB_Preset::get_preset($booking->preset_id);
        $site_name = get_bloginfo('name');
        
        $subject = sprintf(
            __('Booking Confirmation - %s', 'wp-smartbooking'),
            $preset->name
        );
        
        $message = sprintf(
            __("Thank you for your booking!\n\nBooking Details:\n- Preset: %s\n- Date: %s\n- Time: %s\n- Status: %s\n\nWe will confirm your booking shortly.", 'wp-smartbooking'),
            $preset->name,
            date_i18n(get_option('date_format'), strtotime($booking->booking_date)),
            $booking->booking_time,
            ucfirst($booking->status)
        );
        
        $headers = array('Content-Type: text/html; charset=UTF-8');
        
        // Send email
        $sent = wp_mail($booking->customer_email, $subject, $message, $headers);
        
        // Send WhatsApp notification
        self::send_whatsapp($booking->customer_phone, $message);
        
        return $sent;
    }
    
    /**
     * Send status update notification
     */
    public static function send_status_update($booking_id, $status) {
        $booking = WPSB_DB::get_booking($booking_id);
        
        if (!$booking) {
            return false;
        }
        
        $preset = WPSB_Preset::get_preset($booking->preset_id);
        
        $status_messages = array(
            'confirmed' => __('Your booking has been confirmed!', 'wp-smartbooking'),
            'cancelled' => __('Your booking has been cancelled.', 'wp-smartbooking'),
            'pending' => __('Your booking is pending confirmation.', 'wp-smartbooking'),
            'completed' => __('Your booking has been completed. Thank you!', 'wp-smartbooking'),
        );
        
        $subject = sprintf(
            __('Booking Status Updated - %s', 'wp-smartbooking'),
            $preset->name
        );
        
        $message = $status_messages[$status] ?? 'Your booking status has been updated.';
        
        $headers = array('Content-Type: text/html; charset=UTF-8');
        
        // Send email
        wp_mail($booking->customer_email, $subject, $message, $headers);
        
        // Send WhatsApp notification
        self::send_whatsapp($booking->customer_phone, $message);
        
        return true;
    }
    
    /**
     * Send WhatsApp message
     */
    public static function send_whatsapp($phone, $message) {
        if (empty($phone)) {
            return false;
        }
        
        // Remove non-numeric characters
        $phone = preg_replace('/[^0-9]/', '', $phone);
        
        // Build WhatsApp URL
        $wa_url = 'https://wa.me/' . $phone . '?text=' . urlencode($message);
        
        // You can log this URL or use it for further processing
        // This is a WhatsApp link that the admin can click to send the message
        do_action('wpsb_whatsapp_link', array(
            'phone' => $phone,
            'message' => $message,
            'url' => $wa_url
        ));
        
        return $wa_url;
    }
    
    /**
     * Send admin notification
     */
    public static function notify_admin($booking_id) {
        $booking = WPSB_DB::get_booking($booking_id);
        
        if (!$booking) {
            return false;
        }
        
        $preset = WPSB_Preset::get_preset($booking->preset_id);
        $admin_email = get_option('admin_email');
        
        $subject = sprintf(
            __('New Booking - %s', 'wp-smartbooking'),
            $preset->name
        );
        
        $message = sprintf(
            __("New booking received!\n\nCustomer: %s\nEmail: %s\nPhone: %s\nDate: %s\nTime: %s", 'wp-smartbooking'),
            $booking->customer_name,
            $booking->customer_email,
            $booking->customer_phone,
            date_i18n(get_option('date_format'), strtotime($booking->booking_date)),
            $booking->booking_time
        );
        
        $headers = array('Content-Type: text/html; charset=UTF-8');
        
        return wp_mail($admin_email, $subject, $message, $headers);
    }
}
