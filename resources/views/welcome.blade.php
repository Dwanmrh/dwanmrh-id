@php
    $p = config('portofolio');
    $bahasa = app()->getLocale();
    $adaCv = filled($p['cv']) && file_exists(public_path($p['cv']));
    $nadaLabel = [
        'live' => 'bg-[#DDEFE4] text-[#1D5A3A]',
        'cokelat' => 'bg-[#F1E6DA] text-[#6B4228]',
        'navy' => 'bg-[#E6E9F0] text-[#2B3A5E]',
        'garis' => 'border border-dashed border-[#5A6A92] text-pucat',
    ];
    $menu = [
        'proyek' => __('Proyek'),
        'keahlian' => __('Keahlian'),
        'pencapaian' => __('Pencapaian'),
        'kontak' => __('Kontak'),
    ];
    $alamatAplikasi = array_merge(['dwanmrh.id'], array_map(fn ($app) => $app['subdomain'].'.dwanmrh.id', $p['aplikasi_pribadi']));
@endphp
<!DOCTYPE html>
<html lang="{{ $bahasa }}" class="scroll-smooth">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>dwanmrh.id · {{ $p['peran'] }}</title>
        <meta name="description" content="{{ __('Portofolio :nama, :peran. Proyek, keahlian, dan kontak.', ['nama' => $p['nama'], 'peran' => $p['peran']]) }}">
        <meta name="theme-color" content="#16213A">

        @include('partials.favicon')

        {{-- Pasang tema sebelum halaman tampil supaya tidak berkedip. Kuncinya sama dengan Flux, jadi halaman login ikut. --}}
        <script>
            (() => {
                const tema = localStorage.getItem('flux.appearance');
                const gelap = tema === 'dark' || ((!tema || tema === 'system') && matchMedia('(prefers-color-scheme: dark)').matches);
                document.documentElement.classList.toggle('dark', gelap);
                document.documentElement.classList.add('js');
            })();
        </script>

        @fonts
        @vite(['resources/css/app.css'])
    </head>
    <body class="bg-latar font-sans text-tinta antialiased transition-colors">
        <div data-progres class="fixed left-0 top-0 z-60 h-0.5 w-full origin-left scale-x-0 bg-aksen" aria-hidden="true"></div>
        <a href="#isi" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-50 focus:rounded-full focus:bg-tinta focus:px-4 focus:py-2 focus:text-latar">{{ __('Langsung ke isi') }}</a>

        <header id="atas" data-kepala class="sticky top-0 z-40 border-b border-transparent bg-latar/85 backdrop-blur transition-colors data-tergulir:border-garis">
            <div class="mx-auto flex max-w-6xl items-center justify-between gap-x-6 px-6 py-3">
                <a href="#atas" class="inline-flex min-h-11 items-center gap-2.5 font-display text-2xl font-bold" aria-label="dwanmrh.id">
                    <svg class="size-9 shrink-0" viewBox="0 0 64 64" aria-hidden="true"><rect width="64" height="64" rx="16" class="fill-aksen"/><g class="text-latar" transform="translate(-1 0)"><circle cx="27.5" cy="35.5" r="12.5" fill="none" stroke="currentColor" stroke-width="7"/><path d="M36.5 51.5V15.5a3.5 3.5 0 0 1 7 0V51.5Z" fill="currentColor"/><circle cx="51" cy="48" r="3.5" fill="currentColor" opacity=".7"/></g></svg>
                    <span>dwanmrh<span class="text-aksen">.id</span></span>
                </a>

                <nav class="hidden items-center gap-x-5 lg:flex" aria-label="{{ __('Navigasi utama') }}">
                    @foreach ($menu as $tujuan => $teks)
                        <a href="#{{ $tujuan }}" data-menu="{{ $tujuan }}" class="inline-flex min-h-11 items-center text-[15px] font-medium transition hover:text-aksen aria-current:text-aksen aria-current:underline aria-current:decoration-2 aria-current:underline-offset-8">{{ $teks }}</a>
                    @endforeach
                </nav>

                <div class="flex items-center gap-2">
                    <div class="hidden sm:flex rounded-full border border-garis bg-kartu p-1 text-sm font-semibold" role="group" aria-label="{{ __('Pilih bahasa') }}">
                        @foreach (['id' => 'ID', 'en' => 'EN'] as $kode => $teks)
                            <a href="{{ route('bahasa', $kode) }}" hreflang="{{ $kode }}" lang="{{ $kode }}"
                               @if ($bahasa === $kode) aria-current="true" @endif
                               class="inline-flex min-h-9 min-w-10 items-center justify-center rounded-full px-2.5 transition hover:text-aksen aria-current:bg-tinta aria-current:text-latar aria-current:hover:text-latar">
                                <span class="sr-only">{{ $kode === 'id' ? 'Bahasa Indonesia' : 'English' }}</span><span aria-hidden="true">{{ $teks }}</span>
                            </a>
                        @endforeach
                    </div>
                    <button type="button" data-tombol-tema aria-pressed="false"
                            aria-label="{{ __('Mode gelap') }}" title="{{ __('Ganti mode terang atau gelap') }}"
                            class="inline-flex size-11 items-center justify-center rounded-full border border-garis bg-kartu transition hover:border-tinta">
                        <svg class="size-5 dark:hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8z"/></svg>
                        <svg class="hidden size-5 dark:block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/></svg>
                    </button>
                    @if ($adaCv)
                        <a href="{{ url($p['cv']) }}" download class="hidden min-h-11 items-center rounded-full px-4.5 ring-2 ring-aksen ring-inset text-[15px] font-semibold text-aksen transition hover:bg-aksen hover:text-aksen-isi lg:inline-flex">{{ __('Unduh CV') }}</a>
                    @endif
                    <button type="button" data-tombol-menu aria-expanded="false" aria-controls="menu-seluler" aria-label="{{ __('Menu') }}"
                            class="group inline-flex size-11 items-center justify-center rounded-full border border-garis bg-kartu transition hover:border-tinta lg:hidden">
                        <svg class="size-5 group-aria-expanded:hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
                        <svg class="hidden size-5 group-aria-expanded:block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg>
                    </button>
                </div>
            </div>

            {{-- Menu untuk HP dan tablet, dibuka lewat tombol garis tiga. --}}
            <div id="menu-seluler" hidden class="max-h-[calc(100dvh-4.5rem)] overflow-y-auto border-t border-garis bg-latar lg:hidden">
                <nav class="mx-auto flex max-w-6xl flex-col px-6 py-2" aria-label="{{ __('Navigasi utama') }}">
                    @foreach ($menu as $tujuan => $teks)
                        <a href="#{{ $tujuan }}" data-menu="{{ $tujuan }}" class="flex min-h-13 items-center border-b border-garis text-lg font-medium transition last:border-b-0 hover:text-aksen aria-current:text-aksen">{{ $teks }}</a>
                    @endforeach
                </nav>
                <div class="mx-auto flex max-w-6xl flex-wrap items-center gap-3 px-6 pb-5 pt-1">
                    <div class="flex sm:hidden rounded-full border border-garis bg-kartu p-1 text-sm font-semibold" role="group" aria-label="{{ __('Pilih bahasa') }}">
                        @foreach (['id' => 'ID', 'en' => 'EN'] as $kode => $teks)
                            <a href="{{ route('bahasa', $kode) }}" hreflang="{{ $kode }}" lang="{{ $kode }}"
                               @if ($bahasa === $kode) aria-current="true" @endif
                               class="inline-flex min-h-9 min-w-10 items-center justify-center rounded-full px-2.5 transition hover:text-aksen aria-current:bg-tinta aria-current:text-latar aria-current:hover:text-latar">
                                <span class="sr-only">{{ $kode === 'id' ? 'Bahasa Indonesia' : 'English' }}</span><span aria-hidden="true">{{ $teks }}</span>
                            </a>
                        @endforeach
                    </div>
                    @if ($adaCv)
                        <a href="{{ url($p['cv']) }}" download class="inline-flex min-h-11 flex-1 items-center justify-center rounded-full px-4.5 ring-2 ring-aksen ring-inset text-[15px] font-semibold text-aksen transition hover:bg-aksen hover:text-aksen-isi">{{ __('Unduh CV') }}</a>
                    @endif
                </div>
            </div>
        </header>

        <main id="isi">
            {{-- Perkenalan --}}
            <section class="mx-auto flex max-w-6xl flex-wrap items-center gap-12 px-6 pb-16 pt-10">
                <div class="flex min-w-0 flex-[1_1_480px] flex-col items-start gap-5.5">
                    <span data-muncul class="inline-flex items-center gap-2 rounded-full border border-garis bg-kartu px-4 py-2 text-sm font-medium text-teks">
                        <span class="size-2 shrink-0 rounded-full bg-[#2F7D4F]" aria-hidden="true"></span>{{ __($p['terbuka_untuk']) }}
                    </span>
                    <p data-muncul style="--jeda: 80ms" class="-mb-2 min-h-7 font-display text-lg font-medium text-cokelat">
                        <span class="sr-only">{{ implode(', ', $p['peran_berganti']) }}</span>
                        <span aria-hidden="true" data-ketik="{{ json_encode($p['peran_berganti']) }}">{{ $p['peran_berganti'][0] }}</span><span class="kursor-ketik ml-0.5 inline-block h-5 w-0.5 translate-y-0.5 bg-aksen" aria-hidden="true"></span>
                    </p>
                    <h1 data-muncul style="--jeda: 160ms" class="font-display text-[clamp(2.4rem,5.2vw,4rem)] font-bold leading-[1.06] tracking-[-0.02em]">
                        {{ __('Halo, saya :nama.', ['nama' => $p['panggilan']]) }} {{ __('Saya membangun aplikasi web') }} <span class="text-aksen">{{ __('dari ide sampai online') }}</span>.
                    </h1>
                    <p data-muncul style="--jeda: 240ms" class="max-w-145 text-lg leading-relaxed text-teks">{{ __('Full-stack web developer dan system analyst dari Sukabumi. Saya suka memegang sistem dari awal: memahami alur kerjanya, merancang database, membangun aplikasinya, lalu memastikan semuanya jalan di server.') }}</p>
                    <div data-muncul style="--jeda: 320ms" class="flex flex-wrap gap-3">
                        <a href="#proyek" class="group inline-flex min-h-13 items-center gap-2 rounded-full bg-aksen px-6.5 font-semibold text-aksen-isi transition hover:bg-aksen-tua">
                            {{ __('Lihat proyek saya') }}
                            <svg class="size-4 transition group-hover:translate-x-0.5 motion-reduce:transition-none" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                        </a>
                        <a href="#kontak" class="inline-flex min-h-13 items-center rounded-full bg-kartu px-6.5 font-semibold ring-2 ring-tinta ring-inset transition dark:ring-tinta/75 hover:bg-tinta hover:text-latar">{{ __('Yuk, ngobrol') }}</a>
                    </div>
                    <dl data-muncul style="--jeda: 400ms" class="mt-2 grid w-full grid-cols-[repeat(auto-fit,minmax(130px,1fr))] gap-3">
                        @foreach ($p['angka'] as $angka)
                            <div class="rounded-[14px] border border-garis bg-kartu px-4 py-3.5">
                                <dt class="sr-only">{{ __($angka['keterangan']) }}</dt>
                                <dd class="font-display text-2xl font-bold">{{ __($angka['nilai']) }}</dd>
                                <dd class="mt-0.5 text-[13px] text-redup" aria-hidden="true">{{ __($angka['keterangan']) }}</dd>
                            </div>
                        @endforeach
                    </dl>
                </div>

                <div data-muncul style="--jeda: 300ms" class="min-w-0 flex-[1_1_340px] rounded-[20px] bg-panel p-5 text-krem shadow-[0_24px_48px_-24px_rgba(22,33,58,.45)] dark:ring-1 dark:ring-garis">
                    <div class="mb-4 flex items-center gap-3">
                        <span class="flex gap-1.5" aria-hidden="true">
                            <span class="size-2.5 rounded-full bg-panel-garis"></span><span class="size-2.5 rounded-full bg-panel-garis"></span><span class="size-2.5 rounded-full bg-panel-garis"></span>
                        </span>
                        <span class="flex-1 rounded-full bg-panel-muda px-4 py-2 text-sm text-pucat"><span data-ketik="{{ json_encode($alamatAplikasi) }}">dwanmrh.id</span><span class="kursor-ketik ml-px inline-block h-3.5 w-px translate-y-0.5 bg-pucat" aria-hidden="true"></span></span>
                    </div>
                    <p class="mb-1 font-display font-medium">{{ __('Satu rumah, banyak aplikasi') }}</p>
                    <p class="mb-2.5 text-sm leading-normal text-pucat">{{ __('Setiap aplikasi buatan saya punya alamatnya sendiri di sini.') }}</p>
                    <ul>
                        @foreach ($p['aplikasi_pribadi'] as $app)
                            <li class="flex flex-wrap items-center justify-between gap-2 border-t border-panel-garis px-1 py-3.5">
                                <span><b>{{ $app['subdomain'] }}</b><span class="text-pucat">.dwanmrh.id</span></span>
                                <span class="rounded-full px-3 py-1 text-[13px] font-semibold {{ $app['url'] ? $nadaLabel['live'] : $nadaLabel['cokelat'] }}">{{ $app['url'] ? __('Aktif') : __($app['status']) }}</span>
                            </li>
                        @endforeach
                        <li class="flex flex-wrap items-center justify-between gap-2 border-t border-panel-garis px-1 py-3.5">
                            <span class="text-pucat">{{ __('aplikasi berikutnya') }}</span>
                            <span class="rounded-full px-3 py-1 text-[13px] {{ $nadaLabel['garis'] }}">{{ __('Lagi diracik') }}</span>
                        </li>
                    </ul>
                </div>
            </section>

            {{-- Proyek --}}
            <section id="proyek" data-bagian class="mx-auto max-w-6xl scroll-mt-24 px-6 pb-18 pt-10">
                <p data-muncul class="mb-2 text-[13px] font-semibold uppercase tracking-[.12em] text-cokelat">{{ __('Proyek pribadi') }}</p>
                <h2 data-muncul style="--jeda: 80ms" class="mb-2 font-display text-[clamp(1.75rem,3.5vw,2.5rem)] font-bold leading-tight">{{ __('Aplikasi buatan sendiri') }}</h2>
                <p data-muncul style="--jeda: 160ms" class="mb-7 max-w-160 leading-relaxed text-teks">{{ __('Berawal dari masalah kecil yang sering saya dan teman-teman alami sendiri.') }}</p>

                @foreach ($p['aplikasi_pribadi'] as $app)
                    <article data-muncul class="mb-5 flex flex-wrap items-center gap-8 rounded-[20px] bg-panel p-8 text-krem dark:ring-1 dark:ring-garis">
                        <div class="flex min-w-0 flex-[1_1_360px] flex-col items-start gap-3.5">
                            <span class="rounded-full px-3 py-1 text-[13px] font-semibold {{ $app['url'] ? $nadaLabel['live'] : $nadaLabel['cokelat'] }}">{{ $app['url'] ? __('Aktif · bisa dicoba') : __($app['status']) }}</span>
                            <h3 class="font-display text-[32px] font-bold">{{ $app['nama'] }}</h3>
                            <p class="text-[17px] leading-relaxed text-[#E6E9F0]">{{ __($app['deskripsi']) }}</p>
                            <p class="text-sm text-pucat">{{ __($app['teknologi']) }}</p>
                            @if (! empty($app['logo']))
                                <div class="flex items-center gap-3 rounded-xl bg-panel-muda px-4 py-3">
                                    <span class="flex size-10 flex-none items-center justify-center rounded-[10px]" style="background-color: {{ $app['logo']['warna'] }}">
                                        <svg class="size-6 fill-white" viewBox="0 0 40 40" aria-hidden="true">
                                            @foreach ($app['logo']['path'] as $path)
                                                <path d="{{ $path }}" />
                                            @endforeach
                                        </svg>
                                    </span>
                                    <p class="text-sm leading-snug text-[#E6E9F0]">{{ __($app['logo']['arti']) }}</p>
                                </div>
                            @endif
                            @if ($app['url'])
                                <a href="{{ $app['url'] }}" target="_blank" rel="noopener" class="group inline-flex min-h-12 items-center gap-2 rounded-full bg-krem px-6 font-semibold text-navy transition hover:bg-white">
                                    {{ __('Coba :nama', ['nama' => $app['nama']]) }}
                                    <svg class="size-4 transition group-hover:-translate-y-0.5 group-hover:translate-x-0.5 motion-reduce:transition-none" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 17 17 7M8 7h9v9"/></svg>
                                </a>
                            @endif
                        </div>
                        @if (! empty($app['gambar']))
                            <div class="min-w-0 flex-[1_1_380px]">
                                @foreach ($app['gambar'] as $gambar)
                                    <button type="button" data-pratinjau data-galeri="aplikasi-{{ $app['subdomain'] }}" data-src="{{ url($gambar['src']) }}" data-keterangan="{{ __($gambar['alt']) }}"
                                            @unless ($loop->first) hidden @endunless
                                            class="group/gambar relative block w-full select-none overflow-hidden rounded-2xl border border-panel-garis">
                                        <img src="{{ url($gambar['src']) }}" alt="{{ __($gambar['alt']) }}" loading="lazy" decoding="async" width="1600" height="900"
                                             class="aspect-video w-full object-cover object-top transition duration-500 group-hover/gambar:scale-103 motion-reduce:transition-none">
                                        <span class="absolute bottom-2 right-2 inline-flex items-center gap-1.5 rounded-full bg-navy/80 px-3 py-1 text-xs font-semibold text-krem backdrop-blur">
                                            <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 3h6v6M9 21H3v-6M21 3l-7 7M3 21l7-7"/></svg>
                                            {{ count($app['gambar']) > 1 ? __(':jumlah gambar', ['jumlah' => count($app['gambar'])]) : __('Perbesar') }}
                                        </span>
                                    </button>
                                @endforeach
                            </div>
                        @else
                            <div class="flex min-h-55 min-w-0 flex-[1_1_280px] items-center justify-center rounded-2xl border-[1.5px] border-dashed border-[#5A6A92] p-6 text-center text-pucat">{{ __('Screenshot :nama menyusul', ['nama' => $app['nama']]) }}</div>
                        @endif
                    </article>
                @endforeach

                <article data-muncul class="mb-16 rounded-2xl border-[1.5px] border-dashed border-garis-putus px-6.5 py-5.5">
                    <h3 class="mb-1.5 font-display text-xl font-bold text-redup">{{ __('Aplikasi berikutnya') }}</h3>
                    <p class="text-[15px] leading-relaxed text-redup">{{ __('Masih dalam tahap ide dan riset. Nantikan, ya.') }}</p>
                </article>

                <p data-muncul class="mb-2 text-[13px] font-semibold uppercase tracking-[.12em] text-cokelat">{{ __('Proyek pilihan') }}</p>
                <h2 data-muncul style="--jeda: 80ms" class="mb-2 font-display text-[clamp(1.5rem,3vw,2rem)] font-bold leading-tight">{{ __('Dari magang, skripsi, sampai kerja tim') }}</h2>
                <p data-muncul style="--jeda: 160ms" class="mb-6 max-w-165 leading-relaxed text-teks">{{ __('Ada yang dipakai lembaga, ada juga yang dibuat untuk usaha. Data pribadi di setiap tangkapan layar sudah disamarkan.') }}</p>
                <div class="grid gap-5 md:grid-cols-2">
                    @foreach ($p['proyek'] as $proyek)
                        <article data-muncul style="--jeda: {{ ($loop->index % 2) * 100 }}ms" class="flex flex-col items-start gap-2.5 rounded-2xl border border-garis bg-kartu p-6 transition hover:-translate-y-1 hover:border-tinta/40 hover:shadow-[0_16px_32px_-20px_rgba(22,33,58,.35)] motion-reduce:transform-none">
                            @if (! empty($proyek['gambar']))
                                @php $galeri = 'proyek-'.$loop->index; @endphp
                                <div class="mb-2 w-full">
                                    @foreach ($proyek['gambar'] as $gambar)
                                        <button type="button" data-pratinjau data-galeri="{{ $galeri }}" data-src="{{ url($gambar['src']) }}" data-keterangan="{{ __($gambar['alt']) }}"
                                                @unless ($loop->first) hidden @endunless
                                                class="group/gambar relative block w-full select-none overflow-hidden rounded-xl border border-garis bg-latar">
                                            <img src="{{ url($gambar['src']) }}" alt="{{ __($gambar['alt']) }}" loading="lazy" decoding="async" width="1600" height="744"
                                                 class="aspect-video w-full object-cover object-top transition duration-500 group-hover/gambar:scale-103 motion-reduce:transition-none">
                                            <span class="absolute bottom-2 right-2 inline-flex items-center gap-1.5 rounded-full bg-navy/80 px-3 py-1 text-xs font-semibold text-krem backdrop-blur">
                                                <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 3h6v6M9 21H3v-6M21 3l-7 7M3 21l7-7"/></svg>
                                                {{ count($proyek['gambar']) > 1 ? __(':jumlah gambar', ['jumlah' => count($proyek['gambar'])]) : __('Perbesar') }}
                                            </span>
                                        </button>
                                    @endforeach
                                </div>
                            @endif
                            <div class="flex flex-wrap gap-1.5">
                                @foreach ($proyek['label'] as $label)
                                    <span class="rounded-full px-3 py-1 text-[13px] font-semibold {{ $nadaLabel[$label['nada']] }}">{{ __($label['teks']) }}</span>
                                @endforeach
                            </div>
                            <h3 class="font-display text-[21px] font-bold">{{ __($proyek['judul']) }}</h3>
                            <p class="text-[15px] leading-relaxed text-teks">{{ __($proyek['deskripsi']) }}</p>
                            <p class="text-sm text-redup">{{ __($proyek['teknologi']) }}</p>
                        </article>
                    @endforeach
                </div>
                <p data-muncul class="mt-5 text-[15px] leading-relaxed text-teks">{{ __('Selain ini, saya juga lagi menggarap beberapa aplikasi lain, salah satunya sistem pengelolaan nilai siswa. Proyek lainnya bisa dilihat di') }} <a href="https://github.com/{{ $p['kontak']['github'] }}" target="_blank" rel="noopener" class="font-semibold text-aksen underline-offset-4 hover:underline">github.com/{{ $p['kontak']['github'] }}</a>.</p>
            </section>

            {{-- Keahlian --}}
            <section id="keahlian" data-bagian class="scroll-mt-24 bg-panel text-krem dark:border-y dark:border-garis">
                <div class="mx-auto max-w-6xl px-6 py-18">
                    <p data-muncul class="mb-2 text-[13px] font-semibold uppercase tracking-[.12em] text-[#D9B99B]">{{ __('Keahlian') }}</p>
                    <h2 data-muncul style="--jeda: 80ms" class="mb-8 font-display text-[clamp(1.75rem,3.5vw,2.5rem)] font-bold leading-tight">{{ __('Alat tempur sehari-hari') }}</h2>
                    <div class="grid grid-cols-[repeat(auto-fit,minmax(min(100%,250px),1fr))] gap-8">
                        @foreach ($p['keahlian'] as $grup)
                            <div data-muncul style="--jeda: {{ $loop->index * 100 }}ms">
                                <h3 class="mb-3 text-[15px] font-normal text-pucat">{{ __($grup['judul']) }}</h3>
                                <ul class="flex flex-wrap gap-2">
                                    @foreach ($grup['item'] as $item)
                                        <li class="rounded-full border bg-panel-muda px-3.5 py-2 text-[15px] transition hover:border-pucat {{ $grup['sedang_belajar'] ? 'border-dashed border-[#5A6A92]' : 'border-panel-garis' }}">{{ __($item) }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>

            {{-- Pencapaian --}}
            <section id="pencapaian" data-bagian class="mx-auto max-w-6xl scroll-mt-24 px-6 pb-6 pt-18">
                <p data-muncul class="mb-2 text-[13px] font-semibold uppercase tracking-[.12em] text-cokelat">{{ __('Pencapaian') }}</p>
                <h2 data-muncul style="--jeda: 80ms" class="mb-7 font-display text-[clamp(1.75rem,3.5vw,2.5rem)] font-bold leading-tight">{{ __('Sertifikasi, publikasi, dan penghargaan') }}</h2>
                <ul class="grid grid-cols-[repeat(auto-fit,minmax(min(100%,250px),1fr))] gap-4">
                    @foreach ($p['pencapaian'] as $capaian)
                        <li data-muncul style="--jeda: {{ $loop->index * 100 }}ms" class="rounded-2xl border border-garis bg-kartu p-5.5 transition hover:-translate-y-1 hover:border-tinta/40 motion-reduce:transform-none">
                            @if (! empty($capaian['gambar']))
                                <button type="button" data-pratinjau data-galeri="pencapaian" data-src="{{ url($capaian['gambar']) }}" data-keterangan="{{ __($capaian['judul']) }}"
                                        class="group/gambar relative mb-4 block w-full select-none overflow-hidden rounded-xl border border-garis bg-white">
                                    <img src="{{ url($capaian['gambar']) }}" alt="{{ __('Sertifikat :judul', ['judul' => __($capaian['judul'])]) }}" loading="lazy" decoding="async"
                                         class="aspect-4/3 w-full object-cover object-top transition duration-500 group-hover/gambar:scale-104 motion-reduce:transition-none">
                                    <span class="sr-only">{{ __('Perbesar') }}</span>
                                </button>
                            @endif
                            <p class="mb-1.5 font-semibold">{{ __($capaian['judul']) }}</p>
                            <p class="text-sm leading-normal text-redup">{{ __($capaian['keterangan']) }}</p>
                            @if (! empty($capaian['tautan']))
                                <a href="{{ $capaian['tautan'] }}" target="_blank" rel="noopener" class="mt-2.5 inline-flex min-h-11 items-center gap-1.5 text-sm font-semibold text-aksen underline-offset-4 hover:underline">
                                    {{ __($capaian['teks_tautan'] ?? 'Lihat') }}
                                    <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 17 17 7M8 7h9v9"/></svg>
                                </a>
                            @endif
                        </li>
                    @endforeach
                </ul>
            </section>

            {{-- Tentang --}}
            <section id="tentang" class="mx-auto flex max-w-6xl flex-wrap gap-12 px-6 pb-10 pt-16">
                <div data-muncul class="min-w-0 flex-[1_1_420px]">
                    <p data-muncul class="mb-2 text-[13px] font-semibold uppercase tracking-[.12em] text-cokelat">{{ __('Tentang saya') }}</p>
                    <h2 data-muncul style="--jeda: 80ms" class="mb-4 font-display text-[clamp(1.75rem,3.5vw,2.5rem)] font-bold leading-tight">{{ __('Senang kalau aplikasinya benar-benar membantu') }}</h2>
                    <p class="mb-4 text-[17px] leading-[1.7] text-teks">{{ __('Saya :nama, lulusan Teknologi Informasi Universitas Muhammadiyah Yogyakarta tahun 2026. Paling semangat kalau bisa mengubah pekerjaan yang ribet dan manual jadi beberapa klik saja, seperti yang saya lakukan di SIPKKJ.', ['nama' => $p['nama']]) }}</p>
                    <p class="text-[17px] leading-[1.7] text-teks">{{ __('Di luar ngoding, saya biasanya ngopi, main bulu tangkis, nonton bola, atau sesekali main game.') }}</p>
                </div>
                <div data-muncul style="--jeda: 150ms" class="flex min-w-0 flex-[1_1_280px] items-center justify-center">
                    @if (filled($p['foto']) && file_exists(public_path($p['foto'])))
                        <img src="{{ url($p['foto']) }}" alt="{{ __('Foto :nama', ['nama' => $p['nama']]) }}" width="640" height="640" loading="lazy" decoding="async"
                             class="size-64 rounded-full object-cover shadow-[0_24px_48px_-24px_rgba(22,33,58,.5)] ring-8 ring-kartu sm:size-72">
                    @else
                        <div class="flex size-64 items-center justify-center rounded-full border-[1.5px] border-dashed border-garis-putus text-redup">{{ __('Foto menyusul') }}</div>
                    @endif
                </div>
            </section>

            {{-- Kontak --}}
            <section id="kontak" data-bagian class="mx-auto max-w-6xl scroll-mt-24 px-6 pb-20 pt-10">
                <div data-muncul class="flex flex-wrap gap-10 rounded-3xl border border-garis bg-kartu p-6 sm:p-10">
                    <div class="min-w-0 flex-[1_1_340px]">
                        <p data-muncul class="mb-2 text-[13px] font-semibold uppercase tracking-[.12em] text-cokelat">{{ __('Kontak') }}</p>
                        <h2 data-muncul style="--jeda: 80ms" class="mb-3 font-display text-[clamp(1.75rem,3.5vw,2.5rem)] font-bold leading-tight">{{ __('Yuk, ngobrol') }}</h2>
                        <p class="text-[17px] leading-relaxed text-teks">{{ __('Mau menawarkan pekerjaan, ajak kolaborasi, atau sekadar tanya soal aplikasi? Pintu saya selalu terbuka.') }}</p>
                    </div>
                    <div class="flex min-w-0 flex-[1_1_340px] flex-col gap-3">
                        @php
                            $kontak = array_filter([
                                ['Email', $p['kontak']['email'], 'mailto:'.$p['kontak']['email']],
                                $p['kontak']['whatsapp'] ? ['WhatsApp', __('Chat langsung'), 'https://wa.me/'.$p['kontak']['whatsapp']] : null,
                                ['LinkedIn', $p['kontak']['linkedin'], 'https://www.linkedin.com/in/'.$p['kontak']['linkedin']],
                                ['GitHub', $p['kontak']['github'], 'https://github.com/'.$p['kontak']['github']],
                            ]);
                        @endphp
                        @foreach ($kontak as [$label, $teks, $tautan])
                            <a href="{{ $tautan }}" @unless (str_starts_with($tautan, 'mailto:')) target="_blank" rel="noopener" @endunless class="group flex min-h-13 flex-wrap items-center gap-x-3 gap-y-1 rounded-[14px] border border-garis px-5 py-2 font-medium transition hover:border-tinta hover:bg-latar">
                                {{ $label }}<span class="ml-auto break-all text-redup transition group-hover:text-tinta">{{ $teks }}</span>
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

        {{-- Penampil foto: layar penuh di HP dan tablet, kartu di laptop. Foto digeser dengan jari (scroll-snap) atau tombol panah. --}}
        <dialog data-lightbox aria-labelledby="lightbox-judul"
                class="m-0 h-dvh max-h-none w-screen max-w-none overflow-hidden bg-[#0B1120] p-0 text-white select-none backdrop:bg-navy/80 backdrop:backdrop-blur-sm lg:m-auto lg:h-fit lg:w-[min(94vw,1100px)] lg:rounded-3xl lg:border lg:border-white/10 lg:shadow-2xl">
            <div class="flex h-full flex-col lg:h-auto">
                <div class="flex items-center justify-between gap-3 px-4 pt-[max(0.75rem,env(safe-area-inset-top))] pb-2 lg:pt-3">
                    <span data-lightbox-urutan class="rounded-full bg-white/10 px-3 py-1 text-xs font-medium tabular-nums text-white/80"></span>
                    <button type="button" data-lightbox-tutup aria-label="{{ __('Tutup') }}" class="inline-flex size-10 items-center justify-center rounded-full bg-white/10 transition hover:bg-white/20 active:scale-95">
                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 6 6 18M6 6l12 12"/></svg>
                    </button>
                </div>
                <div class="relative min-h-0 flex-1 lg:flex-none">
                    <div data-lightbox-jalur class="flex h-full snap-x snap-mandatory overflow-x-auto overscroll-x-contain scrollbar-none lg:h-[70vh] [&::-webkit-scrollbar]:hidden"></div>
                    <button type="button" data-lightbox-geser="-1" aria-label="{{ __('Gambar sebelumnya') }}" class="absolute top-1/2 left-3 hidden size-11 -translate-y-1/2 items-center justify-center rounded-full bg-white/10 backdrop-blur transition hover:bg-white/20 lg:inline-flex">
                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 18l-6-6 6-6"/></svg>
                    </button>
                    <button type="button" data-lightbox-geser="1" aria-label="{{ __('Gambar berikutnya') }}" class="absolute top-1/2 right-3 hidden size-11 -translate-y-1/2 items-center justify-center rounded-full bg-white/10 backdrop-blur transition hover:bg-white/20 lg:inline-flex">
                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 18l6-6-6-6"/></svg>
                    </button>
                </div>
                <div class="px-6 pt-3 pb-[max(1.25rem,env(safe-area-inset-bottom))] text-center">
                    <p id="lightbox-judul" data-lightbox-judul class="mx-auto line-clamp-2 max-w-xl text-sm font-medium text-white/90"></p>
                    <div data-lightbox-titik class="mt-3 flex justify-center gap-1.5"></div>
                    <p data-lightbox-petunjuk class="mt-2 text-xs text-white/50 lg:hidden">{{ __('Geser untuk melihat foto lainnya') }}</p>
                </div>
            </div>
        </dialog>

        <button type="button" data-tombol-atas aria-label="{{ __('Kembali ke atas') }}" title="{{ __('Kembali ke atas') }}"
                class="pointer-events-none fixed bottom-6 right-6 z-50 inline-flex size-12 translate-y-4 items-center justify-center rounded-full bg-aksen text-aksen-isi opacity-0 shadow-[0_12px_24px_-10px_rgba(22,33,58,.6)] transition duration-300 hover:bg-aksen-tua data-tampil:pointer-events-auto data-tampil:translate-y-0 data-tampil:opacity-100 motion-reduce:transition-none">
            <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 19V5M6 11l6-6 6 6"/></svg>
        </button>

        <script>
            (() => {
                const akar = document.documentElement;
                const halus = matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth';

                // Mode terang / gelap
                const tombolTema = document.querySelector('[data-tombol-tema]');
                const segarkanTombolTema = () => {
                    const gelap = akar.classList.contains('dark');
                    tombolTema.setAttribute('aria-pressed', String(gelap));
                    document.querySelector('meta[name="theme-color"]').content = gelap ? '#0E1424' : '#16213A';
                };
                tombolTema.addEventListener('click', () => {
                    const gelap = !akar.classList.contains('dark');
                    akar.classList.toggle('dark', gelap);
                    localStorage.setItem('flux.appearance', gelap ? 'dark' : 'light');
                    segarkanTombolTema();
                });
                segarkanTombolTema();

                // Tombol kembali ke atas, dan garis bawah header saat menggulir
                const tombolAtas = document.querySelector('[data-tombol-atas]');
                const kepala = document.querySelector('[data-kepala]');
                const saatGulir = () => {
                    tombolAtas.toggleAttribute('data-tampil', scrollY > 600);
                    kepala.toggleAttribute('data-tergulir', scrollY > 8);
                };
                addEventListener('scroll', saatGulir, { passive: true });
                saatGulir();
                tombolAtas.addEventListener('click', () => {
                    scrollTo({ top: 0, behavior: halus });
                    document.querySelector('#atas a').focus({ preventScroll: true });
                });

                // Garis kemajuan baca di paling atas
                const progres = document.querySelector('[data-progres]');
                const segarkanProgres = () => {
                    const total = document.documentElement.scrollHeight - innerHeight;
                    progres.style.transform = `scaleX(${total > 0 ? scrollY / total : 0})`;
                };
                addEventListener('scroll', segarkanProgres, { passive: true });
                segarkanProgres();

                // Kartu dan judul muncul saat digulir sampai ke bagiannya
                const pemuncul = new IntersectionObserver((daftar) => {
                    daftar.filter((e) => e.isIntersecting).forEach((e) => {
                        e.target.setAttribute('data-terlihat', '');
                        pemuncul.unobserve(e.target);
                        setTimeout(() => e.target.setAttribute('data-selesai', ''), 1200);
                    });
                }, { rootMargin: '0px 0px -10% 0px' });
                document.querySelectorAll('[data-muncul]').forEach((el) => pemuncul.observe(el));

                // Efek mengetik: tulis, tunggu, hapus, lalu kata berikutnya
                if (halus === 'smooth') {
                    document.querySelectorAll('[data-ketik]').forEach((el) => {
                        const kata = JSON.parse(el.dataset.ketik);
                        if (kata.length < 2) return;
                        let urutan = 0;
                        let panjang = kata[0].length;
                        let menghapus = true;
                        const langkah = () => {
                            if (menghapus) {
                                panjang--;
                                if (panjang === 0) {
                                    menghapus = false;
                                    urutan = (urutan + 1) % kata.length;
                                }
                            } else {
                                panjang++;
                            }
                            el.textContent = kata[urutan].slice(0, panjang);
                            if (!menghapus && panjang === kata[urutan].length) {
                                menghapus = true;
                                return setTimeout(langkah, 2200);
                            }
                            setTimeout(langkah, menghapus ? 35 : 75);
                        };
                        setTimeout(langkah, 2200);
                    });
                }

                // Penampil foto proyek dan sertifikat
                const lightbox = document.querySelector('[data-lightbox]');
                const jalur = lightbox.querySelector('[data-lightbox-jalur]');
                const titik = lightbox.querySelector('[data-lightbox-titik]');
                const tombolGeser = lightbox.querySelectorAll('[data-lightbox-geser]');
                let galeri = [];
                let posisi = 0;
                const perbarui = () => {
                    const item = galeri[posisi];
                    const banyak = galeri.length > 1;
                    lightbox.querySelector('[data-lightbox-judul]').textContent = item.dataset.keterangan;
                    lightbox.querySelector('[data-lightbox-urutan]').textContent = banyak ? `${posisi + 1} / ${galeri.length}` : '';
                    lightbox.querySelector('[data-lightbox-urutan]').hidden = !banyak;
                    lightbox.querySelector('[data-lightbox-petunjuk]').hidden = !banyak;
                    tombolGeser.forEach((t) => (t.hidden = !banyak));
                    [...titik.children].forEach((t, i) => {
                        t.className = `h-1.5 rounded-full transition-all duration-300 ${i === posisi ? 'w-6 bg-white' : 'w-1.5 bg-white/35'}`;
                        t.setAttribute('aria-current', String(i === posisi));
                    });
                };
                const menujuKe = (urutan, cara = halus) => {
                    jalur.scrollTo({ left: urutan * jalur.clientWidth, behavior: cara });
                };
                document.querySelectorAll('[data-pratinjau]').forEach((pemicu) => {
                    pemicu.addEventListener('click', () => {
                        galeri = [...document.querySelectorAll(`[data-pratinjau][data-galeri="${pemicu.dataset.galeri}"]`)];
                        posisi = galeri.indexOf(pemicu);
                        jalur.replaceChildren(...galeri.map((item) => {
                            const slide = document.createElement('div');
                            slide.dataset.slide = '';
                            slide.className = 'flex h-full w-full flex-none snap-center items-center justify-center px-3 lg:px-16';
                            const gambar = document.createElement('img');
                            gambar.src = item.dataset.src;
                            gambar.alt = item.dataset.keterangan;
                            gambar.draggable = false;
                            gambar.className = 'max-h-full max-w-full rounded-xl object-contain shadow-2xl';
                            slide.append(gambar);
                            return slide;
                        }));
                        titik.replaceChildren(...(galeri.length > 1 ? galeri.map((item, i) => {
                            const t = document.createElement('button');
                            t.type = 'button';
                            t.setAttribute('aria-label', `${i + 1}`);
                            t.addEventListener('click', () => menujuKe(i));
                            return t;
                        }) : []));
                        lightbox.showModal();
                        akar.style.overflow = 'hidden';
                        menujuKe(posisi, 'instant');
                        perbarui();
                    });
                });
                // Nomor foto ikut berubah saat jalur digeser
                jalur.addEventListener('scroll', () => {
                    const baru = Math.round(jalur.scrollLeft / jalur.clientWidth);
                    if (baru !== posisi && galeri[baru]) {
                        posisi = baru;
                        perbarui();
                    }
                }, { passive: true });
                const geser = (arah) => menujuKe((posisi + arah + galeri.length) % galeri.length);
                tombolGeser.forEach((t) => t.addEventListener('click', () => geser(Number(t.dataset.lightboxGeser))));
                lightbox.querySelector('[data-lightbox-tutup]').addEventListener('click', () => lightbox.close());
                // Ketuk area kosong di luar foto untuk menutup
                lightbox.addEventListener('click', (e) => (e.target === lightbox || e.target.hasAttribute('data-slide')) && lightbox.close());
                lightbox.addEventListener('close', () => (akar.style.overflow = ''));
                lightbox.addEventListener('keydown', (e) => {
                    if (galeri.length < 2) return;
                    if (e.key === 'ArrowLeft') geser(-1);
                    if (e.key === 'ArrowRight') geser(1);
                });

                // Menu garis tiga untuk HP dan tablet
                const tombolMenu = document.querySelector('[data-tombol-menu]');
                const panelMenu = document.getElementById('menu-seluler');
                const aturMenu = (buka) => {
                    tombolMenu.setAttribute('aria-expanded', String(buka));
                    tombolMenu.setAttribute('aria-label', buka ? @json(__('Tutup menu')) : @json(__('Menu')));
                    panelMenu.hidden = !buka;
                };
                tombolMenu.addEventListener('click', () => aturMenu(panelMenu.hidden));
                panelMenu.querySelectorAll('a[href^="#"]').forEach((a) => a.addEventListener('click', () => aturMenu(false)));
                addEventListener('keydown', (e) => {
                    if (e.key === 'Escape' && !panelMenu.hidden) {
                        aturMenu(false);
                        tombolMenu.focus();
                    }
                });
                document.addEventListener('click', (e) => !panelMenu.hidden && !kepala.contains(e.target) && aturMenu(false));
                matchMedia('(min-width: 64rem)').addEventListener('change', (e) => e.matches && aturMenu(false));

                // Menu aktif mengikuti bagian yang sedang dilihat
                const menu = document.querySelectorAll('[data-menu]');
                const pengamat = new IntersectionObserver((daftar) => {
                    daftar.filter((e) => e.isIntersecting).forEach((e) => {
                        menu.forEach((m) => m.dataset.menu === e.target.id ? m.setAttribute('aria-current', 'true') : m.removeAttribute('aria-current'));
                    });
                }, { rootMargin: '-45% 0px -50% 0px' });
                document.querySelectorAll('[data-bagian]').forEach((bagian) => pengamat.observe(bagian));
            })();
        </script>
    </body>
</html>
