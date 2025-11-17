<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Asset extends Model
{
    use HasFactory;

    protected $fillable = [
        'name','type','location','owner_email','criticality','value','notes',
    ];

    /** Un actif possède plusieurs risques */
    public function risks()
    {
        return $this->hasMany(Risk::class);
    }

    /** Un actif peut être lié à plusieurs incidents (pivot incident_asset) */
    public function incidents()
    {
        return $this->belongsToMany(Incident::class, 'incident_asset', 'asset_id', 'incident_id');
    }
}
