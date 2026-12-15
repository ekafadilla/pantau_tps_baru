<?php

namespace App\Rules;

use App\Services\WilayahIndramayuService;
use Closure;
use Illuminate\Contracts\Validation\DataAwareRule;
use Illuminate\Contracts\Validation\ValidationRule;

class DalamWilayahLayanan implements ValidationRule, DataAwareRule
{
    private array $data = [];

    public function __construct(private string $sumbu)
    {
    }

    public function setData(array $data)
    {
        $this->data = $data;

        return $this;
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        // Pemeriksaan koordinat cukup dilakukan satu kali.
        if ($this->sumbu !== 'lat') {
            return;
        }

        $lat = $this->data['latitude'] ?? null;
        $lng = $this->data['longitude'] ?? null;

        if (
            $lat === null || $lat === '' ||
            $lng === null || $lng === '' ||
            !is_numeric($lat) ||
            !is_numeric($lng)
        ) {
            return;
        }

        $beradaDiWilayah = app(WilayahIndramayuService::class)
            ->beradaDiIndramayu((float) $lat, (float) $lng);

        if (!$beradaDiWilayah) {
            $fail(
                'Lokasi GPS berada di luar wilayah layanan Kabupaten Indramayu.'
            );
        }
    }
}
