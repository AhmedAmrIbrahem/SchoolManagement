<?php

namespace App\Providers;


use App\Interface\LibraryInterface;
use App\Interface\OnlineClasseInterface;
use App\Interface\QuestionInterface;
use App\Interface\QuizzeInterface;
use App\Interface\SettingInterface;
use App\Interface\SubjectInterface;
use App\Repository\AttendanceRepository;
use App\Repository\AttendanceRepositoryInterface;
use App\Repository\FeeInvoiceRepository;
use App\Repository\FeeInvoiceRepositoryInterface;
use App\Repository\FeeRepository;
use App\Repository\FeeRepositoryInterface;
use App\Repository\LibraryRepository;
use App\Repository\OnlineClasseRepository;
use App\Repository\PaymentRepository;
use App\Repository\PaymentRepositoryInterface;
use App\Repository\ProcessingFeesRepository;
use App\Repository\ProcessingFeesRepositoryInterface;
use App\Repository\PromotionRepository;
use App\Repository\PromotionRepositoryInterface;
use App\Repository\QuestionRepository;
use App\Repository\QuizzeRepository;
use App\Repository\ReceiptStudentsRepository;
use App\Repository\ReceiptStudentsRepositoryInterface;
use App\Repository\SettingRepository;
use App\Repository\StudentGraduatedRepository;
use App\Repository\StudentGraduatedRepositoryInterface;
use App\Repository\StudentRepository;
use App\Repository\StudentRepositoryInterface;
use App\Repository\SubjectRepository;
use App\Repository\TeacherRepository;
use App\Repository\TeacherRepositoryInterface;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{

    public function register()
    {
        $this->app->bind(TeacherRepositoryInterface::class,TeacherRepository::class);
        $this->app->bind(StudentRepositoryInterface::class,StudentRepository::class);
        $this->app->bind(PromotionRepositoryInterface::class,PromotionRepository::class);
        $this->app->bind(StudentGraduatedRepositoryInterface::class,StudentGraduatedRepository::class);
        $this->app->bind(FeeRepositoryInterface::class,FeeRepository::class);
        $this->app->bind(FeeInvoiceRepositoryInterface::class,FeeInvoiceRepository::class);
        $this->app->bind(ReceiptStudentsRepositoryInterface::class,ReceiptStudentsRepository::class);
        $this->app->bind(ProcessingFeesRepositoryInterface::class,ProcessingFeesRepository::class);
        $this->app->bind(PaymentRepositoryInterface::class,PaymentRepository::class);
        $this->app->bind(AttendanceRepositoryInterface::class,AttendanceRepository::class);
        $this->app->bind(SubjectInterface::class,SubjectRepository::class);
        $this->app->bind(QuizzeInterface::class,QuizzeRepository::class);
        $this->app->bind(QuestionInterface::class,QuestionRepository::class);
        $this->app->bind(OnlineClasseInterface::class,OnlineClasseRepository::class);
        $this->app->bind(LibraryInterface::class,LibraryRepository::class);
        $this->app->bind(SettingInterface::class,SettingRepository::class);
    }


    public function boot()
    {
        //
    }
}
