<?php
/**
 * Admin Presets Management
 */

if (!defined('ABSPATH')) exit;

// Handle preset creation with redirect
if (isset($_POST['create_preset']) && wp_verify_nonce($_POST['_wpnonce'], 'wpsb_presets_nonce')) {
    $preset_key = sanitize_text_field($_POST['preset_type']);
    if (!empty($preset_key)) {
        $preset_id = WPSB_Preset::create_preset($preset_key);
        if ($preset_id) {
            // Redirect to avoid resubmission and show success
            wp_redirect(admin_url('admin.php?page=wp-smartbooking-presets&created=1'));
            exit;
        }
    }
}

// Handle preset deletion
if (isset($_GET['delete_preset']) && isset($_GET['_wpnonce']) && wp_verify_nonce($_GET['_wpnonce'], 'wpsb_delete_preset')) {
    $delete_id = intval($_GET['delete_preset']);
    if ($delete_id > 0) {
        WPSB_Preset::delete_preset($delete_id);
        wp_redirect(admin_url('admin.php?page=wp-smartbooking-presets&deleted=1'));
        exit;
    }
}

// Handle preset settings update
if (isset($_POST['update_preset_settings']) && wp_verify_nonce($_POST['_wpnonce'], 'wpsb_preset_settings_nonce')) {
    $preset_id = intval($_POST['preset_id']);
    $settings = array(
        'working_hours_start' => sanitize_text_field($_POST['working_hours_start']),
        'working_hours_end'   => sanitize_text_field($_POST['working_hours_end']),
        'slot_duration'       => intval($_POST['slot_duration']),
        'max_bookings_per_slot' => intval($_POST['max_bookings_per_slot']),
        'break_time_start'    => sanitize_text_field($_POST['break_time_start']),
        'break_time_end'      => sanitize_text_field($_POST['break_time_end']),
    );
    WPSB_Preset::update_preset_settings($preset_id, $settings);
    wp_redirect(admin_url('admin.php?page=wp-smartbooking-presets&updated=1'));
    exit;
}

$presets = WPSB_Preset::get_all_presets();
$builtin_presets = WPSB_Preset::PRESETS;
$created_presets = array_map(function($p) { return $p->slug; }, $presets);

// Check if editing a specific preset
$edit_preset_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$edit_preset = null;
if ($edit_preset_id > 0) {
    $edit_preset = WPSB_Preset::get_preset($edit_preset_id);
}
?>

<div class="wpsb-admin-wrapper">
    <div class="wpsb-admin-header">
        <h1>🎯 <?php _e('Preset Management', 'wp-smartbooking'); ?></h1>
        <p><?php _e('Configure booking presets for different business types', 'wp-smartbooking'); ?></p>
    </div>

    <?php if (isset($_GET['created'])): ?>
        <div class="wpsb-alert wpsb-alert-success">✅ <?php _e('Preset created successfully! You can now use the shortcode on any page.', 'wp-smartbooking'); ?></div>
    <?php endif; ?>
    <?php if (isset($_GET['deleted'])): ?>
        <div class="wpsb-alert wpsb-alert-success">✅ <?php _e('Preset deleted successfully.', 'wp-smartbooking'); ?></div>
    <?php endif; ?>
    <?php if (isset($_GET['updated'])): ?>
        <div class="wpsb-alert wpsb-alert-success">✅ <?php _e('Preset settings updated successfully.', 'wp-smartbooking'); ?></div>
    <?php endif; ?>

    <?php if ($edit_preset): ?>
        <!-- Edit Preset Settings -->
        <div class="wpsb-card">
            <div class="wpsb-card-header">
                <h2>⚙️ <?php printf(__('Edit Preset: %s', 'wp-smartbooking'), esc_html($edit_preset->name)); ?></h2>
            </div>

            <form method="POST" class="wpsb-form">
                <?php wp_nonce_field('wpsb_preset_settings_nonce'); ?>
                <input type="hidden" name="preset_id" value="<?php echo intval($edit_preset->id); ?>">

                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 20px;">
                    <div class="wpsb-form-group">
                        <label><?php _e('Working Hours Start', 'wp-smartbooking'); ?></label>
                        <input type="time" name="working_hours_start" value="<?php echo esc_attr(substr($edit_preset->working_hours_start, 0, 5)); ?>">
                    </div>
                    <div class="wpsb-form-group">
                        <label><?php _e('Working Hours End', 'wp-smartbooking'); ?></label>
                        <input type="time" name="working_hours_end" value="<?php echo esc_attr(substr($edit_preset->working_hours_end, 0, 5)); ?>">
                    </div>
                    <div class="wpsb-form-group">
                        <label><?php _e('Slot Duration (minutes)', 'wp-smartbooking'); ?></label>
                        <input type="number" name="slot_duration" value="<?php echo intval($edit_preset->slot_duration); ?>" min="5" max="240" step="5">
                    </div>
                    <div class="wpsb-form-group">
                        <label><?php _e('Max Bookings Per Slot', 'wp-smartbooking'); ?></label>
                        <input type="number" name="max_bookings_per_slot" value="<?php echo intval($edit_preset->max_bookings_per_slot); ?>" min="1" max="100">
                    </div>
                    <div class="wpsb-form-group">
                        <label><?php _e('Break Time Start', 'wp-smartbooking'); ?></label>
                        <input type="time" name="break_time_start" value="<?php echo esc_attr($edit_preset->break_time_start ? substr($edit_preset->break_time_start, 0, 5) : ''); ?>">
                        <small><?php _e('Leave empty for no break', 'wp-smartbooking'); ?></small>
                    </div>
                    <div class="wpsb-form-group">
                        <label><?php _e('Break Time End', 'wp-smartbooking'); ?></label>
                        <input type="time" name="break_time_end" value="<?php echo esc_attr($edit_preset->break_time_end ? substr($edit_preset->break_time_end, 0, 5) : ''); ?>">
                    </div>
                </div>

                <div style="display: flex; gap: 10px; margin-top: 10px;">
                    <button type="submit" name="update_preset_settings" class="wpsb-btn wpsb-btn-success wpsb-btn-lg">
                        💾 <?php _e('Save Settings', 'wp-smartbooking'); ?>
                    </button>
                    <a href="<?php echo admin_url('admin.php?page=wp-smartbooking-presets'); ?>" class="wpsb-btn wpsb-btn-secondary wpsb-btn-lg">
                        ← <?php _e('Back to All Presets', 'wp-smartbooking'); ?>
                    </a>
                </div>
            </form>
        </div>

        <!-- Shortcode for this preset -->
        <div class="wpsb-card">
            <div class="wpsb-card-header">
                <h2>💻 <?php _e('Shortcode', 'wp-smartbooking'); ?></h2>
            </div>
            <p><?php _e('Use this shortcode to display the booking form on any page:', 'wp-smartbooking'); ?></p>
            <div class="wpsb-shortcode-box" style="max-width: 500px;">
                <code>[wp_smartbooking preset="<?php echo esc_attr($edit_preset->slug); ?>"]</code>
                <button type="button" class="wpsb-copy-shortcode" data-shortcode='[wp_smartbooking preset="<?php echo esc_attr($edit_preset->slug); ?>"]'>📋 Copy</button>
            </div>
        </div>

    <?php else: ?>

        <!-- Create Preset -->
        <div class="wpsb-card">
            <div class="wpsb-card-header">
                <h2>➕ <?php _e('Create New Preset', 'wp-smartbooking'); ?></h2>
            </div>

            <?php
            $available_presets = array_filter($builtin_presets, function($key) use ($created_presets) {
                return !in_array($key, $created_presets);
            }, ARRAY_FILTER_USE_KEY);
            ?>

            <?php if (empty($available_presets)): ?>
                <div class="wpsb-alert wpsb-alert-success">
                    ✅ <?php _e('All available preset types have been created! You are all set.', 'wp-smartbooking'); ?>
                </div>
            <?php else: ?>
                <form method="POST" class="wpsb-form">
                    <?php wp_nonce_field('wpsb_presets_nonce'); ?>

                    <div class="wpsb-form-group">
                        <label><?php _e('Select Preset Type', 'wp-smartbooking'); ?> <span class="required">*</span></label>
                        <select name="preset_type" required>
                            <option value=""><?php _e('-- Choose a preset --', 'wp-smartbooking'); ?></option>
                            <?php foreach ($available_presets as $key => $preset): ?>
                                <option value="<?php echo esc_attr($key); ?>">
                                    <?php echo esc_html($preset['icon'] . ' ' . $preset['name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <small><?php _e('Select the type of business this preset will be for.', 'wp-smartbooking'); ?></small>
                    </div>

                    <button type="submit" name="create_preset" class="wpsb-btn wpsb-btn-success wpsb-btn-lg">
                        ➕ <?php _e('Create Preset', 'wp-smartbooking'); ?>
                    </button>
                </form>
            <?php endif; ?>
        </div>

        <!-- Existing Presets -->
        <div class="wpsb-card">
            <div class="wpsb-card-header">
                <h2>📋 <?php _e('Your Presets', 'wp-smartbooking'); ?> (<?php echo count($presets); ?>)</h2>
            </div>

            <?php if (empty($presets)): ?>
                <div class="wpsb-alert wpsb-alert-info">
                    ℹ️ <?php _e('No presets created yet. Select a preset type above and click "Create Preset" to get started!', 'wp-smartbooking'); ?>
                </div>
            <?php else: ?>
                <div class="wpsb-presets-grid">
                    <?php foreach ($presets as $preset):
                        $custom_fields = WPSB_Custom_Fields::get_fields($preset->id);
                        $stats = isset($stats_by_preset[$preset->id]) ? $stats_by_preset[$preset->id] : WPSB_Booking::get_stats($preset->id);
                        ?>
                        <div class="wpsb-preset-card">
                            <div class="wpsb-preset-card-header">
                                <span class="wpsb-preset-card-icon"><?php echo $preset->icon ?: '📅'; ?></span>
                                <h3 class="wpsb-preset-card-name"><?php echo esc_html($preset->name); ?></h3>
                                <p class="wpsb-preset-card-desc"><?php echo esc_html($preset->description); ?></p>
                            </div>

                            <div class="wpsb-preset-card-body">
                                <div class="wpsb-preset-card-meta">
                                    <p><strong><?php _e('Working Hours', 'wp-smartbooking'); ?></strong>
                                        <span><?php echo esc_html(substr($preset->working_hours_start, 0, 5) . ' — ' . substr($preset->working_hours_end, 0, 5)); ?></span></p>
                                    <?php if ($preset->break_time_start): ?>
                                        <p><strong><?php _e('Break', 'wp-smartbooking'); ?></strong>
                                            <span><?php echo esc_html(substr($preset->break_time_start, 0, 5) . ' — ' . substr($preset->break_time_end, 0, 5)); ?></span></p>
                                    <?php endif; ?>
                                    <p><strong><?php _e('Slot Duration', 'wp-smartbooking'); ?></strong>
                                        <span><?php echo intval($preset->slot_duration); ?> <?php _e('min', 'wp-smartbooking'); ?></span></p>
                                    <p><strong><?php _e('Bookings', 'wp-smartbooking'); ?></strong>
                                        <span><?php echo intval($stats['total']); ?></span></p>
                                    <p><strong><?php _e('Custom Fields', 'wp-smartbooking'); ?></strong>
                                        <span><?php echo count($custom_fields); ?></span></p>
                                </div>
                            </div>

                            <div class="wpsb-preset-card-footer">
                                <a href="<?php echo admin_url('admin.php?page=wp-smartbooking-presets&id=' . intval($preset->id)); ?>" class="wpsb-btn wpsb-btn-primary wpsb-btn-sm">
                                    ⚙️ <?php _e('Settings', 'wp-smartbooking'); ?>
                                </a>
                                <a href="<?php echo admin_url('admin.php?page=wp-smartbooking-bookings&preset=' . intval($preset->id)); ?>" class="wpsb-btn wpsb-btn-outline wpsb-btn-sm">
                                    📋 <?php _e('Bookings', 'wp-smartbooking'); ?>
                                </a>
                                <a href="<?php echo wp_nonce_url(admin_url('admin.php?page=wp-smartbooking-presets&delete_preset=' . intval($preset->id)), 'wpsb_delete_preset'); ?>"
                                   class="wpsb-btn wpsb-btn-danger wpsb-btn-sm"
                                   onclick="return confirm('<?php _e('Are you sure you want to delete this preset?', 'wp-smartbooking'); ?>');">
                                    🗑️ <?php _e('Delete', 'wp-smartbooking'); ?>
                                </a>
                            </div>

                            <div class="wpsb-preset-card-shortcode">
                                <p><?php _e('Shortcode', 'wp-smartbooking'); ?></p>
                                <div class="wpsb-shortcode-box">
                                    <code>[wp_smartbooking preset="<?php echo esc_attr($preset->slug); ?>"]</code>
                                    <button type="button" class="wpsb-copy-shortcode" data-shortcode='[wp_smartbooking preset="<?php echo esc_attr($preset->slug); ?>"]'>📋 Copy</button>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- Available Preset Types -->
        <div class="wpsb-card">
            <div class="wpsb-card-header">
                <h2>💡 <?php _e('Available Preset Types', 'wp-smartbooking'); ?></h2>
            </div>

            <div class="wpsb-types-grid">
                <?php foreach ($builtin_presets as $key => $preset):
                    $is_created = in_array($key, $created_presets);
                    ?>
                    <div class="wpsb-type-card" style="<?php echo $is_created ? 'opacity: 0.6;' : ''; ?>">
                        <span class="wpsb-type-card-icon"><?php echo $preset['icon']; ?></span>
                        <h4><?php echo esc_html($preset['name']); ?></h4>
                        <p><?php echo esc_html($preset['description']); ?></p>
                        <?php if ($is_created): ?>
                            <span class="wpsb-badge wpsb-badge-completed" style="margin-top: 8px;">✅ Created</span>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

    <?php endif; ?>
</div>
