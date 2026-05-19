<?php

namespace App\Repository;

use App\Interface\QuizzeInterface;
use App\Models\Grade;
use App\Models\Quizze;
use App\Models\Subject;
use App\Models\Teacher;

class QuizzeRepository implements QuizzeInterface
{

    public function index()
    {
        $quizzes = Quizze::all();
        return view('pages.quizzes.index', compact('quizzes'));
    }

    public function create()
    {
        $data['Grades'] = Grade::all();
        $data['subjects'] = Subject::all();
        $data['teachers'] = Teacher::all();
        return view('pages.quizzes.create', $data);

    }

    public function store($request)
    {
        try{
            Quizze::create([
                'name' => ['ar' => $request->Name_ar, 'en' => $request->Name_en],
                'subject_id' => $request->subject_id,
                'grade_id' => $request->grade_id,
                'teacher_id' => $request->teacher_id,
                'classroom_id' => $request->classroom_id,
                'section_id' => $request->section_id,
            ]);
            toastr()->success(trans('message.success'));
            return redirect()->route('Quizzes.index');
        }

        catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function edit($id)
    {
        $quizz =  Quizze::findorFail($id);
        $data['Grades'] = Grade::all();
        $data['subjects'] = Subject::all();
        $data['teachers'] = Teacher::all();
       return view('pages.quizzes.edit', compact('quizz'),$data);

    }
    public function update($request)
    {
        try{
            Quizze::findorFail($request->id)->update([
                'name' => ['ar' => $request->Name_ar, 'en' => $request->Name_en],
                'subject_id' => $request->subject_id,
                'grade_id' => $request->grade_id,
                'teacher_id' => $request->teacher_id,
                'classroom_id' => $request->classroom_id,
                'section_id' => $request->section_id,
            ]);
            toastr()->success(trans('message.update'));
            return redirect()->route('Quizzes.index');
        }

        catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }

    }



    public function destroy($request)
    {
     try{
         Quizze::findorFail($request->id)->delete();
         toastr()->error(trans('message.delete'));
         return redirect()->route('Quizzes.index');
     }
     catch (\Exception $e) {
         return redirect()->back()->withErrors(['error' => $e->getMessage()]);
     }
    }
}
