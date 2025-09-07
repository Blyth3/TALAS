<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Library;
use App\Models\ReadingAssessmentQuestion;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class LibraryController extends Controller
{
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
            'category' => 'required|string|in:reading,comprehension,fluency,vocabulary',
            'test_type' => 'required|string|in:pre-test,post-test',
            'grade_level' => 'required|string|in:K,1,2,3,4,5,6,7,8,9,10,11,12',
            'reading_passage' => 'nullable|string',
            'time_limit_minutes' => 'nullable|integer|min:1|max:60',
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
            'category' => $request->category,
            'test_type' => $request->test_type,
            'grade_level' => $request->grade_level,
            'uploaded_by' => Auth::id(),
            'reading_passage' => $request->reading_passage,
            'time_limit_minutes' => $request->time_limit_minutes ?? 10,
        ]);

        return redirect()->route('libraries.index')
            ->with('success', 'Material uploaded successfully.');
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
            'category' => 'required|string|in:reading,comprehension,fluency,vocabulary',
            'grade_level' => 'required|string|in:K,1,2,3,4,5,6,7,8,9,10,11,12',
            'reading_passage' => 'nullable|string',
            'time_limit_minutes' => 'nullable|integer|min:1|max:60',
            'is_active' => 'boolean',
        ]);

        $data = [
            'title' => $request->title,
            'description' => $request->description,
            'category' => $request->category,
            'grade_level' => $request->grade_level,
            'reading_passage' => $request->reading_passage,
            'time_limit_minutes' => $request->time_limit_minutes ?? 10,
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

        return redirect()->route('libraries.show', $library)
            ->with('success', 'Questions added successfully.');
    }
}
