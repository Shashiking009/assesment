<?php

namespace App\Http\Controllers;

use App\Models\Exam;
use App\Models\Result;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class StudentController extends Controller
{
    public function dashboard(): View
    {
        $studentId = Auth::id();
        $upcomingExams = Exam::where('starts_at', '>=', now())->orderBy('starts_at')->limit(5)->get();
        $publishedResults = Result::query()
            ->join('attempts', 'attempts.id', '=', 'results.attempt_id')
            ->where('attempts.student_id', $studentId)
            ->whereNotNull('results.published_at')
            ->count();

        return view('student.dashboard', compact('upcomingExams', 'publishedResults'));
    }

    public function exams(): View
    {
        $exams = Exam::where('starts_at', '<=', now())
            ->where('ends_at', '>=', now())
            ->withCount('questions')
            ->get();

        return view('student.exams', compact('exams'));
    }
}
