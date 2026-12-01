<?php
declare(strict_types=1);

namespace RCTPHP\RCT12;

enum TrackDesignVersion : int
{
    case RCT1_BASE = 0;
    case RCT1_AA_LL = 1;
    case RCT2 = 2;
    case OPENRCT2 = 3;
}
