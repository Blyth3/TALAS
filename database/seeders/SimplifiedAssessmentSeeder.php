<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Library;
use App\Models\ReadingAssessmentQuestion;
use App\Models\ReadingAssessment;
use App\Models\User;

class SimplifiedAssessmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->command->info('Creating simplified assessment materials...');

        // Delete all existing libraries and assessments (handle foreign key constraints)
        ReadingAssessment::query()->delete();
        ReadingAssessmentQuestion::query()->delete();
        Library::query()->delete();
        $this->command->info('Deleted all existing assessment data');

        // Get a teacher to assign as uploader
        $teacher = User::where('role', 'teacher')->first();
        
        if (!$teacher) {
            $this->command->warn('No teacher found. Please create a teacher first.');
            return;
        }

        // Create Grade 11 Assessment Material
        $this->createGrade11Assessment($teacher);
        
        // Create Grade 12 Assessment Material
        $this->createGrade12Assessment($teacher);

        $this->command->info('Simplified assessment materials created successfully!');
    }

    private function createGrade11Assessment($teacher)
    {
        $library = Library::create([
            'title' => 'Environmental Science and Sustainability - Grade 11 Assessment',
            'description' => 'A comprehensive reading assessment about environmental science, sustainability, and ecological balance for Grade 11 students.',
            'file_path' => 'library/grade11_environmental_science.pdf',
            'file_name' => 'grade11_environmental_science.pdf',
            'file_size' => 1024000, // 1MB
            'file_type' => 'application/pdf',
            'category' => 'comprehension',
            'test_type' => 'pre-test', // Using pre-test as the test type
            'grade_level' => '11',
            'uploaded_by' => $teacher->id,
            'is_active' => true,
            'reading_passage' => 'Environmental science is an interdisciplinary field that combines biology, chemistry, physics, and earth sciences to understand the natural world and human impact on ecosystems. Sustainability refers to meeting present needs without compromising the ability of future generations to meet their own needs. Climate change, driven primarily by human activities such as burning fossil fuels and deforestation, poses one of the greatest challenges of our time. Renewable energy sources like solar, wind, and hydroelectric power offer cleaner alternatives to traditional fossil fuels. Biodiversity conservation is crucial for maintaining ecosystem balance and ensuring the survival of various species. Environmental policies and regulations play a vital role in protecting natural resources and reducing pollution. Individual actions, such as reducing waste, conserving water, and choosing sustainable products, contribute to environmental protection. Education and awareness about environmental issues are essential for fostering responsible citizenship and promoting sustainable practices in communities worldwide.',
        ]);

        // Create 10 questions for Grade 11
        $questions = [
            [
                'question' => 'What is environmental science according to the passage?',
                'option_a' => 'A field that only studies biology',
                'option_b' => 'An interdisciplinary field combining biology, chemistry, physics, and earth sciences',
                'option_c' => 'A field focused only on climate change',
                'option_d' => 'A field that studies only renewable energy',
                'correct_answer' => 'B',
                'explanation' => 'The passage states that environmental science is an interdisciplinary field that combines biology, chemistry, physics, and earth sciences.',
                'question_order' => 1
            ],
            [
                'question' => 'What does sustainability mean?',
                'option_a' => 'Meeting only present needs',
                'option_b' => 'Meeting present needs without compromising future generations\' ability to meet their needs',
                'option_c' => 'Focusing only on economic growth',
                'option_d' => 'Ignoring environmental concerns',
                'correct_answer' => 'B',
                'explanation' => 'The passage defines sustainability as meeting present needs without compromising the ability of future generations to meet their own needs.',
                'question_order' => 2
            ],
            [
                'question' => 'What is mentioned as the primary driver of climate change?',
                'option_a' => 'Natural weather patterns',
                'option_b' => 'Human activities such as burning fossil fuels and deforestation',
                'option_c' => 'Solar radiation changes',
                'option_d' => 'Ocean currents',
                'correct_answer' => 'B',
                'explanation' => 'The passage states that climate change is driven primarily by human activities such as burning fossil fuels and deforestation.',
                'question_order' => 3
            ],
            [
                'question' => 'Which of the following is mentioned as a renewable energy source?',
                'option_a' => 'Coal',
                'option_b' => 'Natural gas',
                'option_c' => 'Solar power',
                'option_d' => 'Nuclear power',
                'correct_answer' => 'C',
                'explanation' => 'The passage specifically mentions solar, wind, and hydroelectric power as renewable energy sources.',
                'question_order' => 4
            ],
            [
                'question' => 'Why is biodiversity conservation important?',
                'option_a' => 'It only benefits humans',
                'option_b' => 'It is crucial for maintaining ecosystem balance and ensuring species survival',
                'option_c' => 'It has no environmental impact',
                'option_d' => 'It only affects plants',
                'correct_answer' => 'B',
                'explanation' => 'The passage states that biodiversity conservation is crucial for maintaining ecosystem balance and ensuring the survival of various species.',
                'question_order' => 5
            ],
            [
                'question' => 'What role do environmental policies and regulations play?',
                'option_a' => 'They have no impact on the environment',
                'option_b' => 'They play a vital role in protecting natural resources and reducing pollution',
                'option_c' => 'They only affect businesses',
                'option_d' => 'They are unnecessary',
                'correct_answer' => 'B',
                'explanation' => 'The passage states that environmental policies and regulations play a vital role in protecting natural resources and reducing pollution.',
                'question_order' => 6
            ],
            [
                'question' => 'Which individual actions are mentioned as contributing to environmental protection?',
                'option_a' => 'Only using public transportation',
                'option_b' => 'Reducing waste, conserving water, and choosing sustainable products',
                'option_c' => 'Only recycling',
                'option_d' => 'Only planting trees',
                'correct_answer' => 'B',
                'explanation' => 'The passage specifically mentions reducing waste, conserving water, and choosing sustainable products as individual actions that contribute to environmental protection.',
                'question_order' => 7
            ],
            [
                'question' => 'What is essential for fostering responsible citizenship according to the passage?',
                'option_a' => 'Only economic knowledge',
                'option_b' => 'Education and awareness about environmental issues',
                'option_c' => 'Only political participation',
                'option_d' => 'Only scientific research',
                'correct_answer' => 'B',
                'explanation' => 'The passage states that education and awareness about environmental issues are essential for fostering responsible citizenship.',
                'question_order' => 8
            ],
            [
                'question' => 'What does the passage suggest about renewable energy sources?',
                'option_a' => 'They are more expensive than fossil fuels',
                'option_b' => 'They offer cleaner alternatives to traditional fossil fuels',
                'option_c' => 'They are less reliable than fossil fuels',
                'option_d' => 'They have no environmental benefits',
                'correct_answer' => 'B',
                'explanation' => 'The passage states that renewable energy sources like solar, wind, and hydroelectric power offer cleaner alternatives to traditional fossil fuels.',
                'question_order' => 9
            ],
            [
                'question' => 'What is the overall tone of the passage regarding environmental issues?',
                'option_a' => 'Pessimistic and hopeless',
                'option_b' => 'Informative and solution-oriented',
                'option_c' => 'Indifferent and neutral',
                'option_d' => 'Critical and negative',
                'correct_answer' => 'B',
                'explanation' => 'The passage presents environmental challenges but also discusses solutions and positive actions, showing an informative and solution-oriented tone.',
                'question_order' => 10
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
    }

    private function createGrade12Assessment($teacher)
    {
        $library = Library::create([
            'title' => 'Global Economics and International Relations - Grade 12 Assessment',
            'description' => 'A comprehensive reading assessment about global economics, international relations, and global governance for Grade 12 students.',
            'file_path' => 'library/grade12_global_economics.pdf',
            'file_name' => 'grade12_global_economics.pdf',
            'file_size' => 1200000, // 1.2MB
            'file_type' => 'application/pdf',
            'category' => 'comprehension',
            'test_type' => 'pre-test', // Using pre-test as the test type
            'grade_level' => '12',
            'uploaded_by' => $teacher->id,
            'is_active' => true,
            'reading_passage' => 'Global economics examines the interconnected nature of world markets, trade relationships, and economic policies that transcend national boundaries. International relations focus on the complex interactions between nations, including diplomacy, conflict resolution, and cooperation on global challenges. Economic globalization has created both opportunities and challenges, enabling countries to access new markets while also creating economic dependencies and inequalities. International organizations such as the United Nations, World Trade Organization, and International Monetary Fund play crucial roles in global governance and economic stability. Trade agreements and economic partnerships shape international commerce and influence national economic policies. Currency exchange rates and international financial markets affect economies worldwide, demonstrating the interconnected nature of modern economics. Global challenges such as climate change, pandemics, and economic crises require international cooperation and coordinated responses. Understanding global economics and international relations is essential for informed citizenship in an increasingly interconnected world.',
        ]);

        // Create 10 questions for Grade 12
        $questions = [
            [
                'question' => 'What does global economics examine according to the passage?',
                'option_a' => 'Only national economic policies',
                'option_b' => 'The interconnected nature of world markets, trade relationships, and economic policies',
                'option_c' => 'Only local business practices',
                'option_d' => 'Only currency values',
                'correct_answer' => 'B',
                'explanation' => 'The passage states that global economics examines the interconnected nature of world markets, trade relationships, and economic policies that transcend national boundaries.',
                'question_order' => 1
            ],
            [
                'question' => 'What do international relations focus on?',
                'option_a' => 'Only military conflicts',
                'option_b' => 'Complex interactions between nations, including diplomacy, conflict resolution, and cooperation',
                'option_c' => 'Only economic trade',
                'option_d' => 'Only cultural exchanges',
                'correct_answer' => 'B',
                'explanation' => 'The passage states that international relations focus on complex interactions between nations, including diplomacy, conflict resolution, and cooperation on global challenges.',
                'question_order' => 2
            ],
            [
                'question' => 'What has economic globalization created?',
                'option_a' => 'Only opportunities',
                'option_b' => 'Both opportunities and challenges',
                'option_c' => 'Only challenges',
                'option_d' => 'No significant changes',
                'correct_answer' => 'B',
                'explanation' => 'The passage states that economic globalization has created both opportunities and challenges, enabling access to new markets while creating dependencies and inequalities.',
                'question_order' => 3
            ],
            [
                'question' => 'Which organizations are mentioned as playing crucial roles in global governance?',
                'option_a' => 'Only local governments',
                'option_b' => 'United Nations, World Trade Organization, and International Monetary Fund',
                'option_c' => 'Only private companies',
                'option_d' => 'Only regional banks',
                'correct_answer' => 'B',
                'explanation' => 'The passage specifically mentions the United Nations, World Trade Organization, and International Monetary Fund as playing crucial roles in global governance and economic stability.',
                'question_order' => 4
            ],
            [
                'question' => 'What shapes international commerce according to the passage?',
                'option_a' => 'Only individual businesses',
                'option_b' => 'Trade agreements and economic partnerships',
                'option_c' => 'Only government policies',
                'option_d' => 'Only consumer preferences',
                'correct_answer' => 'B',
                'explanation' => 'The passage states that trade agreements and economic partnerships shape international commerce and influence national economic policies.',
                'question_order' => 5
            ],
            [
                'question' => 'What demonstrates the interconnected nature of modern economics?',
                'option_a' => 'Only local markets',
                'option_b' => 'Currency exchange rates and international financial markets affecting economies worldwide',
                'option_c' => 'Only national policies',
                'option_d' => 'Only regional trade',
                'correct_answer' => 'B',
                'explanation' => 'The passage states that currency exchange rates and international financial markets affect economies worldwide, demonstrating the interconnected nature of modern economics.',
                'question_order' => 6
            ],
            [
                'question' => 'What do global challenges such as climate change and pandemics require?',
                'option_a' => 'Only national solutions',
                'option_b' => 'International cooperation and coordinated responses',
                'option_c' => 'Only individual actions',
                'option_d' => 'Only technological solutions',
                'correct_answer' => 'B',
                'explanation' => 'The passage states that global challenges such as climate change, pandemics, and economic crises require international cooperation and coordinated responses.',
                'question_order' => 7
            ],
            [
                'question' => 'What is essential for informed citizenship in an interconnected world?',
                'option_a' => 'Only local knowledge',
                'option_b' => 'Understanding global economics and international relations',
                'option_c' => 'Only national history',
                'option_d' => 'Only cultural traditions',
                'correct_answer' => 'B',
                'explanation' => 'The passage states that understanding global economics and international relations is essential for informed citizenship in an increasingly interconnected world.',
                'question_order' => 8
            ],
            [
                'question' => 'What does the passage suggest about economic globalization?',
                'option_a' => 'It only creates problems',
                'option_b' => 'It enables countries to access new markets while creating dependencies and inequalities',
                'option_c' => 'It has no impact on countries',
                'option_d' => 'It only benefits developed nations',
                'correct_answer' => 'B',
                'explanation' => 'The passage states that economic globalization enables countries to access new markets while also creating economic dependencies and inequalities.',
                'question_order' => 9
            ],
            [
                'question' => 'What is the main theme of this passage?',
                'option_a' => 'The importance of isolationism',
                'option_b' => 'The interconnected nature of global economics and international relations',
                'option_c' => 'The superiority of national policies',
                'option_d' => 'The irrelevance of international cooperation',
                'correct_answer' => 'B',
                'explanation' => 'The passage focuses on how global economics and international relations are interconnected and how they affect nations and individuals worldwide.',
                'question_order' => 10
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
    }
}
