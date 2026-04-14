<?php

namespace Database\Seeders;

use App\Models\Engagement;
use App\Models\Alumnus;
use Illuminate\Database\Seeder;

class EngagementSeeder extends Seeder
{
    public function run(): void
    {
        $types = ['event_attendance', 'donation', 'mentorship', 'survey_response', 'newsletter_open', 'job_referral', 'networking'];
        
        // Get alumni IDs directly to avoid table name issues
        $alumniIds = \DB::table('alumni')->pluck('id');

        foreach ($alumniIds as $alumniId) {
            $engagementCount = rand(1, 3);

            foreach (range(1, $engagementCount) as $i) {
                $type = $types[array_rand($types)];
                $hasValue = in_array($type, ['donation', 'job_referral']);

                \DB::table('engagements')->insert([
                    'alumni_id' => $alumniId,
                    'type' => $type,
                    'title' => ucfirst(str_replace('_', ' ', $type)) . ' Activity',
                    'description' => 'Engagement recorded for alumni ID ' . $alumniId,
                    'engagement_date' => now()->subDays(rand(1, 365)),
                    'value' => $hasValue ? rand(50, 1000) : null,
                    'status' => 'completed',
                    'metadata' => json_encode([
                        'source' => 'system',
                        'notes' => 'Auto-generated engagement record',
                    ]),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }
}
