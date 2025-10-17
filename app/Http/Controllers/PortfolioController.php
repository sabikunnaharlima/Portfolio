<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PortfolioController extends Controller
{
     public function home() { return view('home'); }
    public function about() { return view('about'); }
    public function skills() { return view('skills'); }
    public function activities() { return view('activities'); }
    public function projects() { return view('projects'); }
    public function contact() { return view('contact'); }

    public function sendContact(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'message' => 'required',
        ]);

        Contact::create($request->all());
        return back()->with('success', 'Your message has been sent successfully!');
    }
}
