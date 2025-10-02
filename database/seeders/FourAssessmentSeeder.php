<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Library;
use App\Models\ReadingAssessmentQuestion;
use App\Models\User;

class FourAssessmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->command->info('Creating 4 assessment materials (Pre-Test and Post-Test for Grade 11 and 12)...');

        // Delete all existing libraries and assessments (handle foreign key constraints)
        \App\Models\ReadingAssessment::query()->delete();
        \App\Models\ReadingAssessmentQuestion::query()->delete();
        \App\Models\Library::query()->delete();
        $this->command->info('Deleted all existing assessment data');

        // Get a teacher to assign as uploader
        $teacher = User::where('role', 'teacher')->first();
        
        if (!$teacher) {
            $this->command->warn('No teacher found. Please create a teacher first.');
            return;
        }

        // Create Grade 11 Pre-Test
        $this->createGrade11PreTest($teacher);
        
        // Create Grade 11 Post-Test
        $this->createGrade11PostTest($teacher);
        
        // Create Grade 12 Pre-Test
        $this->createGrade12PreTest($teacher);
        
        // Create Grade 12 Post-Test
        $this->createGrade12PostTest($teacher);

        $this->command->info('4 assessment materials created successfully!');
    }

    private function createGrade11PreTest($teacher)
    {
        $library = Library::create([
            'title' => 'Basic Reading Comprehension - Grade 11 Pre-Test',
            'description' => 'Initial reading comprehension assessment for Grade 11 students covering fundamental reading skills.',
            'file_path' => 'library/grade11_pre_test_basic_reading.pdf',
            'file_name' => 'grade11_pre_test_basic_reading.pdf',
            'file_size' => 1024000,
            'file_type' => 'application/pdf',
            'category' => 'comprehension',
            'test_type' => 'pre-test',
            'grade_level' => '11',
            'uploaded_by' => $teacher->id,
            'is_active' => true,
            'reading_passage' => 'Reading is a fundamental skill that opens doors to knowledge and understanding. When we read, we engage with written text to extract meaning, analyze information, and make connections between ideas. Effective reading involves several key components: vocabulary knowledge, comprehension skills, and critical thinking abilities. Vocabulary refers to the words we know and understand, which helps us grasp the meaning of texts. Comprehension involves understanding what we read, including identifying main ideas, supporting details, and drawing conclusions. Critical thinking allows us to evaluate information, question assumptions, and form our own opinions based on evidence. Good readers use various strategies such as previewing text, asking questions, making predictions, and summarizing information. These skills are essential for academic success and lifelong learning. Reading regularly helps improve these abilities and expands our knowledge of the world around us.',
        ]);

        $this->createQuestions($library, [
            [
                'question' => 'What is the main topic of this passage?',
                'option_a' => 'Writing skills',
                'option_b' => 'Reading skills and their importance',
                'option_c' => 'Mathematics',
                'option_d' => 'Science experiments',
                'correct_answer' => 'B',
                'explanation' => 'The passage focuses on reading skills and their importance for learning and understanding.',
                'question_order' => 1
            ],
            [
                'question' => 'What does vocabulary knowledge help us do?',
                'option_a' => 'Write better essays',
                'option_b' => 'Grasp the meaning of texts',
                'option_c' => 'Speak faster',
                'option_d' => 'Remember dates',
                'correct_answer' => 'B',
                'explanation' => 'The passage states that vocabulary knowledge helps us grasp the meaning of texts.',
                'question_order' => 2
            ],
            [
                'question' => 'What does comprehension involve?',
                'option_a' => 'Only memorizing facts',
                'option_b' => 'Understanding what we read, including main ideas and details',
                'option_c' => 'Only reading quickly',
                'option_d' => 'Only spelling words',
                'correct_answer' => 'B',
                'explanation' => 'The passage states that comprehension involves understanding what we read, including identifying main ideas, supporting details, and drawing conclusions.',
                'question_order' => 3
            ],
            [
                'question' => 'What does critical thinking allow us to do?',
                'option_a' => 'Only memorize information',
                'option_b' => 'Evaluate information, question assumptions, and form opinions',
                'option_c' => 'Only read faster',
                'option_d' => 'Only write essays',
                'correct_answer' => 'B',
                'explanation' => 'The passage states that critical thinking allows us to evaluate information, question assumptions, and form our own opinions based on evidence.',
                'question_order' => 4
            ],
            [
                'question' => 'Which of the following is mentioned as a reading strategy?',
                'option_a' => 'Only highlighting text',
                'option_b' => 'Previewing text, asking questions, making predictions',
                'option_c' => 'Only reading silently',
                'option_d' => 'Only taking notes',
                'correct_answer' => 'B',
                'explanation' => 'The passage mentions previewing text, asking questions, making predictions, and summarizing as reading strategies.',
                'question_order' => 5
            ],
            [
                'question' => 'What are these reading skills essential for?',
                'option_a' => 'Only entertainment',
                'option_b' => 'Academic success and lifelong learning',
                'option_c' => 'Only passing tests',
                'option_d' => 'Only writing stories',
                'correct_answer' => 'B',
                'explanation' => 'The passage states that these skills are essential for academic success and lifelong learning.',
                'question_order' => 6
            ],
            [
                'question' => 'What does reading regularly help improve?',
                'option_a' => 'Only speed',
                'option_b' => 'Reading abilities and knowledge of the world',
                'option_c' => 'Only memory',
                'option_d' => 'Only handwriting',
                'correct_answer' => 'B',
                'explanation' => 'The passage states that reading regularly helps improve these abilities and expands our knowledge of the world around us.',
                'question_order' => 7
            ],
            [
                'question' => 'What is the tone of this passage?',
                'option_a' => 'Critical and negative',
                'option_b' => 'Informative and encouraging',
                'option_c' => 'Humorous and entertaining',
                'option_d' => 'Confusing and unclear',
                'correct_answer' => 'B',
                'explanation' => 'The passage provides information about reading skills in an encouraging and educational manner.',
                'question_order' => 8
            ],
            [
                'question' => 'What does the passage suggest about reading?',
                'option_a' => 'It is only for students',
                'option_b' => 'It is a fundamental skill that opens doors to knowledge',
                'option_c' => 'It is only for entertainment',
                'option_d' => 'It is not important',
                'correct_answer' => 'B',
                'explanation' => 'The passage begins by stating that reading is a fundamental skill that opens doors to knowledge and understanding.',
                'question_order' => 9
            ],
            [
                'question' => 'What is the main purpose of this passage?',
                'option_a' => 'To criticize reading',
                'option_b' => 'To explain the importance and components of reading skills',
                'option_c' => 'To tell a story',
                'option_d' => 'To give instructions',
                'correct_answer' => 'B',
                'explanation' => 'The passage explains what reading is, its components (vocabulary, comprehension, critical thinking), and its importance.',
                'question_order' => 10
            ]
        ]);
    }

    private function createGrade11PostTest($teacher)
    {
        $library = Library::create([
            'title' => 'Advanced Reading Analysis - Grade 11 Post-Test',
            'description' => 'Final reading comprehension assessment for Grade 11 students covering advanced reading analysis skills.',
            'file_path' => 'library/grade11_post_test_advanced_reading.pdf',
            'file_name' => 'grade11_post_test_advanced_reading.pdf',
            'file_size' => 1200000,
            'file_type' => 'application/pdf',
            'category' => 'comprehension',
            'test_type' => 'post-test',
            'grade_level' => '11',
            'uploaded_by' => $teacher->id,
            'is_active' => true,
            'reading_passage' => 'Advanced reading comprehension requires sophisticated analytical skills that go beyond basic understanding. When analyzing complex texts, readers must identify implicit meanings, evaluate arguments, and synthesize information from multiple sources. Literary analysis involves examining themes, character development, symbolism, and narrative techniques. Authors use various literary devices such as metaphors, similes, imagery, and foreshadowing to convey deeper meanings and create emotional impact. Understanding context is crucial for interpreting texts accurately, including historical background, cultural influences, and authorial intent. Critical readers question the reliability of sources, recognize bias, and distinguish between fact and opinion. They also consider alternative perspectives and evaluate the strength of evidence presented. Advanced comprehension skills enable readers to engage with challenging academic materials, participate in scholarly discussions, and develop well-reasoned arguments. These abilities are essential for success in higher education and professional environments where complex information must be processed and analyzed.',
        ]);

        $this->createQuestions($library, [
            [
                'question' => 'What does advanced reading comprehension require?',
                'option_a' => 'Only basic understanding',
                'option_b' => 'Sophisticated analytical skills beyond basic understanding',
                'option_c' => 'Only memorization',
                'option_d' => 'Only speed reading',
                'correct_answer' => 'B',
                'explanation' => 'The passage states that advanced reading comprehension requires sophisticated analytical skills that go beyond basic understanding.',
                'question_order' => 1
            ],
            [
                'question' => 'What must readers do when analyzing complex texts?',
                'option_a' => 'Only read quickly',
                'option_b' => 'Identify implicit meanings, evaluate arguments, and synthesize information',
                'option_c' => 'Only memorize facts',
                'option_d' => 'Only highlight text',
                'correct_answer' => 'B',
                'explanation' => 'The passage states that readers must identify implicit meanings, evaluate arguments, and synthesize information from multiple sources.',
                'question_order' => 2
            ],
            [
                'question' => 'What does literary analysis involve?',
                'option_a' => 'Only reading stories',
                'option_b' => 'Examining themes, character development, symbolism, and narrative techniques',
                'option_c' => 'Only writing essays',
                'option_d' => 'Only memorizing quotes',
                'correct_answer' => 'B',
                'explanation' => 'The passage states that literary analysis involves examining themes, character development, symbolism, and narrative techniques.',
                'question_order' => 3
            ],
            [
                'question' => 'What literary devices are mentioned in the passage?',
                'option_a' => 'Only punctuation',
                'option_b' => 'Metaphors, similes, imagery, and foreshadowing',
                'option_c' => 'Only grammar rules',
                'option_d' => 'Only spelling',
                'correct_answer' => 'B',
                'explanation' => 'The passage specifically mentions metaphors, similes, imagery, and foreshadowing as literary devices.',
                'question_order' => 4
            ],
            [
                'question' => 'What is crucial for interpreting texts accurately?',
                'option_a' => 'Only reading speed',
                'option_b' => 'Understanding context including historical background and cultural influences',
                'option_c' => 'Only vocabulary',
                'option_d' => 'Only grammar',
                'correct_answer' => 'B',
                'explanation' => 'The passage states that understanding context is crucial, including historical background, cultural influences, and authorial intent.',
                'question_order' => 5
            ],
            [
                'question' => 'What do critical readers do?',
                'option_a' => 'Only accept everything they read',
                'option_b' => 'Question reliability of sources, recognize bias, and distinguish fact from opinion',
                'option_c' => 'Only read fiction',
                'option_d' => 'Only memorize information',
                'correct_answer' => 'B',
                'explanation' => 'The passage states that critical readers question the reliability of sources, recognize bias, and distinguish between fact and opinion.',
                'question_order' => 6
            ],
            [
                'question' => 'What else do critical readers consider?',
                'option_a' => 'Only their own opinions',
                'option_b' => 'Alternative perspectives and evaluate the strength of evidence',
                'option_c' => 'Only the author\'s opinion',
                'option_d' => 'Only the main idea',
                'correct_answer' => 'B',
                'explanation' => 'The passage states that critical readers consider alternative perspectives and evaluate the strength of evidence presented.',
                'question_order' => 7
            ],
            [
                'question' => 'What do advanced comprehension skills enable readers to do?',
                'option_a' => 'Only read faster',
                'option_b' => 'Engage with challenging academic materials and participate in scholarly discussions',
                'option_c' => 'Only write essays',
                'option_d' => 'Only memorize facts',
                'correct_answer' => 'B',
                'explanation' => 'The passage states that advanced comprehension skills enable readers to engage with challenging academic materials and participate in scholarly discussions.',
                'question_order' => 8
            ],
            [
                'question' => 'Where are these abilities essential for success?',
                'option_a' => 'Only in school',
                'option_b' => 'In higher education and professional environments',
                'option_c' => 'Only in literature classes',
                'option_d' => 'Only in writing',
                'correct_answer' => 'B',
                'explanation' => 'The passage states that these abilities are essential for success in higher education and professional environments.',
                'question_order' => 9
            ],
            [
                'question' => 'What is the main difference between basic and advanced reading?',
                'option_a' => 'Advanced reading is faster',
                'option_b' => 'Advanced reading involves sophisticated analysis and critical thinking',
                'option_c' => 'Advanced reading is only for adults',
                'option_d' => 'Advanced reading is only for literature',
                'correct_answer' => 'B',
                'explanation' => 'The passage emphasizes that advanced reading goes beyond basic understanding to include sophisticated analytical skills and critical thinking.',
                'question_order' => 10
            ]
        ]);
    }

    private function createGrade12PreTest($teacher)
    {
        $library = Library::create([
            'title' => 'Academic Reading Fundamentals - Grade 12 Pre-Test',
            'description' => 'Initial academic reading assessment for Grade 12 students covering fundamental academic reading skills.',
            'file_path' => 'library/grade12_pre_test_academic_reading.pdf',
            'file_name' => 'grade12_pre_test_academic_reading.pdf',
            'file_size' => 1100000,
            'file_type' => 'application/pdf',
            'category' => 'comprehension',
            'test_type' => 'pre-test',
            'grade_level' => '12',
            'uploaded_by' => $teacher->id,
            'is_active' => true,
            'reading_passage' => 'Academic reading is a specialized form of reading that requires specific skills for success in educational and professional contexts. Unlike casual reading, academic reading demands active engagement with complex texts, careful analysis of arguments, and synthesis of information from multiple sources. Students must develop the ability to identify main arguments, evaluate evidence, and recognize different types of academic writing such as research papers, theoretical frameworks, and analytical essays. Effective academic readers use strategies like annotation, note-taking, and critical questioning to deepen their understanding. They must also distinguish between primary and secondary sources, understand citation systems, and recognize the importance of academic integrity. Time management is crucial when dealing with extensive reading assignments, requiring students to prioritize materials and allocate reading time effectively. Academic reading also involves understanding disciplinary conventions, recognizing specialized vocabulary, and adapting reading strategies to different subject areas. These skills are essential for college readiness and professional development in knowledge-based careers.',
        ]);

        $this->createQuestions($library, [
            [
                'question' => 'What is academic reading according to the passage?',
                'option_a' => 'Reading for entertainment',
                'option_b' => 'A specialized form of reading requiring specific skills for educational and professional contexts',
                'option_c' => 'Reading only fiction',
                'option_d' => 'Reading only textbooks',
                'correct_answer' => 'B',
                'explanation' => 'The passage defines academic reading as a specialized form of reading that requires specific skills for success in educational and professional contexts.',
                'question_order' => 1
            ],
            [
                'question' => 'How does academic reading differ from casual reading?',
                'option_a' => 'It is slower',
                'option_b' => 'It demands active engagement with complex texts and careful analysis',
                'option_c' => 'It is easier',
                'option_d' => 'It is shorter',
                'correct_answer' => 'B',
                'explanation' => 'The passage states that academic reading demands active engagement with complex texts, careful analysis of arguments, and synthesis of information.',
                'question_order' => 2
            ],
            [
                'question' => 'What must students develop the ability to do?',
                'option_a' => 'Only memorize facts',
                'option_b' => 'Identify main arguments, evaluate evidence, and recognize different types of academic writing',
                'option_c' => 'Only read quickly',
                'option_d' => 'Only take notes',
                'correct_answer' => 'B',
                'explanation' => 'The passage states that students must develop the ability to identify main arguments, evaluate evidence, and recognize different types of academic writing.',
                'question_order' => 3
            ],
            [
                'question' => 'What types of academic writing are mentioned?',
                'option_a' => 'Only essays',
                'option_b' => 'Research papers, theoretical frameworks, and analytical essays',
                'option_c' => 'Only textbooks',
                'option_d' => 'Only novels',
                'correct_answer' => 'B',
                'explanation' => 'The passage specifically mentions research papers, theoretical frameworks, and analytical essays as types of academic writing.',
                'question_order' => 4
            ],
            [
                'question' => 'What strategies do effective academic readers use?',
                'option_a' => 'Only highlighting',
                'option_b' => 'Annotation, note-taking, and critical questioning',
                'option_c' => 'Only speed reading',
                'option_d' => 'Only memorization',
                'correct_answer' => 'B',
                'explanation' => 'The passage states that effective academic readers use strategies like annotation, note-taking, and critical questioning.',
                'question_order' => 5
            ],
            [
                'question' => 'What must students distinguish between?',
                'option_a' => 'Only good and bad sources',
                'option_b' => 'Primary and secondary sources',
                'option_c' => 'Only long and short texts',
                'option_d' => 'Only easy and hard texts',
                'correct_answer' => 'B',
                'explanation' => 'The passage states that students must distinguish between primary and secondary sources.',
                'question_order' => 6
            ],
            [
                'question' => 'What is crucial when dealing with extensive reading assignments?',
                'option_a' => 'Only reading speed',
                'option_b' => 'Time management and prioritizing materials',
                'option_c' => 'Only memorization',
                'option_d' => 'Only highlighting',
                'correct_answer' => 'B',
                'explanation' => 'The passage states that time management is crucial, requiring students to prioritize materials and allocate reading time effectively.',
                'question_order' => 7
            ],
            [
                'question' => 'What does academic reading involve understanding?',
                'option_a' => 'Only vocabulary',
                'option_b' => 'Disciplinary conventions, specialized vocabulary, and adapting strategies',
                'option_c' => 'Only grammar',
                'option_d' => 'Only punctuation',
                'correct_answer' => 'B',
                'explanation' => 'The passage states that academic reading involves understanding disciplinary conventions, recognizing specialized vocabulary, and adapting reading strategies.',
                'question_order' => 8
            ],
            [
                'question' => 'What are these skills essential for?',
                'option_a' => 'Only passing tests',
                'option_b' => 'College readiness and professional development',
                'option_c' => 'Only entertainment',
                'option_d' => 'Only writing',
                'correct_answer' => 'B',
                'explanation' => 'The passage states that these skills are essential for college readiness and professional development in knowledge-based careers.',
                'question_order' => 9
            ],
            [
                'question' => 'What is the main purpose of this passage?',
                'option_a' => 'To criticize academic reading',
                'option_b' => 'To explain the nature and importance of academic reading skills',
                'option_c' => 'To tell a story',
                'option_d' => 'To give instructions',
                'correct_answer' => 'B',
                'explanation' => 'The passage explains what academic reading is, its requirements, strategies, and importance for educational and professional success.',
                'question_order' => 10
            ]
        ]);
    }

    private function createGrade12PostTest($teacher)
    {
        $library = Library::create([
            'title' => 'Research and Critical Analysis - Grade 12 Post-Test',
            'description' => 'Final academic reading assessment for Grade 12 students covering research and critical analysis skills.',
            'file_path' => 'library/grade12_post_test_research_analysis.pdf',
            'file_name' => 'grade12_post_test_research_analysis.pdf',
            'file_size' => 1300000,
            'file_type' => 'application/pdf',
            'category' => 'comprehension',
            'test_type' => 'post-test',
            'grade_level' => '12',
            'uploaded_by' => $teacher->id,
            'is_active' => true,
            'reading_passage' => 'Research and critical analysis represent the pinnacle of academic reading skills, requiring students to engage with scholarly literature, evaluate research methodologies, and synthesize complex information from diverse sources. Advanced research reading involves understanding peer-reviewed articles, recognizing research designs, and assessing the validity and reliability of studies. Students must learn to identify research questions, understand statistical analyses, and evaluate conclusions drawn from data. Critical analysis requires examining the strengths and limitations of arguments, recognizing logical fallacies, and considering alternative interpretations of evidence. Effective researchers develop skills in information literacy, including database searching, source evaluation, and proper citation practices. They must also understand the peer-review process, recognize the difference between correlation and causation, and evaluate the generalizability of research findings. Advanced readers engage in meta-analysis, comparing studies across different contexts and identifying patterns in the literature. These sophisticated skills prepare students for graduate-level research, professional analysis, and evidence-based decision making in their chosen fields.',
        ]);

        $this->createQuestions($library, [
            [
                'question' => 'What do research and critical analysis represent?',
                'option_a' => 'Basic reading skills',
                'option_b' => 'The pinnacle of academic reading skills',
                'option_c' => 'Only writing skills',
                'option_d' => 'Only memorization',
                'correct_answer' => 'B',
                'explanation' => 'The passage states that research and critical analysis represent the pinnacle of academic reading skills.',
                'question_order' => 1
            ],
            [
                'question' => 'What does advanced research reading involve?',
                'option_a' => 'Only reading textbooks',
                'option_b' => 'Understanding peer-reviewed articles, recognizing research designs, and assessing validity',
                'option_c' => 'Only memorizing facts',
                'option_d' => 'Only highlighting text',
                'correct_answer' => 'B',
                'explanation' => 'The passage states that advanced research reading involves understanding peer-reviewed articles, recognizing research designs, and assessing validity and reliability.',
                'question_order' => 2
            ],
            [
                'question' => 'What must students learn to identify?',
                'option_a' => 'Only main ideas',
                'option_b' => 'Research questions, understand statistical analyses, and evaluate conclusions',
                'option_c' => 'Only vocabulary',
                'option_d' => 'Only authors',
                'correct_answer' => 'B',
                'explanation' => 'The passage states that students must learn to identify research questions, understand statistical analyses, and evaluate conclusions drawn from data.',
                'question_order' => 3
            ],
            [
                'question' => 'What does critical analysis require?',
                'option_a' => 'Only accepting information',
                'option_b' => 'Examining strengths and limitations of arguments and recognizing logical fallacies',
                'option_c' => 'Only reading quickly',
                'option_d' => 'Only taking notes',
                'correct_answer' => 'B',
                'explanation' => 'The passage states that critical analysis requires examining strengths and limitations of arguments, recognizing logical fallacies, and considering alternative interpretations.',
                'question_order' => 4
            ],
            [
                'question' => 'What skills do effective researchers develop?',
                'option_a' => 'Only writing skills',
                'option_b' => 'Information literacy, database searching, source evaluation, and citation practices',
                'option_c' => 'Only reading speed',
                'option_d' => 'Only memorization',
                'correct_answer' => 'B',
                'explanation' => 'The passage states that effective researchers develop skills in information literacy, including database searching, source evaluation, and proper citation practices.',
                'question_order' => 5
            ],
            [
                'question' => 'What must researchers understand about the peer-review process?',
                'option_a' => 'Only that it exists',
                'option_b' => 'The peer-review process and the difference between correlation and causation',
                'option_c' => 'Only how to write papers',
                'option_d' => 'Only how to read papers',
                'correct_answer' => 'B',
                'explanation' => 'The passage states that researchers must understand the peer-review process and recognize the difference between correlation and causation.',
                'question_order' => 6
            ],
            [
                'question' => 'What must researchers evaluate about research findings?',
                'option_a' => 'Only their length',
                'option_b' => 'The generalizability of research findings',
                'option_c' => 'Only their cost',
                'option_d' => 'Only their popularity',
                'correct_answer' => 'B',
                'explanation' => 'The passage states that researchers must evaluate the generalizability of research findings.',
                'question_order' => 7
            ],
            [
                'question' => 'What do advanced readers engage in?',
                'option_a' => 'Only reading individual studies',
                'option_b' => 'Meta-analysis, comparing studies across contexts and identifying patterns',
                'option_c' => 'Only memorizing results',
                'option_d' => 'Only highlighting text',
                'correct_answer' => 'B',
                'explanation' => 'The passage states that advanced readers engage in meta-analysis, comparing studies across different contexts and identifying patterns in the literature.',
                'question_order' => 8
            ],
            [
                'question' => 'What do these sophisticated skills prepare students for?',
                'option_a' => 'Only undergraduate studies',
                'option_b' => 'Graduate-level research, professional analysis, and evidence-based decision making',
                'option_c' => 'Only passing tests',
                'option_d' => 'Only writing essays',
                'correct_answer' => 'B',
                'explanation' => 'The passage states that these sophisticated skills prepare students for graduate-level research, professional analysis, and evidence-based decision making.',
                'question_order' => 9
            ],
            [
                'question' => 'What is the main difference between basic and advanced research reading?',
                'option_a' => 'Advanced reading is faster',
                'option_b' => 'Advanced reading involves sophisticated analysis, evaluation, and synthesis of research',
                'option_c' => 'Advanced reading is only for graduate students',
                'option_d' => 'Advanced reading is only for scientists',
                'correct_answer' => 'B',
                'explanation' => 'The passage emphasizes that advanced research reading involves sophisticated skills in analysis, evaluation, and synthesis of complex research information.',
                'question_order' => 10
            ]
        ]);
    }

    private function createQuestions($library, $questions)
    {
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
