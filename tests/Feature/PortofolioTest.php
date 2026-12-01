<?php

test('halaman depan menampilkan isi portofolio', function () {
    $this->withoutVite();

    $response = $this->get(route('home'));

    $response->assertOk()
        ->assertSee('Muhammad Ridwan Hidayatullah')
        ->assertSee('Udunan')
        ->assertSee('Website Resmi Setukpa Lemdiklat Polri')
        ->assertSee('SIPKKJ')
        ->assertSee('Alat tempur sehari-hari')
        ->assertSee('mailto:ridwanhh10@gmail.com', false);
});

test('halaman depan tidak menampilkan tautan login atau daftar', function () {
    $this->withoutVite();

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
    $this->withoutVite();

    config(['portofolio.kontak.whatsapp' => null]);
    $this->get(route('home'))->assertDontSee('wa.me', false);

    config(['portofolio.kontak.whatsapp' => '6280000000000']);
    $this->get(route('home'))->assertSee('https://wa.me/6280000000000', false);
});

test('tombol unduh cv hanya muncul kalau filenya ada', function () {
    $this->withoutVite();

    config(['portofolio.cv' => 'cv/tidak-ada.pdf']);
    $this->get(route('home'))->assertDontSee('Unduh CV');
});

test('udunan tampil sebagai segera rilis sampai url-nya diisi', function () {
    $this->withoutVite();

    $this->get(route('home'))
        ->assertSee('Segera rilis')
        ->assertDontSee('Coba Udunan');

    config(['portofolio.aplikasi_pribadi.0.url' => 'https://udunan.dwanmrh.id']);

    $this->get(route('home'))
        ->assertSee('Coba Udunan')
        ->assertSee('https://udunan.dwanmrh.id', false);
});
