<?php

namespace Database\Seeders;

use App\Models\Parents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{

    public function run()
    {
        // \App\Models\User::factory(10)->create();

        $this->call([
            AdminSeeder::class,
            ReligionTableSeeder::class,
            NationalitiesTableSeeder::class,
            BloodTableSeeder::class,
            GenderSeeder::class,
            SpecializationsSeeder::class,
        ]);
        Parents::factory()->count(10)->create();
        $this->call([
            GradsSeeder::class,
            ClassroomsSeeder::class,
            SectionsSeeder::class,
            StudentsSeeder::class,
            SettingSeeder::class,
        ]);
    }
}
