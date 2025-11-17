<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Treatment extends Model
{
    use HasFactory;

    protected $fillable = [
        'risk_id', 'action', 'owner_email', 'status', 'due_date', 'completed_at',
    ];

    protected $casts = [
        'due_date'    => 'datetime',
        'completed_at'=> 'datetime',
    ];

    public function risk()
    {
        return $this->belongsTo(\App\Models\Risk::class);
    }

    public function isLate(): bool
    {
        return $this->status !== 'Terminé'
            && $this->due_date
            && now()->greaterThan($this->due_date);
    }
}
