<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Article;
use App\Models\Category;
use App\Models\Merchandise;
use App\Models\Service;
use App\Models\Team;
use App\Models\Type;
use App\Models\Date;


class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // \App\Models\User::factory(10)->create();
        User::create([
            'name' => 'Fitria',
            'email' => 'fitriasalmafourth@gmail.com',
            'password' => bcrypt('123456'),
            'is_admin' => true,
            'allowed' => true
        ]);
        User::create([
            'name' => 'Evyfour',
            'email' => 'evfourproduction@gmail.com',
            'password' => bcrypt('klaten04'),
            'is_admin' => true,
            'allowed' => true

        ]);
        User::create([
            'name' => 'Penulis 1',
            'email' => 'penulispertama@gmail.com',
            'password' => bcrypt('klaten01')

        ]);
        User::create([
            'name' => 'Penulis 2',
            'email' => 'penuliskedua@gmail.com',
            'password' => bcrypt('klaten02')

        ]);

        Team::create([
            'name' => 'Salma',
            'section' => 'Editor',
            'gender' => 'Perempuan',
            'phone' => '081234567890',
            'address' => 'Kalikotes'
        ]);
        Team::create([
            'name' => 'Randy',
            'section' => 'Manager',
            'gender' => 'Laki-laki',
            'phone' => '081234567890',
            'address' => 'Gondang'
        ]);

        
        // Date::create([
        //     'category_id'=> '1',
        //     'name' => 'Telusur Sejarah Gondang',
        //     'date' => '2023-02-19'
        // ]);
        // Date::create([
        //     'category_id'=> '2',
        //     'name' => 'Podcast Kades',
        //     'date' => '2023-02-19'
        // ]);
        // Date::create([
        //     'category_id'=> '1',
        //     'name' => 'Telusur Sejarah Ngawen',
        //     'date' => '2023-02-23'
        // ]);
        // Date::create([
        //     'category_id'=> '2',
        //     'name' => 'Podcast Tanaman Hias',
        //     'date' => '2023-03-08'
        // ]);
        

        $this->call(AboutSeeder::class);
        $this->call(ArticleSeeder::class);
        $this->call(ConnectSeeder::class);
        $this->call(ServiceSeeder::class);
        // $this->call(MerchandiseSeeder::class);
        
    }
}
