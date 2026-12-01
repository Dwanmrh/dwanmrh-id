<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AturBahasa
{
    /**
     * Bahasa yang tersedia di website.
     *
     * @var list<string>
     */
    public const DIDUKUNG = ['id', 'en'];

    /**
     * Pakai bahasa yang dipilih pengunjung. Kalau belum memilih,
     * tebak dari bahasa browser, lalu jatuh ke bawaan aplikasi.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $bahasa = $request->session()->get('bahasa')
            ?? $request->getPreferredLanguage(self::DIDUKUNG);

        if (in_array($bahasa, self::DIDUKUNG, true)) {
            app()->setLocale($bahasa);
        }

        return $next($request);
    }
}
