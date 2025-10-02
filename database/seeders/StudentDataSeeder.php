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

class StudentDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get all strands
        $strands = Strand::all()->keyBy('code');
        
        // Get all schools
        $schools = School::all();
        
        $this->command->info('Creating comprehensive student data...');
        
        $totalClasses = 0;
        $totalStudents = 0;
        $totalAssessments = 0;

        // Create classes and students for each school
        foreach ($schools as $school) {
            $this->command->info("Processing school: {$school->name}");
            
            // Create teachers for this school if none exist
            $existingTeachers = User::where('role', 'teacher')->where('school_id', $school->id)->get();
            
            if ($existingTeachers->isEmpty()) {
                // Create 10 teachers for this school (one for each class)
                for ($t = 1; $t <= 10; $t++) {
                    User::create([
                        'userid' => "TCH{$school->id}" . str_pad($t, 3, '0', STR_PAD_LEFT),
                        'name' => fake()->name(),
                        'email' => "teacher{$t}@{$school->id}.school.ph",
                        'password' => bcrypt('password'),
                        'role' => 'teacher',
                        'office' => 'Senior High School',
                        'school_id' => $school->id,
                        'division_id' => $school->district->division_id,
                        'district_id' => $school->district_id,
                        'terms_accepted_at' => now(),
                    ]);
                }
                $existingTeachers = User::where('role', 'teacher')->where('school_id', $school->id)->get();
            }

            $teacherIndex = 0;
            $teacherCount = $existingTeachers->count();

            // Create 5 classes per grade level (Grade 11 and Grade 12)
            foreach ([11, 12] as $gradeLevel) {
                foreach ($strands as $strandCode => $strand) {
                    // Get a teacher for this class (rotate through available teachers)
                    $teacher = $existingTeachers->values()[$teacherIndex % $teacherCount];
                    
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

                    // Create 40 students for this class with realistic reading data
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

                        // Create realistic assessment data for this student
                        $this->createRealisticAssessmentData($student, $gradeLevel);
                        $totalAssessments += 3; // 3 assessments per student
                    }

                    $teacherIndex++;
                }
            }
        }

        $this->command->info("Student data creation completed!");
        $this->command->info("Total classes created: {$totalClasses}");
        $this->command->info("Total students created: {$totalStudents}");
        $this->command->info("Total assessments created: {$totalAssessments}");
    }

    /**
     * Create realistic assessment data for a student
     */
    private function createRealisticAssessmentData($student, $gradeLevel)
    {
        // Get libraries for this grade level
        $libraries = Library::where('grade_level', $gradeLevel)
                           ->where('test_type', 'pre-test')
                           ->where('is_active', true)
                           ->take(3) // Create 3 pre-assessments per student
                           ->get();

        foreach ($libraries as $library) {
            // Generate realistic reading level and comprehension data
            $readingData = $this->generateRealisticReadingData();
            
            // Create assessment with realistic data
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
     * Generate realistic reading level and comprehension data
     */
    private function generateRealisticReadingData()
    {
        // Define realistic distributions for reading levels
        $readingLevels = [
            'Frustration' => 15,  // 15% - Below paragraph level
            'Beginning' => 25,    // 25% - Basic paragraph comprehension
            'Developing' => 30,   // 30% - Developing comprehension skills
            'Proficient' => 20,   // 20% - Good comprehension abilities
            'Advanced' => 10      // 10% - Excellent comprehension skills
        ];

        // Select reading level based on weighted distribution
        $readingLevel = $this->selectWeightedRandom($readingLevels);
        
        // Generate score based on reading level
        $score = $this->generateScoreForReadingLevel($readingLevel);
        $percentage = round(($score / 10) * 100, 2);
        
        // Generate comprehension level based on reading level (ensuring logical consistency)
        $comprehensionLevel = $this->generateComprehensionLevel($readingLevel, $score);

        return [
            'score' => $score,
            'percentage' => $percentage,
            'reading_level' => $readingLevel,
            'comprehension_level' => $comprehensionLevel
        ];
    }

    /**
     * Generate score based on reading level
     */
    private function generateScoreForReadingLevel($readingLevel)
    {
        switch ($readingLevel) {
            case 'Frustration':
                return rand(1, 2); // 1-2 points
            case 'Beginning':
                return rand(3, 4); // 3-4 points
            case 'Developing':
                return rand(5, 6); // 5-6 points
            case 'Proficient':
                return rand(7, 8); // 7-8 points
            case 'Advanced':
                return rand(9, 10); // 9-10 points
            default:
                return rand(1, 10);
        }
    }

    /**
     * Generate comprehension level ensuring logical consistency
     */
    private function generateComprehensionLevel($readingLevel, $score)
    {
        // Ensure no student with "Below Paragraph Level" has "Independent" comprehension
        switch ($readingLevel) {
            case 'Frustration':
                // Below paragraph level - can only have Instructional or Frustration comprehension
                $comprehensionLevels = [
                    'Frustration' => 70,  // 70% chance
                    'Instructional' => 30  // 30% chance
                ];
                break;
            case 'Beginning':
                // Basic paragraph level - can have Instructional or Independent
                $comprehensionLevels = [
                    'Frustration' => 20,   // 20% chance
                    'Instructional' => 60, // 60% chance
                    'Independent' => 20    // 20% chance
                ];
                break;
            case 'Developing':
                // Developing skills - mostly Instructional with some Independent
                $comprehensionLevels = [
                    'Instructional' => 50, // 50% chance
                    'Independent' => 50    // 50% chance
                ];
                break;
            case 'Proficient':
                // Good comprehension - mostly Independent
                $comprehensionLevels = [
                    'Instructional' => 30, // 30% chance
                    'Independent' => 70    // 70% chance
                ];
                break;
            case 'Advanced':
                // Excellent comprehension - always Independent
                $comprehensionLevels = [
                    'Independent' => 100   // 100% chance
                ];
                break;
            default:
                $comprehensionLevels = [
                    'Instructional' => 50,
                    'Independent' => 50
                ];
        }

        return $this->selectWeightedRandom($comprehensionLevels);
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
            case 'Frustration':
                $notes[] = 'Student struggles with basic reading comprehension. Needs intensive support.';
                break;
            case 'Beginning':
                $notes[] = 'Student shows basic reading skills but requires guided instruction.';
                break;
            case 'Developing':
                $notes[] = 'Student demonstrates developing comprehension skills with room for improvement.';
                break;
            case 'Proficient':
                $notes[] = 'Student shows good reading comprehension abilities.';
                break;
            case 'Advanced':
                $notes[] = 'Student demonstrates excellent reading comprehension skills.';
                break;
        }
        
        // Comprehension level notes
        switch ($readingData['comprehension_level']) {
            case 'Frustration':
                $notes[] = 'Text is too difficult for independent reading.';
                break;
            case 'Instructional':
                $notes[] = 'Text is appropriate for guided instruction.';
                break;
            case 'Independent':
                $notes[] = 'Student can read and comprehend text independently.';
                break;
        }
        
        return implode(' ', $notes);
    }
}