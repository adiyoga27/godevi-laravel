================================================================================
  GODEVI - COMPLETE LARAVEL PROJECT PROMPT
  Platform Wisata Desa Berbasis Bali
  Versi: 2.0 (Migrasi dari kktk6246_godevi)
  Dibuat: 2026
================================================================================

CARA PENGGUNAAN:
  Gunakan prompt ini di Claude Projects atau AI coding assistant.
  Kerjakan per bagian / per step, jangan sekaligus.
  Contoh: "Kerjakan BAGIAN 1 dan BAGIAN 2 dulu"

================================================================================
BAGIAN 1 — PROJECT OVERVIEW & TECH STACK
================================================================================

You are an expert Laravel developer. Build a complete, production-ready Laravel
web application called GODEVI — a tourism village platform based in Bali,
Indonesia. This is a migration and rebuild from an existing system (godevi.com).

The platform allows tourists to discover Balinese villages, book events, tour
packages, and homestays, read travel blogs, and pay online via Midtrans.

-----------------------------------------------------------------------
TECH STACK (STRICT — DO NOT DEVIATE)
-----------------------------------------------------------------------

Backend:
  - Laravel 11.x (latest stable)
  - PHP 8.2+
  - MySQL 8.0+ / MariaDB 10.6+

Frontend - PUBLIC PAGES:
  - Blade templating engine ONLY (no Vue, no React, no Alpine.js)
  - Custom lightweight CSS (no Tailwind, no Bootstrap on frontend)
  - NO npm / NO Node.js dependencies whatsoever
  - All assets via CDN only
  - Focus: fast, SEO-friendly, minimal JS

Frontend - ADMIN PANEL:
  - Bootstrap 5.3 via CDN (jsDelivr)
  - Bootstrap Icons via CDN
  - jQuery 3.7 via CDN
  - DataTables.js + Bootstrap5 integration via CDN
  - Chart.js via CDN
  - SweetAlert2 via CDN
  - Toastr.js via CDN

Payment:
  - Midtrans Snap (snap.js via CDN)
  - veritrans/midtrans-php via Composer

Authentication:
  - Laravel session-based auth (NO API tokens for web)
  - Laravel Socialite (Google OAuth2 + Facebook OAuth)
  - Spatie Laravel Permission (roles & permissions)

Packages (Composer):
  - spatie/laravel-permission
  - spatie/laravel-activitylog
  - spatie/laravel-sitemap
  - yajra/laravel-datatables-oracle
  - veritrans/midtrans-php
  - intervention/image-laravel
  - laravel/socialite

-----------------------------------------------------------------------
ROLES & PERMISSIONS
-----------------------------------------------------------------------

1. ADMIN (role: admin)
   - Full CRUD: Events, Homestay, Tour Packages, Blog Posts
   - Manage all bookings (view, confirm, cancel)
   - Manage users (create, edit, assign roles)
   - View transaction/payment logs
   - Dashboard with statistics & charts
   - Manage site settings
   - All admin views: Bootstrap 5, responsive
   - All data tables: DataTables server-side AJAX

2. VILLAGER (role: villager)
   - Manage own Events, Homestay, Tour Packages, Blog Posts
   - View own booking reports
   - Edit village profile
   - Cannot manage other villages' content

3. CUSTOMER / GUEST (role: customer)
   - Browse all public pages
   - Make bookings
   - Login/Register via Email, Google, Facebook
   - View own booking history
   - Write reviews (after booking)

-----------------------------------------------------------------------
MULTILINGUAL SUPPORT
-----------------------------------------------------------------------

  - Default language: English (en)
  - Secondary language: Indonesian (id)
  - Use translation tables for: Events, Homestay, Packages
  - Use Laravel's built-in lang files for UI strings
  - Language switcher in header
  - hreflang meta tags for SEO

================================================================================
BAGIAN 2 — FITUR LENGKAP
================================================================================

-----------------------------------------------------------------------
FEATURE 1: BOOKING EVENT
-----------------------------------------------------------------------

Frontend Pages:
  GET  /events                    → List all events (paginated, filterable)
  GET  /events/{slug}             → Event detail page
  POST /bookings/events/{id}      → Submit booking form

Event Listing Page (/events):
  - Card grid layout (3 cols desktop, 2 tablet, 1 mobile)
  - Filter by: category, date range, price range, village
  - Search by name
  - Pagination (12 per page)
  - Schema.org/Event JSON-LD per card
  - Lazy load images

Event Detail Page (/events/{slug}):
  - Hero image with title overlay
  - Event info: date, duration, location, price, capacity
  - Rich description (HTML)
  - Itinerary section
  - Inclusion/Exclusion list
  - Gallery images
  - Related events
  - Booking form (inline on right side, desktop)
  - Reviews section

Booking Form Fields:
  - Name (required)
  - Email (required)
  - Phone (required)
  - Number of tickets / pax (required, min 1)
  - Booking date (for multi-date events)
  - Special notes (optional)
  - AJAX: real-time total price calculation
  - AJAX: availability check on pax change

Admin - Event Management (/admin/events):
  Table columns (DataTables AJAX):
    ID | Name | Category | Village | Date | Price | Status | Actions
  
  Create/Edit Form fields:
    - Village (select, if villager: auto-assigned)
    - Category (select + create new)
    - Name (auto-generates slug)
    - Slug (editable)
    - Description (rich textarea — no WYSIWYG, clean HTML)
    - Price (number)
    - Discount (number, can be 0)
    - Location (text)
    - Date Event (datetime picker)
    - Duration (text, e.g. "3 Days")
    - Itinerary (textarea HTML)
    - Inclusion (textarea HTML)
    - Exclusion (textarea HTML)
    - Capacity (max pax, integer)
    - Is Free (toggle)
    - Is Active (toggle)
    - Banner Image (file upload, max 2MB, auto WebP)
    - Gallery Images (multiple upload, max 5MB each)
    - Meta Title (SEO)
    - Meta Description (SEO, max 160 chars, counter)
    - Translation Tab: Indonesian version of all text fields

Admin - Event Bookings (/admin/bookings/events):
  Table columns (DataTables AJAX):
    Ref | Customer | Event | Pax | Total | Status | Date | Actions
  Filters: status, date range, village
  Actions: View detail, Confirm, Cancel, Export PDF

-----------------------------------------------------------------------
FEATURE 2: BOOKING TOUR PACKAGE
-----------------------------------------------------------------------

Frontend Pages:
  GET  /tour-packages              → List all packages
  GET  /tour-packages/{slug}       → Package detail
  POST /bookings/packages/{id}     → Submit booking

Package Listing (/tour-packages):
  - Filter: category, duration, price range, village, pax
  - Sort: price asc/desc, rating, newest
  - Search

Package Detail (/tour-packages/{slug}):
  - Hero gallery (carousel, pure CSS/JS vanilla)
  - Price per person
  - Duration, min/max persons
  - Rich description
  - Itineraries (day-by-day)
  - Inclusions / Exclusions
  - Terms & Conditions
  - Preparation tips
  - Reviews with average rating
  - Booking form

Booking Form Fields:
  - Name, Email, Phone
  - Tour Date (date picker)
  - Number of Persons (min: package.min_persons)
  - AJAX: total = persons × price
  - Special notes

Admin - Package Management (/admin/packages):
  Form fields (same pattern as events plus):
    - Min Persons
    - Max Persons
    - Itineraries (text)
    - Terms (text)
    - Preparation (text)
    - Exclusion (text)

-----------------------------------------------------------------------
FEATURE 3: BOOKING HOMESTAY
-----------------------------------------------------------------------

Frontend Pages:
  GET  /homestays                  → List all homestays
  GET  /homestays/{slug}           → Homestay detail
  POST /bookings/homestays/{id}    → Submit booking

Homestay Listing (/homestays):
  - Search by check-in / check-out dates (availability filter via AJAX)
  - Filter: category, price range, village, is_breakfast, facilities
  - Cards showing price per night

Homestay Detail (/homestays/{slug}):
  - Photo gallery
  - Price per night
  - Max guests
  - Check-in / Check-out time
  - Facilities list (icons)
  - Additional activities
  - Owner info
  - Location with Google Maps embed
  - Availability checker (AJAX)
  - Booking form

Booking Form Fields:
  - Name, Email, Phone
  - Check-in Date (date picker)
  - Check-out Date (date picker, must be after check-in)
  - Number of Guests (max: homestay.max_guests)
  - AJAX: nights = checkout - checkin, total = nights × price
  - Special notes

Admin - Homestay Management (/admin/homestays):
  Additional fields:
    - Owner Name
    - Check-in Time (e.g. "14:00 WITA")
    - Check-out Time (e.g. "12:00 WITA")
    - Facilities (comma-separated or JSON)
    - Max Guests
    - Is Breakfast Included (toggle)
    - Additional Activities (textarea)
    - Google Maps Embed Code (textarea)
    - Map Latitude / Longitude (for SEO LocalBusiness schema)

-----------------------------------------------------------------------
FEATURE 4: BLOG
-----------------------------------------------------------------------

Frontend Pages:
  GET  /blog                       → Blog listing
  GET  /blog/{slug}                → Blog post detail
  GET  /blog/category/{slug}       → Posts by category
  GET  /blog/tag/{slug}            → Posts by tag

Blog Listing (/blog):
  - Featured post (latest published, hero style)
  - Grid of posts (3 cols desktop)
  - Sidebar: categories, recent posts, tags cloud
  - Pagination (9 per page)
  - Search

Blog Post Detail (/blog/{slug}):
  - Hero featured image
  - Title, author, date, category, tags
  - Rich HTML content
  - Social share buttons (native share API, no tracking JS)
  - Like button (AJAX, requires login)
  - Comments section (with moderation)
  - Related posts (same category, 3 posts)
  - Schema.org/BlogPosting JSON-LD

Admin - Blog Management (/admin/blog):
  Form fields:
    - Title (auto-generates slug)
    - Slug (editable)
    - Category (select + create)
    - Tags (multi-select + create)
    - Excerpt (textarea, max 300 chars)
    - Content (rich textarea / basic HTML)
    - Featured Image (upload, max 2MB)
    - Village (optional, for village-specific posts)
    - Status (Draft / Published / Archived)
    - Published At (datetime, schedule publishing)
    - Meta Title (SEO)
    - Meta Description (SEO, max 160 chars)
    - OG Image (optional, defaults to featured_image)

-----------------------------------------------------------------------
FEATURE 5: CHECKOUT WITH MIDTRANS
-----------------------------------------------------------------------

Checkout Flow:
  1. User fills booking form → validate server-side
  2. Save booking with status: pending, generate booking_ref (e.g. EVT-2026-001)
  3. Create Midtrans transaction, get snap_token
  4. Redirect to /checkout/{booking_ref}
  5. Page loads Snap.js, auto-popup payment window
  6. On success: Midtrans calls POST /midtrans/webhook
  7. Webhook verifies signature, updates booking to paid
  8. Send confirmation email (queued)
  9. Redirect to /bookings/{booking_ref}/success

Booking Reference Format:
  EVT-{YEAR}-{SEQUENCE}   → e.g. EVT-2026-00001
  HST-{YEAR}-{SEQUENCE}   → e.g. HST-2026-00001
  PKG-{YEAR}-{SEQUENCE}   → e.g. PKG-2026-00001

Midtrans Configuration:
  - Use Snap API (not Core API)
  - Enable payment methods: Credit Card, BCA/BNI/BRI VA, GoPay, OVO, QRIS
  - Sandbox for development, Production for live
  - Expiry: 24 hours

Webhook Handler (/midtrans/webhook):
  - Exclude from CSRF (add to VerifyCsrfToken $except)
  - Verify signature: hash('sha512', $order_id.$status_code.$gross_amount.$server_key)
  - Idempotency: check payments.is_processed before processing
  - Update booking.payment_status based on transaction_status:
      capture/settlement → paid
      pending           → pending
      deny/cancel       → cancelled
      expire            → expired
      refund            → refunded
  - Dispatch SendBookingConfirmationEmail job (queued)

Checkout Page (/checkout/{booking_ref}):
  - Summary: item name, date, pax, price breakdown
  - Customer info display
  - "Pay Now" button → triggers snap.pay(token)
  - Loading indicator during payment
  - Error handling (show message if payment fails)

Success Page (/bookings/{booking_ref}/success):
  - Booking reference number (large, prominent)
  - Booking details summary
  - "Download Ticket" button (generates simple PDF)
  - "Back to Home" button
  - Auto-send confirmation email

-----------------------------------------------------------------------
FEATURE 6: AUTHENTICATION
-----------------------------------------------------------------------

Routes:
  GET  /login
  POST /login
  GET  /register
  POST /register
  POST /logout
  GET  /password/reset
  POST /password/email
  GET  /auth/google
  GET  /auth/google/callback
  GET  /auth/facebook
  GET  /auth/facebook/callback
  GET  /profile
  PUT  /profile
  GET  /bookings                  → Customer booking history

Login/Register Page:
  - Email + Password form
  - "Login with Google" button
  - "Login with Facebook" button
  - Remember Me checkbox
  - Forgot Password link

Social Login Flow:
  1. Redirect to provider
  2. Callback: get user info from provider
  3. Find user by email → link social account
  4. Or create new user with role: customer
  5. Auto-verify email for social logins
  6. Redirect to intended URL or /profile

Profile Page (/profile):
  - Edit name, phone, country, address, avatar
  - Change password (only for non-social users)
  - View linked social accounts
  - My bookings list (paginated)

-----------------------------------------------------------------------
FEATURE 7: VILLAGE PROFILE
-----------------------------------------------------------------------

Frontend:
  GET  /villages                   → All villages listing
  GET  /villages/{slug}            → Village profile page

Village Page:
  - Hero image + village name
  - Description (EN/ID toggle)
  - Village stats (total events, homestays, packages)
  - Events by this village
  - Homestays by this village
  - Tour packages by this village
  - Blog posts by this village
  - Map embed
  - Contact info
  - Schema.org/TouristAttraction + LocalBusiness JSON-LD

Admin - Village Management (/admin/villages):
  - Edit own village profile (villager role)
  - Admin can manage all villages
  - Bank account settings

================================================================================
BAGIAN 3 — SEO REQUIREMENTS (CRITICAL)
================================================================================

-----------------------------------------------------------------------
MANDATORY SEO ON EVERY PUBLIC PAGE
-----------------------------------------------------------------------

<head> tags required on every page:
  <title>{Page Title} | GODEVI - Discover Authentic Bali Villages</title>
  <meta name="description" content="{unique description max 160 chars}">
  <link rel="canonical" href="{absolute URL}">
  
  <!-- Open Graph -->
  <meta property="og:title" content="{title}">
  <meta property="og:description" content="{description}">
  <meta property="og:image" content="{absolute image URL}">
  <meta property="og:url" content="{absolute URL}">
  <meta property="og:type" content="website|article|...">
  <meta property="og:site_name" content="GODEVI">
  
  <!-- Twitter Card -->
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="{title}">
  <meta name="twitter:description" content="{description}">
  <meta name="twitter:image" content="{absolute image URL}">

-----------------------------------------------------------------------
JSON-LD STRUCTURED DATA (per page type)
-----------------------------------------------------------------------

Homepage:
  Schema.org/Organization
  Schema.org/WebSite (with SearchAction sitelinks searchbox)

Event Pages:
  Schema.org/Event {
    name, description, startDate, endDate, location{@type: Place},
    image, url, organizer, offers{price, priceCurrency}
  }

Tour Package Pages:
  Schema.org/TouristAttraction + Schema.org/Product {
    name, description, image, offers, aggregateRating
  }

Homestay Pages:
  Schema.org/LodgingBusiness {
    name, description, address, geo, telephone,
    checkinTime, checkoutTime, priceRange, image,
    amenityFeature[], aggregateRating
  }

Blog Post Pages:
  Schema.org/BlogPosting {
    headline, description, image, author{@type: Person},
    datePublished, dateModified, publisher{@type: Organization},
    mainEntityOfPage
  }

Village Pages:
  Schema.org/TouristDestination + LocalBusiness

Breadcrumbs (all pages):
  Schema.org/BreadcrumbList

-----------------------------------------------------------------------
SEO SERVICE CLASS
-----------------------------------------------------------------------

Create: app/Services/SeoService.php

```php
<?php
namespace App\Services;

class SeoService
{
    protected array $data = [];

    public function set(
        string $title,
        string $description,
        ?string $image = null,
        string $type = 'website',
        array $jsonLd = []
    ): void {
        $this->data = [
            'title'       => $title . ' | GODEVI',
            'description' => substr(strip_tags($description), 0, 160),
            'image'       => $image ? asset('storage/' . $image) : asset('images/og-default.jpg'),
            'url'         => url()->current(),
            'type'        => $type,
            'jsonLd'      => $jsonLd,
        ];
        view()->share('seo', $this->data);
    }
}
```

Register in AppServiceProvider:
  app()->singleton(SeoService::class);

Use in every controller method:
  $this->seo->set('Event Title', 'Description...', 'path/to/image.jpg', 'website', [...]);

-----------------------------------------------------------------------
TECHNICAL SEO
-----------------------------------------------------------------------

Routes to implement:
  GET /sitemap.xml               → Auto-generated XML sitemap
  GET /robots.txt                → robots.txt file

Sitemap includes:
  - All published events (priority 0.8)
  - All active homestays (priority 0.8)
  - All active packages (priority 0.8)
  - All published blog posts (priority 0.7)
  - All village pages (priority 0.9)
  - Static pages: home, about, contact (priority 1.0)

robots.txt:
  User-agent: *
  Allow: /
  Disallow: /admin/
  Disallow: /checkout/
  Disallow: /bookings/
  Sitemap: https://godevi.com/sitemap.xml

Image SEO:
  - ALL <img> tags MUST have descriptive alt attributes
  - Use loading="lazy" on all images below the fold
  - Serve WebP format with JPG/PNG fallback using <picture>
  - Store WebP versions in storage alongside originals

URL Structure:
  /events/{slug}                  ✓ Good
  /tour-packages/{slug}           ✓ Good
  /homestays/{slug}               ✓ Good
  /blog/{slug}                    ✓ Good
  /villages/{slug}                ✓ Good

Pagination SEO:
  - /blog?page=2 → <link rel="canonical"> to base URL
  - Add rel="prev" and rel="next" for pagination
  - Do NOT index page 2+ of listings

Core Web Vitals Targets:
  - LCP < 2.5s (optimize hero images, preload critical CSS)
  - CLS < 0.1 (define image dimensions in HTML)
  - FID/INP < 100ms (minimal JS)

================================================================================
BAGIAN 4 — PERFORMANCE REQUIREMENTS
================================================================================

-----------------------------------------------------------------------
DATABASE PERFORMANCE
-----------------------------------------------------------------------

Eager Loading (MANDATORY — no N+1 queries):
  // Bad:
  $events = Event::all();
  foreach($events as $event) { echo $event->category->name; } // N+1!
  
  // Good:
  $events = Event::with(['category', 'village', 'images'])->get();

Required indexes (see migration specs in BAGIAN 6):
  - All slug columns: UNIQUE index
  - All status/is_active columns: index
  - All foreign key columns: index
  - bookings: composite index on (bookable_type, bookable_id, payment_status)
  - blog_posts: composite index on (status, published_at)
  - events: composite index on (is_active, date_event)

Query Optimization:
  - Use select() to only fetch needed columns in listings
  - Use paginate() instead of get() on all listings
  - Cache category/village lists (rarely change)
  - Cache homepage featured content (15 min TTL)

-----------------------------------------------------------------------
CACHING STRATEGY
-----------------------------------------------------------------------

Use Laravel Cache (file driver default, Redis for production):

  // Homepage data
  Cache::remember('homepage_featured', 900, fn() => ...);
  
  // Category lists (menus)
  Cache::remember('event_categories', 3600, fn() => ...);
  Cache::remember('homestay_categories', 3600, fn() => ...);
  
  // Individual pages
  Cache::remember("event_{$slug}", 1800, fn() => ...);
  
  // Bust cache on save:
  Event::saved(fn($e) => Cache::forget("event_{$e->slug}"));

-----------------------------------------------------------------------
IMAGE OPTIMIZATION
-----------------------------------------------------------------------

On every image upload:
  1. Validate MIME type server-side (finfo, not just extension)
  2. Rename to UUID: Str::uuid() . '.jpg'
  3. Store original in storage/app/public/uploads/{type}/original/
  4. Generate WebP: storage/app/public/uploads/{type}/webp/
  5. Generate thumbnail (400×300): storage/app/public/uploads/{type}/thumb/
  6. Store path in database (relative, no full URL)

Use Intervention Image:
  use Intervention\Image\Laravel\Facades\Image;
  
  $image = Image::read($file)->encode(new WebpEncoder(quality: 85));
  $image->save(storage_path('app/public/uploads/events/webp/' . $filename));

Blade template for images:
  <picture>
    <source srcset="{{ asset('storage/uploads/events/webp/' . $img) }}" type="image/webp">
    <img src="{{ asset('storage/uploads/events/original/' . $img) }}"
         alt="{{ $event->name }} - {{ $event->location }}"
         loading="lazy"
         width="800" height="450">
  </picture>

-----------------------------------------------------------------------
ADMIN PERFORMANCE — DataTables AJAX
-----------------------------------------------------------------------

All admin tables MUST use server-side DataTables:

Controller method example:
  public function getData(Request $request)
  {
      $query = Event::with(['category', 'village'])
                    ->select(['id','name','slug','category_id','village_id',
                              'date_event','price','is_active','created_at']);
      
      return DataTables::of($query)
          ->addColumn('action', function($row) {
              return view('admin.events._actions', ['row' => $row])->render();
          })
          ->editColumn('is_active', fn($row) => $row->is_active ? 
              '<span class="badge bg-success">Active</span>' : 
              '<span class="badge bg-secondary">Inactive</span>')
          ->rawColumns(['action', 'is_active'])
          ->make(true);
  }

Blade JS initialization:
  $('#eventsTable').DataTable({
      processing: true,
      serverSide: true,
      ajax: '{{ route("admin.events.data") }}',
      columns: [
          { data: 'id', width: '5%' },
          { data: 'name' },
          { data: 'category.name' },
          { data: 'date_event' },
          { data: 'price' },
          { data: 'is_active', orderable: false },
          { data: 'action', orderable: false, searchable: false }
      ],
      order: [[0, 'desc']],
      pageLength: 25
  });

-----------------------------------------------------------------------
FRONT-END PERFORMANCE
-----------------------------------------------------------------------

  - All JS at bottom of <body> (except critical inline)
  - CSS in <head>, only what's needed
  - Preload hero images: <link rel="preload" as="image" href="...">
  - Defer non-critical scripts: <script defer src="...">
  - No jQuery on public frontend (pure vanilla JS only)
  - Use Intersection Observer for lazy loading (no library)
  - HTTP/2 friendly (multiple small CDN assets fine)
  - Total page weight target: < 300KB initial load (excl. images)

================================================================================
BAGIAN 5 — CYBERSECURITY REQUIREMENTS
================================================================================

-----------------------------------------------------------------------
1. INPUT VALIDATION (MANDATORY)
-----------------------------------------------------------------------

  Create Form Request class for EVERY form:
  php artisan make:request StoreEventBookingRequest

  Example:
  class StoreEventBookingRequest extends FormRequest
  {
      public function authorize(): bool { return true; }
      
      public function rules(): array
      {
          return [
              'name'         => ['required', 'string', 'max:191', 'min:2'],
              'email'        => ['required', 'email:rfc,dns', 'max:191'],
              'phone'        => ['required', 'string', 'regex:/^[0-9+\-\s]{8,20}$/'],
              'pax'          => ['required', 'integer', 'min:1', 'max:100'],
              'booking_date' => ['required', 'date', 'after_or_equal:today'],
              'special_note' => ['nullable', 'string', 'max:500'],
          ];
      }
  }

-----------------------------------------------------------------------
2. CSRF PROTECTION
-----------------------------------------------------------------------

  - @csrf on ALL forms (no exceptions)
  - Midtrans webhook route excluded in:
    app/Http/Middleware/VerifyCsrfToken.php → $except = ['/midtrans/webhook']
  - AJAX requests must include X-CSRF-TOKEN header

-----------------------------------------------------------------------
3. RATE LIMITING
-----------------------------------------------------------------------

  In RouteServiceProvider or routes/web.php:
  
  // Login attempts
  Route::middleware('throttle:5,1')->group(function() {
      Route::post('/login', [AuthController::class, 'login']);
  });
  
  // Booking form submissions  
  Route::middleware('throttle:10,1')->group(function() {
      Route::post('/bookings/*', ...);
  });
  
  // Password reset
  Route::middleware('throttle:3,5')->group(function() {
      Route::post('/password/email', ...);
  });

-----------------------------------------------------------------------
4. SQL INJECTION PREVENTION
-----------------------------------------------------------------------

  - ALWAYS use Eloquent ORM or Query Builder with bindings
  - NEVER use raw DB::statement() with user input
  - If raw query needed:
    DB::select('SELECT * FROM events WHERE id = ?', [$id]);  // OK
    DB::select("SELECT * FROM events WHERE id = $id");       // NEVER!

-----------------------------------------------------------------------
5. XSS PREVENTION
-----------------------------------------------------------------------

  In Blade templates:
    {{ $variable }}      → Auto-escaped (SAFE, use this always)
    {!! $html !!}        → RAW HTML (ONLY for admin-controlled content)
  
  For user-submitted content that might contain HTML:
    use Illuminate\Support\Str;
    $clean = strip_tags($userInput, '<p><br><ul><li><strong><em>');
  
  For admin HTML fields (description, content):
    - Use {!! $event->description !!} ONLY when source is admin
    - Never use {!! !!} for customer-submitted fields

-----------------------------------------------------------------------
6. FILE UPLOAD SECURITY
-----------------------------------------------------------------------

  Validate uploads server-side:
  
  'image' => [
      'required',
      'file',
      'mimes:jpeg,jpg,png,webp',   // whitelist only
      'max:2048',                   // 2MB max
      function($attr, $value, $fail) {
          // Verify actual MIME type (not just extension)
          $finfo = finfo_open(FILEINFO_MIME_TYPE);
          $mime = finfo_file($finfo, $value->getRealPath());
          $allowed = ['image/jpeg', 'image/png', 'image/webp'];
          if (!in_array($mime, $allowed)) {
              $fail('Invalid file type detected.');
          }
      }
  ]
  
  Storage:
  - Store ONLY in storage/app/public/ (symlinked)
  - NEVER store uploads in public/ directory directly
  - Rename all files to UUID (never use original filename)
  - Never execute uploaded files

-----------------------------------------------------------------------
7. AUTHENTICATION SECURITY
-----------------------------------------------------------------------

  Session configuration (config/session.php):
    'secure'    => env('SESSION_SECURE', true),    // HTTPS only
    'http_only' => true,                           // No JS access
    'same_site' => 'lax',                          // CSRF protection

  Password requirements:
    'password' => ['required', 'min:8', 'confirmed',
                   Password::min(8)
                       ->mixedCase()
                       ->numbers()]

  Login brute force protection:
    - Rate limit: 5 attempts per minute per IP
    - Lock account after 10 failed attempts (15 min)
    - Log all failed login attempts to activity_log

-----------------------------------------------------------------------
8. SECURITY HEADERS MIDDLEWARE
-----------------------------------------------------------------------

  Create: app/Http/Middleware/SecurityHeaders.php
  
  public function handle(Request $request, Closure $next)
  {
      $response = $next($request);
      
      $response->headers->set('X-Frame-Options', 'SAMEORIGIN');
      $response->headers->set('X-Content-Type-Options', 'nosniff');
      $response->headers->set('X-XSS-Protection', '1; mode=block');
      $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
      $response->headers->set('Permissions-Policy', 
          'camera=(), microphone=(), geolocation=(self)');
      $response->headers->set('Content-Security-Policy',
          "default-src 'self'; " .
          "script-src 'self' 'unsafe-inline' cdn.jsdelivr.net *.midtrans.com; " .
          "style-src 'self' 'unsafe-inline' cdn.jsdelivr.net fonts.googleapis.com; " .
          "img-src 'self' data: *.googleusercontent.com graph.facebook.com; " .
          "font-src 'self' fonts.gstatic.com cdn.jsdelivr.net; " .
          "frame-src 'none'; " .
          "connect-src 'self' *.midtrans.com;");
      
      // Remove version disclosure
      header_remove('X-Powered-By');
      $response->headers->remove('X-Powered-By');
      
      return $response;
  }
  
  Register in bootstrap/app.php:
  ->withMiddleware(function (Middleware $middleware) {
      $middleware->append(SecurityHeaders::class);
  })

-----------------------------------------------------------------------
9. MIDTRANS WEBHOOK SECURITY
-----------------------------------------------------------------------

  ALWAYS verify signature before processing:
  
  public function webhook(Request $request)
  {
      $payload = $request->all();
      
      // Verify signature
      $expectedSignature = hash('sha512', 
          $payload['order_id'] . 
          $payload['status_code'] . 
          $payload['gross_amount'] . 
          config('midtrans.server_key')
      );
      
      if ($expectedSignature !== $payload['signature_key']) {
          return response()->json(['error' => 'Invalid signature'], 403);
      }
      
      // Idempotency check
      $payment = Payment::where('order_id', $payload['order_id'])->first();
      if ($payment && $payment->is_processed) {
          return response()->json(['status' => 'already_processed'], 200);
      }
      
      // Process payment...
  }

-----------------------------------------------------------------------
10. ADDITIONAL SECURITY
-----------------------------------------------------------------------

  Mass Assignment Protection (EVERY model must have):
    protected $fillable = [...]; // explicit whitelist
    // OR
    protected $guarded = ['id']; // never use $guarded = []
  
  Admin Route Protection:
    Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(...)
    Route::middleware(['auth', 'role:admin|villager'])->group(...)
  
  .env Security:
    - NEVER commit .env to git
    - APP_DEBUG=false in production
    - APP_ENV=production in production
    - Use strong APP_KEY (php artisan key:generate)
  
  Sensitive Data in Logs:
    - Never log passwords, tokens, payment data
    - Mask card numbers in activity logs

================================================================================
BAGIAN 6 — DATABASE MIGRATIONS
================================================================================

NOTE: Ini adalah perbaikan total dari database lama kktk6246_godevi.
Semua typo diperbaiki, struktur dinormalisasi, security ditingkatkan.

MASALAH DATABASE LAMA YANG DIPERBAIKI:
  1. users.role_id konflik dengan Spatie model_has_roles → hapus role_id
  2. Typo: interary → itinerary, itenaries → itineraries, disc → discount
  3. payment_status terlalu terbatas → tambah: paid, expired, refunded
  4. Tidak ada tabel gallery/images → buat polymorphic images table
  5. transaction tidak punya relasi ke booking → tambah booking_id FK
  6. Blog (post) tidak ada SEO fields, kategori, tags
  7. homestay booking tidak ada check_in/check_out date yang proper
  8. transaction.signature_key terlalu pendek (varchar 225) → pakai TEXT
  9. Tidak ada UNIQUE constraint pada slug
  10. liked_by sebagai JSON di post → buat tabel blog_post_likes
  11. Tidak ada tabel notifications
  12. packages.review desimal biasa → buat tabel reviews polymorphic
  13. 3 tabel order terpisah → 1 tabel bookings polymorphic

-----------------------------------------------------------------------
MIGRATION FILES (urutan wajib diikuti)
-----------------------------------------------------------------------

=== 001_create_users_table ===

Schema::create('users', function (Blueprint $table) {
    $table->id();
    $table->string('name');
    $table->string('email')->unique();
    $table->timestamp('email_verified_at')->nullable();
    $table->string('password')->nullable();        // null for social-only
    $table->string('avatar')->nullable();
    $table->string('phone', 20)->nullable();
    $table->string('country', 100)->nullable();
    $table->text('address')->nullable();
    $table->boolean('is_active')->default(true);
    $table->rememberToken();
    $table->timestamps();
    $table->softDeletes();
    // Indexes
    $table->index('email');
    $table->index('is_active');
});

=== 002_create_social_accounts_table ===
(BARU - pisahkan dari tabel users)

Schema::create('social_accounts', function (Blueprint $table) {
    $table->id();
    $table->foreignId('user_id')->constrained()->onDelete('cascade');
    $table->string('provider', 30);             // google, facebook
    $table->string('provider_id');
    $table->string('provider_token', 500)->nullable();
    $table->string('provider_refresh_token', 500)->nullable();
    $table->timestamps();
    // Constraints
    $table->unique(['provider', 'provider_id']);
    $table->index('user_id');
});

=== 003_create_village_details_table ===

Schema::create('village_details', function (Blueprint $table) {
    $table->id();
    $table->foreignId('user_id')->constrained()->onDelete('cascade');
    $table->string('village_name');
    $table->string('slug')->unique();
    $table->text('description')->nullable();
    $table->text('description_id')->nullable();   // Indonesian version
    $table->text('village_address')->nullable();
    $table->decimal('lat', 10, 8)->nullable();    // was text, now proper decimal
    $table->decimal('lng', 11, 8)->nullable();    // was text, now proper decimal
    $table->string('contact_person')->nullable();
    $table->string('default_img')->nullable();
    $table->string('meta_title')->nullable();
    $table->string('meta_description', 160)->nullable();
    $table->boolean('is_active')->default(true);
    $table->timestamps();
    $table->softDeletes();
    // Indexes
    $table->index('slug');
    $table->index('is_active');
});

=== 004_create_bank_accounts_table ===

Schema::create('bank_accounts', function (Blueprint $table) {
    $table->id();
    $table->foreignId('village_id')
          ->nullable()
          ->constrained('village_details')
          ->nullOnDelete();
    $table->string('bank_name', 50);
    $table->string('bank_acc_name');
    $table->string('bank_acc_no', 50);
    $table->boolean('is_active')->default(true);
    $table->timestamps();
    $table->softDeletes();
    $table->index('village_id');
});

=== 005_spatie_permission_tables ===
(Generate dengan: php artisan vendor:publish --provider="Spatie\Permission\PermissionServiceProvider")
Roles yang akan dibuat di seeder:
  - admin
  - villager
  - customer

=== 006_create_category_events_table ===

Schema::create('category_events', function (Blueprint $table) {
    $table->id();
    $table->string('name');
    $table->string('slug')->unique();
    $table->text('description')->nullable();
    $table->boolean('is_active')->default(true);
    $table->timestamps();
    $table->index('slug');
});

=== 007_create_events_table ===
(PERBAIKAN: itinerary, discount, slug unique, capacity, SEO fields)

Schema::create('events', function (Blueprint $table) {
    $table->id();
    $table->foreignId('category_id')->constrained('category_events');
    $table->foreignId('village_id')
          ->nullable()
          ->constrained('village_details')
          ->nullOnDelete();
    $table->string('name', 191);
    $table->string('slug')->unique();             // UNIQUE added
    $table->text('description');
    $table->decimal('price', 12, 2);
    $table->decimal('discount', 12, 2)->default(0); // was 'disc'
    $table->text('location');
    $table->datetime('date_event');
    $table->datetime('date_event_end')->nullable(); // NEW: end date
    $table->string('duration')->nullable();
    $table->text('itinerary')->nullable();         // FIXED: was 'interary'
    $table->text('inclusion')->nullable();
    $table->text('exclusion')->nullable();
    $table->text('additional')->nullable();
    $table->integer('capacity')->nullable();        // NEW: max attendees
    $table->boolean('is_free')->default(false);
    $table->boolean('is_active')->default(false);
    $table->string('default_img')->nullable();
    $table->string('meta_title')->nullable();
    $table->string('meta_description', 160)->nullable();
    $table->timestamps();
    $table->softDeletes();
    // Indexes
    $table->index('slug');
    $table->index(['is_active', 'date_event']);
    $table->index('village_id');
    $table->index('category_id');
});

=== 008_create_event_translations_table ===

Schema::create('event_translations', function (Blueprint $table) {
    $table->id();
    $table->foreignId('event_id')->constrained('events')->onDelete('cascade');
    $table->string('lang', 5);                    // 'en', 'id'
    $table->string('name')->nullable();
    $table->text('description')->nullable();
    $table->text('itinerary')->nullable();         // FIXED typo
    $table->text('inclusion')->nullable();
    $table->text('exclusion')->nullable();
    $table->text('additional')->nullable();
    $table->text('location')->nullable();
    $table->timestamps();
    // Constraints
    $table->unique(['event_id', 'lang']);
    $table->index('event_id');
});

=== 009_create_category_homestay_table ===

Schema::create('category_homestay', function (Blueprint $table) {
    $table->id();
    $table->string('name');
    $table->string('slug')->unique();
    $table->text('description')->nullable();
    $table->boolean('is_active')->default(true);
    $table->timestamps();
    $table->index('slug');
});

=== 010_create_homestay_table ===
(PERBAIKAN: slug unique, price_per_night, discount, max_guests, SEO)

Schema::create('homestay', function (Blueprint $table) {
    $table->id();
    $table->foreignId('category_id')->constrained('category_homestay');
    $table->foreignId('village_id')
          ->nullable()
          ->constrained('village_details')
          ->nullOnDelete();
    $table->string('name', 191);
    $table->string('slug')->unique();
    $table->text('description')->nullable();
    $table->text('location')->nullable();
    $table->decimal('price_per_night', 12, 2);    // was just 'price'
    $table->decimal('discount', 12, 2)->default(0); // was 'disc'
    $table->text('facilities')->nullable();
    $table->boolean('is_breakfast')->default(false);
    $table->text('additional_activities')->nullable();
    $table->string('owner_name', 100);
    $table->string('check_in_time', 20);
    $table->string('check_out_time', 20);
    $table->text('additional_notes')->nullable();
    $table->text('map_embed')->nullable();          // NEW: Google Maps embed
    $table->decimal('map_lat', 10, 8)->nullable();  // NEW: for schema.org
    $table->decimal('map_lng', 11, 8)->nullable();  // NEW: for schema.org
    $table->integer('max_guests')->default(2);      // NEW
    $table->string('default_img')->nullable();
    $table->boolean('is_active')->default(false);
    $table->string('meta_title')->nullable();
    $table->string('meta_description', 160)->nullable();
    $table->timestamps();
    $table->softDeletes();
    // Indexes
    $table->index('slug');
    $table->index(['is_active', 'village_id']);
    $table->index('category_id');
});

=== 011_create_homestay_translations_table ===

Schema::create('homestay_translations', function (Blueprint $table) {
    $table->id();
    $table->foreignId('homestay_id')->constrained('homestay')->onDelete('cascade');
    $table->string('lang', 5);
    $table->string('name')->nullable();
    $table->text('description')->nullable();
    $table->text('location')->nullable();
    $table->text('facilities')->nullable();
    $table->text('additional_activities')->nullable();
    $table->text('additional_notes')->nullable();
    $table->timestamps();
    $table->unique(['homestay_id', 'lang']);
    $table->index('homestay_id');
});

=== 012_create_category_packages_table ===

Schema::create('category_packages', function (Blueprint $table) {
    $table->id();
    $table->string('name');
    $table->string('slug')->unique();
    $table->text('description')->nullable();
    $table->boolean('is_active')->default(true);
    $table->timestamps();
    $table->index('slug');
});

=== 013_create_packages_table ===
(PERBAIKAN: description, itineraries, discount, slug unique, min/max persons)

Schema::create('packages', function (Blueprint $table) {
    $table->id();
    $table->foreignId('category_id')->constrained('category_packages');
    $table->foreignId('village_id')
          ->nullable()
          ->constrained('village_details')
          ->nullOnDelete();
    $table->foreignId('created_by')->constrained('users');
    $table->string('name', 191);
    $table->string('slug')->unique();
    $table->text('description')->nullable();       // was 'desc'
    $table->text('itineraries')->nullable();       // was 'itenaries' (double typo!)
    $table->text('inclusion')->nullable();
    $table->text('exclusion')->nullable();
    $table->text('terms')->nullable();             // was 'term'
    $table->string('duration')->nullable();
    $table->text('preparation')->nullable();
    $table->decimal('price', 12, 2);
    $table->decimal('discount', 12, 2)->default(0); // was 'disc'
    $table->integer('min_persons')->default(1);    // NEW
    $table->integer('max_persons')->nullable();    // NEW
    $table->string('default_img')->nullable();
    $table->boolean('is_active')->default(false);
    $table->string('meta_title')->nullable();
    $table->string('meta_description', 160)->nullable();
    $table->timestamps();
    $table->softDeletes();
    // Indexes
    $table->index('slug');
    $table->index(['is_active', 'village_id']);
    $table->index('category_id');
});

=== 014_create_package_translations_table ===

Schema::create('package_translations', function (Blueprint $table) {
    $table->id();
    $table->foreignId('package_id')->constrained('packages')->onDelete('cascade');
    $table->string('lang', 5);
    $table->string('name')->nullable();
    $table->text('description')->nullable();
    $table->text('itineraries')->nullable();
    $table->text('inclusion')->nullable();
    $table->text('exclusion')->nullable();
    $table->text('terms')->nullable();
    $table->text('preparation')->nullable();
    $table->timestamps();
    $table->unique(['package_id', 'lang']);
});

=== 015_create_images_table ===
(BARU - menggantikan default_img di semua tabel)

Schema::create('images', function (Blueprint $table) {
    $table->id();
    $table->morphs('imageable');                  // imageable_id + imageable_type
    $table->string('path');                        // relative path original
    $table->string('path_webp')->nullable();       // relative path WebP
    $table->string('path_thumb')->nullable();      // relative path thumbnail
    $table->string('alt_text')->nullable();
    $table->boolean('is_default')->default(false);
    $table->integer('sort_order')->default(0);
    $table->timestamps();
    // Indexes
    $table->index(['imageable_type', 'imageable_id']);
    $table->index(['imageable_type', 'imageable_id', 'is_default']);
});

=== 016_create_blog_categories_table ===
(BARU - blog lama tidak ada kategori sama sekali)

Schema::create('blog_categories', function (Blueprint $table) {
    $table->id();
    $table->string('name');
    $table->string('slug')->unique();
    $table->string('color', 7)->nullable();        // hex color for badge
    $table->text('description')->nullable();
    $table->timestamps();
    $table->index('slug');
});

=== 017_create_blog_tags_table ===

Schema::create('blog_tags', function (Blueprint $table) {
    $table->id();
    $table->string('name');
    $table->string('slug')->unique();
    $table->timestamps();
    $table->index('slug');
});

=== 018_create_blog_posts_table ===
(PERBAIKAN BESAR: dari 'post' ke 'blog_posts', tambah SEO, kategori, status)

Schema::create('blog_posts', function (Blueprint $table) {
    $table->id();
    $table->foreignId('author_id')->constrained('users');
    $table->foreignId('category_id')
          ->nullable()
          ->constrained('blog_categories')
          ->nullOnDelete();
    $table->foreignId('village_id')
          ->nullable()
          ->constrained('village_details')
          ->nullOnDelete();
    $table->string('title');
    $table->string('slug')->unique();
    $table->text('excerpt')->nullable();
    $table->longText('content');
    $table->string('featured_image')->nullable();
    // SEO fields (SEMUA ini HILANG di database lama!)
    $table->string('meta_title')->nullable();
    $table->string('meta_description', 160)->nullable();
    $table->string('og_image')->nullable();
    // Publishing control
    $table->enum('status', ['draft', 'published', 'archived'])->default('draft');
    $table->timestamp('published_at')->nullable();
    $table->unsignedInteger('views')->default(0);
    $table->timestamps();
    $table->softDeletes();
    // Indexes
    $table->index('slug');
    $table->index(['status', 'published_at']);
    $table->index('category_id');
    $table->index('author_id');
});

=== 019_create_blog_post_tags_table ===
(pivot table)

Schema::create('blog_post_tags', function (Blueprint $table) {
    $table->foreignId('post_id')
          ->constrained('blog_posts')
          ->onDelete('cascade');
    $table->foreignId('tag_id')
          ->constrained('blog_tags')
          ->onDelete('cascade');
    $table->primary(['post_id', 'tag_id']);
});

=== 020_create_blog_post_likes_table ===
(BARU - menggantikan liked_by JSON column di tabel post lama)

Schema::create('blog_post_likes', function (Blueprint $table) {
    $table->id();
    $table->foreignId('post_id')
          ->constrained('blog_posts')
          ->onDelete('cascade');
    $table->foreignId('user_id')
          ->constrained('users')
          ->onDelete('cascade');
    $table->timestamps();
    // Constraints
    $table->unique(['post_id', 'user_id']);       // one like per user per post
    $table->index('post_id');
});

=== 021_create_post_comments_table ===

Schema::create('post_comments', function (Blueprint $table) {
    $table->id();
    $table->foreignId('post_id')
          ->constrained('blog_posts')
          ->onDelete('cascade');
    $table->foreignId('user_id')
          ->nullable()
          ->constrained('users')
          ->nullOnDelete();
    $table->foreignId('parent_id')
          ->nullable()
          ->constrained('post_comments')
          ->nullOnDelete();   // for replies
    $table->string('author_name')->nullable();    // for guest comments
    $table->string('author_email')->nullable();
    $table->text('content');
    $table->boolean('is_approved')->default(false);
    $table->timestamps();
    $table->softDeletes();
    // Indexes
    $table->index(['post_id', 'is_approved']);
    $table->index('parent_id');
});

=== 022_create_reviews_table ===
(BARU - menggantikan packages.review decimal biasa)

Schema::create('reviews', function (Blueprint $table) {
    $table->id();
    $table->morphs('reviewable');                 // reviewable_id + reviewable_type
    $table->foreignId('user_id')->constrained('users');
    $table->tinyInteger('rating');                // 1-5 stars
    $table->text('comment')->nullable();
    $table->boolean('is_approved')->default(false);
    $table->timestamps();
    // Constraints
    $table->unique(['reviewable_type', 'reviewable_id', 'user_id']); // one review per item
    $table->index(['reviewable_type', 'reviewable_id', 'is_approved']);
});

=== 023_create_bookings_table ===
(PERBAIKAN BESAR - menggantikan 3 tabel terpisah: order_events, order_homestay, orders)

Schema::create('bookings', function (Blueprint $table) {
    $table->id();
    $table->string('booking_ref')->unique();       // EVT-2026-00001, HST-2026-00001
    $table->uuid('uuid')->unique();
    $table->foreignId('user_id')
          ->nullable()
          ->constrained('users')
          ->nullOnDelete();                        // null for guest bookings
    // Polymorphic: apa yang dipesan
    $table->morphs('bookable');                   // bookable_id + bookable_type
    // Snapshot item yang dipesan (denormalized by design - for history)
    $table->string('item_name');
    $table->decimal('unit_price', 12, 2);
    $table->decimal('discount_amount', 12, 2)->default(0);
    $table->unsignedInteger('pax')->default(1);
    $table->decimal('total_amount', 12, 2);
    // Info customer (disimpan snapshot - bisa beda dengan data user saat ini)
    $table->string('customer_name');
    $table->string('customer_email');
    $table->string('customer_phone', 20)->nullable();
    $table->text('customer_address')->nullable();
    // Tanggal spesifik per tipe booking
    $table->date('booking_date')->nullable();     // untuk event & tour
    $table->date('checkin_date')->nullable();     // untuk homestay
    $table->date('checkout_date')->nullable();    // untuk homestay
    $table->unsignedInteger('nights')->nullable(); // computed: checkout - checkin
    // Payment
    $table->enum('payment_status', [
        'pending',
        'paid',
        'confirmed',
        'cancelled',
        'expired',
        'refunded'
    ])->default('pending');
    // PERBAIKAN: status lama hanya pending/success/cancel
    $table->string('snap_token')->nullable();
    $table->text('special_note')->nullable();
    $table->timestamps();
    $table->softDeletes();
    // Indexes
    $table->index('booking_ref');
    $table->index('uuid');
    $table->index('payment_status');
    $table->index('user_id');
    $table->index(['bookable_type', 'bookable_id']);
    $table->index(['bookable_type', 'bookable_id', 'payment_status']);
    $table->index(['user_id', 'payment_status']);
    $table->index(['created_at', 'payment_status']);  // for reports
});

=== 024_create_payments_table ===
(PERBAIKAN BESAR - dari 'transaction' tanpa relasi ke booking)

Schema::create('payments', function (Blueprint $table) {
    $table->id();
    $table->foreignId('booking_id')
          ->constrained('bookings')
          ->onDelete('cascade');                  // BARU: ada relasi ke booking
    $table->string('order_id')->unique();         // Midtrans order_id = booking_ref
    $table->string('transaction_id')->nullable(); // Midtrans transaction_id
    $table->string('merchant_id', 50)->nullable();
    $table->string('payment_type', 50)->nullable(); // credit_card, bank_transfer, gopay
    $table->decimal('gross_amount', 12, 2);
    $table->string('currency', 5)->default('IDR');
    $table->enum('transaction_status', [
        'pending', 'capture', 'settlement',
        'deny', 'cancel', 'expire', 'refund', 'partial_refund'
    ]);
    $table->string('fraud_status', 20)->nullable();
    $table->text('signature_key');                 // PERBAIKAN: TEXT bukan varchar(225)
    $table->string('status_code', 10)->nullable();
    $table->string('status_message')->nullable();
    $table->datetime('transaction_time')->nullable();
    $table->datetime('settlement_time')->nullable();
    $table->json('raw_response')->nullable();      // simpan response lengkap Midtrans
    $table->boolean('is_processed')->default(false); // idempotency flag
    $table->timestamps();
    // Indexes
    $table->index('order_id');
    $table->index('transaction_id');
    $table->index('transaction_status');
    $table->index('booking_id');
    $table->index('is_processed');
});

=== 025_create_member_discounts_table ===

Schema::create('member_discounts', function (Blueprint $table) {
    $table->id();
    $table->string('role', 30)->default('villager');
    $table->string('booking_type', 30)->nullable(); // event, homestay, package, null=all
    $table->decimal('discount_percent', 5, 2);
    $table->boolean('is_active')->default(true);
    $table->timestamps();
});

=== 026_create_sliders_table ===
(renamed from 'slider')

Schema::create('sliders', function (Blueprint $table) {
    $table->id();
    $table->foreignId('village_id')
          ->nullable()
          ->constrained('village_details')
          ->nullOnDelete();
    $table->string('title')->nullable();
    $table->string('subtitle')->nullable();
    $table->string('image');
    $table->string('image_webp')->nullable();
    $table->string('link')->nullable();
    $table->string('button_text', 50)->nullable();
    $table->integer('sort_order')->default(0);
    $table->boolean('is_active')->default(true);
    $table->timestamps();
    $table->index(['is_active', 'sort_order']);
});

=== 027_create_site_settings_table ===
(menggantikan default_config + default_currency)

Schema::create('site_settings', function (Blueprint $table) {
    $table->id();
    $table->string('key')->unique();
    $table->text('value')->nullable();
    $table->string('group', 30)->default('general');
    // group: general | seo | payment | social | email
    $table->string('type', 20)->default('text');
    // type: text | textarea | image | boolean | json | number
    $table->string('label')->nullable();
    $table->timestamps();
    $table->index('group');
});

=== 028_create_notifications_table ===
(BARU - gunakan: php artisan notifications:table)
Jalankan: php artisan notifications:table
Ini akan membuat migration otomatis.

=== 029_create_activity_log_table ===
(menggunakan spatie/laravel-activitylog)
Jalankan: php artisan vendor:publish 
          --provider="Spatie\Activitylog\ActivitylogServiceProvider"
          --tag="activitylog-migrations"

=== 030_create_our_teams_table ===

Schema::create('our_teams', function (Blueprint $table) {
    $table->id();
    $table->string('name');
    $table->string('position')->nullable();
    $table->text('bio')->nullable();
    $table->string('photo')->nullable();
    $table->string('linkedin')->nullable();
    $table->string('instagram')->nullable();
    $table->integer('sort_order')->default(0);
    $table->boolean('is_active')->default(true);
    $table->timestamps();
});

=== 031_create_instagram_feeds_table ===
(renamed from 'instagram')

Schema::create('instagram_feeds', function (Blueprint $table) {
    $table->id();
    $table->string('instagram_id')->nullable();
    $table->string('image_url');
    $table->string('caption')->nullable();
    $table->string('permalink')->nullable();
    $table->boolean('is_active')->default(true);
    $table->timestamps();
});

=== 032_create_tag_categories_table ===
(from old 'tag_category')

Schema::create('tag_categories', function (Blueprint $table) {
    $table->id();
    $table->string('name');
    $table->string('slug')->unique();
    $table->boolean('is_active')->default(true);
    $table->timestamps();
});

=== 033_create_password_reset_tokens_table ===
(Laravel default)
php artisan migrate → ini sudah ada di Laravel default migrations

=== 034_create_sessions_table ===
php artisan session:table
Ini akan membuat migration otomatis.

=== 035_create_failed_jobs_table ===
php artisan queue:failed-table

=== 036_create_jobs_table ===
php artisan queue:table

================================================================================
BAGIAN 7 — SEEDERS
================================================================================

-----------------------------------------------------------------------
DatabaseSeeder.php — Urutan seeder
-----------------------------------------------------------------------

$this->call([
    RoleAndPermissionSeeder::class,
    AdminUserSeeder::class,
    VillageSeeder::class,
    SiteSettingsSeeder::class,
    BlogCategorySeeder::class,
]);

-----------------------------------------------------------------------
RoleAndPermissionSeeder.php
-----------------------------------------------------------------------

use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

// Permissions
$permissions = [
    // User management
    'view-users', 'create-users', 'edit-users', 'delete-users',
    // Event management
    'view-events', 'create-events', 'edit-events', 'delete-events',
    // Homestay management
    'view-homestay', 'create-homestay', 'edit-homestay', 'delete-homestay',
    // Package management
    'view-packages', 'create-packages', 'edit-packages', 'delete-packages',
    // Blog management
    'view-blog', 'create-blog', 'edit-blog', 'delete-blog', 'publish-blog',
    // Booking management
    'view-all-bookings', 'view-own-bookings', 'confirm-bookings', 'cancel-bookings',
    // Reports
    'view-reports', 'export-reports',
    // Settings
    'manage-settings',
];

foreach ($permissions as $perm) {
    Permission::create(['name' => $perm]);
}

// Admin role - semua permission
$admin = Role::create(['name' => 'admin']);
$admin->givePermissionTo(Permission::all());

// Villager role
$villager = Role::create(['name' => 'villager']);
$villager->givePermissionTo([
    'view-events', 'create-events', 'edit-events', 'delete-events',
    'view-homestay', 'create-homestay', 'edit-homestay', 'delete-homestay',
    'view-packages', 'create-packages', 'edit-packages', 'delete-packages',
    'view-blog', 'create-blog', 'edit-blog', 'delete-blog', 'publish-blog',
    'view-own-bookings',
]);

// Customer role
$customer = Role::create(['name' => 'customer']);
$customer->givePermissionTo(['view-own-bookings']);

-----------------------------------------------------------------------
AdminUserSeeder.php
-----------------------------------------------------------------------

use App\Models\User;
use Illuminate\Support\Facades\Hash;

$admin = User::create([
    'name'               => 'Admin GODEVI',
    'email'              => 'admin@godevi.com',
    'password'           => Hash::make(env('ADMIN_DEFAULT_PASSWORD', 'ChangeMe123!')),
    'email_verified_at'  => now(),
    'is_active'          => true,
]);
$admin->assignRole('admin');

// Test villager account
$villager = User::create([
    'name'               => 'Village Admin',
    'email'              => 'village@godevi.com',
    'password'           => Hash::make(env('VILLAGER_DEFAULT_PASSWORD', 'ChangeMe456!')),
    'email_verified_at'  => now(),
    'is_active'          => true,
]);
$villager->assignRole('villager');

// NOTE: Change passwords immediately after first deploy!

-----------------------------------------------------------------------
SiteSettingsSeeder.php
-----------------------------------------------------------------------

$settings = [
    // General
    ['key' => 'site_name',           'value' => 'GODEVI',
     'group' => 'general', 'label' => 'Site Name'],
    ['key' => 'site_tagline',        'value' => 'Discover Authentic Bali Villages',
     'group' => 'general', 'label' => 'Tagline'],
    ['key' => 'site_email',          'value' => 'hello@godevi.com',
     'group' => 'general', 'label' => 'Contact Email'],
    ['key' => 'site_phone',          'value' => '+62...',
     'group' => 'general', 'label' => 'Phone'],
    ['key' => 'site_address',        'value' => 'Bali, Indonesia',
     'group' => 'general', 'label' => 'Address'],
    // SEO
    ['key' => 'meta_description',    'value' => 'GODEVI helps you discover authentic Bali village experiences...',
     'group' => 'seo',     'label' => 'Default Meta Description'],
    ['key' => 'google_analytics',    'value' => null,
     'group' => 'seo',     'label' => 'Google Analytics ID'],
    ['key' => 'google_search_console','value' => null,
     'group' => 'seo',     'label' => 'GSC Verification'],
    // Payment
    ['key' => 'currency',            'value' => 'IDR',
     'group' => 'payment', 'label' => 'Currency'],
    ['key' => 'midtrans_env',        'value' => 'sandbox',
     'group' => 'payment', 'label' => 'Midtrans Environment'],
    // Social
    ['key' => 'facebook_url',        'value' => null,
     'group' => 'social',  'label' => 'Facebook URL'],
    ['key' => 'instagram_url',       'value' => null,
     'group' => 'social',  'label' => 'Instagram URL'],
    ['key' => 'youtube_url',         'value' => null,
     'group' => 'social',  'label' => 'YouTube URL'],
];

foreach ($settings as $setting) {
    \App\Models\SiteSetting::create($setting);
}

-----------------------------------------------------------------------
BlogCategorySeeder.php
-----------------------------------------------------------------------

$categories = [
    ['name' => 'Travel Tips',     'slug' => 'travel-tips'],
    ['name' => 'Culture',         'slug' => 'culture'],
    ['name' => 'Nature',          'slug' => 'nature'],
    ['name' => 'Food & Culinary', 'slug' => 'food-culinary'],
    ['name' => 'Events',          'slug' => 'events'],
    ['name' => 'Village Life',    'slug' => 'village-life'],
];

foreach ($categories as $cat) {
    \App\Models\BlogCategory::create($cat);
}

================================================================================
BAGIAN 8 — DATA MIGRATION (dari database lama)
================================================================================

Buat artisan command:
php artisan make:command MigrateOldDatabase

-----------------------------------------------------------------------
MAPPING DATA LAMA → BARU
-----------------------------------------------------------------------

1. USERS (old users → new users + social_accounts)
   - Buat semua user baru dari old users
   - Jika provider IS NOT NULL: insert ke social_accounts table
   - Assign role berdasarkan old role_id:
       role_id = 1 → admin
       role_id = 2 → villager
       role_id = 3 → customer
   - Hilangkan kolom role_id dari tabel baru

2. VILLAGE_DETAILS
   - Migrasi langsung, tambah meta_title/meta_description dari desc
   - Konversi lat/lng dari text ke decimal

3. BANK_ACCOUNTS
   - Migrasi, tambahkan village_id berdasarkan user_id

4. EVENTS
   - Migrasi dengan perbaikan: interary → itinerary, disc → discount
   - Buat record di images table dari default_img

5. EVENT_TRANSLATIONS
   - Migrasi langsung, perbaiki typo itinerary

6. HOMESTAY
   - Migrasi dengan perbaikan: disc → discount, price → price_per_night
   - Buat record di images table dari default_img

7. PACKAGES
   - Migrasi: desc → description, itenaries → itineraries, disc → discount
   - Buat record di images table dari default_img

8. BLOG POSTS (old 'post' → new 'blog_posts')
   Mapping:
     post_title       → title
     post_content     → content
     post_thumbnail   → featured_image
     post_author      → author_id
     isPublished = 1  → status = 'published', published_at = created_at
     isPublished = 0  → status = 'draft'
   Tambah:
     excerpt: strip_tags(substr(post_content, 0, 300))
     meta_description: strip_tags(substr(post_content, 0, 160))
   liked_by JSON:
     Untuk setiap user_id di liked_by array,
     insert ke blog_post_likes (post_id, user_id)

9. ORDERS → BOOKINGS (polymorphic)
   old order_events → bookable_type = 'App\Models\Event'
     - event_price    → unit_price
     - event_discount → discount_amount
     - event_name     → item_name
     - pax            → pax
     - total_payment  → total_amount
     - Map payment_status:
         'success' → 'paid'
         'cancel'  → 'cancelled'
         'pending' → 'pending'
   
   old order_homestay → bookable_type = 'App\Models\Homestay'
     - homestay_price    → unit_price
     - homestay_discount → discount_amount
     - homestay_name     → item_name
     - (need to compute nights from available data)
   
   old orders → bookable_type = 'App\Models\Package'
     - package_price    → unit_price
     - package_discount → discount_amount
     - package_name     → item_name
     - checkin_date     → booking_date

10. TRANSACTIONS → PAYMENTS
    - Insert semua records
    - Link ke bookings: cari booking via order_id matching booking_ref
    - Set is_processed = true untuk semua migrated records
    - Ubah signature_key menjadi TEXT (sudah di schema baru)

================================================================================
BAGIAN 9 — FOLDER STRUCTURE
================================================================================

app/
├── Console/
│   └── Commands/
│       └── MigrateOldDatabase.php
├── Http/
│   ├── Controllers/
│   │   ├── Admin/
│   │   │   ├── DashboardController.php
│   │   │   ├── EventController.php
│   │   │   ├── HomestayController.php
│   │   │   ├── PackageController.php
│   │   │   ├── BlogController.php
│   │   │   ├── BookingController.php
│   │   │   ├── UserController.php
│   │   │   ├── VillageController.php
│   │   │   ├── SettingController.php
│   │   │   └── ReportController.php
│   │   ├── Frontend/
│   │   │   ├── HomeController.php
│   │   │   ├── EventController.php
│   │   │   ├── HomestayController.php
│   │   │   ├── PackageController.php
│   │   │   ├── BlogController.php
│   │   │   ├── BookingController.php
│   │   │   ├── CheckoutController.php
│   │   │   └── VillageController.php
│   │   └── Auth/
│   │       ├── LoginController.php
│   │       ├── RegisterController.php
│   │       ├── ForgotPasswordController.php
│   │       ├── SocialLoginController.php
│   │       └── ProfileController.php
│   ├── Middleware/
│   │   ├── SecurityHeaders.php
│   │   └── RoleMiddleware.php (handled by Spatie)
│   └── Requests/
│       ├── Auth/
│       │   ├── LoginRequest.php
│       │   └── RegisterRequest.php
│       ├── Admin/
│       │   ├── StoreEventRequest.php
│       │   ├── StoreHomestayRequest.php
│       │   ├── StorePackageRequest.php
│       │   └── StoreBlogPostRequest.php
│       └── Frontend/
│           ├── StoreEventBookingRequest.php
│           ├── StoreHomestayBookingRequest.php
│           └── StorePackageBookingRequest.php
├── Models/
│   ├── User.php
│   ├── SocialAccount.php
│   ├── VillageDetail.php
│   ├── BankAccount.php
│   ├── CategoryEvent.php
│   ├── Event.php
│   ├── EventTranslation.php
│   ├── CategoryHomestay.php
│   ├── Homestay.php
│   ├── HomestayTranslation.php
│   ├── CategoryPackage.php
│   ├── Package.php
│   ├── PackageTranslation.php
│   ├── Image.php
│   ├── BlogCategory.php
│   ├── BlogTag.php
│   ├── BlogPost.php
│   ├── PostComment.php
│   ├── BlogPostLike.php
│   ├── Review.php
│   ├── Booking.php
│   ├── Payment.php
│   ├── MemberDiscount.php
│   ├── Slider.php
│   ├── SiteSetting.php
│   └── OurTeam.php
├── Services/
│   ├── SeoService.php
│   ├── MidtransService.php
│   ├── BookingService.php
│   ├── ImageService.php
│   └── BookingRefService.php
├── Jobs/
│   ├── SendBookingConfirmationEmail.php
│   └── SendPaymentReceiptEmail.php
└── Mail/
    ├── BookingConfirmation.php
    └── PaymentReceipt.php

resources/
├── views/
│   ├── layouts/
│   │   ├── app.blade.php         ← Public frontend layout
│   │   ├── admin.blade.php       ← Admin Bootstrap 5 layout
│   │   └── auth.blade.php        ← Auth pages layout
│   ├── components/
│   │   ├── seo-meta.blade.php    ← Reusable SEO meta tags
│   │   ├── breadcrumb.blade.php  ← Breadcrumb with schema
│   │   ├── alert.blade.php
│   │   └── pagination.blade.php
│   ├── frontend/
│   │   ├── home/
│   │   ├── events/
│   │   ├── homestay/
│   │   ├── packages/
│   │   ├── blog/
│   │   ├── villages/
│   │   ├── checkout/
│   │   └── booking/
│   ├── admin/
│   │   ├── dashboard/
│   │   ├── events/
│   │   ├── homestay/
│   │   ├── packages/
│   │   ├── blog/
│   │   ├── bookings/
│   │   ├── users/
│   │   ├── villages/
│   │   └── settings/
│   ├── auth/
│   ├── emails/
│   │   ├── booking-confirmation.blade.php
│   │   └── payment-receipt.blade.php
│   └── errors/
│       ├── 404.blade.php
│       └── 500.blade.php
├── lang/
│   ├── en/
│   │   ├── auth.php
│   │   ├── booking.php
│   │   └── general.php
│   └── id/
│       ├── auth.php
│       ├── booking.php
│       └── general.php
└── css/
    └── app.css                   ← Custom CSS (no npm/webpack needed)

routes/
├── web.php                       ← Frontend + Auth routes
├── admin.php                     ← Admin routes (prefix: /admin)
└── api.php                       ← Optional API for AJAX endpoints

================================================================================
BAGIAN 10 — ROUTE DEFINITIONS
================================================================================

-----------------------------------------------------------------------
routes/web.php
-----------------------------------------------------------------------

// Public Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/sitemap.xml', [SitemapController::class, 'index']);
Route::get('/robots.txt', [SitemapController::class, 'robots']);

// Events
Route::prefix('events')->name('events.')->group(function () {
    Route::get('/', [Frontend\EventController::class, 'index'])->name('index');
    Route::get('/{slug}', [Frontend\EventController::class, 'show'])->name('show');
    Route::post('/{id}/check-availability', [Frontend\EventController::class, 'checkAvailability'])->name('check-availability');
});

// Homestay
Route::prefix('homestays')->name('homestays.')->group(function () {
    Route::get('/', [Frontend\HomestayController::class, 'index'])->name('index');
    Route::get('/{slug}', [Frontend\HomestayController::class, 'show'])->name('show');
    Route::post('/calculate-price', [Frontend\HomestayController::class, 'calculatePrice'])->name('calculate-price');
});

// Tour Packages
Route::prefix('tour-packages')->name('packages.')->group(function () {
    Route::get('/', [Frontend\PackageController::class, 'index'])->name('index');
    Route::get('/{slug}', [Frontend\PackageController::class, 'show'])->name('show');
});

// Blog
Route::prefix('blog')->name('blog.')->group(function () {
    Route::get('/', [Frontend\BlogController::class, 'index'])->name('index');
    Route::get('/{slug}', [Frontend\BlogController::class, 'show'])->name('show');
    Route::get('/category/{slug}', [Frontend\BlogController::class, 'category'])->name('category');
    Route::get('/tag/{slug}', [Frontend\BlogController::class, 'tag'])->name('tag');
    Route::post('/{id}/like', [Frontend\BlogController::class, 'like'])->middleware('auth')->name('like');
});

// Villages
Route::prefix('villages')->name('villages.')->group(function () {
    Route::get('/', [Frontend\VillageController::class, 'index'])->name('index');
    Route::get('/{slug}', [Frontend\VillageController::class, 'show'])->name('show');
});

// Bookings (requires auth or continue as guest)
Route::prefix('bookings')->name('bookings.')->group(function () {
    Route::post('/events/{id}', [BookingController::class, 'storeEvent'])->name('store.event');
    Route::post('/homestays/{id}', [BookingController::class, 'storeHomestay'])->name('store.homestay');
    Route::post('/packages/{id}', [BookingController::class, 'storePackage'])->name('store.package');
    Route::get('/{ref}/success', [BookingController::class, 'success'])->name('success');
    
    Route::middleware('auth')->group(function () {
        Route::get('/', [BookingController::class, 'myBookings'])->name('my');
        Route::get('/{ref}', [BookingController::class, 'show'])->name('show');
    });
});

// Checkout
Route::get('/checkout/{ref}', [CheckoutController::class, 'show'])->name('checkout');
Route::post('/checkout/{ref}/pay', [CheckoutController::class, 'pay'])->name('checkout.pay');

// Midtrans Webhook (NO CSRF)
Route::post('/midtrans/webhook', [MidtransWebhookController::class, 'handle']);

// Auth Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->middleware('throttle:5,1');
    Route::get('/register', [RegisterController::class, 'showForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);
    Route::get('/auth/google', [SocialLoginController::class, 'redirectGoogle'])->name('auth.google');
    Route::get('/auth/google/callback', [SocialLoginController::class, 'callbackGoogle']);
    Route::get('/auth/facebook', [SocialLoginController::class, 'redirectFacebook'])->name('auth.facebook');
    Route::get('/auth/facebook/callback', [SocialLoginController::class, 'callbackFacebook']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
});

-----------------------------------------------------------------------
routes/admin.php (include in RouteServiceProvider)
-----------------------------------------------------------------------

Route::middleware(['auth', 'role:admin|villager'])
     ->prefix('admin')
     ->name('admin.')
     ->group(function () {
    
    // Dashboard
    Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');
    
    // Events
    Route::prefix('events')->name('events.')->group(function () {
        Route::get('/', [Admin\EventController::class, 'index'])->name('index');
        Route::get('/data', [Admin\EventController::class, 'getData'])->name('data');
        Route::get('/create', [Admin\EventController::class, 'create'])->name('create');
        Route::post('/', [Admin\EventController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [Admin\EventController::class, 'edit'])->name('edit');
        Route::put('/{id}', [Admin\EventController::class, 'update'])->name('update');
        Route::delete('/{id}', [Admin\EventController::class, 'destroy'])->name('destroy');
        Route::patch('/{id}/toggle', [Admin\EventController::class, 'toggle'])->name('toggle');
    });
    
    // Homestay (same pattern as events)
    Route::prefix('homestays')->name('homestays.')->group(function () {
        // ... same CRUD + getData routes
    });
    
    // Packages (same pattern)
    Route::prefix('packages')->name('packages.')->group(function () {
        // ... same CRUD + getData routes
    });
    
    // Blog
    Route::prefix('blog')->name('blog.')->group(function () {
        Route::get('/', [Admin\BlogController::class, 'index'])->name('index');
        Route::get('/data', [Admin\BlogController::class, 'getData'])->name('data');
        Route::get('/create', [Admin\BlogController::class, 'create'])->name('create');
        Route::post('/', [Admin\BlogController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [Admin\BlogController::class, 'edit'])->name('edit');
        Route::put('/{id}', [Admin\BlogController::class, 'update'])->name('update');
        Route::delete('/{id}', [Admin\BlogController::class, 'destroy'])->name('destroy');
        // Categories & Tags
        Route::resource('categories', Admin\BlogCategoryController::class)->except('show');
        Route::resource('tags', Admin\BlogTagController::class)->except('show');
    });
    
    // Bookings (admin only: view all; villager: view own)
    Route::prefix('bookings')->name('bookings.')->group(function () {
        Route::get('/', [Admin\BookingController::class, 'index'])->name('index');
        Route::get('/data', [Admin\BookingController::class, 'getData'])->name('data');
        Route::get('/{id}', [Admin\BookingController::class, 'show'])->name('show');
        Route::patch('/{id}/status', [Admin\BookingController::class, 'updateStatus'])->name('status');
        Route::middleware('role:admin')->group(function () {
            Route::get('/export', [Admin\BookingController::class, 'export'])->name('export');
        });
    });
    
    // Users (admin only)
    Route::middleware('role:admin')->group(function () {
        Route::resource('users', Admin\UserController::class)->except('show');
        Route::get('users/data', [Admin\UserController::class, 'getData'])->name('users.data');
        Route::prefix('settings')->name('settings.')->group(function () {
            Route::get('/', [Admin\SettingController::class, 'index'])->name('index');
            Route::post('/', [Admin\SettingController::class, 'update'])->name('update');
        });
        Route::prefix('villages')->name('villages.')->group(function () {
            Route::get('/', [Admin\VillageController::class, 'index'])->name('index');
            Route::get('/data', [Admin\VillageController::class, 'getData'])->name('data');
            Route::get('/{id}/edit', [Admin\VillageController::class, 'edit'])->name('edit');
            Route::put('/{id}', [Admin\VillageController::class, 'update'])->name('update');
        });
        Route::get('reports', [Admin\ReportController::class, 'index'])->name('reports');
    });
});

================================================================================
BAGIAN 11 — ENV CONFIGURATION
================================================================================

# .env template (DO NOT commit actual values)

APP_NAME="GODEVI"
APP_ENV=local
APP_KEY=         # generate: php artisan key:generate
APP_DEBUG=true   # set false in production
APP_URL=http://localhost

LOG_CHANNEL=stack
LOG_DEPRECATIONS_CHANNEL=null
LOG_LEVEL=debug

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=godevi
DB_USERNAME=root
DB_PASSWORD=

CACHE_DRIVER=file   # use redis in production
QUEUE_CONNECTION=database
SESSION_DRIVER=file

MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=
MAIL_PASSWORD=
MAIL_ENCRYPTION=
MAIL_FROM_ADDRESS="noreply@godevi.com"
MAIL_FROM_NAME="${APP_NAME}"

# Midtrans
MIDTRANS_SERVER_KEY=
MIDTRANS_CLIENT_KEY=
MIDTRANS_IS_PRODUCTION=false
MIDTRANS_IS_SANITIZED=true
MIDTRANS_IS_3DS=true

# Google OAuth
GOOGLE_CLIENT_ID=
GOOGLE_CLIENT_SECRET=
GOOGLE_REDIRECT_URI="${APP_URL}/auth/google/callback"

# Facebook OAuth
FACEBOOK_CLIENT_ID=
FACEBOOK_CLIENT_SECRET=
FACEBOOK_REDIRECT_URI="${APP_URL}/auth/facebook/callback"

# Admin defaults (change after first deploy!)
ADMIN_DEFAULT_PASSWORD=ChangeMe123!
VILLAGER_DEFAULT_PASSWORD=ChangeMe456!

================================================================================
BAGIAN 12 — BUILD STEP ORDER
================================================================================

Kerjakan dalam urutan ini PERSIS. Setiap step harus selesai dan berhasil
sebelum melanjutkan ke step berikutnya.

STEP 1: Laravel Installation & Configuration
  composer create-project laravel/laravel godevi
  cd godevi
  
  # Install packages
  composer require spatie/laravel-permission
  composer require spatie/laravel-activitylog
  composer require spatie/laravel-sitemap
  composer require yajra/laravel-datatables-oracle
  composer require veritrans/midtrans-php
  composer require intervention/image-laravel
  composer require laravel/socialite
  
  # Publish configs
  php artisan vendor:publish --provider="Spatie\Permission\PermissionServiceProvider"
  php artisan vendor:publish --provider="Intervention\Image\Laravel\Providers\ImageServiceProvider"
  
  # Generate tables
  php artisan session:table
  php artisan notifications:table
  php artisan queue:table
  php artisan queue:failed-table
  
  # Config files to update:
  # config/app.php → timezone = 'Asia/Makassar'
  # config/midtrans.php → create this file

STEP 2: Database Migrations & Seeders
  # Create all migration files (001-036)
  # Run: php artisan migrate
  # Run: php artisan db:seed

STEP 3: Models & Relationships
  # Create all Model files with $fillable, $casts, relationships, scopes

STEP 4: Middleware
  # SecurityHeaders.php
  # Register in bootstrap/app.php

STEP 5: Services
  # SeoService.php
  # MidtransService.php
  # BookingService.php
  # ImageService.php
  # BookingRefService.php
  # Register in AppServiceProvider

STEP 6: Authentication
  # Login, Register, Forgot Password controllers
  # SocialLoginController (Google + Facebook)
  # ProfileController

STEP 7: Admin - Base Layout & Dashboard
  # admin.blade.php layout (Bootstrap 5 sidebar)
  # DashboardController with stats
  # Chart.js integration

STEP 8: Admin - CRUD Modules
  # Events CRUD + DataTables AJAX
  # Homestay CRUD + DataTables AJAX
  # Packages CRUD + DataTables AJAX
  # Blog CRUD + DataTables AJAX
  # Booking management
  # User management

STEP 9: Frontend - Public Layout
  # app.blade.php (custom CSS, no npm)
  # SeoService integration in layout
  # Navigation, footer

STEP 10: Frontend - Public Pages
  # Home page
  # Events listing + detail
  # Homestays listing + detail
  # Tour packages listing + detail
  # Blog listing + detail
  # Village pages

STEP 11: Booking System
  # All Form Request classes
  # BookingController
  # AJAX endpoints (availability, price calculation)
  # Midtrans checkout integration

STEP 12: Midtrans Integration
  # MidtransService
  # Checkout page + snap.js
  # Webhook handler (POST /midtrans/webhook)
  # Signature verification

STEP 13: Email Notifications
  # BookingConfirmation Mailable
  # PaymentReceipt Mailable
  # Queue jobs
  # Email templates

STEP 14: SEO
  # sitemap.xml generation
  # robots.txt
  # JSON-LD per page type
  # Breadcrumbs

STEP 15: Data Migration from Old DB
  # php artisan make:command MigrateOldDatabase
  # Map all old tables → new tables per BAGIAN 8

STEP 16: Security Audit
  # Verify all forms have @csrf
  # Verify all routes have proper middleware
  # Verify file upload validation
  # Test rate limiting
  # Verify Midtrans webhook signature

STEP 17: Performance Optimization
  # Add missing indexes
  # Verify eager loading (no N+1)
  # Setup cache for listings
  # Image optimization pipeline

================================================================================
BAGIAN 13 — ADMIN LAYOUT SPECIFICATION
================================================================================

Admin Layout (Bootstrap 5 + CDNs only):

CDN dependencies in admin.blade.php:
  <!-- Bootstrap 5.3 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <!-- DataTables -->
  <link href="https://cdn.datatables.net/2.0.2/css/dataTables.bootstrap5.min.css" rel="stylesheet">
  <!-- Toastr -->
  <link href="https://cdn.jsdelivr.net/npm/toastr@2.1.4/build/toastr.min.css" rel="stylesheet">

  <!-- jQuery (MUST be first) -->
  <script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
  <!-- Bootstrap 5 JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <!-- DataTables + Bootstrap5 integration -->
  <script src="https://cdn.datatables.net/2.0.2/js/dataTables.min.js"></script>
  <script src="https://cdn.datatables.net/2.0.2/js/dataTables.bootstrap5.min.js"></script>
  <!-- Chart.js -->
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.2/dist/chart.umd.min.js"></script>
  <!-- SweetAlert2 -->
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>
  <!-- Toastr -->
  <script src="https://cdn.jsdelivr.net/npm/toastr@2.1.4/build/toastr.min.js"></script>

Admin Layout Structure:
  <body>
    <div id="wrapper">
      <!-- Sidebar -->
      <nav id="sidebar" class="bg-dark text-white">
        Logo | GODEVI Admin
        Menu items with Bootstrap Icons:
          bi-speedometer2  Dashboard
          bi-calendar-event  Events
          bi-house-door  Homestay
          bi-backpack  Tour Packages
          bi-journal-text  Blog
          bi-cart-check  Bookings
          bi-people  Users
          bi-building  Villages
          bi-gear  Settings
          bi-bar-chart  Reports
      </nav>
      <!-- Content -->
      <div id="content">
        <!-- Topbar -->
        <nav class="navbar navbar-expand-lg bg-white shadow-sm">
          Toggle sidebar | User dropdown | Notifications
        </nav>
        <!-- Page Content -->
        <div class="container-fluid py-4">
          @yield('content')
        </div>
      </div>
    </div>
  </body>

Dashboard Widgets (4 cards + 2 charts):
  Card 1: Total Bookings Today
  Card 2: Revenue This Month (IDR formatted)
  Card 3: Pending Payments
  Card 4: Total Active Listings (Events + Homestay + Packages)
  
  Chart 1: Line chart — Bookings last 30 days (Chart.js)
  Chart 2: Doughnut chart — Booking type breakdown (Event/Homestay/Package)
  
  Table: Recent 10 bookings (DataTables, server-side)

Delete Confirmation (all admin tables):
  Swal.fire({
      title: 'Are you sure?',
      text: "This action cannot be undone!",
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#dc3545',
      confirmButtonText: 'Yes, delete it!'
  }).then((result) => {
      if (result.isConfirmed) {
          // Submit delete form
      }
  });

Toast Notifications (flash messages):
  @if(session('success'))
  <script>toastr.success('{{ session('success') }}')</script>
  @endif
  @if(session('error'))
  <script>toastr.error('{{ session('error') }}')</script>
  @endif

================================================================================
CATATAN PENTING UNTUK DEVELOPER
================================================================================

1. JANGAN skip Form Request validation — buat satu file per form
2. JANGAN gunakan {!! !!} untuk input user, hanya untuk admin HTML fields
3. SELALU eager load relasi — cek N+1 di local dengan Laravel Debugbar
4. SEMUA upload file → rename ke UUID, simpan di storage bukan public
5. VERIFIKASI signature Midtrans sebelum update status booking
6. SETUP queue untuk email (jangan kirim email synchronous)
7. APP_DEBUG=false di production
8. Gunakan php artisan optimize:clear saat ada masalah cache
9. Test social login dengan ngrok di local (butuh HTTPS callback)
10. Backup database lama sebelum jalankan MigrateOldDatabase command

================================================================================
REFERENSI PACKAGE VERSI
================================================================================

  Laravel:                  11.x
  PHP:                      ^8.2
  spatie/laravel-permission: ^6.0
  spatie/laravel-activitylog: ^4.7
  spatie/laravel-sitemap:   ^7.2
  yajra/laravel-datatables-oracle: ^11.0
  veritrans/midtrans-php:   ^2.6
  intervention/image-laravel: ^1.3
  laravel/socialite:        ^5.12

  Bootstrap:                5.3.3 (CDN)
  jQuery:                   3.7.1 (CDN)
  DataTables:               2.0.2 (CDN)
  Chart.js:                 4.4.2 (CDN)
  SweetAlert2:              11.x (CDN)
  Toastr:                   2.1.4 (CDN)
  Snap.js (Midtrans):       latest (CDN from Midtrans)

================================================================================
END OF PROMPT — GODEVI Laravel 11 Complete Build Specification
Version 2.0 | Rebuilt from kktk6246_godevi database analysis
================================================================================