<?php

namespace Database\Factories;

use App\Models\Parents;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Model>
 */
class ParentFactory extends Factory
{

    protected $model = Parents::class;

    public function definition()
    {
        return [
            'email' => $this->faker->unique()->safeEmail(),
            'password' => Hash::make('123456789'),
            'Name_Father' => ['ar' => $this->faker->name(),'en' => $this->faker->name()],
            'National_ID_Father' => $this->faker->unique()->numerify('##############'),
            'Passport_ID_Father' => $this->faker->unique()->numerify('##############'),
            'Phone_Father' => $this->faker->phoneNumber(),
            'Job_Father' => $this->faker->jobTitle(),
            'Nationality_Father_id' => 1,
            'Blood_Type_Father_id' => 1,
            'Religion_Father_id' => 1,
            'Address_Father' => $this->faker->address(),

            'Name_Mother' => $this->faker->name(),
            'National_ID_Mother' => $this->faker->unique()->numerify('##############'),
            'Passport_ID_Mother' => $this->faker->unique()->numerify('##############'),
            'Phone_Mother' => $this->faker->phoneNumber(),
            'Job_Mother' => $this->faker->jobTitle(),
            'Nationality_Mother_id' => 2,
            'Blood_Type_Mother_id' => 2,
            'Religion_Mother_id' => 1,
            'Address_Mother' => $this->faker->address(),
        ];
    }
}
