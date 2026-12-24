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
    $works = [
        ['MyLaundry', 'Laravel • Tailwind', '2026', 'Aplikasi web', '/images/projects/mylaundry.svg',
            'Aplikasi laundry dengan tiga peran: admin & karyawan mengelola layanan dan transaksi, pelanggan membuat dan membatalkan pesanan.',
            'https://github.com/naufalrashendria/MyLaundry'],
        ['POS Naufal App', 'Python • Kivy • Firebase', '2026', 'Aplikasi mobile', '/images/projects/pos-naufal.svg',
            'Aplikasi kasir Android: login, katalog & stok produk, scan barcode, keranjang, dan cetak struk ke printer thermal.',
            'https://github.com/naufalrashendria/projek-aplikasi'],
        ['Portofolio Ini', 'Laravel • Tailwind • WebGL', '2026', 'Website', '/images/projects/portofolio.webp',
            'Situs yang sedang kamu buka. Foto di bagian Tentang digambar ulang dari puluhan ribu partikel WebGL.',
            'https://github.com/naufalrashendria'],
    ];
    // Perusahaan, posisi, periode, cerita singkat. Periode dan cerita yang kosong tidak ditampilkan.
    $experiences = [
        ['PT Ordo Teknologi Karya', 'Web Developer (Magang)', 'Jan 2026 – Jun 2026',
            '[CONTOH] Membantu tim mengembangkan aplikasi web dengan Laravel dan Tailwind. Saya membuat tampilan halaman dari desain, menghubungkannya ke database, dan memperbaiki bug. Di sini saya belajar bekerja dalam tim dan menulis kode yang mudah dilanjutkan orang lain.'],
    ];
    // Nama skill => nama file ikon di public/images/skills (ikon dari simpleicons.org).
    $skills = [
        'HTML5' => 'html5', 'JavaScript' => 'javascript', 'Tailwind CSS' => 'tailwindcss', 'PHP' => 'php',
        'Laravel' => 'laravel', 'Python' => 'python', 'Firebase' => 'firebase', 'GitHub' => 'github',
    ];
    $slides = array_map(fn (array $work): array => ['image' => ['src' => $work[4], 'alt' => 'Sampul '.$work[0]], 'title' => $work[0]], $works);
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
        {{-- Originkit Coverflow Gallery (React), mounted by app.js from data-slides. It drives the buttons and the detail
             panel below; without JS both stay hidden and every project shows as a plain list. --}}
        <div id="project-gallery" hidden data-hover role="region" aria-label="Galeri sampul proyek" data-slides="{{ json_encode($slides) }}" class="mx-auto h-[360px] max-w-[1280px] sm:h-[480px]"></div>
        <div id="project-dots" hidden class="mt-2 flex justify-center gap-2">
            @foreach ($works as $i => $work)
                <button type="button" aria-label="Tampilkan {{ $work[0] }}" class="micro-label min-h-10 rounded-full border border-[#ecece426] px-4 !text-[#ecece499] transition-colors duration-300 hover:border-[var(--accent)] hover:!text-[var(--fg)] aria-[current=true]:border-[var(--accent)] aria-[current=true]:!text-[var(--accent)]">{{ str_pad($i + 1, 2, 0, STR_PAD_LEFT) }}</button>
            @endforeach
        </div>
        <ol id="project-list" class="mx-auto mt-10 max-w-[1280px] px-6 md:mt-14 md:px-10" aria-label="Daftar proyek">
            @foreach ($works as $i => [$name, $tags, $year, $category, $image, $desc, $url])
                <li data-reveal style="--d:{{ $i * .08 }}s">
                    <a href="{{ $url }}" target="_blank" rel="noopener" class="group grid gap-3 border-t border-[#ecece426] py-6 md:grid-cols-12 md:items-baseline md:gap-6 md:py-8">
                        <span class="font-mono text-xs text-[#ecece4b3] md:col-span-1">{{ str_pad($i + 1, 2, 0, STR_PAD_LEFT) }}</span>
                        <div class="md:col-span-6">
                            <h3 class="text-2xl font-semibold tracking-tight transition-colors group-hover:text-[var(--accent)] md:text-3xl">{{ $name }} <span aria-hidden="true" class="inline-block text-xl transition-transform duration-300 group-hover:-rotate-45">→</span><span class="sr-only"> (GitHub, tab baru)</span></h3>
                            <p class="mt-2 max-w-lg text-sm leading-relaxed text-[#ecece499] md:text-base">{{ $desc }}</p>
                        </div>
                        <div class="flex flex-col gap-3 md:col-span-5 md:items-end">
                            <span class="font-mono text-[11px] uppercase tracking-[.18em] text-[#ecece4b3]">{{ $category }} · {{ $year }}</span>
                            <div class="flex flex-wrap gap-2 md:justify-end">@foreach (preg_split('/\s*\x{2022}\s*/u', $tags) as $t)<span class="rounded-full border border-[#ecece425] px-3 py-1.5 font-mono text-[11px] uppercase tracking-wider text-[#ecece4cc]">{{ $t }}</span>@endforeach</div>
                        </div>
                    </a>
                </li>
            @endforeach
        </ol>
        <div class="mx-auto max-w-[1280px] px-6 md:px-10">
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
            <ul class="grid grid-cols-2 border-l border-t border-[#ecece426] md:grid-cols-4">
                @foreach ($skills as $name => $icon)
                    <li data-reveal style="--d:{{ $loop->index * .05 }}s;--icon:url('/images/skills/{{ $icon }}.svg')" class="skill relative flex h-40 flex-col items-center justify-center gap-4 border-b border-r border-[#ecece426] md:h-60">
                        <span aria-hidden="true" class="skill-icon opacity-70"></span>
                        <span class="skill-name text-base font-semibold">{{ $name }}</span>
                        <div aria-hidden="true" class="skill-wipe absolute inset-0 flex flex-col items-center justify-center gap-4 bg-[var(--fg)] text-[var(--bg)]"><span class="skill-icon"></span><span class="text-lg font-semibold">{{ $name }}</span></div>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>

    <section id="contact" class="border-t border-[#ecece41f]">
        <div class="mx-auto grid max-w-[1280px] gap-14 px-6 py-20 md:grid-cols-12 md:gap-10 md:px-10 md:py-28">
            <div class="md:col-span-7">
                <h2 data-reveal="letters" class="max-w-xl text-3xl font-bold leading-[1.08] tracking-tight md:text-5xl">
                    <span class="sr-only">Ada proyek atau pertanyaan? Email saya.</span>
                    <span aria-hidden="true">{!! $letters('Ada proyek atau pertanyaan? Email saya.') !!}</span>
                </h2>
                <div data-reveal style="--d:.2s" class="mt-8 flex flex-wrap items-center gap-3">
                    <a href="mailto:{{ $email }}" class="micro-label inline-flex min-h-11 items-center rounded-full bg-[var(--accent)] px-6 !text-[var(--bg)] transition-colors duration-300 hover:bg-[var(--fg)] hover:!text-[var(--bg)]">Kirim email</a>
                </div>
            </div>
            <ul data-reveal style="--d:.25s" class="self-center md:col-span-5">
                <li><a href="mailto:{{ $email }}" class="group flex items-center justify-between gap-4 border-t border-[#ecece426] py-4">
                    <span class="micro-label !text-[#ecece499]">Email</span><span class="truncate text-sm transition-colors group-hover:text-[var(--accent)] md:text-base">{{ $email }} <span class="inline-block transition-transform duration-300 group-hover:-rotate-45">→</span></span></a></li>
                @foreach (array_filter($links) as $label => $url)
                    <li><a href="{{ $url }}" target="_blank" rel="noopener" class="group flex items-center justify-between gap-4 border-t border-[#ecece426] py-4">
                        <span class="micro-label !text-[#ecece499]">{{ $label }}</span><span class="truncate text-sm transition-colors group-hover:text-[var(--accent)] md:text-base">{{ '@'.basename($url) }} <span class="inline-block transition-transform duration-300 group-hover:-rotate-45">→</span></span></a></li>
                @endforeach

            </ul>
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
<div id="cursor-halo" aria-hidden="true"></div>
<div id="cursor-dot" aria-hidden="true"></div>
</body>
</html>
