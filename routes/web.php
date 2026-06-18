<?php

use App\Models\Review;
use App\Models\Qna;
use App\Models\Team;
use App\Models\Type;
use App\Models\About;
use App\Models\Client;
use App\Models\Work;
use App\Models\Article;
use App\Models\Comment;
use App\Models\Connect;
use App\Models\Service;
use App\Models\Category;
use App\Models\Merchandise;
use App\Models\Date;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\FormReviewController;
use App\Http\Controllers\SponsorshipController;
use App\Http\Controllers\AdminArticleController;
use App\Http\Controllers\AdminCategoryController;
use App\Http\Controllers\AdminServiceController;
use App\Http\Controllers\AdminTypeController;
use App\Http\Controllers\AdminTeamController;
use App\Http\Controllers\AdminQnaController;
use App\Http\Controllers\AdminDateController;
use App\Http\Controllers\AdminCustomerController;
use App\Http\Controllers\AdminOrderController;
use App\Http\Controllers\AdminSponsorshipController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\ReportOrderController;
use App\Http\Controllers\ReportSponsorshipController;
use App\Http\Controllers\SponsorshipDateController;
use App\Models\Sponsorship;
use App\Models\SponsorTimetable;
use App\Models\Order;
use App\Models\OrderTimetable;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', [HomeController::class, 'index']);
// Route::get('/', function () {
//     return view('home', [
//         'page' => 'Home',
//         "title" => "Home",
//         'show' => About::first(),
//         'dates' => true,
//         'types' => Type::all(),
//         'categories' => Category::all(),
//         'articles' => Article::latest()->take(2)->get(),
//         'merchandises' => Merchandise::latest()->take(3)->get()
//     ]);
// });

Route::get('/service', function () {
    return view('types', [
        'page' => 'Service',
        "title" => "Services",
        'types' => Type::latest('id')->where('id', '!=', 1)->get(),
        'otherType' => Type::where('id', '=', 1)->get()->first(),
        // 'otherType' => $other->first(),
        // $typeSlug = $type->get['slug'];
        // first(),
        // 'dates' => false,
        'show' => About::first(),
        'agendas' => Date::all(),
        'varticles' => Article::latest()->take(2)->where('video', '!=', null)->get(),
        'categories' => Category::latest()->take(4)->get(),
        'articles' => Article::latest()->get(),
        'contacts' => Connect::where('type', '=', 'Contact')->get(),
        'socials' => Connect::where('type', '=', 'Social')->get(),
        'channels' => Connect::where('type', '=', 'Channel')->get()
    ]);
});
Route::get('/service/sponsorship', function() {
    return view('sponsorship', [
        'page' => 'Service',
        "title" => "Sponsorship",
        'services' => Service::latest('id')->get(),
        // 'dates' => false,
        'show' => About::first(),
        'agendas' => Date::all(),
        'varticles' => Article::latest()->take(2)->where('video', '!=', null)->get(),
        'categories' => Category::latest()->take(4)->get(),
        'articles' => Article::all(),
        'contacts' => Connect::where('type', '=', 'Contact')->get(),
        'socials' => Connect::where('type', '=', 'Social')->get(),
        'channels' => Connect::where('type', '=', 'Channel')->get()
    ]);
});
Route::get('/service/{type:slug}', function(Type $type) {
    return view('services', [
        'page' => 'Service',
        "title" => "Services",
        'services' => Service::where('type_id', '=', $type->id)->latest('id')->get(),
        'type' => $type,
        // 'types' => Type::latest('id')->where('id', '!=', 1)->get(),
        // 'dates' => false,
        'show' => About::first(),
        'agendas' => Date::all(),
        'varticles' => Article::latest()->take(2)->where('video', '!=', null)->get(),
        'categories' => Category::latest()->take(4)->get(),
        'articles' => Article::all(),
        'contacts' => Connect::where('type', '=', 'Contact')->get(),
        'socials' => Connect::where('type', '=', 'Social')->get(),
        'channels' => Connect::where('type', '=', 'Channel')->get()
    ]);
});


Route::get('/article', [ArticleController::class, 'index']);
Route::get('/article/{article:slug}', [ArticleController::class, 'show']);

// Route::get('article/{category:slug}', [CategoryController::class, 'index']);
// Route::get('article/category/{category:slug}', function(Category $category){
//     return view('articles', [
//         'page' => 'Article',
//         'title' => "Article by Category",
//         'articles' => $category->articles->load('category'),
//         'categor' => $category->name,
//         'dates' => true,
//         'categories' => Category::all(),
//         'agendas' => Date::all()
//     ]);
// });
// Route::get('/article', function(){
//     return view('partials/categories', [
//         'page' => 'Article',
//         'title' => 'Category',
//         'dates' => true,
//         'categories' => Category::all()
//     ]);
// });

Route::get('/merchandise', function () {
    return view('merchandises', [
        'page' => 'Merchandise',
        "title" => "Merchandise",
        'merchandises' => Merchandise::latest()->get(),
        'agendas' => Date::all(),
        'varticles' => Article::latest()->take(2)->where('video', '!=', null)->get(),
        'categories' => Category::latest()->take(4)->get(),
        'articles' => Article::all(),
        'contacts' => Connect::where('type', '=', 'Contact')->get(),
        'socials' => Connect::where('type', '=', 'Social')->get(),
        'channels' => Connect::where('type', '=', 'Channel')->get()
    ]);
});
Route::get('/merchandise/{merchandise:slug}', function(Merchandise $merchandise) {
    return view('merchandise', [
        'page' => 'Merchandise',
        "title" => "Merchandise",
        'merchandise' => $merchandise,
        'merchandises' => Merchandise::latest()->take(3)->get(),
        'agendas' => Date::all(),
        'varticles' => Article::latest()->take(2)->where('video', '!=', null)->get(),
        'categories' => Category::latest()->take(4)->get(),
        'articles' => Article::all(),
        'contacts' => Connect::where('type', '=', 'Contact')->get(),
        'socials' => Connect::where('type', '=', 'Social')->get(),
        'channels' => Connect::where('type', '=', 'Channel')->get()
    ]);
});

Route::get('/about', function () {
    return view('about', [
        'page' => 'About',
        "title" => "About",
        'dates' => false,
        'show' => About::first(),
        'teams' => Team::all(),
        'comments' => Comment::all(),
        'agendas' => Date::all(),
        'varticles' => Article::latest()->take(2)->where('video', '!=', null)->get(),
        'categories' => Category::latest()->take(4)->get(),
        'articles' => Article::all(),
        'contacts' => Connect::where('type', '=', 'Contact')->get(),
        'socials' => Connect::where('type', '=', 'Social')->get(),
        'channels' => Connect::where('type', '=', 'Channel')->get()
    ]);
});
Route::get('/portfolio', function () {
    return view('portfolio', [
        'page' => 'Portfolio',
        "title" => "Portfolio",
        'dates' => false,
        'show' => About::first(),
        'works' => Work::all(),
        'clients' => Client::all(),
        'comments' => Comment::all(),
        'agendas' => Date::all(),
        'varticles' => Article::latest()->take(2)->where('video', '!=', null)->get(),
        'categories' => Category::latest()->take(4)->get(),
        'articles' => Article::all(),
        'contacts' => Connect::where('type', '=', 'Contact')->get(),
        'socials' => Connect::where('type', '=', 'Social')->get(),
        'channels' => Connect::where('type', '=', 'Channel')->get()
    ]);
});
Route::get('/qna', function () {
    return view('qna', [
        'page' => 'QnA',
        "title" => "Question & Answer",
        'dates' => false,
        'show' => About::first(),
        'reviews' => Review::all(),
        'qnas' => Qna::all(),
        'agendas' => Date::all(),
        'varticles' => Article::latest()->take(2)->where('video', '!=', null)->get(),
        'categories' => Category::latest()->take(4)->get(),
        'articles' => Article::all(),
        'contacts' => Connect::where('type', '=', 'Contact')->get(),
        'socials' => Connect::where('type', '=', 'Social')->get(),
        'channels' => Connect::where('type', '=', 'Channel')->get()
    ]);
});
Route::post('/comment', function (Request $request) {
    // dd($request->all());
    $validatedData = $request->validate([
        'name' => 'required|max:255',
        'phone' => 'nullable',
        'message' => 'required' 
    ]);

    Comment::create($validatedData);
    // $id = $request->id;

    // return redirect('/order')->with(['name' => $request->name]);
    // Comment::create([
    //     'name' => $request->name,
    //     'phone' => $request->phone,
    //     'message' => $request->message,
    // ]);
    return redirect('/about')->with(['success' => 'Comment has been sent!']);
});

Route::get('/order-form/{type:slug}', [OrderController::class, 'other']);
Route::get('/order-form/service/{service}', [OrderController::class, 'index']);
Route::post('/order-form', [OrderController::class, 'store']);

Route::get('/sponsor-form', [SponsorshipController::class, 'index']);
Route::post('/sponsor-form', [SponsorshipController::class, 'store']);

Route::get('/review-form/{order}', [FormReviewController::class, 'index']);
Route::post('/review-form', [FormReviewController::class, 'store']);

Route::get('/order', function (Order $order) {
    return view('order', [
        'page' => 'Form',
        "title" => "Order",
        'show' => About::first(),
        'order' => $order,
        'services' => Service::where('id', $order->id)->get(),
        'channels' => Connect::where('type', '=', 'Channel')->get()
    ]);
});

Route::get('/login', [LoginController::class, 'index'])->middleware('guest');
Route::post('/login', [LoginController::class, 'authenticate']);
Route::post('/logout', [LoginController::class, 'logout']);

Route::get('/register', [RegisterController::class, 'index']);
Route::post('/register', [RegisterController::class, 'store']);

Route::get('/admin', [AdminController::class, 'index'])->middleware('auth');

Route::resource('/admin/users', AdminUserController::class)->middleware('special');

Route::get('/admin/orders/report', [ReportOrderController::class, 'index'])->middleware('admin');
Route::get('/admin/orders/report/print', [ReportOrderController::class, 'print'])->middleware('admin');
Route::get('/admin/orders/report/filter', [ReportOrderController::class, 'filter'])->middleware('admin');
Route::get('/admin/sponsorships/report', [ReportsponsorshipController::class, 'index'])->middleware('admin');
Route::get('/admin/sponsorships/report/print', [ReportsponsorshipController::class, 'print'])->middleware('admin');
Route::get('/admin/sponsorships/report/filter', [ReportsponsorshipController::class, 'filter'])->middleware('admin');


Route::get('/admin/articles/report', [AdminArticleController::class, 'report'])->middleware('auth');
Route::get('/admin/articles/checkSlug', [AdminArticleController::class, 'checkSlug']);
Route::resource('/admin/articles', AdminArticleController::class)->middleware('auth')->middleware('auth');
// Route::get('/admin/articles/category/{category:slug}', [AdminArticleController::class, 'index']);
// Route::post('/admin/article/addCategory' [AdminArticleController::class], 'addCategory');
Route::get('/admin/articles/category/checkSlug', [AdminCategoryController::class, 'checkSlug']);
Route::resource('/admin/articles/category', AdminCategoryController::class)->middleware('auth');


Route::get('/admin/services/list/{type:slug}', function (Type $type) {
    return view('admin.services.list', [
        // 'articles'
        'type' => $type,
        'clears' => Order::where('clear', '=', '0')->get(),
        'orders' => Order::latest('id')->where('type_id', $type->id)->get(),
        'services' => Service::latest('id')->where('type_id', $type->id)->get()
    ]);
})->middleware('admin');
Route::get('/admin/services/type/checkSlug', [AdminTypeController::class, 'checkSlug']);
// Route::delete('/admin/services/type/{type:slug}', [AdminTypeController::class, 'destroy']);
Route::get('/admin/services/create/{type:slug}', [AdminServiceController::class, 'create'])->middleware('admin');
Route::resource('/admin/services', AdminServiceController::class)->middleware('admin');
// Route::post('/admin/services', [AdminServiceController::class, 'store']);
Route::resource('/admin/services/type', AdminTypeController::class)->middleware('admin');

Route::resource('/admin/teams', AdminTeamController::class)->middleware('admin');
Route::resource('/admin/qnas', AdminQnaController::class)->middleware('admin');
Route::resource('/admin/dates', AdminDateController::class)->middleware('admin');
Route::resource('/admin/customers', AdminCustomerController::class)->middleware('admin');

Route::resource('/admin/orders', AdminOrderController::class)->middleware('admin');
Route::get('/admin/orders/{order:id}/price', [AdminOrderController::class, 'price'])->middleware('admin');
Route::get('/admin/orders/{order:id}/print', [AdminOrderController::class, 'print'])->middleware('admin');
Route::put('/admin/orders/price/{order:id}/edit', function(Request $request, Order $order){
    $validatedData = $request->validate([
        'price' => 'required'
    ]);
    Order::where('id', '=', $order->id)
    ->update($validatedData);
    
    OrderTimetable::create([
        'order_id' => $order->id,
        'price' => $request->price,
        'status' => $request->status
    ]);
    return redirect('/admin/orders')->with('success', 'Price has been updated!');
});

Route::resource('/admin/sponsorships', AdminSponsorshipController::class)->middleware('admin');
Route::get('/admin/sponsorships/{sponsorship:id}/print', [AdminSponsorshipController::class, 'print'])->middleware('admin');
// Route::put('/admin/sponsorships/store/{sponsortimetable:id}', [SponsorshipDateController::class, 'store'])->middleware('admin');
Route::resource('/admin/sponsorships/dates/{sponsorship:id}', SponsorshipDateController::class)->middleware('admin');
// Route::get('/admin/sponsorships/{sponsorship:id}/agenda', [AdminSponsorshipController::class, 'agenda'])->middleware('admin');
// Route::get('/admin/sponsorships/{sponsorship:id}/date', [AdminSponsorshipController::class, 'date'])->middleware('admin');
Route::put('/admin/sponsorships/store/{sponsorTimetable:id}', function(Request $request, SponsorTimetable $sponsorTimetable){

    return redirect('/admin/sponsorships')->with('success', 'adcsc been confirmed!');
});


Route::put('/admin/order/confirm/{order:id}', function(Request $request, Order $order){
    $validatedData = $request->validate([
        'confirmed' => 'required'
        // 'clear' => 'nullable'
    ]);

    Order::where('id', '=', $order->id)
    ->update($validatedData);

    return redirect('/admin/orders')->with('success', 'Order has been confirmed!');
});
Route::put('/admin/sponsor/confirm/{sponsorship:id}', function(Request $request, Sponsorship $sponsorship){
    $validatedData = $request->validate([
        'confirmed' => 'required'
        // 'clear' => 'nullable'
    ]);

    Sponsorship::where('id', '=', $sponsorship->id)
    ->update($validatedData);

    return redirect('/admin/sponsorships')->with('success', 'Sponsorship has been finished!');
});

Route::put('/admin/order/finish/{order:id}', function(Request $request, Order $order){
    $validatedData = $request->validate([
        'clear' => 'required'
    ]);

    Order::where('id', '=', $order->id)
    ->update($validatedData);

    return redirect('/admin/orders')->with('success', 'Order has been confirmed!');
});
Route::put('/admin/sponsor/finish/{sponsorship:id}', function(Request $request, Sponsorship $sponsorship){
    $validatedData = $request->validate([
        'clear' => 'required'
    ]);

    Sponsorship::where('id', '=', $sponsorship->id)
    ->update($validatedData);

    return redirect('/admin/sponsorships')->with('success', 'Sponsorship has been finished!');
});

Route::put('/admin/order/responsible/{order:id}', function(Request $request, Order $order){
    $validatedData = $request->validate([
        'team_id' => 'required'
    ]);

    Order::where('id', '=', $order->id)
    ->update($validatedData);

    return redirect('/admin/orders');
    // return redirect('/admin/orders')->with('success', 'Responsible has been added!');
});
Route::put('/admin/sponsor/responsible/{sponsorship:id}', function(Request $request, Sponsorship $sponsorship){
    $validatedData = $request->validate([
        'team_id' => 'required'
    ]);

    Sponsorship::where('id', '=', $sponsorship->id)
    ->update($validatedData);

    return redirect('/admin/sponsorships');
    // return redirect('/admin/sponsorships')->with('success', 'Responsible has been added!');
});
