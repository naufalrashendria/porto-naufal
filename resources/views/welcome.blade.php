<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Naufal Rashendria Syairianto | Web Developer</title>
    <meta name="description" content="Portofolio Naufal, mahasiswa PENS yang membangun aplikasi web dengan Laravel dan aplikasi Android dengan Python.">
    <meta name="theme-color" content="#0e0f0c">
    <meta property="og:title" content="Naufal Rashendria Syairianto | Web Developer">
    <meta property="og:description" content="Portofolio Naufal, mahasiswa PENS yang membangun aplikasi web dengan Laravel dan aplikasi Android dengan Python.">
    <meta property="og:image" content="{{ asset('images/naufal.webp') }}">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url('/') }}">
    <meta name="twitter:card" content="summary_large_image">
    <link rel="canonical" href="{{ url('/') }}">
    <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'%3E%3Crect width='32' height='32' rx='8' fill='%23f5f5f0'/%3E%3Ctext x='7' y='23' font-family='Arial' font-weight='800' font-size='19' fill='%23171815'%3EN%3C/text%3E%3Ccircle cx='25' cy='21' r='2.6' fill='%23c9ec22'/%3E%3C/svg%3E">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,400..800&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
@php
    // Data diri: isi yang kosong. Link yang kosong tidak ditampilkan.
    $email = 'naufalrashendria@gmail.com';
    $links = ['GitHub' => 'https://github.com/naufalrashendria', 'LinkedIn' => '', 'Instagram' => '', 'CV (PDF)' => ''];
    $manifesto = 'Halo, saya Naufal. Saat ini saya kuliah di Politeknik Elektronika Negeri Surabaya (PENS), setelah lulus dari jurusan TKJ di SMKN 1 Kota Kediri. Sekarang saya fokus membangun aplikasi web dengan Laravel dan aplikasi Android dengan Python, dari tampilan sampai database.';
    // Nama, teknologi, tahun, jenis, gambar, penjelasan, link, warna latar panel pratinjau.
    $works = [
        ['Flex Mansion', 'Toko • HR • Finance', '2026', 'Aplikasi web internal', '/images/projects/flexmansion.webp',
            'Sistem untuk mengelola perusahaan Flex Mansion dalam satu dashboard: stok, penjualan, customer, dan komisi toko, data karyawan dan kehadiran, sampai pengeluaran dan laba rugi. Aplikasinya bersifat internal, jadi hanya bisa dilihat lewat gambar.',
            '/images/projects/flexmansion.webp', '#c9a86a'],
        ['TangkisKu', 'Laravel • Midtrans • SQLite', '2026', 'Website sewa lapangan', '/images/projects/tangkisku.webp',
            'Sistem sewa lapangan badminton. Pelanggan melihat jam kosong, memesan, membayar online lewat Midtrans, lalu mendapat e-tiket berisi kode QR. Pengelola mengatur lapangan, jadwal, dan harga, melayani check-in, serta memantau pendapatan dan okupansi dari satu dashboard.',
            '/images/projects/tangkisku.webp', '#17603a'],
        ['POS Naufal App', 'Python • Kivy • Firebase', '2026', 'Aplikasi mobile', '/images/projects/pos-naufal.svg',
            'Aplikasi kasir Android: login, katalog & stok produk, scan barcode, keranjang, dan cetak struk ke printer thermal.',
            'https://github.com/naufalrashendria/projek-aplikasi', '#5b7a1c'],
        ['Portofolio Ini', 'Laravel • Tailwind • WebGL', '2026', 'Website', '/images/projects/portofolio.webp',
            'Situs yang sedang kamu buka. Foto di bagian Tentang digambar ulang dari puluhan ribu partikel WebGL.',
            'https://github.com/naufalrashendria', '#2f5d4a'],
    ];
    // Id bagian => judul bagian, lalu isinya: tempat, judul, periode, label, cerita singkat; terbaru di atas. Periode dan cerita yang kosong tidak ditampilkan.
    $timelines = [
        'education' => ['Pendidikan', [
            ['Politeknik Elektronika Negeri Surabaya', 'Teknik Informatika', 'Sekarang', 'Perguruan tinggi', ''],
            ['SMKN 1 Kota Kediri', 'Teknik Komputer dan Jaringan', '', 'SMK', ''],
        ]],
        'experience' => ['Pengalaman', [
            ['PT Ordo Teknologi Karya', 'Web Developer', 'Jan 2026 – Jun 2026', 'Magang',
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

<header class="site-header pointer-events-none fixed inset-x-0 top-0 z-50 bg-[linear-gradient(to_bottom,var(--bg),transparent)]">
    <div class="mx-auto flex h-20 max-w-[1280px] items-center justify-between px-6 md:px-10">
        <a href="#top" class="pointer-events-auto shrink-0 text-lg font-bold uppercase tracking-tight">naufal<span class="text-[var(--accent)]">.</span></a>
        <div id="menu" class="pointer-events-auto relative">
            <button type="button" id="menu-toggle" aria-label="Menu" aria-expanded="false" aria-controls="menu-panel" class="relative z-10 block h-10 w-[100px] overflow-hidden rounded-full bg-[var(--accent)] font-semibold uppercase tracking-tight text-[var(--bg)]">
                <span aria-hidden="true" class="menu-slider"><span data-text="Menu">Menu</span><span data-text="Tutup">Tutup</span></span>
            </button>
            <div id="menu-panel" inert data-lenis-prevent class="absolute -right-2.5 -top-2.5 max-h-[calc(100svh-20px)] w-[300px] overflow-y-auto rounded-[25px] border border-white/10 bg-[#24261e]/95 px-10 pb-10 pt-20 backdrop-blur-sm">
                <nav aria-label="Menu utama" class="flex flex-col gap-3.5">
                    @foreach (['about' => 'Tentang', 'works' => 'Proyek', 'education' => 'Pendidikan', 'experience' => 'Pengalaman', 'skills' => 'Keahlian', 'contact' => 'Kontak'] as $id => $label)
                        <a href="#{{ $id }}" style="--i:{{ $loop->index }}" class="menu-link text-[42px] leading-none tracking-tight hover:text-[var(--accent)]">{{ $label }}</a>
                    @endforeach
                </nav>
                <div class="mt-10 flex flex-wrap gap-x-6 gap-y-2">
                    @foreach (array_filter($links) as $label => $url)
                        <a href="{{ $url }}" target="_blank" rel="noopener" style="--i:{{ $loop->index + 3 }}" class="menu-link hover:text-[var(--accent)]">{{ $label }}</a>
                    @endforeach
                    <a href="mailto:{{ $email }}" style="--i:4" class="menu-link hover:text-[var(--accent)]">Email</a>
                    <button type="button" id="motion-toggle" style="--i:5" class="menu-link min-h-11 text-left hover:text-[var(--accent)]">Jeda animasi</button>
                </div>
            </div>
        </div>
    </div>
</header>

<main>
    <section id="top" class="relative flex h-svh min-h-[760px] max-[359px]:min-h-[850px] flex-col justify-end md:min-h-[600px] md:justify-center overflow-hidden border-b border-[#ecece41f]">
        {{-- Originkit Ribbon Glow (React) is mounted here by app.js --}}
        <div id="hero-ribbon" aria-hidden="true" class="pointer-events-none absolute inset-0 bg-[radial-gradient(ellipse_70%_45%_at_75%_30%,rgba(201,236,34,.16),transparent_70%),radial-gradient(ellipse_60%_40%_at_90%_55%,rgba(31,167,184,.14),transparent_70%),var(--bg)]"></div>
        {{-- darkens the ribbon behind the text: from below on phones, from the left next to the card --}}
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 bg-[linear-gradient(to_top,var(--bg)_4%,rgba(14,15,12,.82)_32%,rgba(14,15,12,.55)_50%,transparent_68%)] md:bg-[linear-gradient(to_top,var(--bg),transparent_25%),linear-gradient(to_right,var(--bg),rgba(14,15,12,.75)_40%,transparent_72%)]"></div>
        <div class="relative mx-auto w-full max-w-[1280px] px-6 pb-10 md:px-10 md:pb-0 md:pt-20">
            <p class="hero-in micro-label" style="--d:.1s">Halo, saya</p>
            <h1 data-reveal="letters" class="mt-3 text-[17vw] font-extrabold leading-[.88] tracking-tighter md:mt-5 md:text-[7.5vw] lg:text-[min(10vw,152px)]">
                <span class="sr-only">Naufal Rashendria Syairianto</span>
                <span aria-hidden="true" class="block">{!! $letters('Naufal') !!}</span>
                <span aria-hidden="true" class="block">{!! $letters('Rashendria', 6) !!}</span>
            </h1>
            <div class="hero-in" style="--d:.45s">
                <p class="mt-5 text-xl font-semibold tracking-tight md:mt-8 md:text-3xl">Web &amp; Android Developer</p>
                <p class="mt-2 max-w-md text-base leading-relaxed text-[#ecece4cc] md:max-w-[min(28rem,42vw)] md:text-lg">Membuat aplikasi web dengan Laravel dan aplikasi Android dengan Python.</p>
                <div class="mt-6 flex flex-wrap gap-3 md:mt-8">
                    <a href="#works" class="micro-label inline-flex min-h-11 items-center rounded-full bg-[var(--accent)] px-6 !text-[var(--bg)] transition-colors duration-300 hover:bg-[var(--fg)] hover:!text-[var(--bg)]">Lihat proyek</a>
                    @if ($links['GitHub'])<a href="{{ $links['GitHub'] }}" target="_blank" rel="noopener" class="micro-label inline-flex min-h-11 items-center rounded-full border border-[#ecece440] px-6 !text-[var(--fg)] transition-colors duration-300 hover:border-[var(--accent)] hover:!text-[var(--accent)]">GitHub ↗</a>@endif
                </div>
            </div>
        </div>
        {{-- ID card on a printed strap from the top edge. app.js makes it swing, draggable and turn over on click, without JS it hangs still --}}
        <div class="hero-in pointer-events-none absolute inset-0 z-10 mx-auto max-w-[1280px]" style="--d:.1s">
            <div id="lanyard">
                <svg aria-hidden="true" class="lanyard-strap">
                    <defs>
                        <linearGradient id="metal" x2="0" y2="1"><stop stop-color="#f1f2ec"/><stop offset=".45" stop-color="#a3a59b"/><stop offset="1" stop-color="#d9dad2"/></linearGradient>
                        {{-- clamp and ring in one piece; the ring goes over the card's edge into the slot --}}
                        <symbol id="lanyard-clip" viewBox="0 -20 60 66"><ellipse cx="30" cy="25" rx="10" ry="16" fill="none" stroke="#5b5d54" stroke-width="6"/><ellipse cx="30" cy="25" rx="10" ry="16" fill="none" stroke="url(#metal)" stroke-width="4"/><rect x="6" y="-16" width="48" height="26" rx="4" fill="url(#metal)"/><path d="M8 -11H52" stroke="#fff" stroke-opacity=".6"/></symbol>
                    </defs>
                    <path class="strap-band" d="M-20 0H20V190H-20z" fill="#1c1e19"/>
                    <path class="strap-edge" d="M-20 0V190" stroke="#ecece433"/>
                    <path class="strap-edge" d="M20 0V190" stroke="#ecece433"/>
                    <g fill="var(--fg)" font-size="19" font-weight="800" text-anchor="middle" dominant-baseline="central">
                        {{-- badge and name, with the end of the previous name above; one element per letter so each can turn with the strap --}}
                        <g data-at="66" transform="matrix(0 1 -1 0 0 66)"><circle r="10.5" fill="none" stroke="var(--fg)" stroke-width="2"/><text font-size="13" font-style="italic">N</text></g>
                        @foreach ([11 => 'u', 21 => 'f', 31 => 'a', 40 => 'l', 88 => 'N', 101 => 'a', 113 => 'u', 123 => 'f', 133 => 'a', 142 => 'l'] as $at => $letter)
                            <text data-at="{{ $at }}" transform="matrix(0 1 -1 0 0 {{ $at }})">{{ $letter }}</text>
                        @endforeach
                    </g>
                </svg>
                <div class="lanyard-card" data-hover>
                    <div class="lanyard-flip absolute inset-x-0 bottom-0 top-5">
                        <div class="lanyard-face">
                            <svg aria-hidden="true" class="lanyard-clip"><use href="#lanyard-clip"/></svg>
                            <div class="lanyard-print">
                                <div aria-hidden="true">
                                    <span class="micro-label absolute left-4 top-3 !text-[var(--fg)]">&lt;/&gt;</span>
                                    <span class="micro-label absolute right-4 top-3">///</span>
                                    <p class="absolute inset-x-0 top-8 text-center text-[60px] font-extrabold uppercase italic leading-none tracking-tighter">Naufal</p>
                                    <p class="lanyard-outline absolute inset-x-0 top-[88px] text-center text-[25px] font-extrabold uppercase italic leading-none">Rashendria</p>
                                    <pre class="absolute left-4 top-[128px] rounded-md border border-[#ecece466] p-2 font-['JetBrains_Mono',monospace] text-[7.5px] leading-[1.5]"><span class="text-[var(--accent)]">const</span> naufal = {
  role: 'Developer',
  web: 'Laravel',
  app: 'Python',
};</pre>
                                    <div class="absolute right-4 top-[128px] grid grid-cols-2 gap-1.5 text-[17px]">
                                        @foreach (['laravel', 'php', 'python', 'tailwindcss'] as $icon)
                                            <span class="grid size-[30px] place-items-center rounded-md border border-[#ecece466]"><span class="skill-icon" style="--icon:url('/images/skills/{{ $icon }}.svg')"></span></span>
                                        @endforeach
                                    </div>
                                    <p class="absolute inset-x-3 top-[212px] flex justify-between text-[43px] font-extrabold uppercase italic leading-none tracking-tighter text-[var(--accent)]"><span>Web</span><span>Dev</span></p>
                                </div>
                                <img src="/images/naufal.webp" alt="Kartu ID Naufal, Web Developer" width="746" height="902" fetchpriority="high" draggable="false" class="absolute bottom-0 left-1/2 h-[250px] w-auto max-w-none -translate-x-1/2 grayscale">
                                <div aria-hidden="true" class="absolute inset-x-0 bottom-0 h-28 bg-linear-to-t from-[#12130f] to-transparent"></div>
                                <p aria-hidden="true" class="absolute bottom-4 left-4 rounded-full border border-[#ecece4b3] bg-[#12130f] px-3.5 py-2 text-[13px] font-semibold leading-none">{{ '@'.basename($links['GitHub']) }}</p>
                            </div>
                        </div>
                        <div class="lanyard-face lanyard-back" inert>
                            <svg aria-hidden="true" class="lanyard-clip"><use href="#lanyard-clip"/></svg>
                            <div class="lanyard-print">
                                {{-- the badge printed on the strap, large --}}
                                <p aria-hidden="true" class="mx-auto mt-16 grid size-40 place-items-center rounded-full border-[6px] border-[var(--fg)] pr-2 text-[96px] font-extrabold italic leading-none">N</p>
                                <p class="mt-5 text-center text-sm font-semibold">{{ '@'.basename($links['GitHub']) }}</p>
                                <div class="absolute bottom-5 left-5">
                                    <p class="text-5xl font-extrabold italic leading-none tracking-tighter">PENS</p>
                                    <p class="micro-label mt-2 max-w-[150px]">Terbuka untuk proyek</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <button type="button" aria-label="Balik kartu" aria-pressed="false" class="absolute bottom-5 right-5 grid size-11 place-items-center rounded-full bg-[var(--accent)] text-[var(--bg)]">
                        <svg aria-hidden="true" viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 11A8 8 0 0 0 5.5 7L3 9.5M3 4v5.5h5.5M4 13a8 8 0 0 0 14.5 4l2.5-2.5M21 20v-5.5h-5.5"/></svg>
                    </button>
                </div>
            </div>
        </div>
    </section>

    {{-- overflow-x-clip: the particle canvas reaches past the photo and must not widen the page --}}
    <section id="about" class="overflow-x-clip">
      <div class="mx-auto max-w-[1280px] px-6 pb-16 pt-24 md:px-10 md:pb-20 md:pt-32">
        <h2 data-reveal="letters" class="mb-10 text-5xl font-extrabold uppercase leading-none tracking-tight md:mb-14 md:text-8xl">
            <span class="sr-only">Tentang</span>
            <span aria-hidden="true">{!! $letters('Tentang') !!}<span class="text-[var(--accent)]">{!! $letters('.', 7) !!}</span></span>
        </h2>
        <div class="grid items-center gap-14 md:grid-cols-12 md:gap-12">
            <div id="portrait" class="pointer-events-none relative mx-auto aspect-[740/915] w-full max-w-[300px] md:col-span-5 md:max-w-[460px]">
                <img src="/images/naufal-tentang.webp" alt="Naufal berkacamata, menoleh ke samping" width="740" height="915" loading="lazy"
                     class="portrait-image h-full w-full select-none [mask-image:linear-gradient(to_top,transparent,#000_22%)]">
                <canvas id="portrait-particles" aria-hidden="true" class="portrait-particles [mask-image:linear-gradient(to_top,transparent_var(--pad),#000_calc(var(--pad)+90px))]"></canvas>
            </div>
            <div class="md:col-span-7">
                <p class="manifesto font-semibold leading-[1.12] tracking-tight" style="font-size:clamp(21px,2.5vw,36px)">
                    @foreach ($words = explode(' ', $manifesto) as $i => $w)<span style="--p:{{ round($i / count($words), 3) }}" class="inline-block pr-[.25em]">{{ $w }}</span>@endforeach
                </p>
            </div>
        </div>
      </div>
    </section>

    <section id="works" class="project-showcase overflow-clip pb-24 pt-16 md:pb-32 md:pt-24">
        <h2 data-reveal="letters" class="mb-10 text-5xl font-extrabold uppercase leading-none tracking-tight md:mb-14 md:text-8xl">
            <span class="sr-only">Proyek pilihan</span>
            {{-- 6 copies: slides left by exactly one copy (see .title-track), so the row never runs out on wide screens --}}
            <span aria-hidden="true" class="title-track flex w-max select-none">
                @for ($i = 0; $i < 6; $i++)<span class="flex shrink-0 items-center">{!! $letters('Proyek') !!}<span class="mx-[.25em] size-[.32em] rounded-full bg-[var(--accent)]"></span>{!! $letters('pilihan', 6) !!}<span class="mx-[.25em] size-[.32em] rounded-full bg-[var(--accent)]"></span></span>@endfor
            </span>
        </h2>
        {{-- wide and narrow cards alternate per row: 7/5, then 5/7 --}}
        <ol class="mx-auto grid max-w-[1280px] gap-x-6 gap-y-14 px-6 md:grid-cols-12 md:gap-y-20 md:px-10" aria-label="Daftar proyek">
            @foreach ($works as $i => [$name, $tags, $year, $category, $image, $desc, $url, $color])
                <li data-reveal style="--d:{{ $i % 2 * .12 }}s" class="{{ in_array($i % 4, [0, 3]) ? 'md:col-span-7' : 'md:col-span-5' }}">
                    <a href="{{ $url }}" target="_blank" rel="noopener" data-project data-color="{{ $color }}" class="group block">
                        <div data-cover class="relative aspect-[4/3] overflow-hidden rounded-3xl border border-[#ecece426] transition-colors duration-300 group-hover:border-[var(--accent)] md:aspect-auto md:h-[420px]">
                            <img src="{{ $image }}" alt="Tampilan {{ $name }}" loading="lazy" class="h-full w-full object-cover object-left transition-transform duration-700 ease-out group-hover:scale-[1.04] motion-reduce:transition-none">
                            <span class="micro-label absolute bottom-4 right-4 rounded-full bg-[var(--accent)] px-4 py-2.5 !text-[var(--bg)]">Lihat detail</span>
                        </div>
                        <div class="mt-5 flex items-baseline justify-between gap-4">
                            <h3 class="text-2xl font-semibold tracking-tight transition-colors group-hover:text-[var(--accent)] md:text-3xl">{{ $name }}</h3>
                            <span class="shrink-0 font-mono text-xs text-[#ecece4b3]">{{ str_pad($i + 1, 2, 0, STR_PAD_LEFT) }}</span>
                        </div>
                        <p data-meta class="mt-2 font-mono text-[11px] uppercase leading-relaxed tracking-wider text-[#ecece4b3]">{{ $category }} · {{ $year }} · {{ str_replace(' • ', ', ', $tags) }}</p>
                        <p data-desc class="mt-3 max-w-lg text-sm leading-relaxed text-[#ecece499] md:text-base">{{ $desc }}</p>
                    </a>
                </li>
            @endforeach
        </ol>
        <div class="mx-auto mt-14 max-w-[1280px] px-6 md:mt-20 md:px-10">
            <a href="https://github.com/naufalrashendria" target="_blank" rel="noopener" class="inline-flex min-h-11 items-center border-b border-[#ecece440] text-base transition-colors hover:border-[var(--accent)] hover:text-[var(--accent)]">Repo lainnya di GitHub ↗</a>
        </div>
    </section>

    <div class="mx-auto grid max-w-[1280px] gap-16 overflow-x-clip px-6 pt-20 md:grid-cols-2 md:gap-12 md:px-10 md:pt-32 lg:gap-20">
        @foreach ($timelines as $id => [$title, $items])
            <section id="{{ $id }}">
                <h2 data-reveal="letters" class="mb-10 font-extrabold uppercase leading-none tracking-tight md:mb-14" style="font-size:clamp(40px,5vw,68px)">
                    <span class="sr-only">{{ $title }}</span>
                    <span aria-hidden="true">{!! $letters($title) !!}</span>
                </h2>
                <ol>
                    @foreach ($items as [$place, $name, $period, $tag, $desc])
                        <li data-reveal style="--d:{{ $loop->index * .12 }}s" class="group relative flex gap-5 pb-12 last:pb-0 md:gap-6">
                            @unless ($loop->last)<span aria-hidden="true" class="absolute bottom-0 left-[21px] top-11 w-0.5 bg-[#ecece426]"></span>@endunless
                            {{-- the newest item is lit, the others light up on hover --}}
                            <span aria-hidden="true" class="grid size-11 shrink-0 place-items-center rounded-full border font-bold tabular-nums transition-colors duration-300 {{ $loop->first ? 'border-[var(--accent)] bg-[var(--accent)] text-[var(--bg)] shadow-[0_0_24px_#c9ec2259]' : 'border-[#ecece440] text-[#ecece4b3] group-hover:border-[var(--accent)] group-hover:text-[var(--accent)]' }}">{{ $loop->iteration }}</span>
                            <div class="min-w-0 flex-1 pt-2 transition-opacity duration-300 {{ $loop->first ? '' : 'opacity-70 group-hover:opacity-100' }}">
                                <h3 class="text-2xl font-bold leading-tight tracking-tight">{{ $place }}</h3>
                                <div class="mt-2 flex flex-wrap items-center justify-between gap-x-4 gap-y-2">
                                    <p class="text-base font-semibold text-[#ecece4cc] md:text-lg">{{ $name }}</p>
                                    @if ($period)<p class="shrink-0 rounded-full border border-[#ecece440] px-3 py-1 font-mono text-xs text-[#ecece4cc]">{{ $period }}</p>@endif
                                </div>
                                <p class="mt-3 inline-block rounded-md border border-[#ecece426] bg-[#ecece40d] px-2.5 py-1 text-sm text-[#ecece4cc]">{{ $tag }}</p>
                                @if ($desc)<p class="mt-4 text-base leading-relaxed text-[#ecece4cc]">{{ $desc }}</p>@endif
                            </div>
                        </li>
                    @endforeach
                </ol>
            </section>
        @endforeach
    </div>

    <section id="skills" class="overflow-x-clip py-20 md:py-32">
        <div class="mx-auto max-w-[1280px] px-6 md:px-10">
            <h2 data-reveal="letters" class="mb-8 font-extrabold uppercase leading-[.85] tracking-tight md:mb-12" style="font-size:clamp(40px,8vw,104px)">
                <span class="sr-only">Keahlian</span>
                <span aria-hidden="true">{!! $letters('Keahlian') !!}</span>
            </h2>
        </div>
        {{-- two crossing orbits, placed and turned by app.js (.orbit-ready); without JS the skills are a plain wrapping list --}}
        <div id="orbit" data-reveal class="relative mx-auto max-w-[1100px] px-6 md:px-10">
            <svg aria-hidden="true" class="orbit-lines absolute inset-0 hidden h-full w-full" fill="none" stroke="url(#orbit-fade)" stroke-width="1.5">
                <defs><linearGradient id="orbit-fade" x2="0" y2="1"><stop stop-color="var(--fg)" stop-opacity=".12"/><stop offset="1" stop-color="var(--accent)" stop-opacity=".7"/></linearGradient></defs>
                <ellipse/><ellipse/>
            </svg>
            <div aria-hidden="true" class="orbit-center hidden">
                <p id="orbit-type" class="micro-label"></p>
                <p id="orbit-name" class="mt-2 text-[26px] font-extrabold leading-none tracking-tighter md:text-6xl"></p>
                <p id="orbit-use" class="mx-auto mt-3 max-w-[130px] text-sm leading-snug text-[#ecece4b3] md:max-w-none md:text-base"></p>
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

    <section id="contact" class="overflow-x-clip border-t border-[#ecece41f]">
        <div class="mx-auto grid max-w-[1280px] gap-14 px-6 py-20 md:grid-cols-12 md:gap-10 md:px-10 md:py-28">
            <div class="md:col-span-7">
                <h2 data-reveal="letters" class="max-w-xl text-3xl font-bold leading-[1.08] tracking-tight md:text-5xl">
                    <span class="sr-only">Ada proyek atau pertanyaan? Email saya.</span>
                    <span aria-hidden="true">{!! $letters('Ada proyek atau pertanyaan? Email saya.') !!}</span>
                </h2>
                <p data-reveal style="--d:.15s" class="mt-5 text-base text-[#ecece4cc] md:text-lg">Terbuka untuk proyek web dan Android.</p>
                <div data-reveal style="--d:.2s" class="mt-8 flex flex-wrap items-center gap-3">
                    <a href="mailto:{{ $email }}" class="micro-label inline-flex min-h-11 items-center rounded-full bg-[var(--accent)] px-6 !text-[var(--bg)] transition-colors duration-300 hover:bg-[var(--fg)] hover:!text-[var(--bg)]">Kirim email</a>
                </div>
            </div>
            <div class="md:col-span-5">
                <ul data-reveal style="--d:.25s">
                    <li><a href="mailto:{{ $email }}" class="group flex items-center justify-between gap-4 border-t border-[#ecece426] py-4">
                        <span class="micro-label !text-[#ecece499]">Email</span><span class="truncate text-sm transition-colors group-hover:text-[var(--accent)] md:text-base">{{ $email }} <span class="inline-block transition-transform duration-300 group-hover:-rotate-45">→</span></span></a></li>
                    @foreach (array_filter($links) as $label => $url)
                        <li><a href="{{ $url }}" target="_blank" rel="noopener" class="group flex items-center justify-between gap-4 border-t border-[#ecece426] py-4">
                            <span class="micro-label !text-[#ecece499]">{{ $label }}</span><span class="truncate text-sm transition-colors group-hover:text-[var(--accent)] md:text-base">{{ '@'.basename($url) }} <span class="inline-block transition-transform duration-300 group-hover:-rotate-45">→</span></span></a></li>
                    @endforeach

                </ul>
            </div>
        </div>
    </section>
</main>

<footer class="py-6">
    <div class="micro-label mx-auto flex max-w-[1280px] flex-col gap-3 !text-[var(--fg)] opacity-60 sm:flex-row sm:items-center sm:justify-between sm:gap-4 px-6 md:px-10">
        <span>© {{ date('Y') }} Naufal</span>
        <span>Dibuat dengan Laravel</span>
        <a href="#top" class="inline-flex min-h-11 items-center hover:!text-[var(--accent)]">Kembali ke atas ↑</a>
    </div>
</footer>
{{-- Project preview: follows the pointer over a cover (app.js) --}}
<div id="project-preview" aria-hidden="true">
    <div class="preview-panel">
        <div class="preview-strip">
            @foreach ($works as $work)
                <div class="grid h-full place-items-center" style="background:{{ $work[7] }}"><img src="{{ $work[4] }}" alt="" loading="lazy" class="max-h-[240px] w-[300px] rounded-xl object-contain"></div>
            @endforeach
        </div>
    </div>
    <div class="preview-ring">
        <span class="text-sm font-bold">Lihat</span>
    </div>
</div>
<dialog id="project-detail" aria-labelledby="detail-title" data-lenis-prevent class="m-auto max-h-[92dvh] w-[min(1080px,calc(100%-32px))] overflow-y-auto rounded-3xl border border-[#ecece426] bg-[#151611] text-[var(--fg)] backdrop:bg-black/75">
    <form method="dialog" class="sticky top-0 z-10 h-0 text-right"><button class="micro-label mr-4 mt-4 min-h-11 rounded-full bg-[var(--bg)] px-5 !text-[var(--fg)] transition-colors hover:!text-[var(--accent)]">Tutup ✕</button></form>
    <img id="detail-image" alt="" class="max-h-[58dvh] w-full object-contain">
    <div class="p-6 md:p-10">
        <h3 id="detail-title" class="text-3xl font-bold tracking-tight md:text-5xl"></h3>
        <p id="detail-meta" class="mt-3 font-mono text-[11px] uppercase leading-relaxed tracking-wider text-[#ecece4b3]"></p>
        <p id="detail-desc" class="mt-5 max-w-2xl leading-relaxed text-[#ecece4cc] md:text-lg"></p>
        <a id="detail-link" target="_blank" rel="noopener" class="micro-label mt-7 inline-flex min-h-11 items-center rounded-full bg-[var(--accent)] px-6 !text-[var(--bg)] transition-colors hover:bg-[var(--fg)]"></a>
    </div>
</dialog>
<div id="cursor-halo" aria-hidden="true"></div>
<div id="cursor-dot" aria-hidden="true"></div>
</body>
</html>
