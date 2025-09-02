<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BankDetailController;
use App\Models\Website;


Route::get('/', function () {
    return view('welcome');
});


Route::get('/add-data', function () {
    return view('add-data');
})->name('add.data');


Route::get('/update-data',function(){

    return view('update-data');
    
})->name('add.update');

Route::get('/Edit-data',function(){

    return view('Edit-data');
    
})->name('edit.data');



Route::get('/websites/{slug}', function ($slug) {
    $website = Website::where('slug', $slug)->firstOrFail();
    return view('websites.show', compact('website'));
});
