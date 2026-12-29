<?php

namespace App\Support;

/** Latar ikon Kota Surakarta: foto sendiri di public/img/solo, lalu Wikimedia Commons. */
class Slides
{
    private const COMMONS = [
        'Keraton Surakarta' => 'Keraton Surakarta.jpg',
        'Pasar Gede' => 'Pasar Gede Solo 2.jpg',
        'Benteng Vastenburg' => 'Gerbang Depan Vastenburg.jpg',
        'Patung Slamet Riyadi' => 'Patung Slamet Riyadi 2009 Bennylin 05.jpg',
        'Balai Kota Surakarta' => 'Batik Solo Trans melintas di Balai Kota Surakarta.jpg',
        'Jalan Slamet Riyadi' => 'Jalan Slamet Riyadi Solo Waktu Malam.jpg',
    ];

    public static function all(): array
    {
        // Kalau ada foto sendiri di public/img/solo, hanya itu yang dipakai.
        $own = glob(public_path('img/solo/*.{jpg,jpeg,png,webp,JPG,PNG}'), GLOB_BRACE) ?: [];
        if ($own) {
            natsort($own);

            return array_values(array_map(fn ($f) => ['src' => asset('img/solo/'.rawurlencode(basename($f)))], $own));
        }
        $slides = [];
        if ($hero = Photo::url('hero')) {
            $slides[] = ['src' => $hero, 'name' => 'Surakarta', 'source' => null];
        }
        foreach (glob(public_path('img/solo/*.{jpg,jpeg,png,webp}'), GLOB_BRACE) ?: [] as $file) {
            $name = ucwords(str_replace(['-', '_'], ' ', pathinfo($file, PATHINFO_FILENAME)));
            $slides[] = ['src' => asset('img/solo/'.rawurlencode(basename($file))), 'name' => $name, 'source' => null];
        }
        foreach (self::COMMONS as $name => $title) {
            $slides[] = [
                'src' => 'https://commons.wikimedia.org/wiki/Special:FilePath/'.rawurlencode($title).'?width=1600',
                'name' => $name,
                'source' => 'https://commons.wikimedia.org/wiki/File:'.rawurlencode(str_replace(' ', '_', $title)),
            ];
        }

        return $slides;
    }
}
