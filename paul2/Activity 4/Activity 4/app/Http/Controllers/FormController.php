<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FormController extends Controller
{
    // Show form
    public function create()
    {
        return view('form.create');
    }

    // Handle form submission
    public function store(Request $request)
    {
        // Validation with custom messages
        $request->validate([
            'name' => 'required|min:3',
            'email' => 'required|email',
            'age' => 'required|numeric|min:18|max:100',
            'event_type' => 'required',
            'message' => 'nullable|string|max:500',
        ], [
            'name.required' => 'Your Name is required.',
            'name.min' => 'Name must have at least 3 characters.',
            'email.required' => 'Email cannot be empty.',
            'email.email' => 'Provide a valid email address.',
            'age.required' => 'Please enter your age.',
            'age.numeric' => 'Age must be a number.',
            'age.min' => 'You must be at least 18 years old.',
            'age.max' => 'Age cannot exceed 100.',
            'event_type.required' => 'Please select an event type.'
        ]);

        // Optional: save to database here

        // Redirect back with success message
        return redirect()->route('form.create')->with('success', '🎉 Event submitted successfully!');
    }
}