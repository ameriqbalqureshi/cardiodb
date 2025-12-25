# Roles and Permissions System

## Overview
This application uses Spatie Laravel Permission package to manage role-based access control (RBAC).

## Roles

### 1. Admin
**Full system access** - Can manage all aspects of the application.

**Permissions:**
- Profile Management: view own profile, edit own profile, view any profile
- User Management: view users, create users, edit users, delete users, verify users, disable users
- Verification: view verifications, approve verifications, reject verifications
- Clinics: view clinics, create clinics, edit clinics, delete clinics
- Specialties: view specialties, create specialties, edit specialties, delete specialties
- Audit: view audit logs, export audit logs

### 2. Surgeon (Default Role)
**Professional users** - Can manage their own profile and patients.

**Permissions:**
- Profile: view own profile, edit own profile, view any profile
- Verification: request verification
- Directory: view clinics, view specialties
- Patients: view own patients, create patients, edit own patients, delete own patients

### 3. Auditor
**Read-only access** - Can view data for compliance and audit purposes.

**Permissions:**
- Profile: view own profile, view any profile
- Users: view users
- Verification: view verifications
- Directory: view clinics, view specialties
- Patients: view any patients
- Audit: view audit logs, export audit logs

## New User Registration

When a user registers:
1. User account is created
2. Automatically assigned **surgeon** role
3. Profile is created with basic information (name and email)
4. Must verify email before accessing dashboard
5. Can edit profile to add additional details (specialty, clinic, about, etc.)
6. Can request verification by uploading credentials

## Permission Usage in Code

### In Routes
```php
// Using role middleware
Route::middleware(['auth', 'role:admin'])->group(function () {
    // Admin routes
});

// Using permission middleware
Route::middleware(['auth', 'permission:view users'])->group(function () {
    Route::get('/admin/users', [UserManagementController::class, 'index']);
});
```

### In Controllers
```php
// Check permission
if ($request->user()->can('approve verifications')) {
    // Approve logic
}

// Check role
if ($request->user()->hasRole('admin')) {
    // Admin logic
}
```

### In Blade Templates
```blade
@can('view users')
    <a href="{{ route('admin.users.index') }}">Manage Users</a>
@endcan

@role('admin')
    <div>Admin only content</div>
@endrole
```

## Manual Role Assignment

### Via Tinker (Recommended)
```bash
php artisan tinker

# Assign role
$user = User::find(1);
$user->assignRole('admin');

# Remove role
$user->removeRole('surgeon');

# Sync roles (replaces all roles)
$user->syncRoles(['admin']);

# Check roles
$user->hasRole('admin'); // true/false
$user->getRoleNames(); // collection of role names
```

### Via Database (Not Recommended)
```sql
-- Get role IDs
SELECT id, name FROM roles;

-- Assign role to user
INSERT INTO model_has_roles (role_id, model_type, model_id)
VALUES (1, 'App\\Models\\User', 123);
```

## Seeding Permissions

Run the permission seeder to set up all permissions:
```bash
php artisan db:seed --class=PermissionSeeder
```

This will:
1. Create all permission entries
2. Assign permissions to each role according to the role definitions above

## Permission List

### Profile Permissions
- `view own profile` - View your own profile
- `edit own profile` - Edit your own profile
- `view any profile` - View other users' profiles

### User Management Permissions
- `view users` - View user list
- `create users` - Create new users
- `edit users` - Edit user details
- `delete users` - Delete users
- `verify users` - Verify surgeon profiles
- `disable users` - Enable/disable user accounts

### Verification Permissions
- `request verification` - Submit verification request
- `view verifications` - View verification requests
- `approve verifications` - Approve verification requests
- `reject verifications` - Reject verification requests

### Clinic Permissions
- `view clinics` - View clinic directory
- `create clinics` - Add new clinics
- `edit clinics` - Edit clinic details
- `delete clinics` - Remove clinics

### Specialty Permissions
- `view specialties` - View specialty list
- `create specialties` - Add new specialties
- `edit specialties` - Edit specialty details
- `delete specialties` - Remove specialties

### Patient Record Permissions (Future)
- `view own patients` - View own patient records
- `create patients` - Create new patient records
- `edit own patients` - Edit own patient records
- `delete own patients` - Delete own patient records
- `view any patients` - View all patient records (auditor)

### Audit Permissions
- `view audit logs` - View system audit logs
- `export audit logs` - Export audit data
