<?php

namespace Raikia\SeatCapitalTracker\Models;

use Illuminate\Database\Eloquent\Model;

class CapitalTrackerSnapshot extends Model
{
    protected $table = 'capital_tracker_snapshots';

    protected $fillable = [
        'key',
        'payload',
        'started_at',
        'completed_at',
        'failed_at',
        'error',
    ];

    protected $casts = [
        'payload' => 'array',
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
        'failed_at' => 'datetime',
    ];

    public function isRefreshing(): bool
    {
        return filled($this->started_at)
            && (!$this->completed_at || $this->started_at->gt($this->completed_at))
            && (!$this->failed_at || $this->started_at->gt($this->failed_at));
    }
}
