<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Library;
use App\Models\ReadingAssessmentQuestion;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use App\Traits\LogsActivity;

class LibraryController extends Controller
{
    use LogsActivity;
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $libraries = Library::with(['uploader', 'questions'])
            ->withCount('questions')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('admin.libraries.index', compact('libraries'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.libraries.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'file' => 'required|file|mimes:pdf,doc,docx,txt|max:10240', // 10MB max
            'test_type' => 'required|string|in:pre-test,post-test',
            'grade_level' => 'required|string|in:11,12',
            'reading_passage' => 'required|string', // Made required
            'questions' => 'required|array|min:1', // Questions array required, min 1
            'questions.*.question' => 'required|string',
            'questions.*.option_a' => 'required|string',
            'questions.*.option_b' => 'required|string',
            'questions.*.option_c' => 'required|string',
            'questions.*.option_d' => 'required|string',
            'questions.*.correct_answer' => 'required|string|in:A,B,C,D',
        ]);

        // Handle file upload
        $file = $request->file('file');
        $fileName = time() . '_' . $file->getClientOriginalName();
        $filePath = $file->storeAs('library', $fileName, 'public');

        // Create library record
        $library = Library::create([
            'title' => $request->title,
            'description' => $request->description,
            'file_path' => $filePath,
            'file_name' => $file->getClientOriginalName(),
            'file_size' => $file->getSize(),
            'file_type' => $file->getMimeType(),
            'category' => 'comprehension', // Always set to comprehension for reading assessments
            'test_type' => $request->test_type,
            'grade_level' => $request->grade_level,
            'uploaded_by' => Auth::id(),
            'reading_passage' => $request->reading_passage,
        ]);

        // Create questions
        foreach ($request->questions as $index => $questionData) {
            $library->questions()->create([
                'question' => $questionData['question'],
                'option_a' => $questionData['option_a'],
                'option_b' => $questionData['option_b'],
                'option_c' => $questionData['option_c'],
                'option_d' => $questionData['option_d'],
                'correct_answer' => $questionData['correct_answer'],
                'question_order' => $index + 1,
            ]);
        }

        // Log upload activity
        self::logUpload('library', $library->title, $file->getClientOriginalName());

        return redirect()->route('libraries.index')
            ->with('success', 'Material uploaded successfully with ' . count($request->questions) . ' questions.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Library $library)
    {
        $library->load(['uploader', 'questions']);
        return view('admin.libraries.show', compact('library'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Library $library)
    {
        return view('admin.libraries.edit', compact('library'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Library $library)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'file' => 'nullable|file|mimes:pdf,doc,docx,txt|max:10240',
            'grade_level' => 'required|string|in:11,12',
            'is_active' => 'boolean',
        ]);

        $data = [
            'title' => $request->title,
            'description' => $request->description,
            'grade_level' => $request->grade_level,
            'is_active' => $request->boolean('is_active'),
        ];

        // Handle file upload if new file is provided
        if ($request->hasFile('file')) {
            // Delete old file
            Storage::disk('public')->delete($library->file_path);
            
            $file = $request->file('file');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $filePath = $file->storeAs('library', $fileName, 'public');
            
            $data['file_path'] = $filePath;
            $data['file_name'] = $file->getClientOriginalName();
            $data['file_size'] = $file->getSize();
            $data['file_type'] = $file->getMimeType();
        }

        $library->update($data);

        return redirect()->route('libraries.index')
            ->with('success', 'Material updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Library $library)
    {
        // Delete file from storage
        Storage::disk('public')->delete($library->file_path);
        
        // Delete library record (questions will be deleted due to cascade)
        $library->delete();

        return redirect()->route('libraries.index')
            ->with('success', 'Material deleted successfully.');
    }


    /**
     * Add questions to a library material
     */
    public function addQuestions(Request $request, Library $library)
    {
        $request->validate([
            'questions' => 'required|array|min:1',
            'questions.*.question' => 'required|string',
            'questions.*.option_a' => 'required|string',
            'questions.*.option_b' => 'required|string',
            'questions.*.option_c' => 'required|string',
            'questions.*.option_d' => 'required|string',
            'questions.*.correct_answer' => 'required|in:A,B,C,D',
            'questions.*.explanation' => 'nullable|string',
        ]);

        foreach ($request->questions as $index => $questionData) {
            ReadingAssessmentQuestion::create([
                'library_id' => $library->id,
                'question' => $questionData['question'],
                'option_a' => $questionData['option_a'],
                'option_b' => $questionData['option_b'],
                'option_c' => $questionData['option_c'],
                'option_d' => $questionData['option_d'],
                'correct_answer' => $questionData['correct_answer'],
                'explanation' => $questionData['explanation'] ?? null,
                'question_order' => $index + 1,
            ]);
        }

        return redirect()->route('libraries.manage', $library)
            ->with('success', 'Questions added successfully.');
    }

    /**
     * Show the unified management interface for passage and questions
     */
    public function manage(Library $library)
    {
        $library->load(['uploader', 'questions']);
        return view('admin.libraries.manage', compact('library'));
    }

    /**
     * Show the questions management interface
     */
    public function questions(Library $library)
    {
        $library->load(['uploader', 'questions']);
        return view('admin.libraries.questions', compact('library'));
    }


    /**
     * Show the form for editing a question
     */
    public function editQuestion(ReadingAssessmentQuestion $question)
    {
        // Debug: Log the question ID and library
        \Log::info('Editing question', [
            'question_id' => $question->id,
            'library_id' => $question->library_id,
            'library_title' => $question->library->title ?? 'Unknown'
        ]);
        
        $library = $question->library;
        return view('admin.libraries.edit-question', compact('question', 'library'));
    }

    /**
     * Update a specific question
     */
    public function updateQuestion(Request $request, ReadingAssessmentQuestion $question)
    {
        $request->validate([
            'question' => 'required|string',
            'option_a' => 'required|string',
            'option_b' => 'required|string',
            'option_c' => 'required|string',
            'option_d' => 'required|string',
            'correct_answer' => 'required|string|in:A,B,C,D',
            'explanation' => 'nullable|string',
        ]);

        $question->update([
            'question' => $request->question,
            'option_a' => $request->option_a,
            'option_b' => $request->option_b,
            'option_c' => $request->option_c,
            'option_d' => $request->option_d,
            'correct_answer' => $request->correct_answer,
            'explanation' => $request->explanation,
        ]);

        return redirect()->route('libraries.manage', $question->library)
            ->with('success', 'Question updated successfully.');
    }

    /**
     * Delete a specific question
     */
    public function deleteQuestion(ReadingAssessmentQuestion $question)
    {
        $library = $question->library;
        $question->delete();
        
        return redirect()->back()
            ->with('success', 'Question deleted successfully.');
    }

    public function export($format)
    {
        try {
            $libraries = Library::with(['questions', 'uploader'])->get();
            
            if ($format === 'excel') {
                return $this->exportToExcel($libraries);
            } elseif ($format === 'pdf') {
                return $this->exportToPDF($libraries);
            }
            
            return redirect()->back()->with('error', 'Invalid export format.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Export failed: ' . $e->getMessage());
        }
    }

    private function exportToExcel($libraries)
    {
        $filename = 'libraries_export_' . date('Y-m-d_H-i-s') . '.csv';
        
        $csv = "ID,Title,Test Type,Grade Level,Questions Count,Uploaded By,Created At,Updated At\n";
        
        foreach ($libraries as $library) {
            $csv .= $library->id . ",";
            $csv .= '"' . str_replace('"', '""', $library->title) . '",';
            $csv .= $library->test_type . ",";
            $csv .= $library->grade_level . ",";
            $csv .= $library->questions->count() . ",";
            $csv .= '"' . str_replace('"', '""', $library->uploader->name ?? 'Unknown') . '",';
            $csv .= $library->created_at->format('Y-m-d H:i:s') . ",";
            $csv .= $library->updated_at->format('Y-m-d H:i:s') . "\n";
        }

        return response($csv, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Cache-Control' => 'no-cache, no-store, must-revalidate',
            'Pragma' => 'no-cache',
            'Expires' => '0'
        ]);
    }

    private function exportToPDF($libraries)
    {
        $filename = 'libraries_export_' . date('Y-m-d_H-i-s') . '.txt';
        
        $content = "Library Management Export\n";
        $content .= "Generated on: " . date('Y-m-d H:i:s') . "\n\n";
        
        foreach ($libraries as $library) {
            $content .= "ID: {$library->id}\n";
            $content .= "Title: {$library->title}\n";
            $content .= "Test Type: {$library->test_type}\n";
            $content .= "Grade Level: {$library->grade_level}\n";
            $content .= "Questions: {$library->questions->count()}\n";
            $content .= "Uploaded By: " . ($library->uploader->name ?? 'Unknown') . "\n";
            $content .= "Created: {$library->created_at->format('Y-m-d H:i:s')}\n";
            $content .= "---\n";
        }

        return response($content, 200, [
            'Content-Type' => 'text/plain',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Cache-Control' => 'no-cache, no-store, must-revalidate',
            'Pragma' => 'no-cache',
            'Expires' => '0'
        ]);
    }
}
