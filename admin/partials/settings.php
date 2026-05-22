<?php
/**
 * Admin Settings Page
 */

if (!defined('ABSPATH')) exit;

// Handle settings save
if (isset($_POST['save_settings']) && wp_verify_nonce($_POST['_wpnonce'], 'wpsb_settings_nonce')) {
    $settings = array(
        'email_notifications' => isset($_POST['email_notifications']) ? 1 : 0,
        'whatsapp_notifications' => isset($_POST['whatsapp_notifications']) ? 1 : 0,
        'admin_email' => sanitize_email($_POST['admin_email']),
        'timezone' => sanitize_text_field($_POST['timezone']),
        'date_format' => sanitize_text_field($_POST['date_format']),
        'time_format' => sanitize_text_field($_POST['time_format']),
        'booking_auto_confirm' => isset($_POST['booking_auto_confirm']) ? 1 : 0,
        'allow_sunday' => isset($_POST['allow_sunday']) ? 1 : 0,
    );
    
    update_option('wpsb_settings', $settings);
    wp_redirect(admin_url('admin.php?page=wp-smartbooking-settings&saved=1'));
    exit;
}

$current_settings = get_option('wpsb_settings', array());
$current_settings = wp_parse_args($current_settings, array(
    'email_notifications' => 1,
    'whatsapp_notifications' => 1,
    'admin_email' => get_option('admin_email'),
    'timezone' => get_option('timezone_string'),
    'date_format' => 'd-m-Y',
    'time_format' => 'H:i',
    'booking_auto_confirm' => 0,
    'allow_sunday' => 0,
));
?>

<div class="wpsb-admin-wrapper">
    <div class="wpsb-admin-header">
        <h1>⚙️ <?php _e('Settings', 'wp-smartbooking'); ?></h1>
        <p><?php _e('Configure plugin behavior and notifications', 'wp-smartbooking'); ?></p>
    </div>

    <?php if (isset($_GET['saved'])): ?>
        <div class="wpsb-alert wpsb-alert-success">✅ <?php _e('Settings saved successfully!', 'wp-smartbooking'); ?></div>
    <?php endif; ?>

    <form method="POST" class="wpsb-settings-form">
        <?php wp_nonce_field('wpsb_settings_nonce'); ?>

        <!-- Notifications Settings -->
        <div class="wpsb-card">
            <div class="wpsb-card-header">
                <h2>🔔 <?php _e('Notifications', 'wp-smartbooking'); ?></h2>
            </div>

            <div class="wpsb-form-group">
                <label style="display: flex; align-items: center; gap: 10px; cursor: pointer;">
                    <input type="checkbox" name="email_notifications" value="1" <?php checked($current_settings['email_notifications']); ?>>
                    <span><?php _e('Enable Email Notifications', 'wp-smartbooking'); ?></span>
                </label>
                <small><?php _e('Customers will receive booking confirmation and status update emails.', 'wp-smartbooking'); ?></small>
            </div>

            <div class="wpsb-form-group">
                <label style="display: flex; align-items: center; gap: 10px; cursor: pointer;">
                    <input type="checkbox" name="whatsapp_notifications" value="1" <?php checked($current_settings['whatsapp_notifications']); ?>>
                    <span><?php _e('Enable WhatsApp Links', 'wp-smartbooking'); ?></span>
                </label>
                <small><?php _e('Provide WhatsApp links for customers to message you. (No API required - uses wa.me)', 'wp-smartbooking'); ?></small>
            </div>

            <div class="wpsb-form-group">
                <label><?php _e('Admin Email', 'wp-smartbooking'); ?></label>
                <input type="email" name="admin_email" value="<?php echo esc_attr($current_settings['admin_email']); ?>" placeholder="admin@example.com">
                <small><?php _e('New booking notifications will be sent to this email.', 'wp-smartbooking'); ?></small>
            </div>
        </div>

        <!-- Booking Behavior -->
        <div class="wpsb-card">
            <div class="wpsb-card-header">
                <h2>📋 <?php _e('Booking Behavior', 'wp-smartbooking'); ?></h2>
            </div>

            <div class="wpsb-form-group">
                <label style="display: flex; align-items: center; gap: 10px; cursor: pointer;">
                    <input type="checkbox" name="booking_auto_confirm" value="1" <?php checked($current_settings['booking_auto_confirm']); ?>>
                    <span><?php _e('Auto-confirm Bookings', 'wp-smartbooking'); ?></span>
                </label>
                <small><?php _e('Automatically set new bookings to "confirmed" status instead of "pending".', 'wp-smartbooking'); ?></small>
            </div>

            <div class="wpsb-form-group">
                <label style="display: flex; align-items: center; gap: 10px; cursor: pointer;">
                    <input type="checkbox" name="allow_sunday" value="1" <?php checked($current_settings['allow_sunday']); ?>>
                    <span><?php _e('Allow Sunday Bookings', 'wp-smartbooking'); ?></span>
                </label>
                <small><?php _e('By default Sundays are blocked. Enable this to allow bookings on Sundays.', 'wp-smartbooking'); ?></small>
            </div>
        </div>

        <!-- Date & Time Settings -->
        <div class="wpsb-card">
            <div class="wpsb-card-header">
                <h2>📅 <?php _e('Date & Time Settings', 'wp-smartbooking'); ?></h2>
            </div>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 20px;">
                <div class="wpsb-form-group">
                    <label><?php _e('Timezone', 'wp-smartbooking'); ?></label>
                    <select name="timezone">
                        <?php
                        $timezones = timezone_identifiers_list();
                        foreach ($timezones as $tz):
                            ?>
                            <option value="<?php echo esc_attr($tz); ?>" <?php selected($current_settings['timezone'], $tz); ?>>
                                <?php echo esc_html($tz); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="wpsb-form-group">
                    <label><?php _e('Date Format', 'wp-smartbooking'); ?></label>
                    <select name="date_format">
                        <option value="d-m-Y" <?php selected($current_settings['date_format'], 'd-m-Y'); ?>>DD-MM-YYYY (25-12-2024)</option>
                        <option value="m/d/Y" <?php selected($current_settings['date_format'], 'm/d/Y'); ?>>MM/DD/YYYY (12/25/2024)</option>
                        <option value="Y-m-d" <?php selected($current_settings['date_format'], 'Y-m-d'); ?>>YYYY-MM-DD (2024-12-25)</option>
                        <option value="d.m.Y" <?php selected($current_settings['date_format'], 'd.m.Y'); ?>>DD.MM.YYYY (25.12.2024)</option>
                        <option value="j F Y" <?php selected($current_settings['date_format'], 'j F Y'); ?>>25 December 2024</option>
                    </select>
                </div>

                <div class="wpsb-form-group">
                    <label><?php _e('Time Format', 'wp-smartbooking'); ?></label>
                    <select name="time_format">
                        <option value="H:i" <?php selected($current_settings['time_format'], 'H:i'); ?>>24-hour (14:30)</option>
                        <option value="h:i A" <?php selected($current_settings['time_format'], 'h:i A'); ?>>12-hour (2:30 PM)</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- System Info -->
        <div class="wpsb-card">
            <div class="wpsb-card-header">
                <h2>🔧 <?php _e('System Information', 'wp-smartbooking'); ?></h2>
            </div>

            <div class="wpsb-info-box">
                <strong><?php _e('Site URL:', 'wp-smartbooking'); ?></strong> <?php echo esc_url(home_url()); ?><br>
                <strong><?php _e('WordPress Version:', 'wp-smartbooking'); ?></strong> <?php bloginfo('version'); ?><br>
                <strong><?php _e('PHP Version:', 'wp-smartbooking'); ?></strong> <?php echo phpversion(); ?><br>
                <strong><?php _e('Plugin Version:', 'wp-smartbooking'); ?></strong> <?php echo esc_html(WPSB_VERSION); ?><br>
                <strong><?php _e('Active Presets:', 'wp-smartbooking'); ?></strong> <?php echo count(WPSB_Preset::get_all_presets()); ?>
            </div>
        </div>

        <!-- Save -->
        <div style="display: flex; gap: 12px;">
            <button type="submit" name="save_settings" class="wpsb-btn wpsb-btn-success wpsb-btn-lg">
                💾 <?php _e('Save Settings', 'wp-smartbooking'); ?>
            </button>
            <button type="reset" class="wpsb-btn wpsb-btn-secondary wpsb-btn-lg">
                ↻ <?php _e('Reset', 'wp-smartbooking'); ?>
            </button>
        </div>
    </form>

    <!-- Help & Documentation -->
    <div class="wpsb-card">
        <div class="wpsb-card-header">
            <h2>📚 <?php _e('Help & Quick Start Guide', 'wp-smartbooking'); ?></h2>
        </div>

        <div class="wpsb-help-section">
            <h3><?php _e('🚀 Getting Started', 'wp-smartbooking'); ?></h3>
            <ol>
                <li><?php _e('Go to <strong>Bookings → Presets</strong> and create your first preset (Doctor, Salon, etc.)', 'wp-smartbooking'); ?></li>
                <li><?php _e('Click <strong>Settings</strong> on the preset card to configure working hours, slot duration, and break times', 'wp-smartbooking'); ?></li>
                <li><?php _e('Create a new WordPress <strong>Page</strong> and paste the shortcode:', 'wp-smartbooking'); ?> <code>[wp_smartbooking preset="doctor"]</code></li>
                <li><?php _e('<strong>Publish</strong> the page — your booking form is now live!', 'wp-smartbooking'); ?></li>
                <li><?php _e('Manage bookings from <strong>Bookings → All Bookings</strong>', 'wp-smartbooking'); ?></li>
            </ol>

            <h3><?php _e('❓ Common Issues', 'wp-smartbooking'); ?></h3>
            <ul>
                <li><?php _e('<strong>Slots not showing?</strong> Check working hours and make sure the date is in the future and not a Sunday.', 'wp-smartbooking'); ?></li>
                <li><?php _e('<strong>Emails not sending?</strong> Make sure WordPress email is properly configured (use WP Mail SMTP plugin).', 'wp-smartbooking'); ?></li>
                <li><?php _e('<strong>Shortcode not working?</strong> Ensure the preset is created first from the Presets page.', 'wp-smartbooking'); ?></li>
            </ul>

            <h3><?php _e('✨ Features', 'wp-smartbooking'); ?></h3>
            <ul class="wpsb-feature-list">
                <li>✅ <?php _e('8 built-in preset types (Doctor, Salon, Coaching, Photography, Turf, Restaurant, Home Services, Car Service)', 'wp-smartbooking'); ?></li>
                <li>✅ <?php _e('Configurable working hours, break times, and slot durations per preset', 'wp-smartbooking'); ?></li>
                <li>✅ <?php _e('Step-by-step booking form (Date → Time → Details)', 'wp-smartbooking'); ?></li>
                <li>✅ <?php _e('Custom fields per preset type', 'wp-smartbooking'); ?></li>
                <li>✅ <?php _e('Email and WhatsApp notifications', 'wp-smartbooking'); ?></li>
                <li>✅ <?php _e('Booking status management (Pending → Confirmed → Completed)', 'wp-smartbooking'); ?></li>
                <li>✅ <?php _e('CSV export of bookings', 'wp-smartbooking'); ?></li>
                <li>✅ <?php _e('Holiday and Sunday management', 'wp-smartbooking'); ?></li>
                <li>✅ <?php _e('Double-booking prevention', 'wp-smartbooking'); ?></li>
                <li>✅ <?php _e('Mobile responsive booking form', 'wp-smartbooking'); ?></li>
            </ul>
        </div>
    </div>
</div>
