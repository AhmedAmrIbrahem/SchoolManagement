<?php

namespace App\Http\Controllers\Ajax;

use App\Http\Controllers\Controller;
use App\Models\Classroom;
use App\Models\Section;
use Illuminate\Http\Request;

class AjaxController extends Controller
{
    public function Get_classrooms($id)
    {
        return Classroom::where('grade_id',$id)->pluck('name_classroom','id');
    }

    public function Get_Sections($id)
    {
        return Section::where('classroom_id',$id)->pluck('name_section','id');
    }}
