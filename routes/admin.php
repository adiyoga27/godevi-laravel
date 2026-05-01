<?php
use App\Http\Controllers\Admin\BankAccountController;
use App\Http\Controllers\Admin\BlogCategoryController;
use App\Http\Controllers\Admin\BlogController;
use App\Http\Controllers\Admin\BlogTagController;
use App\Http\Controllers\Admin\BoardExpertController;
use App\Http\Controllers\Admin\BookingController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EventController;
use App\Http\Controllers\Admin\FoundingController;
use App\Http\Controllers\Admin\UploadController;
use App\Http\Controllers\Admin\HomestayController;
use App\Http\Controllers\Admin\OurTeamController;
use App\Http\Controllers\Admin\PackageController;
use App\Http\Controllers\Admin\PortfolioController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\ReviewController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\VillageController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:admin|villager'])
     ->prefix('admin')
     ->name('admin.')
     ->group(function () {

    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Events
    Route::prefix('events')->name('events.')->group(function () {
        Route::get('/', [EventController::class, 'index'])->name('index');
        Route::get('/data', [EventController::class, 'getData'])->name('data');
        Route::get('/create', [EventController::class, 'create'])->name('create');
        Route::post('/', [EventController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [EventController::class, 'edit'])->name('edit');
        Route::put('/{id}', [EventController::class, 'update'])->name('update');
        Route::delete('/{id}', [EventController::class, 'destroy'])->name('destroy');
        Route::patch('/{id}/toggle', [EventController::class, 'toggle'])->name('toggle');
    });

    // Homestays
    Route::prefix('homestays')->name('homestays.')->group(function () {
        Route::get('/', [HomestayController::class, 'index'])->name('index');
        Route::get('/data', [HomestayController::class, 'getData'])->name('data');
        Route::get('/create', [HomestayController::class, 'create'])->name('create');
        Route::post('/', [HomestayController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [HomestayController::class, 'edit'])->name('edit');
        Route::put('/{id}', [HomestayController::class, 'update'])->name('update');
        Route::delete('/{id}', [HomestayController::class, 'destroy'])->name('destroy');
        Route::patch('/{id}/toggle', [HomestayController::class, 'toggle'])->name('toggle');
    });

    // Packages
    Route::prefix('packages')->name('packages.')->group(function () {
        Route::get('/', [PackageController::class, 'index'])->name('index');
        Route::get('/data', [PackageController::class, 'getData'])->name('data');
        Route::get('/create', [PackageController::class, 'create'])->name('create');
        Route::post('/', [PackageController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [PackageController::class, 'edit'])->name('edit');
        Route::put('/{id}', [PackageController::class, 'update'])->name('update');
        Route::delete('/{id}', [PackageController::class, 'destroy'])->name('destroy');
        Route::patch('/{id}/toggle', [PackageController::class, 'toggle'])->name('toggle');
    });

    // Blog
    Route::prefix('blog')->name('blog.')->group(function () {
        Route::get('/', [BlogController::class, 'index'])->name('index');
        Route::get('/data', [BlogController::class, 'getData'])->name('data');
        Route::get('/create', [BlogController::class, 'create'])->name('create');
        Route::post('/', [BlogController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [BlogController::class, 'edit'])->name('edit');
        Route::put('/{id}', [BlogController::class, 'update'])->name('update');
        Route::delete('/{id}', [BlogController::class, 'destroy'])->name('destroy');
        Route::resource('categories', BlogCategoryController::class)->except('show');
        Route::resource('tags', BlogTagController::class)->except('show');
    });

    // Bookings
    Route::prefix('bookings')->name('bookings.')->group(function () {
        Route::get('/', [BookingController::class, 'index'])->name('index');
        Route::get('/data', [BookingController::class, 'getData'])->name('data');
        Route::get('/{id}', [BookingController::class, 'show'])->name('show');
        Route::patch('/{id}/status', [BookingController::class, 'updateStatus'])->name('status');
        Route::middleware('role:admin')->group(function () {
            Route::get('/export', [BookingController::class, 'export'])->name('export');
        });
    });

    // Users (admin only)
    Route::middleware('role:admin')->group(function () {
        Route::get('users/data', [UserController::class, 'getData'])->name('users.data');
        Route::resource('users', UserController::class)->except('show');
        Route::prefix('settings')->name('settings.')->group(function () {
            Route::get('/', [SettingController::class, 'index'])->name('index');
            Route::post('/', [SettingController::class, 'update'])->name('update');
        });
        Route::prefix('villages')->name('villages.')->group(function () {
            Route::get('/', [VillageController::class, 'index'])->name('index');
            Route::get('/data', [VillageController::class, 'getData'])->name('data');
            Route::get('/{id}/edit', [VillageController::class, 'edit'])->name('edit');
            Route::put('/{id}', [VillageController::class, 'update'])->name('update');
        });
        Route::get('reports', [ReportController::class, 'index'])->name('reports');

        // Bank Accounts
        Route::get('bank-accounts/data', [BankAccountController::class, 'getData'])->name('bank-accounts.data');
        Route::resource('bank-accounts', BankAccountController::class)->except('show');

        // Reviews
        Route::get('reviews/data', [ReviewController::class, 'getData'])->name('reviews.data');
        Route::resource('reviews', ReviewController::class)->except('show');

        // Our Team
        Route::get('our-team/data', [OurTeamController::class, 'getData'])->name('our-team.data');
        Route::resource('our-team', OurTeamController::class)->except('show');

        // Founding
        Route::get('founding/data', [FoundingController::class, 'getData'])->name('founding.data');
        Route::resource('founding', FoundingController::class)->except('show');

        // Board Expert
        Route::get('board-expert/data', [BoardExpertController::class, 'getData'])->name('board-expert.data');
        Route::resource('board-expert', BoardExpertController::class)->except('show');

        // Portfolio
        Route::get('portfolio/data', [PortfolioController::class, 'getData'])->name('portfolio.data');
        Route::resource('portfolio', PortfolioController::class)->except('show');
    });

    // Image upload for Summernote
    Route::post('upload-image', [UploadController::class, 'uploadImage'])->name('upload-image');
});
