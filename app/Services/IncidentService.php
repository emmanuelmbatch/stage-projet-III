<?php

namespace App\Services;

use App\Models\Incident;
use Carbon\Carbon;

class IncidentService
{
    public function computeMttd(Incident $i): ?int
    {
        return ($i->detected_at && $i->occurred_at)
            ? Carbon::parse($i->occurred_at)->diffInMinutes($i->detected_at)
            : null;
    }

    public function computeMttr(Incident $i): ?int
    {
        return ($i->resolved_at && $i->detected_at)
            ? Carbon::parse($i->detected_at)->diffInMinutes($i->resolved_at)
            : null;
    }
}
