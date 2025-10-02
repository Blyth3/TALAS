<?php

namespace Database\Seeders\QuestionData;

use App\Models\ReadingAssessmentQuestion;

class Grade12PostTestQuestions
{
    public static function createQuestions($library)
    {
        $questions = [
            [
                'question' => 'How many Sustainable Development Goals are there?',
                'option_a' => '15',
                'option_b' => '17',
                'option_c' => '20',
                'option_d' => '25',
                'correct_answer' => 'B',
                'explanation' => 'The passage clearly states that there are 17 interconnected goals.'
            ],
            [
                'question' => 'What year is the target for achieving the SDGs?',
                'option_a' => '2025',
                'option_b' => '2030',
                'option_c' => '2035',
                'option_d' => '2040',
                'correct_answer' => 'B',
                'explanation' => 'The passage states that the SDGs aim to achieve their goals by 2030.'
            ],
            [
                'question' => 'What does Goal 1 aim to achieve?',
                'option_a' => 'Zero hunger',
                'option_b' => 'End poverty in all its forms everywhere',
                'option_c' => 'Quality education',
                'option_d' => 'Clean water and sanitation',
                'correct_answer' => 'B',
                'explanation' => 'The passage states that Goal 1 aims to end poverty in all its forms everywhere.'
            ],
            [
                'question' => 'What do Goals 13-15 focus on?',
                'option_a' => 'Economic growth',
                'option_b' => 'Environmental challenges',
                'option_c' => 'Social issues',
                'option_d' => 'Technology development',
                'correct_answer' => 'B',
                'explanation' => 'The passage states that Goals 13-15 tackle environmental challenges like climate action, life below water, and life on land.'
            ],
            [
                'question' => 'What do Goals 16-17 emphasize?',
                'option_a' => 'Economic development',
                'option_b' => 'Peace, justice, and partnerships',
                'option_c' => 'Environmental protection',
                'option_d' => 'Social equality',
                'correct_answer' => 'B',
                'explanation' => 'The passage states that Goals 16-17 emphasize peace, justice, and partnerships for achieving the goals.'
            ],
            [
                'question' => 'What does the passage say about progress on the SDGs?',
                'option_a' => 'Progress has been uniform across all countries',
                'option_b' => 'Progress has been uneven, with some countries advancing while others struggle',
                'option_c' => 'No progress has been made anywhere',
                'option_d' => 'All countries have achieved the same level of progress',
                'correct_answer' => 'B',
                'explanation' => 'The passage states that progress has been uneven, with some countries making significant advances while others struggle with basic implementation.'
            ],
            [
                'question' => 'How has the COVID-19 pandemic affected SDG implementation?',
                'option_a' => 'It has made implementation easier',
                'option_b' => 'It has further complicated efforts',
                'option_c' => 'It has had no impact',
                'option_d' => 'It has accelerated progress',
                'correct_answer' => 'B',
                'explanation' => 'The passage states that the COVID-19 pandemic has further complicated efforts to implement the SDGs.'
            ],
            [
                'question' => 'What does the passage say about the nature of global challenges?',
                'option_a' => 'They are independent of each other',
                'option_b' => 'They are interconnected',
                'option_c' => 'They are easy to solve',
                'option_d' => 'They are only economic',
                'correct_answer' => 'B',
                'explanation' => 'The passage states that the pandemic highlighted the interconnected nature of global challenges.'
            ],
            [
                'question' => 'What type of development strategies are needed according to the passage?',
                'option_a' => 'Only economic strategies',
                'option_b' => 'Resilient, inclusive development strategies',
                'option_c' => 'Only environmental strategies',
                'option_d' => 'Only technological strategies',
                'correct_answer' => 'B',
                'explanation' => 'The passage states that there is a need for resilient, inclusive development strategies.'
            ],
            [
                'question' => 'What does the passage say about implementing the SDGs?',
                'option_a' => 'Only governments need to be involved',
                'option_b' => 'It requires cooperation between governments, businesses, civil society, and individuals',
                'option_c' => 'Only businesses need to be involved',
                'option_d' => 'Only individuals need to take action',
                'correct_answer' => 'B',
                'explanation' => 'The passage states that implementing the SDGs requires unprecedented cooperation between governments, businesses, civil society, and individuals.'
            ]
        ];

        foreach ($questions as $index => $questionData) {
            ReadingAssessmentQuestion::create([
                'library_id' => $library->id,
                'question' => $questionData['question'],
                'option_a' => $questionData['option_a'],
                'option_b' => $questionData['option_b'],
                'option_c' => $questionData['option_c'],
                'option_d' => $questionData['option_d'],
                'correct_answer' => $questionData['correct_answer'],
                'explanation' => $questionData['explanation'],
                'question_order' => $index + 1,
            ]);
        }
    }
}
