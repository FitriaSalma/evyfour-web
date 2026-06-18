<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Article;
use App\Models\Category;
use App\Models\Merchandise;
use App\Models\Service;
use App\Models\Type;


class ServiceSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        Type::create([
            'name' => 'Other',
            'slug' => 'other',
            'logo' => 'gear',
            'description' => 'Custom or Combine Services'
        ]);
        Type::create([
            'name' => 'Copy Writer',
            'slug' => 'copy-writer',
            'logo' => 'pen',
            'description' => 'Article, Ads Copy, Etc'
        ]);
        Type::create([
            'name' => 'Graphic Design',
            'slug' => 'graphic-design',
            'logo' => 'bezier',
            'description' => 'Social Media Content Logo, Eflyer, Infographic'
        ]);
        Type::create([
            'name' => 'Fotography',
            'slug' => 'fotography',
            'logo' => 'camera',
            'description' => 'Photo Shoot, Ambience, Etc'
        ]);
        Type::create([
            'name' => 'Videography',
            'slug' => 'videography',
            'logo' => 'camera-reels',
            'description' => 'Video shoot, Product, Story Telling Animation, Motion Graphic'
        ]);
        
        Service::create([
            'type_id' => 1,
            'name' => 'Custom Service',
            'price_min' => 200000,
            'price_max' => 5000000,
            'description' => 'Layanan sesuai pesanan'
        ]);
        Service::create([
            // 'id' => 99,
            'type_id' => 5,
            'name' => 'Other Video',
            'price_min' => 50000,
            'price_max' => 5000000,
            'description' => 'Custom Order'
        ]);
        Service::create([
            'type_id' => 5,
            'name' => 'Video Personal Profile',
            'price_min' => 1000000,
            'price_max' => 3000000,
            'description' => 'Peralatan Standar, Editor , Operasional Tim, Video full HD'
        ]);
        Service::create([
            'type_id' => 5,
            'name' => 'Video Company Profile',
            'price_min' => 3000000,
            'price_max' => 5000000,
            'description' => 'Peralatan Standar, Braind Ide, Editor Profesional, Operasional Tim, Video full HD'
        ]);
        Service::create([
            'type_id' => 5,
            'name' => 'Video Produk',
            'price_min' => 2500000,
            'price_max' => 6000000,
            'description' => 'Peralatan Standar, Editor , Operasional Tim, Video full HD'
        ]);
        Service::create([
            // 'id' => 99,
            'type_id' => 4,
            'name' => 'Other Photo',
            'price_min' => 50000,
            'price_max' => 5000000,
            'description' => 'Custom Order'
        ]);
        Service::create([
            // 'id' => 99,
            'type_id' => 3,
            'name' => 'Other Design',
            'price_min' => 50000,
            'price_max' => 5000000,
            'description' => 'Custom Order'
        ]);
        Service::create([
            // 'id' => 99,
            'type_id' => 2,
            'name' => 'Other Writing',
            'price_min' => 50000,
            'price_max' => 5000000,
            'description' => 'Custom Order'
        ]);
    }
}