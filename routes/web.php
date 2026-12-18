<?php

use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;
use Illuminate\View\View;

/* The landing page introduces the blog before the student follows a post request. */
Route::get('/', fn (): View => view('welcome'));

/*
 * One resource declaration gives the blog its seven standard CRUD routes.
 * Run `php artisan route:list --path=posts` to see each URL and controller action.
 */
Route::resource('posts', PostController::class);
