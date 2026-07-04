<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OfficeHourEvent extends Model
{
    use HasFactory;

    public const TYPE_OFFICE_OPEN = 'office_open';
    public const TYPE_OFFICE_CLOSE = 'office_close';

    public const EVENT_TYPES = [
        'office_open' => 'Office Open',
        'office_close' => 'Office Close',
        'prayer_time' => 'Prayer Time',
        'assembly' => 'Assembly',
        'break' => 'Break',
        'lunch_break' => 'Lunch Break',
        'period' => 'Period',
        'activity' => 'Activity',
        'custom_event' => 'Custom Event',
    ];

    protected $fillable = [
        'office_hour_id',
        'event_type',
        'title',
        'description',
        'start_time',
        'end_time',
        'duration',
        'color',
        'sort_order',
        'status',
        'created_by',
    ];

    public function officeHour(): BelongsTo
    {
        return $this->belongsTo(OfficeHour::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function scopeFilter(Builder $query, array $filters): Builder
    {
        return $query
            ->when($filters['event_type'] ?? null, fn (Builder $query, $type) => $query->where('event_type', $type))
            ->when($filters['status'] ?? null, fn (Builder $query, $status) => $query->where('status', $status));
    }
}
