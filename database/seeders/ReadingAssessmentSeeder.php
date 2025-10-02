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
                'notes' => 'Good understanding of reading comprehension concepts',
                'assessment_date' => now()->subDays(2),
            ],
            [
                'student_name' => 'Liam Smith',
                'grade_level' => 'Grade 1',
                'assessment_type' => 'comprehension',
                'score' => 6,
                'max_score' => 10,
                'percentage' => 60.00,
                'level' => 'beginner',
                'notes' => 'Needs more practice with reading comprehension',
                'assessment_date' => now()->subDays(1),
            ],
            [
                'student_name' => 'Sophia Brown',
                'grade_level' => 'Grade 1',
                'assessment_type' => 'comprehension',
                'score' => 9,
                'max_score' => 10,
                'percentage' => 90.00,
                'level' => 'advanced',
                'notes' => 'Excellent reading comprehension skills',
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
                'assessment_type' => 'comprehension',
                'score' => 8,
                'max_score' => 10,
                'percentage' => 80.00,
                'level' => 'intermediate',
                'notes' => 'Good reading comprehension abilities',
                'assessment_date' => now()->subDays(2),
            ],
            [
                'student_name' => 'William Miller',
                'grade_level' => 'Grade 2',
                'assessment_type' => 'comprehension',
                'score' => 6,
                'max_score' => 10,
                'percentage' => 60.00,
                'level' => 'beginner',
                'notes' => 'Needs more reading comprehension practice',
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
                'notes' => 'Excellent reading comprehension skills',
                'assessment_date' => now()->subDays(1),
            ],
            [
                'student_name' => 'James Rodriguez',
                'grade_level' => 'Grade 3',
                'assessment_type' => 'comprehension',
                'score' => 7,
                'max_score' => 10,
                'percentage' => 70.00,
                'level' => 'intermediate',
                'notes' => 'Good progress in reading comprehension',
                'assessment_date' => now()->subDays(3),
            ],
            [
                'student_name' => 'Charlotte Martinez',
                'grade_level' => 'Grade 3',
                'assessment_type' => 'comprehension',
                'score' => 8,
                'max_score' => 10,
                'percentage' => 80.00,
                'level' => 'intermediate',
                'notes' => 'Strong reading comprehension development',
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
                'notes' => 'Requires additional support in reading comprehension',
                'assessment_date' => now()->subDays(1),
            ],
            [
                'student_name' => 'Amelia Taylor',
                'grade_level' => 'Grade 4',
                'assessment_type' => 'comprehension',
                'score' => 9,
                'max_score' => 10,
                'percentage' => 90.00,
                'level' => 'advanced',
                'notes' => 'Outstanding reading comprehension abilities',
                'assessment_date' => now()->subDays(2),
            ],
            [
                'student_name' => 'Lucas Thomas',
                'grade_level' => 'Grade 4',
                'assessment_type' => 'comprehension',
                'score' => 7,
                'max_score' => 10,
                'percentage' => 70.00,
                'level' => 'intermediate',
                'notes' => 'Good reading comprehension retention',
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
                'notes' => 'Solid reading comprehension abilities',
                'assessment_date' => now()->subDays(1),
            ],
            [
                'student_name' => 'Henry White',
                'grade_level' => 'Grade 5',
                'assessment_type' => 'comprehension',
                'score' => 6,
                'max_score' => 10,
                'percentage' => 60.00,
                'level' => 'beginner',
                'notes' => 'Needs more reading comprehension practice',
                'assessment_date' => now()->subDays(2),
            ],
            [
                'student_name' => 'Evelyn Harris',
                'grade_level' => 'Grade 5',
                'assessment_type' => 'comprehension',
                'score' => 9,
                'max_score' => 10,
                'percentage' => 90.00,
                'level' => 'advanced',
                'notes' => 'Exceptional reading comprehension knowledge',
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
                'notes' => 'Good progress in reading comprehension today',
                'assessment_date' => now(),
            ],
            [
                'student_name' => 'Grace Lewis',
                'grade_level' => 'Grade 3',
                'assessment_type' => 'comprehension',
                'score' => 7,
                'max_score' => 10,
                'percentage' => 70.00,
                'level' => 'intermediate',
                'notes' => 'Steady improvement in reading comprehension',
                'assessment_date' => now(),
            ],
        ];

        foreach ($assessments as $assessmentData) {
            // Assign random user as assessor
            $assessor = $users->random();
            
            ReadingAssessment::create(array_merge($assessmentData, [
                'teacher_id' => $assessor->id,
            ]));
        }

        $this->command->info('Reading assessments seeded successfully!');
    }
}
