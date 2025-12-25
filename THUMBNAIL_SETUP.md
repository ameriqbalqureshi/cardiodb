# Library Thumbnail Generation Setup

## Overview
The library system automatically generates thumbnails for uploaded documents to provide better visual browsing experience.

## Current Status
✅ Image thumbnail generation - **Fully functional**  
⏳ PDF thumbnail generation - **Requires additional setup**

## Installed Packages
- `intervention/image` - Image manipulation and thumbnail creation
- `spatie/pdf-to-image` (v1.2.2) - PDF to image conversion

## Image Thumbnails (Working)
For image uploads (JPG, PNG, GIF, BMP, SVG, WEBP):
- Automatically extracts and resizes to 300x400px
- Saved as optimized JPG (85% quality)
- Uses Intervention/Image library
- **No additional setup required**

## PDF Thumbnails (Requires Setup)
For PDF uploads, the system needs either:

### Option 1: Imagick Extension (Recommended)
Install the Imagick PHP extension on your server.

**For XAMPP on Windows:**
1. Download appropriate `php_imagick.dll` for your PHP version from:
   - https://mlocati.github.io/articles/php-windows-imagick.html
   - Or https://windows.php.net/downloads/pecl/releases/imagick/
   
2. Copy DLL files to `C:\xampp\php\ext\`

3. Edit `php.ini` and add:
   ```ini
   extension=imagick
   ```

4. Restart Apache

5. Verify installation:
   ```bash
   php -m | findstr imagick
   ```

**For Linux/Ubuntu:**
```bash
sudo apt-get install php-imagick
sudo systemctl restart apache2
```

**For cPanel/Shared Hosting:**
- Enable Imagick from PHP Extensions in cPanel
- Or contact hosting support to enable it

### Option 2: Ghostscript (Alternative)
If Imagick is not available, install Ghostscript:

**Windows:**
1. Download from: https://ghostscript.com/releases/gsdnld.html
2. Install and add to PATH
3. Verify: `gswin64c -version`

**Linux:**
```bash
sudo apt-get install ghostscript
```

## How It Works

### Upload Flow
1. User uploads document via [my-library/create.blade.php](resources/views/my-library/create.blade.php)
2. File saved to `library/{year}/{month}/{userId}/` directory
3. Thumbnail generation attempted:
   - **Images**: Always works (uses Intervention/Image)
   - **PDFs**: Only if Imagick extension loaded
4. Thumbnail saved to `thumbnails/{year}/{month}/{documentId}.jpg`
5. If thumbnail fails, fallback to placeholder

### Fallback System
When thumbnails cannot be generated:
- Uses ui-avatars.com service for placeholder
- Shows document extension badge (PDF, DOC, etc.)
- Different colors per file type

## Testing Thumbnail Generation

### Test Image Upload
1. Navigate to http://localhost:8000/my-library/create
2. Upload a JPG/PNG image
3. Check logs: `storage/logs/laravel.log`
4. Look for: "Image thumbnail generated successfully"

### Test PDF Upload
1. Upload a PDF document
2. Check logs for either:
   - "PDF thumbnail generated successfully" ✅
   - "Imagick extension not loaded, skipping PDF thumbnail generation" ℹ️

### Verify Thumbnail Files
Check if thumbnails are created in:
- **Public storage**: `public/library-files/thumbnails/YYYY/MM/`
- **Private storage**: `storage/app/library/thumbnails/YYYY/MM/`

Location depends on `LIBRARY_STORAGE_PATH` setting in `.env`

## Troubleshooting

### Images Not Generating Thumbnails
1. Check PHP GD extension is enabled: `php -m | findstr gd`
2. Verify write permissions on thumbnails directory
3. Check error logs: `tail storage/logs/laravel.log`

### PDFs Not Generating Thumbnails
1. Confirm Imagick is loaded:
   ```bash
   php -r "echo extension_loaded('imagick') ? 'YES' : 'NO';"
   ```
   
2. If NO, follow installation steps above

3. Check Ghostscript availability:
   ```bash
   gs -version  # Linux/Mac
   gswin64c -version  # Windows
   ```

### Permission Errors
Ensure web server has write access:
```bash
# Linux
chmod -R 775 public/library-files/thumbnails
chmod -R 775 storage/app/library/thumbnails

# Windows (run as Administrator)
icacls "public\library-files\thumbnails" /grant Users:F /T
```

## Production Deployment

### Before Deploying
- [ ] Install Imagick on production server
- [ ] Test PDF thumbnail generation with sample file
- [ ] Configure proper file permissions
- [ ] Set `LIBRARY_STORAGE_PATH=storage` for private storage
- [ ] Run `php artisan storage:link` if using storage path

### Performance Optimization
For high-volume uploads, consider:
1. Queue thumbnail generation using Laravel Jobs
2. Use dedicated thumbnail worker
3. Implement lazy loading for images

## Code References

**Main Controller**: [app/Http/Controllers/MyDocumentsController.php](app/Http/Controllers/MyDocumentsController.php)
- `generateThumbnail()` - Main entry point
- `generateImageThumbnail()` - Image processing
- `generatePdfThumbnail()` - PDF processing

**Document Model**: [app/Models/Document.php](app/Models/Document.php)
- `getThumbnailUrl()` - Returns thumbnail URL or fallback
- `getDefaultThumbnail()` - Generates placeholder URL
- `isPdf()` / `isImage()` - File type checks

**Storage Config**: [config/filesystems.php](config/filesystems.php)
- `library` disk configuration

## Environment Variables

Add to `.env`:
```env
# Storage location: 'public' or 'storage'
LIBRARY_STORAGE_PATH=public
```

## Support

For issues or questions:
1. Check Laravel logs: `storage/logs/laravel.log`
2. Verify package versions: `composer show | findstr "intervention\|spatie"`
3. Test PHP extensions: `php -m`

## Version Compatibility

- Laravel: 11.x
- PHP: 8.2+
- intervention/image: ^2.7 or ^3.0
- spatie/pdf-to-image: 1.2.2 (current), 3.x (requires Imagick)
- Imagick: Latest stable
- Ghostscript: 9.x or 10.x
