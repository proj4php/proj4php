<?php

use PHPUnit\Framework\TestCase;
use proj4php\Point;
use proj4php\Proj;
use proj4php\Proj4php;

/**
 * Equidistant Conic, checked against PROJ.
 */
class EquidistantConicTest extends TestCase
{
    /**
     * @dataProvider definitions
     */
    public function testForwardAndInverse(string $parallels, string $shape, float $lon, float $lat, float $x, float $y)
    {
        $proj4 = new Proj4php();
        $geo = new Proj("+proj=longlat $shape +no_defs", $proj4);
        $eqdc = new Proj("+proj=eqdc $parallels $shape +units=m +no_defs", $proj4);

        $xy = $proj4->transform($eqdc, new Point($lon, $lat, $geo));
        $this->assertEqualsWithDelta($x, $xy->x, 1e-3);
        $this->assertEqualsWithDelta($y, $xy->y, 1e-3);

        $lonlat = $proj4->transform($geo, new Point($x, $y, $eqdc));
        $this->assertEqualsWithDelta($lon, $lonlat->x, 1e-8);
        $this->assertEqualsWithDelta($lat, $lonlat->y, 1e-8);
    }

    public function definitions(): array
    {
        return [
            'USA contiguous (ESRI:102005)' => ['+lat_1=33 +lat_2=45 +lat_0=39 +lon_0=-96', '+ellps=GRS80', -105, 40, -763188.392095, 148710.279978],
            'southern hemisphere' => ['+lat_1=-20 +lat_2=-40 +lat_0=-30 +lon_0=20', '+ellps=GRS80', 25, -33, 460551.307595, -342634.467204],
            'sphere' => ['+lat_1=33 +lat_2=45 +lat_0=39 +lon_0=-96', '+a=6371000 +b=6371000', -105, 40, -761263.053425, 148783.423187],
            'equal parallels' => ['+lat_1=40 +lat_2=40 +lat_0=39 +lon_0=-96', '+ellps=GRS80', -105, 42, -744851.642784, 370768.277447],
        ];
    }
}
