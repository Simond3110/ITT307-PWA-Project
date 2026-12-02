<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Http\Requests\MessageRequest;

class MessageController extends Controller
{
    public function create()
    {
        return view('contact');
    }

    public function store(MessageRequest $request)
    {
        Message::create($request->validated());
        return redirect()->route('contact')->with('success', 'Message sent.');
    }

    public function adminIndex()
    {
        $messages = Message::latest()->get();
        return view('admin.messages.index', compact('messages'));
    }
}