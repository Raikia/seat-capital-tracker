<?php

namespace Raikia\SeatCapitalTracker\Models;

use Illuminate\Database\Eloquent\Model;

class TrackedEntity extends Model
{
    const TYPE_CORPORATION = 'corporation';
    const TYPE_ALLIANCE = 'alliance';

    protected $table = 'capital_tracker_entities';

    protected $fillable = [
        'entity_id',
        'entity_type',
        'name',
        'notes',
    ];
}
