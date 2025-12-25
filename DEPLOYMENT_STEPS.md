# Deployment Guide for Shared Hosting

## Step 0: Build Assets for Production

Before uploading, build your frontend assets:

```bash
# Install dependencies (if not already done)
npm install

# Build for production (creates optimized files in public/build/)
npm run build
```

This compiles Tailwind CSS and JavaScript for production. The `public/build/` folder will be created with optimized assets.

## Step 1: Prepare Your Production Database

1. **Create Database on Hosting Control Panel (cPanel/Plesk)**
   - Database name: e.g., `username_cardiodb`
   - Database user: e.g., `username_cardio`
   - Password: Generate strong password
   - Grant all privileges to the user

## Step 2: Upload Files to Production

Upload all files **EXCEPT**:
- ❌ `node_modules/` (don't upload - too large and unnecessary)
- ❌ `.env` file (create new one on server)
- ❌ `vendor/` (if your hosting runs composer, otherwise upload it)

Make sure to upload:
- ✅ `public/build/` folder (your compiled assets)
- ✅ All other Laravel files
- ✅ `.htaccess` in public directory

## Step 3: Configure .env File on Production

Create/edit `.env` file on server:

```env
APP_NAME="CardioDb"
APP_ENV=production
APP_KEY=    # Will generate later
APP_DEBUG=false
APP_URL=https://yourdomain.com
ASSET_URL=https://yourdomain.com

DB_CONNECTION=mysql
DB_HOST=localhost  # or your hosting's database host
DB_PORT=3306
DB_DATABASE=username_cardiodb
DB_USERNAME=username_cardio
DB_PASSWORD=your_database_password

# Important for production assets
VITE_APP_NAME="${APP_NAME}"

# Other settings...
```

## Step 4: Run Migrations (Choose ONE method)

### Method A: Web-Based Migration Runner (Recommended for Shared Hosting)

1. **Create temporary migration route** - Add to `routes/web.php`:

```php
// TEMPORARY ROUTE - Remove after deployment!
Route::get('/run-migrations-secret-12345', function () {
    // Security check
    if (config('app.env') !== 'production' || !request()->hasValidSignature()) {
        abort(403);
    }
    
    try {
        Artisan::call('migrate', ['--force' => true]);
        $output = Artisan::output();
        
        return response()->json([
            'success' => true,
            'output' => $output
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'error' => $e->getMessage()
        ], 500);
    }
});
```

2. **Visit the URL** (replace with your domain):
   ```
   https://yourdomain.com/run-migrations-secret-12345
   ```

3. **IMPORTANT: Remove this route immediately after successful migration!**

### Method B: Create Migration Script (More Secure)

Create `public/migrate.php`:

```php
<?php
// Add strong authentication
define('MIGRATION_PASSWORD', 'your-super-secret-password-here');

if (!isset($_GET['password']) || $_GET['password'] !== MIGRATION_PASSWORD) {
    die('Unauthorized');
}

require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

try {
    Artisan::call('migrate', ['--force' => true]);
    echo "<pre>";
    echo Artisan::output();
    echo "</pre>";
    echo "<br><strong>Migration completed successfully!</strong>";
    echo "<br><br><strong style='color: red;'>DELETE THIS FILE NOW!</strong>";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
```

Visit: `https://yourdomain.com/migrate.php?password=your-super-secret-password-here`

**DELETE THE FILE AFTER USE!**

### Method C: Export SQL from Local and Import to Production

1. **Export from local database:**
   ```bash
   php artisan migrate:fresh --seed  # Run locally first
   # Then export via phpMyAdmin or command:
   mysqldump -u root cardiodb > cardiodb_export.sql
   ```

2. **Import to production:**
   - Use phpMyAdmin on your hosting
   - Or upload SQL file and import via cPanel

## Step 4: Generate Application Key

Create `public/generate-key.php`:

```php
<?php
require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

Artisan::call('key:generate', ['--force' => true]);
echo "Application key generated successfully!<br>";
echo "Check your .env file for the new APP_KEY<br>";
echo "<strong style='color: red;'>DELETE THIS FILE NOW!</strong>";
```

Visit: `https://yourdomain.com/generate-key.php`
**DELETE THE FILE AFTER USE!**

## Step 5: Run Seeders (If needed)

Similar to migrations, create `public/seed.php`:

```php
<?php
define('SEED_PASSWORD', 'your-super-secret-seed-password');

if (!isset($_GET['password']) || $_GET['password'] !== SEED_PASSWORD) {
    die('Unauthorized');
}

require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

try {
    Artisan::call('db:seed', ['--force' => true]);
    echo "<pre>";
    echo Artisan::output();
    echo "</pre>";
    echo "<strong>Seeding completed!</strong><br>";
    echo "<strong style='color: red;'>DELETE THIS FILE NOW!</strong>";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
```

## Step 6: Create Admin User

Create `public/create-admin.php`:

```php
<?php
define('ADMIN_PASSWORD', 'your-super-secret-admin-password');

if (!isset($_GET['password']) || $_GET['password'] !== ADMIN_PASSWORD) {
    die('Unauthorized');
}

require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

try {
    $user = \App\Models\User::create([
        'name' => 'Admin User',
        'email' => 'admin@yourdomain.com',
        'password' => bcrypt('your-admin-password'),
        'is_admin' => true,
        'is_active' => true,
    ]);
    
    // Assign admin role
    $user->assignRole('admin');
    
    echo "Admin user created successfully!<br>";
    echo "Email: admin@yourdomain.com<br>";
    echo "Password: your-admin-password<br>";
    echo "<strong style='color: red;'>DELETE THIS FILE NOW!</strong>";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
```

## Step 7: File Permissions

Set proper permissions on your hosting:
```
storage/ - 755 or 775
storage/logs/ - 755 or 775
storage/framework/ - 755 or 775
storage/app/ - 755 or 775
bootstrap/cache/ - 755 or 775
```

## Step 8: Configure .htaccess

Ensure your `.htaccess` in `public/` directory exists:

```apache
<IfModule mod_rewrite.c>
    <IfModule mod_negotiation.c>
        Options -MultiViews -Indexes
    </IfModule>

    RewriteEngine On

    # Handle Authorization Header
    RewriteCond %{HTTP:Authorization} .
    RewriteRule .* - [E=HTTP_AUTHORIZATION:%{HTTP:Authorization}]

    # Redirect Trailing Slashes If Not A Folder...
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteCond %{REQUEST_URI} (.+)/$
    RewriteRule ^ %1 [L,R=301]

    # Send Requests To Front Controller...
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteCond %{REQUEST_FILENAME} !-f
    RewriteRule ^ index.php [L]
</IfModule>
```

## Step 9: Clear Caches via Web

Create `public/clear-cache.php`:

```php
<?php
require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

try {
    Artisan::call('config:clear');
    Artisan::call('cache:clear');
    Artisan::call('route:clear');
    Artisan::call('view:clear');
    
    echo "All caches cleared!<br>";
    echo "<strong>You can keep this file for maintenance purposes.</strong>";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
```

## Step 10: Security Checklist

- [ ] Remove all temporary migration/seed files
- [ ] Set `APP_DEBUG=false` in `.env`
- [ ] Set `APP_ENV=production` in `.env`
- [ ] Ensure `.env` file is not publicly accessible
- [ ] Verify storage folders have proper permissions
- [ ] Configure SSL certificate (HTTPS)
- [ ] Test all functionality

## Alternative: If Your Host Has SSH Access

If you discover SSH access is available:

```bash
cd /path/to/your/project
composer install --optimize-autoloader --no-dev
php artisan key:generate
php artisan migrate --force
php artisan db:seed --force
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

## Troubleshooting

**Issue**: "Base table or view not found"
- **Solution**: Migrations haven't run. Use one of the migration methods above.

**Issue**: "No application encryption key"
- **Solution**: Run the key generation script.

**Issue**: "500 Internal Server Error"
- **Solution**: Check `storage/logs/laravel.log` or enable `APP_DEBUG=true` temporarily.

**Issue**: "Permission denied" errors
- **Solution**: Adjust folder permissions for storage/ and bootstrap/cache/.

## Contact Support

If your hosting provider blocks all these methods, contact their support and ask:
1. How to run Laravel artisan commands
2. If they provide SSH access
3. If they have a Laravel-specific deployment process
