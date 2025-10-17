<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Contact;

class ContactController extends Controller
{
    // Show contact form
    public function showForm()
    {
        return view('contact');
    }

    // Handle form submission
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email',
            'message' => 'required|string|max:1000',
        ]);

        // Save data to database
        Contact::create($validated);

        // Redirect to dashboard with success message
        return redirect()->route('dashboard')->with('success', 'Message sent successfully! 💌');
    }

    // Dashboard page showing all messages
    public function dashboard()
    {
        $contacts = Contact::latest()->get();
        return view('dashboard', compact('contacts'));
    }
}
