<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Cviebrock\EloquentSluggable\Sluggable;

use function PHPUnit\Framework\returnSelf;

class Article extends Model
{
    use HasFactory, Sluggable;

    protected $guarded = ['id'];
    // protected $with = ['category', 'team'];
    protected $with = ['category'];


    public function scopeFilter($query, array $filters)
    {
        // if(isset($filters['search']) ? $filters['search'] : false) {
        //     return $query->where('title', 'like', '%'. $filters['search'] .'%')
        //                  ->orWhere('body', 'like', '%'. $filters['search'] .'%');
        // }

        $query->when($filters['search'] ?? false, function($query, $search) {
            return $query->where(function($query) use ($search) {
                $query->where('title', 'like', '%'. $search .'%')
                ->orWhere('body', 'like', '%'. $search .'%');
            });
        });

        $query->when($filters['category'] ?? false, function($query, $category) {
            return $query->whereHas('category', function($query) use ($category) {
                $query->where('slug', $category);
            });
        });
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function date()
    {
        return $this->belongsTo(Date::class);
    }
    // public function team()
    // {
    //     return $this->belongsTo(Team::class);
    // }

    public function getRouteKeyName()
    {
        return 'slug';
    }

    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => 'title'
            ]
        ];
    }
    // public static function find($slug)
    // {
    //     $articles = Article::all();
        // $article = [];
        // foreach($articles as $a){
        //     if($a["slug"] === $slug){
        //         $article = $a;
        //     } 
        // }
        // return $article;

        // return $articles->firstWhere('slug', $slug);
    // }

}

// class Article extends Eloquent
// {
//     use Sluggable;

//     protected $fillable = ['title'];

//     public function sluggable(): array
//     {
//         return [
//             'slug' => [
//                 'source' => 'title'
//             ]
//         ];
//     }
    
// }
