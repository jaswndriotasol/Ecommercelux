<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CjSyncLog extends Model
{
    protected $fillable = ['type', 'status', 'reference', 'message', 'payload'];

    protected $casts = ['payload' => 'array'];

    public static function record(string $type, string $status, string $reference = null, string $message = null, array $payload = null): void
    {
        static::create(compact('type', 'status', 'reference', 'message', 'payload'));
    }
}
