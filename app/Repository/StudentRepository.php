<?php

namespace App\Repository;

use App\Models\Classroom;
use App\Models\Gender;
use App\Models\Grade;
use App\Models\Image;
use App\Models\Nationalitie;
use App\Models\Parents;
use App\Models\Section;
use App\Models\Specialization;
use App\Models\Student;
use App\Models\Type_Blood;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class StudentRepository implements StudentRepositoryInterface
{

    public function Get_students()
    {
        $students  = Student::all();
        return view('pages.students.index', compact('students'));
    }

    public function create_student()
    {
        $data['Grades'] = Grade::all();
        $data['parents'] = Parents::all();
        $data['Genders'] = Gender::all();
        $data['nationals'] = Nationalitie::all();
        $data['bloods'] = Type_Blood::all();
        return view('pages.students.add',$data);
    }

    public function edit_student($id)
    {
        $data['Grades'] = Grade::all();
        $data['parents'] = Parents::all();
        $data['Genders'] = Gender::all();
        $data['nationals'] = Nationalitie::all();
        $data['bloods'] = Type_Blood::all();
        $Students = Student::findorFail($id);
        return (view('pages.students.edit',compact('Students'),$data));
    }

    public function Update_student($request)
    {
        try {
        $student = Student::findorFail($request->id);
        $student->name = ['ar' => $request->name_ar, 'en' => $request->name_en];
        $student->email = $request->email;
        $student->password = Hash::make($request->password);
        $student->gender_id = $request->gender_id;
        $student->nationality_id = $request->nationality_id;
        $student->blood_id = $request->blood_id;
        $student->Date_Birth = $request->Date_Birth;
        $student->Grade_id = $request->grade_id;
        $student->Classroom_id = $request->classroom_id;
        $student->section_id = $request->section_id;
        $student->parent_id = $request->parent_id;
        $student->academic_year = $request->academic_year;
        $student->save();
        toastr()->success(trans('message.update'));
        return redirect()->route('Students.index');
    }
        catch (\Exception $e){
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }

    }

    public function Get_classrooms($id)
    {
       $list_classes = Classroom::where('grade_id',$id)->pluck('name_classroom','id');
       return $list_classes;

    }

    public function Get_Sections($id)
    {
        $list_sections = Section::where('classroom_id',$id)->pluck('name_section','id');
        return $list_sections;
    }

    public function Show_Sections($id)
    {
        $Student = Student::findorFail($id);
        return view('pages.students.show',compact('Student'));
    }

    public function Upload_attachment($request)
    {
        foreach ($request->file('photos') as $file) {
            $name = $file->getClientOriginalName();
            $file->storeAs('attachments/Students/'.$request->student_name,$name,'upload_attachments');

            $images = new Image();
            $images->filename = $name;
            $images->imageable_id = $request->student_id;
            $images->imageable_type = 'App\Models\Student';
            $images->save();

        }
        toastr()->success(trans('message.success'));
        return redirect()->route('Students.show',$request->student_id);
    }

    public function Download_attachment($studentsname,$filename)
    {
        return response()->download(public_path('attachments/Students/'.$studentsname.'/'.$filename));
    }

    public function Delete_attachment($request)
    {
        Storage::disk('upload_attachments')->delete('attachments/Students/'.$request->student_name.'/'.$request->filename);

        Image::where('id',$request->id)->where('filename',$request->filename)->delete();
        toastr()->success(trans('message.delete'));
        return redirect()->route('Students.show',$request->student_id);
    }

    public function Store_student($request)
    {

        DB::beginTransaction();

        try {
            $students = new Student();
            $students->name = ['en' => $request->name_en, 'ar' => $request->name_ar];
            $students->email = $request->email;
            $students->password = Crypt::encryptString($request->password);
            $students->gender_id = $request->gender_id;
            $students->nationality_id = $request->nationality_id;
            $students->blood_id = $request->blood_id;
            $students->Date_Birth = $request->Date_Birth;
            $students->Grade_id = $request->grade_id;
            $students->Classroom_id = $request->classroom_id;
            $students->section_id = $request->section_id;
            $students->parent_id = $request->parent_id;
            $students->academic_year = $request->academic_year;
            $students->save();

            if ($request->hasfile('photos')){
                foreach ($request->file('photos') as $file){
                    $name = $file->getClientOriginalName();
                    $file->storeAs('attachments/Students/'.$students->name,$name,'upload_attachments');

                    $images = new Image();
                    $images->filename = $name;
                    $images->imageable_id = $students->id;
                    $images->imageable_type = 'App\Models\Student';
                    $images->save();
                }
            }
            DB::commit();
            toastr()->success(trans('message.success'));
            return redirect()->route('Students.create');
        }

        catch (\Exception $e){
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function delete_student($request)
    {
        Student::destroy($request->id);
        toastr()->success(trans('message.delete'));
        return redirect()->route('Students.index');
    }
}
