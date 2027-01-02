<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Naufal Rashendria Syairianto | Web Developer</title>
    <meta name="description" content="Portofolio Naufal, mahasiswa PENS yang membangun aplikasi web dengan Laravel dan aplikasi Android dengan Python.">
    <meta name="theme-color" content="#070a0a">
    <meta property="og:title" content="Naufal Rashendria Syairianto | Web Developer">
    <meta property="og:description" content="Portofolio Naufal, mahasiswa PENS yang membangun aplikasi web dengan Laravel dan aplikasi Android dengan Python.">
    <meta property="og:image" content="{{ asset('images/naufal.webp') }}">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url('/') }}">
    <meta name="twitter:card" content="summary_large_image">
    <link rel="canonical" href="{{ url('/') }}">
    <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'%3E%3Crect width='32' height='32' rx='8' fill='%23070a0a'/%3E%3Ctext x='7' y='23' font-family='Arial' font-weight='800' font-size='19' fill='%23eff6f4'%3EN%3C/text%3E%3Ccircle cx='25' cy='21' r='2.6' fill='%2314e0b8'/%3E%3C/svg%3E">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,400..800&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    {{-- opening curtain: once per visit (tab), decided before the first paint. Blocked storage: no curtain --}}
    <script>
        try {
            if (!sessionStorage.intro && !matchMedia('(prefers-reduced-motion: reduce)').matches) {
                sessionStorage.intro = 1;
                document.documentElement.classList.add('intro');
            }
        } catch {}
    </script>
    @viteReactRefresh
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
@php
    // Data diri: isi yang kosong. Link yang kosong tidak ditampilkan.
    $email = config('app.contact_email');
    $links = ['GitHub' => 'https://github.com/naufalrashendria', 'LinkedIn' => '', 'Instagram' => 'https://www.instagram.com/pallaaee_/', 'TikTok' => 'https://www.tiktok.com/@fallzx_z', 'CV (PDF)' => ''];
    // Isi "Tentang": dua paragraf, lalu poin singkat di bawahnya.
    $about = [
        'Halo, saya Naufal. Saat ini saya kuliah di Politeknik Elektronika Negeri Surabaya (PENS), setelah lulus dari jurusan TKJ di SMKN 1 Kota Kediri.',
        'Sekarang saya fokus membangun aplikasi web dengan Laravel dan aplikasi Android dengan Python, dari tampilan sampai database.',
    ];
    $aboutPoints = ['web & android', 'pernah magang', 'belajar sambil membuat'];
    // Nama, teknologi, tahun, jenis, gambar, penjelasan, link, warna kartu.
    $works = [
        ['Flex Mansion', 'Toko • HR • Finance', '2026', 'Aplikasi web internal', '/images/projects/flexmansion.webp',
            'Sistem untuk mengelola perusahaan Flex Mansion dalam satu dashboard: stok, penjualan, customer, dan komisi toko, data karyawan dan kehadiran, sampai pengeluaran dan laba rugi. Aplikasinya bersifat internal, jadi hanya bisa dilihat lewat gambar.',
            '/images/projects/flexmansion.webp', '#c9a86a'],
        ['TangkisKu', 'Laravel • Midtrans • SQLite', '2026', 'Website sewa lapangan', '/images/projects/tangkisku.webp',
            'Sistem sewa lapangan badminton. Pelanggan melihat jam kosong, memesan, membayar online lewat Midtrans, lalu mendapat e-tiket berisi kode QR. Pengelola mengatur lapangan, jadwal, dan harga, melayani check-in, serta memantau pendapatan dan okupansi dari satu dashboard.',
            '/images/projects/tangkisku.webp', '#17603a'],
        ['POS Naufal App', 'Python • Kivy • Firebase', '2026', 'Aplikasi mobile', '/images/projects/pos-naufal.svg',
            'Aplikasi kasir Android: login, katalog & stok produk, scan barcode, keranjang, dan cetak struk ke printer thermal.',
            'https://github.com/naufalrashendria/projek-aplikasi', '#12806c'],
        ['Portofolio Ini', 'Laravel • Tailwind • JavaScript', '2026', 'Website', '/images/projects/portofolio.webp',
            'Situs yang sedang kamu buka. Kartu ID di halaman pembukanya bisa ditarik, diayun, dan dibalik.',
            'https://github.com/naufalrashendria', '#0f9d82'],
    ];
    // Id bagian => judul bagian, lalu isinya: tempat, judul, periode, label, cerita singkat; terbaru di atas. Periode dan cerita yang kosong tidak ditampilkan.
    $timelines = [
        'education' => ['Pendidikan', [
            ['Politeknik Elektronika Negeri Surabaya', 'Teknik Informatika', 'Sekarang', 'Perguruan tinggi', ''],
            ['SMKN 1 Kota Kediri', 'Teknik Komputer dan Jaringan', '', 'SMK', ''],
        ]],
        'experience' => ['Pengalaman', [
            ['PT Ordo Teknologi Karya', 'Web Developer', '09 Nov 2026 – 27 Feb 2027', 'Magang',
                'Membantu tim mengembangkan aplikasi web dengan Laravel dan Tailwind. Saya membuat tampilan halaman dari desain, menghubungkannya ke database, dan memperbaiki bug. Di sini saya belajar bekerja dalam tim dan menulis kode yang mudah dilanjutkan orang lain.'],
        ]],
    ];
    // Nama skill => ikon di public/images/skills (dari simpleicons.org), jenis, dipakai untuk apa. Empat pertama di orbit satu, sisanya di orbit dua.
    $skills = [
        'HTML5' => ['html5', 'Frontend', 'Dipakai di Portofolio Ini'],
        'JavaScript' => ['javascript', 'Frontend', 'Dipakai di Portofolio Ini'],
        'Tailwind CSS' => ['tailwindcss', 'Frontend', 'Dipakai di Portofolio Ini'],
        'PHP' => ['php', 'Backend', 'Dipakai di TangkisKu'],
        'Laravel' => ['laravel', 'Backend', 'Dipakai di TangkisKu'],
        'Python' => ['python', 'Mobile', 'Dipakai di POS Naufal App'],
        'Firebase' => ['firebase', 'Database', 'Dipakai di POS Naufal App'],
        'GitHub' => ['github', 'Tools', 'Tempat menyimpan kode'],
    ];
    // Ikon garis untuk hero, bagian Tentang, dan kontak (dari lucide.dev), dicari lewat label kolom form atau label link; TikTok dari simpleicons.org.
    $icons = [
        'Nama' => '<path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>',
        'Email' => '<rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>',
        'Pesan' => '<path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>',
        'GitHub' => '<path d="M15 22v-4a4.8 4.8 0 0 0-1-3.5c3 0 6-2 6-5.5.08-1.25-.27-2.48-1-3.5.28-1.15.28-2.35 0-3.5 0 0-1 0-3 1.5-2.64-.5-5.36-.5-8 0C6 2 5 2 5 2c-.3 1.15-.3 2.35 0 3.5A5.403 5.403 0 0 0 4 9c0 3.5 3 5.5 6 5.5-.39.49-.68 1.05-.85 1.65-.17.6-.22 1.23-.15 1.85v4"/><path d="M9 18c-4.51 2-5-2-7-2"/>',
        'LinkedIn' => '<path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-4 0v7h-4v-7a6 6 0 0 1 6-6z"/><rect width="4" height="12" x="2" y="9"/><circle cx="4" cy="4" r="2"/>',
        'Instagram' => '<rect width="20" height="20" x="2" y="2" rx="5"/><circle cx="12" cy="12" r="4"/><path d="M17.5 6.5h.01"/>',
        'TikTok' => '<path fill="currentColor" stroke="none" d="M12.525.02c1.31-.02 2.61-.01 3.91-.02.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.05-2.89-.35-4.2-.97-.57-.26-1.1-.59-1.62-.93-.01 2.92.01 5.84-.02 8.75-.08 1.4-.54 2.79-1.35 3.94-1.31 1.92-3.58 3.17-5.91 3.21-1.43.08-2.86-.31-4.08-1.03-2.02-1.19-3.44-3.37-3.65-5.71-.02-.5-.03-1-.01-1.49.18-1.9 1.12-3.72 2.58-4.96 1.66-1.44 3.98-2.13 6.15-1.72.02 1.48-.04 2.96-.04 4.44-.99-.32-2.15-.23-3.02.37-.63.41-1.11 1.04-1.36 1.75-.21.51-.15 1.07-.14 1.61.24 1.64 1.82 3.02 3.5 2.87 1.12-.01 2.19-.66 2.77-1.61.19-.33.4-.67.41-1.06.1-1.79.06-3.57.07-5.36.01-4.03-.01-8.05.02-12.07z"/>',
        'Lokasi' => '<path d="M20 10c0 5-5.5 10.2-7.4 11.8a1 1 0 0 1-1.2 0C9.5 20.2 4 15 4 10a8 8 0 0 1 16 0"/><circle cx="12" cy="10" r="3"/>',
        'Kode' => '<path d="m18 16 4-4-4-4M6 8l-4 4 4 4M14.5 4l-5 16"/>',
        'Kilau' => '<path d="M10 4l1.8 5.2L17 11l-5.2 1.8L10 18l-1.8-5.2L3 11l5.2-1.8zM19 3v4M17 5h4M19 17v4M17 19h4"/>',
        'Centang' => '<path d="M20 6 9 17l-5-5"/>',
        'Kirim' => '<path d="M14.536 21.686a.5.5 0 0 0 .937-.024l6.5-19a.496.496 0 0 0-.635-.635l-19 6.5a.5.5 0 0 0-.024.937l7.93 3.18a2 2 0 0 1 1.112 1.11zM21.854 2.147l-10.94 10.939"/>',
        'Buka' => '<path d="M15 3h6v6M10 14 21 3M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/>',
        'Komentar' => '<path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z"/>',
        'Foto' => '<path d="M16 5h6M19 2v6M21 11.5V19a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h7.5"/><path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21"/><circle cx="9" cy="9" r="2"/>',
        'CV (PDF)' => '<path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7zM14 2v4a2 2 0 0 0 2 2h4M10 9H8M16 13H8M16 17H8"/>',
    ];
    // Warna kotak ikon di "Temukan Saya"; yang tidak ada di sini memakai abu-abu.
    $brands = ['GitHub' => '#000', 'LinkedIn' => '#0a66c2', 'Instagram' => 'linear-gradient(45deg,#f9a13a,#e1306c 50%,#833ab4)', 'TikTok' => '#000'];
    // Splits a title into letters that rise one by one (.letter in app.css); $start continues the stagger of a previous part.
    $letters = function (string $text, int $start = 0): string {
        return implode(' ', array_map(function (string $word) use (&$start): string {
            $spans = array_map(function (string $letter) use (&$start): string {
                return '<span class="letter" style="--i:'.$start++.'">'.e($letter).'</span>';
            }, mb_str_split($word));

            return '<span class="letters">'.implode('', $spans).'</span>';
        }, explode(' ', $text)));
    };
@endphp

<div id="intro" aria-hidden="true"><div class="intro-dot"></div></div>

<header class="site-header pointer-events-none fixed inset-x-0 top-0 z-50 bg-[linear-gradient(to_bottom,var(--bg),transparent)]">
    <div class="mx-auto flex h-20 max-w-7xl items-center justify-between px-6 md:px-10">
        <a href="#top" class="pointer-events-auto shrink-0 text-lg font-bold uppercase tracking-tight">naufal<span class="text-(--accent)">.</span></a>
        <div id="menu" class="pointer-events-auto relative">
            <button type="button" id="menu-toggle" aria-label="Menu" aria-expanded="false" aria-controls="menu-panel" class="relative z-10 block h-10 w-25 overflow-hidden rounded-full bg-(--accent) font-semibold uppercase tracking-tight text-(--bg)">
                <span aria-hidden="true" class="menu-slider"><span data-text="Menu">Menu</span><span data-text="Tutup">Tutup</span></span>
            </button>
            <div id="menu-panel" inert data-lenis-prevent class="absolute -right-2.5 -top-2.5 max-h-[calc(100svh-20px)] w-75 overflow-y-auto rounded-[25px] border border-white/10 bg-[#0f1a18]/95 px-10 pb-10 pt-20 backdrop-blur-sm">
                <nav aria-label="Menu utama" class="flex flex-col gap-3.5">
                    @foreach (['about' => 'Tentang', 'works' => 'Proyek', 'education' => 'Pendidikan', 'experience' => 'Pengalaman', 'skills' => 'Keahlian', 'contact' => 'Kontak'] as $id => $label)
                        <a href="#{{ $id }}" style="--i:{{ $loop->index }}" class="menu-link text-[42px] leading-none tracking-tight hover:text-(--accent)">{{ $label }}</a>
                    @endforeach
                </nav>
                <div class="mt-10 flex flex-wrap gap-x-6 gap-y-2">
                    @foreach (array_filter($links) as $label => $url)
                        <a href="{{ $url }}" target="_blank" rel="noopener" style="--i:{{ $loop->index + 3 }}" class="menu-link hover:text-(--accent)">{{ $label }}</a>
                    @endforeach
                    <a href="mailto:{{ $email }}" style="--i:4" class="menu-link hover:text-(--accent)">Email</a>
                    <button type="button" id="motion-toggle" style="--i:5" class="menu-link min-h-11 text-left hover:text-(--accent)">Jeda animasi</button>
                </div>
            </div>
        </div>
    </div>
</header>

<main>
    <section id="top" class="relative flex h-svh min-h-190 max-[359px]:min-h-212.5 flex-col justify-end md:min-h-170 md:justify-center overflow-x-clip border-b border-[#eff6f41f]">
        <div id="hero-background" aria-hidden="true" class="pointer-events-none absolute inset-0 overflow-hidden"></div>
        <div class="relative mx-auto w-full max-w-7xl px-6 pb-10 md:px-10 md:pb-0 md:pt-20">
            {{-- Originkit Cobalt Sprite (React) is mounted here by app.js: right of the name on phones, below the card on tablets, between text and card on desktops --}}
            <div id="hero-sprite" aria-hidden="true" class="absolute z-1 touch-manipulation select-none right-3 -top-10 size-28 md:bottom-0 md:right-18 md:top-auto md:size-44 lg:left-122 lg:right-90 lg:h-75 lg:w-auto xl:right-102"></div>
            <p class="hero-in micro-label flex items-center gap-2.5 py-1 normal-case! tracking-[.2em]!" style="--d:.1s"><span aria-hidden="true" class="size-2 rounded-full bg-(--accent) shadow-[0_0_12px_2px_var(--accent)]"></span>halo, saya</p>
            <h1 id="hero-name" data-reveal="letters" class="mt-3 text-[13.4vw] font-extrabold leading-[.94] tracking-[-.02em] md:mt-4 md:text-[7.5vw] lg:text-[min(8vw,124px)]">
                <span class="sr-only">Naufal Rashendria Syairianto</span>
                <span aria-hidden="true" class="block">{!! $letters('NAUFAL') !!}</span>
                <span aria-hidden="true" class="hero-outline block">{!! $letters('RASHENDRIA', 6) !!}</span>
            </h1>
            <div class="hero-in" style="--d:.45s">
                <p class="mt-4 text-lg font-medium tracking-tight md:mt-6 md:text-2xl">Seorang <span class="font-bold text-(--accent)">Web &amp; Android Developer</span></p>
                <p class="mt-2 max-w-md text-base leading-relaxed md:mt-3 md:max-w-[min(28rem,42vw)] md:text-lg">Membuat aplikasi web dengan Laravel dan aplikasi Android dengan Python.</p>
                <ul class="mt-3 flex flex-wrap gap-x-5 gap-y-1 text-sm max-[359px]:hidden md:mt-4">
                    @foreach (['Lokasi' => 'Indonesia', 'Kode' => 'Mahasiswa PENS'] as $icon => $fact)
                        <li class="flex items-center gap-2"><svg aria-hidden="true" viewBox="0 0 24 24" class="line-icon size-4 text-(--accent)">{!! $icons[$icon] !!}</svg>{{ $fact }}</li>
                    @endforeach
                </ul>
                <div class="mt-5 flex flex-wrap gap-3 md:mt-6">
                    <a href="#works" class="hero-button">Lihat proyek <span aria-hidden="true" class="grid size-7 place-items-center rounded-full bg-(--bg)/15">↗</span></a>
                    <a href="#contact" class="hero-button quiet">Kontak saya <span aria-hidden="true">→</span></a>
                </div>
                {{-- phones have no room for these next to the card, the menu lists them there --}}
                <ul class="mt-6 flex gap-3 max-md:hidden">
                    @foreach ([...array_filter($links), 'Email' => "mailto:{$email}"] as $label => $url)
                        <li><a href="{{ $url }}" aria-label="{{ $label }}" @if ($label !== 'Email') target="_blank" rel="noopener" @endif class="grid size-11 place-items-center rounded-full border border-[#eff6f440] bg-(--bg)/60 transition-colors duration-300 hover:border-(--accent) hover:text-(--accent)"><svg aria-hidden="true" viewBox="0 0 24 24" class="line-icon size-5">{!! $icons[$label] !!}</svg></a></li>
                    @endforeach
                </ul>
            </div>
        </div>
        {{-- ID card on a printed strap from the top edge. app.js makes it swing, draggable and turn over on click, without JS it hangs still --}}
        <div class="hero-in pointer-events-none absolute inset-0 z-10 mx-auto max-w-7xl" style="--d:.1s">
            <div id="lanyard">
                <svg aria-hidden="true" class="lanyard-strap">
                    <defs>
                        {{-- metal: "metal" runs down the clamp with a hard horizon line like polished steel, "round" shades a cylinder from side to side --}}
                        <linearGradient id="metal" x2="0" y2="1"><stop stop-color="#fff"/><stop offset=".12" stop-color="#d9d8e2"/><stop offset=".46" stop-color="#8f8d9c"/><stop offset=".54" stop-color="#5d5b69"/><stop offset=".6" stop-color="#b4b2c0"/><stop offset=".88" stop-color="#efeef5"/><stop offset="1" stop-color="#9a98a7"/></linearGradient>
                        <linearGradient id="metal-round"><stop stop-color="#3b3a45"/><stop offset=".3" stop-color="#f7f6fb"/><stop offset=".55" stop-color="#a3a1af"/><stop offset="1" stop-color="#2f2e38"/></linearGradient>
                        <linearGradient id="metal-sides"><stop stop-opacity=".55"/><stop offset=".14" stop-opacity="0"/><stop offset=".84" stop-opacity="0"/><stop offset="1" stop-opacity=".6"/></linearGradient>
                        <linearGradient id="metal-ring" x2="0" y2="1"><stop stop-color="#6b6977"/><stop offset=".3" stop-color="#dddce6"/><stop offset=".62" stop-color="#a5a3b1"/><stop offset="1" stop-color="#454350"/></linearGradient>
                        <linearGradient id="metal-behind"><stop stop-color="#454350"/><stop offset="1" stop-color="#6d6a79"/></linearGradient>
                        <linearGradient id="metal-glint"><stop stop-color="#fff" stop-opacity="0"/><stop offset=".5" stop-color="#fff" stop-opacity=".75"/><stop offset="1" stop-color="#fff" stop-opacity="0"/></linearGradient>
                        {{-- clamp, swivel and ring in one piece. The ring goes through the card: its left half lies over the front and dips into the slot,
                             its right half runs behind, so it shows only above the card's edge (y 20) and through the slot (y 35 to 48) --}}
                        <clipPath id="ring-behind"><path d="M30 -20H60V20H30zM30 35H60V48H30z"/></clipPath>
                        <clipPath id="ring-shadow"><path d="M0 20H60V35H0z"/></clipPath>
                        <clipPath id="clamp-shape"><rect x="5" y="-19" width="50" height="25" rx="4.5"/></clipPath>
                        <symbol id="lanyard-clip" viewBox="0 -20 60 66">
                            <g fill="none">
                                <g clip-path="url(#ring-behind)"><path d="M30 10A13 16 0 0 1 30 42" stroke="#1b1a22" stroke-width="6.8"/><path d="M30 10A13 16 0 0 1 30 42" stroke="url(#metal-behind)" stroke-width="5.4"/><path d="M36 13.5A13 16 0 0 1 37.5 37.5" stroke="#b9b7c5" stroke-width="1.2" stroke-linecap="round"/></g>
                                {{-- the shadow it throws on the card: stacked strokes instead of a blur filter, which would be redrawn on every frame of a turn --}}
                                <g clip-path="url(#ring-shadow)" stroke="#000" stroke-opacity=".12"><path d="M34 13A13 16 0 0 0 34 45" stroke-width="13"/><path d="M34 13A13 16 0 0 0 34 45" stroke-width="11.5"/><path d="M34 13A13 16 0 0 0 34 45" stroke-width="10"/><path d="M34 13A13 16 0 0 0 34 45" stroke-width="8.5"/><path d="M34 13A13 16 0 0 0 34 45" stroke-width="7"/><path d="M34 13A13 16 0 0 0 34 45" stroke-width="5.5"/></g>
                                <path d="M30 10A13 16 0 0 0 30 42" stroke="#1b1a22" stroke-width="6.8"/>
                                <path d="M30 10A13 16 0 0 0 30 42" stroke="url(#metal-ring)" stroke-width="5.4"/>
                                <path d="M30 11.8A11.2 14.2 0 0 0 30 40.2" stroke="#000" stroke-opacity=".3" stroke-width="1.6"/>
                                <path d="M23 12.6A14 17 0 0 0 20.6 37" stroke="#fff" stroke-opacity=".9" stroke-width="1.3" stroke-linecap="round"/>
                            </g>
                            <rect x="24.5" y="4" width="11" height="10" rx="2.5" fill="url(#metal-round)" stroke="#1b1a22" stroke-width=".7"/>
                            <path d="M25 10.5H35" stroke="#1b1a22" stroke-opacity=".6"/>
                            <rect x="5" y="-17" width="50" height="25" rx="4.5" fill="#34323d"/>
                            <g clip-path="url(#clamp-shape)">
                                <path d="M5 -19H55V6H5z" fill="url(#metal)"/>
                                <path d="M5 -19H55V6H5z" fill="url(#metal-sides)"/>
                                <path class="clamp-glint" d="M14 6L22 -19H36L28 6z" fill="url(#metal-glint)"/>
                            </g>
                            <rect x="5.4" y="-18.6" width="49.2" height="24.2" rx="4.1" fill="none" stroke="#fff" stroke-opacity=".5" stroke-width=".8"/>
                        </symbol>
                    </defs>
                    <path class="strap-band" d="M-20 0H20V190H-20z" fill="#141716"/>
                    <path class="strap-edge" d="M-20 0V190" stroke="#eff6f433"/>
                    <path class="strap-edge" d="M20 0V190" stroke="#eff6f433"/>
                    <g fill="var(--fg)" font-size="19" font-weight="800" text-anchor="middle" dominant-baseline="central">
                        {{-- badge and name, with the end of the previous name above; one element per letter so each can turn with the strap --}}
                        <g data-at="66" transform="matrix(0 1 -1 0 0 66)"><circle r="10.5" fill="none" stroke="var(--fg)" stroke-width="2"/><text font-size="13" font-style="italic">N</text></g>
                        @foreach ([11 => 'u', 21 => 'f', 31 => 'a', 40 => 'l', 88 => 'N', 101 => 'a', 113 => 'u', 123 => 'f', 133 => 'a', 142 => 'l'] as $at => $letter)
                            <text data-at="{{ $at }}" transform="matrix(0 1 -1 0 0 {{ $at }})">{{ $letter }}</text>
                        @endforeach
                    </g>
                </svg>
                <div class="lanyard-card">
                    <div class="lanyard-flip absolute inset-x-0 bottom-0 top-5">
                        <div class="lanyard-face">
                            <svg aria-hidden="true" class="lanyard-clip"><use href="#lanyard-clip"/></svg>
                            <div class="lanyard-print">
                                <div aria-hidden="true">
                                    <span class="micro-label absolute left-4 top-3 text-(--fg)!">&lt;/&gt;</span>
                                    <span class="micro-label absolute right-4 top-3">///</span>
                                    <p class="absolute inset-x-0 top-8 text-center text-[60px] font-extrabold uppercase italic leading-none tracking-tighter">Naufal</p>
                                    <p class="lanyard-outline absolute inset-x-0 top-22 text-center text-[25px] font-extrabold uppercase italic leading-none">Rashendria</p>
                                    <pre class="absolute left-4 top-32 rounded-md border border-[#eff6f466] p-2 font-['JetBrains_Mono',monospace] text-[7.5px] leading-normal"><span class="text-(--accent-2)">const</span> naufal = {
  role: 'Developer',
  web: 'Laravel',
  app: 'Python',
};</pre>
                                    <div class="absolute right-4 top-32 grid grid-cols-2 gap-1.5 text-[17px]">
                                        @foreach (['laravel', 'php', 'python', 'tailwindcss'] as $icon)
                                            <span class="grid size-7.5 place-items-center rounded-md border border-[#eff6f466]"><span class="skill-icon" style="--icon:url('/images/skills/{{ $icon }}.svg')"></span></span>
                                        @endforeach
                                    </div>
                                    <p class="absolute inset-x-3 top-53 flex justify-between text-[43px] font-extrabold uppercase italic leading-none tracking-tighter text-(--accent)"><span>Web</span><span>Dev</span></p>
                                </div>
                                <img src="/images/naufal.webp" alt="Kartu ID Naufal, Web Developer" width="746" height="902" fetchpriority="high" draggable="false" class="absolute bottom-0 left-1/2 h-62.5 w-auto max-w-none -translate-x-1/2 grayscale">
                                <div aria-hidden="true" class="absolute inset-x-0 bottom-0 h-28 bg-linear-to-t from-[#0c0f0f] to-transparent"></div>
                                <p aria-hidden="true" class="absolute bottom-4 left-4 rounded-full border border-[#eff6f4b3] bg-[#0c0f0f] px-3.5 py-2 text-[13px] font-semibold leading-none">{{ '@'.basename($links['GitHub']) }}</p>
                            </div>
                        </div>
                        <div class="lanyard-face lanyard-back" inert>
                            <svg aria-hidden="true" class="lanyard-clip"><use href="#lanyard-clip"/></svg>
                            <div class="lanyard-print">
                                {{-- the badge printed on the strap, large --}}
                                <p aria-hidden="true" class="mx-auto mt-16 grid size-40 place-items-center rounded-full border-[6px] border-(--fg) pr-2 text-[96px] font-extrabold italic leading-none">N</p>
                                <p class="mt-5 text-center text-sm font-semibold">{{ '@'.basename($links['GitHub']) }}</p>
                                <div class="absolute bottom-5 left-5">
                                    <p class="text-5xl font-extrabold italic leading-none tracking-tighter">PENS</p>
                                    <p class="micro-label mt-2 max-w-37.5">Terbuka untuk proyek</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    {{-- invisible and as large as the card: for keyboards and screen readers, a click anywhere on the card works too --}}
                    <button type="button" aria-label="Balik kartu" aria-pressed="false" class="absolute inset-x-0 bottom-0 top-5 rounded-[26px] focus-visible:-outline-offset-8!"></button>
                </div>
            </div>
        </div>
    </section>

    {{-- overflow-x-clip: the rings and labels reach past the photo and must not widen the page --}}
    <section id="about" class="overflow-x-clip">
      <div class="mx-auto max-w-7xl px-6 pb-16 pt-24 md:px-10 md:pb-24 md:pt-32">
        <p data-reveal class="micro-label flex items-center gap-2 tracking-[.2em]!"><svg aria-hidden="true" viewBox="0 0 24 24" class="line-icon size-4">{!! $icons['Kilau'] !!}</svg>01 / Profil</p>
        <h2 data-reveal="letters" class="mt-4 text-5xl font-extrabold leading-none tracking-tight md:text-8xl">
            <span class="sr-only">Tentang Saya</span>
            <span aria-hidden="true"><span>{!! $letters('Tentang') !!}</span> <span class="text-(--accent)">{!! $letters('Saya', 7) !!}</span></span>
        </h2>
        <p data-reveal class="mt-4 text-[#eff6f4b3] md:text-lg">Mengubah ide menjadi aplikasi yang bisa dipakai</p>
        <div class="mt-12 grid items-center gap-20 md:mt-10 md:grid-cols-12 md:gap-12">
            <div data-reveal class="space-y-6 text-lg leading-relaxed md:col-span-6 lg:col-span-7 lg:max-w-2xl lg:text-xl lg:leading-relaxed">
                @foreach ($about as $paragraph)
                    <p @class(['text-[#eff6f4bf]' => ! $loop->first])>{{ $paragraph }}</p>
                @endforeach
                <ul class="flex flex-wrap gap-x-5 gap-y-2 font-mono text-xs">
                    @foreach ($aboutPoints as $point)
                        <li class="flex items-center gap-2"><svg aria-hidden="true" viewBox="0 0 24 24" class="line-icon size-4 text-(--accent)">{!! $icons['Centang'] !!}</svg>{{ $point }}</li>
                    @endforeach
                </ul>
            </div>
            <div data-reveal class="md:col-span-6 lg:col-span-5">
                {{-- the mouse uncovers the same photo in night light, see .about-night in app.css --}}
                <div class="about-photo">
                    <div class="about-frame">
                        <img src="/images/naufal-tentang.webp" alt="Naufal berkacamata, menoleh ke samping" width="1110" height="1372" loading="lazy" draggable="false">
                        <img src="/images/naufal-sinematik.webp" alt="" width="960" height="960" loading="lazy" draggable="false" class="about-night">
                    </div>
                    <p class="about-tag"><span aria-hidden="true" class="size-2 rounded-full bg-(--accent) shadow-[0_0_10px_1px_var(--accent)]"></span>Mahasiswa PENS</p>
                    <p class="about-tag"><svg aria-hidden="true" viewBox="0 0 24 24" class="line-icon size-4 text-(--accent)">{!! $icons['Kode'] !!}</svg>buat / belajar / ulangi</p>
                </div>
            </div>
        </div>
      </div>
    </section>

    <section id="works" class="overflow-clip pb-24 pt-16 md:pb-32 md:pt-24">
        <div class="mx-auto mb-12 max-w-7xl px-6 text-center md:mb-16 md:px-10">
            <p data-reveal class="micro-label mx-auto w-fit rounded-full border border-[#8fe3d266] px-4 py-2">{{ count($works) }} proyek</p>
            <h2 data-reveal="letters" class="mt-6 font-extrabold leading-none tracking-tight" style="font-size:clamp(44px,8.5vw,124px)">
                <span class="sr-only">Proyek pilihan</span>
                <span aria-hidden="true">{!! $letters('Proyek') !!}</span>
                {{-- starts at 5, so the colours carry on from the first word --}}
                <span aria-hidden="true" class="relative inline-block">{!! $letters('pilihan', 5) !!}<svg viewBox="0 0 300 24" preserveAspectRatio="none" class="works-stroke"><path pathLength="1" d="M4 17C70 5 150 3 296 9C210 9 130 13 84 21"/></svg></span>
            </h2>
            <p data-reveal class="mx-auto mt-8 max-w-md leading-relaxed text-[#eff6f4cc] md:text-lg">Aplikasi web, aplikasi mobile, dan website yang pernah saya buat.</p>
        </div>
        {{-- app.js turns the list into a 3D carousel (.reel-ready): one project in front, its neighbours turned away on both sides --}}
        <div data-reveal class="relative mx-auto max-w-7xl px-6 md:px-10">
            <ol id="works-reel" class="grid gap-12 md:grid-cols-2" aria-label="Daftar proyek">
                @foreach ($works as [$name, $tags, $year, $category, $image, $desc, $url, $color])
                    <li>
                        <a href="{{ $url }}" target="_blank" rel="noopener" draggable="false" data-project data-color="{{ $color }}" data-meta="{{ $category }} · {{ $year }} · {{ str_replace(' • ', ', ', $tags) }}" style="--tint:{{ $color }}" class="block">
                            <div data-cover class="work-cover"><img src="{{ $image }}" alt="Tampilan {{ $name }}" loading="lazy" draggable="false" class="h-full w-full object-cover object-left-top"></div>
                            <div class="work-text">
                                <p class="font-mono text-xs uppercase tracking-wider text-[#eff6f4cc]">{{ $category }} · {{ $year }}</p>
                                <h3 class="mt-2 text-3xl font-extrabold leading-none tracking-tight md:text-4xl">{{ $name }}</h3>
                                <p data-desc class="mt-3 text-sm leading-relaxed text-[#eff6f4cc]">{{ $desc }}</p>
                                <p class="mt-4 flex flex-wrap items-center justify-center gap-2">
                                    <span class="rounded-full bg-(image:--mint) px-5 py-2.5 text-sm font-bold text-(--bg)">Lihat detail</span>
                                    @foreach (explode(' • ', $tags) as $tag)<span class="rounded-full border border-[#eff6f440] px-3 py-1.5 text-xs">{{ $tag }}</span>@endforeach
                                </p>
                            </div>
                        </a>
                    </li>
                @endforeach
            </ol>
            <div id="reel-nav" hidden>
                <button type="button" aria-label="Proyek sebelumnya" data-step="-1">←</button>
                <p aria-live="polite" class="font-mono text-xs text-[#eff6f4cc]"><span class="sr-only"></span><span aria-hidden="true"></span></p>
                <button type="button" aria-label="Proyek berikutnya" data-step="1">→</button>
            </div>
        </div>
        <div class="mx-auto mt-12 max-w-7xl px-6 text-center md:px-10">
            <a href="https://github.com/naufalrashendria" target="_blank" rel="noopener" class="inline-flex min-h-11 items-center border-b border-[#eff6f440] text-base transition-colors hover:border-(--accent) hover:text-(--accent)">Repo lainnya di GitHub ↗</a>
        </div>
    </section>

    <div class="mx-auto grid max-w-7xl gap-16 overflow-x-clip px-6 pt-20 md:grid-cols-2 md:gap-12 md:px-10 md:pt-32 lg:gap-20">
        @foreach ($timelines as $id => [$title, $items])
            <section id="{{ $id }}">
                <h2 data-reveal="letters" class="mb-10 font-extrabold uppercase leading-none tracking-tight md:mb-14" style="font-size:clamp(40px,5vw,68px)">
                    <span class="sr-only">{{ $title }}</span>
                    <span aria-hidden="true">{!! $letters($title) !!}</span>
                </h2>
                <ol>
                    @foreach ($items as [$place, $name, $period, $tag, $desc])
                        <li data-reveal style="--d:{{ $loop->index * .12 }}s" class="group relative flex gap-5 pb-12 last:pb-0 md:gap-6">
                            @unless ($loop->last)<span aria-hidden="true" class="absolute bottom-0 left-5.25 top-11 w-0.5 bg-[#eff6f426]"></span>@endunless
                            {{-- the newest item is lit, the others light up on hover --}}
                            <span aria-hidden="true" class="grid size-11 shrink-0 place-items-center rounded-full border font-bold tabular-nums transition-colors duration-300 {{ $loop->first ? 'border-(--accent-2) bg-(--accent-2)/12 text-(--accent-2)' : 'border-[#eff6f440] text-[#eff6f4b3] group-hover:border-(--accent-2) group-hover:text-(--accent-2)' }}">{{ $loop->iteration }}</span>
                            <div class="min-w-0 flex-1 pt-2 transition-opacity duration-300 {{ $loop->first ? '' : 'opacity-70 group-hover:opacity-100' }}">
                                <h3 class="text-2xl font-bold leading-tight tracking-tight">{{ $place }}</h3>
                                <div class="mt-2 flex flex-wrap items-center justify-between gap-x-4 gap-y-2">
                                    <p class="text-base font-semibold text-[#eff6f4cc] md:text-lg">{{ $name }}</p>
                                    @if ($period)<p class="shrink-0 rounded-full border border-[#eff6f440] px-3 py-1 font-mono text-xs text-[#eff6f4cc]">{{ $period }}</p>@endif
                                </div>
                                <p class="mt-3 inline-block rounded-md border border-[#eff6f426] bg-[#eff6f40d] px-2.5 py-1 text-sm text-[#eff6f4cc]">{{ $tag }}</p>
                                @if ($desc)<p class="mt-4 text-base leading-relaxed text-[#eff6f4cc]">{{ $desc }}</p>@endif
                            </div>
                        </li>
                    @endforeach
                </ol>
            </section>
        @endforeach
    </div>

    <section id="skills" class="overflow-x-clip py-20 md:py-32">
        <div class="mx-auto max-w-7xl px-6 md:px-10">
            <h2 data-reveal="letters" class="mb-8 font-extrabold uppercase leading-[.85] tracking-tight md:mb-12" style="font-size:clamp(40px,8vw,104px)">
                <span class="sr-only">Keahlian</span>
                <span aria-hidden="true">{!! $letters('Keahlian') !!}</span>
            </h2>
        </div>
        {{-- two crossing orbits, placed and turned by app.js (.orbit-ready); without JS the skills are a plain wrapping list --}}
        <div id="orbit" data-reveal class="relative mx-auto max-w-275 px-6 md:px-10">
            <svg aria-hidden="true" class="orbit-lines absolute inset-0 hidden h-full w-full" fill="none" stroke="url(#orbit-fade)" stroke-width="1.5">
                <defs><linearGradient id="orbit-fade" x2="0" y2="1"><stop stop-color="var(--fg)" stop-opacity=".12"/><stop offset="1" stop-color="var(--accent-2)" stop-opacity=".7"/></linearGradient></defs>
                <ellipse/><ellipse/>
            </svg>
            <div aria-hidden="true" class="orbit-center hidden">
                <p id="orbit-type" class="micro-label"></p>
                <p id="orbit-name" class="mt-2 text-[26px] font-extrabold leading-none tracking-tighter md:text-6xl"></p>
                <p id="orbit-use" class="mx-auto mt-3 max-w-32.5 text-sm leading-snug text-[#eff6f4b3] md:max-w-none md:text-base"></p>
            </div>
            <ul class="flex flex-wrap justify-center gap-4">
                @foreach ($skills as $name => [$icon, $type, $use])
                    <li class="orbit-item" style="--icon:url('/images/skills/{{ $icon }}.svg')">
                        <button type="button" data-name="{{ $name }}" data-type="{{ $type }}" data-use="{{ $use }}" class="group flex flex-col items-center gap-2">
                            <span class="orbit-disc"><span aria-hidden="true" class="skill-icon"></span></span>
                            <span class="orbit-label text-sm font-semibold">{{ $name }}</span>
                            <span class="sr-only">{{ $type }}. {{ $use }}</span>
                        </button>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>

    <section id="contact" class="overflow-x-clip border-t border-[#eff6f41f]">
        <div class="mx-auto max-w-7xl px-6 py-20 md:px-10 md:py-28">
            <h2 data-reveal="letters" class="mb-10 text-center font-extrabold leading-none tracking-tight md:mb-14" style="font-size:clamp(40px,6vw,80px)">
                <span class="sr-only">Hubungi Saya</span>
                <span aria-hidden="true">{!! $letters('Hubungi Saya') !!}</span>
            </h2>
            {{-- left: message form and links, right: comment form and comments; one column on phones --}}
            <div class="grid gap-6 lg:grid-cols-[36fr_64fr] lg:gap-8">
                <div class="flex min-w-0 flex-col gap-6 lg:gap-8">
                    <form id="contact-form" method="POST" action="{{ route('contact.store') }}" data-reveal class="contact-card flex flex-col gap-5">
                        @csrf
                        <div class="mb-3">
                            <h3 class="text-3xl font-bold tracking-tight text-(--accent)">Hubungi</h3>
                            <p class="mt-3 leading-relaxed text-[#eff6f4cc]">Ada yang mau didiskusikan? Langsung kirim pesan aja ya!</p>
                        </div>
                        @if (session('contact_sent'))<p role="status" class="contact-notice text-(--accent-2)">Pesan terkirim. Terima kasih, saya balas lewat email.</p>@endif
                        @error('form')<p role="alert" class="contact-notice text-[#ff7d7d]">{{ $message }}</p>@enderror
                        {{-- field, label, autocomplete, longest value (as in StoreContactMessageRequest) --}}
                        @foreach ([['name', 'Nama', 'name', 100], ['email', 'Email', 'email', 255], ['message', 'Pesan', 'off', 5000]] as [$field, $label, $autocomplete, $max])
                            <div>
                                <label for="contact-{{ $field }}" class="sr-only">{{ $label }}</label>
                                <div class="group relative">
                                    <svg aria-hidden="true" viewBox="0 0 24 24" class="line-icon pointer-events-none absolute left-4 top-[18px] size-5 text-[#eff6f499] transition-colors group-focus-within:text-(--accent)">{!! $icons[$label] !!}</svg>
                                    @if ($field === 'message')
                                        <textarea id="contact-message" name="message" rows="5" required maxlength="{{ $max }}" placeholder="Pesan Anda" data-lenis-prevent @error($field) aria-invalid="true" aria-describedby="contact-{{ $field }}-error" @enderror class="contact-field resize-none pl-12">{{ old('message') }}</textarea>
                                    @else
                                        <input id="contact-{{ $field }}" name="{{ $field }}" type="{{ $field === 'email' ? 'email' : 'text' }}" value="{{ old($field) }}" required maxlength="{{ $max }}" placeholder="{{ $label }} Anda" autocomplete="{{ $autocomplete }}" @error($field) aria-invalid="true" aria-describedby="contact-{{ $field }}-error" @enderror class="contact-field pl-12">
                                    @endif
                                </div>
                                @error($field)<p id="contact-{{ $field }}-error" class="mt-2 text-sm text-[#ff7d7d]">{{ $message }}</p>@enderror
                            </div>
                        @endforeach
                        <button class="contact-button"><svg aria-hidden="true" viewBox="0 0 24 24" class="line-icon size-5">{!! $icons['Kirim'] !!}</svg><span>Kirim Pesan</span></button>
                    </form>

                    <div data-reveal class="contact-card flex flex-1 flex-col">
                        <h3 class="text-xl font-bold">Temukan Saya</h3>
                        <ul class="mt-2 divide-y divide-[#eff6f426]">
                            @foreach ([...array_filter($links), 'Email' => "mailto:{$email}"] as $label => $url)
                                <li><a href="{{ $url }}" @if ($label !== 'Email') target="_blank" rel="noopener" @endif class="group flex items-center gap-4 py-3.5">
                                    <span class="grid size-10 shrink-0 place-items-center rounded-lg text-white" style="background:{{ $brands[$label] ?? '#26302e' }}"><svg aria-hidden="true" viewBox="0 0 24 24" class="line-icon size-6">{!! $icons[$label] !!}</svg></span>
                                    <span class="min-w-0 flex-1">
                                        <span class="block text-sm font-bold transition-colors group-hover:text-(--accent)">{{ $label }}</span>
                                        <span class="block truncate text-xs text-[#eff6f4b3]">{{ $label === 'Email' ? $email : '@'.ltrim(basename($url), '@') }}</span>
                                    </span>
                                    <svg aria-hidden="true" viewBox="0 0 24 24" class="line-icon size-4 shrink-0 text-[#eff6f499] transition group-hover:translate-x-0.5 group-hover:text-(--accent)">{!! $icons['Buka'] !!}</svg></a></li>
                            @endforeach
                        </ul>
                        <img src="/images/naufal-tentang.webp" alt="" width="1110" height="1372" loading="lazy" class="mt-6 h-56 w-full rounded-2xl bg-[#0f1a18] object-contain object-bottom pt-4 grayscale lg:min-h-56 lg:grow lg:basis-0">
                    </div>
                </div>

                <div class="flex min-w-0 flex-col gap-6 lg:gap-8">
                    <form id="comment-form" method="POST" action="{{ route('comments.store') }}" enctype="multipart/form-data" data-reveal style="--d:.12s" class="contact-card flex scroll-mt-24 flex-col gap-6">
                        @csrf
                        <h3 class="contact-title"><span><svg aria-hidden="true" viewBox="0 0 24 24" class="line-icon size-6">{!! $icons['Komentar'] !!}</svg></span>Tulis Komentar</h3>
                        @if (session('comment_sent'))<p role="status" class="contact-notice text-(--accent-2)">Komentar terkirim. Terima kasih!</p>@endif
                        @error('comment_form')<p role="alert" class="contact-notice text-[#ff7d7d]">{{ $message }}</p>@enderror
                        <div>
                            <label for="comment-name" class="mb-2 block text-sm font-bold">Nama</label>
                            <input id="comment-name" name="comment_name" value="{{ old('comment_name') }}" required maxlength="60" placeholder="Masukkan nama kamu" autocomplete="name" @error('comment_name') aria-invalid="true" aria-describedby="comment-name-error" @enderror class="contact-field">
                            @error('comment_name')<p id="comment-name-error" class="mt-2 text-sm text-[#ff7d7d]">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="comment-body" class="mb-2 block text-sm font-bold">Komentar</label>
                            <textarea id="comment-body" name="comment" rows="4" required maxlength="500" placeholder="Tulis komentar kamu di sini..." data-lenis-prevent @error('comment') aria-invalid="true" aria-describedby="comment-body-error" @enderror class="contact-field resize-none">{{ old('comment') }}</textarea>
                            @error('comment')<p id="comment-body-error" class="mt-2 text-sm text-[#ff7d7d]">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <p class="mb-2 text-sm font-bold">Foto Profil <span class="font-normal text-[#eff6f4b3]">(opsional)</span></p>
                            <label class="flex min-h-14 cursor-pointer items-center justify-center gap-3 rounded-xl border border-dashed border-[#eff6f466] bg-[#eff6f40d] px-4 transition-colors focus-within:border-(--accent) hover:border-(--accent) has-focus-visible:outline-2 has-focus-visible:outline-offset-3 has-focus-visible:outline-(--fg)">
                                <input id="comment-photo" type="file" name="photo" accept="image/jpeg,image/png,image/webp" aria-describedby="comment-photo-hint" class="sr-only">
                                <svg aria-hidden="true" viewBox="0 0 24 24" class="line-icon size-5">{!! $icons['Foto'] !!}</svg>
                                <img id="comment-photo-preview" alt="" hidden class="size-9 rounded-full object-cover">
                                <span>Pilih Foto Profil</span>
                            </label>
                            <p id="comment-photo-hint" role="status" class="mt-2 truncate text-center text-xs text-[#eff6f4b3]">Ukuran maksimal: 5MB</p>
                            @error('photo')<p role="alert" class="mt-2 text-center text-sm text-[#ff7d7d]">{{ $message }}</p>@enderror
                        </div>
                        <button class="contact-button quiet"><svg aria-hidden="true" viewBox="0 0 24 24" class="line-icon size-5">{!! $icons['Kirim'] !!}</svg><span>Kirim Komentar</span></button>
                    </form>

                    <div data-reveal style="--d:.12s" class="contact-card flex flex-1 flex-col">
                        <h3 class="contact-title"><span><svg aria-hidden="true" viewBox="0 0 24 24" class="line-icon size-6">{!! $icons['Komentar'] !!}</svg></span><span>Komentar <span class="text-(--accent-2)">({{ $commentCount }})</span></span></h3>
                        {{-- as tall as the left column leaves room for, then it scrolls --}}
                        <ul tabindex="0" aria-label="Daftar komentar" data-lenis-prevent class="comment-list mt-4 max-h-[480px] divide-y divide-[#eff6f426] overflow-y-auto pr-2 lg:max-h-none lg:min-h-80 lg:grow lg:basis-0">
                            @forelse ($comments as $comment)
                                <li class="flex gap-4 py-4">
                                    @if ($comment->photo)
                                        <img src="{{ $comment->photo }}" alt="" width="40" height="40" class="size-10 shrink-0 rounded-full object-cover">
                                    @else
                                        <span class="grid size-10 shrink-0 place-items-center rounded-full bg-[#eff6f41a] text-[#eff6f4b3]"><svg aria-hidden="true" viewBox="0 0 24 24" class="line-icon size-5">{!! $icons['Nama'] !!}</svg></span>
                                    @endif
                                    <div class="min-w-0 flex-1">
                                        <div class="flex items-baseline justify-between gap-4">
                                            <p class="min-w-0 wrap-anywhere text-sm font-bold">{{ $comment->name }}</p>
                                            <time datetime="{{ $comment->created_at->toIso8601String() }}" class="shrink-0 text-xs text-[#eff6f4b3]">{{ $comment->created_at->isAfter(now()->subMinute()) ? 'Baru saja' : $comment->created_at->locale('id')->diffForHumans() }}</time>
                                        </div>
                                        <p class="mt-1 whitespace-pre-line wrap-anywhere text-sm leading-relaxed text-[#eff6f4cc]">{{ $comment->body }}</p>
                                    </div>
                                </li>
                            @empty
                                <li class="py-10 text-center text-[#eff6f4b3]">Belum ada komentar. Jadi yang pertama!</li>
                            @endforelse
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<footer class="py-6">
    <div class="micro-label mx-auto flex max-w-7xl flex-col gap-3 text-(--fg)! opacity-70 sm:flex-row sm:items-center sm:justify-between sm:gap-4 px-6 md:px-10">
        <span>© {{ date('Y') }} Naufal</span>
        <span>Dibuat dengan Laravel</span>
        <a href="#top" class="inline-flex min-h-11 items-center hover:text-(--accent)!">Kembali ke atas ↑</a>
    </div>
</footer>
{{-- Project preview: follows the pointer over a cover (app.js) --}}
<div id="project-preview" aria-hidden="true">
    <div class="preview-ring">
        <span class="text-sm font-bold">Lihat</span>
    </div>
</div>
<dialog id="project-detail" aria-labelledby="detail-title" data-lenis-prevent class="m-auto max-h-[92dvh] w-[min(1080px,calc(100%-32px))] overflow-y-auto rounded-3xl border border-[#eff6f426] bg-[#0d1413] text-(--fg) backdrop:bg-black/75">
    <form method="dialog" class="sticky top-0 z-10 h-0 text-right"><button class="micro-label mr-4 mt-4 min-h-11 rounded-full bg-(--bg) px-5 text-(--fg)! transition-colors hover:text-(--accent)! focus-visible:-outline-offset-4!">Tutup ✕</button></form>
    <img id="detail-image" alt="" class="max-h-[58dvh] w-full object-contain">
    <div class="p-6 md:p-10">
        <h3 id="detail-title" class="text-3xl font-bold tracking-tight md:text-5xl"></h3>
        <p id="detail-meta" class="mt-3 font-mono text-[11px] uppercase leading-relaxed tracking-wider text-[#eff6f4b3]"></p>
        <p id="detail-desc" class="mt-5 max-w-2xl leading-relaxed text-[#eff6f4cc] md:text-lg"></p>
        <a id="detail-link" target="_blank" rel="noopener" class="micro-label mt-7 inline-flex min-h-11 items-center rounded-full bg-(image:--mint) px-6 text-(--bg)! transition-colors hover:bg-(--fg) hover:bg-none"></a>
    </div>
</dialog>
<div id="cursor" aria-hidden="true"></div>
</body>
</html>
