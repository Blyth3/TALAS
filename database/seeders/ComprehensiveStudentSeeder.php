<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\ClassRoom;
use App\Models\Student;
use App\Models\Strand;
use App\Models\School;
use App\Models\ReadingAssessment;
use App\Models\Library;
use Illuminate\Support\Facades\DB;

class ComprehensiveStudentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Clear existing student data first
        $this->command->info('Clearing existing student data...');
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        ReadingAssessment::truncate();
        Student::truncate();
        ClassRoom::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // Get all strands
        $strands = Strand::all()->keyBy('code');
        
        // Get all schools
        $schools = School::all();
        
        $this->command->info('Creating comprehensive student data for all 28 schools...');
        
        $totalClasses = 0;
        $totalStudents = 0;
        $totalAssessments = 0;

        // Create classes and students for each school
        foreach ($schools as $school) {
            $this->command->info("Processing school: {$school->name}");
            
            // Check if this is the school where villarmjae is assigned
            $villarmjaeTeacher = User::where('role', 'teacher')
                ->where('email', 'villarmjae@gmail.com')
                ->first();
            
            if ($villarmjaeTeacher && $villarmjaeTeacher->school_id == $school->id) {
                // Use villarmjae teacher for their school
                $existingTeacher = $villarmjaeTeacher;
            } else {
                // Check if teacher already exists for this school
                $existingTeacher = User::where('role', 'teacher')
                    ->where('school_id', $school->id)
                    ->first();
                
                if (!$existingTeacher) {
                    // Create 1 teacher for other schools
                    $existingTeacher = User::create([
                        'userid' => "TCH{$school->id}001",
                        'name' => fake()->name(),
                        'email' => "teacher@{$school->id}.school.ph",
                        'password' => bcrypt('password'),
                        'role' => 'teacher',
                        'office' => 'Senior High School',
                        'school_id' => $school->id,
                        'division_id' => $school->district->division_id,
                        'district_id' => $school->district_id,
                        'terms_accepted_at' => now(),
                    ]);
                }
            }

            // Create 5 classes per grade level (Grade 11 and Grade 12)
            // Assign all classes to the single teacher
            foreach ([11, 12] as $gradeLevel) {
                foreach ($strands as $strandCode => $strand) {
                    // Assign all classes to the single teacher
                    $teacher = $existingTeacher;
                    
                    // Create class room
                    $classRoom = ClassRoom::create([
                        'name' => "Grade {$gradeLevel} - {$strandCode}",
                        'grade_level' => $gradeLevel,
                        'section' => $strandCode,
                        'teacher_id' => $teacher->id,
                        'school_id' => $school->id,
                        'strand_id' => $strand->id,
                        'description' => "Grade {$gradeLevel} {$strand->name} class",
                        'is_active' => true,
                    ]);

                    $totalClasses++;

                    // Create exactly 40 students for this class
                    for ($i = 1; $i <= 40; $i++) {
                        $student = Student::create([
                            'student_id' => "STU{$school->id}{$gradeLevel}{$strandCode}" . str_pad($i, 3, '0', STR_PAD_LEFT),
                            'first_name' => fake()->firstName(),
                            'last_name' => fake()->lastName(),
                            'class_room_id' => $classRoom->id,
                            'grade_level' => $gradeLevel,
                            'school_id' => $school->id,
                            'strand_id' => $strand->id,
                            'is_active' => true,
                        ]);

                        $totalStudents++;

                        // Create pre-assessment data for this student
                        $this->createPreAssessmentData($student, $gradeLevel);
                        $totalAssessments += 3; // 3 assessments per student
                    }
                }
            }
        }

        $this->command->info("Student data creation completed!");
        $this->command->info("Total classes created: {$totalClasses}");
        $this->command->info("Total students created: {$totalStudents}");
        $this->command->info("Total assessments created: {$totalAssessments}");
        $this->command->info("Expected: 280 classes, 11,200 students, 33,600 assessments");
    }

    /**
     * Create pre-assessment data for a student
     */
    private function createPreAssessmentData($student, $gradeLevel)
    {
        // Get libraries for this grade level
        $libraries = Library::where('grade_level', $gradeLevel)
                           ->where('test_type', 'pre-test')
                           ->where('is_active', true)
                           ->take(3) // Create 3 pre-assessments per student
                           ->get();

        foreach ($libraries as $library) {
            // Generate reading level and comprehension data according to the specified logic
            $readingData = $this->generateReadingAndComprehensionData();
            
            // Create assessment with the generated data
            ReadingAssessment::create([
                'teacher_id' => $student->classRoom->teacher_id,
                'student_id' => $student->id,
                'library_id' => $library->id,
                'class_room_id' => $student->class_room_id,
                'student_name' => $student->full_name,
                'grade_level' => $gradeLevel,
                'test_type' => 'pre-test',
                'assessment_type' => 'comprehension',
                'score' => $readingData['score'],
                'max_score' => 10,
                'percentage' => $readingData['percentage'],
                'level' => $readingData['reading_level'],
                'assessment_level' => $readingData['comprehension_level'],
                'evaluation_notes' => $this->generateEvaluationNotes($readingData),
                'assessment_date' => now()->subDays(rand(1, 30)),
                'completed_at' => now()->subDays(rand(1, 30)),
            ]);
        }
    }

    /**
     * Generate reading level and comprehension data according to the specified logic
     */
    private function generateReadingAndComprehensionData()
    {
        // Define randomized distributions for reading levels
        $readingLevels = [
            'Word' => rand(3, 8),       // 3-8% - Below paragraph level (randomized)
            'Phrase' => rand(6, 12),    // 6-12% - Below paragraph level (randomized)
            'Sentence' => rand(10, 18), // 10-18% - Below paragraph level (randomized)
            'Paragraph' => rand(65, 80) // 65-80% - At paragraph level (randomized)
        ];

        // Select reading level based on weighted distribution
        $readingLevel = $this->selectWeightedRandom($readingLevels);
        
        // Generate score based on reading level
        // Only Paragraph Level students get meaningful scores
        if ($readingLevel === 'Paragraph') {
            $score = $this->generateScoreForReadingLevel($readingLevel);
        } else {
            // Students below Paragraph Level get score = 0 (no meaningful comprehension assessment)
            $score = 0;
        }
        
        $percentage = round(($score / 10) * 100, 2);
        
        // Generate comprehension level based on the specified logic
        $comprehensionLevel = $this->generateComprehensionLevel($readingLevel, $score);

        return [
            'score' => $score,
            'percentage' => $percentage,
            'reading_level' => $readingLevel,
            'comprehension_level' => $comprehensionLevel
        ];
    }

    /**
     * Generate score based on reading level with randomization
     */
    private function generateScoreForReadingLevel($readingLevel)
    {
        switch ($readingLevel) {
            case 'Word':
                // Randomize the range slightly
                $min = rand(1, 2);
                $max = rand(3, 4);
                return rand($min, $max);
            case 'Phrase':
                // Randomize the range slightly
                $min = rand(2, 3);
                $max = rand(4, 5);
                return rand($min, $max);
            case 'Sentence':
                // Randomize the range slightly
                $min = rand(3, 4);
                $max = rand(5, 6);
                return rand($min, $max);
            case 'Paragraph':
                // Multiple randomized weight patterns
                $patterns = [
                    // Pattern 1: Balanced distribution
                    'balanced' => [1 => 8, 2 => 10, 3 => 12, 4 => 15, 5 => 15, 6 => 15, 7 => 15, 8 => 10, 9 => 8, 10 => 2],
                    // Pattern 2: Slightly higher scores
                    'higher' => [1 => 5, 2 => 8, 3 => 10, 4 => 12, 5 => 15, 6 => 15, 7 => 15, 8 => 10, 9 => 8, 10 => 2],
                    // Pattern 3: More varied distribution
                    'varied' => [1 => 10, 2 => 8, 3 => 12, 4 => 10, 5 => 12, 6 => 12, 7 => 12, 8 => 12, 9 => 8, 10 => 4],
                    // Pattern 4: Lower frustration
                    'low_frustration' => [1 => 3, 2 => 5, 3 => 8, 4 => 10, 5 => 15, 6 => 15, 7 => 15, 8 => 15, 9 => 10, 10 => 4],
                ];
                
                $patternKey = array_rand($patterns);
                return $this->selectWeightedRandom($patterns[$patternKey]);
            default:
                return rand(1, 10);
        }
    }

    /**
     * Generate comprehension level based on the exact specified logic
     */
    private function generateComprehensionLevel($readingLevel, $score)
    {
        // Logic: If Word, Phrase, or Sentence Level → Comprehension = "Frustration" (no meaningful scores)
        if (in_array($readingLevel, ['Word', 'Phrase', 'Sentence'])) {
            return 'Frustration';
        }
        
        // Logic: If Paragraph Level (only these students get meaningful comprehension scores)
        if ($readingLevel === 'Paragraph') {
            if ($score >= 1 && $score <= 4) {
                return 'Frustration';
            } elseif ($score >= 5 && $score <= 7) {
                return 'Instructional';
            } elseif ($score >= 8 && $score <= 10) {
                return 'Independent';
            }
        }
        
        // Fallback
        return 'Frustration';
    }

    /**
     * Select a random item based on weighted distribution
     */
    private function selectWeightedRandom($items)
    {
        $totalWeight = array_sum($items);
        $random = rand(1, $totalWeight);
        
        $currentWeight = 0;
        foreach ($items as $item => $weight) {
            $currentWeight += $weight;
            if ($random <= $currentWeight) {
                return $item;
            }
        }
        
        return array_key_first($items);
    }

    /**
     * Generate evaluation notes based on reading data
     */
    private function generateEvaluationNotes($readingData)
    {
        $notes = [];
        
        // Reading level notes
        switch ($readingData['reading_level']) {
            case 'Word':
                $notes[] = 'Student is at word level reading. Needs intensive support with basic word recognition.';
                break;
            case 'Phrase':
                $notes[] = 'Student can read phrases but struggles with sentence comprehension.';
                break;
            case 'Sentence':
                $notes[] = 'Student can read sentences but needs support with paragraph-level understanding.';
                break;
            case 'Paragraph':
                $notes[] = 'Student demonstrates paragraph-level reading skills.';
                break;
        }
        
        // Comprehension level notes
        switch ($readingData['comprehension_level']) {
            case 'Frustration':
                $notes[] = 'Text is too difficult for independent reading. Requires guided instruction.';
                break;
            case 'Instructional':
                $notes[] = 'Text is appropriate for guided instruction with teacher support.';
                break;
            case 'Independent':
                $notes[] = 'Student can read and comprehend text independently.';
                break;
        }
        
        return implode(' ', $notes);
    }
}