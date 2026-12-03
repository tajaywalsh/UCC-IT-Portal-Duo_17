<?php

/**
 * Source-file documentation:
 * app/Livewire/Actions/Logout.php contains application source code.
 * It defines the behavior, data structure, or framework integration for this project.
 */
namespace App\Livewire\Actions;

use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Livewire\Features\SupportRedirects\Redirector;

/**
 * Implements the Logout class used by this application.
 */
class Logout
{
    /**
     * Log the current user out of the application.
     */
    /**
     * Executes the __invoke operation for this file.
     */
    public function __invoke(): Redirector|RedirectResponse
    {
        Auth::guard('web')->logout();

        Session::invalidate();
        Session::regenerateToken();

        return redirect('/');
    }
}
