<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\blogsController;
use App\Http\Controllers\FavouriteController;

Route::post('/signup', [AccountController::class, 'signup']);
Route::post('/login', [AccountController::class, 'login']);
Route::get('/accounts', [AccountController::class, 'index']);
Route::get('/account', [AccountController::class, 'get_account']);

# Blogs
Route::get('/blogs', [blogsController::class, 'index']);
Route::post('/save', [blogsController::class, 'save']);
Route::post('/publish', [blogsController::class, 'publish']);
Route::get('/search/{query}', [blogsController::class, 'search']);
Route::get('/search/', [blogsController::class, 'search']);
Route::get('/blog/{title}', [blogsController::class, 'get_blog']);
Route::post('/update_views', [blogsController::class, 'update_views']);
Route::post('/update_likes', [blogsController::class, 'update_likes']);
Route::get('/blogs/author/{author}', [blogsController::class, 'get_author_blogs']);

#Favs
Route::get('/favs', [FavouriteController::class, 'index']);
Route::post('/add-fav', [FavouriteController::class, 'addFav']);
Route::get('/favs/{user}', [FavouriteController::class, 'getfavsofuser']);