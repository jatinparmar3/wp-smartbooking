# WP SmartBooking - Universal Booking System Plugin

## 📖 Overview

**WP SmartBooking** is a flexible, powerful booking system for WordPress that works for ANY business type. Built with modularity in mind, it provides one core engine that can be configured for:

- 👨‍⚕️ **Doctors/Clinics** - Patient appointments
- 💇 **Salons/Spas** - Hair, beauty, wellness services
- 🎓 **Tutors/Coaching** - Classes and training sessions
- 📸 **Photography** - Photo shoot bookings
- ⚽ **Sports Turf/Court** - Field and court reservations
- 🍽️ **Restaurants** - Table reservations
- 🔧 **Home Services** - Plumbing, electrical, cleaning
- 🚗 **Car Service** - Vehicle maintenance bookings

---

## 🚀 Getting Started

### 1. **Activate the Plugin**
- Go to WordPress Admin > Plugins
- Find "WP SmartBooking" and click "Activate"

### 2. **Create Your First Preset**
- Go to Bookings > Presets
- Click "Create New Preset"
- Select a preset type (e.g., Doctor, Salon, etc.)
- Click "Create Preset"

### 3. **Configure Preset Settings**
- Go to Bookings > Presets > Settings for your preset
- Set working hours
- Configure slot duration (15/30/60 minutes)
- Add break times (lunch, etc.)
- Set holidays/off days

### 4. **Add Booking Form to Page**
- Create a new page (e.g., "Book Appointment")
- Add the shortcode: `[wp_smartbooking preset="doctor"]`
- Replace "doctor" with your preset name
- Publish and share with customers

### 5. **Manage Bookings**
- Go to Bookings > All Bookings
- View, filter, and manage customer bookings
- Update booking status (Pending/Confirmed/Cancelled)
- Export bookings as CSV

---

## 🎯 Core Features

### ✨ Smart Booking System
- **Date Picker**: Users select future dates
- **Dynamic Slots**: Auto-generates available time slots
- **Double-Booking Prevention**: Each slot can be booked only once
- **Real-time Updates**: AJAX-powered, no page reloads

### 🎨 Customizable Forms
- **Standard Fields**: Name, Email, Phone (always included)
- **Custom Fields**: Add preset-specific fields (symptoms for doctors, service type for salons, etc.)
- **Field Types**: Text, Email, Number, Date, Textarea, Select, Checkbox
- **Validation**: Required/Optional field configuration

### ⚙️ Admin Dashboard
- **Statistics**: Total bookings, pending confirmations, today's bookings
- **Booking List**: View, filter, and manage all bookings
- **Status Tracking**: Pending → Confirmed → Completed/Cancelled
- **CSV Export**: Download booking data

### 🔔 Notifications
- **Email**: Automated booking confirmation and status update emails
- **WhatsApp**: Links for customers to message you (wa.me - no API cost)

### 📅 Advanced Scheduling
- **Working Hours**: Define business hours per day
- **Break Times**: Set lunch breaks, prayer times, etc.
- **Holidays**: Mark holidays and closure dates
- **Slot Duration**: Customize slot length (15, 30, 60+ minutes)
- **Max Bookings**: Limit bookings per slot

---

## 📝 Shortcode Usage

### Basic Shortcode
```
[wp_smartbooking preset="doctor"]
```

### Available Presets
- `doctor` - Doctor/Clinic
- `salon` - Salon/Spa
- `coaching` - Tutor/Coaching
- `photography` - Photography
- `turf` - Sports Turf/Court
- `restaurant` - Restaurant Reservation
- `homeservice` - Home Services
- `carservice` - Car Service/Mechanic

### Advanced Options
```
[wp_smartbooking preset="salon" class="custom-class"]
```

---

## 🗂️ Database Tables Created

1. **wpsb_presets** - Preset configurations
2. **wpsb_bookings** - Customer bookings
3. **wpsb_slots** - Available time slots
4. **wpsb_custom_fields** - Preset-specific form fields
5. **wpsb_holidays** - Holidays and closed dates

---

## 🎓 Preset Configuration Guide

### 1. Doctor/Clinic Preset
- **Fields**: Patient name, Phone, Symptoms/Reason
- **Use Case**: Medical appointments, consultations
- **Typical Duration**: 15-30 minutes

### 2. Salon/Spa Preset
- **Fields**: Service type, Preferred staff, Treatment duration
- **Use Case**: Hair, massage, beauty treatments
- **Typical Duration**: 30-60 minutes

### 3. Coaching/Tutor Preset
- **Fields**: Subject, Grade level, Meeting type
- **Use Case**: Online/offline classes, tutoring
- **Typical Duration**: 30-60 minutes

### 4. Photography Preset
- **Fields**: Package type, Event date, Special requests
- **Use Case**: Photo shoots, events, portraits
- **Typical Duration**: 2-4 hours

### 5. Sports Turf/Court Preset
- **Fields**: Game type, Number of players, Equipment
- **Use Case**: Field bookings, court reservations
- **Typical Duration**: 60-120 minutes

### 6. Restaurant Preset
- **Fields**: Party size, Dietary preferences, Special requests
- **Use Case**: Table reservations
- **Typical Duration**: 90 minutes (standard)

### 7. Home Services Preset
- **Fields**: Service type, Address, Special requirements
- **Use Case**: Plumbing, electrical, cleaning
- **Typical Duration**: Variable

### 8. Car Service Preset
- **Fields**: Vehicle type, Service type, Drop-off time
- **Use Case**: Car maintenance, repairs
- **Typical Duration**: 30 minutes - 4 hours

---

## 🛠️ Customization

### Adding Custom Fields to Presets
1. Go to Bookings > Presets
2. Click Settings for your preset
3. Click "Add Custom Field"
4. Choose field type (Text, Email, Select, etc.)
5. Mark as required or optional
6. Save

### Modifying Working Hours
1. Go to Bookings > Presets > Settings
2. Update working hours start/end times
3. Add break times if needed
4. Save changes

### Managing Holidays
1. Go to Bookings > Presets > Holidays
2. Click "Add Holiday"
3. Select date and add reason
4. Save

---

## 🔐 Security & Validation

✅ **Built-in Security Features:**
- Nonce verification on all forms
- Sanitization of all user input
- Capability checks (admin-only access)
- CSRF protection
- Email validation
- Date/time validation

✅ **Double-Booking Prevention:**
- Locks slots immediately upon booking
- Real-time availability checking
- Database constraints

---

## ⚙️ Settings

### Notifications
- **Email Notifications**: Enable/disable booking confirmation emails
- **WhatsApp Links**: Enable/disable WhatsApp chat links

### Date & Time Formatting
- Multiple date format options
- 12-hour and 24-hour time formats
- Timezone configuration

---

## 📊 Admin Pages

### Dashboard
- Quick statistics
- Recent activity
- Quick actions
- Shortcode reference

### All Bookings
- Complete booking list
- Filter by preset, date, status
- Export to CSV
- View booking details

### Presets
- Create/manage presets
- Configure settings
- View preset statistics
- Copy shortcodes

### Settings
- Email notifications
- WhatsApp integration
- Date/time formats
- System information

---

## 🆘 Troubleshooting

### **Q: Slots not showing?**
- ✓ Check if date is in the future
- ✓ Verify working hours are set
- ✓ Ensure no holiday is set for that date
- ✓ Check if slots aren't already fully booked

### **Q: Emails not sending?**
- ✓ Verify WordPress email settings
- ✓ Check spam folder
- ✓ Verify customer email in booking

### **Q: Shortcode not working?**
- ✓ Make sure preset name is correct
- ✓ Verify preset is created and active
- ✓ Check for typos in shortcode

### **Q: Custom fields not showing?**
- ✓ Verify they're added to the preset
- ✓ Check they're not hidden in settings
- ✓ Clear browser cache

---

## 🎯 Best Practices

1. **Test Before Publishing**
   - Create test bookings to verify everything works
   - Test on mobile devices
   - Test email notifications

2. **Set Realistic Hours**
   - Account for admin work time
   - Set appropriate break times
   - Consider buffer time between appointments

3. **Regular Maintenance**
   - Check bookings daily
   - Update holidays in advance
   - Export bookings periodically for backup

4. **Customer Communication**
   - Provide clear instructions on booking page
   - Set expectations for confirmation time
   - Include WhatsApp number in booking confirmation

---

## 📱 Frontend Features

✨ **User Experience:**
- Responsive design (mobile, tablet, desktop)
- Clean, modern interface
- Step-by-step booking flow
- Real-time slot availability
- Clear error messages
- Booking confirmation

✨ **Accessibility:**
- WCAG 2.1 compliant
- Keyboard navigation
- Screen reader friendly
- High contrast support

---

## 🔄 Workflow

```
Customer arrives at booking page
    ↓
Selects date
    ↓
System loads available slots
    ↓
Customer selects time
    ↓
Customer fills form (name, email, phone + custom fields)
    ↓
Customer confirms booking
    ↓
System checks availability (double-booking prevention)
    ↓
Booking saved to database
    ↓
Confirmation email sent
    ↓
WhatsApp link generated (optional)
    ↓
Admin notified of new booking
    ↓
Admin confirms or updates status
    ↓
Customer gets status update notification
```

---

## 📊 Use Case Examples

### Doctor's Clinic
```
[wp_smartbooking preset="doctor"]
- 15-minute consultation slots
- Break 1-2 PM (lunch)
- Closed Sundays
- Fields: Patient name, Symptoms, Phone
```

### Hair Salon
```
[wp_smartbooking preset="salon"]
- 30-minute haircut slots
- Staff selection (multiple staff)
- Closed Mondays
- Fields: Service type, Preferred staff
```

### Sports Turf
```
[wp_smartbooking preset="turf"]
- 60-minute field slots
- Evening hours (4 PM - 10 PM)
- Fields: Game type, Number of players
```

---

## 🚀 Future Enhancements

The plugin is built for growth:
- Payment integration (Razorpay, PayPal, Stripe)
- Google Calendar sync
- SMS notifications
- Multi-location support
- Staff management panel
- Advanced analytics
- Automated reminders (email/SMS)
- Recurring bookings
- Package/bundle support

---

## 📝 License

GPL v2 or later

---

## 👨‍💻 Support & Documentation

For issues, feature requests, or support, contact the author:
- **Author**: Jatin Parmar
- **Email**: support@smartbooking.local

---

## 💡 Tips & Tricks

1. **SEO-Friendly**: Add meta descriptions to booking pages
2. **Mobile-First**: Test booking form on mobile before publishing
3. **Time Zones**: Set timezone in settings for accurate times
4. **Backup**: Regularly export bookings as CSV
5. **Testing**: Use test preset before going live
6. **Performance**: Clear old cancelled bookings quarterly

---

**Start building your booking system today! 🚀**

Version 1.0.0 | Author: Jatin Parmar | License: GPL v2+
