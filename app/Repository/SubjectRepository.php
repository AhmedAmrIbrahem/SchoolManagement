<?php

namespace App\Repository;

use App\Interface\SubjectInterface;
use App\Models\Grade;
use App\Models\Subject;
use App\Models\Teacher;

class SubjectRepository implements SubjectInterface
{
    public function index()
    {
        $subjects = Subject::all();
        return view('pages.subjects.index', compact('subjects'));
    }

    public function create()
    {
        $teachers = Teacher::all();
        $grades = Grade::all();
        return view('pages.subjects.create', compact('teachers', 'grades'));
    }

    public function store($request)
    {
        try {
            Subject::create([
                'name' => ['ar' => $request->Name_ar, 'en' => $request->Name_en],
                'grade_id' => $request->Grade_id,
                'teacher_id' => $request->teacher_id,
                'classroom_id' => $request->Class_id,
            ]);

            toastr()->success(trans('messages.success'));
            return redirect()->route('subjects.index');
        }

        catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function edit($id)
    {
       $subject =  Subject::findorFail($id);
       $teachers = Teacher::all();
       $grades = Grade::all();
       return view('pages.subjects.edit', compact('subject', 'teachers', 'grades'));
    }

    public function update($request)
    {
        try {

            Subject::findorFail($request->id)->update([
                'name' => ['ar' => $request->Name_ar, 'en' => $request->Name_en],
                'grade_id' => $request->Grade_id,
                'teacher_id' => $request->teacher_id,
                'classroom_id' => $request->Class_id,
            ]);

            toastr()->success(trans('message.update'));
            return redirect()->route('subjects.index');
        }

        catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function destroy($request)
    {
        try{
            Subject::findorFail($request->id)->delete();
            toastr()->error(trans('message.delete'));
            return redirect()->route('subjects.index');
    }
        catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

}
