# Storage Configuration

## Changes Made

### 1. Filesystem Configuration (config/filesystems.php)
- Changed `'public'` disk root from `storage/app/public` to `public/storage`
- Changed URL from `/storage` to `/storage`
- Files now stored directly in `public/storage` folder

### 2. Environment Configuration (.env)
- Changed `FILESYSTEM_DISK=local` to `FILESYSTEM_DISK=public`
- This ensures the public disk is used by default

### 3. Directory Structure
Created directories in `public/storage/`:
- clinics/
- clinic_photos/
- profiles/
  - originals/
  - evidence/
- posts/

### 4. Migration of Existing Files
- Existing files copied from `storage/app/public` to `public/storage`
- All uploaded images now accessible via `public/storage/` path

## How It Works

**Before:**
- Files stored in: `storage/app/public/clinics/image.jpg`
- Accessed via symlink: `public/storage -> storage/app/public`
- URL: `http://domain.com/storage/clinics/image.jpg`

**After:**
- Files stored in: `public/storage/clinics/image.jpg`
- No symlink needed (direct access)
- URL: `http://domain.com/storage/clinics/image.jpg`

## For Shared Hosting

When deploying to shared hosting:
1. Upload entire `public/storage` folder
2. No need to run `php artisan storage:link`
3. Ensure `public/storage` has write permissions (755 or 775)
4. Files are directly accessible via web browser

## Code References

All file uploads use:
```php
$request->file('picture')->store('clinics', 'public');
```

All file URLs use:
```php
Storage::url($path)
// or
Storage::disk('public')->url($path)
```

No view changes required - `Storage::url()` automatically uses the correct URL.
