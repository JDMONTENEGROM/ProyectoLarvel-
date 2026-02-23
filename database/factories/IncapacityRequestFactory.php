<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\IncapacityRequest>
 */
class IncapacityRequestFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => \App\Models\User::factory(),
            'employee_name' => $this->faker->name(),
            'employee_id' => $this->faker->numerify('##########'),
            'start_date' => $this->faker->dateTimeBetween('-1 month', 'now')->format('Y-m-d'),
            'end_date' => $this->faker->dateTimeBetween('now', '+1 month')->format('Y-m-d'),
            'incapacity_type' => $this->faker->randomElement(['enfermedad_general', 'accidente_trabajo', 'enfermedad_profesional']),
            'diagnosis' => $this->faker->sentence(),
            'medical_support_file' => 'medical-support-files/test.pdf',
            'additional_observations' => $this->faker->paragraph(),
            'status' => 'pending',
        ];
    }
}
