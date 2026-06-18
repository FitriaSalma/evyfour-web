<?php

namespace Database\Seeders;

use App\Models\Merchandise;
use Illuminate\Database\Seeder;

class MerchandiseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Merchandise::create([
            'name' => 'Kaos Evyfour',
            'slug' => 'kaos-evyfour',
            'type' => 'Kaos',
            'price' => 45000,
            'amount' => 12,
            'description' => 'Kaos kebersamaan'
        ]);
        Merchandise::create([
            'name' => 'Totebag Evyfour',
            'slug' => 'totebag-evyfour',
            'type' => 'Tas',
            'price' => 25000,
            'amount' => 7,
            'description' => 'Tas totebag bahan canvas'
        ]);
        Merchandise::create([
            'name' => 'Earphone',
            'slug' => 'earphone',
            'type' => 'Elektronik',
            'price' => 85000,
            'amount' => 3,
            'description' => 'Earphone suara halus'
        ]);
        Merchandise::create([
            'name' => 'Kaos Evyfour 2',
            'slug' => 'kaos-evyfour-2',
            'type' => 'Kaos',
            'price' => 45000,
            'amount' => 10,
            'description' => 'Kaos dengan desain terbaru'
        ]);
    }
}
