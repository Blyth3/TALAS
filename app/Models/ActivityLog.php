<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ActivityLog extends Model
{
    protected $fillable = [
        'user_id',
        'user_name',
        'user_email',
        'user_role',
        'action',
        'resource_type',
        'resource_id',
        'resource_name',
        'description',
        'metadata',
        'ip_address',
        'user_agent',
    ];

    protected $casts = [
        'metadata' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function resource()
    {
        if (!$this->resource_type || !$this->resource_id) {
            return null;
        }

        $modelClass = 'App\\Models\\' . ucfirst($this->resource_type);
        
        if (class_exists($modelClass)) {
            return $modelClass::find($this->resource_id);
        }

        return null;
    }

    public function getFormattedActionAttribute(): string
    {
        $actions = [
            'login' => 'Logged In',
            'logout' => 'Logged Out',
            'create' => 'Created',
            'update' => 'Updated',
            'delete' => 'Deleted',
            'upload' => 'Uploaded',
            'download' => 'Downloaded',
            'view' => 'Viewed',
            'assess' => 'Completed Assessment',
            'register' => 'Registered',
            'password_change' => 'Changed Password',
            'profile_update' => 'Updated Profile',
        ];

        return $actions[$this->action] ?? ucfirst($this->action);
    }

    public function getFormattedResourceTypeAttribute(): string
    {
        $types = [
            'user' => 'User',
            'library' => 'Reading Material',
            'class' => 'Class',
            'student' => 'Student',
            'assessment' => 'Assessment',
            'question' => 'Question',
        ];

        return $types[$this->resource_type] ?? ucfirst($this->resource_type);
    }

    public function scopeByAction($query, $action)
    {
        return $query->where('action', $action);
    }

    public function scopeByUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopeByResourceType($query, $resourceType)
    {
        return $query->where('resource_type', $resourceType);
    }

    public function scopeRecent($query, $days = 7)
    {
        return $query->where('created_at', '>=', now()->subDays($days));
    }
}
