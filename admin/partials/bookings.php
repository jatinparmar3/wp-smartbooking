<?php
/**
 * Admin Bookings Page
 */

if (!defined('ABSPATH')) exit;

global $wpdb;

// Handle status update
if (isset($_GET['update_status']) && isset($_GET['booking_id']) && isset($_GET['_wpnonce'])) {
    if (wp_verify_nonce($_GET['_wpnonce'], 'wpsb_update_status')) {
        $booking_id = intval($_GET['booking_id']);
        $new_status = sanitize_text_field($_GET['update_status']);
        WPSB_Booking::update_status($booking_id, $new_status);
        wp_redirect(admin_url('admin.php?page=wp-smartbooking-bookings&status_updated=1'));
        exit;
    }
}

// Handle booking deletion
if (isset($_GET['delete_booking']) && isset($_GET['_wpnonce'])) {
    if (wp_verify_nonce($_GET['_wpnonce'], 'wpsb_delete_booking')) {
        $booking_id = intval($_GET['delete_booking']);
        WPSB_DB::delete_booking($booking_id);
        wp_redirect(admin_url('admin.php?page=wp-smartbooking-bookings&deleted=1'));
        exit;
    }
}

$presets = WPSB_Preset::get_all_presets();
$preset_id = isset($_GET['preset']) ? intval($_GET['preset']) : 0;
$date_filter = isset($_GET['date']) ? sanitize_text_field($_GET['date']) : '';
$status_filter = isset($_GET['status']) ? sanitize_text_field($_GET['status']) : '';

// Build query safely - handle no params case
$where_clauses = array('1=1');
$params = array();

if ($preset_id) {
    $where_clauses[] = 'preset_id = %d';
    $params[] = $preset_id;
}

if ($date_filter) {
    $where_clauses[] = 'booking_date = %s';
    $params[] = $date_filter;
}

if ($status_filter && in_array($status_filter, array('pending', 'confirmed', 'cancelled', 'completed'))) {
    $where_clauses[] = 'status = %s';
    $params[] = $status_filter;
}

$where_sql = implode(' AND ', $where_clauses);
$query = "SELECT * FROM {$wpdb->prefix}wpsb_bookings WHERE {$where_sql} ORDER BY booking_date DESC, booking_time DESC LIMIT 100";

// Only use prepare when we have parameters to avoid warning
if (!empty($params)) {
    $bookings = $wpdb->get_results($wpdb->prepare($query, $params));
} else {
    $bookings = $wpdb->get_results($query);
}

// Get counts for status tabs
$count_all = $wpdb->get_var("SELECT COUNT(*) FROM {$wpdb->prefix}wpsb_bookings");
$count_pending = $wpdb->get_var("SELECT COUNT(*) FROM {$wpdb->prefix}wpsb_bookings WHERE status = 'pending'");
$count_confirmed = $wpdb->get_var("SELECT COUNT(*) FROM {$wpdb->prefix}wpsb_bookings WHERE status = 'confirmed'");
$count_cancelled = $wpdb->get_var("SELECT COUNT(*) FROM {$wpdb->prefix}wpsb_bookings WHERE status = 'cancelled'");
?>

<div class="wpsb-admin-wrapper">
    <div class="wpsb-admin-header">
        <h1>📅 <?php _e('All Bookings', 'wp-smartbooking'); ?></h1>
        <p><?php _e('Manage customer bookings', 'wp-smartbooking'); ?></p>
    </div>

    <?php if (isset($_GET['status_updated'])): ?>
        <div class="wpsb-alert wpsb-alert-success">✅ <?php _e('Booking status updated successfully.', 'wp-smartbooking'); ?></div>
    <?php endif; ?>
    <?php if (isset($_GET['deleted'])): ?>
        <div class="wpsb-alert wpsb-alert-success">✅ <?php _e('Booking deleted successfully.', 'wp-smartbooking'); ?></div>
    <?php endif; ?>

    <!-- Status Tabs -->
    <div style="display: flex; gap: 8px; margin-bottom: 20px; flex-wrap: wrap;">
        <a href="<?php echo admin_url('admin.php?page=wp-smartbooking-bookings'); ?>" class="wpsb-btn <?php echo !$status_filter ? 'wpsb-btn-primary' : 'wpsb-btn-secondary'; ?>">
            📋 All (<?php echo intval($count_all); ?>)
        </a>
        <a href="<?php echo admin_url('admin.php?page=wp-smartbooking-bookings&status=pending'); ?>" class="wpsb-btn <?php echo $status_filter === 'pending' ? 'wpsb-btn-primary' : 'wpsb-btn-secondary'; ?>">
            ⏳ Pending (<?php echo intval($count_pending); ?>)
        </a>
        <a href="<?php echo admin_url('admin.php?page=wp-smartbooking-bookings&status=confirmed'); ?>" class="wpsb-btn <?php echo $status_filter === 'confirmed' ? 'wpsb-btn-primary' : 'wpsb-btn-secondary'; ?>">
            ✅ Confirmed (<?php echo intval($count_confirmed); ?>)
        </a>
        <a href="<?php echo admin_url('admin.php?page=wp-smartbooking-bookings&status=cancelled'); ?>" class="wpsb-btn <?php echo $status_filter === 'cancelled' ? 'wpsb-btn-primary' : 'wpsb-btn-secondary'; ?>">
            ❌ Cancelled (<?php echo intval($count_cancelled); ?>)
        </a>
    </div>

    <!-- Filters -->
    <div class="wpsb-card">
        <div class="wpsb-card-header">
            <h3>🔍 <?php _e('Filters', 'wp-smartbooking'); ?></h3>
        </div>
        <form method="GET" class="wpsb-filter-form">
            <input type="hidden" name="page" value="wp-smartbooking-bookings">
            <?php if ($status_filter): ?>
                <input type="hidden" name="status" value="<?php echo esc_attr($status_filter); ?>">
            <?php endif; ?>

            <div>
                <label><?php _e('Preset', 'wp-smartbooking'); ?></label>
                <select name="preset">
                    <option value=""><?php _e('All Presets', 'wp-smartbooking'); ?></option>
                    <?php foreach ($presets as $p): ?>
                        <option value="<?php echo intval($p->id); ?>" <?php selected($preset_id, $p->id); ?>>
                            <?php echo esc_html($p->icon . ' ' . $p->name); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div>
                <label><?php _e('Date', 'wp-smartbooking'); ?></label>
                <input type="date" name="date" value="<?php echo esc_attr($date_filter); ?>">
            </div>

            <div>
                <label>&nbsp;</label>
                <button type="submit" class="wpsb-btn wpsb-btn-primary" style="width: 100%;">
                    🔍 <?php _e('Filter', 'wp-smartbooking'); ?>
                </button>
            </div>
        </form>
    </div>

    <!-- Bookings Table -->
    <div class="wpsb-card">
        <div class="wpsb-card-header">
            <h2><?php _e('Bookings List', 'wp-smartbooking'); ?> (<?php echo count($bookings); ?>)</h2>
        </div>

        <?php if (empty($bookings)): ?>
            <div class="wpsb-alert wpsb-alert-info">
                ℹ️ <?php _e('No bookings found.', 'wp-smartbooking'); ?>
                <?php if ($preset_id || $date_filter || $status_filter): ?>
                    <a href="<?php echo admin_url('admin.php?page=wp-smartbooking-bookings'); ?>" style="color: inherit; font-weight: 700; margin-left: 8px;">
                        <?php _e('Clear all filters →', 'wp-smartbooking'); ?>
                    </a>
                <?php endif; ?>
            </div>
        <?php else: ?>
            <div style="overflow-x: auto;">
                <table class="wpsb-table" id="bookings-table">
                    <thead>
                        <tr>
                            <th><?php _e('ID', 'wp-smartbooking'); ?></th>
                            <th><?php _e('Customer', 'wp-smartbooking'); ?></th>
                            <th><?php _e('Email', 'wp-smartbooking'); ?></th>
                            <th><?php _e('Phone', 'wp-smartbooking'); ?></th>
                            <th><?php _e('Preset', 'wp-smartbooking'); ?></th>
                            <th><?php _e('Date & Time', 'wp-smartbooking'); ?></th>
                            <th><?php _e('Status', 'wp-smartbooking'); ?></th>
                            <th><?php _e('Actions', 'wp-smartbooking'); ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($bookings as $booking):
                            $preset = WPSB_Preset::get_preset($booking->preset_id);
                            $status_class = 'wpsb-badge-' . $booking->status;
                            ?>
                            <tr>
                                <td><strong>#<?php echo intval($booking->id); ?></strong></td>
                                <td><?php echo esc_html($booking->customer_name); ?></td>
                                <td><a href="mailto:<?php echo esc_attr($booking->customer_email); ?>"><?php echo esc_html($booking->customer_email); ?></a></td>
                                <td><?php echo esc_html($booking->customer_phone ?: '—'); ?></td>
                                <td>
                                    <?php if ($preset): ?>
                                        <?php echo $preset->icon ?: ''; ?> <?php echo esc_html($preset->name); ?>
                                    <?php else: ?>
                                        <?php _e('Unknown', 'wp-smartbooking'); ?>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <strong><?php echo date_i18n(get_option('date_format'), strtotime($booking->booking_date)); ?></strong><br>
                                    <small style="color: #64748b;"><?php echo esc_html($booking->booking_time); ?></small>
                                </td>
                                <td>
                                    <span class="wpsb-badge <?php echo esc_attr($status_class); ?>">
                                        <?php echo ucfirst(esc_html($booking->status)); ?>
                                    </span>
                                </td>
                                <td style="white-space: nowrap;">
                                    <?php if ($booking->status === 'pending'): ?>
                                        <a href="<?php echo wp_nonce_url(admin_url('admin.php?page=wp-smartbooking-bookings&booking_id=' . intval($booking->id) . '&update_status=confirmed'), 'wpsb_update_status'); ?>"
                                           class="wpsb-btn wpsb-btn-success wpsb-btn-sm" title="Confirm">✅</a>
                                        <a href="<?php echo wp_nonce_url(admin_url('admin.php?page=wp-smartbooking-bookings&booking_id=' . intval($booking->id) . '&update_status=cancelled'), 'wpsb_update_status'); ?>"
                                           class="wpsb-btn wpsb-btn-danger wpsb-btn-sm" title="Cancel" onclick="return confirm('Cancel this booking?');">❌</a>
                                    <?php elseif ($booking->status === 'confirmed'): ?>
                                        <a href="<?php echo wp_nonce_url(admin_url('admin.php?page=wp-smartbooking-bookings&booking_id=' . intval($booking->id) . '&update_status=completed'), 'wpsb_update_status'); ?>"
                                           class="wpsb-btn wpsb-btn-primary wpsb-btn-sm" title="Complete">✔️</a>
                                    <?php endif; ?>
                                    <a href="<?php echo wp_nonce_url(admin_url('admin.php?page=wp-smartbooking-bookings&delete_booking=' . intval($booking->id)), 'wpsb_delete_booking'); ?>"
                                       class="wpsb-btn wpsb-btn-danger wpsb-btn-sm" title="Delete" onclick="return confirm('Permanently delete this booking?');">🗑️</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div style="margin-top: 20px; text-align: right;">
                <button class="wpsb-btn wpsb-btn-secondary" onclick="WPSBAdmin.exportCSV('bookings-table', 'bookings')">
                    📥 <?php _e('Export CSV', 'wp-smartbooking'); ?>
                </button>
            </div>
        <?php endif; ?>
    </div>
</div>
