<?php

namespace Raikia\SeatCapitalTracker\Models;

use Illuminate\Database\Eloquent\Model;

class DoctrineFit extends Model
{
    protected $table = 'capital_tracker_doctrine_fits';

    protected $fillable = [
        'name',
        'ship_type_id',
        'ship_type_name',
        'ship_group_id',
        'ship_class',
        'eft_text',
        'parsed_fit',
        'source_type',
        'source_doctrine_id',
        'source_doctrine_name',
        'source_fitting_id',
        'source_synced_at',
    ];

    protected $casts = [
        'ship_type_id' => 'integer',
        'ship_group_id' => 'integer',
        'parsed_fit' => 'array',
        'source_doctrine_id' => 'integer',
        'source_fitting_id' => 'integer',
        'source_synced_at' => 'datetime',
    ];

    public function getIsLinkedAttribute(): bool
    {
        return filled($this->source_type);
    }
}
