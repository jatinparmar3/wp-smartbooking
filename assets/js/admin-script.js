/**
 * WP SmartBooking - Admin JavaScript
 */

jQuery(document).ready(function($) {
    // Initialize admin functionality
    WPSBAdmin.init();
});

const WPSBAdmin = {
    init: function() {
        this.setupDataTables();
        this.setupDeleteHandlers();
        this.setupCopyShortcode();
    },

    setupDataTables: function() {
        // Simple table sorting
        const tables = document.querySelectorAll('.wpsb-table');
        tables.forEach(table => {
            const headers = table.querySelectorAll('th');
            headers.forEach((header, index) => {
                header.style.cursor = 'pointer';
                header.title = 'Click to sort';
                header.addEventListener('click', () => {
                    this.sortTable(table, index);
                });
            });
        });
    },

    sortTable: function(table, columnIndex) {
        const tbody = table.querySelector('tbody');
        if (!tbody) return;
        const rows = Array.from(tbody.querySelectorAll('tr'));
        const isAscending = table.dataset.sortAsc !== 'true';

        rows.sort((a, b) => {
            const aValue = a.cells[columnIndex] ? a.cells[columnIndex].textContent.trim() : '';
            const bValue = b.cells[columnIndex] ? b.cells[columnIndex].textContent.trim() : '';

            const aNum = parseFloat(aValue.replace('#', ''));
            const bNum = parseFloat(bValue.replace('#', ''));

            if (!isNaN(aNum) && !isNaN(bNum)) {
                return isAscending ? aNum - bNum : bNum - aNum;
            }
            return isAscending ? aValue.localeCompare(bValue) : bValue.localeCompare(aValue);
        });

        rows.forEach(row => tbody.appendChild(row));
        table.dataset.sortAsc = isAscending ? 'true' : 'false';
    },

    setupDeleteHandlers: function() {
        const deleteButtons = document.querySelectorAll('.wpsb-btn-delete');
        deleteButtons.forEach(btn => {
            btn.addEventListener('click', (e) => {
                e.preventDefault();
                if (confirm(WPSB_Admin.i18n.confirm_delete)) {
                    window.location.href = btn.href;
                }
            });
        });
    },

    setupCopyShortcode: function() {
        document.querySelectorAll('.wpsb-copy-shortcode').forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                const code = this.dataset.shortcode || this.previousElementSibling.textContent.trim();
                navigator.clipboard.writeText(code).then(() => {
                    const original = this.innerHTML;
                    this.innerHTML = '✅ Copied!';
                    setTimeout(() => { this.innerHTML = original; }, 2000);
                });
            });
        });
    },

    showModal: function(modalId) {
        const modal = document.getElementById(modalId);
        if (modal) modal.classList.add('show');
    },

    closeModal: function(modalId) {
        const modal = document.getElementById(modalId);
        if (modal) modal.classList.remove('show');
    },

    showBookingDetails: function(bookingId) {
        const modal = document.getElementById('wpsb-booking-modal');
        if (modal) {
            modal.classList.add('show');
            // Load booking details via AJAX
            jQuery.post(WPSB_Admin.ajax_url, {
                action: 'wpsb_get_booking_details',
                booking_id: bookingId,
                _wpnonce: WPSB_Admin.nonce
            }, function(response) {
                if (response.success) {
                    document.getElementById('wpsb-modal-body').innerHTML = response.data.html;
                }
            });
        } else {
            alert('Booking #' + bookingId + ' — Detailed modal view loading...');
        }
    },

    updateBookingStatus: function(bookingId, status) {
        if (!confirm('Change booking status to ' + status + '?')) return;
        jQuery.post(WPSB_Admin.ajax_url, {
            action: 'wpsb_update_status',
            booking_id: bookingId,
            status: status,
            _wpnonce: WPSB_Admin.nonce
        }, function(response) {
            if (response.success) {
                location.reload();
            } else {
                alert('Error: ' + (response.data.message || 'Failed to update'));
            }
        });
    },

    deletePreset: function(presetId) {
        if (!confirm('Are you sure you want to delete this preset? This cannot be undone.')) return;
        jQuery.post(WPSB_Admin.ajax_url, {
            action: 'wpsb_delete_preset',
            preset_id: presetId,
            _wpnonce: WPSB_Admin.nonce
        }, function(response) {
            if (response.success) {
                location.reload();
            } else {
                alert('Error: ' + (response.data.message || 'Failed to delete'));
            }
        });
    },

    exportCSV: function(tableId, filename) {
        const table = document.getElementById(tableId);
        if (!table) return;

        let csv = [];
        const rows = table.querySelectorAll('tr');

        rows.forEach(row => {
            const cols = row.querySelectorAll('td, th');
            const csvRow = [];
            cols.forEach(col => {
                csvRow.push('"' + col.textContent.trim().replace(/"/g, '""') + '"');
            });
            csv.push(csvRow.join(','));
        });

        const csvFile = new Blob([csv.join('\n')], { type: 'text/csv' });
        const downloadLink = document.createElement('a');
        downloadLink.href = URL.createObjectURL(csvFile);
        downloadLink.download = (filename || 'export') + '_' + new Date().toISOString().slice(0,10) + '.csv';
        document.body.appendChild(downloadLink);
        downloadLink.click();
        document.body.removeChild(downloadLink);
    }
};

// Close modal when clicking outside
document.addEventListener('click', function(event) {
    const modals = document.querySelectorAll('.wpsb-modal');
    modals.forEach(modal => {
        if (event.target === modal) {
            modal.classList.remove('show');
        }
    });
});