{{-- Versi ikon = waktu ubah berkasnya. Setiap kali ikon diganti dan di-upload, alamatnya ikut berubah, jadi browser otomatis mengambil yang baru. --}}
@php
    $versiIkon = fn (string $berkas) => is_file(public_path($berkas)) ? filemtime(public_path($berkas)) : 1;
@endphp
<link rel="icon" href="/favicon.ico?v={{ $versiIkon('favicon.ico') }}" sizes="any">
<link rel="icon" href="/favicon.svg?v={{ $versiIkon('favicon.svg') }}" type="image/svg+xml">
<link rel="apple-touch-icon" href="/apple-touch-icon.png?v={{ $versiIkon('apple-touch-icon.png') }}">
