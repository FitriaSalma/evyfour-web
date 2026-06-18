<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\About;
use App\Models\Connect;
use App\Models\Type;
use App\Models\Category;
use App\Models\Article;
use App\Models\Merchandise;
use App\Models\Date;
use App\Models\Work;
use App\Http\Controllers\Controller;

class HomeController extends Controller
{
    public function index()
    {
        return view('home', [
            'page' => 'Home',
            "title" => "Home",
            'show' => About::first(),
            'dates' => true,
            'types' => Type::latest('id')->take(4)->where('id', '!=', 1)->get(),
            'agendas' => Date::all(),
            'varticles' => Article::latest()->take(3)->where('video', '!=', null)->get(),
            'categories' => Category::latest()->take(4)->get(),
            'works' => Work::latest()->take(3)->get(),
            'articles' => Article::latest()->take(4)->get(),
            'merchandises' => Merchandise::latest()->take(3)->get(),
            'contacts' => Connect::where('type', '=', 'Contact')->get(),
            'socials' => Connect::where('type', '=', 'Social')->get(),
            'channels' => Connect::where('type', '=', 'Channel')->get()
        ]);
    }
}
