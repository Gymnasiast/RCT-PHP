<?php
declare(strict_types=1);

namespace RCTPHP\RCT2\TrackDesign;

use RCTPHP\OpenRCT2\RideType;
use RCTPHP\OpenRCT2\Track\TrackElementType;
use RCTPHP\RCT1\RideType as RCT1RideType;
use RCTPHP\RCT2\SeatRotation;

final class TrackElement
{
    private const CHAIN_LIFT = 0b1000_0000;
    private const INVERTED = 0b0100_0000;
    private const COLOUR_SCHEME = 0b0011_0000;
    private const SPEED_OR_ROTATION = 0b0000_1111;

    public function __construct(
        public readonly TrackElementType $trackPiece,
        public readonly bool $hasChain,
        public readonly bool $isInverted,
        public int $colorScheme,
        public int $speed,
        public SeatRotation $seatRotation,
    ) {
    }

    public static function fromTD4Bytes(RCT1RideType $rideType, int $firstByte, int $secondByte): self
    {
        $trackPiece = TrackElementType::fromTD4($rideType, $firstByte);
        $hasChain = (bool)($secondByte & self::CHAIN_LIFT);
        $inverted = (bool)($secondByte & self::INVERTED);
        $colorScheme = ($secondByte & self::COLOUR_SCHEME) >> 4;
        $speed = $secondByte & self::SPEED_OR_ROTATION;
        $seatRotation = SeatRotation::NONE;

        $hasSpeedSetting = $trackPiece === TrackElementType::Brakes || $trackPiece === TrackElementType::Booster;
        if (!$hasSpeedSetting)
        {
            $speed = 0;
        }

        return new self($trackPiece, $hasChain, $inverted, $colorScheme, $speed, $seatRotation);
    }

    public static function fromTD6Bytes(RideType $rideType, int $firstByte, int $secondByte, bool $isTD7): self
    {
        $trackPiece = TrackElementType::fromTD6($rideType, $firstByte);
        $hasChain = (bool)($secondByte & self::CHAIN_LIFT);
        $inverted = (bool)($secondByte & self::INVERTED);
        $colorScheme = ($secondByte & self::COLOUR_SCHEME) >> 4;
        $speedOrRotation = $secondByte & self::SPEED_OR_ROTATION;
        $speed = 0;
        $seatRotation = SeatRotation::NONE;

        // Vanilla RCT2 only supports this on these two, OpenRCT2 supports it on a few additional pieces.
        $hasSpeedSettingInVanilla = $trackPiece === TrackElementType::Brakes || $trackPiece === TrackElementType::Booster;
        $hasSpeedSettingInOpenRCT2 = $trackPiece->hasSpeedSetting();

        if ($hasSpeedSettingInVanilla || ($hasSpeedSettingInOpenRCT2 && $isTD7))
        {
            $speed = $speedOrRotation << 1;
        }
        else
        {
            $seatRotation = SeatRotation::from($speedOrRotation);
            if ($hasSpeedSettingInOpenRCT2)
            {
                $speed = 2;
            }
        }

        return new self($trackPiece, $hasChain, $inverted, $colorScheme, $speed, $seatRotation);
    }
}
