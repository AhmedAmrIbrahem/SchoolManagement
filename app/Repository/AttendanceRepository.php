<?php

namespace App\Repository;

use App\Models\Attendance;
use App\Models\Grade;
use App\Models\Student;
use App\Models\Teacher;
use App\Repository\AttendanceRepositoryInterface;

class AttendanceRepository implements AttendanceRepositoryInterface
{

    public function index()
    {
        $Grades = Grade::with('Sections')->get();
        $list_Grades = Grade::all();
        $Teachers = Teacher::all();
        return view('pages.Attendance.Sections', compact('Grades', 'Teachers','list_Grades'));
    }

    public function show($id)
    {
        $students = Student::with('Attendance')->where('section_id', $id)->get();
        return view('pages.Attendance.index', compact('students'));
    }

    public function store($request)
    {
        try {
            foreach ($request->attendences as $studentid => $attendence) {

                if ($attendence == 'presence'){
                    $attendence_status = true;
                }
                else{
                    $attendence_status = false;
                }

                Attendance::create([
                   'student_id' => $studentid,
                   'grade_id' => $request->grade_id,
                   'classroom_id' => $request->classroom_id,
                    'section_id' => $request->section_id,
                    'teacher_id' => 1,
                    'attendence_date' => date('Y-m-d'),
                    'attendence_status' => $attendence_status,
                ]);
            }

            toastr()->success(trans('message.success'));
            return redirect()->back();
        }

        catch (\Exception $exception){
            return redirect()->back()->withErrors(['error' => $exception->getMessage()]);
        }
    }

    public function destroy($request)
    {
        // TODO: Implement destroy() method.
    }

    public function edit($id)
    {
        // TODO: Implement edit() method.
    }

    public function update($request)
    {
        // TODO: Implement update() method.
    }
}
