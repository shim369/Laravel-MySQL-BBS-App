<?php

use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;

Route::controller(PostController::class)->name('posts.')->group(function () {
    Route::get('/', 'index')->name('index');
    Route::get('/posts/create', 'create')->name('create');
    Route::get('/posts/{post}', 'show')->name('show')->whereNumber('post');
    Route::get('/posts/{post}/edit', 'edit')->name('edit')->whereNumber('post');

    Route::middleware('throttle:post-writes')->group(function () {
        Route::post('/posts/store', 'store')->name('store');
        Route::patch('/posts/{post}/update', 'update')->name('update')->whereNumber('post');
        Route::delete('/posts/{post}/destroy', 'destroy')->name('destroy')->whereNumber('post');
    });
});
