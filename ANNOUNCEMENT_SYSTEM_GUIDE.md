# Announcement & Communication System - Implementation Guide

## Overview
The announcement system allows admins to create platform-wide announcements, send mass notifications, and send individual warnings to users.

## Database Tables

### 1. `announcements` Table
Run the SQL in `create_announcements_tables.sql` in phpMyAdmin to create:
- **id**: Primary key
- **admin_id**: Foreign key to users table (who created it)
- **title**: Announcement title
- **content**: Announcement message
- **type**: `info`, `warning`, or `alert`
- **priority**: `low`, `medium`, or `high`
- **is_active**: Boolean (1 = active, 0 = inactive)
- **expires_at**: Optional expiration date
- **created_at**: Timestamp

### 2. `announcement_views` Table
Tracks which users have viewed announcements:
- **id**: Primary key
- **announcement_id**: Foreign key to announcements
- **user_id**: Foreign key to users
- **viewed_at**: Timestamp

## Features Implemented

### Admin Dashboard (`/admin/announcements`)
1. **Create Announcements**: Form with title, content, type, priority, expiration days
2. **Manage Announcements**: View all announcements with activate/deactivate toggle
3. **Mass Notifications**: Send notification to all non-banned users at once
4. **Visual Priority Badges**: Color-coded badges for type and priority

### User Management (`/admin/members`)
1. **Send Warning Button**: New button next to each user (orange exclamation icon)
2. **Warning Modal**: Custom modal for entering warning message
3. **Announcements Navigation**: Added button to access announcement dashboard

## Model Methods (UsersModel.php)

### Announcement Methods
```php
// Create new announcement
create_announcement($data)

// Get all active, non-expired announcements
get_active_announcements()

// Get all announcements (admin view)
get_all_announcements()

// Get announcements user hasn't viewed yet
get_unviewed_announcements($user_id)

// Mark announcement as viewed by user
mark_announcement_viewed($announcement_id, $user_id)

// Update announcement
update_announcement($announcement_id, $data)

// Send notification to all non-banned users
send_mass_notification($message, $type)
```

## Controller Methods (UserController.php)

### Admin Announcement Endpoints
```php
// Display admin announcements page
admin_announcements_page() - GET /admin/announcements

// Create new announcement
admin_create_announcement() - POST /admin/announcements/create

// Toggle announcement active status
admin_toggle_announcement($id) - POST /admin/announcements/{id}/toggle

// Send mass notification
admin_send_mass_notification() - POST /admin/send-mass-notification

// Send warning to specific user
admin_send_warning($user_id) - POST /admin/users/{id}/send-warning
```

## Routes (routes.php)
```php
$router->get('/admin/announcements', 'UserController::admin_announcements_page');
$router->post('/admin/announcements/create', 'UserController::admin_create_announcement');
$router->post('/admin/announcements/{id}/toggle', 'UserController::admin_toggle_announcement');
$router->post('/admin/send-mass-notification', 'UserController::admin_send_mass_notification');
$router->post('/admin/users/{id}/send-warning', 'UserController::admin_send_warning');
```

## Usage Guide

### Creating an Announcement
1. Navigate to `/admin/announcements`
2. Fill in the form:
   - **Title**: Short announcement title
   - **Content**: Full announcement message
   - **Type**: Info (general), Warning (caution), or Alert (urgent)
   - **Priority**: Low, Medium, or High
   - **Expires In**: Number of days until expiration (optional)
3. Click "Create Announcement"

### Managing Announcements
- **Activate/Deactivate**: Click the button to toggle announcement visibility
- **View Status**: Inactive announcements are grayed out
- **Badge System**: 
  - Blue = Info | Orange = Warning | Red = Alert
  - Green = Low | Orange = Medium | Red = High Priority

### Sending Mass Notifications
1. Scroll to "Send Mass Notification" section
2. Enter the notification message
3. Select notification type (announcement, warning, info)
4. Click "Send to All Users"
5. Notification is sent to all non-banned users

### Sending Individual Warnings
1. Navigate to `/admin/members`
2. Find the user you want to warn
3. Click the orange "Warn" button (with exclamation icon)
4. Enter the warning message in the modal
5. Click "Send Warning"
6. User receives notification with type `admin_warning`

## Notification Types

### Standard Types
- `announcement`: General platform announcements
- `warning`: Caution messages
- `info`: Informational notifications

### Admin-Specific Types
- `admin_warning`: Direct warning from admin to user (appears in notifications)

## Display Logic

### Unviewed Announcements
Users see announcements they haven't viewed yet using:
```php
$unviewed = $this->UsersModel->get_unviewed_announcements($user_id);
```

This uses a LEFT JOIN to find announcements without a matching entry in `announcement_views`.

### Marking as Viewed
When user dismisses/views an announcement:
```php
$this->UsersModel->mark_announcement_viewed($announcement_id, $user_id);
```

## Admin Access
All announcement features require admin role:
```php
$this->requireAdmin(); // In each controller method
```

## Styling
- **Theme**: Matches the dark purple gradient theme
- **Color Coding**: Priority-based badges with transparency
- **Responsive**: Mobile-friendly forms and cards
- **Icons**: FontAwesome icons for visual clarity

## Testing Checklist
- [ ] Run SQL script to create tables
- [ ] Access `/admin/announcements` as admin
- [ ] Create announcement with expiration
- [ ] Toggle announcement active/inactive
- [ ] Send mass notification
- [ ] Send warning to individual user
- [ ] Verify non-admin users cannot access admin routes
- [ ] Check that banned users don't receive mass notifications
- [ ] Verify announcements expire correctly

## Future Enhancements
- Display announcements on user feed
- Dismiss button for announcements
- Announcement analytics (view counts)
- Scheduled announcements
- Rich text editor for content
- Attachment support (images/links)
- User targeting (by role, by activity level)
