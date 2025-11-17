<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = [
        'risk_low_max',
        'risk_med_max',
        'risk_high_max',
        'control_effectiveness_ok_min',
        'sla_target_minutes',
    ];
}
