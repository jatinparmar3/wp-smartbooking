<?php
/**
 * Admin Dashboard
 */

if (!defined('ABSPATH')) exit;

$presets = WPSB_Preset::get_all_presets();
$total_bookings = 0;
$pending_bookings = 0;
$stats_by_preset = array();

foreach ($presets as $preset) {
    $stats = WPSB_Booking::get_stats($preset->id);
    $stats_by_preset[$preset->id] = $stats;
    $total_bookings += $stats['total'];
    $pending_bookings += $stats['pending'];
}

// Get today's bookings - using prepared statement
global $wpdb;
$today_date = current_time('Y-m-d');
$today_bookings = $wpdb->get_var(
    $wpdb->prepare(
        "SELECT COUNT(*) FROM {$wpdb->prefix}wpsb_bookings WHERE booking_date = %s",
        $today_date
    )
);
?>

<div class="wpsb-admin-wrapper">
    <div class="wpsb-admin-header">
        <h1>📊 <?php _e('WP SmartBooking Dashboard', 'wp-smartbooking'); ?></h1>
        <p><?php _e('Manage all your bookings and presets from here', 'wp-smartbooking'); ?></p>
    </div>

    <!-- Statistics -->
    <div class="wpsb-stats-grid">
        <div class="wpsb-stat-box">
            <p class="wpsb-stat-number"><?php echo intval($total_bookings); ?></p>
            <p class="wpsb-stat-label"><?php _e('Total Bookings', 'wp-smartbooking'); ?></p>
        </div>
        <div class="wpsb-stat-box">
            <p class="wpsb-stat-number" style="color: #d97706;"><?php echo intval($pending_bookings); ?></p>
            <p class="wpsb-stat-label"><?php _e('Pending Confirmations', 'wp-smartbooking'); ?></p>
        </div>
        <div class="wpsb-stat-box">
            <p class="wpsb-stat-number" style="color: #059669;"><?php echo intval($today_bookings); ?></p>
            <p class="wpsb-stat-label"><?php _e('Today\'s Bookings', 'wp-smartbooking'); ?></p>
        </div>
        <div class="wpsb-stat-box">
            <p class="wpsb-stat-number" style="color: #0891b2;"><?php echo count($presets); ?></p>
            <p class="wpsb-stat-label"><?php _e('Active Presets', 'wp-smartbooking'); ?></p>
        </div>
    </div>

    <!-- Presets Overview -->
    <div class="wpsb-card">
        <div class="wpsb-card-header">
            <h2>📋 <?php _e('Presets Overview', 'wp-smartbooking'); ?></h2>
        </div>

        <?php if (empty($presets)): ?>
            <div class="wpsb-alert wpsb-alert-info">
                ℹ️ <?php _e('No presets created yet.', 'wp-smartbooking'); ?>
                <a href="<?php echo admin_url('admin.php?page=wp-smartbooking-presets'); ?>" style="color: inherit; font-weight: 700; margin-left: 4px;">
                    <?php _e('Go to Presets page to create one →', 'wp-smartbooking'); ?>
                </a>
            </div>
        <?php else: ?>
            <div style="overflow-x: auto;">
                <table class="wpsb-table">
                    <thead>
                        <tr>
                            <th><?php _e('Icon', 'wp-smartbooking'); ?></th>
                            <th><?php _e('Preset Name', 'wp-smartbooking'); ?></th>
                            <th><?php _e('Shortcode', 'wp-smartbooking'); ?></th>
                            <th><?php _e('Total', 'wp-smartbooking'); ?></th>
                            <th><?php _e('Pending', 'wp-smartbooking'); ?></th>
                            <th><?php _e('Today', 'wp-smartbooking'); ?></th>
                            <th><?php _e('Actions', 'wp-smartbooking'); ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($presets as $preset): ?>
                            <tr>
                                <td style="font-size: 24px;"><?php echo isset($preset->icon) ? $preset->icon : '📅'; ?></td>
                                <td><strong><?php echo esc_html($preset->name); ?></strong></td>
                                <td>
                                    <code style="background: #f1f5f9; padding: 4px 10px; border-radius: 6px; font-size: 12px; color: #4f46e5;">
                                        [wp_smartbooking preset="<?php echo esc_attr($preset->slug); ?>"]
                                    </code>
                                </td>
                                <td><strong><?php echo intval($stats_by_preset[$preset->id]['total']); ?></strong></td>
                                <td>
                                    <span class="wpsb-badge wpsb-badge-pending">
                                        <?php echo intval($stats_by_preset[$preset->id]['pending']); ?>
                                    </span>
                                </td>
                                <td><?php echo intval($stats_by_preset[$preset->id]['today']); ?></td>
                                <td>
                                    <a href="<?php echo admin_url('admin.php?page=wp-smartbooking-bookings&preset=' . intval($preset->id)); ?>" class="wpsb-btn wpsb-btn-primary wpsb-btn-sm">
                                        📋 <?php _e('Bookings', 'wp-smartbooking'); ?>
                                    </a>
                                    <a href="<?php echo admin_url('admin.php?page=wp-smartbooking-presets&id=' . intval($preset->id)); ?>" class="wpsb-btn wpsb-btn-outline wpsb-btn-sm">
                                        ⚙️ <?php _e('Settings', 'wp-smartbooking'); ?>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>

    <!-- Quick Actions -->
    <div class="wpsb-card">
        <div class="wpsb-card-header">
            <h2>⚡ <?php _e('Quick Actions', 'wp-smartbooking'); ?></h2>
        </div>
        <div class="wpsb-quick-actions">
            <a href="<?php echo admin_url('admin.php?page=wp-smartbooking-presets'); ?>" class="wpsb-btn wpsb-btn-success">
                ➕ <?php _e('Create New Preset', 'wp-smartbooking'); ?>
            </a>
            <a href="<?php echo admin_url('admin.php?page=wp-smartbooking-bookings'); ?>" class="wpsb-btn wpsb-btn-primary">
                📋 <?php _e('View All Bookings', 'wp-smartbooking'); ?>
            </a>
            <a href="<?php echo admin_url('admin.php?page=wp-smartbooking-settings'); ?>" class="wpsb-btn wpsb-btn-secondary">
                ⚙️ <?php _e('Settings', 'wp-smartbooking'); ?>
            </a>
        </div>
    </div>

    <!-- Shortcode Info - Dynamic based on created presets -->
    <div class="wpsb-card">
        <div class="wpsb-card-header">
            <h2>💻 <?php _e('How to Use Shortcodes', 'wp-smartbooking'); ?></h2>
        </div>

        <?php if (!empty($presets)): ?>
            <p style="margin-bottom: 16px; font-size: 15px;"><?php _e('Copy any shortcode below and paste it into a page or post to display the booking form:', 'wp-smartbooking'); ?></p>

            <?php foreach ($presets as $preset): ?>
                <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 10px; background: #f8fafc; padding: 10px 16px; border-radius: 8px; border: 1px solid #e2e8f0;">
                    <span style="font-size: 22px;"><?php echo $preset->icon ?: '📅'; ?></span>
                    <strong style="min-width: 140px; font-size: 14px;"><?php echo esc_html($preset->name); ?></strong>
                    <code style="flex: 1; background: #1e293b; color: #a5f3fc; padding: 8px 14px; border-radius: 6px; font-size: 13px; font-family: Consolas, monospace;">
                        [wp_smartbooking preset="<?php echo esc_attr($preset->slug); ?>"]
                    </code>
                    <button type="button" class="wpsb-copy-shortcode" data-shortcode='[wp_smartbooking preset="<?php echo esc_attr($preset->slug); ?>"]'>
                        📋 Copy
                    </button>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p style="margin-bottom: 16px; font-size: 15px;"><?php _e('After creating a preset, available shortcodes will appear here. Example usage:', 'wp-smartbooking'); ?></p>
            <div class="wpsb-shortcode-display">
                <code>[wp_smartbooking preset="doctor"]</code><br>
                <code>[wp_smartbooking preset="salon"]</code><br>
                <code>[wp_smartbooking preset="coaching"]</code>
            </div>
        <?php endif; ?>

        <div class="wpsb-tip" style="margin-top: 20px;">
            💡 <strong><?php _e('Steps:', 'wp-smartbooking'); ?></strong>
            <?php _e('1. Create a preset → 2. Create a new Page → 3. Paste the shortcode → 4. Publish! Your booking form is live.', 'wp-smartbooking'); ?>
        </div>
    </div>
</div>
