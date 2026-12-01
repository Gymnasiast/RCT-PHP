<?php
declare(strict_types=1);

namespace RCTPHP\RCT1;

use RCTPHP\OpenRCT2\RideType as OpenRCT2RideType;
use RCTPHP\RCT1\RideType as RCT1RideType;

enum RideType : int
{
    case WOODEN_ROLLER_COASTER = 0;
    case STAND_UP_STEEL_ROLLER_COASTER = 1;
    case SUSPENDED_ROLLER_COASTER = 2;
    case INVERTED_ROLLER_COASTER = 3;
    case STEEL_MINI_ROLLER_COASTER = 4;
    case MINIATURE_RAILWAY = 5;
    case MONORAIL = 6;
    case SUSPENDED_SINGLE_RAIL_ROLLER_COASTER = 7;
    case BOAT_HIRE = 8;
    case WOODEN_WILD_MOUSE_ROLLER_COASTER = 9;
    case SINGLE_RAIL_ROLLER_COASTER = 10;
    case CAR_RIDE = 11;
    case LAUNCHED_FREEFALL = 12;
    case BOBSLED_ROLLER_COASTER = 13;
    case OBSERVATION_TOWER = 14;
    case STEEL_ROLLER_COASTER = 15;
    case WATER_SLIDE = 16;
    case MINE_TRAIN_ROLLER_COASTER = 17;
    case CHAIRLIFT = 18;
    case STEEL_CORKSCREW_ROLLER_COASTER = 19;
    case HEDGE_MAZE = 20;
    case SPIRAL_SLIDE = 21;
    case GO_KARTS = 22;
    case LOG_FLUME = 23;
    case RIVER_RAPIDS = 24;
    case DODGEMS = 25;
    case SWINGING_SHIP = 26;
    case SWINGING_INVERTER_SHIP = 27;
    case ICE_CREAM_STALL = 28;
    case CHIPS_STALL = 29;
    case DRINK_STALL = 30;
    case CANDYFLOSS_STALL = 31;
    case BURGER_BAR = 32;
    case MERRY_GO_ROUND = 33;
    case BALLOON_STALL = 34;
    case INFORMATION_KIOSK = 35;
    case TOILETS = 36;
    case FERRIS_WHEEL = 37;
    case MOTION_SIMULATOR = 38;
    case _3D_CINEMA = 39;
    case TOP_SPIN = 40;
    case SPACE_RINGS = 41;
    case REVERSE_FREEFALL_ROLLER_COASTER = 42;
    case SOUVENIR_STALL = 43;
    case VERTICAL_ROLLER_COASTER = 44;
    case PIZZA_STALL = 45;
    case TWIST = 46;
    case HAUNTED_HOUSE = 47;
    case POPCORN_STALL = 48;
    case CIRCUS = 49;
    case GHOST_TRAIN = 50;
    case STEEL_TWISTER_ROLLER_COASTER = 51;
    case WOODEN_TWISTER_ROLLER_COASTER = 52;
    case WOODEN_SIDE_FRICTION_ROLLER_COASTER = 53;
    case STEEL_WILD_MOUSE_ROLLER_COASTER = 54;
    case HOT_DOG_STALL = 55;
    case EXOTIC_SEA_FOOD_STALL = 56;
    case HAT_STALL = 57;
    case TOFFEE_APPLE_STALL = 58;
    case VIRGINIA_REEL = 59;
    case RIVER_RIDE = 60;
    case CYCLE_MONORAIL = 61;
    case FLYING_ROLLER_COASTER = 62;
    case SUSPENDED_MONORAIL = 63;
    case TYPE_40 = 64; // = 0x40 in hex
    case WOODEN_REVERSER_ROLLER_COASTER = 65;
    case HEARTLINE_TWISTER_ROLLER_COASTER = 66;
    case MINIATURE_GOLF = 67;
    case TYPE_44 = 68;
    case ROTO_DROP = 69;
    case FLYING_SAUCERS = 70;
    case CROOKED_HOUSE = 71;
    case CYCLE_RAILWAY = 72;
    case SUSPENDED_LOOPING_ROLLER_COASTER = 73;
    case WATER_COASTER = 74;
    case AIR_POWERED_VERTICAL_COASTER = 75;
    case INVERTED_WILD_MOUSE_COASTER = 76;
    case JET_SKIS = 77;
    case T_SHIRT_STALL = 78;
    case RAFT_RIDE = 79;
    case DOUGHNUT_SHOP = 80;
    case ENTERPRISE = 81;
    case COFFEE_SHOP = 82;
    case FRIED_CHICKEN_STALL = 83;
    case LEMONADE_STALL = 84;
    
    public function toOpenRCT2(): OpenRCT2RideType
    {
        return match ($this)
        {
            self::WOODEN_ROLLER_COASTER => OpenRCT2RideType::CLASSIC_WOODEN_ROLLER_COASTER,
            self::STAND_UP_STEEL_ROLLER_COASTER => OpenRCT2RideType::STAND_UP_ROLLER_COASTER,
            self::SUSPENDED_ROLLER_COASTER => OpenRCT2RideType::SUSPENDED_SWINGING_COASTER,
            self::INVERTED_ROLLER_COASTER => OpenRCT2RideType::INVERTED_ROLLER_COASTER,
            self::STEEL_MINI_ROLLER_COASTER => OpenRCT2RideType::CLASSIC_MINI_ROLLER_COASTER,
            self::MINIATURE_RAILWAY => OpenRCT2RideType::MINIATURE_RAILWAY,
            self::MONORAIL => OpenRCT2RideType::MONORAIL,
            self::SUSPENDED_SINGLE_RAIL_ROLLER_COASTER => OpenRCT2RideType::MINI_SUSPENDED_COASTER,
            self::BOAT_HIRE => OpenRCT2RideType::BOAT_HIRE,
            self::WOODEN_WILD_MOUSE_ROLLER_COASTER => OpenRCT2RideType::WOODEN_WILD_MOUSE,
            self::SINGLE_RAIL_ROLLER_COASTER => OpenRCT2RideType::SINGLE_RAIL_ROLLER_COASTER,
            self::CAR_RIDE => OpenRCT2RideType::CAR_RIDE,
            self::LAUNCHED_FREEFALL => OpenRCT2RideType::LAUNCHED_FREEFALL,
            self::BOBSLED_ROLLER_COASTER => OpenRCT2RideType::BOBSLEIGH_COASTER,
            self::OBSERVATION_TOWER => OpenRCT2RideType::OBSERVATION_TOWER,
            self::STEEL_ROLLER_COASTER => OpenRCT2RideType::LOOPING_ROLLER_COASTER,
            self::WATER_SLIDE => OpenRCT2RideType::DINGHY_SLIDE,
            self::MINE_TRAIN_ROLLER_COASTER => OpenRCT2RideType::MINE_TRAIN_COASTER,
            self::CHAIRLIFT => OpenRCT2RideType::CHAIRLIFT,
            self::STEEL_CORKSCREW_ROLLER_COASTER => OpenRCT2RideType::CORKSCREW_ROLLER_COASTER,
            self::HEDGE_MAZE => OpenRCT2RideType::MAZE,
            self::SPIRAL_SLIDE => OpenRCT2RideType::SPIRAL_SLIDE,
            self::GO_KARTS => OpenRCT2RideType::GO_KARTS,
            self::LOG_FLUME => OpenRCT2RideType::LOG_FLUME,
            self::RIVER_RAPIDS => OpenRCT2RideType::RIVER_RAPIDS,
            self::DODGEMS => OpenRCT2RideType::DODGEMS,
            self::SWINGING_SHIP => OpenRCT2RideType::SWINGING_SHIP,
            self::SWINGING_INVERTER_SHIP => OpenRCT2RideType::SWINGING_INVERTER_SHIP,
            self::ICE_CREAM_STALL => OpenRCT2RideType::FOOD_STALL,
            self::CHIPS_STALL => OpenRCT2RideType::FOOD_STALL,
            self::DRINK_STALL => OpenRCT2RideType::DRINK_STALL,
            self::CANDYFLOSS_STALL => OpenRCT2RideType::FOOD_STALL,
            self::BURGER_BAR => OpenRCT2RideType::FOOD_STALL,
            self::MERRY_GO_ROUND => OpenRCT2RideType::MERRY_GO_ROUND,
            self::BALLOON_STALL => OpenRCT2RideType::SHOP,
            self::INFORMATION_KIOSK => OpenRCT2RideType::INFORMATION_KIOSK,
            self::TOILETS => OpenRCT2RideType::TOILETS,
            self::FERRIS_WHEEL => OpenRCT2RideType::FERRIS_WHEEL,
            self::MOTION_SIMULATOR => OpenRCT2RideType::MOTION_SIMULATOR,
            self::_3D_CINEMA => OpenRCT2RideType::_3D_CINEMA,
            self::TOP_SPIN => OpenRCT2RideType::TOP_SPIN,
            self::SPACE_RINGS => OpenRCT2RideType::SPACE_RINGS,
            self::REVERSE_FREEFALL_ROLLER_COASTER => OpenRCT2RideType::REVERSE_FREEFALL_COASTER,
            self::SOUVENIR_STALL => OpenRCT2RideType::SHOP,
            self::VERTICAL_ROLLER_COASTER => OpenRCT2RideType::VERTICAL_DROP_ROLLER_COASTER,
            self::PIZZA_STALL => OpenRCT2RideType::FOOD_STALL,
            self::TWIST => OpenRCT2RideType::TWIST,
            self::HAUNTED_HOUSE => OpenRCT2RideType::HAUNTED_HOUSE,
            self::POPCORN_STALL => OpenRCT2RideType::FOOD_STALL,
            self::CIRCUS => OpenRCT2RideType::CIRCUS,
            self::GHOST_TRAIN => OpenRCT2RideType::GHOST_TRAIN,
            self::STEEL_TWISTER_ROLLER_COASTER => OpenRCT2RideType::TWISTER_ROLLER_COASTER,
            self::WOODEN_TWISTER_ROLLER_COASTER => OpenRCT2RideType::WOODEN_ROLLER_COASTER,
            self::WOODEN_SIDE_FRICTION_ROLLER_COASTER => OpenRCT2RideType::SIDE_FRICTION_ROLLER_COASTER,
            self::STEEL_WILD_MOUSE_ROLLER_COASTER => OpenRCT2RideType::STEEL_WILD_MOUSE,
            self::HOT_DOG_STALL => OpenRCT2RideType::FOOD_STALL,
            self::EXOTIC_SEA_FOOD_STALL => OpenRCT2RideType::FOOD_STALL,
            self::HAT_STALL => OpenRCT2RideType::FOOD_STALL,
            self::TOFFEE_APPLE_STALL => OpenRCT2RideType::FOOD_STALL,
            self::VIRGINIA_REEL => OpenRCT2RideType::VIRGINIA_REEL,
            self::RIVER_RIDE => OpenRCT2RideType::SPLASH_BOATS,
            self::CYCLE_MONORAIL => OpenRCT2RideType::MINI_HELICOPTERS,
            self::FLYING_ROLLER_COASTER => OpenRCT2RideType::FLYING_ROLLER_COASTER,
            self::SUSPENDED_MONORAIL => OpenRCT2RideType::SUSPENDED_MONORAIL,
            self::TYPE_40 => OpenRCT2RideType::_50,
            self::WOODEN_REVERSER_ROLLER_COASTER => OpenRCT2RideType::REVERSER_ROLLER_COASTER,
            self::HEARTLINE_TWISTER_ROLLER_COASTER => OpenRCT2RideType::HEARTLINE_TWISTER_COASTER,
            self::MINIATURE_GOLF => OpenRCT2RideType::MINI_GOLF,
            self::TYPE_44 => OpenRCT2RideType::_50,
            self::ROTO_DROP => OpenRCT2RideType::ROTO_DROP,
            self::FLYING_SAUCERS => OpenRCT2RideType::FLYING_SAUCERS,
            self::CROOKED_HOUSE => OpenRCT2RideType::CROOKED_HOUSE,
            self::CYCLE_RAILWAY => OpenRCT2RideType::MONORAIL_CYCLES,
            self::SUSPENDED_LOOPING_ROLLER_COASTER => OpenRCT2RideType::COMPACT_INVERTED_COASTER,
            self::WATER_COASTER => OpenRCT2RideType::WATER_COASTER,
            self::AIR_POWERED_VERTICAL_COASTER => OpenRCT2RideType::AIR_POWERED_VERTICAL_COASTER,
            self::INVERTED_WILD_MOUSE_COASTER => OpenRCT2RideType::INVERTED_HAIRPIN_COASTER,
            self::JET_SKIS => OpenRCT2RideType::BOAT_HIRE,
            self::T_SHIRT_STALL => OpenRCT2RideType::SHOP,
            self::RAFT_RIDE => OpenRCT2RideType::RIVER_RAFTS,
            self::DOUGHNUT_SHOP => OpenRCT2RideType::FOOD_STALL,
            self::ENTERPRISE => OpenRCT2RideType::ENTERPRISE,
            self::COFFEE_SHOP => OpenRCT2RideType::DRINK_STALL,
            self::FRIED_CHICKEN_STALL => OpenRCT2RideType::FOOD_STALL,
            self::LEMONADE_STALL => OpenRCT2RideType::DRINK_STALL,
        };
    }

    public function isFlatRide(): bool
    {
        return match ($this)
        {
            RCT1RideType::SPIRAL_SLIDE => true,
            RCT1RideType::DODGEMS => true,
            RCT1RideType::SWINGING_SHIP => true,
            RCT1RideType::SWINGING_INVERTER_SHIP => true,
            RCT1RideType::MERRY_GO_ROUND => true,
            RCT1RideType::FERRIS_WHEEL => true,
            RCT1RideType::MOTION_SIMULATOR => true,
            RCT1RideType::_3D_CINEMA => true,
            RCT1RideType::TOP_SPIN => true,
            RCT1RideType::SPACE_RINGS => true,
            RCT1RideType::TWIST => true,
            RCT1RideType::HAUNTED_HOUSE => true,
            RCT1RideType::CIRCUS => true,
            RCT1RideType::FLYING_SAUCERS => true,
            RCT1RideType::CROOKED_HOUSE => true,
            RCT1RideType::ENTERPRISE => true,
            default => false,
        };
    }
}
