<?php

namespace Database\Seeders;

use App\Models\Classroom;
use App\Models\Grade;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ClassroomsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {

        DB::table('classrooms')->delete();

        $grade_id1 = Grade::where('name->ar','المرحلة الابتدائية')->first()->id;
        $grade_id2 = Grade::where('name->ar','المرحلة الاعدادية')->first()->id;
        $grade_id3 = Grade::where('name->ar','المرحلة الثانوية')->first()->id;


        $classrooms =
            [
                ['ar'=>'الصف الاول','en'=>'Secondary stage','grade_id'=>$grade_id1],
                ['ar'=>'الصف الثاني','en'=>'Second grade','grade_id'=>$grade_id1],
                ['ar'=>'الصف الثالث','en'=>'Third grade','grade_id'=>$grade_id1],
                ['ar'=>'الصف الرايع','en'=>'Fourth grade','grade_id'=>$grade_id1],
                ['ar'=>'الصف الخامس','en'=>'Fifth grade','grade_id'=>$grade_id1],
                ['ar'=>'الصف السادس','en'=>'Sixth grade','grade_id'=>$grade_id1],

                ['ar'=>'اولي اعدادي','en'=>'First preparatory grade','grade_id'=>$grade_id2],
                ['ar'=>'ثانية اعدادي','en'=>'Second preparatory grade','grade_id'=>$grade_id2],
                ['ar'=>'ثالثة اعدادي','en'=>'Third preparatory grade','grade_id'=>$grade_id2],

                ['ar'=>'اولي ثانوي','en'=>'First secondary grade','grade_id'=>$grade_id3],
                ['ar'=>'ثانية ثانوي','en'=>'Second secondary grade','grade_id'=>$grade_id3],
                ['ar'=>'ثالثة ثانوي','en'=>'Third secondary grade','grade_id'=>$grade_id3],
            ];

        foreach ($classrooms as $classroom){
            Classroom::create([
                'name_classroom' => [
                    'ar'=>$classroom['ar'],
                    'en'=>$classroom['en'],
                ],
                'grade_id'=>$classroom['grade_id'],
            ]);
        }
    }
}
