<?php

use App\Http\Controllers\Ajax\AjaxController;

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Ajax Routes
|--------------------------------------------------------------------------
|
| Here is where you can register Ajax routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "Ajax" middleware group. Enjoy building your Ajax!
|
*/


Route::group(
    [
        'prefix' => LaravelLocalization::setLocale(),
        'middleware' => [ 'localeSessionRedirect', 'localizationRedirect', 'localeViewPath' ,'auth:teacher,web']
    ], function(){

    Route::get('/Get_classrooms/{id}',[AjaxController::class,'Get_classrooms']);
    Route::get('/Get_Sections/{id}',[AjaxController::class,'Get_Sections']);
});



