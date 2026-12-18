@props([
    'markers' => [],
    'filterable' => false,
    'mode' => 'view',        // view | picker | live
    'height' => 360,
    'tombolSaya' => false,   // mode view: tombol "Tunjukkan Lokasi Saya"
    'latInput' => 'latitude',
    'lngInput' => 'longitude',
    'gpsLatInput' => 'gps_latitude',
    'gpsLngInput' => 'gps_longitude',
    'accuracyInput' => 'akurasi_gps',
    'lokasiInput' => 'lokasi',
    'kecamatanInput' => 'kecamatan',
    'reverseGeocodeUrl' => null,
    'pollUrl' => null,       // JSON posisi supir (admin / uptd)
    'shareUrl' => null,      // endpoint kirim posisi (supir)
    'tujuan' => null,        // ['lat' =>, 'lng' =>, 'label' =>]
])

@php
    $konfigPeta = [
        'mode' => $mode,
        'markers' => collect($markers)->values()->all(),
        'filterable' => (bool) $filterable,
        'height' => (int) $height,
        'tombolSaya' => (bool) $tombolSaya,
        'latInput' => $latInput,
        'lngInput' => $lngInput,
        'gpsLatInput' => $gpsLatInput,
        'gpsLngInput' => $gpsLngInput,
        'accuracyInput' => $accuracyInput,
        'lokasiInput' => $lokasiInput,
        'kecamatanInput' => $kecamatanInput,
        'reverseGeocodeUrl' => $reverseGeocodeUrl,
        'pollUrl' => $pollUrl,
        'shareUrl' => $shareUrl,
        'csrf' => csrf_token(),
        'tujuan' => $tujuan,
    ];
@endphp

@once
    @viteReactRefresh
    @vite(['resources/js/peta.jsx'])
@endonce

{{-- {{ }} meng-escape tanda kutip, jadi isi database tidak bisa merusak atribut --}}
<div data-peta data-config="{{ json_encode($konfigPeta, JSON_UNESCAPED_UNICODE) }}" {{ $attributes }}></div>