<?php
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\ProfileController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\SocialLoginController;
use App\Http\Controllers\Frontend\BlogController;
use App\Http\Controllers\Frontend\BookingController;
use App\Http\Controllers\Frontend\CheckoutController;
use App\Http\Controllers\Frontend\EventController;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\HomestayController;
use App\Http\Controllers\Frontend\PackageController;
use App\Http\Controllers\Frontend\PageController;
use App\Http\Controllers\Frontend\VillageController;
use App\Http\Controllers\MidtransWebhookController;
use App\Http\Controllers\SitemapController;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Session;

// Public
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/sitemap.xml', [SitemapController::class, 'index']);
Route::get('/robots.txt', [SitemapController::class, 'robots']);

Route::get('/locale/{locale}', function ($locale) {
    if (in_array($locale, ['en', 'id'])) {
        Session::put('locale', $locale);
        App::setLocale($locale);
    }
    return redirect(url()->previous('/'));
})->name('locale.switch');

// Static Pages
Route::get('/services', [PageController::class, 'services'])->name('services');
Route::get('/faq', [PageController::class, 'faq'])->name('faq');
Route::get('/terms', [PageController::class, 'terms'])->name('terms');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::get('/company-profile', [PageController::class, 'companyProfile'])->name('company-profile');
Route::get('/our-team', [PageController::class, 'ourTeam'])->name('our-team');
Route::get('/our-partner', [PageController::class, 'ourPartner'])->name('our-partner');
Route::get('/v-founding', [PageController::class, 'founding'])->name('founding');
Route::get('/v-board', [PageController::class, 'boardExpert'])->name('board-expert');
Route::get('/v-portfolio', [PageController::class, 'portfolio'])->name('portfolio');
Route::get('/surat/{id}', [PageController::class, 'certificate'])->name('certificate');
Route::get('/search', [PageController::class, 'search'])->name('search');

// Events
Route::prefix('events')->name('events.')->group(function () {
    Route::get('/', [EventController::class, 'index'])->name('index');
    Route::get('/{slug}', [EventController::class, 'show'])->name('show');
    Route::post('/{id}/check-availability', [EventController::class, 'checkAvailability'])->name('check-availability');
});

// Homestays
Route::prefix('homestays')->name('homestays.')->group(function () {
    Route::get('/', [HomestayController::class, 'index'])->name('index');
    Route::get('/{slug}', [HomestayController::class, 'show'])->name('show');
    Route::post('/calculate-price', [HomestayController::class, 'calculatePrice'])->name('calculate-price');
});

// Tour Packages
Route::prefix('tour-packages')->name('packages.')->group(function () {
    Route::get('/', [PackageController::class, 'index'])->name('index');
    Route::get('/{slug}', [PackageController::class, 'show'])->name('show');
});

// Blog
Route::prefix('blog')->name('blog.')->group(function () {
    Route::get('/', [BlogController::class, 'index'])->name('index');
    Route::get('/{slug}', [BlogController::class, 'show'])->name('show');
    Route::get('/category/{slug}', [BlogController::class, 'category'])->name('category');
    Route::get('/tag/{slug}', [BlogController::class, 'tag'])->name('tag');
    Route::post('/{id}/like', [BlogController::class, 'like'])->middleware('auth')->name('like');
});

// Villages
Route::prefix('villages')->name('villages.')->group(function () {
    Route::get('/', [VillageController::class, 'index'])->name('index');
    Route::get('/{slug}', [VillageController::class, 'show'])->name('show');
});

// Bookings
Route::prefix('bookings')->name('bookings.')->group(function () {
    Route::post('/events/{id}', [BookingController::class, 'storeEvent'])->name('store.event');
    Route::post('/homestays/{id}', [BookingController::class, 'storeHomestay'])->name('store.homestay');
    Route::post('/packages/{id}', [BookingController::class, 'storePackage'])->name('store.package');
    Route::get('/{ref}/success', [BookingController::class, 'success'])->name('success');
    
    Route::middleware('auth')->group(function () {
        Route::get('/', [BookingController::class, 'myBookings'])->name('my');
        Route::get('/{ref}', [BookingController::class, 'show'])->name('show');
    });
})->middleware('throttle:10,1');

// Checkout
Route::get('/checkout/{ref}', [CheckoutController::class, 'show'])->name('checkout');

// Midtrans Webhook (no CSRF)
Route::post('/midtrans/webhook', [MidtransWebhookController::class, 'handle']);

// Auth Routes (guest)
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->middleware('throttle:5,1');
    Route::get('/register', [RegisterController::class, 'showForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);
    Route::get('/auth/google', [SocialLoginController::class, 'redirectGoogle'])->name('auth.google');
    Route::get('/auth/google/callback', [SocialLoginController::class, 'callbackGoogle']);
    Route::get('/auth/facebook', [SocialLoginController::class, 'redirectFacebook'])->name('auth.facebook');
    Route::get('/auth/facebook/callback', [SocialLoginController::class, 'callbackFacebook']);
    
    // Password reset
    Route::get('/forgot-password', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
    Route::post('/forgot-password', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.email');
    Route::get('/reset-password/{token}', [ForgotPasswordController::class, 'showResetForm'])->name('password.reset');
});

// Auth Routes (authenticated)
Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
});
