<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'name', 'position', 'bio', 'photo', 'linkedin',
    'instagram', 'sort_order', 'is_active',
])]
class OurTeam extends Model
{
    use HasFactory;

    protected $table = 'our_teams';

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
