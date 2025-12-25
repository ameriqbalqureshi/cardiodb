# Deployment Guide - First Admin User Setup

## 🚀 Fresh Installation Steps

When deploying a new copy of the system, follow these steps:

### 1. Configure Environment Variables

Before running migrations and seeders, add these to your `.env` file:

```env
# Admin User Configuration (Production)
ADMIN_EMAIL=admin@yourdomain.com
ADMIN_NAME=Your Name
ADMIN_PASSWORD=YourSecurePassword123!
```

**⚠️ IMPORTANT**: 
- Use a **strong password** (min 8 characters)
- Use your **real email** (for password resets)
- **Change these** from defaults before production deployment

### 2. Run Migrations

```bash
php artisan migrate
```

This creates all database tables with proper foreign key constraints.

### 3. Run Seeders

```bash
php artisan db:seed
```

**What this does:**
1. Creates clinics and specialties (lookup data)
2. Creates roles: `admin`, `surgeon`, `auditor`
3. Creates permissions and assigns them to roles
4. **Creates first admin user** using `.env` credentials
5. Creates admin profile
6. Assigns admin role to the user
7. In local/dev: Creates sample surgeon user (not in production)

**Result:**
- ✅ Admin user created automatically
- ✅ Email: From `ADMIN_EMAIL` or `admin@cardiodb.test`
- ✅ Password: From `ADMIN_PASSWORD` or `password`
- ✅ Role: `admin` (full permissions)
- ✅ Profile: Created automatically
- ✅ Email verified: Yes (verified_at set)
- ✅ Account active: Yes

### 4. Storage Link

```bash
php artisan storage:link
```

Creates symbolic link for file uploads (profile pictures, verification documents).

### 5. Login

Go to `/login` and use:
- **Email**: Your `ADMIN_EMAIL` from .env
- **Password**: Your `ADMIN_PASSWORD` from .env

---

## 🔧 Alternative: Manual Admin Creation

If you need to create an admin user **after** initial setup, or if seeders weren't run:

### Option 1: Interactive Command (Recommended)

```bash
php artisan admin:create
```

**Interactive prompts:**
```
Creating Admin User
==================

Email address: admin@yourdomain.com
Full name: John Doe
Password (min 8 characters): ********
Confirm password: ********

✓ Admin user created successfully!

┌────────┬────────────────────────┐
│ Field  │ Value                  │
├────────┼────────────────────────┤
│ Name   │ John Doe               │
│ Email  │ admin@yourdomain.com   │
│ Role   │ admin                  │
│ Status │ Active                 │
└────────┴────────────────────────┘
```

### Option 2: Non-Interactive Command

```bash
php artisan admin:create \
  --email=admin@yourdomain.com \
  --name="John Doe" \
  --password=SecurePassword123!
```

Perfect for automation scripts and deployment pipelines.

### Option 3: Tinker

```bash
php artisan tinker
```

```php
$user = User::create([
    'name' => 'Admin User',
    'email' => 'admin@yourdomain.com',
    'password' => Hash::make('your-password'),
    'is_active' => true,
    'email_verified_at' => now(),
]);

$user->assignRole('admin');

$user->profile()->create([
    'full_name' => 'Admin User',
    'email' => 'admin@yourdomain.com',
]);
```

---

## 📋 Complete Deployment Checklist

### Pre-Deployment
- [ ] Set `ADMIN_EMAIL` in `.env`
- [ ] Set `ADMIN_NAME` in `.env`
- [ ] Set `ADMIN_PASSWORD` in `.env` (strong password)
- [ ] Configure database connection in `.env`
- [ ] Configure mail settings in `.env`
- [ ] Set `APP_ENV=production`
- [ ] Set `APP_DEBUG=false`
- [ ] Generate `APP_KEY` (`php artisan key:generate`)

### Initial Setup
- [ ] `composer install --optimize-autoloader --no-dev`
- [ ] `npm install && npm run build`
- [ ] `php artisan migrate`
- [ ] `php artisan db:seed`
- [ ] `php artisan storage:link`
- [ ] `php artisan config:cache`
- [ ] `php artisan route:cache`
- [ ] `php artisan view:cache`

### Verify Admin User
- [ ] Login at `/login` with admin credentials
- [ ] Verify admin menu appears in navigation
- [ ] Can access `/admin/users`
- [ ] Can access `/admin/verifications`
- [ ] Can access `/admin/clinics`
- [ ] Can access `/admin/specialties`

### Post-Deployment
- [ ] Change admin password via profile
- [ ] Test user registration flow
- [ ] Test email verification
- [ ] Test profile creation
- [ ] Set up regular backups

---

## 🔒 Security Notes

### Production Environment

**DO NOT** use default credentials in production:
- ❌ `admin@cardiodb.test`
- ❌ `password`

**DO** use:
- ✅ Your real email address
- ✅ Strong, unique password (12+ characters)
- ✅ Environment variables (never commit to git)

### .env Example for Production

```env
APP_ENV=production
APP_DEBUG=false

# Admin User (CHANGE THESE!)
ADMIN_EMAIL=admin@yourhospital.com
ADMIN_NAME=Dr. John Smith
ADMIN_PASSWORD=RandomSecure!Password@2025

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=cardiodb_production
DB_USERNAME=cardio_user
DB_PASSWORD=your-db-password

MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=noreply@yourhospital.com
MAIL_PASSWORD=your-mail-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@yourhospital.com
MAIL_FROM_NAME="CardioDb System"
```

---

## 🆘 Troubleshooting

### "No admin user exists after seeding"

Check if seeders ran completely:
```bash
php artisan db:seed --class=RoleSeeder
php artisan db:seed --class=PermissionSeeder
php artisan db:seed --class=UsersAndProfilesSeeder
```

### "Cannot login - email not verified"

Admin is auto-verified in seeder. If manual creation, verify manually:
```bash
php artisan tinker

$user = User::where('email', 'admin@example.com')->first();
$user->email_verified_at = now();
$user->save();
```

### "Admin menu doesn't appear"

Check role assignment:
```bash
php artisan tinker

$user = User::where('email', 'admin@example.com')->first();
$user->getRoleNames(); // Should show ['admin']

// If no roles:
$user->assignRole('admin');
```

### "Forgot admin password"

Reset via artisan:
```bash
php artisan tinker

$user = User::where('email', 'admin@example.com')->first();
$user->password = Hash::make('new-password');
$user->save();
```

---

## 🔄 Re-seeding (Development Only)

To reset and start fresh (⚠️ DELETES ALL DATA):

```bash
# Fresh migrations and seed
php artisan migrate:fresh --seed

# Or step by step
php artisan migrate:fresh
php artisan db:seed
```

**WARNING**: This deletes all data. Never run in production!

---

## 📞 Quick Reference

| Task | Command |
|------|---------|
| Create admin interactively | `php artisan admin:create` |
| Create admin non-interactive | `php artisan admin:create --email=x --name=y --password=z` |
| Re-run seeders only | `php artisan db:seed` |
| Fresh install | `php artisan migrate:fresh --seed` |
| Check admin exists | `php artisan tinker` → `User::where('email', 'admin@...')->exists()` |
| Reset admin password | `php artisan tinker` → `User::find(1)->update(['password' => Hash::make('new')])` |

---

## 🎯 Summary

**Automatic (Recommended):**
1. Set `.env` variables
2. Run `php artisan migrate`
3. Run `php artisan db:seed`
4. Admin created automatically ✓

**Manual (Fallback):**
- Run `php artisan admin:create`
- Follow interactive prompts
- Admin created ✓

**Both methods:**
- Create user account
- Assign admin role
- Create profile
- Set email as verified
- Set account as active

You're ready to go! 🚀
