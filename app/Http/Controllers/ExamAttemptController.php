<?php

namespace App\Http\Controllers;

use App\Models\Answer;
use App\Models\Attempt;
use App\Models\Exam;
use App\Models\Result;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ExamAttemptController extends Controller
{
    public function show(Exam $exam): View
    {
        $attempt = Attempt::firstOrCreate(
            ['exam_id' => $exam->id, 'student_id' => Auth::id()],
            ['started_at' => now(), 'status' => 'in_progress']
        );

        $questions = $exam->questions()->with('options')->get();

        return view('student.exam-interface', compact('exam', 'attempt', 'questions'));
    }

    public function autosave(Request $request, Exam $exam): JsonResponse
    {
        $data = $request->validate([
            'attempt_id' => ['required', 'integer'],
            'question_id' => ['required', 'integer'],
            'selected_option' => ['nullable', 'string', 'max:255'],
            'descriptive_answer' => ['nullable', 'string'],
        ]);

        Answer::updateOrCreate(
            ['attempt_id' => $data['attempt_id'], 'question_id' => $data['question_id']],
            ['selected_option' => $data['selected_option'] ?? null, 'descriptive_answer' => $data['descriptive_answer'] ?? null]
        );

        return response()->json(['message' => 'Saved']);
    }

    public function submit(Request $request, Exam $exam): RedirectResponse
    {
        $attempt = Attempt::where('exam_id', $exam->id)->where('student_id', Auth::id())->firstOrFail();

        DB::transaction(function () use ($attempt, $exam): void {
            $answers = Answer::where('attempt_id', $attempt->id)->get()->keyBy('question_id');
            $questions = $exam->questions()->get();
            $total = $questions->sum('marks');
            $obtained = 0;

            foreach ($questions as $question) {
                $answer = $answers->get($question->id);
                $isCorrect = $answer && $answer->selected_option === $question->correct_answer;
                if ($answer) {
                    $answer->update(['is_correct' => $isCorrect]);
                }
                if ($isCorrect) {
                    $obtained += (int) $question->marks;
                }
            }

            $attempt->update([
                'submitted_at' => now(),
                'status' => 'submitted',
                'score_percentage' => $total > 0 ? round(($obtained / $total) * 100, 2) : 0,
            ]);

            Result::updateOrCreate(
                ['attempt_id' => $attempt->id],
                ['total_marks' => $total, 'obtained_marks' => $obtained, 'percentage' => $attempt->score_percentage]
            );
        });

        return redirect()->route('student.dashboard')->with('status', 'Exam submitted successfully.');
    }
}
