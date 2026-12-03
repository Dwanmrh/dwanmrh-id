<?php

beforeEach(function () {
    $this->withoutVite();

    // Request tes bawaan Symfony mengaku berbahasa Inggris (en-us), jadi tetapkan
    // bahasa Indonesia sebagai titik awal. Tes bahasa Inggris menimpanya sendiri.
    $this->withHeader('Accept-Language', 'id-ID,id;q=0.9');
});

test('halaman depan menampilkan isi portofolio', function () {
    $this->get(route('home'))
        ->assertOk()
        ->assertSee('Muhammad Ridwan Hidayatullah')
        ->assertSee('Udunan')
        ->assertSee('Website Resmi Setukpa Lemdiklat Polri')
        ->assertSee('SIPKKJ')
        ->assertSee('BIMSIS')
        ->assertSee('Alat tempur sehari-hari')
        ->assertSee('mailto:ridwanhh10@gmail.com', false);
});

test('halaman depan punya tombol mode gelap dan kembali ke atas', function () {
    $this->get(route('home'))
        ->assertSee('data-tombol-tema', false)
        ->assertSee('data-tombol-atas', false)
        ->assertSee('Kembali ke atas');
});

test('halaman depan punya animasi muncul, mengetik, dan garis kemajuan', function () {
    $this->get(route('home'))
        ->assertSee('data-muncul', false)
        ->assertSee('data-ketik', false)
        ->assertSee('data-progres', false)
        ->assertSee('System Analyst');
});

test('halaman depan menampilkan foto, tangkapan layar, dan sertifikat', function () {
    $this->get(route('home'))
        ->assertSee('gambar/ridwan.webp', false)
        ->assertSee('gambar/proyek/sipkkj-kesjas-awal.webp', false)
        ->assertSee('gambar/sertifikat/bnsp-cwdev.webp', false)
        ->assertSee('data-lightbox', false);
});

test('semua gambar yang dirujuk config benar-benar ada', function () {
    $berkas = collect(config('portofolio.proyek'))->merge(config('portofolio.aplikasi_pribadi'))
        ->pluck('gambar')->flatten(1)->pluck('src')
        ->merge(collect(config('portofolio.pencapaian'))->pluck('gambar'))
        ->push(config('portofolio.foto'), config('portofolio.cv'))
        ->filter();

    $berkas->each(fn (string $path) => expect(public_path($path))->toBeFile());
});

test('bahasa bawaan adalah indonesia', function () {
    $this->get(route('home'))
        ->assertSee('<html lang="id"', false)
        ->assertSee('Lihat proyek saya');
});

test('pengunjung bisa pindah ke bahasa inggris dan kembali', function () {
    $this->from(route('home'))
        ->get(route('bahasa', 'en'))
        ->assertRedirect(route('home'));

    $this->get(route('home'))
        ->assertSee('<html lang="en"', false)
        ->assertSee('See my projects')
        ->assertSee('Official Website of Setukpa Lemdiklat Polri')
        ->assertDontSee('Lihat proyek saya');

    $this->get(route('bahasa', 'id'));

    $this->get(route('home'))->assertSee('Lihat proyek saya');
});

test('browser berbahasa inggris langsung mendapat versi inggris', function () {
    $this->withHeader('Accept-Language', 'en-US,en;q=0.9')
        ->get(route('home'))
        ->assertSee('See my projects');
});

test('bahasa yang tidak didukung ditolak', function () {
    $this->get('/bahasa/fr')->assertNotFound();
});

test('halaman depan tidak menampilkan tautan login atau daftar', function () {
    $this->get(route('home'))
        ->assertDontSee('Log in')
        ->assertDontSee('Register');
});

test('pendaftaran akun publik dimatikan', function () {
    $this->get('/register')->assertNotFound();
});

test('halaman login tetap bisa dibuka tanpa tautan daftar', function () {
    $this->get(route('login'))
        ->assertOk()
        ->assertDontSee('Sign up');
});

test('tombol whatsapp hanya muncul kalau nomornya diisi', function () {
    config(['portofolio.kontak.whatsapp' => null]);
    $this->get(route('home'))->assertDontSee('wa.me', false);

    config(['portofolio.kontak.whatsapp' => '6280000000000']);
    $this->get(route('home'))->assertSee('https://wa.me/6280000000000', false);
});

test('tombol unduh cv hanya muncul kalau filenya ada', function () {
    config(['portofolio.cv' => 'cv/tidak-ada.pdf']);

    $this->get(route('home'))->assertDontSee('Unduh CV');
});

test('udunan tampil aktif dengan tombol coba karena url-nya sudah diisi', function () {
    $this->get(route('home'))
        ->assertSee('Aktif · bisa dicoba')
        ->assertSee('Coba Udunan')
        ->assertSee('https://udunan.dwanmrh.id', false);
});

test('udunan kembali tampil sebagai segera rilis kalau url-nya dikosongkan', function () {
    config(['portofolio.aplikasi_pribadi.0.url' => null]);

    $this->get(route('home'))
        ->assertSee('Segera rilis')
        ->assertDontSee('Coba Udunan');
});

test('angka ringkas menampilkan sistem live dan proyek yang lagi diracik', function () {
    $this->get(route('home'))
        ->assertSee('4 sistem')
        ->assertSee('3 proyek')
        ->assertSee('lagi diracik')
        ->assertDontSee('3 sistem');
});

test('proyek mata kuliah pengaduan tidak lagi ditampilkan', function () {
    $this->get(route('home'))
        ->assertDontSee('Sistem Pengaduan Mahasiswa')
        ->assertDontSee('gambar/proyek/pengaduan-daftar.webp', false);
});

test('kartu udunan menampilkan logo beserta artinya', function () {
    $this->get(route('home'))
        ->assertSee('M22 18V2a16 16 0 0 1 16 16Z', false)
        ->assertSee('lingkaran itu total tagihan, potongan yang ditarik keluar itu bagianmu');
});

test('arti logo udunan ikut diterjemahkan', function () {
    $this->withHeader('Accept-Language', 'en-US,en;q=0.9')
        ->get(route('home'))
        ->assertSee('the circle is the total bill, and the slice pulled out is your share');
});
