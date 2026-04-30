<?php

namespace App\Services;

use App\Models\GuestSession;
use App\Models\Table;
use Illuminate\Support\Str;

class GuestSessionService
{
    /**
     * Create a new guest session for a table.
     */
    public function createSession(Table $table, string $guestName): GuestSession
    {
        // Remove any previous active session at this table (one guest per table)
        GuestSession::where('table_id', $table->id)
            ->where('expires_at', '>', now())
            ->delete();

        return GuestSession::create([
            'restaurant_id'    => $table->restaurant_id,
            'table_id'         => $table->id,
            'token'            => Str::random(80),
            'guest_name'       => $guestName,
            'expires_at'       => now()->addHours(2),
            'last_activity_at' => now(),
            'abilities'        => json_encode(['menu:read', 'order:create']), // future scoping
        ]);
    }
}
