<?php

namespace App\Services;

use App\Models\Table;
use Illuminate\Support\Str;

class TableService
{
    /**
     * Generate a unique QR token if one doesn't exist.
     */
    public function generateQrToken(Table $table): void
    {
        if (! $table->qr_token) {
            $table->qr_token = Str::random(32);
            $table->save();
        }
    }
    public function generateToken(): string
    {
        return Str::random(32);
    }

    /**
     * Build the signed URL for guest entry, using the table ID (not the QR token).
     */
    public function getSignedQrUrl(Table $table): string
    {
        return \URL::signedRoute('guest.start', [
            'table' => $table->id,
        ]);
    }
}
