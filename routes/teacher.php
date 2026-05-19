<?php

use App\Http\Controllers\Students\OnlineClasseController;
use App\Http\Controllers\Teachers\dashboard\OnlineZoomClassesController;
use App\Http\Controllers\Teachers\dashboard\ProfileController;
use App\Http\Controllers\Teachers\dashboard\QuestionController;
use App\Http\Controllers\Teachers\dashboard\QuizzController;
use App\Models\Section;
use App\Models\Student;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| student Routes
|--------------------------------------------------------------------------
|
| Here is where you can register student routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "student" middleware group. Enjoy building your student!
|
*/


Route::group(
    [
        'prefix' => LaravelLocalization::setLocale(),
        'middleware' => ['localeSessionRedirect', 'localizationRedirect', 'localeViewPath', 'auth:teacher']
    ], function () {

    //==============================dashboard============================
    Route::get('/teacher/dashboard', function () {

        $ids = Teacher::findorFail(Auth::user()->id)->sections()->pluck('section_id');
        $data['section_count'] = Section::whereIn('id', $ids)->count();
        $data['student_count'] = Student::whereIn('section_id', $ids)->count();

//        $ids = DB::table('teacher_section')->where('teacher_id',Auth::user()->id)->pluck('section_id');
//        $data['section_count'] = $ids->count();
//        $data['student_count'] = DB::table('students')->whereIn('section_id', $ids)->count();

        return view('pages.Teachers.dashboard.dashboard',$data);

    });

    Route::resource('teacher_student', \App\Http\Controllers\Teachers\dashboard\StudentController::class);
    Route::get('teacher_section',[\App\Http\Controllers\Teachers\dashboard\StudentController::class,'show_section'])->name('teacher_section');
    Route::post('attendance',[\App\Http\Controllers\Teachers\dashboard\StudentController::class,'attendance'])->name('attendance');
    Route::get('attendance_report',[\App\Http\Controllers\Teachers\dashboard\StudentController::class,'attendance_report'])->name('attendance.report');
    Route::post('attendance_report',[\App\Http\Controllers\Teachers\dashboard\StudentController::class,'attendance_search'])->name('attendance.search');
    Route::resource('quizzes', QuizzController::class);
    Route::resource('questions',QuestionController::class);


    Route::resource('online_classes', OnlineZoomClassesController::class);

    Route::get('indirect_teacher',[OnlineZoomClassesController::class,'indirectCreate'])->name('indirect.create.teacher');

    Route::post('indirect_teacher',[OnlineZoomClassesController::class,'storeIndirect'])->name('indirect.store.teacher');

    Route::get('profile',[ProfileController::class,'index'])->name('profile');
    Route::post('profile/{id}',[ProfileController::class,'update'])->name('profile.update');

    Route::get('student_quizze/{id}',[QuizzController::class,'student_quizze'])->name('student.quizze');
    Route::post('repeat_quizze', [QuizzController::class,'repeat_quizze'])->name('repeat.quizze');
});
