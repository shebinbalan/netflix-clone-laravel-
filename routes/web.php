<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\VideoController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\WatchController;
use App\Http\Controllers\WatchlistController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\SubscriptionController;
use App\Http\Controllers\RazorpayController;
use App\Http\Controllers\SitemapController;


// Homepage
Route::get('/', [HomeController::class, 'index'])->name('home');


// Watch page and progress (only for authenticated users)
Route::middleware('auth')->group(function () {
    Route::get('/browse', [BrowseController::class, 'index'])->name('browse.index');
    //Route::get('/watch/{video}', [WatchController::class, 'show'])->name('videos.show');
Route::get('/watch/{video}-{slug}', [WatchController::class, 'show'])->name('videos.show'); 
Route::post('/watch/{video}/progress', [WatchController::class, 'saveProgress'])->name('watch.progress');

Route::get('/watchlist', [WatchlistController::class, 'index'])->name('watchlist.index');
    Route::post('/watchlist/toggle/{video}', [WatchlistController::class, 'toggle'])->name('watchlist.toggle');
    // Route::get('/browse', [\App\Http\Controllers\BrowseController::class, 'index'])->name('browse.index');

     Route::post('/videos/{video}/like', [\App\Http\Controllers\LikeController::class, 'toggle'])->name('videos.like');

    Route::post('/videos/{video}/comments', [CommentController::class, 'store'])->name('comments.store');
    Route::post('/comments/{comment}/like', [CommentController::class, 'toggleLike'])->name('comments.like');
    Route::get('/comments/{comment}/edit', [CommentController::class, 'edit'])->name('comments.edit');
    Route::patch('/comments/{comment}', [CommentController::class, 'update'])->name('comments.update');
    Route::delete('/comments/{comment}', [CommentController::class, 'destroy'])->name('comments.destroy');
Route::get('/notifications', [App\Http\Controllers\NotificationController::class, 'index'])->name('notifications.index');

Route::post('/videos/{video}/report', [App\Http\Controllers\VideoReportController::class, 'store'])->name('videos.report');
});


// 🔒 Admin-only routes (requires 'auth' and 'admin' middleware)
Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.') // ✅ this dot adds the correct prefix
    ->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::resource('categories', CategoryController::class);
        Route::resource('videos', VideoController::class);
         Route::resource('tags', \App\Http\Controllers\Admin\TagController::class)->except(['show']);
        Route::patch('/admin/videos/{video}/status', [VideoController::class, 'updateStatus'])->name('videos.updateStatus');
        Route::patch('/reports/{report}/resolve', [App\Http\Controllers\Admin\VideoReportController::class, 'resolve'])->name('reports.resolve');
        Route::resource('users', UserController::class);

        Route::get('/comments', [App\Http\Controllers\Admin\CommentModerationController::class, 'index'])->name('comments.index');
        Route::patch('/comments/{comment}/approve', [App\Http\Controllers\Admin\CommentModerationController::class, 'approve'])->name('comments.approve');
        Route::patch('/comments/{comment}/flag', [App\Http\Controllers\Admin\CommentModerationController::class, 'flag'])->name('comments.flag');
        Route::delete('/comments/{comment}', [App\Http\Controllers\Admin\CommentModerationController::class, 'destroy'])->name('comments.destroy');

        Route::get('/reports', [App\Http\Controllers\Admin\VideoReportController::class, 'index'])->name('reports.index');
        Route::delete('/reports/{report}', [App\Http\Controllers\Admin\VideoReportController::class, 'destroy'])->name('reports.destroy');
    });

// 🔒 Authenticated user routes (e.g., profile, dashboard)
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
   Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
   Route::get('/profile/show', [ProfileController::class, 'show'])->name('profile.show');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
   Route::get('/subscription/plans', [SubscriptionController::class, 'showPlans'])->name('subscription.plans');
    Route::post('/subscription/subscribe', [SubscriptionController::class, 'subscribe'])->name('subscription.subscribe');
    Route::post('/subscription/cancel', [SubscriptionController::class, 'cancel'])->name('subscription.cancel');
     Route::get('/subscription/manage', [SubscriptionController::class, 'manage'])->name('subscription.manage');

     Route::post('/checkout', [RazorpayController::class, 'showCheckout'])->name('razorpay.checkout');
    Route::post('/verify-payment', [RazorpayController::class, 'verifyPayment'])->name('razorpay.verify');
});
Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');
// ✅ Auth routes (login, register, password reset, etc.)
require __DIR__.'/auth.php';
