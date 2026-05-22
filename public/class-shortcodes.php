<?php
/**
 * Shortcodes class
 */
class WPSB_Shortcodes {
    
    /**
     * Register shortcodes
     */
    public function register_shortcodes() {
        add_shortcode('wp_smartbooking', array($this, 'booking_form'));
    }
    
    /**
     * Main booking form shortcode
     * Usage: [wp_smartbooking preset="doctor" class="custom-class"]
     */
    public function booking_form($atts) {
        $atts = shortcode_atts(array(
            'preset' => '',
            'class' => '',
        ), $atts, 'wp_smartbooking');
        
        $preset_slug = sanitize_text_field($atts['preset']);
        $custom_class = sanitize_text_field($atts['class']);
        
        if (empty($preset_slug)) {
            return '<p class="alert alert-danger">' . __('Please specify a preset using preset="doctor" (or other preset)', 'wp-smartbooking') . '</p>';
        }
        
        // Get preset
        $preset = WPSB_Preset::get_preset_by_slug($preset_slug);
        
        if (!$preset) {
            // Try to create the preset if it's a built-in one
            $builtin = WPSB_Preset::get_builtin_preset($preset_slug);
            
            if (!$builtin) {
                return '<p class="alert alert-danger">' . __('Invalid preset', 'wp-smartbooking') . '</p>';
            }
            
            // Create the preset
            $preset_id = WPSB_Preset::create_preset($preset_slug);
            $preset = WPSB_Preset::get_preset($preset_id);
        }
        
        // Get custom fields
        $custom_fields = WPSB_Custom_Fields::get_fields($preset->id);
        
        ob_start();
        include WPSB_PLUGIN_DIR . 'templates/booking-form.php';
        return ob_get_clean();
    }
}
