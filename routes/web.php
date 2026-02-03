<?php

use App\Models\News;
use App\Models\User;
use App\Models\Category;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MyNewsController;
use App\Http\Controllers\SalesOrderController;

Route::get('/', function () {
    return view('home', ['title' => 'HDNews | Home Page', 'titleHeader' => 'Home Page']);
});

Route::get('/register', function () {
    return view('register', ['title' => 'HDNews | Register Page', 'titleHeader' => 'Register Page']);
});

Route::get('/login', [LoginController::class, 'index'])->name('login')->middleware('guest');
Route::post('/login', [LoginController::class, 'auth']);
Route::post('/logout', [LoginController::class, 'logout']);

Route::get('/register', [RegisterController::class, 'index'])->middleware('guest');
Route::post('/register', [RegisterController::class, 'store']);

Route::get('/dashboard', [DashboardController::class, 'index'])->middleware('auth');

Route::get('/news', function () {
    // dump(request('search'));
    //cara3+search
    return view('news', [
        'title' => 'HDNews | News Page', 
        'titleHeader' => 'News Page', 
        'news' => News::Filter(request(['search','category','author']))->latest()->paginate(5)->withQueryString()
    ]);    
    // dd(News::all());
    //cara1
    // return view('news', [
    //     'title' => 'HDNews | News Page', 
    //     'titleHeader' => 'News Page', 
    //     'news' => News::all()]);
    //cara2
    // $news = News::with(['author','category'])->latest()->get();
    // return view('news', [
    //     'title' => 'HDNews | News Page', 
    //     'titleHeader' => 'News Page', 
    //     'news' => $news]); // News::all()]);
});

Route::get('/news/{news:news_slug}', function(News $news){
    return view('newsDetail', [
        'title' => 'HDNews | News Detail Page', 
        'titleHeader' => 'News Detail Page', 
        'n' => $news]);
});

Route::get('/authors/{user:username}', function(User $user){
    //cara1 
    return view('news', [
            'title' => 'HDNews | News Page by ' . $user->name, 
            'titleHeader' => count($user->news) . ' News by ' . $user->name, 
            'news' => $user->news]);
    //cara2
    // $news = $user->news->load('category','author');
    // return view('news', [
    //     'title' => 'HDNews | News Page by ' . $user->name, 
    //     'titleHeader' => count($news) . ' News by ' . $user->name, 
    //     'news' => $news]);
});

Route::get('/categories/{category:category_slug}', function(Category $category){
    // cara1
    return view('news', [
        'title' => 'HDNews | News Page in ' . $category->category_name, 
        'titleHeader' => count($category->news) . ' News about ' . $category->category_name, 
        'news' => $category->news]);
    //cara2
    // $news = $category->news->load('category','author');
    // return view('news', [
    //     'title' => 'HDNews | News Page in ' . $category->category_name, 
    //     'titleHeader' => count($category->news) . ' News about ' . $category->category_name, 
    //     'news' => $news]);
});

Route::get('/about', action: function () {
    return view('about', [
        'title' => 'HDNews | About Page', 
        'titleHeader' => 'About Page']);
});

Route::get('/contact', function () {
    return view('contact', [
        'title' => 'HDNews | Contact Page', 
        'titleHeader' => 'Contact Page']);
});

Route::resource('/myNews', MyNewsController::class)->middleware('auth');

Route::get('/order/create', [SalesOrderController::class, 'create'])->name('order.create')->middleware('auth');
Route::post('/order/store', [SalesOrderController::class, 'store'])->name('order.store')->middleware('auth');