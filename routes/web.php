<?php

use App\Http\Controllers\{Studio,Orders,Content};
use App\Http\Controllers\Home\ContactController;
use App\Http\Middleware\PortalAccess;
use Illuminate\Support\Facades\Route;

Route::get('/',[Content::class,'home']);
Route::get('/media/{file}',[Content::class,'media']);
Route::post('/contact',[ContactController::class,'store'])->middleware('throttle:5,1')->name('contact.store');
Route::get('/order',[Orders::class,'form']);
Route::post('/order',[Orders::class,'create'])->middleware('throttle:4,10');
Route::get('/order/receipt',[Orders::class,'receipt']);
Route::view('/track','portal.track');
Route::post('/track',[Orders::class,'track'])->middleware('throttle:12,1');
Route::view('/admin/login','portal.login')->name('login');
Route::post('/admin/login',[Studio::class,'login'])->middleware('throttle:10,1');

Route::prefix('admin')->middleware(PortalAccess::class)->group(function(){
    Route::post('logout',[Studio::class,'logout']);
    Route::view('password','portal.password');
    Route::post('password',[Studio::class,'password'])->middleware('throttle:6,1');
    Route::get('/',[Studio::class,'index']);
    Route::get('orders',[Studio::class,'index']);
    Route::get('orders/{id}/document',[Studio::class,'download'])->whereNumber('id');
    Route::get('orders/{id}',[Studio::class,'detail'])->whereNumber('id');
    Route::post('orders/{id}',[Orders::class,'advance'])->whereNumber('id');
    Route::post('retry/{id}',[Orders::class,'retry'])->whereNumber('id')->middleware('throttle:10,1');
    Route::get('inbox',[Studio::class,'inbox']);
    Route::post('inbox/{contact}',[Studio::class,'read']);
    Route::get('content/{section?}',[Content::class,'edit']);
    Route::post('content/{section}',[Content::class,'save']);
    Route::post('publish',[Content::class,'publish']);
    Route::get('preview',[Content::class,'home']);
});
