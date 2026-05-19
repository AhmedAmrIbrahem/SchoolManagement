<?php

namespace Database\Seeders;

use App\Models\Classroom;
use App\Models\Grade;
use App\Models\Section;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SectionsSeeder extends Seeder
{


    public function run()
    {
        DB::table('sections')->delete();

        $grade_id1 = Grade::where('name->ar','المرحلة الابتدائية')->first()->id;
        $grade_id2 = Grade::where('name->ar','المرحلة الاعدادية')->first()->id;
        $grade_id3 = Grade::where('name->ar','المرحلة الثانوية')->first()->id;


        $classroom_id1 = Classroom::where('name_classroom->ar','الصف الاول')->first()->id;
        $classroom_id2 = Classroom::where('name_classroom->ar','الصف الثاني')->first()->id;
        $classroom_id3 = Classroom::where('name_classroom->ar','الصف الثالث')->first()->id;
        $classroom_id4 = Classroom::where('name_classroom->ar','الصف الرايع')->first()->id;
        $classroom_id5 = Classroom::where('name_classroom->ar','الصف الخامس')->first()->id;
        $classroom_id6 = Classroom::where('name_classroom->ar','الصف السادس')->first()->id;

        $classroom_id7 = Classroom::where('name_classroom->ar','اولي اعدادي')->first()->id;
        $classroom_id8 = Classroom::where('name_classroom->ar','ثانية اعدادي')->first()->id;
        $classroom_id8 = Classroom::where('name_classroom->ar','ثالثة اعدادي')->first()->id;

        $classroom_id9 = Classroom::where('name_classroom->ar','اولي ثانوي')->first()->id;
        $classroom_id10 = Classroom::where('name_classroom->ar','ثانية ثانوي')->first()->id;
        $classroom_id11 = Classroom::where('name_classroom->ar','ثالثة ثانوي')->first()->id;

        $sections = [

            ['ar'=>'أ','en'=>'A','status'=>1,'grade_id'=>$grade_id1,'classroom_id'=>$classroom_id1],
            ['ar'=>'ب','en'=>'B','status'=>1,'grade_id'=>$grade_id1,'classroom_id'=>$classroom_id1],
            ['ar'=>'ث','en'=>'C','status'=>1,'grade_id'=>$grade_id1,'classroom_id'=>$classroom_id1],
            ['ar'=>'ج','en'=>'D','status'=>1,'grade_id'=>$grade_id1,'classroom_id'=>$classroom_id1],


            ['ar'=>'أ','en'=>'A','status'=>1,'grade_id'=>$grade_id2,'classroom_id'=>$classroom_id7],
            ['ar'=>'ب','en'=>'B','status'=>1,'grade_id'=>$grade_id2,'classroom_id'=>$classroom_id7],
            ['ar'=>'ث','en'=>'C','status'=>1,'grade_id'=>$grade_id2,'classroom_id'=>$classroom_id7],
            ['ar'=>'ج','en'=>'D','status'=>1,'grade_id'=>$grade_id2,'classroom_id'=>$classroom_id7],


            ['ar'=>'أ','en'=>'A','status'=>1,'grade_id'=>$grade_id3,'classroom_id'=>$classroom_id9],
            ['ar'=>'ب','en'=>'B','status'=>1,'grade_id'=>$grade_id3,'classroom_id'=>$classroom_id9],
            ['ar'=>'ث','en'=>'C','status'=>1,'grade_id'=>$grade_id3,'classroom_id'=>$classroom_id9],
            ['ar'=>'ج','en'=>'D','status'=>1,'grade_id'=>$grade_id3,'classroom_id'=>$classroom_id9],
        ];

        foreach ($sections as $section) {
            Section::create([
               'name_section'=>[
                 'ar'=>$section['ar'],
                 'en'=>$section['en'],
               ],
                'status'=>$section['status'],
                'grade_id'=>$section['grade_id'],
                'classroom_id'=>$section['classroom_id'],
            ]);
        }
    }
}
