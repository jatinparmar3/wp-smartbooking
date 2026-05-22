/**
 * WP SmartBooking - Public JavaScript
 */

class WPSBBookingForm {
    constructor(presetId) {
        this.presetId = presetId;
        this.currentStep = 1;
        this.selectedDate = null;
        this.selectedTime = null;
        this.maxSteps = 3;

        this.init();
    }

    init() {
        this.form = document.getElementById('wpsb-booking-form');
        this.messageDiv = document.getElementById('wpsb-message');
        this.dateInput = document.getElementById('booking_date');
        this.nextBtn = document.getElementById('wpsb-next-btn');
        this.prevBtn = document.getElementById('wpsb-prev-btn');
        this.submitBtn = document.getElementById('wpsb-submit-btn');
        this.stepsIndicator = document.getElementById('wpsb-steps-indicator');

        if (!this.form) {
            console.error('WP SmartBooking: Form not found');
            return;
        }

        this.setupDatePicker();
        this.setupEventListeners();
        this.showStep(1);
    }

    setupDatePicker() {
        if (typeof flatpickr !== 'undefined' && this.dateInput) {
            const today = new Date();
            today.setHours(0, 0, 0, 0);

            this.datePicker = flatpickr(this.dateInput, {
                minDate: today,
                dateFormat: 'Y-m-d',
                disableMobile: true,
                disable: [
                    function(date) {
                        // Disable Sundays by default (can be overridden)
                        if (typeof WPSB_Public !== 'undefined' && WPSB_Public.allow_sunday) {
                            return false;
                        }
                        return date.getDay() === 0;
                    }
                ],
                onChange: (selectedDates) => {
                    if (selectedDates.length > 0) {
                        this.selectedDate = flatpickr.formatDate(selectedDates[0], 'Y-m-d');
                        this.loadSlots();
                    }
                }
            });
        } else {
            // Fallback: native date input
            if (this.dateInput) {
                const today = new Date().toISOString().split('T')[0];
                this.dateInput.setAttribute('min', today);
                this.dateInput.addEventListener('change', () => {
                    this.selectedDate = this.dateInput.value;
                    if (this.selectedDate) {
                        this.loadSlots();
                    }
                });
            }
        }
    }

    setupEventListeners() {
        if (this.nextBtn) {
            this.nextBtn.addEventListener('click', (e) => {
                e.preventDefault();
                this.nextStep();
            });
        }

        if (this.prevBtn) {
            this.prevBtn.addEventListener('click', (e) => {
                e.preventDefault();
                this.previousStep();
            });
        }

        if (this.form) {
            this.form.addEventListener('submit', (e) => {
                e.preventDefault();
                this.submitBooking();
            });
        }
    }

    showStep(stepNumber) {
        // Hide all steps
        document.querySelectorAll('.wpsb-form-step').forEach(step => {
            step.classList.remove('active');
            step.style.display = 'none';
        });

        // Show current step
        const currentStepEl = document.querySelector(`[data-step="${stepNumber}"]`);
        if (currentStepEl) {
            currentStepEl.style.display = 'block';
            currentStepEl.classList.add('active');
        }

        // Update step indicators
        document.querySelectorAll('.wpsb-step-dot').forEach((dot, idx) => {
            dot.classList.remove('active', 'completed');
            if (idx + 1 < stepNumber) dot.classList.add('completed');
            if (idx + 1 === stepNumber) dot.classList.add('active');
        });

        // Update button visibility
        if (this.prevBtn) this.prevBtn.style.display = stepNumber === 1 ? 'none' : 'inline-flex';
        if (this.nextBtn) this.nextBtn.style.display = stepNumber === this.maxSteps ? 'none' : 'inline-flex';
        if (this.submitBtn) this.submitBtn.style.display = stepNumber === this.maxSteps ? 'inline-flex' : 'none';

        // Smooth scroll to form
        if (this.form) {
            this.form.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }

        this.currentStep = stepNumber;
    }

    nextStep() {
        if (this.validateStep(this.currentStep)) {
            if (this.currentStep < this.maxSteps) {
                this.showStep(this.currentStep + 1);
                this.hideMessage();
            }
        }
    }

    previousStep() {
        if (this.currentStep > 1) {
            this.showStep(this.currentStep - 1);
            this.hideMessage();
        }
    }

    validateStep(stepNumber) {
        switch (stepNumber) {
            case 1:
                if (!this.dateInput.value && !this.selectedDate) {
                    this.showMessage('Please select a date', 'danger');
                    this.dateInput.focus();
                    return false;
                }
                if (!this.selectedDate) {
                    this.selectedDate = this.dateInput.value;
                }
                return true;

            case 2:
                if (!this.selectedTime) {
                    this.showMessage('Please select a time slot', 'danger');
                    return false;
                }
                return true;

            case 3:
                const nameInput = document.getElementById('customer_name');
                const emailInput = document.getElementById('customer_email');

                if (!nameInput || !nameInput.value.trim()) {
                    this.showMessage('Please enter your name', 'danger');
                    if (nameInput) nameInput.focus();
                    return false;
                }

                if (!emailInput || !emailInput.value.trim() || !this.isValidEmail(emailInput.value)) {
                    this.showMessage('Please enter a valid email address', 'danger');
                    if (emailInput) emailInput.focus();
                    return false;
                }

                // Validate required custom fields
                const requiredFields = document.querySelectorAll('.wpsb-custom-fields .wpsb-field.required input[required], .wpsb-custom-fields .wpsb-field.required select[required], .wpsb-custom-fields .wpsb-field.required textarea[required]');
                for (let field of requiredFields) {
                    if (!field.value.trim()) {
                        this.showMessage('Please fill all required fields', 'danger');
                        field.focus();
                        return false;
                    }
                }

                return true;

            default:
                return true;
        }
    }

    loadSlots() {
        const slotsContainer = document.getElementById('wpsb-slots-container');
        if (!slotsContainer) return;

        slotsContainer.innerHTML = '<div class="wpsb-loading"><div class="wpsb-spinner"></div><p>Loading available slots...</p></div>';

        const formData = new FormData();
        formData.append('action', 'wpsb_get_slots');
        formData.append('preset_id', this.presetId);
        formData.append('date', this.selectedDate);
        formData.append('_wpnonce', this.getNonce());

        fetch(WPSB_Public.ajax_url, {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    this.renderSlots(data.data.slots);
                } else {
                    slotsContainer.innerHTML = '<div class="wpsb-no-slots"><p>⚠️ ' + (data.data.message || 'No slots available') + '</p></div>';
                }
            })
            .catch(error => {
                console.error('WPSBError:', error);
                slotsContainer.innerHTML = '<div class="wpsb-no-slots"><p>⚠️ Error loading slots. Please try again.</p></div>';
            });
    }

    getNonce() {
        // Try to get nonce from hidden field first, then from localized var
        const nonceField = this.form ? this.form.querySelector('input[name="_wpnonce"]') : null;
        if (nonceField) return nonceField.value;
        return WPSB_Public.nonce || '';
    }

    renderSlots(slots) {
        const slotsContainer = document.getElementById('wpsb-slots-container');
        if (!slotsContainer) return;
        slotsContainer.innerHTML = '';

        if (!slots || slots.length === 0) {
            slotsContainer.innerHTML = '<div class="wpsb-no-slots"><p>📅 No available slots for this date. Please try another date.</p></div>';
            return;
        }

        const availableCount = slots.filter(s => s.available).length;
        const header = document.createElement('p');
        header.className = 'wpsb-slots-count';
        header.innerHTML = `<strong>${availableCount}</strong> slot${availableCount !== 1 ? 's' : ''} available`;
        slotsContainer.appendChild(header);

        const grid = document.createElement('div');
        grid.className = 'wpsb-slots-grid';

        slots.forEach(slot => {
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'wpsb-slot-btn';
            btn.textContent = slot.formatted;
            btn.disabled = !slot.available;

            if (!slot.available) {
                btn.classList.add('booked');
                btn.setAttribute('title', 'This slot is already booked');
            }

            btn.addEventListener('click', (e) => {
                e.preventDefault();
                if (slot.available) {
                    this.selectSlot(slot.time, btn);
                }
            });

            grid.appendChild(btn);
        });

        slotsContainer.appendChild(grid);
    }

    selectSlot(time, button) {
        // Remove previous selection
        document.querySelectorAll('.wpsb-slot-btn.selected').forEach(btn => {
            btn.classList.remove('selected');
        });

        // Add selection
        button.classList.add('selected');
        this.selectedTime = time;

        // Brief success message
        this.showMessage('✅ Time slot selected: ' + button.textContent, 'success', 2500);
    }

    submitBooking() {
        if (!this.validateStep(3)) return;

        // Disable button
        this.submitBtn.disabled = true;
        const spinner = this.submitBtn.querySelector('.wpsb-spinner-small');
        const btnText = this.submitBtn.querySelector('.btn-text');

        if (spinner) spinner.style.display = 'inline-block';
        if (btnText) btnText.textContent = 'Processing...';

        const formData = new FormData(this.form);
        formData.set('action', 'wpsb_submit_booking');
        formData.set('booking_date', this.selectedDate);
        formData.set('booking_time', this.selectedTime);

        // Collect custom field values into hidden fields
        document.querySelectorAll('.wpsb-custom-fields input, .wpsb-custom-fields select, .wpsb-custom-fields textarea').forEach(field => {
            if (field.name && field.name.startsWith('booking_field_')) {
                formData.set(field.name, field.value);
            }
        });

        fetch(WPSB_Public.ajax_url, {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (spinner) spinner.style.display = 'none';

                if (data.success) {
                    const bookingId = data.data.booking_id || '';
                    this.showMessage('🎉 Booking confirmed successfully!' + (bookingId ? ' (Booking #' + bookingId + ')' : '') + ' You will receive a confirmation email shortly.', 'success');

                    // Reset form
                    this.form.reset();
                    this.selectedTime = null;
                    this.selectedDate = null;

                    // Show success state
                    document.querySelectorAll('.wpsb-form-step').forEach(step => {
                        step.style.display = 'none';
                        step.classList.remove('active');
                    });

                    // Hide navigation
                    if (this.prevBtn) this.prevBtn.style.display = 'none';
                    if (this.nextBtn) this.nextBtn.style.display = 'none';
                    if (this.submitBtn) this.submitBtn.style.display = 'none';

                    // Show "Book Again" button
                    const bookAgainDiv = document.createElement('div');
                    bookAgainDiv.style.cssText = 'text-align: center; margin-top: 20px;';
                    bookAgainDiv.innerHTML = '<button type="button" class="btn btn-primary" onclick="location.reload()">📅 Book Another Appointment</button>';
                    this.messageDiv.after(bookAgainDiv);

                } else {
                    this.showMessage('❌ ' + (data.data.message || 'Something went wrong. Please try again.'), 'danger');
                }
            })
            .catch(error => {
                console.error('WPSBError:', error);
                if (spinner) spinner.style.display = 'none';
                this.showMessage('❌ Network error. Please check your connection and try again.', 'danger');
            })
            .finally(() => {
                this.submitBtn.disabled = false;
                if (btnText) btnText.textContent = 'Confirm Booking';
            });
    }

    showMessage(message, type = 'info', duration = 0) {
        if (!this.messageDiv) return;
        this.messageDiv.className = 'wpsb-alert wpsb-alert-' + type;
        this.messageDiv.innerHTML = message;
        this.messageDiv.style.display = 'block';

        if (duration > 0) {
            setTimeout(() => {
                this.hideMessage();
            }, duration);
        }
    }

    hideMessage() {
        if (this.messageDiv) {
            this.messageDiv.style.display = 'none';
        }
    }

    isValidEmail(email) {
        return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
    }
}

// Initialize form on page load (fallback, template also initializes)
document.addEventListener('DOMContentLoaded', function() {
    // Form will be initialized from the template
});