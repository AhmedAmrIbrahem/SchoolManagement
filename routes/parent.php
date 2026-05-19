<?php

use App\Http\Controllers\parent\dashboard\ChildrenController;
use App\Http\Controllers\parent\dashboard\ProfileController;
use App\Http\Controllers\Students\dashboard\ExamsController;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| parents Routes
|--------------------------------------------------------------------------
|
| Here is where you can register student routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "student" middleware group. Enjoy building your parents!
|
*/


Route::group(
    [
        'prefix' => LaravelLocalization::setLocale(),
        'middleware' => ['localeSessionRedirect', 'localizationRedirect', 'localeViewPath', 'auth:parent']
    ], function () {

    //==============================dashboard============================
    Route::get('/parent/dashboard', function () {

        $students = Student::where('parent_id',auth()->user()->id)->get();
        return view('pages.parents.dashboard', compact('students'));
    })->name('dashboard.parents');


    Route::resource('sons',ChildrenController::class);
    Route::get('results/{id}',[ChildrenController::class,'results'])->name('sons.results');
    Route::get('attendances',[ChildrenController::class,'attendances'])->name('sons.attendances');
    Route::post('attendances',[ChildrenController::class,'attendancesSearch'])->name('sons.attendances.search');
    Route::get('fees',[ChildrenController::class,'fees'])->name('sons.fees');
    Route::get('receipt/{id}',[ChildrenController::class,'receiptStudent'])->name('sons.receipt');

    Route::get('profile',[ProfileController::class,'index'])->name('profile.parent');
    Route::post('profile/{id}',[ProfileController::class,'update'])->name('profile.update.parent');

});
