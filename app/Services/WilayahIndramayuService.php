<?php

namespace App\Services;

class WilayahIndramayuService
{
    private array $polygons;

    public function __construct()
    {
        $path = storage_path('app/geodata/indramayu.geojson');

        if (!is_file($path)) {
            throw new \RuntimeException(
                'Data batas wilayah Kabupaten Indramayu tidak ditemukan.'
            );
        }

        $geojson = json_decode(
            file_get_contents($path),
            true,
            512,
            JSON_THROW_ON_ERROR
        );

        $geometry = $geojson['features'][0]['geometry'] ?? null;

        if (
            !is_array($geometry) ||
            ($geometry['type'] ?? null) !== 'MultiPolygon'
        ) {
            throw new \RuntimeException(
                'Format geometri batas wilayah Indramayu tidak valid.'
            );
        }

        $this->polygons = $geometry['coordinates'];
    }

    public function beradaDiIndramayu(float $lat, float $lng): bool
    {
        foreach ($this->polygons as $polygon) {
            if (empty($polygon[0])) {
                continue;
            }

            // Cek apakah titik berada di dalam batas luar.
            if (!$this->titikDalamRing($lng, $lat, $polygon[0])) {
                continue;
            }

            // Cek apakah titik berada di dalam lubang poligon.
            $beradaDalamLubang = false;

            foreach (array_slice($polygon, 1) as $lubang) {
                if ($this->titikDalamRing($lng, $lat, $lubang, false)) {
                    $beradaDalamLubang = true;
                    break;
                }
            }

            if (!$beradaDalamLubang) {
                return true;
            }
        }

        return false;
    }

    private function titikDalamRing(
        float $x,
        float $y,
        array $ring,
        bool $batasDianggapDalam = true
    ): bool {
        $inside = false;
        $jumlah = count($ring);

        for ($i = 0, $j = $jumlah - 1; $i < $jumlah; $j = $i++) {
            $xi = (float) $ring[$i][0];
            $yi = (float) $ring[$i][1];
            $xj = (float) $ring[$j][0];
            $yj = (float) $ring[$j][1];

            if ($this->titikPadaGaris($x, $y, $xi, $yi, $xj, $yj)) {
                return $batasDianggapDalam;
            }

            $memotong = (($yi > $y) !== ($yj > $y))
                && ($x < ($xj - $xi) * ($y - $yi) / ($yj - $yi) + $xi);

            if ($memotong) {
                $inside = !$inside;
            }
        }

        return $inside;
    }

    private function titikPadaGaris(
        float $x,
        float $y,
        float $x1,
        float $y1,
        float $x2,
        float $y2
    ): bool {
        $cross = ($y - $y1) * ($x2 - $x1)
            - ($x - $x1) * ($y2 - $y1);

        if (abs($cross) > 0.000000001) {
            return false;
        }

        return $x >= min($x1, $x2) - 0.000000001
            && $x <= max($x1, $x2) + 0.000000001
            && $y >= min($y1, $y2) - 0.000000001
            && $y <= max($y1, $y2) + 0.000000001;
    }
}
