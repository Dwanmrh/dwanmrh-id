<?php

/*
|--------------------------------------------------------------------------
| Isi website utama dwanmrh.id
|--------------------------------------------------------------------------
|
| Semua teks halaman depan ada di sini, jadi menambah proyek atau mengubah
| kalimat cukup lewat file ini tanpa menyentuh tampilan.
|
| Nilai 'nada' pada label: 'live', 'cokelat', 'navy', atau 'garis'.
|
*/

return [

    'nama' => 'Muhammad Ridwan Hidayatullah',
    'panggilan' => 'Ridwan',
    'peran' => 'Full-Stack Web Developer · System Analyst',

    // Bergantian diketik di bagian perkenalan
    'peran_berganti' => ['Full-Stack Web Developer', 'System Analyst', 'Laravel Developer'],

    'terbuka_untuk' => 'Terbuka untuk posisi developer, system analyst, IT support, dan data',

    'kontak' => [
        'email' => 'ridwanhh10@gmail.com',
        // Nomor diisi di .env (contoh: 6281234567890) supaya tidak tampil di kode.
        'whatsapp' => env('PORTOFOLIO_WHATSAPP'),
        'linkedin' => 'mridwanhidayatullah',
        'github' => 'Dwanmrh',
    ],

    // Foto profil di public/gambar/.
    'foto' => 'gambar/ridwan.webp',

    // Letakkan file PDF di public/cv/. Tombol "Unduh CV" hanya muncul kalau filenya ada.
    'cv' => 'cv/CV_Muhammad_Ridwan_Hidayatullah.pdf',

    'angka' => [
        ['nilai' => '3,69', 'keterangan' => 'IPK, Cum Laude'],
        ['nilai' => '3 sistem', 'keterangan' => 'sudah live dan dipakai'],
        ['nilai' => 'BNSP', 'keterangan' => 'Certified Web Developer'],
        ['nilai' => 'ICIC 2026', 'keterangan' => 'penulis pertama paper'],
    ],

    'aplikasi_pribadi' => [
        [
            'nama' => 'Udunan',
            'subdomain' => 'udunan',
            'status' => 'Segera rilis',
            // Isi dengan https://udunan.dwanmrh.id setelah aplikasinya online.
            'url' => null,
            'deskripsi' => 'Patungan tanpa drama. Catat siapa bayar apa, hitung bagian tiap orang secara otomatis, dan biarkan Udunan yang mengingatkan teman yang belum bayar. Ada juga pesan tagih siap kirim ke WhatsApp, jadi nagih nggak perlu canggung lagi.',
            'teknologi' => 'Laravel · Livewire · MySQL · Tailwind CSS · bisa dipasang di HP (PWA)',
            'gambar' => [
                ['src' => 'gambar/proyek/udunan-beranda.webp', 'alt' => 'Halaman depan Udunan dengan kalkulator patungan yang bisa langsung dicoba'],
                ['src' => 'gambar/proyek/udunan-cara-kerja.webp', 'alt' => 'Tiga langkah cara kerja Udunan: buat grup, catat tagihan, bayar dan konfirmasi'],
                ['src' => 'gambar/proyek/udunan-fitur.webp', 'alt' => 'Daftar fitur Udunan'],
            ],
        ],
    ],

    'proyek' => [
        [
            'judul' => 'Website Resmi Setukpa Lemdiklat Polri',
            'label' => [['teks' => 'Live', 'nada' => 'live'], ['teks' => 'Magang · tim 2 orang', 'nada' => 'navy']],
            'deskripsi' => 'Saya pegang backend dan database: CMS untuk berita, jadwal, fasilitas, dan modul pembelajaran, hak akses Admin dan Super Admin, plus login dengan OTP. Masih saya rawat sampai sekarang, dan proyek ini membawa pulang Piagam Penghargaan dari Kepala Setukpa.',
            'teknologi' => 'Laravel 12 · Tailwind CSS · MySQL',
            'gambar' => [
                ['src' => 'gambar/proyek/setukpa-beranda.webp', 'alt' => 'Beranda website Setukpa dengan slider utama'],
                ['src' => 'gambar/proyek/setukpa-beranda-admin.webp', 'alt' => 'Beranda saat masuk sebagai admin, dengan tombol kelola slider'],
            ],
        ],
        [
            'judul' => 'SIPKKJ',
            'label' => [['teks' => 'Live', 'nada' => 'live'], ['teks' => 'Skripsi · solo', 'nada' => 'cokelat']],
            'deskripsi' => 'Mengganti penilaian kesehatan dan kesamaptaan jasmani yang tadinya pakai kertas dan Excel. Nilai keluar otomatis sesuai jenis kelamin dan golongan umur, sudah mengelola 1.162 data siswa, dan papernya saya presentasikan di ICIC 2026.',
            'teknologi' => 'Laravel 12 · MySQL · Import/Export Excel',
            'gambar' => [
                ['src' => 'gambar/proyek/sipkkj-kesjas-awal.webp', 'alt' => 'Halaman Nilai Kesjas Awal dengan rekap kategori otomatis (nama dan NOSIS disamarkan)'],
                ['src' => 'gambar/proyek/sipkkj-nilai-akhir.webp', 'alt' => 'Halaman Nilai Akhir Jasmani dengan progres penilaian (nama dan NOSIS disamarkan)'],
            ],
        ],
        [
            'judul' => 'BIMSIS',
            'label' => [['teks' => 'Live', 'nada' => 'live'], ['teks' => 'Proyek pribadi · solo', 'nada' => 'cokelat']],
            'deskripsi' => 'Menggantikan pendataan siswa Setukpa yang tadinya lewat Google Form dengan satu aplikasi. Siswa mengisi data diri yang langsung dicocokkan dengan NOSIS dan NRP, lalu menilai rekan seperleton lewat Nisos. Admin tinggal memantau pengisian, melihat rekap, dan mengekspor berkas siap unggah ke SIPL.',
            'teknologi' => 'Laravel 13 · Breeze · MySQL · Import/Export Excel',
            'gambar' => [
                ['src' => 'gambar/proyek/bimsis-beranda.webp', 'alt' => 'Beranda admin BIMSIS dengan menu cepat, ringkasan pengisian, dan peringatan data yang perlu dicek (nama dan NOSIS disamarkan)'],
                ['src' => 'gambar/proyek/bimsis-formulir.webp', 'alt' => 'Formulir Data Siswa BIMSIS dengan verifikasi NOSIS dan NRP'],
            ],
        ],
        [
            'judul' => 'Teh Solo de Jumbo Fibonacci',
            'label' => [['teks' => 'Capstone · tim 4 orang', 'nada' => 'cokelat']],
            'deskripsi' => 'Aplikasi kasir dan pembukuan untuk usaha teh dengan beberapa outlet: bayar tunai atau QRIS, catat kas masuk dan keluar, lalu laporan keuangannya tinggal diekspor ke PDF atau Excel.',
            'teknologi' => 'Laravel 12 · MySQL',
            'gambar' => [
                ['src' => 'gambar/proyek/teh-solo-kasir.webp', 'alt' => 'Halaman kasir dengan menu dan keranjang'],
                ['src' => 'gambar/proyek/teh-solo-laporan.webp', 'alt' => 'Laporan penjualan dengan omzet, pengeluaran, dan menu terlaris'],
            ],
        ],
        [
            'judul' => 'Sistem Pengaduan Mahasiswa',
            'label' => [['teks' => 'Mata kuliah · tim 2 orang', 'nada' => 'cokelat']],
            'deskripsi' => 'Wadah aduan untuk mahasiswa, dosen, dan admin, lengkap dengan status penanganan. Saya mengerjakan backend-nya, termasuk aturan supaya tiap orang hanya bisa mengubah datanya sendiri.',
            'teknologi' => 'Laravel 12 · MySQL',
            'gambar' => [
                ['src' => 'gambar/proyek/pengaduan-daftar.webp', 'alt' => 'Daftar pengaduan mahasiswa dengan status penanganan'],
                ['src' => 'gambar/proyek/pengaduan-tanggapan.webp', 'alt' => 'Daftar tanggapan dosen'],
            ],
        ],
    ],

    'keahlian' => [
        ['judul' => 'Stack utama', 'item' => ['PHP', 'Laravel', 'Livewire', 'MySQL', 'Tailwind CSS', 'Blade'], 'sedang_belajar' => false],
        ['judul' => 'Analisis sistem', 'item' => ['Proses bisnis', 'ERD', 'Hak akses per role', 'Flowchart'], 'sedang_belajar' => false],
        ['judul' => 'Pendukung', 'item' => ['JavaScript', 'Node.js', 'Kotlin', 'Python', 'Git & GitHub', 'Hosting & deployment'], 'sedang_belajar' => false],
        ['judul' => 'Lagi diperdalam', 'item' => ['SQL', 'Excel'], 'sedang_belajar' => true],
    ],

    'pencapaian' => [
        ['judul' => 'Certified Web Developer', 'keterangan' => 'BNSP · berlaku 2026–2029', 'gambar' => 'gambar/sertifikat/bnsp-cwdev.webp'],
        ['judul' => 'IT Specialist: HTML and CSS', 'keterangan' => 'Certiport · berlaku 2026–2031', 'gambar' => 'gambar/sertifikat/certiport-html-css.webp'],
        ['judul' => 'Paper ICIC-APTIKOM 2026', 'keterangan' => 'Penulis pertama, tentang otomasi penilaian kesehatan dan kesamaptaan jasmani', 'gambar' => 'gambar/sertifikat/icic-aptikom-2026.webp'],
        ['judul' => 'Piagam Penghargaan', 'keterangan' => 'Dari Kepala Setukpa Lemdiklat Polri atas pembangunan website resmi', 'gambar' => 'gambar/sertifikat/piagam-setukpa.webp'],
    ],

];
