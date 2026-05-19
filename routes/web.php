<?php

use App\Http\Controllers\Attendances\AttendanceController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Classrooms\ClassroomController;
use App\Http\Controllers\Grades\GradeController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Questions\QuestionController;
use App\Http\Controllers\Quizzes\QuizzeController;
use App\Http\Controllers\Sections\SectionController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\Students\FeeController;
use App\Http\Controllers\Students\FeeInvoiceController;
use App\Http\Controllers\Students\GraduatedController;
use App\Http\Controllers\Students\LibraryController;
use App\Http\Controllers\Students\OnlineClasseController;
use App\Http\Controllers\Students\PaymentStudentController;
use App\Http\Controllers\Students\ProcessingFeeController;
use App\Http\Controllers\Students\PromotionController;
use App\Http\Controllers\Students\ReceiptStudentController;
use App\Http\Controllers\Students\StudentController;
use App\Http\Controllers\Subjects\SubjectController;
use App\Http\Controllers\Teachers\TeacherController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', [HomeController::class,'index'])->name('selection');


Route::get('/login/{type}',[LoginController::class,'loginForm'])->middleware('guest')->name('login.show');
Route::post('/login',[LoginController::class,'login'])->name('login');
Route::get('/logout/{type}', [LoginController::class,'logout'])->name('logout');


Route::group(
    [
        'prefix' => LaravelLocalization::setLocale(),
        'middleware' => [ 'localeSessionRedirect', 'localizationRedirect', 'localeViewPath' ,'auth']
    ], function(){

    Route::get('dashboard', [HomeController::class,'dashboard'])->name('dashboard');

    Route::resource('grades',GradeController::class);
    Route::resource('classrooms',ClassroomController::class);
    Route::resource('sections',SectionController::class);
    Route::resource('Sections',TeacherController::class);
    Route::resource('Students',StudentController::class);
    Route::resource('Promotion',PromotionController::class);
    Route::resource('Graduated',GraduatedController::class);
    Route::resource('Fee',FeeController::class);
    Route::resource('Fees_Invoices', FeeInvoiceController::class);
    Route::resource('receipt_students', ReceiptStudentController::class);
    Route::resource('ProcessingFee', ProcessingFeeController::class);
    Route::resource('Payment_students', PaymentStudentController::class);
    Route::resource('Attendances', AttendanceController::class);
    Route::resource('subjects', SubjectController::class);
    Route::resource('Quizzes', QuizzeController::class);
    Route::resource('questions', QuestionController::class);
    Route::resource('online_classes', OnlineClasseController::class);
    Route::resource('library', LibraryController::class);
    Route::resource('settings', SettingController::class);

    Route::get('download_file/{filename}', [LibraryController::class,'downloadAttachment'])->name('downloadAttachment');


    Route::get('indirect',[OnlineClasseController::class,'indirectCreate'])->name('indirect.create');
    Route::post('indirect',[OnlineClasseController::class,'storeIndirect'])->name('indirect.store');


    Route::post('Upload_attachment',[StudentController::class,'Upload_attachment'])->name('Upload_attachment');
    Route::get('Download_attachment/{studentsname}/{filename}',[StudentController::class,'Download_attachment'])->name('Download_attachment');
    Route::post('Delete_attachment',[StudentController::class,'Delete_attachment'])->name('Delete_attachment');

    Route::post('delete_all',[ClassroomController::class,'delete_all'])->name('delete_all');
    Route::post('filter_classes',[ClassroomController::class,'filter_classes'])->name('filter_classes');
    Route::get('classes/{id}',[SectionController::class,'get_classes'])->name('get_classes');
    Route::view('add_parent','livewire.show_Form')->name('add_parent');

});

