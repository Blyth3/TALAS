<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ReadingAssessment;
use App\Models\User;

class ReadingAssessmentSeeder extends Seeder
{
    public function run(): void
    {
        // Get users for assessments
        $users = User::all();
        
        if ($users->isEmpty()) {
            $this->command->info('No users found. Please run user seeders first.');
            return;
        }

        $assessments = [
            // Grade 1 Assessments
            [
                'student_name' => 'Emma Johnson',
                'grade_level' => 'Grade 1',
                'assessment_type' => 'comprehension',
                'score' => 8,
                'max_score' => 10,
                'percentage' => 80.00,
                'level' => 'intermediate',
                'notes' => 'Good understanding of basic concepts',
                'assessment_date' => now()->subDays(2),
            ],
            [
                'student_name' => 'Liam Smith',
                'grade_level' => 'Grade 1',
                'assessment_type' => 'fluency',
                'score' => 6,
                'max_score' => 10,
                'percentage' => 60.00,
                'level' => 'beginner',
                'notes' => 'Needs more practice with word recognition',
                'assessment_date' => now()->subDays(1),
            ],
            [
                'student_name' => 'Sophia Brown',
                'grade_level' => 'Grade 1',
                'assessment_type' => 'vocabulary',
                'score' => 9,
                'max_score' => 10,
                'percentage' => 90.00,
                'level' => 'advanced',
                'notes' => 'Excellent vocabulary knowledge',
                'assessment_date' => now()->subDays(3),
            ],

            // Grade 2 Assessments
            [
                'student_name' => 'Noah Davis',
                'grade_level' => 'Grade 2',
                'assessment_type' => 'comprehension',
                'score' => 7,
                'max_score' => 10,
                'percentage' => 70.00,
                'level' => 'intermediate',
                'notes' => 'Shows improvement in reading comprehension',
                'assessment_date' => now()->subDays(1),
            ],
            [
                'student_name' => 'Ava Wilson',
                'grade_level' => 'Grade 2',
                'assessment_type' => 'fluency',
                'score' => 8,
                'max_score' => 10,
                'percentage' => 80.00,
                'level' => 'intermediate',
                'notes' => 'Good reading pace and accuracy',
                'assessment_date' => now()->subDays(2),
            ],
            [
                'student_name' => 'William Miller',
                'grade_level' => 'Grade 2',
                'assessment_type' => 'vocabulary',
                'score' => 6,
                'max_score' => 10,
                'percentage' => 60.00,
                'level' => 'beginner',
                'notes' => 'Needs vocabulary building activities',
                'assessment_date' => now()->subDays(4),
            ],

            // Grade 3 Assessments
            [
                'student_name' => 'Isabella Garcia',
                'grade_level' => 'Grade 3',
                'assessment_type' => 'comprehension',
                'score' => 9,
                'max_score' => 10,
                'percentage' => 90.00,
                'level' => 'advanced',
                'notes' => 'Excellent comprehension skills',
                'assessment_date' => now()->subDays(1),
            ],
            [
                'student_name' => 'James Rodriguez',
                'grade_level' => 'Grade 3',
                'assessment_type' => 'fluency',
                'score' => 7,
                'max_score' => 10,
                'percentage' => 70.00,
                'level' => 'intermediate',
                'notes' => 'Good progress in reading fluency',
                'assessment_date' => now()->subDays(3),
            ],
            [
                'student_name' => 'Charlotte Martinez',
                'grade_level' => 'Grade 3',
                'assessment_type' => 'vocabulary',
                'score' => 8,
                'max_score' => 10,
                'percentage' => 80.00,
                'level' => 'intermediate',
                'notes' => 'Strong vocabulary development',
                'assessment_date' => now()->subDays(2),
            ],

            // Grade 4 Assessments
            [
                'student_name' => 'Benjamin Anderson',
                'grade_level' => 'Grade 4',
                'assessment_type' => 'comprehension',
                'score' => 6,
                'max_score' => 10,
                'percentage' => 60.00,
                'level' => 'beginner',
                'notes' => 'Requires additional support in comprehension',
                'assessment_date' => now()->subDays(1),
            ],
            [
                'student_name' => 'Amelia Taylor',
                'grade_level' => 'Grade 4',
                'assessment_type' => 'fluency',
                'score' => 9,
                'max_score' => 10,
                'percentage' => 90.00,
                'level' => 'advanced',
                'notes' => 'Outstanding reading fluency',
                'assessment_date' => now()->subDays(2),
            ],
            [
                'student_name' => 'Lucas Thomas',
                'grade_level' => 'Grade 4',
                'assessment_type' => 'vocabulary',
                'score' => 7,
                'max_score' => 10,
                'percentage' => 70.00,
                'level' => 'intermediate',
                'notes' => 'Good vocabulary retention',
                'assessment_date' => now()->subDays(3),
            ],

            // Grade 5 Assessments
            [
                'student_name' => 'Mia Jackson',
                'grade_level' => 'Grade 5',
                'assessment_type' => 'comprehension',
                'score' => 8,
                'max_score' => 10,
                'percentage' => 80.00,
                'level' => 'intermediate',
                'notes' => 'Solid comprehension abilities',
                'assessment_date' => now()->subDays(1),
            ],
            [
                'student_name' => 'Henry White',
                'grade_level' => 'Grade 5',
                'assessment_type' => 'fluency',
                'score' => 6,
                'max_score' => 10,
                'percentage' => 60.00,
                'level' => 'beginner',
                'notes' => 'Needs fluency practice',
                'assessment_date' => now()->subDays(2),
            ],
            [
                'student_name' => 'Evelyn Harris',
                'grade_level' => 'Grade 5',
                'assessment_type' => 'vocabulary',
                'score' => 9,
                'max_score' => 10,
                'percentage' => 90.00,
                'level' => 'advanced',
                'notes' => 'Exceptional vocabulary knowledge',
                'assessment_date' => now()->subDays(3),
            ],

            // Today's assessments
            [
                'student_name' => 'Oliver Clark',
                'grade_level' => 'Grade 2',
                'assessment_type' => 'comprehension',
                'score' => 8,
                'max_score' => 10,
                'percentage' => 80.00,
                'level' => 'intermediate',
                'notes' => 'Good progress today',
                'assessment_date' => now(),
            ],
            [
                'student_name' => 'Grace Lewis',
                'grade_level' => 'Grade 3',
                'assessment_type' => 'fluency',
                'score' => 7,
                'max_score' => 10,
                'percentage' => 70.00,
                'level' => 'intermediate',
                'notes' => 'Steady improvement',
                'assessment_date' => now(),
            ],
        ];

        foreach ($assessments as $assessmentData) {
            // Assign random user as assessor
            $assessor = $users->random();
            
            ReadingAssessment::create(array_merge($assessmentData, [
                'user_id' => $assessor->id,
            ]));
        }

        $this->command->info('Reading assessments seeded successfully!');
    }
}
