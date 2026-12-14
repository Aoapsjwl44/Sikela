<?php

namespace App\Services;

use App\Models\ActivityLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class ActivityLogService
{
    public function record(
        string $category,
        string $action,
        string $description,
        ?Model $subject = null,
        array $metadata = [],
        ?Request $request = null
    ): ActivityLog {
        $actor = $request?->user() ?? auth()->user();

        return ActivityLog::create([
            'user_id' => $actor?->id,
            'category' => $category,
            'action' => $action,
            'description' => $description,
            'subject_type' => $subject ? $subject::class : null,
            'subject_id' => $subject?->getKey(),
            'metadata' => empty($metadata) ? null : $metadata,
            'ip_address' => $request?->ip() ?? request()->ip(),
        ]);
    }
}
