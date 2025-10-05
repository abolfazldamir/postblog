<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\IndexController;
use App\Http\Controllers\PostController;
use App\Http\Middleware\LoginThrottle;
use Illuminate\Support\Facades\Route;

Route::middleware(['guest', LoginThrottle::class])->group(function () {
Route::get('/auth/register',AuthController::class.'@register')->name('auth.register');
Route::post('/auth/register',AuthController::class.'@store')->name('auth.register.post');
Route::get('/auth/login',AuthController::class.'@login')->name('auth.login');
Route::get('/auth/logout',AuthController::class.'@logout')->name('auth.logout');
Route::post('/auth/login',AuthController::class.'@setSession')->name('auth.login.post');
});

Route::middleware(['web', LoginThrottle::class])->group(function () {
    Route::get('/post/create',PostController::class.'@create')->name('post.create');
    Route::post('/post/store',PostController::class.'@store')->name('post.store');
    Route::get('/own/index',IndexController::class.'@ownIndex')->name('own.index');
    Route::post('/post/{id}/toggle-status', PostController::class.'@toggleStatus')->name('post.toggleStatus');
    Route::delete('/post/{id}/delete',PostController::class.'@delete')->name('post.delete');
    Route::put('/post/{id}/update',PostController::class.'@update')->name('post.update');


});


Route::get('/',IndexController::class.'@index')->name('index');
