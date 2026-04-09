<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\FacultyRegistrationRequest;
use App\Http\Requests\StudentRegistrationRequest;
use App\Models\FacultyProfile;
use App\Models\Role;
use App\Models\StudentProfile;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class RegistrationController extends Controller
{
    public function createStudent(): View
    {
        return view('public.register-student');
    }

    public function storeStudent(StudentRegistrationRequest $request): RedirectResponse
    {
        $studentRole = Role::where('name', 'student')->firstOrFail();
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'mobile_number' => $request->mobile_number,
            'password' => Hash::make($request->password),
            'role_id' => $studentRole->id,
        ]);

        StudentProfile::create([
            'user_id' => $user->id,
            'roll_number' => $request->roll_number,
            'branch' => $request->branch,
            'section' => $request->section,
            'guardian_name' => $request->guardian_name,
            'guardian_mobile' => $request->guardian_mobile,
        ]);

        return redirect()->route('login')->with('status', 'Student registered successfully.');
    }

    public function createFaculty(): View
    {
        return view('public.register-faculty');
    }

    public function storeFaculty(FacultyRegistrationRequest $request): RedirectResponse
    {
        $facultyRole = Role::where('name', 'faculty')->firstOrFail();
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'mobile_number' => $request->mobile_number,
            'password' => Hash::make($request->password),
            'role_id' => $facultyRole->id,
        ]);

        $path = $request->file('id_card')->store('id-cards', 'public');

        FacultyProfile::create([
            'user_id' => $user->id,
            'id_card_path' => $path,
        ]);

        return redirect()->route('login')->with('status', 'Faculty registration submitted.');
    }
}
