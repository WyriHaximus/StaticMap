<?php

declare(strict_types=1);

/*
 * This file is part of StaticMap.
 *
 * © 2012 Cees-Jan Kiewiet
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace WyriHaximus\StaticMap;

/** @api */
final readonly class LatLng
{
    public float $lat;

    public float $lng;

    public function __construct(float $lat, float $lng)
    {
        $this->lat = $this->sanitized($lat, -90, 90);
        $this->lng = $this->sanitized($lng, -180, 180);
    }

    /**
     * Clamp a coordinate to the given range.
     *
     * @param  float $value      Coordinate to constrain.
     * @param  float $rangeBegin Lower bound.
     * @param  float $rangeEnd   Upper bound.
     */
    private function sanitized(float $value, float $rangeBegin, float $rangeEnd): float
    {
        if ($value >= $rangeBegin && $rangeEnd >= $value) {
            return $value;
        }

        if ($value < $rangeBegin) {
            return $rangeBegin;
        }

        return $rangeEnd;
    }
}
