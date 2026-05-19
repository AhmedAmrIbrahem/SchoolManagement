<?php

namespace App\Http\Controllers\Classrooms ;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreClassroomsRequest;
use App\Models\Classroom;
use App\Models\Grade;
use Illuminate\Http\Request;

class ClassroomController extends Controller
{

    public function index()
    {
        $classrooms = Classroom::all();
        $grades = Grade::all();
        return view('pages.classrooms.index', compact('classrooms','grades'));
    }


    public function create()
    {
        //
    }


    public function store(StoreClassroomsRequest $request)
    {
        $List_Classes = $request->List_Classes;

        try {
            foreach ($List_Classes as $List_Class) {

                $classroom = new Classroom();

                $classroom->name_classroom = ['en' => $List_Class['name_classroom_en'], 'ar' => $List_Class['name_classroom']];
                $classroom->grade_id = $List_Class['grade_id'];
                $classroom->save();
            }
                toastr()->success(trans('message.success'));
                return redirect()->route('classrooms.index');
        }

        catch (\Exception $e){
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }

    }


    public function show(Classroom $classroom)
    {
        //
    }


    public function edit(Classroom $classroom)
    {
        //
    }


    public function update(StoreClassroomsRequest $request)
    {


        try {
            $classroom = Classroom::findorFail($request->id);
            $classroom->name_classroom = ['en' => $request->name_classroom_en, 'ar' => $request->name_classroom];
            $classroom->grade_id = $request->grade_id;
            $classroom->save();

                toastr()->success(trans('message.update'));
                return redirect()->route('classrooms.index');
        }

        catch (\Exception $e){
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function destroy(Request $request)
    {
        Classroom::findorFail($request->id)->delete();
        toastr()->error(trans('message.delete'));
        return redirect()->route('classrooms.index');
    }

    public function delete_all(Request $request)
    {
        $delete_all_id = explode(",", $request->delete_all_id);

        Classroom::whereIn('id', $delete_all_id)->Delete();
        toastr()->success(trans('messages.delete'));
        return redirect()->route('classrooms.index');
    }


    public function filter_classes(Request $request)
    {
        $grades = Grade::all();
        $Search = Classroom::select('*')->where('grade_id','=',$request->grade_id)->get();
        return view('pages.classrooms.index',compact('grades'))->withDetails($Search);

    }
}
