<?php

namespace Database\Factories;

use App\Models\SuperAdmin;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class SuperAdminFactory extends Factory
{
    protected $model = SuperAdmin::class;

    public function definition(): array
    {
        return [
            'name'           => $this->faker->name(),
            'username'       => $this->faker->unique()->userName(),
            'email'          => $this->faker->unique()->safeEmail(),
            'password'       => bcrypt('SuperPass1!'),
            'remember_token' => Str::random(10),
        ];
    }
}
