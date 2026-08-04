<?php

namespace App\Support;

class PolylineEncoder
{
    /**
     * @param array<array{0: float, 1: float}> $points  [[lat, lng], [lat, lng], ...]
     */
    public static function encode(array $points): string
    {
        $prevLat = 0;
        $prevLng = 0;
        $result = '';

        foreach ($points as [$lat, $lng]) {
            $lat5 = (int) round($lat * 1e5);
            $lng5 = (int) round($lng * 1e5);

            $result .= self::encodeValue($lat5 - $prevLat);
            $result .= self::encodeValue($lng5 - $prevLng);

            $prevLat = $lat5;
            $prevLng = $lng5;
        }

        return $result;
    }

    private static function encodeValue(int $value): string
    {
        $value = $value < 0 ? ~($value << 1) : ($value << 1);
        $output = '';

        while ($value >= 0x20) {
            $output .= chr((0x20 | ($value & 0x1f)) + 63);
            $value >>= 5;
        }

        $output .= chr($value + 63);

        return $output;
    }
}
