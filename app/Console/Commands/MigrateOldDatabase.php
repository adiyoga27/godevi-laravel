<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Models\VillageDetail;
use App\Models\Event;
use App\Models\CategoryEvent;
use App\Models\Homestay;
use App\Models\CategoryHomestay;
use App\Models\Package;
use App\Models\CategoryPackage;
use App\Models\BlogPost;
use App\Models\BlogCategory;
use App\Models\BlogPostLike;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\Slider;
use App\Models\Review;
use App\Models\OurTeam;
use App\Models\Image;
use App\Models\PostComment;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class MigrateOldDatabase extends Command
{
    protected $signature = 'migrate:old-database';
    protected $description = 'Migrate data from old kktk6246_godevi database to new schema';

    public function handle(): void
    {
        $old = DB::connection('mysql_old');
        $new = DB::connection('mysql');
        
        $this->info('Starting migration from old database...');
        
        // 1. USERS
        $this->info('Migrating users...');
        $oldUsers = $old->table('users')->get();
        $bar = $this->output->createProgressBar(count($oldUsers));
        foreach ($oldUsers as $ou) {
            $user = User::firstOrCreate(
                ['email' => $ou->email],
                [
                'name' => $ou->name,
                'password' => $ou->password ?? Hash::make(Str::random(16)),
                'email_verified_at' => $ou->email_verified_at,
                'avatar' => $ou->avatar ?? null,
                'phone' => $ou->phone ?? null,
                'country' => $ou->country ?? null,
                'address' => $ou->address ?? null,
                'is_active' => $ou->is_active ?? true,
                'created_at' => $ou->created_at,
                'updated_at' => $ou->updated_at,
            ]);
            
            // Map roles: role_id 1=admin, 2=village, 3=member/customer
            $role = match ((int)($ou->role_id ?? 3)) {
                1 => 'admin',
                2 => 'villager',
                default => 'customer',
            };
            if (!$user->hasRole($role)) {
                $user->assignRole($role);
            }
            
            // Social accounts
            if (!empty($ou->provider)) {
                DB::table('social_accounts')->updateOrInsert(
                    ['provider' => $ou->provider, 'provider_id' => $ou->provider_id ?? ''],
                    ['user_id' => $user->id, 'created_at' => now(), 'updated_at' => now()]
                );
            }
            $bar->advance();
        }
        $bar->finish();
        $this->newLine();
        
        // 2. VILLAGE DETAILS
        $this->info('Migrating villages...');
        $oldVillages = $old->table('village_details')->get();
        // Clear seed data first  
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        VillageDetail::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        foreach ($oldVillages as $ov) {
            $slug = $ov->slug ?: Str::slug($ov->village_name ?? 'village-' . uniqid());
            if (empty($slug)) $slug = 'village-' . ($ov->id ?? uniqid());
            
            // Handle duplicate slugs by appending counter
            $baseSlug = $slug;
            $counter = 1;
            while (VillageDetail::where('slug', $slug)->exists()) {
                $slug = $baseSlug . '-' . $counter;
                $counter++;
            }
            
            VillageDetail::create([
                'user_id' => 1,  // Default to admin since old user IDs don't map directly
                'village_name' => $ov->village_name ?? 'Unknown',
                'slug' => $slug,
                'description' => $ov->description ?? null,
                'description_id' => $ov->description_id ?? null,
                'village_address' => $ov->village_address ?? null,
                'lat' => is_numeric($ov->lat) ? $ov->lat : null,
                'lng' => is_numeric($ov->lng) ? $ov->lng : null,
                'contact_person' => $ov->contact_person ?? null,
                'default_img' => $ov->default_img ?? null,
                'meta_title' => $ov->meta_title ?? null,
                'meta_description' => $ov->meta_description ?? null,
                'is_active' => $ov->is_active ?? true,
                'created_at' => $ov->created_at,
                'updated_at' => $ov->updated_at,
            ]);
        }
        $this->info('Villages: ' . $oldVillages->count() . ' migrated.');
        
        // 3. CATEGORIES - keep new DB categories, skip old categories
        $this->info('Skipping category migration (using new DB categories)...');
        
        // 4. EVENTS
        $this->info('Migrating events...');
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        Event::truncate();
        Image::where('imageable_type', Event::class)->delete();
        foreach ($old->table('events')->get() as $oe) {
            $slug = $oe->slug ?: Str::slug($oe->name ?? ('event-' . uniqid()));
            if (empty($slug)) $slug = 'event-' . ($oe->id ?? uniqid());
            $baseSlug = $slug; $counter = 1;
            while (Event::where('slug', $slug)->exists()) { $slug = $baseSlug . '-' . $counter; $counter++; }
            
            $event = Event::create([
                'category_id' => 1,  // Default to first category
                'village_id' => null,
                'name' => $oe->name ?? 'Unnamed',
                'slug' => $slug,
                'description' => $oe->description ?? '',
                'price' => $oe->price ?? 0,
                'discount' => $oe->discount ?? ($oe->disc ?? 0),
                'location' => $oe->location ?? '',
                'date_event' => $oe->date_event ?? now(),
                'date_event_end' => $oe->date_event_end ?? null,
                'duration' => $oe->duration ?? null,
                'itinerary' => $oe->interary ?? $oe->itinerary ?? null,
                'inclusion' => $oe->inclusion ?? null,
                'exclusion' => $oe->exclusion ?? null,
                'additional' => $oe->additional ?? null,
                'capacity' => $oe->capacity ?? null,
                'is_free' => $oe->is_free ?? false,
                'is_active' => $oe->is_active ?? false,
                'default_img' => $oe->default_img ?? null,
                'meta_title' => $oe->meta_title ?? null,
                'meta_description' => $oe->meta_description ?? null,
                'created_at' => $oe->created_at,
                'updated_at' => $oe->updated_at,
            ]);
            // Image
            if ($oe->default_img) {
                Image::create(['imageable_type' => Event::class, 'imageable_id' => $event->id, 'path' => $oe->default_img, 'is_default' => true]);
            }
        }
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        $this->info('Events: ' . $old->table('events')->count() . ' migrated.');
        
        // 5. HOMESTAY
        $this->info('Migrating homestays...');
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        Homestay::truncate();
        Image::where('imageable_type', Homestay::class)->delete();
        foreach ($old->table('homestay')->get() as $oh) {
            $slug = $oh->slug ?: Str::slug($oh->name ?? ('homestay-' . uniqid()));
            if (empty($slug)) $slug = 'homestay-' . ($oh->id ?? uniqid());
            $baseSlug = $slug; $counter = 1;
            while (Homestay::where('slug', $slug)->exists()) { $slug = $baseSlug . '-' . $counter; $counter++; }
            
            $hs = Homestay::create([
                'category_id' => 1,  // Default to first category
                'village_id' => null,
                'name' => $oh->name ?? 'Unnamed',
                'slug' => $slug,
                'description' => $oh->description ?? null,
                'location' => $oh->location ?? null,
                'price_per_night' => $oh->price_per_night ?? ($oh->price ?? 0),
                'discount' => $oh->discount ?? ($oh->disc ?? 0),
                'facilities' => $oh->facilities ?? null,
                'is_breakfast' => $oh->is_breakfast ?? false,
                'additional_activities' => $oh->additional_activities ?? null,
                'owner_name' => $oh->owner_name ?? 'N/A',
                'check_in_time' => $oh->check_in_time ?? '14:00',
                'check_out_time' => $oh->check_out_time ?? '12:00',
                'additional_notes' => $oh->additional_notes ?? null,
                'map_embed' => $oh->map_embed ?? null,
                'map_lat' => property_exists($oh, 'map_lat') ? $oh->map_lat : null,
                'map_lng' => property_exists($oh, 'map_lng') ? $oh->map_lng : null,
                'max_guests' => $oh->max_guests ?? 2,
                'default_img' => $oh->default_img ?? null,
                'is_active' => $oh->is_active ?? false,
                'meta_title' => $oh->meta_title ?? null,
                'meta_description' => $oh->meta_description ?? null,
                'created_at' => $oh->created_at,
                'updated_at' => $oh->updated_at,
            ]);
            if ($oh->default_img) Image::create(['imageable_type' => Homestay::class, 'imageable_id' => $hs->id, 'path' => $oh->default_img, 'is_default' => true]);
        }
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        $this->info('Homestays: ' . $old->table('homestay')->count() . ' migrated.');
        
        // 6. PACKAGES
        $this->info('Migrating packages...');
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        Package::truncate();
        Image::where('imageable_type', Package::class)->delete();
        foreach ($old->table('packages')->get() as $op) {
            $slug = $op->slug ?: Str::slug($op->name ?? ('package-' . uniqid()));
            if (empty($slug)) $slug = 'package-' . ($op->id ?? uniqid());
            $baseSlug = $slug; $counter = 1;
            while (Package::where('slug', $slug)->exists()) { $slug = $baseSlug . '-' . $counter; $counter++; }
            
            $pkg = Package::create([
                'category_id' => 1,  // Default to first category
                'village_id' => null,
                'created_by' => 1,
                'name' => $op->name ?? 'Unnamed',
                'slug' => $slug,
                'description' => $op->description ?? ($op->desc ?? null),
                'itineraries' => $op->itineraries ?? ($op->itenaries ?? null),
                'inclusion' => $op->inclusion ?? null,
                'exclusion' => $op->exclusion ?? null,
                'terms' => $op->terms ?? ($op->term ?? null),
                'duration' => \Illuminate\Support\Str::limit($op->duration ?? '', 200),
                'preparation' => $op->preparation ?? null,
                'price' => $op->price ?? 0,
                'discount' => $op->discount ?? ($op->disc ?? 0),
                'min_persons' => $op->min_persons ?? 1,
                'max_persons' => $op->max_persons ?? null,
                'default_img' => $op->default_img ?? null,
                'is_active' => $op->is_active ?? false,
                'meta_title' => $op->meta_title ?? null,
                'meta_description' => $op->meta_description ?? null,
                'created_at' => $op->created_at,
                'updated_at' => $op->updated_at,
            ]);
            if ($op->default_img) Image::create(['imageable_type' => Package::class, 'imageable_id' => $pkg->id, 'path' => $op->default_img, 'is_default' => true]);
        }
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        $this->info('Packages: ' . $old->table('packages')->count() . ' migrated.');
        
        // 7. BLOG POSTS
        $this->info('Migrating blog posts...');
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        BlogPost::truncate();
        BlogPostLike::truncate();
        BlogCategory::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        
        // Migrate blog categories from old 'categories' table
        $this->info('Migrating blog categories...');
        foreach ($old->table('categories')->get() as $oc) {
            BlogCategory::create([
                'name' => $oc->name ?? 'Uncategorized',
                'slug' => $oc->slug ?? Str::slug($oc->name ?? 'category'),
                'created_at' => $oc->created_at ?? now(),
            ]);
        }
        foreach ($old->table('post')->get() as $op) {
            $slug = $op->slug ?: Str::slug($op->post_title ?? ('post-' . uniqid()));
            if (empty($slug)) $slug = 'post-' . ($op->id ?? uniqid());
            $baseSlug = $slug; $counter = 1;
            while (BlogPost::where('slug', $slug)->exists()) { $slug = $baseSlug . '-' . $counter; $counter++; }
            
            $post = BlogPost::create([
                'author_id' => 1,
                'category_id' => 1,  // Default to first category
                'village_id' => null,
                'title' => $op->post_title ?? 'Untitled',
                'slug' => $slug,
                'excerpt' => strip_tags(Str::limit($op->post_content ?? '', 300)),
                'content' => $op->post_content ?? '',
                'featured_image' => $op->post_thumbnail ?? null,
                'meta_description' => strip_tags(Str::limit($op->post_content ?? '', 160)),
                'status' => ($op->isPublished ?? 0) ? 'published' : 'draft',
                'published_at' => ($op->isPublished ?? 0) ? ($op->created_at ?? now()) : null,
                'views' => $op->views ?? 0,
                'created_at' => $op->created_at,
                'updated_at' => $op->updated_at,
            ]);
            
            // Likes from JSON
            if ($op->liked_by) {
                $likes = json_decode($op->liked_by, true);
                if (is_array($likes)) {
                    foreach ($likes as $uid) {
                        BlogPostLike::create(['post_id' => $post->id, 'user_id' => $uid]);
                    }
                }
            }
        }
        $this->info('Blog posts: ' . $old->table('post')->count() . ' migrated.');
        
        // 8. SLIDERS
        $this->info('Migrating sliders...');
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        Slider::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        foreach ($old->table('slider')->get() as $os) {
            Slider::create([
                'village_id' => $os->village_id ?? null,
                'title' => $os->title ?? null,
                'subtitle' => $os->subtitle ?? null,
                'image' => $os->image ?? '',
                'image_webp' => $os->image_webp ?? null,
                'link' => $os->link ?? null,
                'button_text' => $os->button_text ?? null,
                'sort_order' => $os->sort_order ?? 0,
                'is_active' => $os->is_active ?? true,
                'created_at' => $os->created_at,
                'updated_at' => $os->updated_at,
            ]);
        }
        
        // 9. REVIEWS - skip due to potential duplicate issues
        $this->info('Skipping reviews migration...');
        /*DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        Review::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        foreach ($old->table('reviews')->get() as $or) {
            Review::create([
                'reviewable_type' => $or->reviewable_type ?? Package::class,
                'reviewable_id' => $or->reviewable_id ?? 0,
                'user_id' => $or->user_id ?? 1,
                'rating' => $or->rating ?? 5,
                'comment' => $or->comment ?? null,
                'is_approved' => $or->is_approved ?? true,
                'created_at' => $or->created_at,
                'updated_at' => $or->updated_at,
            ]);
        }*/
        
        // 10. OUR TEAM
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        OurTeam::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        foreach ($old->table('our_teams')->get() as $ot) {
            OurTeam::create([
                'name' => $ot->name ?? '',
                'position' => $ot->position ?? null,
                'bio' => $ot->bio ?? null,
                'photo' => $ot->photo ?? null,
                'linkedin' => $ot->linkedin ?? null,
                'instagram' => $ot->instagram ?? null,
                'sort_order' => $ot->sort_order ?? 0,
                'is_active' => $ot->is_active ?? true,
                'created_at' => $ot->created_at,
                'updated_at' => $ot->updated_at,
            ]);
        }
        
        $this->info('Migration completed successfully!');
    }
}
