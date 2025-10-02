<?php

namespace App\Traits;

use App\Models\ActivityLog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;

trait LogsActivity
{
    protected static function logActivity(string $action, string $description, string $resourceType = null, int $resourceId = null, string $resourceName = null, array $metadata = null): void
    {
        $user = Auth::user();

        ActivityLog::create([
            'user_id' => $user->id ?? null,
            'user_name' => $user->name ?? 'Guest',
            'user_email' => $user->email ?? 'guest@example.com',
            'user_role' => $user->role ?? 'guest',
            'action' => $action,
            'resource_type' => $resourceType,
            'resource_id' => $resourceId,
            'resource_name' => $resourceName,
            'description' => $description,
            'metadata' => $metadata,
            'ip_address' => Request::ip(),
            'user_agent' => Request::header('User-Agent'),
        ]);
    }

    protected static function logLogin(): void
    {
        self::logActivity('login', 'User logged in successfully');
    }

    protected static function logLogout(): void
    {
        self::logActivity('logout', 'User logged out');
    }

    protected static function logCreate($resource, string $resourceType, string $resourceName = null, array $metadata = null): void
    {
        self::logActivity('create', "Created {$resourceType}: " . ($resourceName ?? $resource->name), $resourceType, $resource->id, $resourceName ?? $resource->name, $metadata);
    }

    protected static function logUpdate($resource, string $resourceType, string $resourceName = null, array $metadata = null): void
    {
        self::logActivity('update', "Updated {$resourceType}: " . ($resourceName ?? $resource->name), $resourceType, $resource->id, $resourceName ?? $resource->name, $metadata);
    }

    protected static function logDelete($resource, string $resourceType, string $resourceName = null, array $metadata = null): void
    {
        self::logActivity('delete', "Deleted {$resourceType}: " . ($resourceName ?? $resource->name), $resourceType, $resource->id, $resourceName ?? $resource->name, $metadata);
    }

    protected static function logUpload(string $resourceType, string $resourceName, string $fileName, array $metadata = null): void
    {
        self::logActivity('upload', "Uploaded file '{$fileName}' for {$resourceType}: {$resourceName}", $resourceType, null, $resourceName, array_merge($metadata ?? [], ['file_name' => $fileName]));
    }

    protected static function logAssessment(string $studentName, string $materialTitle, int $score, int $maxScore, array $metadata = null): void
    {
        self::logActivity('assess', "Student {$studentName} completed assessment for '{$materialTitle}' with score {$score}/{$maxScore}", 'assessment', null, $materialTitle, array_merge($metadata ?? [], ['student_name' => $studentName, 'material_title' => $materialTitle, 'score' => $score, 'max_score' => $maxScore]));
    }
}
