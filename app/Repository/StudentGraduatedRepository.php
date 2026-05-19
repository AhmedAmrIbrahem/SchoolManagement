<?php

namespace App\Repository;

use App\Models\Grade;
use App\Models\promotion;
use App\Models\Student;
use App\Repository\StudentGraduatedRepositoryInterface;

class StudentGraduatedRepository implements StudentGraduatedRepositoryInterface
{

    public function index()
    {
        $students = Student::onlyTrashed()->get();
        return view('pages.students.Graduated.index', compact('students'));
    }

    public function create()
    {
        $Grades = Grade::all();
        return view('pages.students.Graduated.create', compact('Grades'));
    }
    public function store($request)
    {
        if($request->page_id == 1)
        {
            $students = Student::where('grade_id', $request->grade_id)->where('Classroom_id', $request->classroom_id)->where('section_id', $request->section_id)->get();
            if($students->count() < 1){
                return redirect()->back()->with('error_Graduated', __('لاتوجد بيانات في جدول الطلاب'));
            }

            foreach ($students as $student) {
                $ids = explode(",", $student->id);
                Student::whereIn('id', $ids)->delete();
            }

        }

        else{
            Student::findorFail($request->student_id)->delete();
            Promotion::where('student_id', $request->student_id)->truncate();
        }

        toastr()->success(trans('message.success'));
        return redirect()->route('Graduated.index');

    }

    public function restore($request)
    {
        Student::onlyTrashed()->where('id', $request->id)->restore();
        toastr()->success(trans('message.success'));
        return redirect()->route('Graduated.index');
    }

    public function destroy($request)
    {
        Student::onlyTrashed()->where('id', $request->id)->first()->forceDelete();
        toastr()->success(trans('message.delete'));
        return redirect()->back();

    }


}
