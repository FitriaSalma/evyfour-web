<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Article;
use App\Models\Category;
use App\Models\Date;
use App\Models\Connect;
use App\Models\About;

class ArticleController extends Controller
{
    public function index()
    {
        $category = '';
        if(request('category')) {
            $category = Category::firstWhere('slug', request('category'));
            $title = ' by Category';
            $category = $category->name;
        }

        return view('articles', [
            'page' => 'Article',
            'title' => 'Article',
            'category' => $category,
            'articles' => Article::latest('created_at')->filter(request(['search', 'category']))->paginate(6)->withQueryString(),
            'dates' => true,
            'show' => About::first(),
            'agendas' => Date::all(),
            'varticles' => Article::latest()->take(2)->where('video', '!=', null)->get(),
            'categories' => Category::latest()->take(4)->get(),
            'contacts' => Connect::where('type', '=', 'Contact')->get(),
            'socials' => Connect::where('type', '=', 'Social')->get(),
            'channels' => Connect::where('type', '=', 'Channel')->get()
        ]);
    }
    public function show(Article $article)
    {
        return view('article', [
            'page' => 'Article',
            'title' => "Article",
            'article' => $article,
            'dates' => true,
            'show' => About::first(),
            'agendas' => Date::all(),
            'varticles' => Article::latest()->take(2)->where('video', '!=', null)->get(),
            'categories' => Category::latest()->take(4)->get(),
            'agendas' => Date::all(),
            'contacts' => Connect::where('type', '=', 'Contact')->get(),
            'socials' => Connect::where('type', '=', 'Social')->get(),
            'channels' => Connect::where('type', '=', 'Channel')->get()
        ]);
    }
}
