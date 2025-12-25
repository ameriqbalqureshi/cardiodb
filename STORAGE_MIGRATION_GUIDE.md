# File Storage Migration - Storage to Public Folder

## What Changed

### Before (Old System)
- Files stored in: `storage/app/public/`
- Accessed via: `Storage::url()` → `/storage/...`
- Required: Symbolic link from `public/storage` to `storage/app/public`
- Problem: Shared hosting often blocks symlinks

### After (New System)
- Files stored in: `public/uploads/` (directly accessible)
- Accessed via: `asset('uploads/...')` or `Storage::url()` → `/uploads/...`
- No symlink needed: Files are directly in public folder
- Works on: All shared hosting environments

## Files Modified

1. **config/filesystems.php**
   - Changed `public` disk root from `storage/app/public` to `public/uploads`
   - Changed `library` disk root from `storage/app/library` to `public/library-files`
   - URLs now point to `/uploads/` and `/library-files/`

2. **Views Updated**
   - `resources/views/welcome.blade.php` - Updated asset paths
   - `resources/views/library/show.blade.php` - Updated asset paths
   - `resources/views/library/index.blade.php` - Updated asset paths
   - Note: Views using `Storage::url()` work automatically

3. **New Directories Created**
   - `public/uploads/` - For profile pictures, clinic logos, etc.
   - `public/library-files/` - Already existed for documents

## Local Development - Already Done ✓

Your local files have been copied from `storage/app/public/` to `public/uploads/`.

## Production Deployment Steps

### Step 1: Upload New Code
Upload your updated Laravel application to production:
- Updated `config/filesystems.php`
- Updated view files
- New `public/uploads/` folder structure
- `public/migrate-files.php` helper script

### Step 2: Migrate Existing Files (If Any)

If you already have files in production's `storage/app/public/`, run the migration script:

1. Edit `public/migrate-files.php` - Change the password
2. Visit: `https://cardiodb.mikro.pk/migrate-files.php?password=your-password`
3. Script will copy all files from `storage/app/public/` to `public/uploads/`
4. **DELETE the migrate-files.php file after use!**

### Step 3: Clear Caches

Visit: `https://cardiodb.mikro.pk/clear-all.php`

Or run these commands if you have SSH:
```bash
php artisan config:clear
php artisan cache:clear
php artisan view:clear
```

### Step 4: Update .env (Optional)

Your production `.env` should have:
```env
APP_URL=https://cardiodb.mikro.pk
```

### Step 5: Test Uploads

1. Login to your site
2. Try uploading a profile picture
3. Try uploading a clinic logo
4. Try uploading a document to library
5. Verify images display correctly

## Future Uploads

All new uploads will automatically go to `public/uploads/` because:
- Controllers use `Storage::disk('public')->store(...)`
- The 'public' disk now points to `public/uploads/`
- No code changes needed for uploads!

## Folder Permissions

Ensure these folders have write permissions (755 or 775):
```
public/uploads/
public/library-files/
storage/logs/
storage/framework/
bootstrap/cache/
```

## Rollback (If Needed)

To revert to storage folder (if you get symlink working):

1. Edit `config/filesystems.php`:
```php
'public' => [
    'root' => storage_path('app/public'),
    'url' => env('APP_URL').'/storage',
],
```

2. Run: `php artisan storage:link`
3. Update views to use `asset('storage/...')` again

## Benefits

✅ Works on all shared hosting (cPanel, Plesk, DirectAdmin)
✅ No symbolic link required
✅ Files directly accessible via web
✅ Easier deployment
✅ No permission issues
✅ Faster file serving (no symlink overhead)

## Important Notes

- `public/uploads/` folder is git-ignored (has .gitignore inside)
- Old files in `storage/app/public/` are not automatically deleted
- You can manually delete them after confirming migration worked
- Library files already used `public/library-files/` so they're fine

## Verification

After deployment, check these URLs work:
- Profile picture: `https://cardiodb.mikro.pk/uploads/profiles/originals/...jpg`
- Clinic logo: `https://cardiodb.mikro.pk/uploads/clinics/...jpg`
- Document: `https://cardiodb.mikro.pk/library-files/documents/...pdf`

If images show broken:
1. Check folder permissions (755)
2. Verify files exist in `public/uploads/`
3. Check APP_URL in .env is correct
4. Clear all caches
5. Hard refresh browser (Ctrl+F5)
