<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Issue extends Model
{
    // summary / next_action / escalation filled in IssueSummaryService, not from forms
    protected $fillable = [
        'title',
        'description',
        'priority',
        'category',
        'status',
        'due_at',
    ];

    protected function casts(): array
    {
        return [
            'due_at' => 'datetime',
            'is_escalated' => 'boolean',
        ];
    }

    public function scopeFilter($query, ?string $status, ?string $category, ?string $priority)
    {
        return $query
            ->when($status, fn ($q) => $q->where('status', $status))
            ->when($category, fn ($q) => $q->where('category', $category))
            ->when($priority, fn ($q) => $q->where('priority', $priority));
    }
}
