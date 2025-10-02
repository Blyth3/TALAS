<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Library;
use App\Models\ReadingAssessmentQuestion;
use App\Models\User;

class PostTestMaterialSeeder extends Seeder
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

        $this->command->info('Creating post-test reading material...');

        // Create Grade 11 Post-test material
        $this->createGrade11PostTest($teacher);
        
        // Create Grade 12 Post-test material
        $this->createGrade12PostTest($teacher);

        $this->command->info('Post-test reading materials created successfully!');
    }

    private function createGrade11PostTest($teacher)
    {
        $library = Library::create([
            'title' => 'Climate Change and Environmental Conservation - Post Test',
            'description' => 'A comprehensive reading assessment about climate change, environmental conservation, and sustainable practices for Grade 11 students.',
            'file_path' => 'library/post_test_climate_change_grade11.pdf',
            'file_name' => 'post_test_climate_change_grade11.pdf',
            'file_size' => 1024000, // 1MB
            'file_type' => 'application/pdf',
            'category' => 'comprehension',
            'test_type' => 'post-test',
            'grade_level' => '11',
            'uploaded_by' => $teacher->id,
            'is_active' => true,
            'reading_passage' => 'Climate change represents one of the most pressing challenges of our time. The Earth\'s climate has been changing throughout history, but the current rate of change is unprecedented. Human activities, particularly the burning of fossil fuels, have significantly increased the concentration of greenhouse gases in the atmosphere. This has led to global warming, rising sea levels, and extreme weather events. Environmental conservation efforts are crucial to mitigate these effects. Sustainable practices such as renewable energy adoption, forest conservation, and waste reduction can help preserve our planet for future generations. Education and awareness about environmental issues are essential for creating a more sustainable world.',
        ]);

        // Create questions for Grade 11 Post-test
        $questions = [
            [
                'question' => 'What is the main cause of the current unprecedented rate of climate change?',
                'option_a' => 'Natural climate variations',
                'option_b' => 'Human activities, particularly burning fossil fuels',
                'option_c' => 'Solar radiation changes',
                'option_d' => 'Volcanic activity',
                'correct_answer' => 'B',
                'explanation' => 'The passage clearly states that human activities, particularly the burning of fossil fuels, have significantly increased greenhouse gas concentrations.',
                'question_order' => 1
            ],
            [
                'question' => 'Which of the following is NOT mentioned as a consequence of climate change?',
                'option_a' => 'Global warming',
                'option_b' => 'Rising sea levels',
                'option_c' => 'Extreme weather events',
                'option_d' => 'Increased biodiversity',
                'correct_answer' => 'D',
                'explanation' => 'The passage mentions global warming, rising sea levels, and extreme weather events, but not increased biodiversity.',
                'question_order' => 2
            ],
            [
                'question' => 'What does the passage suggest is essential for creating a more sustainable world?',
                'option_a' => 'Only government action',
                'option_b' => 'Only technological solutions',
                'option_c' => 'Education and awareness about environmental issues',
                'option_d' => 'Only individual lifestyle changes',
                'correct_answer' => 'C',
                'explanation' => 'The passage explicitly states that education and awareness about environmental issues are essential for creating a more sustainable world.',
                'question_order' => 3
            ],
            [
                'question' => 'Which sustainable practice is mentioned in the passage?',
                'option_a' => 'Increased fossil fuel use',
                'option_b' => 'Renewable energy adoption',
                'option_c' => 'Deforestation',
                'option_d' => 'Increased waste production',
                'correct_answer' => 'B',
                'explanation' => 'The passage specifically mentions renewable energy adoption as one of the sustainable practices that can help preserve our planet.',
                'question_order' => 4
            ],
            [
                'question' => 'What is the tone of the passage regarding climate change?',
                'option_a' => 'Optimistic and dismissive',
                'option_b' => 'Urgent and concerned',
                'option_c' => 'Neutral and indifferent',
                'option_d' => 'Pessimistic and hopeless',
                'correct_answer' => 'B',
                'explanation' => 'The passage uses urgent language like "most pressing challenges" and "unprecedented" while also offering solutions, indicating concern with hope for action.',
                'question_order' => 5
            ],
            [
                'question' => 'According to the passage, what has led to global warming?',
                'option_a' => 'Increased solar activity',
                'option_b' => 'Higher concentration of greenhouse gases in the atmosphere',
                'option_c' => 'Natural climate cycles',
                'option_d' => 'Ocean current changes',
                'correct_answer' => 'B',
                'explanation' => 'The passage states that increased greenhouse gas concentrations have led to global warming.',
                'question_order' => 6
            ],
            [
                'question' => 'What does the passage imply about the Earth\'s climate history?',
                'option_a' => 'Climate has never changed before',
                'option_b' => 'Climate has changed throughout history, but current rate is unprecedented',
                'option_c' => 'Climate change is a recent phenomenon',
                'option_d' => 'Climate has always been stable',
                'correct_answer' => 'B',
                'explanation' => 'The passage states that the Earth\'s climate has been changing throughout history, but the current rate of change is unprecedented.',
                'question_order' => 7
            ],
            [
                'question' => 'Which of the following is mentioned as a way to help preserve the planet?',
                'option_a' => 'Forest conservation',
                'option_b' => 'Increased industrial activity',
                'option_c' => 'More fossil fuel extraction',
                'option_d' => 'Reduced environmental regulations',
                'correct_answer' => 'A',
                'explanation' => 'The passage specifically mentions forest conservation as one of the sustainable practices that can help preserve our planet.',
                'question_order' => 8
            ],
            [
                'question' => 'What does the passage suggest about waste reduction?',
                'option_a' => 'It is not important for environmental conservation',
                'option_b' => 'It is one of the sustainable practices that can help preserve the planet',
                'option_c' => 'It has no impact on climate change',
                'option_d' => 'It is only relevant for developed countries',
                'correct_answer' => 'B',
                'explanation' => 'The passage mentions waste reduction as one of the sustainable practices that can help preserve our planet for future generations.',
                'question_order' => 9
            ],
            [
                'question' => 'What is the main purpose of the passage?',
                'option_a' => 'To dismiss climate change concerns',
                'option_b' => 'To explain climate change causes, effects, and solutions',
                'option_c' => 'To promote fossil fuel use',
                'option_d' => 'To criticize environmental efforts',
                'correct_answer' => 'B',
                'explanation' => 'The passage explains the causes of climate change (human activities), its effects (global warming, rising sea levels, extreme weather), and potential solutions (sustainable practices, education).',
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

    private function createGrade12PostTest($teacher)
    {
        $library = Library::create([
            'title' => 'Digital Technology and Society - Post Test',
            'description' => 'An advanced reading assessment about the impact of digital technology on modern society, privacy concerns, and digital literacy for Grade 12 students.',
            'file_path' => 'library/post_test_digital_technology_grade12.pdf',
            'file_name' => 'post_test_digital_technology_grade12.pdf',
            'file_size' => 1200000, // 1.2MB
            'file_type' => 'application/pdf',
            'category' => 'comprehension',
            'test_type' => 'post-test',
            'grade_level' => '12',
            'uploaded_by' => $teacher->id,
            'is_active' => true,
            'reading_passage' => 'The digital revolution has fundamentally transformed how we communicate, work, and live. Social media platforms have connected billions of people worldwide, enabling instant communication and information sharing. However, this connectivity comes with significant challenges. Privacy concerns have escalated as personal data is collected, analyzed, and sometimes misused by corporations and governments. The spread of misinformation and fake news has become a critical issue, affecting public opinion and democratic processes. Digital literacy has become essential for navigating this complex landscape. Individuals must learn to critically evaluate online information, protect their privacy, and use technology responsibly. As artificial intelligence and automation continue to advance, society must address questions about job displacement, ethical AI use, and the digital divide that affects access to technology across different socioeconomic groups.',
        ]);

        // Create questions for Grade 12 Post-test
        $questions = [
            [
                'question' => 'What is the main theme of this passage?',
                'option_a' => 'The benefits of social media',
                'option_b' => 'The transformation of society by digital technology and its challenges',
                'option_c' => 'The history of the internet',
                'option_d' => 'The future of artificial intelligence',
                'correct_answer' => 'B',
                'explanation' => 'The passage discusses how digital technology has transformed society while also addressing the challenges that come with this transformation.',
                'question_order' => 1
            ],
            [
                'question' => 'Which of the following is mentioned as a challenge of digital connectivity?',
                'option_a' => 'Increased communication speed',
                'option_b' => 'Privacy concerns and data misuse',
                'option_c' => 'Better access to information',
                'option_d' => 'Improved social connections',
                'correct_answer' => 'B',
                'explanation' => 'The passage specifically mentions privacy concerns and the misuse of personal data as significant challenges.',
                'question_order' => 2
            ],
            [
                'question' => 'What does the passage suggest about digital literacy?',
                'option_a' => 'It is optional for most people',
                'option_b' => 'It is only important for young people',
                'option_c' => 'It has become essential for navigating the digital landscape',
                'option_d' => 'It is only relevant for technology professionals',
                'correct_answer' => 'C',
                'explanation' => 'The passage explicitly states that digital literacy has become essential for navigating the complex digital landscape.',
                'question_order' => 3
            ],
            [
                'question' => 'Which issue is mentioned as affecting democratic processes?',
                'option_a' => 'Increased voter participation',
                'option_b' => 'The spread of misinformation and fake news',
                'option_c' => 'Better political transparency',
                'option_d' => 'Improved government efficiency',
                'correct_answer' => 'B',
                'explanation' => 'The passage specifically mentions that the spread of misinformation and fake news has become a critical issue affecting public opinion and democratic processes.',
                'question_order' => 4
            ],
            [
                'question' => 'What does the passage suggest society must address regarding AI and automation?',
                'option_a' => 'Only the benefits of these technologies',
                'option_b' => 'Questions about job displacement, ethical AI use, and the digital divide',
                'option_c' => 'Only technical implementation details',
                'option_d' => 'Only the cost of these technologies',
                'correct_answer' => 'B',
                'explanation' => 'The passage specifically mentions that society must address questions about job displacement, ethical AI use, and the digital divide.',
                'question_order' => 5
            ],
            [
                'question' => 'How has the digital revolution affected communication according to the passage?',
                'option_a' => 'It has made communication slower',
                'option_b' => 'It has fundamentally transformed how we communicate',
                'option_c' => 'It has had no impact on communication',
                'option_d' => 'It has made communication more difficult',
                'correct_answer' => 'B',
                'explanation' => 'The passage states that the digital revolution has fundamentally transformed how we communicate, work, and live.',
                'question_order' => 6
            ],
            [
                'question' => 'What does the passage say about social media platforms?',
                'option_a' => 'They have connected billions of people worldwide',
                'option_b' => 'They have reduced global connectivity',
                'option_c' => 'They are only used by young people',
                'option_d' => 'They have no impact on society',
                'correct_answer' => 'A',
                'explanation' => 'The passage specifically mentions that social media platforms have connected billions of people worldwide.',
                'question_order' => 7
            ],
            [
                'question' => 'What must individuals learn to do in the digital landscape?',
                'option_a' => 'Only use social media',
                'option_b' => 'Critically evaluate online information, protect their privacy, and use technology responsibly',
                'option_c' => 'Avoid all digital technology',
                'option_d' => 'Only focus on entertainment',
                'correct_answer' => 'B',
                'explanation' => 'The passage states that individuals must learn to critically evaluate online information, protect their privacy, and use technology responsibly.',
                'question_order' => 8
            ],
            [
                'question' => 'What does the passage suggest about the digital divide?',
                'option_a' => 'It only affects developed countries',
                'option_b' => 'It affects access to technology across different socioeconomic groups',
                'option_c' => 'It is not a real issue',
                'option_d' => 'It only affects older people',
                'correct_answer' => 'B',
                'explanation' => 'The passage mentions that society must address the digital divide that affects access to technology across different socioeconomic groups.',
                'question_order' => 9
            ],
            [
                'question' => 'What is the overall tone of the passage regarding digital technology?',
                'option_a' => 'Completely negative and critical',
                'option_b' => 'Balanced, acknowledging both benefits and challenges',
                'option_c' => 'Overly optimistic without concerns',
                'option_d' => 'Indifferent and neutral',
                'correct_answer' => 'B',
                'explanation' => 'The passage acknowledges the transformative benefits of digital technology while also addressing the significant challenges it presents, showing a balanced perspective.',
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
