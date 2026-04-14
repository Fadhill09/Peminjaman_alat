<?php

use App\Models\Log;

function logActivity($aksi, $deskripsi)
{
    Log::create([
        'user_id' => optional(auth()->user())->id,
        'aksi' => $aksi,
        'deskripsi' => $deskripsi
    ]);
}