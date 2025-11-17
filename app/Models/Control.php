<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Control extends Model
{
    protected $fillable = ['key','title','effectiveness']; // effectiveness = 0..1 en BDD

    public function risks()
    {
        return $this->belongsToMany(\App\Models\Risk::class, 'control_risk', 'control_id', 'risk_id');
    }
}
