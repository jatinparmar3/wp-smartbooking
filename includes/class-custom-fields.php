<?php
/**
 * Custom fields management class
 */
class WPSB_Custom_Fields {
    
    /**
     * Add custom field
     */
    public static function add_field($preset_id, $field_data) {
        global $wpdb;
        
        // Generate field_name from label if not provided
        $field_name = '';
        if (isset($field_data['name']) && !empty($field_data['name'])) {
            $field_name = sanitize_title($field_data['name']);
        } elseif (isset($field_data['label'])) {
            $field_name = sanitize_title($field_data['label']);
        }
        
        $field_config = array(
            'preset_id'   => intval($preset_id),
            'field_label' => isset($field_data['label']) ? sanitize_text_field($field_data['label']) : '',
            'field_name'  => $field_name,
            'field_type'  => isset($field_data['type']) ? sanitize_text_field($field_data['type']) : 'text',
            'is_required' => isset($field_data['required']) ? intval($field_data['required']) : 0,
            'options'     => isset($field_data['options']) ? wp_json_encode($field_data['options']) : '{}',
            'field_order' => isset($field_data['order']) ? intval($field_data['order']) : 0,
        );
        
        return $wpdb->insert(
            "{$wpdb->prefix}wpsb_custom_fields",
            $field_config,
            array('%d', '%s', '%s', '%s', '%d', '%s', '%d')
        );
    }
    
    /**
     * Get fields for preset
     */
    public static function get_fields($preset_id) {
        global $wpdb;
        
        return $wpdb->get_results(
            $wpdb->prepare(
                "SELECT * FROM {$wpdb->prefix}wpsb_custom_fields WHERE preset_id = %d ORDER BY field_order ASC",
                intval($preset_id)
            )
        );
    }
    
    /**
     * Delete field
     */
    public static function delete_field($field_id) {
        global $wpdb;
        
        return $wpdb->delete(
            "{$wpdb->prefix}wpsb_custom_fields",
            array('id' => intval($field_id)),
            array('%d')
        );
    }
    
    /**
     * Delete all fields for a preset
     */
    public static function delete_fields_by_preset($preset_id) {
        global $wpdb;
        
        return $wpdb->delete(
            "{$wpdb->prefix}wpsb_custom_fields",
            array('preset_id' => intval($preset_id)),
            array('%d')
        );
    }
    
    /**
     * Update field
     */
    public static function update_field($field_id, $field_data) {
        global $wpdb;
        
        $update_data = array();
        $format = array();
        
        if (isset($field_data['label'])) {
            $update_data['field_label'] = sanitize_text_field($field_data['label']);
            $format[] = '%s';
        }
        
        if (isset($field_data['required'])) {
            $update_data['is_required'] = intval($field_data['required']);
            $format[] = '%d';
        }
        
        if (isset($field_data['options'])) {
            $update_data['options'] = wp_json_encode($field_data['options']);
            $format[] = '%s';
        }
        
        if (isset($field_data['order'])) {
            $update_data['field_order'] = intval($field_data['order']);
            $format[] = '%d';
        }
        
        if (!empty($update_data)) {
            return $wpdb->update(
                "{$wpdb->prefix}wpsb_custom_fields",
                $update_data,
                array('id' => intval($field_id)),
                $format,
                array('%d')
            );
        }
        
        return false;
    }
    
    /**
     * Render field HTML
     */
    public static function render_field($field, $value = '') {
        $field_name = 'booking_field_' . $field->id;
        $required = $field->is_required ? 'required' : '';
        $required_class = $field->is_required ? ' required' : '';
        
        $html = '<div class="wpsb-field wpsb-field-' . esc_attr($field->field_type) . $required_class . '">';
        $html .= '<label for="' . esc_attr($field_name) . '">' . esc_html($field->field_label);
        
        if ($field->is_required) {
            $html .= ' <span class="required-asterisk" style="color: #dc2626;">*</span>';
        }
        
        $html .= '</label>';
        
        switch ($field->field_type) {
            case 'text':
                $html .= '<input type="text" id="' . esc_attr($field_name) . '" name="' . esc_attr($field_name) . '" class="form-control" placeholder="' . esc_attr($field->field_label) . '" value="' . esc_attr($value) . '" ' . $required . ' />';
                break;
            
            case 'email':
                $html .= '<input type="email" id="' . esc_attr($field_name) . '" name="' . esc_attr($field_name) . '" class="form-control" placeholder="email@example.com" value="' . esc_attr($value) . '" ' . $required . ' />';
                break;
            
            case 'number':
                $html .= '<input type="number" id="' . esc_attr($field_name) . '" name="' . esc_attr($field_name) . '" class="form-control" min="0" value="' . esc_attr($value) . '" ' . $required . ' />';
                break;
            
            case 'date':
                $html .= '<input type="date" id="' . esc_attr($field_name) . '" name="' . esc_attr($field_name) . '" class="form-control" value="' . esc_attr($value) . '" ' . $required . ' />';
                break;
            
            case 'textarea':
                $html .= '<textarea id="' . esc_attr($field_name) . '" name="' . esc_attr($field_name) . '" class="form-control" rows="4" placeholder="' . esc_attr($field->field_label) . '" ' . $required . '>' . esc_textarea($value) . '</textarea>';
                break;
            
            case 'select':
                $options = json_decode($field->options, true);
                $html .= '<select id="' . esc_attr($field_name) . '" name="' . esc_attr($field_name) . '" class="form-control" ' . $required . '>';
                $html .= '<option value="">-- ' . esc_html__('Select', 'wp-smartbooking') . ' --</option>';
                
                if (is_array($options)) {
                    foreach ($options as $opt) {
                        $selected = $value === $opt ? 'selected' : '';
                        $html .= '<option value="' . esc_attr($opt) . '" ' . $selected . '>' . esc_html($opt) . '</option>';
                    }
                }
                
                $html .= '</select>';
                break;
            
            case 'checkbox':
                $html .= '<div style="display:flex;align-items:center;gap:8px;"><input type="checkbox" id="' . esc_attr($field_name) . '" name="' . esc_attr($field_name) . '" class="form-check-input" value="1" ' . checked($value, '1', false) . ' /> <span>' . esc_html($field->field_label) . '</span></div>';
                break;
                
            case 'tel':
                $html .= '<input type="tel" id="' . esc_attr($field_name) . '" name="' . esc_attr($field_name) . '" class="form-control" placeholder="+91 98765 43210" value="' . esc_attr($value) . '" ' . $required . ' />';
                break;
        }
        
        $html .= '</div>';
        
        return $html;
    }
}
