<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Models\User;
use App\Models\Clinic;
use App\Models\Profile;

Route::get('/', function () {
    $stats = [
        'users' => User::where('is_active', true)->count(),
        'healthcare_services' => Clinic::where('is_active', true)->count(),
        'verified_professionals' => Profile::where('is_verified', true)->count(),
        'documents' => \App\Models\Document::where('is_approved', true)->count(),
    ];
    
    // Recently joined users (verified only)
    $recentUsers = User::with(['profile.country', 'professionalRole'])
        ->whereHas('profile', function($q) {
            $q->where('is_verified', true);
        })
        ->where('is_active', true)
        ->latest()
        ->take(6)
        ->get();
    
    // Recently added healthcare services
    $recentClinics = Clinic::where('is_active', true)
        ->with('country')
        ->latest()
        ->take(4)
        ->get();
    
    // Top ranked users
    $topRanked = User::with(['profile.country', 'professionalRole'])
        ->join('profiles', 'users.id', '=', 'profiles.user_id')
        ->where('users.is_active', true)
        ->where('profiles.is_verified', true)
        ->orderByDesc('profiles.profile_score')
        ->orderByDesc('profiles.view_count')
        ->select('users.*', 'profiles.profile_score as ranking_score')
        ->take(5)
        ->get();
    
    return view('welcome', compact('stats', 'recentUsers', 'recentClinics', 'topRanked'));
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Public Lead Submission - Accessible to all (no auth required)
Route::post('/leads/submit/{user}', [\App\Http\Controllers\LeadController::class, 'store'])->name('leads.store');

// Public Directory - Accessible to all
Route::get('/directory', [\App\Http\Controllers\DirectoryController::class, 'index'])->name('directory.index');

// Public Healthcare Service Search - Accessible to all
Route::get('/find-healthcare-service', [\App\Http\Controllers\ClinicSearchController::class, 'index'])->name('clinics.search');

// Public Profile View - Accessible to all
Route::get('/surgeon/profile/view/{user?}', [\App\Http\Controllers\SurgeonProfileController::class, 'show'])->name('surgeon.profile.show');

// Public Healthcare Service Detail - Accessible to all
Route::get('/services/{clinic}', [\App\Http\Controllers\ClinicController::class, 'show'])->name('clinics.show');

// Public Diagnostic Centers Directory
Route::get('/diagnostic-centers', [\App\Http\Controllers\DiagnosticCenterController::class, 'index'])->name('diagnostic-centers.index');

// Public Rehabilitation Centers Directory
Route::get('/rehabilitation-centers', [\App\Http\Controllers\RehabilitationCenterController::class, 'index'])->name('rehabilitation-centers.index');

// Public Library Routes
Route::get('/library', [\App\Http\Controllers\LibraryController::class, 'index'])->name('library.index');
Route::get('/library/category/{slug}', [\App\Http\Controllers\LibraryController::class, 'category'])->name('library.category');
Route::get('/library/{slug}', [\App\Http\Controllers\LibraryController::class, 'show'])->name('library.show');
Route::get('/library-download/{id}', [\App\Http\Controllers\LibraryController::class, 'download'])->name('library.download');
Route::get('/library-thumbnail/{id}', [\App\Http\Controllers\LibraryController::class, 'thumbnail'])->name('library.thumbnail');

// Contact Routes
Route::get('/contact', [\App\Http\Controllers\ContactController::class, 'index'])->name('contact.index');
Route::post('/contact', [\App\Http\Controllers\ContactController::class, 'send'])->name('contact.send');

// Database Info Page
Route::get('/database', function () {
    return view('database');
})->name('database.index');

// Register Healthcare Service Page
Route::get('/register-service', function () {
    return view('register-service');
})->name('register-service.index');

// Test email route
Route::get('/test-email', function () {
    $to = request('to', 'test@example.com');
    
    try {
        \Illuminate\Support\Facades\Mail::raw('This is a test email from CardioDb. Your mail configuration is working!', function ($message) use ($to) {
            $message->to($to)
                    ->subject('Test Email - CardioDb');
        });
        
        return response()->json([
            'success' => true,
            'message' => "Test email sent successfully to {$to}",
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Failed to send email',
            'error' => $e->getMessage(),
        ], 500);
    }
})->name('test.email');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Surgeon-specific extended profile management
    Route::get('/surgeon/profile', [\App\Http\Controllers\SurgeonProfileController::class, 'edit'])->name('surgeon.profile.edit');
    Route::patch('/surgeon/profile', [\App\Http\Controllers\SurgeonProfileController::class, 'update'])->name('surgeon.profile.update');
    Route::post('/surgeon/profile/request-verification', [\App\Http\Controllers\SurgeonProfileController::class, 'requestVerification'])->name('surgeon.profile.request_verification');

    // Social Network - Feed Routes
    Route::get('/feed', [\App\Http\Controllers\FeedController::class, 'index'])->name('feed.index');
    Route::get('/feed/{post}', [\App\Http\Controllers\FeedController::class, 'show'])->name('feed.show');
    
    // Social Network - Post Routes
    Route::get('/my-posts', [\App\Http\Controllers\PostController::class, 'index'])->name('posts.index');
    Route::post('/posts', [\App\Http\Controllers\PostController::class, 'store'])->name('posts.store');
    Route::patch('/posts/{post}', [\App\Http\Controllers\PostController::class, 'update'])->name('posts.update');
    Route::delete('/posts/{post}', [\App\Http\Controllers\PostController::class, 'destroy'])->name('posts.destroy');
    Route::post('/posts/{post}/react', [\App\Http\Controllers\PostController::class, 'toggleReaction'])->name('posts.react');
    Route::post('/posts/{post}/comment', [\App\Http\Controllers\PostController::class, 'addComment'])->name('posts.comment');
    Route::delete('/comments/{comment}', [\App\Http\Controllers\PostController::class, 'deleteComment'])->name('posts.comment.delete');
    
    // Social Network - Connection Routes
    Route::get('/network', [\App\Http\Controllers\ConnectionController::class, 'index'])->name('network.index');
    Route::get('/network/suggestions', [\App\Http\Controllers\ConnectionController::class, 'suggestions'])->name('network.suggestions');
    Route::get('/network/role/{role}', [\App\Http\Controllers\ConnectionController::class, 'byRole'])->name('network.by-role');
    Route::post('/network/send/{user}', [\App\Http\Controllers\ConnectionController::class, 'sendRequest'])->name('network.send');
    Route::post('/network/accept/{connection}', [\App\Http\Controllers\ConnectionController::class, 'accept'])->name('network.accept');
    Route::post('/network/decline/{connection}', [\App\Http\Controllers\ConnectionController::class, 'decline'])->name('network.decline');
    Route::delete('/network/remove/{connection}', [\App\Http\Controllers\ConnectionController::class, 'remove'])->name('network.remove');
    
    // Subscription Management
    Route::get('/subscriptions', [\App\Http\Controllers\SubscriptionController::class, 'index'])->name('subscriptions.index');
    Route::get('/subscriptions/{plan}', [\App\Http\Controllers\SubscriptionController::class, 'show'])->name('subscriptions.show');
    Route::post('/subscriptions/{plan}/subscribe', [\App\Http\Controllers\SubscriptionController::class, 'subscribe'])->name('subscriptions.subscribe');
    Route::delete('/subscriptions/{subscription}/cancel', [\App\Http\Controllers\SubscriptionController::class, 'cancel'])->name('subscriptions.cancel');
    Route::post('/subscriptions/{subscription}/change', [\App\Http\Controllers\SubscriptionController::class, 'change'])->name('subscriptions.change');
    
    // Social Network - Notification Routes
    Route::get('/notifications', [\App\Http\Controllers\NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{notification}/read', [\App\Http\Controllers\NotificationController::class, 'markAsRead'])->name('notifications.mark-read');
    Route::post('/notifications/mark-all-read', [\App\Http\Controllers\NotificationController::class, 'markAllAsRead'])->name('notifications.mark-all-read');
    Route::get('/notifications/unread-count', [\App\Http\Controllers\NotificationController::class, 'unreadCount'])->name('notifications.unread-count');
    
    // Direct Messaging Routes
    Route::get('/messages', [\App\Http\Controllers\MessageController::class, 'index'])->name('messages.index');
    Route::get('/messages/{user}', [\App\Http\Controllers\MessageController::class, 'show'])->name('messages.show');
    Route::post('/messages/{user}', [\App\Http\Controllers\MessageController::class, 'store'])->name('messages.store');
    Route::delete('/messages/{message}', [\App\Http\Controllers\MessageController::class, 'destroy'])->name('messages.destroy');
    Route::get('/messages-unread-count', [\App\Http\Controllers\MessageController::class, 'unreadCount'])->name('messages.unread-count');
    
    // Leads Routes
    Route::get('/leads', [\App\Http\Controllers\LeadController::class, 'index'])->name('leads.index');
    Route::get('/leads/{lead}', [\App\Http\Controllers\LeadController::class, 'show'])->name('leads.show');
    Route::post('/leads/{lead}/reply', [\App\Http\Controllers\LeadController::class, 'reply'])->name('leads.reply');
    Route::patch('/leads/{lead}/mark-read', [\App\Http\Controllers\LeadController::class, 'markAsRead'])->name('leads.mark-read');
    Route::delete('/leads/{lead}', [\App\Http\Controllers\LeadController::class, 'destroy'])->name('leads.destroy');
    Route::get('/leads-unread-count', [\App\Http\Controllers\LeadController::class, 'unreadCount'])->name('leads.unread-count');
    
    // My Library - Document Management Routes
    Route::get('/my-library', [\App\Http\Controllers\MyDocumentsController::class, 'index'])->name('my-library.index');
    Route::get('/my-library/create', [\App\Http\Controllers\MyDocumentsController::class, 'create'])->name('my-library.create');
    Route::post('/my-library', [\App\Http\Controllers\MyDocumentsController::class, 'store'])->name('my-library.store');
    Route::get('/my-library/{id}/edit', [\App\Http\Controllers\MyDocumentsController::class, 'edit'])->name('my-library.edit');
    Route::put('/my-library/{id}', [\App\Http\Controllers\MyDocumentsController::class, 'update'])->name('my-library.update');
    Route::delete('/my-library/{id}', [\App\Http\Controllers\MyDocumentsController::class, 'destroy'])->name('my-library.destroy');
});

// Admin routes for clinics & specialties
Route::middleware(['auth', 'verified', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('clinics', \App\Http\Controllers\Admin\ClinicController::class)->except(['show']);
    
    // Clinic gallery management
    Route::get('clinics/{clinic}/gallery', [\App\Http\Controllers\Admin\ClinicController::class, 'gallery'])->name('clinics.gallery');
    Route::post('clinics/{clinic}/gallery/upload', [\App\Http\Controllers\Admin\ClinicController::class, 'uploadPhotos'])->name('clinics.gallery.upload');
    Route::put('clinics/{clinic}/gallery/{photo}', [\App\Http\Controllers\Admin\ClinicController::class, 'updatePhoto'])->name('clinics.gallery.update');
    Route::delete('clinics/{clinic}/gallery/{photo}', [\App\Http\Controllers\Admin\ClinicController::class, 'deletePhoto'])->name('clinics.gallery.delete');
    Route::post('clinics/{clinic}/gallery/reorder', [\App\Http\Controllers\Admin\ClinicController::class, 'reorderPhotos'])->name('clinics.gallery.reorder');
    
    Route::resource('specialties', \App\Http\Controllers\Admin\SpecialtyController::class)->except(['show']);
    Route::resource('services', \App\Http\Controllers\Admin\ServiceController::class)->except(['show']);
    Route::post('services/{service}/toggle-active', [\App\Http\Controllers\Admin\ServiceController::class, 'toggleActive'])->name('services.toggle-active');
    Route::resource('countries', \App\Http\Controllers\Admin\CountryController::class)->except(['show']);
    Route::post('countries/{country}/toggle-active', [\App\Http\Controllers\Admin\CountryController::class, 'toggleActive'])->name('countries.toggle-active');
    
    // Professional roles management
    Route::resource('professional-roles', \App\Http\Controllers\Admin\ProfessionalRoleController::class)->except(['show']);
    Route::patch('professional-roles/{professionalRole}/toggle-active', [\App\Http\Controllers\Admin\ProfessionalRoleController::class, 'toggleActive'])->name('professional-roles.toggle-active');
    
    // Email broadcasts
    Route::resource('broadcasts', \App\Http\Controllers\AdminBroadcastController::class)->except(['show']);
    Route::post('broadcasts/{broadcast}/resend', [\App\Http\Controllers\AdminBroadcastController::class, 'resend'])->name('broadcasts.resend');
    
    // Subscription management
    Route::resource('subscription-plans', \App\Http\Controllers\Admin\SubscriptionPlanController::class)->except(['show']);
    Route::get('clinics/{clinic}/subscription', [\App\Http\Controllers\Admin\SubscriptionManagementController::class, 'edit'])->name('subscriptions.edit');
    Route::put('clinics/{clinic}/subscription', [\App\Http\Controllers\Admin\SubscriptionManagementController::class, 'update'])->name('subscriptions.update');
    Route::delete('clinics/{clinic}/subscription/{subscription}', [\App\Http\Controllers\Admin\SubscriptionManagementController::class, 'cancel'])->name('subscriptions.cancel');
    Route::post('clinics/{clinic}/subscription/{subscription}/reactivate', [\App\Http\Controllers\Admin\SubscriptionManagementController::class, 'reactivate'])->name('subscriptions.reactivate');
    
    Route::get('verifications', [\App\Http\Controllers\Admin\VerificationController::class, 'index'])->name('verifications.index');
    Route::get('verifications/{profile}', [\App\Http\Controllers\Admin\VerificationController::class, 'show'])->name('verifications.show');
    Route::post('verifications/{profile}/approve', [\App\Http\Controllers\Admin\VerificationController::class, 'approve'])->name('verifications.approve');
    Route::post('verifications/{profile}/reject', [\App\Http\Controllers\Admin\VerificationController::class, 'reject'])->name('verifications.reject');
    
    // User management routes
    Route::get('users', [\App\Http\Controllers\Admin\UserManagementController::class, 'index'])->name('users.index');
    Route::get('users/{user}', [\App\Http\Controllers\Admin\UserManagementController::class, 'show'])->name('users.show');
    Route::get('users/{user}/edit', [\App\Http\Controllers\Admin\UserManagementController::class, 'edit'])->name('users.edit');
    Route::put('users/{user}', [\App\Http\Controllers\Admin\UserManagementController::class, 'update'])->name('users.update');
    Route::patch('users/{user}/verification', [\App\Http\Controllers\Admin\UserManagementController::class, 'updateVerification'])->name('users.updateVerification');
    Route::patch('users/{user}/status', [\App\Http\Controllers\Admin\UserManagementController::class, 'updateStatus'])->name('users.updateStatus');
    Route::patch('users/{user}/role', [\App\Http\Controllers\Admin\UserManagementController::class, 'assignRole'])->name('users.assignRole');
    
    // Library Management - Documents
    Route::resource('documents', \App\Http\Controllers\Admin\DocumentController::class)->except(['create', 'store']);
    Route::post('documents/{id}/approve', [\App\Http\Controllers\Admin\DocumentController::class, 'approve'])->name('documents.approve');
    Route::post('documents/{id}/reject', [\App\Http\Controllers\Admin\DocumentController::class, 'reject'])->name('documents.reject');
    Route::post('documents/bulk-delete', [\App\Http\Controllers\Admin\DocumentController::class, 'bulkDelete'])->name('documents.bulk-delete');
    Route::post('documents/bulk-approve', [\App\Http\Controllers\Admin\DocumentController::class, 'bulkApprove'])->name('documents.bulk-approve');
    
    // Library Management - Categories
    Route::resource('categories', \App\Http\Controllers\Admin\CategoryController::class);
    Route::post('categories/update-order', [\App\Http\Controllers\Admin\CategoryController::class, 'updateOrder'])->name('categories.update-order');
    Route::post('categories/{id}/toggle-active', [\App\Http\Controllers\Admin\CategoryController::class, 'toggleActive'])->name('categories.toggle-active');
    Route::patch('users/{user}/professional-role', [\App\Http\Controllers\Admin\UserManagementController::class, 'updateProfessionalRole'])->name('users.updateProfessionalRole');
    Route::delete('users/{user}', [\App\Http\Controllers\Admin\UserManagementController::class, 'destroy'])->name('users.destroy');
    
    // Clinic and specialty associations
    Route::delete('users/{user}/clinics/{clinic}', [\App\Http\Controllers\Admin\UserManagementController::class, 'detachClinic'])->name('users.detachClinic');
    Route::post('users/{user}/clinics', [\App\Http\Controllers\Admin\UserManagementController::class, 'attachClinic'])->name('users.attachClinic');
    Route::delete('users/{user}/specialties/{specialty}', [\App\Http\Controllers\Admin\UserManagementController::class, 'detachSpecialty'])->name('users.detachSpecialty');
    Route::post('users/{user}/specialties', [\App\Http\Controllers\Admin\UserManagementController::class, 'attachSpecialty'])->name('users.attachSpecialty');
});

require __DIR__.'/auth.php';
