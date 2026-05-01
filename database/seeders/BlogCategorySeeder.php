<?php

namespace Database\Seeders;

use App\Models\BlogCategory;
use Illuminate\Database\Seeder;

class BlogCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Travel Tips',     'slug' => 'travel-tips',     'color' => '#3498db'],
            ['name' => 'Culture',         'slug' => 'culture',         'color' => '#e74c3c'],
            ['name' => 'Nature',          'slug' => 'nature',          'color' => '#2ecc71'],
            ['name' => 'Food & Culinary', 'slug' => 'food-culinary',   'color' => '#f39c12'],
            ['name' => 'Events',          'slug' => 'events',          'color' => '#9b59b6'],
            ['name' => 'Village Life',    'slug' => 'village-life',    'color' => '#1abc9c'],
        ];

        foreach ($categories as $cat) {
            BlogCategory::create($cat);
        }
    }
}
