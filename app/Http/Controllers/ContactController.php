<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Stat;
use App\Models\ContactMessage;

class ContactController extends Controller
{
    public function index()
    {
        $stats = Stat::take(4)->get()->map(function($stat) {
            return [$stat->value, $stat->label];
        })->toArray();

        return view('contact', compact('stats'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        ContactMessage::create($validated);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => __('contact.msg_success')
            ]);
        }

        return back()->with('success', __('contact.msg_success'));
    }
}
