<?php
/**
 * Slot management class
 */
class WPSB_Slot {
    
    /**
     * Generate slots for a date
     */
    public static function generate_slots($preset_id, $date) {
        $preset = WPSB_Preset::get_preset($preset_id);
        
        if (!$preset) {
            return array();
        }
        
        // Check if holiday
        if (WPSB_DB::is_holiday($preset_id, $date)) {
            return array();
        }
        
        // Check if it's Sunday - respect settings
        $day_of_week = date('N', strtotime($date)); // 1=Monday, 7=Sunday
        $settings = get_option('wpsb_settings', array());
        $allow_sunday = isset($settings['allow_sunday']) ? intval($settings['allow_sunday']) : 0;
        
        if ($day_of_week == 7 && !$allow_sunday) {
            return array();
        }
        
        // Validate working hours
        if (empty($preset->working_hours_start) || empty($preset->working_hours_end)) {
            return array();
        }
        
        $slots = array();
        $start_time = strtotime($preset->working_hours_start);
        $end_time = strtotime($preset->working_hours_end);
        $duration = max(intval($preset->slot_duration), 5) * 60; // Min 5 mins, convert to seconds
        
        if ($start_time >= $end_time) {
            return array();
        }
        
        $break_start = !empty($preset->break_time_start) ? strtotime($preset->break_time_start) : null;
        $break_end = !empty($preset->break_time_end) ? strtotime($preset->break_time_end) : null;
        
        // Check if today - skip past times
        $is_today = ($date === current_time('Y-m-d'));
        $current_time_stamp = $is_today ? strtotime(current_time('H:i')) : 0;
        
        for ($current_time = $start_time; $current_time < $end_time; $current_time += $duration) {
            // Skip break time
            if ($break_start && $break_end && $current_time >= $break_start && $current_time < $break_end) {
                continue;
            }
            
            $slot_time = date('H:i', $current_time);
            
            // Skip past times for today
            if ($is_today && $current_time <= $current_time_stamp) {
                continue;
            }
            
            // Check if slot is available
            $is_available = WPSB_DB::check_slot_availability($preset_id, $date, $slot_time);
            
            $slots[] = array(
                'time' => $slot_time,
                'available' => $is_available,
                'formatted' => date('h:i A', $current_time)
            );
        }
        
        return $slots;
    }
    
    /**
     * Get available slots for a date range
     */
    public static function get_available_slots($preset_id, $start_date, $days = 30) {
        $available_slots = array();
        
        for ($i = 0; $i < $days; $i++) {
            $date = date('Y-m-d', strtotime($start_date . " + $i days"));
            $slots = self::generate_slots($preset_id, $date);
            
            if (!empty($slots)) {
                $available_slots[$date] = $slots;
            }
        }
        
        return $available_slots;
    }
    
    /**
     * Check slot availability
     */
    public static function is_slot_available($preset_id, $date, $time) {
        $preset = WPSB_Preset::get_preset($preset_id);
        
        if (!$preset) {
            return false;
        }
        
        // Check if holiday
        if (WPSB_DB::is_holiday($preset_id, $date)) {
            return false;
        }
        
        // Check if time is within working hours
        $slot_time_seconds = strtotime('1970-01-01 ' . $time);
        $start_seconds = strtotime('1970-01-01 ' . $preset->working_hours_start);
        $end_seconds = strtotime('1970-01-01 ' . $preset->working_hours_end);
        
        if ($slot_time_seconds < $start_seconds || $slot_time_seconds >= $end_seconds) {
            return false;
        }
        
        // Check if it's during break time
        if (!empty($preset->break_time_start) && !empty($preset->break_time_end)) {
            $break_start = strtotime('1970-01-01 ' . $preset->break_time_start);
            $break_end = strtotime('1970-01-01 ' . $preset->break_time_end);
            
            if ($slot_time_seconds >= $break_start && $slot_time_seconds < $break_end) {
                return false;
            }
        }
        
        // Check if slot is booked
        return WPSB_DB::check_slot_availability($preset_id, $date, $time);
    }
    
    /**
     * Add holiday
     */
    public static function add_holiday($preset_id, $date, $reason = '') {
        global $wpdb;
        
        return $wpdb->insert(
            "{$wpdb->prefix}wpsb_holidays",
            array(
                'preset_id' => intval($preset_id),
                'holiday_date' => sanitize_text_field($date),
                'reason' => sanitize_text_field($reason)
            ),
            array('%d', '%s', '%s')
        );
    }
    
    /**
     * Remove holiday
     */
    public static function remove_holiday($holiday_id) {
        global $wpdb;
        
        return $wpdb->delete(
            "{$wpdb->prefix}wpsb_holidays",
            array('id' => intval($holiday_id)),
            array('%d')
        );
    }
    
    /**
     * Get holidays for preset
     */
    public static function get_holidays($preset_id) {
        global $wpdb;
        
        return $wpdb->get_results(
            $wpdb->prepare(
                "SELECT * FROM {$wpdb->prefix}wpsb_holidays WHERE preset_id = %d ORDER BY holiday_date ASC",
                intval($preset_id)
            )
        );
    }
}
