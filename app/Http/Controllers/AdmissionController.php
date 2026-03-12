<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Application;

class AdmissionController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'father_name' => 'nullable|string|max:255',
            'cnic' => 'nullable|string|max:20',
            'dob' => 'nullable|date',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'qualification' => 'nullable|string|max:255',
            'board' => 'nullable|string|max:255',
            'passing_year' => 'nullable|integer',
            'total_marks' => 'nullable|integer',
            'obtained_marks' => 'nullable|integer',
            'department' => 'nullable|string|max:255',
            'selected_program' => 'required|string|max:255',
        ]);

        $application = new Application();
        $application->full_name = $validated['full_name'];
        $application->father_name = $validated['father_name'];
        $application->cnic = $validated['cnic'];
        $application->dob = $validated['dob'];
        $application->email = $validated['email'];
        $application->phone = $validated['phone'];
        $application->qualification = $validated['qualification'];
        $application->board = $validated['board'];
        $application->passing_year = $validated['passing_year'];
        $application->total_marks = $validated['total_marks'];
        $application->obtained_marks = $validated['obtained_marks'];
        $application->department = $validated['department'];
        $application->program = $validated['selected_program'];
        $application->status = 'pending';
        $application->save();

        return redirect()->back()->with('success', 'Your application has been submitted successfully! We will contact you soon.');
    }
}
