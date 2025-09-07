<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\ClassRoom;
use App\Models\Student;

class ClassRoomSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get teachers
        $teachers = User::where('role', 'teacher')->get();
        
        if ($teachers->isEmpty()) {
            $this->command->warn('No teachers found. Please run TalasSystemSeeder first.');
            return;
        }

        // Create classes for each teacher
        foreach ($teachers as $teacher) {
            // Create 2-3 classes per teacher
            $classCount = rand(2, 3);
            
            for ($i = 1; $i <= $classCount; $i++) {
                $classRoom = ClassRoom::create([
                    'name' => "Class {$i}",
                    'grade_level' => rand(1, 6), // Grades 1-6
                    'section' => chr(64 + $i), // A, B, C
                    'teacher_id' => $teacher->id,
                    'description' => "Grade {$i} class for {$teacher->name}",
                    'is_active' => true,
                ]);

                // Create 15-25 students per class
                $studentCount = rand(15, 25);
                
                for ($j = 1; $j <= $studentCount; $j++) {
                    Student::create([
                        'student_id' => "STU{$classRoom->id}" . str_pad($j, 3, '0', STR_PAD_LEFT),
                        'first_name' => fake()->firstName(),
                        'last_name' => fake()->lastName(),
                        'class_room_id' => $classRoom->id,
                        'grade_level' => $classRoom->grade_level,
                        'is_active' => true,
                    ]);
                }
            }
        }

        $this->command->info('Classes and students created successfully!');
    }
}