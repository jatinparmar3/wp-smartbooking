<div class="wpsb-booking-form-wrapper <?php echo esc_attr($custom_class); ?>">
    <div class="wpsb-form-container">
        <div class="wpsb-form-card">
            <div class="wpsb-form-header">
                <h2 class="wpsb-form-title">
                    <span class="preset-icon"><?php echo isset($preset->icon) ? $preset->icon : '📅'; ?></span>
                    <?php echo esc_html($preset->name); ?>
                </h2>
                <p class="wpsb-form-description"><?php echo esc_html($preset->description); ?></p>
            </div>

            <!-- Step Indicators -->
            <div class="wpsb-steps-bar" id="wpsb-steps-indicator">
                <div class="wpsb-step-dot active" data-step="1">
                    <span class="wpsb-step-num">1</span>
                    <span class="wpsb-step-text"><?php _e('Date', 'wp-smartbooking'); ?></span>
                </div>
                <div class="wpsb-step-line"></div>
                <div class="wpsb-step-dot" data-step="2">
                    <span class="wpsb-step-num">2</span>
                    <span class="wpsb-step-text"><?php _e('Time', 'wp-smartbooking'); ?></span>
                </div>
                <div class="wpsb-step-line"></div>
                <div class="wpsb-step-dot" data-step="3">
                    <span class="wpsb-step-num">3</span>
                    <span class="wpsb-step-text"><?php _e('Details', 'wp-smartbooking'); ?></span>
                </div>
            </div>

            <form id="wpsb-booking-form" class="wpsb-booking-form" method="POST">
                <!-- Hidden fields -->
                <input type="hidden" name="preset_id" value="<?php echo intval($preset->id); ?>">
                <input type="hidden" name="action" value="wpsb_submit_booking">
                <?php wp_nonce_field('wpsb_public_nonce'); ?>

                <!-- Step 1: Date Selection -->
                <div class="wpsb-form-step active" data-step="1" style="display: block;">
                    <div class="wpsb-step-header">
                        <h3>📅 <?php _e('Select Date', 'wp-smartbooking'); ?></h3>
                        <p class="wpsb-step-desc"><?php _e('Choose your preferred appointment date', 'wp-smartbooking'); ?></p>
                    </div>
                    <div class="wpsb-field-group">
                        <label for="booking_date" class="wpsb-label"><?php _e('Booking Date', 'wp-smartbooking'); ?> <span class="required">*</span></label>
                        <input type="date" id="booking_date" name="booking_date" class="wpsb-input" required>
                        <small class="wpsb-hint"><?php _e('Select a future date (Sundays may be unavailable)', 'wp-smartbooking'); ?></small>
                    </div>
                </div>

                <!-- Step 2: Time Selection -->
                <div class="wpsb-form-step" data-step="2" style="display: none;">
                    <div class="wpsb-step-header">
                        <h3>🕐 <?php _e('Select Time Slot', 'wp-smartbooking'); ?></h3>
                        <p class="wpsb-step-desc"><?php _e('Pick an available time slot', 'wp-smartbooking'); ?></p>
                    </div>
                    <div id="wpsb-slots-container" class="wpsb-slots-container">
                        <p class="wpsb-hint"><?php _e('Please select a date first', 'wp-smartbooking'); ?></p>
                    </div>
                </div>

                <!-- Step 3: Customer Details -->
                <div class="wpsb-form-step" data-step="3" style="display: none;">
                    <div class="wpsb-step-header">
                        <h3>👤 <?php _e('Your Details', 'wp-smartbooking'); ?></h3>
                        <p class="wpsb-step-desc"><?php _e('Fill in your contact information', 'wp-smartbooking'); ?></p>
                    </div>

                    <div class="wpsb-field-group">
                        <label for="customer_name" class="wpsb-label"><?php _e('Full Name', 'wp-smartbooking'); ?> <span class="required">*</span></label>
                        <input type="text" id="customer_name" name="customer_name" class="wpsb-input" placeholder="<?php _e('Enter your full name', 'wp-smartbooking'); ?>" required>
                    </div>

                    <div class="wpsb-field-group">
                        <label for="customer_email" class="wpsb-label"><?php _e('Email Address', 'wp-smartbooking'); ?> <span class="required">*</span></label>
                        <input type="email" id="customer_email" name="customer_email" class="wpsb-input" placeholder="<?php _e('your@email.com', 'wp-smartbooking'); ?>" required>
                    </div>

                    <div class="wpsb-field-group">
                        <label for="customer_phone" class="wpsb-label"><?php _e('Phone Number', 'wp-smartbooking'); ?></label>
                        <input type="tel" id="customer_phone" name="customer_phone" class="wpsb-input" placeholder="<?php _e('+91 98765 43210', 'wp-smartbooking'); ?>">
                    </div>

                    <!-- Custom Fields -->
                    <?php if (!empty($custom_fields)): ?>
                        <div class="wpsb-custom-fields">
                            <h4><?php _e('Additional Information', 'wp-smartbooking'); ?></h4>
                            <?php foreach ($custom_fields as $field): ?>
                                <div class="wpsb-field-group">
                                    <?php echo WPSB_Custom_Fields::render_field($field); ?>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Form Navigation -->
                <div class="wpsb-form-navigation">
                    <button type="button" id="wpsb-prev-btn" class="wpsb-nav-btn wpsb-nav-prev" style="display: none;">
                        ← <?php _e('Previous', 'wp-smartbooking'); ?>
                    </button>
                    <button type="button" id="wpsb-next-btn" class="wpsb-nav-btn wpsb-nav-next">
                        <?php _e('Next', 'wp-smartbooking'); ?> →
                    </button>
                    <button type="submit" id="wpsb-submit-btn" class="wpsb-nav-btn wpsb-nav-submit" style="display: none;">
                        <span class="btn-text"><?php _e('Confirm Booking', 'wp-smartbooking'); ?></span>
                        <span class="wpsb-spinner-small" style="display:none;"></span>
                    </button>
                </div>

                <!-- Status Messages -->
                <div id="wpsb-message" class="wpsb-alert" style="display: none;" role="alert"></div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    new WPSBBookingForm('<?php echo intval($preset->id); ?>');
});
</script>
