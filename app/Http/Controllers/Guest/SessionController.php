<?php

namespace App\Http\Controllers\Guest;

use App\Http\Controllers\Controller;
use App\Models\Table;
use App\Services\GuestSessionService;
use Illuminate\Http\Request;

class SessionController extends Controller
{
    protected GuestSessionService $sessionService;

    public function __construct(GuestSessionService $sessionService)
    {
        $this->sessionService = $sessionService;
    }

    /**
     * Show the name input form after QR scan.
     */
    public function showNameForm(Table $table)
    {
        // The signed URL guarantees this table ID hasn't been tampered with.
        return view('guest.name', compact('table'));
    }

    /**
     * Create a new guest session and return a view with the API token.
     */
    public function createSession(Request $request, Table $table)
    {
        $validated = $request->validate([
            'guest_name' => ['required', 'string', 'max:255'],
        ]);

        $session = $this->sessionService->createSession($table, $validated['guest_name']);

        return view('guest.menu', [
            'apiToken'   => $session->token,
            'restaurant' => $table->restaurant,
        ]);
    }
}
