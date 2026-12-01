<?php
declare(strict_types=1);

namespace RCTPHP\OpenRCT2;

enum RideType : int
{
    case SPIRAL_ROLLER_COASTER = 0;
    case STAND_UP_ROLLER_COASTER = 1;
    case SUSPENDED_SWINGING_COASTER = 2;
    case INVERTED_ROLLER_COASTER = 3;
    case JUNIOR_ROLLER_COASTER = 4;
    case MINIATURE_RAILWAY = 5;
    case MONORAIL = 6;
    case MINI_SUSPENDED_COASTER = 7;
    case BOAT_HIRE = 8;
    case WOODEN_WILD_MOUSE = 9;
    case STEEPLECHASE = 10;
    case CAR_RIDE = 11;
    case LAUNCHED_FREEFALL = 12;
    case BOBSLEIGH_COASTER = 13;
    case OBSERVATION_TOWER = 14;
    case LOOPING_ROLLER_COASTER = 15;
    case DINGHY_SLIDE = 16;
    case MINE_TRAIN_COASTER = 17;
    case CHAIRLIFT = 18;
    case CORKSCREW_ROLLER_COASTER = 19;
    case MAZE = 20;
    case SPIRAL_SLIDE = 21;
    case GO_KARTS = 22;
    case LOG_FLUME = 23;
    case RIVER_RAPIDS = 24;
    case DODGEMS = 25;
    case SWINGING_SHIP = 26;
    case SWINGING_INVERTER_SHIP = 27;
    case FOOD_STALL = 28;
    case _1D = 29;
    case DRINK_STALL = 30;
    case _1F = 31;
    case SHOP = 32;
    case MERRY_GO_ROUND = 33;
    case _22 = 34;
    case INFORMATION_KIOSK = 35;
    case TOILETS = 36;
    case FERRIS_WHEEL = 37;
    case MOTION_SIMULATOR = 38;
    case _3D_CINEMA = 39;
    case TOP_SPIN = 40;
    case SPACE_RINGS = 41;
    case REVERSE_FREEFALL_COASTER = 42;
    case LIFT = 43;
    case VERTICAL_DROP_ROLLER_COASTER = 44;
    case CASH_MACHINE = 45;
    case TWIST = 46;
    case HAUNTED_HOUSE = 47;
    case FIRST_AID = 48;
    case CIRCUS = 49;
    case GHOST_TRAIN = 50;
    case TWISTER_ROLLER_COASTER = 51;
    case WOODEN_ROLLER_COASTER = 52;
    case SIDE_FRICTION_ROLLER_COASTER = 53;
    case STEEL_WILD_MOUSE = 54;
    case MULTI_DIMENSION_ROLLER_COASTER = 55;
    case MULTI_DIMENSION_ROLLER_COASTER_ALT = 56;
    case FLYING_ROLLER_COASTER = 57;
    case FLYING_ROLLER_COASTER_ALT = 58;
    case VIRGINIA_REEL = 59;
    case SPLASH_BOATS = 60;
    case MINI_HELICOPTERS = 61;
    case LAY_DOWN_ROLLER_COASTER = 62;
    case SUSPENDED_MONORAIL = 63;
    case LAY_DOWN_ROLLER_COASTER_ALT = 64;
    case REVERSER_ROLLER_COASTER = 65;
    case HEARTLINE_TWISTER_COASTER = 66;
    case MINI_GOLF = 67;
    case GIGA_COASTER = 68;
    case ROTO_DROP = 69;
    case FLYING_SAUCERS = 70;
    case CROOKED_HOUSE = 71;
    case MONORAIL_CYCLES = 72;
    case COMPACT_INVERTED_COASTER = 73;
    case WATER_COASTER = 74;
    case AIR_POWERED_VERTICAL_COASTER = 75;
    case INVERTED_HAIRPIN_COASTER = 76;
    case MAGIC_CARPET = 77;
    case SUBMARINE_RIDE = 78;
    case RIVER_RAFTS = 79;
    case _50 = 80;
    case ENTERPRISE = 81;
    case _52 = 82;
    case _53 = 83;
    case _54 = 84;
    case _55 = 85;
    case INVERTED_IMPULSE_COASTER = 86;
    case MINI_ROLLER_COASTER = 87;
    case MINE_RIDE = 88;
    case _59 = 89;
    case LIM_LAUNCHED_ROLLER_COASTER = 90;
    case HYPERCOASTER = 91;
    case HYPER_TWISTER = 92;
    case MONSTER_TRUCKS = 93;
    case SPINNING_WILD_MOUSE = 94;
    case CLASSIC_MINI_ROLLER_COASTER = 95;
    case HYBRID_COASTER = 96;
    case SINGLE_RAIL_ROLLER_COASTER = 97;
    case ALPINE_COASTER = 98;
    case CLASSIC_WOODEN_ROLLER_COASTER = 99;

    public function isFlatRide(): bool
    {
        return match ($this)
        {
            RideType::SPIRAL_SLIDE => true,
            RideType::DODGEMS => true,
            RideType::SWINGING_SHIP => true,
            RideType::SWINGING_INVERTER_SHIP => true,
            RideType::MERRY_GO_ROUND => true,
            RideType::FERRIS_WHEEL => true,
            RideType::MOTION_SIMULATOR => true,
            RideType::_3D_CINEMA => true,
            RideType::TOP_SPIN => true,
            RideType::SPACE_RINGS => true,
            RideType::TWIST => true,
            RideType::HAUNTED_HOUSE => true,
            RideType::CIRCUS => true,
            RideType::FLYING_SAUCERS => true,
            RideType::CROOKED_HOUSE => true,
            RideType::MAGIC_CARPET => true,
            RideType::ENTERPRISE => true,
            default => false,
        };
    }
}
