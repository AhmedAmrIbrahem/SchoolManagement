<?php

namespace App\Http\Controllers\Sections;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreSectionRequest;
use App\Models\Classroom;
use App\Models\Grade;
use App\Models\Section;
use App\Models\Teacher;
use Illuminate\Http\Request;

class SectionController extends Controller
{

    public function index()
    {
        $grades = Grade::with(['Sections'])->get();
        $list_Grades = Grade::all();
        $teachers = Teacher::all();
        return view('pages.sections.index', compact( 'list_Grades', 'grades','teachers'));
    }


    public function create()
    {
        //
    }


    public function store(StoreSectionRequest $request)
    {
        try {
            $section = new Section();
            $section->name_section = ['en' => $request->name_section_en, 'ar' => $request->name_section];
            $section->status = 1;
            $section->grade_id = $request->grade_id;
            $section->classroom_id = $request->Class_id;
            $section->save();
            $section->teachers()->attach($request->teacher_id);
            toastr()->success(trans('message.success'));
            return redirect()->route('sections.index');
        }
        catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }


    public function show(Section $section)
    {
        //
    }


    public function edit(Section $section)
    {
        //
    }


    public function update(StoreSectionRequest $request)
    {
        try {
            $section = Section::findorFail($request->id);
            $section->name_section = ['en' => $request->name_section_en, 'ar' => $request->name_section];

            if(isset($request->status)) {
                $section->status = 1;
            } else {
                $section->status = 2;
            }
            $section->grade_id = $request->grade_id;
            $section->classroom_id = $request->Class_id;

            if (isset($request->teacher_id)) {
                $section->teachers()->sync($request->teacher_id);
            } else {
                $section->teachers()->sync(array());
            }

            $section->save();
            toastr()->success(trans('message.update'));
            return redirect()->route('sections.index');
        }
        catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }


    public function destroy(Request $request)
    {
        Section::destroy($request->id);
        toastr()->error(trans('message.delete'));
        return redirect()->route('sections.index');
    }

    public function get_classes($id){
        $list_classes = Classroom::where("grade_id", $id)->pluck("name_classroom", "id");

        return $list_classes;
    }
}
