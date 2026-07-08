<?php

namespace Raikia\SeatCapitalTracker\Models;

use Illuminate\Database\Eloquent\Model;

class LinkedDoctrine extends Model
{
    protected $table = 'capital_tracker_linked_doctrines';

    protected $fillable = [
        'source_type',
        'source_doctrine_id',
        'source_doctrine_name',
        'last_synced_at',
    ];

    protected $casts = [
        'source_doctrine_id' => 'integer',
        'last_synced_at' => 'datetime',
    ];
}
