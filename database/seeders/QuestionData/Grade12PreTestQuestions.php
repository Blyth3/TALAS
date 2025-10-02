<?php

namespace Database\Seeders\QuestionData;

use App\Models\ReadingAssessmentQuestion;

class Grade12PreTestQuestions
{
    public static function createQuestions($library)
    {
        $questions = [
            [
                'question' => 'What are the three primary economic models mentioned in the passage?',
                'option_a' => 'Democracy, monarchy, and republic',
                'option_b' => 'Capitalism, socialism, and mixed economies',
                'option_c' => 'Agriculture, industry, and service',
                'option_d' => 'Local, national, and international',
                'correct_answer' => 'B',
                'explanation' => 'The passage clearly states that capitalism, socialism, and mixed economies represent the primary economic models.'
            ],
            [
                'question' => 'What does capitalism emphasize according to the passage?',
                'option_a' => 'Government control of all resources',
                'option_b' => 'Private ownership, free markets, and individual profit motives',
                'option_c' => 'Equal distribution of wealth',
                'option_d' => 'Collective decision making',
                'correct_answer' => 'B',
                'explanation' => 'The passage states that capitalism emphasizes private ownership, free markets, and individual profit motives.'
            ],
            [
                'question' => 'What is the focus of socialism according to the passage?',
                'option_a' => 'Individual competition',
                'option_b' => 'Collective ownership and equitable distribution of resources',
                'option_c' => 'Free market principles',
                'option_d' => 'Private property rights',
                'correct_answer' => 'B',
                'explanation' => 'The passage states that socialism focuses on collective ownership and equitable distribution of resources.'
            ],
            [
                'question' => 'What has globalization accelerated according to the passage?',
                'option_a' => 'Local trade only',
                'option_b' => 'The integration of economic systems',
                'option_c' => 'Government regulations',
                'option_d' => 'Cultural isolation',
                'correct_answer' => 'B',
                'explanation' => 'The passage states that globalization has accelerated the integration of economic systems.'
            ],
            [
                'question' => 'What challenges has globalization created?',
                'option_a' => 'Only economic inequality',
                'option_b' => 'Economic inequality, environmental degradation, and cultural homogenization',
                'option_c' => 'Only environmental issues',
                'option_d' => 'Only cultural problems',
                'correct_answer' => 'B',
                'explanation' => 'The passage mentions that globalization has created challenges such as economic inequality, environmental degradation, and cultural homogenization.'
            ],
            [
                'question' => 'What influence have multinational corporations gained?',
                'option_a' => 'Only over local businesses',
                'option_b' => 'Significant influence over national policies',
                'option_c' => 'Only over their employees',
                'option_d' => 'Only over consumers',
                'correct_answer' => 'B',
                'explanation' => 'The passage states that multinational corporations have gained significant influence over national policies.'
            ],
            [
                'question' => 'What has technological change disrupted?',
                'option_a' => 'Only communication',
                'option_b' => 'Traditional industries and job markets',
                'option_c' => 'Only transportation',
                'option_d' => 'Only entertainment',
                'correct_answer' => 'B',
                'explanation' => 'The passage states that rapid technological change has disrupted traditional industries and job markets.'
            ],
            [
                'question' => 'What does the passage say workers need to do due to technological change?',
                'option_a' => 'Work longer hours',
                'option_b' => 'Continuously adapt their skills',
                'option_c' => 'Change jobs frequently',
                'option_d' => 'Accept lower wages',
                'correct_answer' => 'B',
                'explanation' => 'The passage states that technological change requires workers to continuously adapt their skills.'
            ],
            [
                'question' => 'What does a mixed economy combine?',
                'option_a' => 'Only capitalism',
                'option_b' => 'Elements of both capitalism and socialism',
                'option_c' => 'Only socialism',
                'option_d' => 'Only government control',
                'correct_answer' => 'B',
                'explanation' => 'The passage states that mixed economies combine elements of both capitalism and socialism systems.'
            ],
            [
                'question' => 'Why is understanding economic systems important for students?',
                'option_a' => 'To become economists only',
                'option_b' => 'To prepare for an increasingly interconnected world economy',
                'option_c' => 'To avoid working',
                'option_d' => 'To start their own businesses only',
                'correct_answer' => 'B',
                'explanation' => 'The passage concludes that understanding these economic systems is crucial for students preparing to enter an increasingly interconnected world economy.'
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
