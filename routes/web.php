<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\Admin\AccumulationController;
use App\Http\Controllers\Admin\CommitmentController as AdminCommitmentController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DedicationController as AdminDedicationController;
use App\Http\Controllers\Admin\EmailController;
use App\Http\Controllers\Admin\MantraController as AdminMantraController;
use App\Http\Controllers\Admin\PrayerRequestController as AdminPrayerRequestController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\SocialPostController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\CommitmentController;
use App\Http\Controllers\CommitmentManagementController;
use App\Http\Controllers\CommunityUpdateController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\CustomPracticeController;
use App\Http\Controllers\DedicatePracticeController;
use App\Http\Controllers\DedicationController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MantraController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PrayerRequestController;
use App\Http\Controllers\PrayerRequestPhotoController;
use App\Http\Controllers\SitemapController;
use App\Http\Middleware\EnsurePracticeVisitorCookie;
use App\Http\Middleware\EnsureUserIsAdmin;
use App\Http\Middleware\ResolveCommitmentToken;
use App\Models\SocialPost;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/privacy', [PageController::class, 'privacy'])->name('privacy');
Route::get('/terms', [PageController::class, 'terms'])->name('terms');
Route::get('/contact', [ContactController::class, 'create'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->middleware('throttle:contact')->name('contact.store');
Route::get('/sitemap.xml', SitemapController::class)->name('sitemap');

Route::get('/dedicate', [DedicatePracticeController::class, 'index'])->name('dedicate.index');
Route::post('/dedicate/daily', [DedicatePracticeController::class, 'storeDaily'])->middleware('throttle:commitments')->name('dedicate.daily.store');
Route::get('/dedicate/{mantra:slug}', [DedicatePracticeController::class, 'show'])->name('dedicate.show');
Route::post('/dedicate/{mantra:slug}', [DedicatePracticeController::class, 'store'])->middleware('throttle:dedications')->name('dedicate.store');
Route::get('/dedicate/{mantra:slug}/offered', [DedicatePracticeController::class, 'offered'])->name('dedicate.offered');

Route::get('/mantras', [DedicatePracticeController::class, 'index'])->name('mantras.index');
Route::get('/mantras/{mantra:slug}', [MantraController::class, 'show'])->name('mantras.show');

Route::get('/commitments/new', [CommitmentController::class, 'create'])->name('commitments.create');
Route::post('/commitments', [CommitmentController::class, 'store'])->middleware('throttle:commitments')->name('commitments.store');
Route::get('/commitments/received', [CommitmentController::class, 'confirmation'])->name('commitments.confirmation');

Route::get('/prayer-requests', [PrayerRequestController::class, 'index'])->name('prayer-requests.index');
Route::get('/prayer-requests/new', [PrayerRequestController::class, 'create'])->name('prayer-requests.create');
Route::post('/prayer-requests', [PrayerRequestController::class, 'store'])->middleware('throttle:prayer-requests')->name('prayer-requests.store');
Route::get('/prayer-requests/received', [PrayerRequestController::class, 'received'])->name('prayer-requests.received');
Route::get('/prayer-requests/{prayerRequest:slug}/photo', PrayerRequestPhotoController::class)->name('prayer-requests.photo');
Route::get('/prayer-requests/{prayerRequest:slug}', [PrayerRequestController::class, 'show'])->name('prayer-requests.show');
Route::post('/prayer-requests/{prayerRequest:slug}/dedications', [DedicationController::class, 'store'])
    ->middleware('throttle:dedications')
    ->name('dedications.store');

Route::get('/community-updates', [CommunityUpdateController::class, 'index'])->name('community-updates.index');
Route::get('/community-updates/{socialPost:slug}', [CommunityUpdateController::class, 'show'])->name('community-updates.show');

Route::middleware(EnsurePracticeVisitorCookie::class)->group(function (): void {
    Route::get('/practices', [CustomPracticeController::class, 'index'])->name('custom-practices.index');
    Route::middleware('auth')->group(function (): void {
        Route::get('/practices/new', [CustomPracticeController::class, 'create'])->name('custom-practices.create');
        Route::post('/practices', [CustomPracticeController::class, 'store'])->name('custom-practices.store');
    });
    Route::get('/practices/{customPractice:slug}', [CustomPracticeController::class, 'show'])->name('custom-practices.show');
    Route::post('/practices/{customPractice:slug}/like', [CustomPracticeController::class, 'like'])
        ->middleware('throttle:custom-practice-likes')
        ->name('custom-practices.like');
});

Route::get('/email/unsubscribe/{token}', [CommitmentManagementController::class, 'emailUnsubscribe'])->name('email.unsubscribe');

Route::middleware('signed')->group(function (): void {
    Route::get('/practice/continue/{commitment:uuid}', [CommitmentManagementController::class, 'showSigned'])->name('commitments.manage.signed');
    Route::get('/practice/continue/{commitment:uuid}/confirm', [CommitmentManagementController::class, 'confirmSigned'])->name('commitments.confirm.signed');
    Route::post('/practice/continue/{commitment:uuid}/confirm', [CommitmentManagementController::class, 'storeConfirmSigned'])->name('commitments.confirm.store.signed');
    Route::get('/practice/continue/{commitment:uuid}/unsubscribe', [CommitmentManagementController::class, 'unsubscribeSigned'])->name('commitments.unsubscribe.signed');
    Route::get('/prayer-requests/{prayerRequest:uuid}/dedication-reports/unsubscribe', [PrayerRequestController::class, 'unsubscribeDedicationReports'])
        ->name('prayer-requests.dedication-reports.unsubscribe');
});

Route::prefix('/practice/{token}')->middleware(ResolveCommitmentToken::class)->group(function (): void {
    Route::get('/', [CommitmentManagementController::class, 'show'])->name('commitments.manage');
    Route::get('/progress', [CommitmentManagementController::class, 'progress'])->name('commitments.progress');
    Route::get('/history', [CommitmentManagementController::class, 'history'])->name('commitments.history');
    Route::get('/preferences', [CommitmentManagementController::class, 'preferences'])->name('commitments.preferences');
    Route::post('/progress', [CommitmentManagementController::class, 'storeProgress'])->name('commitments.progress.store');
    Route::post('/adjustments', [CommitmentManagementController::class, 'storeAdjustment'])->name('commitments.adjustments.store');
    Route::put('/preferences', [CommitmentManagementController::class, 'updatePreferences'])->name('commitments.preferences.update');
    Route::post('/pause', [CommitmentManagementController::class, 'pause'])->name('commitments.pause');
    Route::post('/resume', [CommitmentManagementController::class, 'resume'])->name('commitments.resume');
    Route::post('/cancel', [CommitmentManagementController::class, 'cancel'])->name('commitments.cancel');
    Route::get('/unsubscribe', [CommitmentManagementController::class, 'unsubscribe'])->name('commitments.unsubscribe');
    Route::post('/dedications', [CommitmentManagementController::class, 'dedicate'])->name('commitments.dedicate');
});

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->middleware('throttle:login')->name('login.store');
    Route::get('/register', [RegisterController::class, 'create'])->name('register');
    Route::post('/register', [RegisterController::class, 'store'])->middleware('throttle:register')->name('register.store');
});

Route::post('/logout', [LoginController::class, 'destroy'])->middleware('auth')->name('logout');

Route::middleware('auth')->group(function (): void {
    Route::get('/account', [AccountController::class, 'show'])->name('account');
    Route::get('/account/commitments/{commitment}', [AccountController::class, 'showCommitment'])->name('account.commitments.show');
    Route::post('/account/commitments/{commitment}/progress', [AccountController::class, 'storeCommitmentProgress'])->name('account.commitments.progress');
    Route::get('/account/prayer-requests/{prayerRequest:id}/edit', [AccountController::class, 'editPrayerRequest'])->name('account.prayer-requests.edit');
    Route::put('/account/prayer-requests/{prayerRequest:id}', [AccountController::class, 'updatePrayerRequest'])->name('account.prayer-requests.update');
});

Route::prefix('admin')->middleware(['auth', EnsureUserIsAdmin::class])->name('admin.')->group(function (): void {
    Route::get('/', DashboardController::class)->name('dashboard');

    Route::get('/mantras', [AdminMantraController::class, 'index'])->name('mantras.index');
    Route::get('/mantras/create', [AdminMantraController::class, 'create'])->name('mantras.create');
    Route::post('/mantras', [AdminMantraController::class, 'store'])->name('mantras.store');
    Route::get('/mantras/{mantra:id}/edit', [AdminMantraController::class, 'edit'])->name('mantras.edit');
    Route::put('/mantras/{mantra:id}', [AdminMantraController::class, 'update'])->name('mantras.update');
    Route::delete('/mantras/{mantra:id}', [AdminMantraController::class, 'destroy'])->name('mantras.destroy');

    Route::get('/commitments', [AdminCommitmentController::class, 'index'])->name('commitments.index');
    Route::get('/commitments/export', [AdminCommitmentController::class, 'export'])->name('commitments.export');
    Route::get('/commitments/{commitment}', [AdminCommitmentController::class, 'show'])->name('commitments.show');
    Route::post('/commitments/{commitment}/pause', [AdminCommitmentController::class, 'pause'])->name('commitments.pause');
    Route::post('/commitments/{commitment}/cancel', [AdminCommitmentController::class, 'cancel'])->name('commitments.cancel');

    Route::get('/prayer-requests', [AdminPrayerRequestController::class, 'index'])->name('prayer-requests.index');
    Route::get('/prayer-requests/{prayerRequest:id}/edit', [AdminPrayerRequestController::class, 'edit'])->name('prayer-requests.edit');
    Route::put('/prayer-requests/{prayerRequest:id}', [AdminPrayerRequestController::class, 'update'])->name('prayer-requests.update');
    Route::post('/prayer-requests/{prayerRequest:id}/approve', [AdminPrayerRequestController::class, 'approve'])->name('prayer-requests.approve');
    Route::post('/prayer-requests/{prayerRequest:id}/reject', [AdminPrayerRequestController::class, 'reject'])->name('prayer-requests.reject');

    Route::get('/dedications', [AdminDedicationController::class, 'index'])->name('dedications.index');
    Route::get('/accumulations', [AccumulationController::class, 'index'])->name('accumulations.index');
    Route::post('/accumulations/dedications/{dedication}', [AccumulationController::class, 'linkDedication'])->name('accumulations.dedications.link');
    Route::post('/accumulations/commitments/{commitment}', [AccumulationController::class, 'linkCommitment'])->name('accumulations.commitments.link');

    Route::get('/posts', [SocialPostController::class, 'index'])->name('posts.index');
    Route::get('/posts/create', [SocialPostController::class, 'create'])->name('posts.create');
    Route::post('/posts', [SocialPostController::class, 'store'])->name('posts.store');
    Route::post('/posts/reorder', [SocialPostController::class, 'reorder'])->name('posts.reorder');
    Route::get('/posts/{post:id}/edit', [SocialPostController::class, 'edit'])->name('posts.edit');
    Route::put('/posts/{post:id}', [SocialPostController::class, 'update'])->name('posts.update');
    Route::delete('/posts/{post:id}', [SocialPostController::class, 'destroy'])->name('posts.destroy');
    Route::get('/posts/{post:id}/preview', [SocialPostController::class, 'preview'])->name('posts.preview');

    Route::get('/emails', [EmailController::class, 'index'])->name('emails.index');
    Route::post('/emails/test', [EmailController::class, 'sendTest'])->middleware('throttle:5,1')->name('emails.test');
    Route::post('/emails/{emailLog}/retry', [EmailController::class, 'retry'])->name('emails.retry');
    Route::put('/emails', [EmailController::class, 'update'])->name('emails.update');

    Route::get('/settings', [SettingController::class, 'edit'])->name('settings.edit');
    Route::put('/settings', [SettingController::class, 'update'])->name('settings.update');
});

Route::bind('post', fn (string $value) => SocialPost::query()->whereKey($value)->firstOrFail());
