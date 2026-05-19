<?php

namespace App\Http\Controllers\Teachers\dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\AttendanceReportRequest;
use App\Models\Attendance;
use App\Models\Grade;
use App\Models\Section;
use App\Models\Student;
use App\Models\Teacher;
use Illuminate\Http\Request;

class StudentController extends Controller
{

    public function index()
    {
        $ids = Teacher::findorFail(auth()->user()->id)->sections()->pluck('section_id');
        $students = Student::whereIn('section_id', $ids)->get();
        return view('pages.Teachers.dashboard.Students.index',compact('students'));
    }

    public function show_section()
    {
        $ids = Teacher::findorFail(auth()->user()->id)->sections()->pluck('section_id');
        $sections = Section::whereIn('id', $ids)->get();
        $grades = Grade::all();
        return view('pages.Teachers.dashboard.Sections.index',compact('sections','grades'));
    }

    public function attendance(request $request)
    {

        try {

            $attenddate = date('Y-m-d');

            foreach ($request->attendences as $studentid => $attendence) {

                if ($attendence == 'presence') {
                    $attendence_status = true;
                } else if ($attendence == 'absent') {
                    $attendence_status = false;
                }

                Attendance::updateorCreate(['student_id'=> $studentid],[
                    'student_id' => $studentid,
                    'grade_id' => $request->grade_id,
                    'classroom_id' => $request->classroom_id,
                    'section_id' => $request->section_id,
                    'teacher_id' => 1,
                    'attendence_date' => $attenddate,
                    'attendence_status' => $attendence_status
                ]);
            }
            toastr()->success(trans('messages.success'));
            return redirect()->back();
        }
        catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }

    }

    public function attendance_report()
    {
        $ids = Teacher::findorFail(auth()->user()->id)->sections()->pluck('section_id');
        $students = Student::whereIn('section_id', $ids)->get();
        return view('pages.Teachers.dashboard.Students.attendance_report',compact('students'));
    }

    public function attendance_search( AttendanceReportRequest $request)
    {

        $ids = Teacher::findorFail(auth()->user()->id)->sections()->pluck('section_id');
        $students = Student::whereIn('section_id', $ids)->get();

        if ($request->student_id == 0){

            $Students = Attendance::whereBetween('attendence_date',[$request->from,$request->to])->get();
            return view('pages.Teachers.dashboard.Students.attendance_report',compact('Students','students'));
        }


        else{
            $Students = Attendance::whereBetween('attendence_date',[$request->from,$request->to])->where('student_id',$request->student_id)->get();
            return view('pages.Teachers.dashboard.Students.attendance_report',compact('Students','students'));
        }


    }

}
