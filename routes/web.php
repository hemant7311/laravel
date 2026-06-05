<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\fromcon;
use App\Http\Controllers\StudentController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/first', function () {
    return view('first');
})->name('first');
Route::get('/hello', function () {
    return view('hello');
})->name('hello');

Route::get('/hello', function () {
    return view('hello');
})->name('hello');
Route::get('/vivek', function () {
    return view('vivek');
})->name('vivek');

// Route::view('/rout-class-variable', 'simpleview')->name('simple');

// Route::get('/rout-class-variable/{name}', function ($name) {
//     return view('simpleview', ['name' => $name]);
// })->name('simple');
// Route::view('/alfa','newpage')->name('alfa');
route::view('/alfa','newpage')->name('alfa');

Route::get('/main/{id}',function($id){
    return view('newpage',['id'=>$id]);
})->name('main');
Route::redirect('/hemant','/hello');

Route::get('/rathore', function () {
    return "Welcome Rathore Page";
});

Route::get('/about/{name}',function($name){
    return view('about', ['name' => $name]);
})->name('about');
Route::get('/loginpage',function(){
    return view('admin.login');
})->name('admin');


Route::get('/login',[LoginController::class,'login'])->name('login');
Route::get("/resgister",function(){
    return view('loginfrom');
})->name('register');
Route::post('/postdata',[StudentController::class,'store'])->name('postdata');

Route::get('/students',[StudentController::class,'show'])->name('students');

Route::get('/delete/{id}',[StudentController::class,'delete'])->name('delete');

Route::get('/edit/{id}',[StudentController::class,'edit'])->name('edit');

Route::post('/update/{id}',[StudentController::class,'update'])->name('update');