<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ContactController extends Controller
{
    public function create()
    {
        return view('index');
    }

    public function store(Request $request)
    {
        // spam check
        if ($request->website != null) {
            return back()->withErrors(['Spam detected! 👻']);
        }

        $request->validate([
            'subject' => 'required',
            'email' => 'required|email',
            'phone' => 'nullable',
            'message' => 'required'
        ]);

        Contact::create($request->all());

        return back()->with('success', 'Message sent successfully!');
    }
}
