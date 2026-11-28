<?php

namespace App\Services;

use App\Models\SecurityLog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Throwable;

class SecurityLogger
{
    /**
     * Record a structured security audit event to both the database and security.log.
     */
    public static function log(
        string $eventType,
        string $description,
        ?int $userId = null,
        ?string $email = null,
        ?string $ipAddress = null
    ): void {
        $resolvedUserId = $userId ?? Auth::id();
        $resolvedEmail = $email ?? Auth::user()?->email;
        $resolvedIp = $ipAddress ?? request()?->ip() ?? '127.0.0.1';

        try {
            SecurityLog::create([
                'user_id' => $resolvedUserId,
                'event_type' => $eventType,
                'ip_address' => $resolvedIp,
                'description' => $description,
                'created_at' => now(),
            ]);
        } catch (Throwable $e) {
            Log::error('Failed to persist SecurityLog record: ' . $e->getMessage());
        }

        Log::channel('security')->info($eventType, [
            'event_type' => $eventType,
            'user_id' => $resolvedUserId,
            'email' => $resolvedEmail,
            'ip_address' => $resolvedIp,
            'description' => $description,
            'timestamp' => now()->toIso8601String(),
        ]);
    }
}