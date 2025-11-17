<?php

namespace App\Services;

use App\Models\Risk;

class RiskService
{
    public function computeIntrinsic(int $prob, int $impact): int
    {
        return max(1, min(5, $prob)) * max(1, min(5, $impact));
    }

    public function computeResidual(int $intrinsic, float $efficacy /* 0..1 */): int
    {
        $eff = max(0, min(1, $efficacy));
        return (int) round($intrinsic * (1 - $eff));
    }
}
