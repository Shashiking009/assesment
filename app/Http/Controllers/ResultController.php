<?php

namespace App\Http\Controllers;

use App\Models\Exam;
use App\Models\Result;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ResultController extends Controller
{
    public function studentResults(): View
    {
        $results = Result::query()
            ->join('attempts', 'attempts.id', '=', 'results.attempt_id')
            ->join('exams', 'exams.id', '=', 'attempts.exam_id')
            ->where('attempts.student_id', Auth::id())
            ->whereNotNull('results.published_at')
            ->select('results.*', 'exams.title as exam_title')
            ->latest('results.updated_at')
            ->get();

        return view('student.results', compact('results'));
    }

    public function facultyManage(Request $request): View
    {
        $min = $request->integer('min_percentage', 0);
        $max = $request->integer('max_percentage', 100);

        $results = Result::query()
            ->join('attempts', 'attempts.id', '=', 'results.attempt_id')
            ->join('exams', 'exams.id', '=', 'attempts.exam_id')
            ->whereBetween('results.percentage', [$min, $max])
            ->select('results.*', 'exams.title as exam_title', 'attempts.student_id')
            ->latest('results.percentage')
            ->paginate(25);

        $exams = Exam::where('faculty_id', Auth::id())->get();

        return view('faculty.results-manage', compact('results', 'exams', 'min', 'max'));
    }

    public function publish(Exam $exam): RedirectResponse
    {
        Result::query()
            ->join('attempts', 'attempts.id', '=', 'results.attempt_id')
            ->where('attempts.exam_id', $exam->id)
            ->update(['published_at' => now()]);

        $exam->update(['is_result_published' => true]);

        return back()->with('status', 'Results published.');
    }

    public function unpublish(Exam $exam): RedirectResponse
    {
        Result::query()
            ->join('attempts', 'attempts.id', '=', 'results.attempt_id')
            ->where('attempts.exam_id', $exam->id)
            ->update(['published_at' => null]);

        $exam->update(['is_result_published' => false]);

        return back()->with('status', 'Results hidden.');
    }
}
