<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function show()
    {
        return view('pages.contact');
    }

    public function send(Request $request)
    {
        $request->validate([
            'first_name' => 'required|string|max:80',
            'last_name'  => 'required|string|max:80',
            'email'      => 'required|email',
            'message'    => 'required|string|min:10',
        ]);

        return redirect()->route('contact')
            ->with('success', "Thank you {$request->first_name}! We've received your message and will get back to you within 24 hours.");
    }
}
