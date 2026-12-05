<?php
declare(strict_types=1);

namespace RCTPHP\RCT1;

use RCTPHP\RCT1\TrackDesign\Height;
use RCTPHP\RCT12\TrackDesignSpeed;

class RideStatictics
{
    public TrackDesignSpeed $maximumSpeed;
    public TrackDesignSpeed $averageSpeed;
    public int $length;
    public float $maximumPositiveG;
    public float $maximumNegativeG;
    public float $maximumLateralG;
    public int $numInversions = 0;
    public int $numHoles = 0;
    public int $numDrops;
    public Height $highestDropHeight;
    public float $excitement;
    public float $intensity;
    public float $nausea;
}
