<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Library;
use App\Models\ReadingAssessment;
use App\Models\ReadingAssessmentQuestion;
use App\Models\ClassRoom;
use App\Models\Student;
use Illuminate\Support\Facades\Auth;
use App\Traits\LogsActivity;

class TeacherController extends Controller
{
    use LogsActivity;
    /**
     * Display available reading materials for teachers
     */
    public function materials(Request $request)
    {
        if (auth()->user()->role !== 'teacher') {
            abort(403, 'Access denied. Teacher privileges required.');
        }

        $testType = $request->get('test_type', 'pre-test');
        $gradeLevel = $request->get('grade_level');
        
        // Get teacher's classes to determine available grade levels
        $teacherClasses = \App\Models\ClassRoom::where('teacher_id', auth()->id())
            ->where('is_active', true)
            ->whereNull('archived_at')
            ->pluck('grade_level')
            ->unique()
            ->sort()
            ->values()
            ->toArray();
        
        // If teacher has no classes, show no materials
        if (empty($teacherClasses)) {
            $materials = new \Illuminate\Pagination\LengthAwarePaginator(
                collect(), // empty collection
                0, // total items
                12, // items per page
                1, // current page
                ['path' => request()->url(), 'pageName' => 'page']
            );
            return view('teacher.materials', compact('materials', 'testType', 'gradeLevel', 'teacherClasses'));
        }
        
        $materialsQuery = Library::where('is_active', true)
            ->where('test_type', $testType)
            ->whereIn('grade_level', $teacherClasses); // Only show materials for teacher's grade levels
        
        // Apply grade level filter if specified
        if ($gradeLevel && in_array($gradeLevel, $teacherClasses)) {
            $materialsQuery->where('grade_level', $gradeLevel);
        }
        
        $materials = $materialsQuery->with(['uploader', 'questions'])
            ->withCount('questions')
            ->orderBy('created_at', 'desc')
            ->paginate(12);

        return view('teacher.materials', compact('materials', 'testType', 'gradeLevel', 'teacherClasses'));
    }

    /**
     * Show a specific reading material
     */
    public function showMaterial(Library $library)
    {
        if (auth()->user()->role !== 'teacher') {
            abort(403, 'Access denied. Teacher privileges required.');
        }

        if (!$library->is_active) {
            abort(404, 'Material not found or inactive.');
        }

        // Check if teacher has classes for this grade level
        $teacherHasGradeLevel = \App\Models\ClassRoom::where('teacher_id', auth()->id())
            ->where('is_active', true)
            ->whereNull('archived_at')
            ->where('grade_level', $library->grade_level)
            ->exists();

        if (!$teacherHasGradeLevel) {
            abort(403, 'Access denied. You do not have classes for Grade ' . $library->grade_level . ' students.');
        }

        $library->load(['uploader', 'questions']);
        return view('teacher.material-detail', compact('library'));
    }

    /**
     * Show class and student selection for assessment
     */
    public function selectClassAndStudents(Library $library)
    {
        if (auth()->user()->role !== 'teacher') {
            abort(403, 'Access denied. Teacher privileges required.');
        }

        if (!$library->is_active) {
            abort(404, 'Material not found or inactive.');
        }

        // Check if teacher has classes for this grade level
        $teacherHasGradeLevel = \App\Models\ClassRoom::where('teacher_id', auth()->id())
            ->where('is_active', true)
            ->whereNull('archived_at')
            ->where('grade_level', $library->grade_level)
            ->exists();

        if (!$teacherHasGradeLevel) {
            abort(403, 'Access denied. You do not have classes for Grade ' . $library->grade_level . ' students.');
        }

        $library->load('questions');
        
        if ($library->questions->isEmpty()) {
            return redirect()->back()
                ->with('error', 'No questions available for this material.');
        }

        // Get classes for the current teacher that match the material's grade level
        $classes = \App\Models\ClassRoom::where('teacher_id', auth()->id())
            ->where('is_active', true)
            ->whereNull('archived_at')
            ->where('grade_level', $library->grade_level) // Only show classes for the material's grade level
            ->with(['students' => function($query) use ($library) {
                $query->where('grade_level', $library->grade_level); // Only show students for the material's grade level
            }])
            ->get();

        // Prepare students data for JavaScript
        $studentsData = [];
        $classes->each(function($class) use ($library, &$studentsData) {
            $studentsData[$class->id] = $class->students->map(function($student) use ($library) {
                return [
                    'id' => $student->id,
                    'name' => $student->full_name,
                    'student_id' => $student->student_id,
                    'has_taken_test' => $student->hasTakenTest($library->id, $library->test_type),
                    'assessment_history' => $student->getAssessmentHistory($library->id)
                ];
            })->toArray();
        });

        return view('teacher.select-class-students', compact('library', 'classes', 'studentsData'));
    }

    /**
     * Start a reading assessment
     */
    public function startAssessment(Request $request, Library $library)
    {
        if (auth()->user()->role !== 'teacher') {
            abort(403, 'Access denied. Teacher privileges required.');
        }

        if (!$library->is_active) {
            abort(404, 'Material not found or inactive.');
        }

        $request->validate([
            'class_room_id' => 'required|exists:class_rooms,id',
            'student_id' => 'required|exists:students,id',
        ]);

        $library->load('questions');
        
        if ($library->questions->isEmpty()) {
            return redirect()->back()
                ->with('error', 'No questions available for this material.');
        }

        $classRoom = \App\Models\ClassRoom::findOrFail($request->class_room_id);
        $student = \App\Models\Student::findOrFail($request->student_id);

        // Verify grade level access
        if ($classRoom->grade_level != $library->grade_level) {
            abort(403, 'Access denied. This class is not for Grade ' . $library->grade_level . ' students.');
        }

        if ($student->grade_level != $library->grade_level) {
            abort(403, 'Access denied. This student is not in Grade ' . $library->grade_level . '.');
        }

        // Verify teacher owns the class
        if ($classRoom->teacher_id != auth()->id()) {
            abort(403, 'Access denied. This class does not belong to you.');
        }

        // Verify student belongs to the class
        if ($student->class_room_id != $classRoom->id) {
            abort(403, 'Access denied. This student does not belong to the selected class.');
        }

        return view('teacher.assessment', compact('library', 'classRoom', 'student'));
    }

    /**
     * Show reading phase
     */
    public function readingPhase(Request $request, Library $library)
    {
        if (auth()->user()->role !== 'teacher') {
            abort(403, 'Access denied. Teacher privileges required.');
        }

        if (!$library->is_active) {
            abort(404, 'Material not found or inactive.');
        }

        $request->validate([
            'class_room_id' => 'required|exists:class_rooms,id',
            'student_id' => 'required|exists:students,id',
        ]);

        $classRoom = \App\Models\ClassRoom::findOrFail($request->class_room_id);
        $student = \App\Models\Student::findOrFail($request->student_id);

        return view('teacher.reading-phase', compact('library', 'classRoom', 'student'));
    }

    /**
     * Show reading level evaluation form
     */
    public function readingLevelEvaluation(Request $request, Library $library)
    {
        if (auth()->user()->role !== 'teacher') {
            abort(403, 'Access denied. Teacher privileges required.');
        }

        if (!$library->is_active) {
            abort(404, 'Material not found or inactive.');
        }

        $request->validate([
            'class_room_id' => 'required|exists:class_rooms,id',
            'student_id' => 'required|exists:students,id',
        ]);

        $classRoom = \App\Models\ClassRoom::findOrFail($request->class_room_id);
        $student = \App\Models\Student::findOrFail($request->student_id);

        return view('teacher.reading-level-evaluation', compact('library', 'classRoom', 'student'));
    }

    /**
     * Process reading level evaluation
     */
    public function processReadingLevelEvaluation(Request $request, Library $library)
    {
        if (auth()->user()->role !== 'teacher') {
            abort(403, 'Access denied. Teacher privileges required.');
        }

        $request->validate([
            'class_room_id' => 'required|exists:class_rooms,id',
            'student_id' => 'required|exists:students,id',
            'reading_level' => 'required|in:word,phrase,sentence,paragraph',
            'evaluation_notes' => 'nullable|string|max:1000',
        ]);

        $classRoom = \App\Models\ClassRoom::findOrFail($request->class_room_id);
        $student = \App\Models\Student::findOrFail($request->student_id);

        // Determine if student can proceed to comprehension questions
        $canProceedToQuestions = $request->reading_level === 'paragraph';

        if ($canProceedToQuestions) {
            // Redirect to comprehension questions
            $url = route('teacher.assessment.questions', $library);
            $url .= '?class_room_id=' . $classRoom->id;
            $url .= '&student_id=' . $student->id;
            $url .= '&reading_level=' . $request->reading_level;
            
            return redirect($url);
        } else {
            // Mark as frustration level and show results
            $assessment = ReadingAssessment::create([
                'library_id' => $library->id,
                'student_id' => $student->id,
                'class_room_id' => $classRoom->id,
                'teacher_id' => Auth::id(),
                'student_name' => $student->first_name . ' ' . $student->last_name,
                'grade_level' => $student->grade_level ?? 'Unknown',
                'assessment_type' => 'reading_level',
                'test_type' => $library->test_type, // Add test type from library
                'reading_level' => $request->reading_level,
                'evaluation_notes' => $request->evaluation_notes,
                'score' => null, // Set to null for non-paragraph level students
                'max_score' => null, // Set to null for non-paragraph level students
                'percentage' => null, // Set to null for non-paragraph level students
                'level' => $request->reading_level, // Set level to match reading_level
                'assessment_level' => 'Frustration', // Capitalize properly
                'assessment_date' => now('Asia/Manila'),
                'completed_at' => now('Asia/Manila'),
            ]);

            return redirect()->route('teacher.assessment.results', $assessment)
                ->with('success', 'Reading level evaluation completed. Student marked as frustration level.');
        }
    }

    /**
     * Show comprehension questions (only for paragraph level readers)
     */
    public function showQuestions(Request $request, Library $library)
    {
        if (auth()->user()->role !== 'teacher') {
            abort(403, 'Access denied. Teacher privileges required.');
        }

        if (!$library->is_active) {
            abort(404, 'Material not found or inactive.');
        }

        $request->validate([
            'class_room_id' => 'required|exists:class_rooms,id',
            'student_id' => 'required|exists:students,id',
            'reading_level' => 'required|in:paragraph',
        ]);

        $classRoom = \App\Models\ClassRoom::findOrFail($request->class_room_id);
        $student = \App\Models\Student::findOrFail($request->student_id);
        $readingLevel = $request->get('reading_level', 'paragraph');

        // Verify grade level access
        if ($classRoom->grade_level != $library->grade_level) {
            abort(403, 'Access denied. This class is not for Grade ' . $library->grade_level . ' students.');
        }

        if ($student->grade_level != $library->grade_level) {
            abort(403, 'Access denied. This student is not in Grade ' . $library->grade_level . '.');
        }

        // Verify teacher owns the class
        if ($classRoom->teacher_id != auth()->id()) {
            abort(403, 'Access denied. This class does not belong to you.');
        }

        // Verify student belongs to the class
        if ($student->class_room_id != $classRoom->id) {
            abort(403, 'Access denied. This student does not belong to the selected class.');
        }

        $library->load('questions');
        
        if ($library->questions->isEmpty()) {
            return redirect()->back()
                ->with('error', 'No questions available for this material.');
        }

        return view('teacher.question-phase', compact('library', 'classRoom', 'student', 'readingLevel'));
    }

    /**
     * Show assessment results
     */
    public function showAssessmentResults(ReadingAssessment $assessment)
    {
        if (auth()->user()->role !== 'teacher') {
            abort(403, 'Access denied. Teacher privileges required.');
        }

        // Load relationships
        $assessment->load(['library', 'student', 'teacher']);

        return view('teacher.assessment-results', compact('assessment'));
    }

    /**
     * Submit assessment answers
     */
    public function submitAssessment(Request $request, Library $library)
    {
        if (auth()->user()->role !== 'teacher') {
            abort(403, 'Access denied. Teacher privileges required.');
        }

        // More flexible validation
        $request->validate([
            'class_room_id' => 'required|exists:class_rooms,id',
            'student_id' => 'required|exists:students,id',
            'reading_level' => 'nullable|in:paragraph',
        ]);

        $questions = $library->questions()->orderBy('question_order')->get();
        $score = 0;
        $maxScore = $questions->count();
        $answeredQuestions = 0;

        // Calculate score
        foreach ($questions as $question) {
            $userAnswer = $request->input("answers.{$question->id}");
            if ($userAnswer) {
                $answeredQuestions++;
                if ($userAnswer === $question->correct_answer) {
                    $score++;
                }
            }
        }

        $percentage = $maxScore > 0 ? ($score / $maxScore) * 100 : 0;

        // Determine assessment level based on new criteria
        $assessmentLevel = 'Frustration';
        if ($score >= 8) {
            $assessmentLevel = 'Independent';
        } elseif ($score >= 5) {
            $assessmentLevel = 'Instructional';
        }

        // Create reading assessment record
        $student = \App\Models\Student::findOrFail($request->student_id);
        $classRoom = \App\Models\ClassRoom::findOrFail($request->class_room_id);

        // Verify grade level access
        if ($classRoom->grade_level != $library->grade_level) {
            abort(403, 'Access denied. This class is not for Grade ' . $library->grade_level . ' students.');
        }

        if ($student->grade_level != $library->grade_level) {
            abort(403, 'Access denied. This student is not in Grade ' . $library->grade_level . '.');
        }

        // Verify teacher owns the class
        if ($classRoom->teacher_id != auth()->id()) {
            abort(403, 'Access denied. This class does not belong to you.');
        }

        // Verify student belongs to the class
        if ($student->class_room_id != $classRoom->id) {
            abort(403, 'Access denied. This student does not belong to the selected class.');
        }

        // Check if student has already taken this test type for this library
        $testType = $library->test_type; // Get test type from library (pre-test or post-test)
        if (ReadingAssessment::hasStudentTakenTest($request->student_id, $library->id, $testType)) {
            return redirect()->back()
                ->with('error', "This student has already taken the {$testType} for this material. Each student can only take each test type once per material.");
        }

        ReadingAssessment::create([
            'library_id' => $library->id,
            'student_id' => $request->student_id,
            'class_room_id' => $request->class_room_id,
            'teacher_id' => Auth::id(),
            'student_name' => $student->first_name . ' ' . $student->last_name,
            'grade_level' => $student->grade_level ?? 'Unknown',
            'assessment_type' => 'comprehension',
            'test_type' => $testType, // Add test type (pre-test or post-test)
            'reading_level' => $request->reading_level ?? 'paragraph',
            'score' => $score,
            'max_score' => $maxScore,
            'percentage' => $percentage,
            'level' => $request->reading_level ?? 'paragraph', // Set level to reading_level
            'assessment_level' => $assessmentLevel,
            'evaluation_notes' => "Comprehension assessment completed. Answered: {$answeredQuestions}/{$maxScore} questions. Class: {$classRoom->name}.",
            'assessment_date' => now('Asia/Manila'),
            'completed_at' => now('Asia/Manila'),
        ]);

        // Log assessment completion activity
        self::logAssessment($student->first_name . ' ' . $student->last_name, $library->title, $score, $maxScore);

        return redirect()->route('teacher.materials')
            ->with('success', "Assessment completed! Score: {$score}/{$maxScore} ({$percentage}%) - {$assessmentLevel} level");
    }

    /**
     * Download material file
     */
    public function downloadMaterial(Library $library)
    {
        if (auth()->user()->role !== 'teacher') {
            abort(403, 'Access denied. Teacher privileges required.');
        }

        if (!$library->is_active) {
            abort(404, 'Material not found or inactive.');
        }

        // Check if teacher has classes for this grade level
        $teacherHasGradeLevel = \App\Models\ClassRoom::where('teacher_id', auth()->id())
            ->where('is_active', true)
            ->whereNull('archived_at')
            ->where('grade_level', $library->grade_level)
            ->exists();

        if (!$teacherHasGradeLevel) {
            abort(403, 'Access denied. You do not have classes for Grade ' . $library->grade_level . ' students.');
        }

        $filePath = storage_path('app/public/' . $library->file_path);
        
        if (!file_exists($filePath)) {
            abort(404, 'File not found.');
        }

        return response()->download($filePath, $library->file_name);
    }

    /**
     * View assessment results
     */
    public function results(Request $request)
    {
        if (auth()->user()->role !== 'teacher') {
            abort(403, 'Access denied. Teacher privileges required.');
        }

        $testType = $request->get('test_type', 'all');
        
        $assessmentsQuery = ReadingAssessment::where('teacher_id', Auth::id())
            ->with('teacher');
            
        // Apply test type filter
        if ($testType !== 'all') {
            $assessmentsQuery->where('test_type', $testType);
        }
        
        $assessments = $assessmentsQuery->orderBy('completed_at', 'desc')
            ->paginate(10);

        return view('teacher.results', compact('assessments', 'testType'));
    }

    /**
     * Display teacher's classes
     */
    public function classes(Request $request)
    {
        if (auth()->user()->role !== 'teacher') {
            abort(403, 'Access denied. Teacher privileges required.');
        }

        $query = ClassRoom::where('teacher_id', Auth::id())
            ->withCount('students');

        // Apply search filter
        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('section', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Apply grade level filter
        if ($request->filled('grade_level')) {
            $query->where('grade_level', $request->get('grade_level'));
        }

        // Apply section filter
        if ($request->filled('section')) {
            $query->where('section', 'like', "%{$request->get('section')}%");
        }

        // Apply status filter
        if ($request->filled('status')) {
            $status = $request->get('status');
            if ($status === 'active') {
                $query->where('is_active', true)->whereNull('archived_at');
            } elseif ($status === 'inactive') {
                $query->where('is_active', false)->whereNull('archived_at');
            } elseif ($status === 'archived') {
                $query->whereNotNull('archived_at');
            }
        } else {
            // By default, show only non-archived classes
            $query->whereNull('archived_at');
        }

        // Apply sorting
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        
        $allowedSortFields = ['name', 'grade_level', 'section', 'created_at', 'students_count'];
        if (in_array($sortBy, $allowedSortFields)) {
            $query->orderBy($sortBy, $sortOrder);
        } else {
            $query->orderBy('created_at', 'desc');
        }

        $classes = $query->paginate(10)->withQueryString();

        // Get unique grade levels and sections for filter dropdowns
        $gradeLevels = ClassRoom::where('teacher_id', Auth::id())
            ->distinct()
            ->pluck('grade_level')
            ->filter()
            ->sort()
            ->values();

        $sections = ClassRoom::where('teacher_id', Auth::id())
            ->distinct()
            ->pluck('section')
            ->filter()
            ->sort()
            ->values();

        return view('teacher.classes', compact('classes', 'gradeLevels', 'sections'));
    }

    /**
     * Show the form for creating a new class
     */
    public function createClass()
    {
        if (auth()->user()->role !== 'teacher') {
            abort(403, 'Access denied. Teacher privileges required.');
        }

        return view('teacher.create-class');
    }

    /**
     * Store a newly created class
     */
    public function storeClass(Request $request)
    {
        if (auth()->user()->role !== 'teacher') {
            abort(403, 'Access denied. Teacher privileges required.');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'grade_level' => 'required|string|max:50',
            'section' => 'required|string|max:50',
            'description' => 'nullable|string|max:1000',
        ]);

        ClassRoom::create([
            'name' => $request->name,
            'grade_level' => $request->grade_level,
            'section' => $request->section,
            'teacher_id' => Auth::id(),
            'description' => $request->description,
            'is_active' => true,
        ]);

        return redirect()->route('teacher.classes')
            ->with('success', 'Class created successfully!');
    }

    /**
     * Display students in a specific class
     */
    public function classStudents(ClassRoom $classRoom)
    {
        if (auth()->user()->role !== 'teacher') {
            abort(403, 'Access denied. Teacher privileges required.');
        }

        // Ensure the class belongs to the current teacher
        if ($classRoom->teacher_id !== Auth::id()) {
            abort(403, 'Access denied. This class does not belong to you.');
        }

        $students = $classRoom->students()
            ->orderBy('first_name')
            ->paginate(20);

        return view('teacher.class-students', compact('classRoom', 'students'));
    }

    /**
     * Show the form for adding a new student
     */
    public function createStudent(ClassRoom $classRoom)
    {
        if (auth()->user()->role !== 'teacher') {
            abort(403, 'Access denied. Teacher privileges required.');
        }

        // Ensure the class belongs to the current teacher
        if ($classRoom->teacher_id !== Auth::id()) {
            abort(403, 'Access denied. This class does not belong to you.');
        }

        return view('teacher.create-student', compact('classRoom'));
    }

    /**
     * Store a newly created student
     */
    public function storeStudent(Request $request, ClassRoom $classRoom)
    {
        if (auth()->user()->role !== 'teacher') {
            abort(403, 'Access denied. Teacher privileges required.');
        }

        // Ensure the class belongs to the current teacher
        if ($classRoom->teacher_id !== Auth::id()) {
            abort(403, 'Access denied. This class does not belong to you.');
        }

        $request->validate([
            'student_id' => 'required|string|max:50|unique:students,student_id',
            'first_name' => 'required|string|max:100',
            'last_name' => 'required|string|max:100',
            'grade_level' => 'required|string|max:50',
        ]);

        Student::create([
            'student_id' => $request->student_id,
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'class_room_id' => $classRoom->id,
            'grade_level' => $request->grade_level,
            'school_id' => auth()->user()->school_id, // Link to teacher's school
            'is_active' => true,
        ]);

        return redirect()->route('teacher.class.students', $classRoom)
            ->with('success', 'Student added successfully!');
    }

    /**
     * Edit a student
     */
    public function editStudent(ClassRoom $classRoom, Student $student)
    {
        if (auth()->user()->role !== 'teacher') {
            abort(403, 'Access denied. Teacher privileges required.');
        }

        // Ensure the class belongs to the current teacher and student belongs to the class
        if ($classRoom->teacher_id !== Auth::id() || $student->class_room_id !== $classRoom->id) {
            abort(403, 'Access denied.');
        }

        return view('teacher.edit-student', compact('classRoom', 'student'));
    }

    /**
     * Update a student
     */
    public function updateStudent(Request $request, ClassRoom $classRoom, Student $student)
    {
        if (auth()->user()->role !== 'teacher') {
            abort(403, 'Access denied. Teacher privileges required.');
        }

        // Ensure the class belongs to the current teacher and student belongs to the class
        if ($classRoom->teacher_id !== Auth::id() || $student->class_room_id !== $classRoom->id) {
            abort(403, 'Access denied.');
        }

        $request->validate([
            'student_id' => 'required|string|max:50|unique:students,student_id,' . $student->id,
            'first_name' => 'required|string|max:100',
            'last_name' => 'required|string|max:100',
            'grade_level' => 'required|string|max:50',
        ]);

        $student->update([
            'student_id' => $request->student_id,
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'grade_level' => $request->grade_level,
        ]);

        return redirect()->route('teacher.class.students', $classRoom)
            ->with('success', 'Student updated successfully!');
    }

    /**
     * Delete a student
     */
    public function deleteStudent(ClassRoom $classRoom, Student $student)
    {
        if (auth()->user()->role !== 'teacher') {
            abort(403, 'Access denied. Teacher privileges required.');
        }

        // Ensure the class belongs to the current teacher and student belongs to the class
        if ($classRoom->teacher_id !== Auth::id() || $student->class_room_id !== $classRoom->id) {
            abort(403, 'Access denied.');
        }

        $student->delete();

        return redirect()->route('teacher.class.students', $classRoom)
            ->with('success', 'Student deleted successfully!');
    }

    /**
     * Delete a class
     */
    public function deleteClass(ClassRoom $classRoom)
    {
        if (auth()->user()->role !== 'teacher') {
            abort(403, 'Access denied. Teacher privileges required.');
        }

        // Ensure the class belongs to the current teacher
        if ($classRoom->teacher_id !== Auth::id()) {
            abort(403, 'Access denied. This class does not belong to you.');
        }

        // Check if class has students
        if ($classRoom->students()->count() > 0) {
            return redirect()->route('teacher.classes')
                ->with('error', 'Cannot delete class that contains students. Please remove all students first.');
        }

        // Check if class has assessments
        if ($classRoom->assessments()->count() > 0) {
            return redirect()->route('teacher.classes')
                ->with('error', 'Cannot delete class that has assessment records. Please contact administrator.');
        }

        $classRoom->delete();

        return redirect()->route('teacher.classes')
            ->with('success', 'Class deleted successfully!');
    }

    /**
     * Archive a class
     */
    public function archiveClass(ClassRoom $classRoom)
    {
        if (auth()->user()->role !== 'teacher') {
            abort(403, 'Access denied. Teacher privileges required.');
        }

        // Ensure the class belongs to the current teacher
        if ($classRoom->teacher_id !== Auth::id()) {
            abort(403, 'Access denied. This class does not belong to you.');
        }

        // Check if class is already archived
        if ($classRoom->isArchived()) {
            return redirect()->route('teacher.classes')
                ->with('error', 'Class is already archived.');
        }

        $classRoom->archive();

        return redirect()->route('teacher.classes')
            ->with('success', 'Class archived successfully!');
    }

    /**
     * Unarchive a class
     */
    public function unarchiveClass(ClassRoom $classRoom)
    {
        if (auth()->user()->role !== 'teacher') {
            abort(403, 'Access denied. Teacher privileges required.');
        }

        // Ensure the class belongs to the current teacher
        if ($classRoom->teacher_id !== Auth::id()) {
            abort(403, 'Access denied. This class does not belong to you.');
        }

        // Check if class is not archived
        if (!$classRoom->isArchived()) {
            return redirect()->route('teacher.classes')
                ->with('error', 'Class is not archived.');
        }

        $classRoom->unarchive();

        return redirect()->route('teacher.classes')
            ->with('success', 'Class unarchived successfully!');
    }
}
