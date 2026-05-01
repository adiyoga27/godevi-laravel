<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'user_id', 'village_name', 'slug', 'description', 'description_id',
    'village_address', 'lat', 'lng', 'contact_person', 'default_img',
    'meta_title', 'meta_description', 'is_active',
])]
class VillageDetail extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'lat' => 'decimal:8',
            'lng' => 'decimal:8',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function events(): HasMany
    {
        return $this->hasMany(Event::class, 'village_id');
    }

    public function homestays(): HasMany
    {
        return $this->hasMany(Homestay::class, 'village_id');
    }

    public function packages(): HasMany
    {
        return $this->hasMany(Package::class, 'village_id');
    }

    public function blogPosts(): HasMany
    {
        return $this->hasMany(BlogPost::class, 'village_id');
    }

    public function bankAccounts(): HasMany
    {
        return $this->hasMany(BankAccount::class, 'village_id');
    }

    public function sliders(): HasMany
    {
        return $this->hasMany(Slider::class, 'village_id');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeBySlug($query, string $slug)
    {
        return $query->where('slug', $slug);
    }
}
