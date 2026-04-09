<?php

namespace App\Http\Controllers;

use App\Http\Requests\ExamCreateRequest;
use App\Http\Requests\QuestionUploadRequest;
use App\Models\Attempt;
use App\Models\Exam;
use App\Services\ExcelQuestionImportService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class FacultyController extends Controller
{
    public function dashboard(): View
    {
        $facultyId = Auth::id();
        $examCount = Exam::where('faculty_id', $facultyId)->count();
        $activeAttempts = Attempt::where('status', 'in_progress')->count();

        return view('faculty.dashboard', compact('examCount', 'activeAttempts'));
    }

    public function createExam(): View
    {
        return view('faculty.create-exam');
    }

    public function storeExam(ExamCreateRequest $request): RedirectResponse
    {
        Exam::create($request->validated() + ['faculty_id' => Auth::id()]);

        return redirect()->route('faculty.dashboard')->with('status', 'Exam created.');
    }

    public function uploadQuestionsForm(): View
    {
        $exams = Exam::where('faculty_id', Auth::id())->latest()->get();

        return view('faculty.upload-questions', compact('exams'));
    }

    public function uploadQuestions(QuestionUploadRequest $request, ExcelQuestionImportService $service): RedirectResponse
    {
        $service->import((int) $request->exam_id, $request->file('xlsx_file'));

        return back()->with('status', 'Questions uploaded successfully.');
    }

    public function attempts(): View
    {
        $attempts = Attempt::latest('started_at')->paginate(20);

        return view('faculty.attempts', compact('attempts'));
    }
}
