<?php
/**
 * Public functionality class
 */
class WPSB_Public {
    
    /**
     * Enqueue public scripts - only when shortcode is present
     */
    public function enqueue_scripts() {
        // Google Fonts
        wp_enqueue_style('google-fonts-inter', 'https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap', array(), null);
        
        // Flatpickr for date/time picker
        wp_enqueue_script('flatpickr', 'https://cdn.jsdelivr.net/npm/flatpickr', array(), '4.6.13', true);
        wp_enqueue_style('flatpickr-style', 'https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css', array(), '4.6.13');
        
        // Plugin styles
        wp_enqueue_style('wpsb-public-style', WPSB_PLUGIN_URL . 'assets/css/public-style.css', array(), WPSB_VERSION);
        
        // Plugin scripts
        wp_enqueue_script('wpsb-public-script', WPSB_PLUGIN_URL . 'assets/js/public-script.js', array('jquery', 'flatpickr'), WPSB_VERSION, true);
        
        // Get settings
        $settings = get_option('wpsb_settings', array());
        
        // Localize script
        wp_localize_script('wpsb-public-script', 'WPSB_Public', array(
            'ajax_url' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('wpsb_public_nonce'),
            'allow_sunday' => isset($settings['allow_sunday']) ? intval($settings['allow_sunday']) : 0,
            'i18n' => array(
                'select_date' => __('Select Date', 'wp-smartbooking'),
                'select_time' => __('Select Time', 'wp-smartbooking'),
                'submit' => __('Book Now', 'wp-smartbooking'),
                'loading' => __('Processing...', 'wp-smartbooking'),
                'success' => __('Booking confirmed!', 'wp-smartbooking'),
                'error' => __('Something went wrong. Please try again.', 'wp-smartbooking'),
                'Please select a date' => __('Please select a date', 'wp-smartbooking'),
                'Please select a time slot' => __('Please select a time slot', 'wp-smartbooking'),
                'Please enter your name' => __('Please enter your name', 'wp-smartbooking'),
                'Please enter a valid email' => __('Please enter a valid email', 'wp-smartbooking'),
            ),
            'date_format' => 'Y-m-d',
        ));
    }
}
