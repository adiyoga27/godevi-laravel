<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\VillageDetail;
use Illuminate\Database\Seeder;

class VillageSeeder extends Seeder
{
    public function run(): void
    {
        $villagerUser = User::role('villager')->first();

        $villages = [
            ['village_name' => 'Penglipuran Village', 'slug' => 'penglipuran', 'village_address' => 'Bangli, Bali', 'lat' => -8.4187, 'lng' => 115.3582],
            ['village_name' => 'Tenganan Village', 'slug' => 'tenganan', 'village_address' => 'Karangasem, Bali', 'lat' => -8.4777, 'lng' => 115.5667],
            ['village_name' => 'Trunyan Village', 'slug' => 'trunyan', 'village_address' => 'Kintamani, Bali', 'lat' => -8.2353, 'lng' => 115.3903],
            ['village_name' => 'Ubud Village', 'slug' => 'ubud', 'village_address' => 'Gianyar, Bali', 'lat' => -8.5069, 'lng' => 115.2624],
        ];

        foreach ($villages as $v) {
            VillageDetail::create($v + ['user_id' => $villagerUser?->id ?? 1, 'is_active' => true]);
        }
    }
}
