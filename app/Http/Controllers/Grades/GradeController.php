<?php

namespace App\Http\Controllers\Grades;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreGradeRequest;
use App\Models\Classroom;
use App\Models\Grade;
use Illuminate\Http\Request;
use PhpParser\Node\Expr\New_;

class GradeController extends Controller
{

    public function index()
    {
        $grades = Grade::all();
        return view('pages.grades.index', compact('grades'));
    }


    public function create()
    {
        //
    }


    public function store(StoreGradeRequest $request)
    {

        try {
            $grade = new Grade();

            $grade->name = ['en' => $request->name_en, 'ar' => $request->name];
            $grade->notes = $request->notes ?? '---';
            $grade->save();

                toastr()->success(trans('message.success'));
                return redirect()->route('grades.index');
        }

        catch (\Exception $e){
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }

//        Grade::create([
//            'name'=>$request->name,
//            'notes'=>$request->notes,
//        ]);


//        session()->flash('success','تم اضافة المرحلة بنجاح');
//        return redirect()->route('grades.index');
    }


    public function show(Grade $grade)
    {
        //
    }


    public function edit(Grade $grade)
    {
        //
    }



    public function update(StoreGradeRequest $request)
    {
        try {
            $grade = Grade::findorFail($request->id);
            $grade->name = ['en' => $request->name_en, 'ar' => $request->name];
            $grade->notes = $request->notes ?? '---';
            $grade->save();

//            $grade->update([
//               'name'=>['en'=>$request->name_en, 'ar'=>$request->name],
//               'notes'=>$request->notes ?? '---',
//            ]);
                toastr()->success(trans('message.update'));
                return redirect()->route('grades.index');

        }

        catch (\Exception $e){
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }


    public function destroy(Request $request)
    {
        $MyClass_id = Classroom::where('grade_id',$request->id)->pluck('grade_id');

        if($MyClass_id->count() == 0){

            Grade::findOrFail($request->id)->delete();
            toastr()->success(trans('messages.delete'));
            return redirect()->route('grades.index');
        }

        else{

            toastr()->error(trans('grades_trans.delete_Grade_Error'));
            return redirect()->route('grades.index');

        }
    }
}
