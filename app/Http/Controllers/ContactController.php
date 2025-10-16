<?php

namespace App\Http\Controllers;

use App\Models\ContactSubmission;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class ContactController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'message' => 'required|string',
        ]);

        ContactSubmission::create($request->only('name', 'email', 'message'));

        return redirect('/contact')->with('success', 'Your message has been sent!');
    }
    public function submit(Request $request)
    {
        // You can validate and process the form here
        return back()->with('success', 'Message sent successfully!');
    }

}