# Deployment Checklist for InfinityFree/Production

## Files to Upload

1. **All application files** except:
   - `.git/` folder
   - `node_modules/` (if any)
   - Local `.htaccess` with RewriteBase

2. **Important files to check**:
   - ✅ `.htaccess` (root directory)
   - ✅ `index.php` (root directory)
   - ✅ `app/config/config.php` (auto-detects base_url now)
   - ✅ `app/config/database.php` (update with production DB credentials)

## Configuration Steps

### 1. Database Configuration
Update `app/config/database.php` with your production database:
```php
$database['main'] = array(
    'driver'    => 'mysql',
    'hostname'  => 'sql123.infinityfree.com', // Your DB host
    'port'      => '3306',
    'username'  => 'if0_12345678',           // Your DB username
    'password'  => 'your_password',          // Your DB password
    'database'  => 'if0_12345678_dbname',    // Your DB name
    'charset'   => 'utf8mb4',
    'dbprefix'  => '',
    'path'      => ''
);
```

### 2. File Permissions
Set proper permissions on InfinityFree:
- Folders: `755`
- Files: `644`
- Important writable directories:
  - `app/runtime/sessions/` → `777`
  - `public/uploads/images/` → `777`
  - `public/uploads/videos/` → `777`

### 3. .htaccess File
The `.htaccess` in root should contain:
```apache
AddDefaultCharset UTF-8
<IfModule mod_rewrite.c>
    RewriteEngine On
    
    # Remove www from URL (optional)
    RewriteCond %{HTTP_HOST} ^www\.(.*)$ [NC]
    RewriteRule ^(.*)$ http://%1/$1 [R=301,L]
    
    # Handle front controller
    RewriteCond %{REQUEST_FILENAME} !-f
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteRule ^(.*)$ index.php/$1 [QSA,L]
</IfModule>
```

### 4. Environment Setting
In `app/config/config.php`, change:
```php
$config['ENVIRONMENT'] = 'production';
```

### 5. Base URL (Now Auto-Detected)
The `base_url` is now automatically detected, but verify it's correct by visiting:
`http://yourdomain.com/` (should show login page)

## Common Issues & Solutions

### Issue: 404 after login
**Cause**: Incorrect base_url or .htaccess
**Solution**: 
- Verify `.htaccess` doesn't have `RewriteBase`
- Check that auto-detection is working
- Clear browser cache

### Issue: "pages/login view file did not exist"
**Cause**: Case-sensitive filenames on Linux servers
**Solution**: 
- Views should match exact case: `pages/Login` not `pages/login`
- Already fixed in UserController.php

### Issue: Database connection failed
**Cause**: Wrong database credentials
**Solution**: 
- Double-check credentials from InfinityFree control panel
- Test connection using phpMyAdmin

### Issue: Session not working
**Cause**: Session directory not writable
**Solution**: 
- Set `app/runtime/sessions/` to 777 permissions
- Check if sessions table exists (if using database sessions)

### Issue: File uploads not working
**Cause**: Upload directories not writable
**Solution**: 
- Set `public/uploads/images/` to 777
- Set `public/uploads/videos/` to 777

## Testing Checklist

After deployment, test these features:
- [ ] Login page loads (`/`)
- [ ] Registration works (`/auth/register`)
- [ ] Email verification works
- [ ] Login redirects to user dashboard (`/users/user-page`)
- [ ] Create post works
- [ ] Image/video uploads work
- [ ] Notifications work
- [ ] Profile update works
- [ ] Admin panel accessible (for admin users)

## InfinityFree Specific Notes

1. **File Manager**: Use FileZilla or InfinityFree's online file manager
2. **Upload Location**: Everything goes in `htdocs/` folder
3. **PHP Version**: Use PHP 8.x (check in control panel)
4. **Database**: Must be created in control panel first
5. **Email**: Use SMTP for reliable email delivery (PHPMailer configured)
6. **Cron Jobs**: Not available on free plan
7. **Error Logs**: Check via control panel → Error Logs

## Quick Debug

If something isn't working, add this temporarily to `index.php` (after line 1):
```php
<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
```

Remove it once debugging is complete!

## Support

- InfinityFree Forum: https://forum.infinityfree.com/
- LavaLust Docs: https://lavalust.netlify.app
