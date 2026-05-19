<?php

namespace App\Http\Controllers\Teachers;

use App\Http\Controllers\Controller;
use App\Models\Teacher;
use Illuminate\Http\Request;
use App\Repository\TeacherRepositoryInterface;

class TeacherController extends Controller
{

    protected $teacher;
    public function __construct(TeacherRepositoryInterface $Teacher)
    {
        $this->Teacher = $Teacher;
    }

    public function index()
    {
       $Teachers = $this->Teacher->getAllTeachers();
        return view('pages.Teachers.index', compact('Teachers'));
    }


    public function create()
    {
        $specializations  = $this->Teacher->Getspecialization();
        $genders  = $this->Teacher->GetGender();
        return view('pages.Teachers.create', compact('specializations', 'genders'));
    }


    public function store(Request $request)
    {
        return $this->Teacher->storeTeacher($request);
    }


    public function show(Teacher $teacher)
    {
        //
    }


    public function edit($id)
    {
        $Teachers = $this->Teacher->editTeacher($id);
        $specializations = $this->Teacher->Getspecialization();
        $genders = $this->Teacher->GetGender();
        return view('pages.Teachers.edit',compact('Teachers','specializations','genders'));
    }


    public function update(Request $request)
    {
        return $this->Teacher->UpdateTeachers($request);
    }


    public function destroy(Request $request)
    {
        return $this->Teacher->DeleteTeacher($request);
    }
}
