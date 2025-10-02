<?php

namespace Database\Seeders\QuestionData;

use App\Models\ReadingAssessmentQuestion;

class Grade11PreTestQuestions
{
    public static function createQuestions($library)
    {
        $questions = [
            [
                'question' => 'What is the primary cause of current climate change according to the passage?',
                'option_a' => 'Natural climate variations',
                'option_b' => 'Increased concentration of greenhouse gases',
                'option_c' => 'Solar radiation changes',
                'option_d' => 'Ocean current shifts',
                'correct_answer' => 'B',
                'explanation' => 'The passage clearly states that the primary cause is the increased concentration of greenhouse gases, particularly carbon dioxide from human activities.'
            ],
            [
                'question' => 'Which of the following is NOT mentioned as a consequence of climate change?',
                'option_a' => 'Rising sea levels',
                'option_b' => 'Loss of biodiversity',
                'option_c' => 'Increased volcanic activity',
                'option_d' => 'Threats to food security',
                'correct_answer' => 'C',
                'explanation' => 'Volcanic activity is not mentioned as a consequence of climate change in the passage.'
            ],
            [
                'question' => 'What does the passage suggest about renewable energy sources?',
                'option_a' => 'They are too expensive to implement',
                'option_b' => 'They are becoming more affordable and efficient',
                'option_c' => 'They are not effective solutions',
                'option_d' => 'They require government subsidies only',
                'correct_answer' => 'B',
                'explanation' => 'The passage states that renewable energy sources like solar and wind power are becoming more affordable and efficient.'
            ],
            [
                'question' => 'According to the passage, what role does international cooperation play?',
                'option_a' => 'It has failed to address climate change',
                'option_b' => 'It shows nations can work together through agreements like the Paris Climate Accord',
                'option_c' => 'It is unnecessary for solving climate issues',
                'option_d' => 'It only involves developed countries',
                'correct_answer' => 'B',
                'explanation' => 'The passage mentions that international cooperation through agreements like the Paris Climate Accord shows nations can work together.'
            ],
            [
                'question' => 'What individual actions are mentioned as contributing to climate solutions?',
                'option_a' => 'Only using electric vehicles',
                'option_b' => 'Reducing energy consumption, using public transportation, and supporting sustainable practices',
                'option_c' => 'Only planting trees',
                'option_d' => 'Only recycling',
                'correct_answer' => 'B',
                'explanation' => 'The passage specifically mentions reducing energy consumption, using public transportation, and supporting sustainable practices as individual actions.'
            ],
            [
                'question' => 'What is described as "crucial in building a sustainable future"?',
                'option_a' => 'Government regulations only',
                'option_b' => 'Technology development',
                'option_c' => 'Education and awareness',
                'option_d' => 'Economic growth',
                'correct_answer' => 'C',
                'explanation' => 'The passage states that education and awareness are crucial in building a sustainable future for generations to come.'
            ],
            [
                'question' => 'How does the passage characterize the rate of current climate change?',
                'option_a' => 'Slower than natural changes',
                'option_b' => 'At an unprecedented rate due to human activities',
                'option_c' => 'Similar to historical patterns',
                'option_d' => 'Completely natural',
                'correct_answer' => 'B',
                'explanation' => 'The passage states that human activities have accelerated climate changes at an unprecedented rate.'
            ],
            [
                'question' => 'What type of gases are primarily responsible for trapping heat?',
                'option_a' => 'Oxygen and nitrogen',
                'option_b' => 'Greenhouse gases, particularly carbon dioxide',
                'option_c' => 'Water vapor only',
                'option_d' => 'Methane only',
                'correct_answer' => 'B',
                'explanation' => 'The passage specifically mentions greenhouse gases, particularly carbon dioxide, as trapping heat from the sun.'
            ],
            [
                'question' => 'Which human activity is NOT mentioned as contributing to carbon dioxide emissions?',
                'option_a' => 'Burning fossil fuels',
                'option_b' => 'Deforestation',
                'option_c' => 'Industrial processes',
                'option_d' => 'Agriculture',
                'correct_answer' => 'D',
                'explanation' => 'Agriculture is not mentioned in the passage as a source of carbon dioxide emissions.'
            ],
            [
                'question' => 'What is the overall tone of the passage regarding climate change?',
                'option_a' => 'Pessimistic and hopeless',
                'option_b' => 'Optimistic with hope for solutions',
                'option_c' => 'Neutral and factual only',
                'option_d' => 'Critical of all human activities',
                'correct_answer' => 'B',
                'explanation' => 'The passage acknowledges the challenges but ends with hope, mentioning solutions and the importance of education and awareness.'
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
