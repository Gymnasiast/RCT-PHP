<?php
declare(strict_types=1);

namespace RCTPHP\RCT2;

use RCTPHP\RCT12\TrackDesignSpeed;
use RCTPHP\Sawyer\SawyerTileHeight;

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
    public SawyerTileHeight $highestDropHeight;
    public float $excitement;
    public float $intensity;
    public float $nausea;
    public float $totalAirTime;
}
