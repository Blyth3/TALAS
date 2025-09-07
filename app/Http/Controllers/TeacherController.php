<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Library;
use App\Models\ReadingAssessment;
use App\Models\ReadingAssessmentQuestion;
use Illuminate\Support\Facades\Auth;

class TeacherController extends Controller
{
    /**
     * Display available reading materials for teachers
     */
    public function materials(Request $request)
    {
        if (auth()->user()->role !== 'teacher') {
            abort(403, 'Access denied. Teacher privileges required.');
        }

        $testType = $request->get('test_type', 'pre-test');
        
        $materials = Library::where('is_active', true)
            ->where('test_type', $testType)
            ->with(['uploader', 'questions'])
            ->withCount('questions')
            ->orderBy('created_at', 'desc')
            ->paginate(12);

        return view('teacher.materials', compact('materials', 'testType'));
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

        $library->load('questions');
        
        if ($library->questions->isEmpty()) {
            return redirect()->back()
                ->with('error', 'No questions available for this material.');
        }

        // Get classes for the current teacher
        $classes = \App\Models\ClassRoom::where('teacher_id', auth()->id())
            ->where('is_active', true)
            ->with('students')
            ->get();

        return view('teacher.select-class-students', compact('library', 'classes'));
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

        return view('teacher.assessment', compact('library', 'classRoom', 'student'));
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
            'time_taken' => 'required|integer|min:0',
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

        // Determine performance level
        $level = 'beginner';
        if ($percentage >= 80) {
            $level = 'advanced';
        } elseif ($percentage >= 60) {
            $level = 'intermediate';
        }

        // Create reading assessment record
        $student = \App\Models\Student::findOrFail($request->student_id);
        $classRoom = \App\Models\ClassRoom::findOrFail($request->class_room_id);

        ReadingAssessment::create([
            'user_id' => Auth::id(),
            'student_id' => $request->student_id,
            'class_room_id' => $request->class_room_id,
            'library_id' => $library->id,
            'student_name' => $student->full_name,
            'grade_level' => $student->grade_level,
            'assessment_type' => $library->category,
            'test_type' => $library->test_type,
            'score' => $score,
            'max_score' => $maxScore,
            'percentage' => $percentage,
            'level' => $level,
            'notes' => "Time taken: {$request->time_taken} minutes. Answered: {$answeredQuestions}/{$maxScore} questions. Class: {$classRoom->name}.",
            'assessment_date' => now(),
        ]);

        return redirect()->route('teacher.materials')
            ->with('success', "Assessment completed! Score: {$score}/{$maxScore} ({$percentage}%) - {$level} level");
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

        $filePath = storage_path('app/public/' . $library->file_path);
        
        if (!file_exists($filePath)) {
            abort(404, 'File not found.');
        }

        return response()->download($filePath, $library->file_name);
    }

    /**
     * View assessment results
     */
    public function results()
    {
        if (auth()->user()->role !== 'teacher') {
            abort(403, 'Access denied. Teacher privileges required.');
        }

        $assessments = ReadingAssessment::where('user_id', Auth::id())
            ->with('user')
            ->orderBy('assessment_date', 'desc')
            ->paginate(10);

        return view('teacher.results', compact('assessments'));
    }
}
