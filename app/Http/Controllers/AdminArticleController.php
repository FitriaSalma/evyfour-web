<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;
use App\Models\Team;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use \Cviebrock\EloquentSluggable\Services\SlugService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;


class AdminArticleController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        // if(auth()->guest() || auth()->user()->email !== 'fitriasalmafourth@gmail.com') {
        //     abort(403);
        // }
        // $this->authorize('admin');

        $category = '';
        $title = '';
        $index = '';
        $categoryname = '';
        if(request('category')) {
            $category = Category::firstWhere('slug', request('category'));
            // $title = ' by Category';
            $categoryname = $category->name;
            $title = ' by Category ';
            $index = 'category';
        }
        $login = auth()->user()->is_admin;
        $articles = Article::latest()->filter(request(['category']))->paginate(15)->withQueryString();

        if($login == false){
            $articles = Article::latest()->where('user_id', auth()->user()->id)->filter(request(['category']))->paginate(15)->withQueryString();

        }
            // return Article::where('user_id', auth()->user()->id)->get();
        return view('admin.articles.index', [
            // 'articles'
            'articles' => $articles,
            'categories' => Category::all(),
            'index' => $index,
            'title' => $title,
            'categoryname' => $categoryname,
            'categoryslug' => $category
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.articles.create',  [
            'categories' => Category::all(),
            'teams' => Team::all(),
            'users' => User::all(),
            'admin' => auth()->user()->is_admin,
            'user' => Auth::user()
        ]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'user_id' => 'required',
            'title' => 'required|max:255',
            'slug' => 'required|unique:articles',
            'video' => 'nullable',
            'category_id' => 'required',
            'thumbnail' => 'image|file|max:2024',
            'body'=> 'required'
        ]);

        if($request->file('thumbnail')){
            $validatedData['thumbnail'] = $request->file('thumbnail')->store('thumbnails');
        }

        $validatedData['excerpt'] = Str::limit(strip_tags($request->body), 150);

        Article::create($validatedData);
        
        return redirect('/admin/articles')->with('success', 'New article has been added!');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Article  $article
     * @return \Illuminate\Http\Response
     */
    public function show(Article $article)
    {
        return view('admin.articles.show', [
            'article' => $article
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Article  $article
     * @return \Illuminate\Http\Response
     */
    public function edit(Article $article)
    {
        return view('admin.articles.edit', [
            'article' => $article,
            'categories' => Category::all(),
            'users' => User::all(),
            'admin' => auth()->user()->is_admin,
            'teams' => Team::all()
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Article  $article
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Article $article)
    {
        $rules = [
            'user_id' => 'required',
            'title' => 'required|max:255',
            'slug' => 'required',
            'video' => 'nullable',
            'category_id' => 'required',
            // 'team_id' => 'required',
            'thumbnail' => 'image|file|max:2024',
            'body'=> 'required'
        ];

        if($request->file('thumbnail')) {
            $validatedData['thumbnail'] = $request->file('thumbnail')->store('thumbnails');
        }

        $validatedData = $request->validate($rules);

        if($request->file('thumbnail')) {
            if($request->oldThumbnail){
                Storage::delete($request->oldThumbnail);
            }
            $validatedData['thumbnail'] = $request->file('thumbnail')->store('thumbnails');
        }

        $validatedData['excerpt'] = Str::limit(strip_tags($request->body), 150);

        Article::where('id', $article->id)
            ->update($validatedData);

        return redirect('/admin/articles')->with('success', 'Article has been updated!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Article  $article
     * @return \Illuminate\Http\Response
     */
    public function destroy(Article $article)
    {
        if($article->thumbnail) {
            Storage::delete($article->thumbnail);
        }
        Article::destroy($article->id);

        return redirect('/admin/articles')->with('success', 'An article has been deleted!');
    }

    public function report()
    {
        $category = '';
        $title = '';
        $index = '';
        if(request('category')) {
            $category = Category::firstWhere('slug', request('category'));
            // $title = ' by Category';
            $category = $category->name;
            $title = ' by Category ';
            $index = 'category';
        }
        $login = auth()->user()->is_admin;
        $articles = Article::latest()->filter(request(['category']))->paginate(15)->withQueryString();

        if($login == false){
            $articles = Article::latest()->where('user_id', auth()->user()->id)->filter(request(['category']))->paginate(15)->withQueryString();

        }
            // return Article::where('user_id', auth()->user()->id)->get();
        return view('admin.articles.report', [
            // 'articles'
            'articles' => $articles,
            'categories' => Category::all(),
            'index' => $index,
            'title' => $title,
            'category' => $category
        ]);
    }

    public function checkSlug(Request $request)
    {
        $slug = SlugService::createSlug(Article::class, 'slug', $request->title);
        return response()->json(['slug' => $slug]);
    }

}
