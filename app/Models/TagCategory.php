<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['name', 'slug', 'is_active'])]
class TagCategory extends Model
{
    use HasFactory;

    protected $table = 'tag_categories';

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }
}
