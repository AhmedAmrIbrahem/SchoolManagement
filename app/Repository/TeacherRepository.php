<?php

namespace App\Repository;

use App\Models\Gender;
use App\Models\Grade;
use App\Models\Specialization;
use App\Models\Teacher;
use Illuminate\Support\Facades\Hash;

class TeacherRepository implements TeacherRepositoryInterface
{
    public function getAllTeachers(){
        return Teacher::all();
    }

    public function Getspecialization()
    {
        return specialization::all();
    }

    public function GetGender(){
        return Gender::all();
    }

    public function StoreTeacher($request){

        try {
            $Teacher = new Teacher();
            $Teacher->Name = ['ar' => $request->Name_ar, 'en' => $request->Name_en];
            $Teacher->Email  = $request->Email;
            $Teacher->Password  = Hash::make($request->Password);
            $Teacher->Specialization_id  = $request->Specialization_id;
            $Teacher->Gender_id  = $request->Gender_id;
            $Teacher->Joining_Date  = $request->Joining_Date;
            $Teacher->Address  = $request->Address;
            $Teacher->save();
            toastr()->success(trans('message.success'));
            return redirect()->route('Sections.index');
        }

        catch (\Exception $e) {
            return redirect()->back()->with(['error' => $e->getMessage()]);
        }

    }

    public function editTeacher($id)
    {
      return Teacher::findorFail($id);
    }

    public function UpdateTeachers($request)
    {

        try {
            $Teachers = Teacher::findOrFail($request->id);
            $Teachers->Email = $request->Email;
            $Teachers->Password =  Hash::make($request->Password);
            $Teachers->Name = ['en' => $request->Name_en, 'ar' => $request->Name_ar];
            $Teachers->Specialization_id = $request->Specialization_id;
            $Teachers->Gender_id = $request->Gender_id;
            $Teachers->Joining_Date = $request->Joining_Date;
            $Teachers->Address = $request->Address;
            $Teachers->save();
            toastr()->success(trans('messages.Update'));
            return redirect()->route('Sections.index');
        }
        catch (\Exception $e) {
            return redirect()->back()->with(['error' => $e->getMessage()]);
        }
    }



    public function DeleteTeacher($request){
        Teacher::destroy($request->id);
        toastr()->success(trans('message.delete'));
        return redirect()->route('Sections.index');
    }

}
