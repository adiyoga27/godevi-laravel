<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['instagram_id', 'image_url', 'caption', 'permalink', 'is_active'])]
class InstagramFeed extends Model
{
    use HasFactory;

    protected $table = 'instagram_feeds';

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }
}
