<?php

namespace App\Services;

use App\Enums\ActivityAction;
use App\Models\ActivityLog;
use App\Models\Document;
use App\Models\User;
use Illuminate\Http\Request;

class ActivityLogService
{
    public function log(
        ActivityAction $action,
        string $description,
        ?User $user = null,
        ?Document $document = null,
        ?Request $request = null,
    ): ActivityLog {
        $req = $request ?? request();
        $actor = $user ?? auth()->user();

        return ActivityLog::create([
            'user_id' => $actor?->id,
            'document_id' => $document?->id,
            'action' => $action,
            'description' => $description,
            'ip_address' => $req?->ip(),
            'user_agent' => $req?->userAgent() ? mb_substr((string) $req->userAgent(), 0, 500) : null,
            'created_at' => now(),
        ]);
    }
}
