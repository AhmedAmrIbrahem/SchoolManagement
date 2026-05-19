<?php

namespace Database\Seeders;

use App\Models\Grade;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GradsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('grades')->delete();
        $grades = [

                [
                    'ar'=> 'المرحلة الابتدائية','en'=>'Primary stage'
                ],
                [
                    'ar'=> 'المرحلة الاعدادية','en'=>'Preparatory stage'
                ],
                [
                    'ar'=> 'المرحلة الثانوية','en'=>'Secondary stage'
                ],

        ];

        foreach ($grades as $grad){
            Grade::create(['name'=>$grad]);
        }

    }
}
