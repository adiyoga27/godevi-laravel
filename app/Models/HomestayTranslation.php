<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'homestay_id', 'lang', 'name', 'description', 'location',
    'facilities', 'additional_activities', 'additional_notes',
])]
class HomestayTranslation extends Model
{
    use HasFactory;

    public function homestay(): BelongsTo
    {
        return $this->belongsTo(Homestay::class);
    }
}
