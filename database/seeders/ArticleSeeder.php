<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Article;
use App\Models\Category;
use App\Models\Merchandise;
use App\Models\Service;
use App\Models\Type;


class ArticleSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        Article::create([
            'category_id' => '1',
            'user_id' => '3',
            'title' => 'Atikel Pertama',
            'slug' => 'artikel-pertama',
            // 'thumbnail' => 'folder',
            'excerpt' => 'Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industrys standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book.',
            'body' => 'Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industrys standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.'
        ]);        
        Article::create([
            'category_id' => '2',
            'user_id' => '3',
            'title' => 'Atikel Kedua',
            'slug' => 'artikel-kedua',
            // 'thumbnail' => 'folder',
            'excerpt' => 'It is a long established fact that a reader will be distracted by the readable content of a page when looking at its layout.',
            'body' => 'It is a long established fact that a reader will be distracted by the readable content of a page when looking at its layout. The point of using Lorem Ipsum is that it has a more-or-less normal distribution of letters, as opposed to using Content here, content here, making it look like readable English. Many desktop publishing packages and web page editors now use Lorem Ipsum as their default model text, and a search for lorem ipsum will uncover many web sites still in their infancy. Various versions have evolved over the years, sometimes by accident, sometimes on purpose (injected humour and the like).'
        ]);
        Article::create([
            'category_id' => '1',
            'user_id' => '4',
            'title' => 'Atikel Ketiga',
            'slug' => 'artikel-ketiga',
            // 'thumbnail' => 'folder',
            'excerpt' => 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Quo, voluptate fugiat voluptates architecto consequatur praesentium nemo consequuntur natus fuga cum dicta!',
            'body' => 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Quo, voluptate fugiat voluptates architecto consequatur praesentium nemo consequuntur natus fuga cum dicta! Nisi tenetur expedita nulla ipsum sed corporis quia alias culpa a dolor esse hic error minima dolorem laborum blanditiis, repudiandae laudantium ullam est deleniti. Vel placeat facere hic impedit suscipit, dolorem magnam minus rem praesentium autem modi, dolor eaque ipsam! Sint laudantium, veritatis earum vitae nostrum maxime quo pariatur nesciunt voluptatum non labore qui, sunt excepturi nulla corporis, minus perferendis delectus inventore. Id voluptatem repudiandae atque iure officiis cumque aut sapiente animi cupiditate blanditiis sed voluptates molestiae, minus enim?'
        ]);
        Article::create([
            'category_id' => '1',
            'title' => 'Atikel Keempat',
            'slug' => 'artikel-keempat',
            // 'thumbnail' => 'folder',
            'excerpt' => 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Quo, voluptate fugiat voluptates architecto consequatur praesentium nemo consequuntur natus fuga cum dicta!',
            'body' => 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Quo, voluptate fugiat voluptates architecto consequatur praesentium nemo consequuntur natus fuga cum dicta! Nisi tenetur expedita nulla ipsum sed corporis quia alias culpa a dolor esse hic error minima dolorem laborum blanditiis, repudiandae laudantium ullam est deleniti. Vel placeat facere hic impedit suscipit, dolorem magnam minus rem praesentium autem modi, dolor eaque ipsam! Sint laudantium, veritatis earum vitae nostrum maxime quo pariatur nesciunt voluptatum non labore qui, sunt excepturi nulla corporis, minus perferendis delectus inventore. Id voluptatem repudiandae atque iure officiis cumque aut sapiente animi cupiditate blanditiis sed voluptates molestiae, minus enim?'
        ]);

        Category::create([
            'name' => 'Telusur Sejarah',
            'slug' => 'telusur-sejarah'
        ]);
        Category::create([
            'name' => 'Podcast',
            'slug' => 'podcast'
        ]);
    }
}