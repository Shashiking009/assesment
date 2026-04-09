<?php

namespace App\Http\Controllers;

use App\Models\Exam;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function dashboard(): View
    {
        return view('admin.dashboard', [
            'usersCount' => User::count(),
            'examsCount' => Exam::count(),
        ]);
    }

    public function users(): View
    {
        $users = User::with('role')->latest()->paginate(25);

        return view('admin.users', compact('users'));
    }

    public function toggleUser(User $user): RedirectResponse
    {
        $user->update(['is_active' => !$user->is_active]);

        return back()->with('status', 'User status updated.');
    }

    public function monitorExams(): View
    {
        $exams = Exam::withCount(['questions', 'attempts'])->latest()->paginate(20);

        return view('admin.monitor-exams', compact('exams'));
    }
}
