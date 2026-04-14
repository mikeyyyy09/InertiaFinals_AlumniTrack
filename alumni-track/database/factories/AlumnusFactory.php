<?php

namespace Database\Factories;

use App\Models\Alumnus;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class AlumnusFactory extends Factory
{
    protected $model = Alumnus::class;

    public function definition(): array
    {
        $programs = ['Computer Science', 'Business Administration', 'Engineering', 'Psychology', 'Medicine', 'Law'];
        $employmentStatuses = ['employed', 'self_employed', 'studying', 'other'];

        return [
            'user_id' => User::factory(),
            'student_id' => 'STU' . str_pad(fake()->unique()->numberBetween(1, 99999), 5, '0', STR_PAD_LEFT),
            'first_name' => fake()->firstName(),
            'last_name' => fake()->lastName(),
            'email' => fake()->unique()->safeEmail(),
            'phone' => fake()->phoneNumber(),
            'date_of_birth' => fake()->date('Y-m-d', '-22 years'),
            'graduation_year' => (string) fake()->numberBetween(2015, 2023),
            'degree_program' => fake()->randomElement($programs),
            'current_company' => fake()->optional(0.7)->company(),
            'job_title' => fake()->optional(0.7)->jobTitle(),
            'bio' => fake()->optional(0.8)->paragraph(),
            'linkedin_url' => fake()->optional(0.6)->url(),
            'location' => fake()->optional(0.8)->city() . ', ' . fake()->optional()->stateAbbr(),
            'employment_status' => fake()->randomElement($employmentStatuses),
            'is_public' => fake()->boolean(80),
            'email_verified_at' => now(),
        ];
    }
}
