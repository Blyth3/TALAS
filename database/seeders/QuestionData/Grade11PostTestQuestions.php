<?php

namespace Database\Seeders\QuestionData;

use App\Models\ReadingAssessmentQuestion;

class Grade11PostTestQuestions
{
    public static function createQuestions($library)
    {
        $questions = [
            [
                'question' => 'What is the primary benefit of AI in education according to the passage?',
                'option_a' => 'Replacing human teachers',
                'option_b' => 'Personalizing learning experiences',
                'option_c' => 'Reducing educational costs',
                'option_d' => 'Eliminating homework',
                'correct_answer' => 'B',
                'explanation' => 'The passage states that AI offers unprecedented opportunities to personalize learning experiences.'
            ],
            [
                'question' => 'Which concern is mentioned regarding AI in education?',
                'option_a' => 'AI is too expensive',
                'option_b' => 'Privacy concerns from data collection',
                'option_c' => 'AI is too slow',
                'option_d' => 'AI requires too much training',
                'correct_answer' => 'B',
                'explanation' => 'The passage mentions privacy concerns arising from the collection and analysis of student data.'
            ],
            [
                'question' => 'What fear is expressed about AI replacing human teachers?',
                'option_a' => 'Increased costs',
                'option_b' => 'Reduced personal connection in learning',
                'option_c' => 'Technical difficulties',
                'option_d' => 'Lack of creativity',
                'correct_answer' => 'B',
                'explanation' => 'The passage mentions fears that AI might replace human teachers, reducing the personal connection crucial for effective learning.'
            ],
            [
                'question' => 'What does the "digital divide" refer to in the passage?',
                'option_a' => 'Different types of computers',
                'option_b' => 'Unequal access to AI-powered educational tools',
                'option_c' => 'Different software programs',
                'option_d' => 'Various internet speeds',
                'correct_answer' => 'B',
                'explanation' => 'The passage states that the digital divide means not all students have equal access to AI-powered educational tools.'
            ],
            [
                'question' => 'How can AI help teachers according to the passage?',
                'option_a' => 'By doing all the teaching',
                'option_b' => 'By focusing on higher-order thinking skills while AI handles routine tasks',
                'option_c' => 'By reducing class sizes',
                'option_d' => 'By eliminating the need for lesson plans',
                'correct_answer' => 'B',
                'explanation' => 'The passage states that AI can help teachers focus on higher-order thinking skills while AI handles routine tasks like grading.'
            ],
            [
                'question' => 'What is the key to implementing AI in education?',
                'option_a' => 'Replacing all human instruction',
                'option_b' => 'Using AI as a tool that enhances rather than replaces human instruction',
                'option_c' => 'Training all teachers in programming',
                'option_d' => 'Purchasing the most expensive AI systems',
                'correct_answer' => 'B',
                'explanation' => 'The passage states that the key is to implement AI as a tool that enhances rather than replaces human instruction.'
            ],
            [
                'question' => 'What can AI-powered systems analyze according to the passage?',
                'option_a' => 'Only test scores',
                'option_b' => 'Individual student performance and identify learning gaps',
                'option_c' => 'Only attendance records',
                'option_d' => 'Only homework completion',
                'correct_answer' => 'B',
                'explanation' => 'The passage states that AI-powered systems can analyze individual student performance and identify learning gaps.'
            ],
            [
                'question' => 'What type of feedback can intelligent tutoring systems provide?',
                'option_a' => 'Delayed feedback only',
                'option_b' => 'Immediate feedback',
                'option_c' => 'Written feedback only',
                'option_d' => 'Group feedback only',
                'correct_answer' => 'B',
                'explanation' => 'The passage mentions that intelligent tutoring systems can offer immediate feedback.'
            ],
            [
                'question' => 'What can machine learning algorithms help educators identify?',
                'option_a' => 'The best students only',
                'option_b' => 'Students who may need additional support',
                'option_c' => 'Students who should skip grades',
                'option_d' => 'Students who should be expelled',
                'correct_answer' => 'B',
                'explanation' => 'The passage states that machine learning algorithms help educators identify students who may need additional support.'
            ],
            [
                'question' => 'What is the irreplaceable role of educators according to the passage?',
                'option_a' => 'Grading papers',
                'option_b' => 'Shaping young minds',
                'option_c' => 'Managing classrooms',
                'option_d' => 'Creating lesson plans',
                'correct_answer' => 'B',
                'explanation' => 'The passage concludes by stating that technology should serve to support the irreplaceable role of educators in shaping young minds.'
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
