@php
    $p = config('portofolio');
    $adaCv = filled($p['cv']) && file_exists(public_path($p['cv']));
    $nadaLabel = [
        'live' => 'bg-[#DDEFE4] text-[#1D5A3A]',
        'cokelat' => 'bg-[#F1E6DA] text-[#6B4228]',
        'navy' => 'bg-[#E6E9F0] text-[#2B3A5E]',
        'garis' => 'border border-dashed border-[#5A6A92] text-[#C9CFDB]',
    ];
@endphp
<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ $p['nama'] }} · {{ $p['peran'] }}</title>
        <meta name="description" content="Portofolio {{ $p['nama'] }}, {{ $p['peran'] }}. Proyek, keahlian, dan kontak.">
        <meta name="theme-color" content="#16213A">

        <link rel="icon" href="/favicon.ico" sizes="any">
        <link rel="icon" href="/favicon.svg" type="image/svg+xml">
        <link rel="apple-touch-icon" href="/apple-touch-icon.png">

        @fonts
        @vite(['resources/css/app.css'])
    </head>
    <body class="bg-krem font-sans text-navy antialiased">
        <a href="#isi" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-50 focus:rounded-full focus:bg-navy focus:px-4 focus:py-2 focus:text-white">Langsung ke isi</a>

        <header id="atas" class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-x-6 gap-y-2 px-6 py-5">
            <a href="#atas" class="inline-flex min-h-11 items-center font-display text-2xl font-bold">dwanmrh<span class="text-marun">.id</span></a>
            <nav class="flex flex-wrap items-center gap-x-5" aria-label="Navigasi utama">
                <a href="#proyek" class="inline-flex min-h-11 items-center text-[15px] font-medium hover:text-marun">Proyek</a>
                <a href="#keahlian" class="inline-flex min-h-11 items-center text-[15px] font-medium hover:text-marun">Keahlian</a>
                <a href="#pencapaian" class="inline-flex min-h-11 items-center text-[15px] font-medium hover:text-marun">Pencapaian</a>
                <a href="#kontak" class="inline-flex min-h-11 items-center text-[15px] font-medium hover:text-marun">Kontak</a>
                @if ($adaCv)
                    <a href="{{ asset($p['cv']) }}" download class="inline-flex min-h-11 items-center rounded-full border-[1.5px] border-marun px-[18px] text-[15px] font-semibold text-marun transition hover:bg-marun hover:text-white">Unduh CV</a>
                @endif
            </nav>
        </header>

        <main id="isi">
            {{-- Perkenalan --}}
            <section class="mx-auto flex max-w-6xl flex-wrap items-center gap-12 px-6 pb-16 pt-10">
                <div class="flex min-w-0 flex-[1_1_480px] flex-col items-start gap-[22px]">
                    <span class="inline-flex items-center gap-2 rounded-full border border-garis bg-white px-4 py-2 text-sm font-medium text-teks">
                        <span class="size-2 rounded-full bg-[#2F7D4F]" aria-hidden="true"></span>{{ $p['terbuka_untuk'] }}
                    </span>
                    <h1 class="font-display text-[clamp(2.4rem,5.2vw,4rem)] font-bold leading-[1.06] tracking-[-0.02em]">
                        Halo, saya {{ $p['panggilan'] }}. Saya membangun aplikasi web <span class="text-marun">dari ide sampai online</span>.
                    </h1>
                    <p class="max-w-[580px] text-lg leading-relaxed text-teks">Full-stack web developer dan system analyst dari Sukabumi. Saya suka memegang sistem dari awal: memahami alur kerjanya, merancang database, membangun aplikasinya, lalu memastikan semuanya jalan di server.</p>
                    <div class="flex flex-wrap gap-3">
                        <a href="#proyek" class="inline-flex min-h-[52px] items-center gap-2 rounded-full bg-marun px-[26px] font-semibold text-white transition hover:bg-[#651726]">
                            Lihat proyek saya
                            <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                        </a>
                        <a href="#kontak" class="inline-flex min-h-[52px] items-center rounded-full border-[1.5px] border-navy bg-white px-[26px] font-semibold transition hover:bg-navy hover:text-white">Yuk, ngobrol</a>
                    </div>
                    <dl class="mt-2 grid w-full grid-cols-[repeat(auto-fit,minmax(130px,1fr))] gap-3">
                        @foreach ($p['angka'] as $angka)
                            <div class="rounded-[14px] border border-garis bg-white px-4 py-3.5">
                                <dt class="sr-only">{{ $angka['keterangan'] }}</dt>
                                <dd class="font-display text-2xl font-bold">{{ $angka['nilai'] }}</dd>
                                <dd class="mt-0.5 text-[13px] text-redup" aria-hidden="true">{{ $angka['keterangan'] }}</dd>
                            </div>
                        @endforeach
                    </dl>
                </div>

                <div class="min-w-0 flex-[1_1_340px] rounded-[20px] bg-navy p-5 text-krem shadow-[0_24px_48px_-24px_rgba(22,33,58,.45)]">
                    <div class="mb-4 flex items-center gap-3">
                        <span class="flex gap-1.5" aria-hidden="true">
                            <span class="size-2.5 rounded-full bg-[#3B4766]"></span><span class="size-2.5 rounded-full bg-[#3B4766]"></span><span class="size-2.5 rounded-full bg-[#3B4766]"></span>
                        </span>
                        <span class="flex-1 rounded-full bg-navy-muda px-4 py-2 text-sm text-pucat">dwanmrh.id</span>
                    </div>
                    <p class="mb-1 font-display font-medium">Satu rumah, banyak aplikasi</p>
                    <p class="mb-2.5 text-sm leading-normal text-pucat">Setiap aplikasi buatan saya punya alamatnya sendiri di sini.</p>
                    <ul>
                        @foreach ($p['aplikasi_pribadi'] as $app)
                            <li class="flex flex-wrap items-center justify-between gap-2 border-t border-[#2B3A5E] px-1 py-3.5">
                                <span><b>{{ $app['subdomain'] }}</b><span class="text-pucat">.dwanmrh.id</span></span>
                                <span class="rounded-full px-3 py-1 text-[13px] font-semibold {{ $app['url'] ? $nadaLabel['live'] : $nadaLabel['cokelat'] }}">{{ $app['url'] ? 'Aktif' : $app['status'] }}</span>
                            </li>
                        @endforeach
                        <li class="flex flex-wrap items-center justify-between gap-2 border-t border-[#2B3A5E] px-1 py-3.5">
                            <span class="text-pucat">aplikasi berikutnya</span>
                            <span class="rounded-full px-3 py-1 text-[13px] {{ $nadaLabel['garis'] }}">Lagi diracik</span>
                        </li>
                    </ul>
                </div>
            </section>

            {{-- Proyek --}}
            <section id="proyek" class="mx-auto max-w-6xl scroll-mt-6 px-6 pb-[72px] pt-10">
                <p class="mb-2 text-[13px] font-semibold uppercase tracking-[.12em] text-cokelat">Proyek pribadi</p>
                <h2 class="mb-2 font-display text-[clamp(1.75rem,3.5vw,2.5rem)] font-bold leading-tight">Aplikasi buatan sendiri</h2>
                <p class="mb-7 max-w-[640px] leading-relaxed text-teks">Berawal dari masalah kecil yang sering saya dan teman-teman alami sendiri.</p>

                @foreach ($p['aplikasi_pribadi'] as $app)
                    <article class="mb-5 flex flex-wrap items-center gap-8 rounded-[20px] bg-navy p-8 text-krem">
                        <div class="flex min-w-0 flex-[1_1_360px] flex-col items-start gap-3.5">
                            <span class="rounded-full px-3 py-1 text-[13px] font-semibold {{ $app['url'] ? $nadaLabel['live'] : $nadaLabel['cokelat'] }}">{{ $app['url'] ? 'Aktif · bisa dicoba' : $app['status'] }}</span>
                            <h3 class="font-display text-[32px] font-bold">{{ $app['nama'] }}</h3>
                            <p class="text-[17px] leading-relaxed text-[#E6E9F0]">{{ $app['deskripsi'] }}</p>
                            <p class="text-sm text-pucat">{{ $app['teknologi'] }}</p>
                            @if ($app['url'])
                                <a href="{{ $app['url'] }}" target="_blank" rel="noopener" class="inline-flex min-h-12 items-center gap-2 rounded-full bg-krem px-6 font-semibold text-navy transition hover:bg-white">
                                    Coba {{ $app['nama'] }}
                                    <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 17 17 7M8 7h9v9"/></svg>
                                </a>
                            @endif
                        </div>
                        {{-- Ganti dengan <img> screenshot setelah tersedia di public/gambar/ --}}
                        <div class="flex min-h-[220px] min-w-0 flex-[1_1_280px] items-center justify-center rounded-2xl border-[1.5px] border-dashed border-[#5A6A92] p-6 text-center text-pucat">Screenshot {{ $app['nama'] }} menyusul</div>
                    </article>
                @endforeach

                <article class="mb-16 rounded-2xl border-[1.5px] border-dashed border-[#BFB4A3] px-[26px] py-[22px]">
                    <h3 class="mb-1.5 font-display text-xl font-bold text-redup">Aplikasi berikutnya</h3>
                    <p class="text-[15px] leading-relaxed text-redup">Masih dalam tahap ide dan riset. Nantikan, ya.</p>
                </article>

                <p class="mb-2 text-[13px] font-semibold uppercase tracking-[.12em] text-cokelat">Proyek pilihan</p>
                <h2 class="mb-2 font-display text-[clamp(1.5rem,3vw,2rem)] font-bold leading-tight">Dari magang, skripsi, sampai kerja tim</h2>
                <p class="mb-6 max-w-[660px] leading-relaxed text-teks">Sistem yang saya bangun untuk lembaga dan perkuliahan. Data pribadi di setiap tangkapan layar sudah disamarkan.</p>
                <div class="grid gap-5 md:grid-cols-2">
                    @foreach ($p['proyek'] as $proyek)
                        <article class="flex flex-col items-start gap-2.5 rounded-2xl border border-garis bg-white p-6">
                            <div class="flex flex-wrap gap-1.5">
                                @foreach ($proyek['label'] as $label)
                                    <span class="rounded-full px-3 py-1 text-[13px] font-semibold {{ $nadaLabel[$label['nada']] }}">{{ $label['teks'] }}</span>
                                @endforeach
                            </div>
                            <h3 class="font-display text-[21px] font-bold">{{ $proyek['judul'] }}</h3>
                            <p class="text-[15px] leading-relaxed text-teks">{{ $proyek['deskripsi'] }}</p>
                            <p class="text-sm text-redup">{{ $proyek['teknologi'] }}</p>
                        </article>
                    @endforeach
                </div>
                <p class="mt-5 text-[15px] leading-relaxed text-teks">Sedang dikembangkan juga: aplikasi internal untuk pengelolaan data siswa dan nilai. Selebihnya ada di <a href="https://github.com/{{ $p['kontak']['github'] }}" target="_blank" rel="noopener" class="font-semibold text-marun underline-offset-4 hover:underline">github.com/{{ $p['kontak']['github'] }}</a>.</p>
            </section>

            {{-- Keahlian --}}
            <section id="keahlian" class="scroll-mt-6 bg-navy text-krem">
                <div class="mx-auto max-w-6xl px-6 py-[72px]">
                    <p class="mb-2 text-[13px] font-semibold uppercase tracking-[.12em] text-[#D9B99B]">Keahlian</p>
                    <h2 class="mb-8 font-display text-[clamp(1.75rem,3.5vw,2.5rem)] font-bold leading-tight">Alat tempur sehari-hari</h2>
                    <div class="grid grid-cols-[repeat(auto-fit,minmax(min(100%,250px),1fr))] gap-8">
                        @foreach ($p['keahlian'] as $grup)
                            <div>
                                <h3 class="mb-3 text-[15px] font-normal text-pucat">{{ $grup['judul'] }}</h3>
                                <ul class="flex flex-wrap gap-2">
                                    @foreach ($grup['item'] as $item)
                                        <li class="rounded-full border bg-navy-muda px-3.5 py-2 text-[15px] {{ $grup['sedang_belajar'] ? 'border-dashed border-[#5A6A92]' : 'border-[#3B4766]' }}">{{ $item }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>

            {{-- Pencapaian --}}
            <section id="pencapaian" class="mx-auto max-w-6xl scroll-mt-6 px-6 pb-6 pt-[72px]">
                <p class="mb-2 text-[13px] font-semibold uppercase tracking-[.12em] text-cokelat">Pencapaian</p>
                <h2 class="mb-7 font-display text-[clamp(1.75rem,3.5vw,2.5rem)] font-bold leading-tight">Sertifikasi, publikasi, dan penghargaan</h2>
                <ul class="grid grid-cols-[repeat(auto-fit,minmax(min(100%,250px),1fr))] gap-4">
                    @foreach ($p['pencapaian'] as $capaian)
                        <li class="rounded-2xl border border-garis bg-white p-[22px]">
                            <p class="mb-1.5 font-semibold">{{ $capaian['judul'] }}</p>
                            <p class="text-sm leading-normal text-redup">{{ $capaian['keterangan'] }}</p>
                        </li>
                    @endforeach
                </ul>
            </section>

            {{-- Tentang --}}
            <section id="tentang" class="mx-auto flex max-w-6xl flex-wrap gap-12 px-6 pb-10 pt-16">
                <div class="min-w-0 flex-[1_1_420px]">
                    <p class="mb-2 text-[13px] font-semibold uppercase tracking-[.12em] text-cokelat">Tentang saya</p>
                    <h2 class="mb-4 font-display text-[clamp(1.75rem,3.5vw,2.5rem)] font-bold leading-tight">Senang kalau aplikasinya benar-benar membantu</h2>
                    <p class="mb-4 text-[17px] leading-[1.7] text-teks">Saya {{ $p['nama'] }}, lulusan Teknologi Informasi Universitas Muhammadiyah Yogyakarta tahun 2026. Paling semangat kalau bisa mengubah pekerjaan yang ribet dan manual jadi beberapa klik saja, seperti yang saya lakukan di SIPKKJ.</p>
                    <p class="text-[17px] leading-[1.7] text-teks">Di luar ngoding, saya biasanya ngopi, main bulu tangkis, nonton bola, atau sesekali main game.</p>
                </div>
                {{-- Ganti dengan <img src="/gambar/ridwan.jpg"> setelah foto tersedia --}}
                <div class="flex min-h-[260px] min-w-0 flex-[1_1_280px] items-center justify-center rounded-[20px] border-[1.5px] border-dashed border-[#BFB4A3] p-6 text-center text-redup">Foto menyusul</div>
            </section>

            {{-- Kontak --}}
            <section id="kontak" class="mx-auto max-w-6xl scroll-mt-6 px-6 pb-20 pt-10">
                <div class="flex flex-wrap gap-10 rounded-3xl border border-garis bg-white p-6 sm:p-10">
                    <div class="min-w-0 flex-[1_1_340px]">
                        <p class="mb-2 text-[13px] font-semibold uppercase tracking-[.12em] text-cokelat">Kontak</p>
                        <h2 class="mb-3 font-display text-[clamp(1.75rem,3.5vw,2.5rem)] font-bold leading-tight">Yuk, ngobrol</h2>
                        <p class="text-[17px] leading-relaxed text-teks">Mau menawarkan pekerjaan, ajak kolaborasi, atau sekadar tanya soal aplikasi? Pintu saya selalu terbuka.</p>
                    </div>
                    <div class="flex min-w-0 flex-[1_1_340px] flex-col gap-3">
                        @php
                            $kontak = array_filter([
                                ['Email', $p['kontak']['email'], 'mailto:'.$p['kontak']['email']],
                                $p['kontak']['whatsapp'] ? ['WhatsApp', 'Chat langsung', 'https://wa.me/'.$p['kontak']['whatsapp']] : null,
                                ['LinkedIn', $p['kontak']['linkedin'], 'https://www.linkedin.com/in/'.$p['kontak']['linkedin']],
                                ['GitHub', $p['kontak']['github'], 'https://github.com/'.$p['kontak']['github']],
                            ]);
                        @endphp
                        @foreach ($kontak as [$label, $teks, $tautan])
                            <a href="{{ $tautan }}" @unless (str_starts_with($tautan, 'mailto:')) target="_blank" rel="noopener" @endunless class="flex min-h-[52px] flex-wrap items-center gap-x-3 gap-y-1 rounded-[14px] border border-garis px-5 py-2 font-medium transition hover:border-navy">
                                {{ $label }}<span class="ml-auto break-all text-redup">{{ $teks }}</span>
                            </a>
                        @endforeach
                    </div>
                </div>
            </section>
        </main>

        <footer class="mx-auto flex max-w-6xl flex-wrap justify-between gap-2 border-t border-garis px-6 pb-10 pt-6 text-sm text-redup">
            <span>© {{ now()->year }} {{ $p['nama'] }}</span>
            <span>dwanmrh.id</span>
        </footer>
    </body>
</html>
