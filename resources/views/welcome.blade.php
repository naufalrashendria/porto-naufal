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
        ['MyLaundry', 'Laravel • Tailwind', '2026', 'Aplikasi web', '/images/projects/mylaundry.svg',
            'Aplikasi laundry dengan tiga peran: admin & karyawan mengelola layanan dan transaksi, pelanggan membuat dan membatalkan pesanan.',
            'https://github.com/naufalrashendria/MyLaundry', '#1f8f9e'],
        ['POS Naufal App', 'Python • Kivy • Firebase', '2026', 'Aplikasi mobile', '/images/projects/pos-naufal.svg',
            'Aplikasi kasir Android: login, katalog & stok produk, scan barcode, keranjang, dan cetak struk ke printer thermal.',
            'https://github.com/naufalrashendria/projek-aplikasi', '#5b7a1c'],
        ['Portofolio Ini', 'Laravel • Tailwind • WebGL', '2026', 'Website', '/images/projects/portofolio.webp',
            'Situs yang sedang kamu buka. Foto di bagian Tentang digambar ulang dari puluhan ribu partikel WebGL.',
            'https://github.com/naufalrashendria', '#2f5d4a'],
    ];
    // Perusahaan, posisi, periode, cerita singkat. Periode dan cerita yang kosong tidak ditampilkan.
    $experiences = [
        ['PT Ordo Teknologi Karya', 'Web Developer (Magang)', 'Jan 2026 – Jun 2026',
            'Membantu tim mengembangkan aplikasi web dengan Laravel dan Tailwind. Saya membuat tampilan halaman dari desain, menghubungkannya ke database, dan memperbaiki bug. Di sini saya belajar bekerja dalam tim dan menulis kode yang mudah dilanjutkan orang lain.'],
    ];
    // Nama skill => nama file ikon di public/images/skills (ikon dari simpleicons.org).
    $skills = [
        'HTML5' => 'html5', 'JavaScript' => 'javascript', 'Tailwind CSS' => 'tailwindcss', 'PHP' => 'php',
        'Laravel' => 'laravel', 'Python' => 'python', 'Firebase' => 'firebase', 'GitHub' => 'github',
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
                    @foreach (['about' => 'Tentang', 'works' => 'Proyek', 'experience' => 'Experience', 'skills' => 'Skill', 'contact' => 'Kontak'] as $id => $label)
                        <a href="#{{ $id }}" style="--i:{{ $loop->index }}" class="menu-link text-[42px] leading-none tracking-tight hover:text-[var(--accent)]">{{ $label }}</a>
                    @endforeach
                </nav>
                <div class="mt-10 flex flex-wrap gap-x-6 gap-y-2">
                    @foreach (array_filter($links) as $label => $url)
                        <a href="{{ $url }}" target="_blank" rel="noopener" style="--i:{{ $loop->index + 3 }}" class="menu-link hover:text-[var(--accent)]">{{ $label }}</a>
                    @endforeach
                    <a href="mailto:{{ $email }}" style="--i:4" class="menu-link hover:text-[var(--accent)]">Email</a>
                </div>
            </div>
        </div>
    </div>
</header>

<main>
    <section id="top" class="relative flex h-svh min-h-[560px] flex-col justify-end overflow-hidden border-b border-[#ecece41f]">
        {{-- Originkit Ribbon Glow (React) is mounted here by app.js --}}
        <div id="hero-ribbon" aria-hidden="true" class="pointer-events-none absolute inset-0 bg-[radial-gradient(ellipse_70%_45%_at_75%_30%,rgba(201,236,34,.16),transparent_70%),radial-gradient(ellipse_60%_40%_at_90%_55%,rgba(31,167,184,.14),transparent_70%),var(--bg)]"></div>
        <div class="hero-in pointer-events-none absolute inset-0 flex items-end justify-center" style="--d:.1s">
            <img src="/images/naufal.webp" alt="Naufal" width="746" height="902" fetchpriority="high" class="h-[80svh] w-auto max-w-none shrink-0 select-none md:h-[90svh]">
        </div>
        {{-- darkens the lower half so the name stays readable where it crosses the white shirt --}}
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 bg-[linear-gradient(to_top,var(--bg)_4%,rgba(14,15,12,.82)_32%,rgba(14,15,12,.55)_50%,transparent_68%)]"></div>
        <h1 class="hero-in relative font-bold leading-none tracking-tighter" style="font-size:max(120px,15vw);--d:.35s">
            <span class="sr-only">Naufal Rashendria Syairianto</span>
            {{-- two identical halves: the track slides left by one half, so the loop has no seam --}}
            <span aria-hidden="true" class="name-track flex w-max select-none whitespace-nowrap">
                @for ($i = 0; $i < 2; $i++)<span class="pb-[.12em] pr-[.18em]">Naufal Rashendria Syairianto<span class="pl-[.18em] text-[var(--accent)]">—</span></span>@endfor
            </span>
        </h1>
        <div class="hero-in relative mx-auto flex w-full max-w-[1280px] flex-col gap-6 px-6 pb-10 pt-4 md:flex-row md:items-end md:justify-between md:px-10 md:pb-14" style="--d:.45s">
            <div class="roles">
                @foreach ([['Web Developer', 'Membuat aplikasi web dengan Laravel dan Tailwind.'], ['Android Developer', 'Membuat aplikasi Android dengan Python dan Firebase.']] as [$role, $about])
                    <div class="role max-w-md">
                        <p class="text-2xl font-semibold tracking-tight md:text-4xl">{{ $role }}</p>
                        <p class="mt-2 text-base leading-relaxed text-[#ecece4cc] md:mt-3 md:text-lg">{{ $about }}</p>
                    </div>
                @endforeach
            </div>
            <div class="flex flex-wrap gap-3">
                <a href="#works" class="micro-label inline-flex min-h-11 items-center rounded-full bg-[var(--accent)] px-6 !text-[var(--bg)] transition-colors duration-300 hover:bg-[var(--fg)] hover:!text-[var(--bg)]">Lihat proyek</a>
                @if ($links['GitHub'])<a href="{{ $links['GitHub'] }}" target="_blank" rel="noopener" class="micro-label inline-flex min-h-11 items-center rounded-full border border-[#ecece440] px-6 !text-[var(--fg)] transition-colors duration-300 hover:border-[var(--accent)] hover:!text-[var(--accent)]">GitHub ↗</a>@endif
            </div>
        </div>
    </section>

    {{-- overflow-x-clip: the particle canvas reaches past the photo and must not widen the page --}}
    <section id="about" class="overflow-x-clip">
      <div class="mx-auto max-w-[1280px] px-6 pb-16 pt-24 md:px-10 md:pb-20 md:pt-32">
        <h2 data-reveal="letters" class="mb-10 text-5xl font-extrabold uppercase leading-none tracking-tighter md:mb-14 md:text-8xl">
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
        <h2 data-reveal="letters" class="mb-10 text-5xl font-extrabold uppercase leading-none tracking-tighter md:mb-14 md:text-8xl">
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

    <section id="experience" class="overflow-x-clip pt-20 md:pt-32">
        <div class="border-b border-[#ecece4] pb-6 md:pb-8">
            <h2 data-reveal="letters" class="mx-auto max-w-[1280px] px-6 font-extrabold uppercase leading-[.85] tracking-tighter md:px-10" style="font-size:clamp(40px,8vw,104px)">
                <span class="sr-only">Experience</span>
                <span aria-hidden="true">{!! $letters('Experience') !!}</span>
            </h2>
        </div>
        <ol>
            @foreach ($experiences as $i => [$company, $role, $period, $desc])
                <li data-reveal class="group relative border-b border-[#ecece426]">
                    <div aria-hidden="true" class="absolute inset-0 origin-bottom scale-y-0 bg-[var(--fg)] transition-transform duration-500 ease-out group-hover:scale-y-100 motion-reduce:transition-none"></div>
                    <div class="relative mx-auto flex max-w-[1280px] flex-col gap-4 px-6 py-8 transition-colors duration-300 group-hover:text-[var(--bg)] sm:flex-row sm:gap-8 md:px-10 md:py-12">
                        <span aria-hidden="true" class="shrink-0 text-4xl font-light leading-none tabular-nums md:text-5xl">{{ str_pad($i + 1, 2, 0, STR_PAD_LEFT) }}</span>
                        <div>
                            <h3 class="text-2xl leading-tight tracking-tight sm:text-3xl md:text-4xl">{{ $company }}</h3>
                            <p class="mt-2 text-base opacity-70 md:text-xl">{{ $role }}@if ($period) • {{ $period }}@endif</p>
                            @if ($desc)<p class="mt-5 max-w-3xl text-base leading-relaxed opacity-85 md:text-lg">{{ $desc }}</p>@endif
                        </div>
                    </div>
                </li>
            @endforeach
        </ol>
    </section>

    <section id="skills" class="overflow-x-clip py-20 md:py-32">
        <div class="mx-auto max-w-[1280px] px-6 md:px-10">
            <h2 data-reveal="letters" class="mb-8 font-extrabold uppercase leading-[.85] tracking-tighter md:mb-12" style="font-size:clamp(40px,8vw,104px)">
                <span class="sr-only">My Skills</span>
                <span aria-hidden="true">{!! $letters('My Skills') !!}</span>
            </h2>
        </div>
        <div class="grid grid-cols-1 gap-4 md:gap-6" style="font-size:clamp(24px,3.6vw,48px)">
            @foreach (array_chunk($skills, 4, true) as $row)
                <div data-reveal style="--d:{{ $loop->index * .12 }}s" class="skill-row flex">
                    {{-- 4 copies, each sliding by its own width, so the loop has no gap on wide screens --}}
                    @for ($i = 0; $i < 4; $i++)
                        <ul @if ($i) aria-hidden="true" @endif class="skill-set flex gap-4 pr-4 md:gap-6 md:pr-6">
                            @foreach ($row as $name => $icon)
                                <li style="--icon:url('/images/skills/{{ $icon }}.svg')" class="flex items-center gap-[.5em] whitespace-nowrap rounded-full border border-[#ecece440] px-[.9em] py-[.55em] font-semibold leading-none tracking-tight transition-colors duration-300 hover:border-[var(--accent)] hover:bg-[var(--accent)] hover:text-[var(--bg)]">
                                    <span aria-hidden="true" class="skill-icon"></span>{{ $name }}
                                </li>
                            @endforeach
                        </ul>
                    @endfor
                </div>
            @endforeach
        </div>
    </section>

    <section id="contact" class="overflow-x-clip border-t border-[#ecece41f]">
        <div class="mx-auto grid max-w-[1280px] gap-14 px-6 py-20 md:grid-cols-12 md:gap-10 md:px-10 md:py-28">
            <div class="md:col-span-7">
                <h2 data-reveal="letters" class="max-w-xl text-3xl font-bold leading-[1.08] tracking-tight md:text-5xl">
                    <span class="sr-only">Ada proyek atau pertanyaan? Email saya.</span>
                    <span aria-hidden="true">{!! $letters('Ada proyek atau pertanyaan? Email saya.') !!}</span>
                </h2>
                <div data-reveal style="--d:.2s" class="mt-8 flex flex-wrap items-center gap-3">
                    <a href="mailto:{{ $email }}" class="micro-label inline-flex min-h-11 items-center rounded-full bg-[var(--accent)] px-6 !text-[var(--bg)] transition-colors duration-300 hover:bg-[var(--fg)] hover:!text-[var(--bg)]">Kirim email</a>
                </div>
                <ul data-reveal style="--d:.25s" class="mt-12 md:mt-16">
                    <li><a href="mailto:{{ $email }}" class="group flex items-center justify-between gap-4 border-t border-[#ecece426] py-4">
                        <span class="micro-label !text-[#ecece499]">Email</span><span class="truncate text-sm transition-colors group-hover:text-[var(--accent)] md:text-base">{{ $email }} <span class="inline-block transition-transform duration-300 group-hover:-rotate-45">→</span></span></a></li>
                    @foreach (array_filter($links) as $label => $url)
                        <li><a href="{{ $url }}" target="_blank" rel="noopener" class="group flex items-center justify-between gap-4 border-t border-[#ecece426] py-4">
                            <span class="micro-label !text-[#ecece499]">{{ $label }}</span><span class="truncate text-sm transition-colors group-hover:text-[var(--accent)] md:text-base">{{ '@'.basename($url) }} <span class="inline-block transition-transform duration-300 group-hover:-rotate-45">→</span></span></a></li>
                    @endforeach

                </ul>
            </div>
            {{-- ID card on a two-sided neck strap from the section's top edge; app.js makes it swing, draggable and turn over on click, without JS it hangs still --}}
            <div id="lanyard" class="relative z-10 order-first -mt-20 h-[570px] md:order-none md:col-span-5 md:-mt-28">
                <svg aria-hidden="true" class="lanyard-strap"><path d="M-96 -32L0 160" stroke="var(--accent)" stroke-width="14"/><path d="M-96 -32L0 160" stroke="var(--bg)" stroke-width="1.5" stroke-dasharray="8 6"/><path d="M96 -32L0 160" stroke="var(--accent)" stroke-width="14"/><path d="M96 -32L0 160" stroke="var(--bg)" stroke-width="1.5" stroke-dasharray="8 6"/></svg>
                <div class="lanyard-card" data-hover>
                    <svg aria-hidden="true" viewBox="0 0 40 60" width="40" height="60" fill="none" stroke="#a3a59b" stroke-width="4" class="absolute left-1/2 top-0 z-10 -translate-x-1/2 overflow-visible"><path d="M3 -19h34l-6 24H9z" fill="#a3a59b" stroke-linejoin="round"/><circle cx="20" cy="-7" r="3.5" fill="var(--bg)" stroke="none"/><path d="M20 5v15"/><rect x="13" y="20" width="14" height="36" rx="7"/></svg>
                    <div class="lanyard-flip absolute inset-x-0 bottom-0 top-9">
                        <div class="lanyard-face bg-[#d3d4ca]">
                            <span class="lanyard-slot"></span>
                            <p aria-hidden="true" class="absolute inset-x-0 top-9 text-center text-[68px] font-extrabold uppercase leading-none tracking-tighter">Naufal</p>
                            <img src="/images/naufal.webp" alt="Kartu ID Naufal, Web Developer" width="746" height="902" loading="lazy" draggable="false" class="absolute inset-x-0 bottom-[60px] h-[226px] w-full object-cover object-top">
                            <p aria-hidden="true" class="micro-label absolute inset-x-0 bottom-0 flex h-[68px] items-center bg-[var(--accent)] px-4 !text-[var(--bg)]">Web Developer</p>
                        </div>
                        <div class="lanyard-face lanyard-back bg-[var(--accent)]" inert>
                            <span class="lanyard-slot"></span>
                            {{-- encodes $links['GitHub']; regenerate the file if that URL changes --}}
                            <img src="/images/qr-github.svg" alt="Kode QR ke GitHub Naufal" width="150" height="150" loading="lazy" draggable="false" class="mx-auto mt-12">
                            <p class="mt-3 text-center text-sm font-semibold">{{ '@'.basename($links['GitHub']) }}</p>
                            <div class="absolute bottom-4 left-4">
                                <p class="text-4xl font-extrabold leading-none tracking-tighter">PENS</p>
                                <p class="micro-label mt-2 max-w-[150px] !text-[var(--bg)]">Terbuka untuk proyek</p>
                            </div>
                        </div>
                    </div>
                    <button type="button" aria-label="Balik kartu" aria-pressed="false" class="absolute bottom-3 right-3 grid size-11 place-items-center rounded-full bg-[var(--bg)] text-[var(--fg)] focus-visible:!outline-[var(--bg)]">
                        <svg aria-hidden="true" viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 11A8 8 0 0 0 5.5 7L3 9.5M3 4v5.5h5.5M4 13a8 8 0 0 0 14.5 4l2.5-2.5M21 20v-5.5h-5.5"/></svg>
                    </button>
                </div>
            </div>
        </div>
    </section>
</main>

<footer class="py-6">
    <div class="micro-label mx-auto flex max-w-[1280px] flex-col gap-3 !text-[var(--fg)] opacity-60 sm:flex-row sm:justify-between sm:gap-4 px-6 md:px-10">
        <span>© {{ date('Y') }} Naufal</span>
        <span>Dibuat dengan Laravel</span>
        <a href="#top" class="hover:!text-[var(--accent)]">Kembali ke atas ↑</a>
    </div>
</footer>
{{-- Project preview: follows the pointer over a cover while the ring counts down to the detail dialog (app.js) --}}
<div id="project-preview" aria-hidden="true">
    <div class="preview-panel">
        <div class="preview-strip">
            @foreach ($works as $work)
                <div class="grid h-full place-items-center" style="background:{{ $work[7] }}"><img src="{{ $work[4] }}" alt="" loading="lazy" class="max-h-[240px] w-[300px] rounded-xl object-contain"></div>
            @endforeach
        </div>
    </div>
    <div class="preview-ring">
        <svg viewBox="0 0 80 80" class="absolute inset-0 -rotate-90" fill="none" stroke="currentColor" stroke-width="3"><circle cx="40" cy="40" r="35" opacity=".2"/><circle id="preview-arc" cx="40" cy="40" r="35" pathLength="1" stroke-dasharray="1" stroke-dashoffset="1"/></svg>
        <span id="preview-count" class="text-2xl font-bold tabular-nums">3</span>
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
