<?php

namespace App\Support;

/** Foto ilustrasi per kategori: public/img/<slug-kategori>.jpg */
class Photo
{
    public static function url(string $key): ?string
    {
        return is_file(public_path("img/$key.jpg")) ? asset("img/$key.jpg") : null;
    }
}
