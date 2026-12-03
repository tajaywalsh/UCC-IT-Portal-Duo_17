<?php

/**
 * Source-file documentation:
 * app/Http/Controllers/MessageController.php contains application source code.
 * It defines the behavior, data structure, or framework integration for this project.
 */
namespace App\Http\Controllers;

use App\Http\Requests\StoreMessageRequest;
use App\Models\Message;

/**
 * Implements the MessageController class used by this application.
 */
class MessageController extends Controller
{
    /**
     * Store a message submitted by a student.
     */
    public function store(StoreMessageRequest $request)
    {
        $validated = $request->validated();

        Message::create($validated);

        return redirect()
            ->back()
            ->with('success', 'Your message has been sent successfully.');
    }
}
