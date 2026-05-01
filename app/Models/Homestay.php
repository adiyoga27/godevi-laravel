<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable([
    'category_id', 'village_id', 'name', 'slug', 'description', 'location',
    'price_per_night', 'discount', 'facilities', 'is_breakfast',
    'additional_activities', 'owner_name', 'check_in_time', 'check_out_time',
    'additional_notes', 'map_embed', 'map_lat', 'map_lng', 'max_guests',
    'default_img', 'is_active', 'meta_title', 'meta_description',
])]
class Homestay extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'homestay';

    protected function casts(): array
    {
        return [
            'price_per_night' => 'decimal:2',
            'discount' => 'decimal:2',
            'map_lat' => 'decimal:8',
            'map_lng' => 'decimal:8',
            'is_breakfast' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(CategoryHomestay::class, 'category_id');
    }

    public function village(): BelongsTo
    {
        return $this->belongsTo(VillageDetail::class, 'village_id');
    }

    public function translations(): HasMany
    {
        return $this->hasMany(HomestayTranslation::class);
    }

    public function images(): MorphMany
    {
        return $this->morphMany(Image::class, 'imageable');
    }

    public function reviews(): MorphMany
    {
        return $this->morphMany(Review::class, 'reviewable');
    }

    public function bookings(): MorphMany
    {
        return $this->morphMany(Booking::class, 'bookable');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeBySlug($query, string $slug)
    {
        return $query->where('slug', $slug);
    }

    public function scopeAvailable($query)
    {
        return $query->where('is_active', true)->where('max_guests', '>', 0);
    }
}
