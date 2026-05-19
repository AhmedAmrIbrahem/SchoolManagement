<?php

namespace Database\Seeders;

use App\Models\Gender;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GenderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('genders')->delete();

        $genders = [
            ['ar'=>'ذكر','en'=>'Male'],
            ['ar'=>'انثي', 'en'=>'Female'],
        ];

        foreach ($genders as $gender) {
            Gender::create(['Name'=>$gender]);
        }
    }
}
