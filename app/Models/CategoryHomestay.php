<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'slug', 'description', 'is_active'])]
class CategoryHomestay extends Model
{
    use HasFactory;

    protected $table = 'category_homestay';

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function homestays(): HasMany
    {
        return $this->hasMany(Homestay::class, 'category_id');
    }
}
