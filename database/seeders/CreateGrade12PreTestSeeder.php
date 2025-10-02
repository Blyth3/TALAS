<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Library;
use App\Models\ReadingAssessmentQuestion;
use App\Models\User;

class CreateGrade12PreTestSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get a teacher to assign as uploader
        $teacher = User::where('role', 'teacher')->first();
        
        if (!$teacher) {
            $this->command->warn('No teacher found. Please create a teacher first.');
            return;
        }

        $this->command->info('Creating Grade 12 Pre-Test reading material...');

        // Create Grade 12 Pre-test material
        $library = Library::create([
            'title' => 'Global Citizenship and Social Responsibility - Pre Test',
            'description' => 'A comprehensive reading assessment about global citizenship, social responsibility, and civic engagement for Grade 12 students.',
            'file_path' => 'library/pre_test_global_citizenship_grade12.pdf',
            'file_name' => 'pre_test_global_citizenship_grade12.pdf',
            'file_size' => 1024000, // 1MB
            'file_type' => 'application/pdf',
            'category' => 'comprehension',
            'test_type' => 'pre-test',
            'grade_level' => '12',
            'uploaded_by' => $teacher->id,
            'is_active' => true,
            'reading_passage' => 'Global citizenship represents a fundamental shift in how we understand our place in the world. In an increasingly interconnected society, individuals must recognize their responsibilities not only to their local communities but also to the global community. Social responsibility encompasses the ethical obligations that individuals and organizations have to act for the benefit of society at large. This includes environmental stewardship, human rights advocacy, and economic justice. Civic engagement plays a crucial role in democratic societies, where citizens participate in political processes, volunteer in their communities, and work towards social change. Education systems worldwide are adapting to prepare students for these global challenges, emphasizing critical thinking, cultural awareness, and collaborative problem-solving skills. The concept of sustainable development has become central to global citizenship, requiring individuals to consider the long-term impact of their actions on future generations.',
        ]);

        // Create questions for Grade 12 Pre-test
        $questions = [
            [
                'question' => 'What is the main focus of global citizenship according to the passage?',
                'option_a' => 'Only local community involvement',
                'option_b' => 'Recognition of responsibilities to both local and global communities',
                'option_c' => 'Political participation only',
                'option_d' => 'Economic development exclusively',
                'correct_answer' => 'B',
                'explanation' => 'The passage states that global citizenship requires individuals to recognize their responsibilities to both local and global communities.',
                'question_order' => 1
            ],
            [
                'question' => 'Which of the following is mentioned as part of social responsibility?',
                'option_a' => 'Environmental stewardship',
                'option_b' => 'Personal wealth accumulation',
                'option_c' => 'Individual isolation',
                'option_d' => 'Political neutrality',
                'correct_answer' => 'A',
                'explanation' => 'The passage specifically mentions environmental stewardship as part of social responsibility.',
                'question_order' => 2
            ],
            [
                'question' => 'What role does civic engagement play in democratic societies?',
                'option_a' => 'It is optional and not important',
                'option_b' => 'It plays a crucial role in political processes and community participation',
                'option_c' => 'It only involves voting',
                'option_d' => 'It is limited to government officials',
                'correct_answer' => 'B',
                'explanation' => 'The passage states that civic engagement plays a crucial role in democratic societies, involving political processes, volunteering, and social change.',
                'question_order' => 3
            ],
            [
                'question' => 'How are education systems adapting according to the passage?',
                'option_a' => 'By focusing only on traditional subjects',
                'option_b' => 'By preparing students for global challenges with critical thinking and cultural awareness',
                'option_c' => 'By reducing international content',
                'option_d' => 'By eliminating collaborative learning',
                'correct_answer' => 'B',
                'explanation' => 'The passage states that education systems are adapting to prepare students for global challenges, emphasizing critical thinking, cultural awareness, and collaborative problem-solving.',
                'question_order' => 4
            ],
            [
                'question' => 'What has become central to global citizenship?',
                'option_a' => 'Economic competition',
                'option_b' => 'Cultural isolation',
                'option_c' => 'Sustainable development',
                'option_d' => 'Political dominance',
                'correct_answer' => 'C',
                'explanation' => 'The passage explicitly states that sustainable development has become central to global citizenship.',
                'question_order' => 5
            ]
        ];

        foreach ($questions as $questionData) {
            ReadingAssessmentQuestion::create([
                'library_id' => $library->id,
                'question' => $questionData['question'],
                'option_a' => $questionData['option_a'],
                'option_b' => $questionData['option_b'],
                'option_c' => $questionData['option_c'],
                'option_d' => $questionData['option_d'],
                'correct_answer' => $questionData['correct_answer'],
                'explanation' => $questionData['explanation'],
                'question_order' => $questionData['question_order'],
            ]);
        }

        $this->command->info('Grade 12 Pre-Test reading material created successfully!');
    }
}
