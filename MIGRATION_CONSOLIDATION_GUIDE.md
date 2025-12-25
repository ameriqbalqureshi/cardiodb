# Migration Consolidation Guide

## Current Status
You have **42 migrations** that were created during development.

## Should You Consolidate?

### ✅ YES - Consolidate NOW because:
- This is your first deployment to production
- No production database exists yet
- Clean migration history for future maintenance
- Faster initial deployment

### ❌ NEVER consolidate after:
- First production deployment
- Other developers have run migrations
- Any live database uses these migrations

## Consolidation Steps

### Step 1: Backup Current Migrations
```powershell
# Create backup folder
New-Item -ItemType Directory -Force -Path database/migrations_backup
Copy-Item database/migrations/*.php database/migrations_backup/
```

### Step 2: Export Your Database Schema

**Option A: Via phpMyAdmin**
1. Open phpMyAdmin
2. Select `cardiodb` database
3. Click "Export" tab
4. Choose "Custom" export
5. Select "Structure only" (no data)
6. Uncheck "Add DROP TABLE" (we'll handle this in migration)
7. Download the SQL file
8. Save as `database_structure.sql`

**Option B: Via Command Line (if mysqldump available)**
```powershell
# Add MySQL bin path to system
$env:Path += ";C:\xampp\mysql\bin"
mysqldump -u root --no-data cardiodb > database_structure.sql
```

### Step 3: Create Consolidated Migration

Run this command:
```powershell
php artisan make:migration create_initial_database_structure
```

### Step 4: Fill the Consolidated Migration

Open the newly created migration file and structure it like this:

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Countries table
        Schema::create('countries', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('code', 3)->unique();
            $table->timestamps();
        });

        // Professional roles table
        Schema::create('professional_roles', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description')->nullable();
            $table->timestamps();
        });

        // Specialties table
        Schema::create('specialties', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description')->nullable();
            $table->timestamps();
        });

        // Services table
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description')->nullable();
            $table->timestamps();
        });

        // Users table
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->boolean('is_admin')->default(false);
            $table->boolean('is_active')->default(true);
            $table->foreignId('professional_role_id')->nullable()->constrained()->onDelete('set null');
            $table->decimal('ranking_score', 8, 2)->default(0)->index();
            $table->rememberToken();
            $table->timestamps();
        });

        // Profiles table
        Schema::create('profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('country_id')->nullable()->constrained()->onDelete('set null');
            $table->string('professional_title')->nullable();
            $table->text('bio')->nullable();
            $table->text('about')->nullable();
            $table->string('city')->nullable();
            $table->string('state')->nullable();
            $table->string('phone')->nullable();
            $table->string('website')->nullable();
            $table->string('linkedin')->nullable();
            $table->string('twitter')->nullable();
            $table->string('profile_picture')->nullable();
            $table->string('profile_picture_thumb')->nullable();
            $table->boolean('is_verified')->default(false);
            $table->text('verification_documents')->nullable();
            $table->string('verification_status')->default('pending');
            $table->text('verification_notes')->nullable();
            $table->timestamp('verified_at')->nullable();
            $table->timestamps();
        });

        // Clinics table
        Schema::create('clinics', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description')->nullable();
            $table->text('address')->nullable();
            $table->string('city')->nullable();
            $table->string('state')->nullable();
            $table->string('zip_code')->nullable();
            $table->foreignId('country_id')->nullable()->constrained()->onDelete('set null');
            $table->boolean('is_active')->default(true);
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            $table->string('website')->nullable();
            $table->string('logo_path')->nullable();
            $table->text('working_hours')->nullable();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->timestamps();
        });

        // Clinic photos table
        Schema::create('clinic_photos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('clinic_id')->constrained()->onDelete('cascade');
            $table->string('photo_path');
            $table->string('caption')->nullable();
            $table->integer('order')->default(0);
            $table->timestamps();
        });

        // Pivot: Clinic User
        Schema::create('clinic_user', function (Blueprint $table) {
            $table->id();
            $table->foreignId('clinic_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('role')->nullable();
            $table->timestamps();
            $table->unique(['clinic_id', 'user_id']);
        });

        // Pivot: Clinic Service
        Schema::create('clinic_service', function (Blueprint $table) {
            $table->id();
            $table->foreignId('clinic_id')->constrained()->onDelete('cascade');
            $table->foreignId('service_id')->constrained()->onDelete('cascade');
            $table->timestamps();
            $table->unique(['clinic_id', 'service_id']);
        });

        // Pivot: Specialty User
        Schema::create('specialty_user', function (Blueprint $table) {
            $table->id();
            $table->foreignId('specialty_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->timestamps();
            $table->unique(['specialty_id', 'user_id']);
        });

        // Posts table
        Schema::create('posts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->text('content');
            $table->string('media_path')->nullable();
            $table->string('media_type')->nullable();
            $table->string('video_url')->nullable();
            $table->string('visibility')->default('public');
            $table->timestamps();
        });

        // Post reactions table
        Schema::create('post_reactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('post_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('type');
            $table->timestamps();
            $table->unique(['post_id', 'user_id']);
        });

        // Post comments table
        Schema::create('post_comments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('post_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->text('content');
            $table->timestamps();
        });

        // Connections table
        Schema::create('connections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('follower_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('following_id')->constrained('users')->onDelete('cascade');
            $table->string('status')->default('pending');
            $table->timestamps();
            $table->unique(['follower_id', 'following_id']);
        });

        // Notifications table
        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('type');
            $table->text('data');
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
        });

        // Subscription plans table
        Schema::create('subscription_plans', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description')->nullable();
            $table->decimal('price', 10, 2);
            $table->string('billing_cycle');
            $table->integer('max_clinics')->default(0);
            $table->integer('max_team_members')->default(0);
            $table->boolean('advanced_analytics')->default(false);
            $table->boolean('priority_support')->default(false);
            $table->boolean('api_access')->default(false);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // Subscriptions table
        Schema::create('subscriptions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('subscription_plan_id')->constrained()->onDelete('cascade');
            $table->timestamp('starts_at');
            $table->timestamp('ends_at');
            $table->string('status')->default('active');
            $table->timestamps();
        });

        // Categories table (for library)
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->foreignId('parent_id')->nullable()->constrained('categories')->onDelete('cascade');
            $table->timestamps();
        });

        // Documents table (library)
        Schema::create('documents', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->foreignId('category_id')->nullable()->constrained()->onDelete('set null');
            $table->foreignId('uploaded_by')->constrained('users')->onDelete('cascade');
            $table->string('file_path');
            $table->string('file_type');
            $table->integer('file_size');
            $table->string('thumbnail_path')->nullable();
            $table->integer('download_count')->default(0);
            $table->boolean('is_approved')->default(false);
            $table->timestamp('approved_at')->nullable();
            $table->foreignId('approved_by')->nullable()->constrained('users')->onDelete('set null');
            $table->softDeletes();
            $table->timestamps();
        });

        // Password reset tokens
        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        // Sessions table
        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });

        // Cache table
        Schema::create('cache', function (Blueprint $table) {
            $table->string('key')->primary();
            $table->mediumText('value');
            $table->integer('expiration');
        });

        Schema::create('cache_locks', function (Blueprint $table) {
            $table->string('key')->primary();
            $table->string('owner');
            $table->integer('expiration');
        });

        // Jobs table
        Schema::create('jobs', function (Blueprint $table) {
            $table->id();
            $table->string('queue')->index();
            $table->longText('payload');
            $table->unsignedTinyInteger('attempts');
            $table->unsignedInteger('reserved_at')->nullable();
            $table->unsignedInteger('available_at');
            $table->unsignedInteger('created_at');
        });

        Schema::create('job_batches', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->string('name');
            $table->integer('total_jobs');
            $table->integer('pending_jobs');
            $table->integer('failed_jobs');
            $table->longText('failed_job_ids');
            $table->mediumText('options')->nullable();
            $table->integer('cancelled_at')->nullable();
            $table->integer('created_at');
            $table->integer('finished_at')->nullable();
        });

        Schema::create('failed_jobs', function (Blueprint $table) {
            $table->id();
            $table->string('uuid')->unique();
            $table->text('connection');
            $table->text('queue');
            $table->longText('payload');
            $table->longText('exception');
            $table->timestamp('failed_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('failed_jobs');
        Schema::dropIfExists('job_batches');
        Schema::dropIfExists('jobs');
        Schema::dropIfExists('cache_locks');
        Schema::dropIfExists('cache');
        Schema::dropIfExists('sessions');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('documents');
        Schema::dropIfExists('categories');
        Schema::dropIfExists('subscriptions');
        Schema::dropIfExists('subscription_plans');
        Schema::dropIfExists('notifications');
        Schema::dropIfExists('connections');
        Schema::dropIfExists('post_comments');
        Schema::dropIfExists('post_reactions');
        Schema::dropIfExists('posts');
        Schema::dropIfExists('specialty_user');
        Schema::dropIfExists('clinic_service');
        Schema::dropIfExists('clinic_user');
        Schema::dropIfExists('clinic_photos');
        Schema::dropIfExists('clinics');
        Schema::dropIfExists('profiles');
        Schema::dropIfExists('users');
        Schema::dropIfExists('services');
        Schema::dropIfExists('specialties');
        Schema::dropIfExists('professional_roles');
        Schema::dropIfExists('countries');
    }
};
```

### Step 5: Test the Consolidated Migration

```powershell
# Create fresh test database
php artisan migrate:fresh --seed

# Verify everything works
# Check all tables exist
# Test application functionality
```

### Step 6: Clean Up Old Migrations

**Once tested and verified:**
```powershell
# Delete old migration files (keep backups!)
Remove-Item database/migrations/*.php -Exclude "2025_12_13*"

# Or manually delete all except:
# - Your new consolidated migration
# - Laravel's default create_users_table.php (if you want to keep it separate)
```

### Step 7: Update migrations Table in Database

If you want a completely clean state:
```sql
TRUNCATE TABLE migrations;
```

Then run:
```powershell
php artisan migrate
```

## Alternative: Keep All Migrations (Simpler)

If consolidation seems too complex:
- ✅ Keep all 42 migrations as-is
- ✅ They work fine for production
- ✅ Just slower initial migration run
- ✅ More complex to review history

This is totally fine! Many production apps have 100+ migrations.

## Recommendation

For your first deployment:
1. **Test current migrations work**: `php artisan migrate:fresh --seed`
2. **If all works**: Deploy as-is (42 migrations)
3. **If you want cleaner**: Follow consolidation steps above
4. **Future changes**: Create new migrations (never consolidate after production!)

## What I Recommend for YOU

Since you're about to deploy for the first time:
- **Keep the 42 migrations** - they work, don't break what works!
- Future migrations will be added on top
- You can always consolidate in a future major version if needed

The effort to consolidate isn't worth it unless you have 100+ migrations or performance issues.
