<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Library;
use App\Models\ReadingAssessmentQuestion;
use App\Models\User;

class ReadingMaterialsSeeder extends Seeder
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

        $this->command->info('Creating reading materials for Grade 11 and 12...');

        // Grade 11 Pre-test
        $this->createGrade11PreTest($teacher);
        
        // Grade 11 Post-test
        $this->createGrade11PostTest($teacher);
        
        // Grade 12 Pre-test
        $this->createGrade12PreTest($teacher);
        
        // Grade 12 Post-test
        $this->createGrade12PostTest($teacher);

        $this->command->info('Reading materials created successfully!');
    }

    private function createGrade11PreTest($teacher)
    {
        $library = Library::create([
            'title' => 'Grade 11 Pre-Test: Climate Change and Its Impact',
            'description' => 'A comprehensive reading assessment about climate change, its causes, effects, and potential solutions. This pre-test evaluates students\' baseline reading comprehension skills.',
            'file_path' => 'reading-materials/grade-11-pretest-climate-change.pdf',
            'file_name' => 'grade-11-pretest-climate-change.pdf',
            'file_size' => 245760,
            'file_type' => 'application/pdf',
            'category' => 'Science',
            'grade_level' => 11,
            'test_type' => 'pre-test',
            'uploaded_by' => $teacher->id,
            'is_active' => true,
            'reading_passage' => 'Climate change represents one of the most pressing challenges of our time. The Earth\'s climate has always changed naturally, but human activities have accelerated these changes at an unprecedented rate. The primary cause of current climate change is the increased concentration of greenhouse gases in the atmosphere, particularly carbon dioxide from burning fossil fuels, deforestation, and industrial processes. These gases trap heat from the sun, causing global temperatures to rise. The consequences of climate change are far-reaching and include rising sea levels, more frequent and severe weather events, loss of biodiversity, and threats to food security. However, there is hope. Renewable energy sources like solar and wind power are becoming more affordable and efficient. International cooperation through agreements like the Paris Climate Accord shows that nations can work together to address this global challenge. Individual actions, such as reducing energy consumption, using public transportation, and supporting sustainable practices, also contribute to the solution. Education and awareness are crucial in building a sustainable future for generations to come.'
        ]);

        $this->createQuestionsForGrade11PreTest($library);
    }

    private function createGrade11PostTest($teacher)
    {
        $library = Library::create([
            'title' => 'Grade 11 Post-Test: Artificial Intelligence in Education',
            'description' => 'An advanced reading assessment about the role of artificial intelligence in modern education, exploring both opportunities and challenges.',
            'file_path' => 'reading-materials/grade-11-posttest-ai-education.pdf',
            'file_name' => 'grade-11-posttest-ai-education.pdf',
            'file_size' => 312000,
            'file_type' => 'application/pdf',
            'category' => 'Technology',
            'grade_level' => 11,
            'test_type' => 'post-test',
            'uploaded_by' => $teacher->id,
            'is_active' => true,
            'reading_passage' => 'Artificial Intelligence (AI) is revolutionizing the field of education, offering unprecedented opportunities to personalize learning experiences and improve educational outcomes. AI-powered systems can analyze individual student performance, identify learning gaps, and provide customized content that adapts to each learner\'s pace and style. Intelligent tutoring systems can offer immediate feedback, while machine learning algorithms help educators identify students who may need additional support. However, the integration of AI in education also presents significant challenges. Privacy concerns arise from the collection and analysis of student data. There are fears that AI might replace human teachers, reducing the personal connection that is crucial for effective learning. Additionally, the digital divide means that not all students have equal access to AI-powered educational tools, potentially widening educational inequalities. Despite these challenges, the potential benefits of AI in education are substantial. It can help teachers focus on higher-order thinking skills while AI handles routine tasks like grading and progress tracking. The key is to implement AI as a tool that enhances rather than replaces human instruction, ensuring that technology serves to support and amplify the irreplaceable role of educators in shaping young minds.'
        ]);

        $this->createQuestionsForGrade11PostTest($library);
    }

    private function createGrade12PreTest($teacher)
    {
        $library = Library::create([
            'title' => 'Grade 12 Pre-Test: Global Economic Systems',
            'description' => 'A comprehensive reading assessment about different economic systems, globalization, and their impact on societies worldwide.',
            'file_path' => 'reading-materials/grade-12-pretest-economic-systems.pdf',
            'file_name' => 'grade-12-pretest-economic-systems.pdf',
            'file_size' => 289000,
            'file_type' => 'application/pdf',
            'category' => 'Economics',
            'grade_level' => 12,
            'test_type' => 'pre-test',
            'uploaded_by' => $teacher->id,
            'is_active' => true,
            'reading_passage' => 'The global economy operates through various interconnected systems that shape how nations produce, distribute, and consume goods and services. Capitalism, socialism, and mixed economies represent the primary economic models that countries adopt based on their political ideologies and historical contexts. Capitalism emphasizes private ownership, free markets, and individual profit motives, while socialism focuses on collective ownership and equitable distribution of resources. Mixed economies combine elements of both systems, allowing for private enterprise while maintaining government oversight in key sectors. Globalization has accelerated the integration of these economic systems, creating a complex web of international trade, investment, and cultural exchange. While globalization has brought economic growth and technological advancement to many regions, it has also created challenges such as economic inequality, environmental degradation, and cultural homogenization. The rise of multinational corporations has given them significant influence over national policies, sometimes at the expense of local communities and workers. Additionally, the rapid pace of technological change has disrupted traditional industries and job markets, requiring workers to continuously adapt their skills. Understanding these economic systems and their implications is crucial for students preparing to enter an increasingly interconnected world economy.'
        ]);

        $this->createQuestionsForGrade12PreTest($library);
    }

    private function createGrade12PostTest($teacher)
    {
        $library = Library::create([
            'title' => 'Grade 12 Post-Test: Sustainable Development Goals',
            'description' => 'An advanced reading assessment about the United Nations Sustainable Development Goals and their implementation challenges.',
            'file_path' => 'reading-materials/grade-12-posttest-sustainable-development.pdf',
            'file_name' => 'grade-12-posttest-sustainable-development.pdf',
            'file_size' => 267000,
            'file_type' => 'application/pdf',
            'category' => 'Social Studies',
            'grade_level' => 12,
            'test_type' => 'post-test',
            'uploaded_by' => $teacher->id,
            'is_active' => true,
            'reading_passage' => 'The United Nations Sustainable Development Goals (SDGs) represent a universal call to action to end poverty, protect the planet, and ensure prosperity for all by 2030. These 17 interconnected goals address the most pressing challenges facing humanity, from climate change and inequality to peace and justice. The SDGs recognize that development must balance economic growth, social inclusion, and environmental protection. Goal 1 aims to end poverty in all its forms everywhere, while Goal 2 focuses on achieving zero hunger through sustainable agriculture. Goals 3-6 address health, education, gender equality, and clean water and sanitation. Goals 7-12 focus on economic growth, including affordable clean energy, decent work, industry innovation, reduced inequalities, sustainable cities, and responsible consumption. Goals 13-15 tackle environmental challenges like climate action, life below water, and life on land. Goals 16-17 emphasize peace, justice, and partnerships for achieving the goals. Implementing the SDGs requires unprecedented cooperation between governments, businesses, civil society, and individuals. Progress has been uneven, with some countries making significant advances while others struggle with basic implementation. The COVID-19 pandemic has further complicated efforts, highlighting the interconnected nature of global challenges and the need for resilient, inclusive development strategies.'
        ]);

        $this->createQuestionsForGrade12PostTest($library);
    }

    private function createQuestionsForGrade11PreTest($library)
    {
        \Database\Seeders\QuestionData\Grade11PreTestQuestions::createQuestions($library);
    }

    private function createQuestionsForGrade11PostTest($library)
    {
        \Database\Seeders\QuestionData\Grade11PostTestQuestions::createQuestions($library);
    }

    private function createQuestionsForGrade12PreTest($library)
    {
        \Database\Seeders\QuestionData\Grade12PreTestQuestions::createQuestions($library);
    }

    private function createQuestionsForGrade12PostTest($library)
    {
        \Database\Seeders\QuestionData\Grade12PostTestQuestions::createQuestions($library);
    }
}