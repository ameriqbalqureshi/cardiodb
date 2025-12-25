# User Deletion - Proper Implementation Guide

## ⚠️ DO NOT Delete Users Directly from Database

**Never run**: `DELETE FROM users WHERE id = X;`

### Why?
Direct deletion leaves orphaned records and files:
- ❌ Profile records without users
- ❌ Role assignments pointing to deleted users
- ❌ Pivot table entries (clinics, specialties)
- ❌ Uploaded files (profile pictures, verification documents) not cleaned up
- ❌ Potential foreign key constraint violations

---

## ✅ Proper Deletion Mechanism

### 1. Database CASCADE Constraints (Already Configured)

Your migrations already have proper cascade deletes:

```php
// profiles table
$table->foreignId('user_id')->constrained()->onDelete('cascade');

// clinic_user pivot table
$table->foreignId('user_id')->constrained()->onDelete('cascade');

// specialty_user pivot table  
$table->foreignId('user_id')->constrained()->onDelete('cascade');
```

**What CASCADE does:**
When a user is deleted, database automatically deletes:
- ✅ Profile record
- ✅ clinic_user pivot records
- ✅ specialty_user pivot records
- ✅ model_has_roles records (Spatie package handles this)

### 2. File Cleanup (Model Event)

**File: `app/Models/User.php`**

Added `boot()` method with `deleting` event:

```php
protected static function boot()
{
    parent::boot();

    static::deleting(function ($user) {
        // Delete profile picture files if they exist
        if ($user->profile) {
            if ($user->profile->profile_picture) {
                \Storage::disk('public')->delete($user->profile->profile_picture);
            }
            if ($user->profile->profile_picture_thumb) {
                \Storage::disk('public')->delete($user->profile->profile_picture_thumb);
            }
            if ($user->profile->verification_evidence_path) {
                \Storage::disk('public')->delete($user->profile->verification_evidence_path);
            }
        }
    });
}
```

**What this does:**
Before user deletion, automatically:
- ✅ Deletes profile picture (original)
- ✅ Deletes profile picture thumbnail
- ✅ Deletes verification evidence files

---

## 🔧 How to Delete Users Properly

### Option 1: Admin Panel (Recommended)

1. Go to **Admin → Users**
2. Click on user to view details
3. Scroll to "Delete User" section
4. Click "Delete User Permanently"
5. Confirm the action

**Safety features:**
- Cannot delete yourself
- Cannot delete last admin
- Confirmation dialog prevents accidents
- All files automatically cleaned up

### Option 2: Artisan Tinker

```bash
php artisan tinker

# Find and delete user
$user = User::find(123);
$user->delete();  // Triggers cleanup automatically

# Or by email
$user = User::where('email', 'unwanted@example.com')->first();
$user->delete();
```

### Option 3: Controller/Code

```php
$user = User::find($userId);

// Check if it's safe to delete
if ($user->id === auth()->id()) {
    return 'Cannot delete yourself';
}

if ($user->hasRole('admin') && User::role('admin')->count() <= 1) {
    return 'Cannot delete last admin';
}

// Safe to delete (triggers all cleanup)
$user->delete();
```

---

## 🛡️ Safety Mechanisms

### Built-in Protections:

1. **Self-deletion prevention**
   - Admins cannot delete their own account
   - Prevents accidental lockout

2. **Last admin protection**
   - System requires at least one admin
   - Cannot delete if they're the last admin

3. **Confirmation required**
   - UI shows confirmation dialog
   - Warning about permanent deletion

4. **Automatic cleanup**
   - Files deleted automatically
   - Database records cascaded
   - No orphaned data

---

## 📊 What Gets Deleted?

When you delete a user using `$user->delete()`:

### Database Records (Automatic CASCADE):
- ✅ Profile record
- ✅ Role assignments (model_has_roles)
- ✅ Clinic associations (clinic_user)
- ✅ Specialty associations (specialty_user)

### Files (Model Event):
- ✅ Original profile picture
- ✅ Thumbnail profile picture
- ✅ Verification evidence documents

### What's NOT Deleted:
- ✅ Clinics themselves (only user's association)
- ✅ Specialties themselves (only user's association)
- ✅ Other users' data
- ✅ System roles/permissions

---

## 🔍 Verifying Deletion

After deleting a user, verify cleanup:

```bash
php artisan tinker

# Check user is gone
User::find(123);  // Should return null

# Check profile is gone (cascade)
Profile::where('user_id', 123)->count();  // Should be 0

# Check pivot records are gone
DB::table('clinic_user')->where('user_id', 123)->count();  // Should be 0
DB::table('specialty_user')->where('user_id', 123)->count();  // Should be 0
DB::table('model_has_roles')->where('model_id', 123)->count();  // Should be 0
```

Check files manually:
```bash
# Check storage for user's files (should not exist)
ls storage/app/public/profiles/originals/
ls storage/app/public/profiles/thumbs/
ls storage/app/public/profiles/evidence/
```

---

## 🚨 Emergency: If You Already Deleted Directly

If you already deleted users from database directly:

### Clean up orphaned profiles:
```sql
DELETE FROM profiles WHERE user_id NOT IN (SELECT id FROM users);
```

### Clean up orphaned pivot records:
```sql
DELETE FROM clinic_user WHERE user_id NOT IN (SELECT id FROM users);
DELETE FROM specialty_user WHERE user_id NOT IN (SELECT id FROM users);
DELETE FROM model_has_roles WHERE model_type = 'App\\Models\\User' 
    AND model_id NOT IN (SELECT id FROM users);
```

### Files must be cleaned manually:
- Check `storage/app/public/profiles/` folders
- Identify orphaned files (no matching user)
- Delete manually

---

## 📝 Summary

### ✅ DO:
- Use `$user->delete()` in code
- Use the admin panel delete button
- Delete via Tinker with `delete()` method
- Let Laravel handle the cleanup

### ❌ DON'T:
- Run `DELETE FROM users` SQL directly
- Manually delete from database
- Delete files manually without deleting user record
- Delete the last admin user

---

## 🔗 Related Files

- Model: `app/Models/User.php` (boot method with deleting event)
- Controller: `app/Http/Controllers/Admin/UserManagementController.php` (destroy method)
- Route: `routes/web.php` (DELETE /admin/users/{user})
- View: `resources/views/admin/users/show.blade.php` (delete button)
- Migrations: `database/migrations/*` (CASCADE constraints)
