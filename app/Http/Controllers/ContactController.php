<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ContactController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        $contacts = Storage::exists('contacts.json') ? json_decode(Storage::get('contacts.json'), true) : [];
        $contacts[] = array_merge($validated, ['created_at' => now()]);
        Storage::put('contacts.json', json_encode($contacts, JSON_PRETTY_PRINT));

        return back()->with('success', 'Message sent successfully!');
    }
}
