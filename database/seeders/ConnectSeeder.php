<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Connect;

class ConnectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // $table->string('name');
        // $table->string('link');
        // $table->string('image');
        // $table->string('type');
        Connect::create([
            'name' => 'Klaten, Jawa Tengah',
            'link' => 'https://goo.gl/maps/L5zvu3yup1vxZnxZ8',
            'image' => 'geo-alt',
            'type' => 'Contact'
        ]);
        Connect::create([
            'name' => '085895306839',
            'link' => 'https://wa.me/6285895306839',
            'image' => 'whatsapp',
            'type' => 'Contact'
        ]);
        Connect::create([
            'name' => 'evfourproduction@gmail.com',
            'link' => 'mailto:evfourproduction@gmail.com',
            'image' => 'envelope',
            'type' => 'Contact'
        ]);

        Connect::create([
            'name' => 'YouTube',
            'link' => 'https://www.youtube.com/@evyfour',
            'image' => 'youtube',
            'type' => 'Channel'
        ]);
        Connect::create([
            'name' => 'Instagram',
            'link' => 'https://www.instagram.com/evyfour',
            'image' => 'instagram',
            'type' => 'Channel'
        ]);
        Connect::create([
            'name' => 'Tiktok',
            'link' => 'https://www.tiktok.com/@evfourproduction',
            'image' => 'tiktok',
            'type' => 'Channel'
        ]);
        Connect::create([
            'name' => 'Spotify',
            'link' => 'https://open.spotify.com/show/7BAOBH05aKH3hn7EdW2FYK?si=ae158cf8dcfd4ae6',
            'image' => 'spotify',
            'type' => 'Channel'
        ]);
        
        Connect::create([
            'name' => 'Youtube',
            'link' => 'https://www.youtube.com/@evyfour',
            'image' => 'youtube',
            'type' => 'Social'
        ]);
        Connect::create([
            'name' => 'Instagram',
            'link' => 'https://www.instagram.com/evyfour',
            'image' => 'instagram',
            'type' => 'Social'
        ]);
        Connect::create([
            'name' => 'Tiktok',
            'link' => 'https://www.tiktok.com/@evfourproduction',
            'image' => 'tiktok',
            'type' => 'Social'
        ]);
        Connect::create([
            'name' => 'Spotify',
            'link' => 'https://open.spotify.com/show/7BAOBH05aKH3hn7EdW2FYK?si=ae158cf8dcfd4ae6',
            'image' => 'spotify',
            'type' => 'Social'
        ]);
    }
}
