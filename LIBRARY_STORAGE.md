# Library Storage Configuration

The library system supports two storage modes for uploaded documents:

## 1. Shared Hosting Mode (cPanel without symlink)
**For shared hosting environments where symlinks are not allowed**

### Configuration:
```env
LIBRARY_STORAGE_PATH=public
```

### Storage Location:
- Files: `public/library/{year}/{month}/{userId}/`
- Thumbnails: `public/library/thumbnails/{year}/{month}/{document_id}.jpg`

### URL Access:
- Direct access via: `http://yoursite.com/library/...`

### Setup:
1. Ensure `public/library` directory exists and is writable
2. Set `LIBRARY_STORAGE_PATH=public` in `.env`
3. No symlink required

---

## 2. Standard Server Mode (with symlink support)
**For VPS, dedicated servers, or proper hosting with symlink support**

### Configuration:
```env
LIBRARY_STORAGE_PATH=storage
```
or leave empty (defaults to storage)

### Storage Location:
- Files: `storage/app/library/{year}/{month}/{userId}/`
- Thumbnails: `storage/app/library/thumbnails/{year}/{month}/{document_id}.jpg`

### URL Access:
- Access via Laravel storage routes

### Setup:
1. Run `php artisan storage:link` if needed
2. Set `LIBRARY_STORAGE_PATH=storage` in `.env` (or omit for default)

---

## Switching Between Modes

### From Storage to Public (for shared hosting):
1. Set `LIBRARY_STORAGE_PATH=public` in `.env`
2. Move existing files:
   ```bash
   mv storage/app/library/* public/library/
   ```

### From Public to Storage (upgrading server):
1. Set `LIBRARY_STORAGE_PATH=storage` in `.env`
2. Move existing files:
   ```bash
   mv public/library/* storage/app/library/
   ```

---

## Security Notes

- When using `public` mode, files are directly accessible
- Consider adding `.htaccess` rules if needed for additional protection
- The system still tracks downloads through Laravel routes
