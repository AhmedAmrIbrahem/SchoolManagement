<?php

namespace App\Repository;

use App\Models\Classroom;
use App\Models\Fee;
use App\Models\Grade;
use App\Models\Student;
use App\Repository\FeeRepositoryInterface;

class FeeRepository implements FeeRepositoryInterface
{

    public function index()
    {
        $fees = Fee::all();
//        $Grades = Grade::all();

        return view('pages.Fee.index',compact('fees'));
    }
    public function create()
    {
        $Grades = Grade::all();
        return view('pages.Fee.create',compact('Grades'));
    }

    public function store($request)
    {
        try {
            $fee = new Fee();
            $fee->title = ['ar' => $request->title_ar, 'en' => $request->title_en];
            $fee->amount = $request->amount;
            $fee->grade_id = $request->grade_id;
            $fee->classroom_id = $request->classroom_id;
            $fee-> description = $request->description ?? '---';
            $fee->year = $request->year;
            $fee->Fee_type = $request->Fee_type;
            $fee->save();

            toastr()->success(trans('message.success'));
            return redirect()->route('Fee.index');
        }

        catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }


    public function edit($id)
    {
        $fee = Fee::findorFail($id);
        $Grades = Grade::all();
       return view('pages.Fee.edit',compact('fee','Grades'));
    }


    public function update($request)
    {
        try {
            $fee = Fee::findorFail($request->id);
            $fee->title = ['ar' => $request->title_ar, 'en' => $request->title_en];
            $fee->amount = $request->amount;
            $fee->grade_id = $request->grade_id;
            $fee->classroom_id = $request->classroom_id;
            $fee-> description = $request->description ?? '---';
            $fee->year = $request->year;
//            $fee->Fee_type = $request->Fee_type;
            $fee->save();
            toastr()->success(trans('message.update'));
            return redirect()->route('Fee.index');
        }

        catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function show($id)
    {
        $students = Student::where('classroom_id',$id)->get();
        $classroom = Classroom::find($id);
        return view('pages.Fee.show',compact('students','classroom'));
    }

    public function destroy($request)
    {
        try {
            Fee::destroy($request->id);
            toastr()->success(trans('message.Delete'));
            return redirect()->route('Fee.index');
        }

        catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

}
