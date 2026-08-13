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

    /**
     * Decodes an encoded Polyline string into an array of points.
     *
     * @param string $encoded
     * @return array<array{0: float, 1: float}> [[lat, lng], [lat, lng], ...]
     */
    public static function decode(string $encoded): array
    {
        $length = strlen($encoded);
        $index = 0;
        $points = [];
        $lat = 0;
        $lng = 0;

        while ($index < $length) {
            // Decodifica la variación (delta) de Latitud
            $lat += self::decodeValue($encoded, $index);
            // Decodifica la variación (delta) de Longitud
            $lng += self::decodeValue($encoded, $index);

            // Redondeamos a 5 decimales para evitar pequeñas imprecisiones del punto flotante en PHP
            $points[] = [
                round($lat / 1e5, 5),
                round($lng / 1e5, 5),
            ];
        }

        return $points;
    }

    private static function decodeValue(string $encoded, int &$index): int
    {
        $result = 0;
        $shift = 0;

        do {
            if ($index >= strlen($encoded)) {
                break;
            }

            $byte = ord($encoded[$index++]) - 63;
            $result |= ($byte & 0x1f) << $shift;
            $shift += 5;
        } while ($byte >= 0x20);

        // Reinvierte el operador bitwise (Zigzag decoding)
        return ($result & 1) ? ~($result >> 1) : ($result >> 1);
    }

}
