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
    ];

    protected $casts = [
        'ship_type_id' => 'integer',
        'ship_group_id' => 'integer',
        'parsed_fit' => 'array',
    ];
}
