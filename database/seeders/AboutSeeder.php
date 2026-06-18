<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\About;

class AboutSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // $table->string('name');
        // $table->text('body');
        // $table->string('image');
        // $table->string('quotes');
        // $table->string('video');
        // $table->text('footer');
        // $table->text('sponsorship');
        About::create([
            'name' => 'evyfour',
            'body' => 'EvyFour merupakan channel YouTube asli dari kabupaten Klaten yang bermula dari 4 orang teman yang memiliki keahlian di
            bidangnya masing-masing, baik dibidang teknis maupun non teknis. EvyFour mulai
            berdiri sejak bulan Mei 2021 yang menyuguhkan konten berupa podcast dan
            masih konsisten menyediakan suguhan yang berkualitas, informatif, menginspirasi, serta menghibur kepada para penonton YouTube sampai saat ini. Seiring Berjalannya waktu, konten yang semulai hanya berbentuk podcast semakin
            berkembang dan variatif. Hingga akhirnya, saat ini Evyfour membuka layanan media kreatif untuk membatu memenuhi kebutuhan komunikasi suatu korporasi bisnis maupun perorangan.',
            'image' => 'img/gunung.jpg',
            'quotes' => 'Optimasi Digital Anda dengan Media yang Baik',
            'video' => 'https://youtu.be/SvmWvkin7uk',
            'footer' => 'EvyFour merupakan channel YouTube asli dari kabupaten Klaten yang berdiri sejak bulan Mei 2021. Menyuguhkan konten yang berkualitas, informatif, menginspirasi, serta menghibur kepada para penonton.',
            'sponsorship' => 'Sponsorship adalah bentuk pemasaran untuk mempromosikan merek atau produk melalui dukungan kegiatan atau acara tertentu. Dalam hal ini Evyfour menawarkan layanan pemasaran melalui video pada channel YouTube Evyfour serta konten-konten pada media sosial Evyfour. Jika produk panjenengan ingin ditaruh di setiap video Evyfour silakan mengisi formulir dengan memencet tombol dibawah ini:',
            'phone' => '+62 858-9530-6839 (Randi Rahmawan)',
            'whatsapp' => '6285895306839',
            'email' => 'evfourproduction@gmail.com'
        ]);
        
    }
}
