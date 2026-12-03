<?php

/**
 * Source-file documentation:
 * app/Http/Controllers/Admin/MessageController.php contains application source code.
 * It defines the behavior, data structure, or framework integration for this project.
 */
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Message;

/**
 * Implements the MessageController class used by this application.
 */
class MessageController extends Controller
{
    /**
     * Display all messages sent through the Contact HOD form.
     */
    public function index()
    {
        $messages = Message::latest()->get();

        return view('admin.messages.index', compact('messages'));
    }

    /**
     * Display one individual message.
     */
    public function show(Message $message)
    {
        return view('admin.messages.show', compact('message'));
    }

    /**
     * Delete a message.
     */
    public function destroy(Message $message)
    {
        $message->delete();

        return redirect()
            ->route('admin.messages.index')
            ->with('success', 'Message deleted successfully.');
    }
}
