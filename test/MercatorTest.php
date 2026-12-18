<?php

use PHPUnit\Framework\TestCase;
use proj4php\Point;
use proj4php\Proj;
use proj4php\Proj4php;

class MercatorTest extends TestCase
{
    /**
     * With a latitude of true scale on a sphere, the forward transform multiplies by cos(lat_ts)
     * and the inverse has to divide by it.
     */
    public function testSphericalMercatorWithLatTsRoundTrip()
    {
        $proj4 = new Proj4php();
        $geo = new Proj('+proj=longlat +a=6378137 +b=6378137 +no_defs', $proj4);
        $merc = new Proj('+proj=merc +lat_ts=40 +a=6378137 +b=6378137 +units=m +no_defs', $proj4);

        $xy = $proj4->transform($merc, new Point(8.61, 49.72, $geo));
        $this->assertEqualsWithDelta(6378137 * cos(deg2rad(40)) * deg2rad(8.61), $xy->x, 1e-6);
        $this->assertEqualsWithDelta(
            6378137 * cos(deg2rad(40)) * log(tan(M_PI / 4 + deg2rad(49.72) / 2)),
            $xy->y,
            1e-6
        );

        $lonlat = $proj4->transform($geo, new Point($xy->x, $xy->y, $merc));
        $this->assertEqualsWithDelta(8.61, $lonlat->x, 1e-9);
        $this->assertEqualsWithDelta(49.72, $lonlat->y, 1e-9);
    }
}
