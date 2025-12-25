# Enable GD Extension in XAMPP

## Quick Setup for Image Thumbnails

The library system needs either **GD** or **Imagick** PHP extension to generate thumbnails from images.

## Steps to Enable GD in XAMPP (Windows)

### 1. Locate php.ini file
- Open XAMPP Control Panel
- Click "Config" next to Apache
- Select "PHP (php.ini)"

### 2. Find and uncomment GD extension
Search for this line:
```ini
;extension=gd
```

Remove the semicolon to uncomment it:
```ini
extension=gd
```

### 3. Save and restart Apache
- Save the php.ini file
- In XAMPP Control Panel, click "Stop" then "Start" for Apache

### 4. Verify GD is loaded
Open terminal and run:
```bash
php -m | findstr gd
```

You should see:
```
gd
```

### 5. Test in browser
Create a file `test_gd.php` in your project root:
```php
<?php
phpinfo();
```

Visit: http://localhost/test_gd.php  
Search for "gd" - you should see GD support enabled.

## Alternative: Enable in CLI php.ini

If you're using PHP from command line (artisan commands), you may need to edit a different php.ini:

1. Find CLI php.ini location:
   ```bash
   php --ini
   ```

2. Edit the file shown under "Loaded Configuration File"

3. Add/uncomment:
   ```ini
   extension=gd
   ```

4. Verify:
   ```bash
   php -m | findstr gd
   ```

## After Enabling GD

Once GD is enabled, image thumbnails will be automatically generated when users upload:
- JPG/JPEG
- PNG
- GIF
- BMP
- WEBP

The system will resize them to 300x400px thumbnails.

## For PDF Thumbnails

PDF thumbnail generation requires **Imagick** extension (more complex to install).  
See [THUMBNAIL_SETUP.md](THUMBNAIL_SETUP.md) for details.

## Troubleshooting

**"Call to undefined function imagecreatefromjpeg"**
- GD is not enabled properly
- Follow steps above and restart Apache

**Still not working after restart?**
- Make sure you edited the correct php.ini file
- Check both Apache php.ini and CLI php.ini
- Verify extension file exists: `C:\xampp\php\ext\php_gd.dll`

**"The file ... could not be opened"**
- Check file permissions on upload directory
- Ensure `public/library-files` or `storage/app/library` exists
- Give write permissions to web server user
