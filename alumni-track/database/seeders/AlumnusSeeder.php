<?php

namespace Database\Seeders;

use App\Models\Alumnus;
use App\Models\User;
use Illuminate\Database\Seeder;

class AlumnusSeeder extends Seeder
{
    public function run(): void
    {
        $programs = ['Computer Science', 'Business Administration', 'Engineering', 'Psychology', 'Medicine', 'Law'];
        $employmentStatuses = ['employed', 'self_employed', 'studying', 'other'];
        $companies = ['Google', 'Microsoft', 'Amazon', 'Facebook', 'Apple', 'Tesla', 'Netflix', 'Spotify', 'Uber', 'Airbnb'];

        $users = User::where('is_admin', false)->get();

        foreach ($users as $index => $user) {
            $program = $programs[array_rand($programs)];
            $year = rand(2015, 2023);

            Alumnus::create([
                'user_id' => $user->id,
                'student_id' => 'STU' . str_pad($index + 1, 5, '0', STR_PAD_LEFT),
                'first_name' => explode(' ', $user->name)[0],
                'last_name' => explode(' ', $user->name)[1] ?? 'Smith',
                'email' => $user->email,
                'phone' => '555-' . str_pad(rand(1000, 9999), 4, '0', STR_PAD_LEFT),
                'date_of_birth' => now()->subYears(rand(22, 35))->subDays(rand(0, 365)),
                'graduation_year' => (string) $year,
                'degree_program' => $program,
                'current_company' => rand(0, 3) === 0 ? null : $companies[array_rand($companies)],
                'job_title' => rand(0, 3) === 0 ? null : 'Senior ' . $program . ' Specialist',
                'bio' => 'Alumni of the ' . $program . ' program, graduating class of ' . $year . '. Passionate about making a difference in the industry.',
                'linkedin_url' => 'https://linkedin.com/in/' . strtolower(str_replace(' ', '-', $user->name)),
                'location' => ['New York, NY', 'San Francisco, CA', 'Austin, TX', 'Seattle, WA', 'Boston, MA'][array_rand(['New York, NY', 'San Francisco, CA', 'Austin, TX', 'Seattle, WA', 'Boston, MA'])],
                'employment_status' => $employmentStatuses[array_rand($employmentStatuses)],
                'is_public' => rand(0, 10) > 2,
                'email_verified_at' => now(),
            ]);
        }

        Alumnus::factory(30)->create();
    }
}
