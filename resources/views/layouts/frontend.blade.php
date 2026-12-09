<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Meta & SEO (otomatis, lihat App\Support\Seo) -->
    @include('partials.seo')
    @include('partials.favicon')
    @stack('meta')
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: {
                            50: '#eff6ff',
                            100: '#dbeafe',
                            200: '#bfdbfe',
                            500: '#3b82f6',
                            600: '#2563eb',
                            700: '#1d4ed8',
                            800: '#1e40af',
                            900: '#1e3a8a',
                        },
                        health: {
                            blue: '#0284c7',
                            dark: '#0f172a',
                            light: '#f8fafc',
                        }
                    }
                }
            }
        }
    </script>
    
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        body { font-family: 'Inter', sans-serif; }

        /* Konten berformat dari WYSIWYG editor (PRD Fase 2 · W-07) */
        .rich-content > * + * { margin-top: 0.9em; }
        .rich-content h2 { font-size: 1.45em; line-height: 1.3; font-weight: 800; color: #0f172a; margin-top: 1.5em; }
        .rich-content h3 { font-size: 1.22em; line-height: 1.35; font-weight: 700; color: #0f172a; margin-top: 1.3em; }
        .rich-content h4 { font-size: 1.08em; line-height: 1.4; font-weight: 700; color: #1e293b; margin-top: 1.2em; }
        .rich-content > :first-child { margin-top: 0; }
        .rich-content ul { list-style: disc; padding-left: 1.4em; }
        .rich-content ol { list-style: decimal; padding-left: 1.4em; }
        .rich-content li + li { margin-top: 0.3em; }
        .rich-content li::marker { color: #2563eb; }
        .rich-content strong, .rich-content b { font-weight: 700; color: #0f172a; }
        .rich-content a { color: #1d4ed8; font-weight: 600; text-decoration: underline; text-underline-offset: 2px; }
        .rich-content a:hover { color: #1e3a8a; }
        .rich-content blockquote { border-left: 4px solid #3b82f6; background: #eff6ff; color: #1e3a8a; padding: 0.8em 1.1em; border-radius: 0 0.75rem 0.75rem 0; font-style: italic; }
        .rich-content img { max-width: 100%; height: auto; border-radius: 1rem; }
        .rich-content table { display: block; max-width: 100%; overflow-x: auto; border-collapse: collapse; font-size: 0.92em; }
        .rich-content th, .rich-content td { border: 1px solid #e2e8f0; padding: 0.5em 0.75em; text-align: left; vertical-align: top; }
        .rich-content th { background: #f8fafc; font-weight: 700; color: #0f172a; }
        .rich-content hr { border: 0; border-top: 1px solid #e2e8f0; margin: 1.5em 0; }
        .rich-content.drop-cap > p:first-child::first-letter { float: left; font-size: 3.75rem; line-height: 0.85; font-weight: 900; color: #1d4ed8; margin-right: 0.75rem; margin-top: 0.375rem; }
        .rich-content.spacious > * + * { margin-top: 1.5rem; }
        /* Responsif: kata/kode panjang (URL, nomor regulasi) tidak boleh mendorong layout keluar layar */
        main p, main li, main h1, main h2, main h3, main h4, main blockquote, footer p, footer li { overflow-wrap: anywhere; }
        img, video, iframe { max-width: 100%; }
        /* Rata kanan-kiri menimbulkan celah lebar di kolom sempit: rata kiri di ponsel */
        @media (max-width: 639px) { .text-justify { text-align: left; } }

        /* Perangkat sentuh: perluas area ketuk tautan teks tanpa mengubah tampilan */
        @media (pointer: coarse) {
            nav[aria-label="Breadcrumb"] a, footer a, .tap-target { position: relative; }
            nav[aria-label="Breadcrumb"] a::after, footer a::after, .tap-target::after { content: ""; position: absolute; inset: -10px -6px; }
        }

        /* Dropdown "Konsultasi Sekarang" di navbar */
        .consult-menu { opacity: 0; visibility: hidden; pointer-events: none; transform: translateY(-6px) scale(.98); transform-origin: top right; transition: opacity .18s ease, transform .18s ease, visibility 0s linear .18s; }
        .consult-menu.is-open { opacity: 1; visibility: visible; pointer-events: auto; transform: translateY(0) scale(1); transition: opacity .18s ease, transform .18s ease, visibility 0s; }
        @media (prefers-reduced-motion: reduce) { .consult-menu, .consult-menu.is-open { transition: none; } }

        /* Dropdown navbar desktop (Profil, Fitur & Layanan): interaksi saja, tampilan tidak berubah */
        /* Jembatan tak terlihat menutup celah antara tombol dan panel agar hover tidak terputus */
        header nav .group > .absolute::before { content: ""; position: absolute; left: 0; right: 0; top: -12px; height: 12px; }
        /* Buka lewat klik / keyboard */
        header nav .group.is-open > .absolute { display: block; }
        header nav .group.is-open > button i.fa-chevron-down { transform: rotate(180deg); }
        /* Ditutup lewat klik saat kursor masih di atasnya: abaikan hover sampai kursor keluar */
        header nav .group.is-closed > .absolute { display: none !important; }
        header nav .group.is-closed > button i.fa-chevron-down { transform: none !important; }

        .rich-content-light strong, .rich-content-light b, .rich-content-light h2, .rich-content-light h3, .rich-content-light h4 { color: inherit; }
    </style>

    <!-- Animasi & transisi (scroll reveal, hover, perpindahan halaman) -->
    @include('partials.motion-style')
</head>
<body class="bg-white text-slate-800 antialiased flex flex-col min-h-screen">

    <!-- Top Info Bar -->
    <div class="bg-primary-900 text-white text-[11px] sm:text-xs py-2 px-4 border-b border-primary-800">
        <div class="max-w-7xl mx-auto flex flex-col md:flex-row justify-between items-center gap-1.5 md:gap-2">
            <div class="flex items-center gap-4 text-center md:text-left">
                <span><i class="fa-solid fa-graduation-cap mr-1 text-primary-300"></i> Teaching Factory Inovasi Kesehatan <span class="hidden sm:inline">(TeFa V-Kes) - Politeknik Negeri Jember</span><span class="sm:hidden">· Polije</span></span>
            </div>
            <div class="flex flex-wrap items-center justify-center gap-x-4 gap-y-1">
                <a href="tel:081335512803" class="hover:text-primary-200 transition whitespace-nowrap py-1"><i class="fa-solid fa-phone mr-1"></i> 0813-3551-2803</a>
                <a href="mailto:vkes@polije.ac.id" class="hover:text-primary-200 transition whitespace-nowrap py-1"><i class="fa-solid fa-envelope mr-1"></i> vkes@polije.ac.id</a>
                <a href="{{ route('admin.login') }}" class="bg-primary-700 hover:bg-primary-600 text-white px-2.5 py-1 sm:py-0.5 rounded text-[11px] font-medium transition whitespace-nowrap"><i class="fa-solid fa-lock mr-1"></i> Login Admin</a>
            </div>
        </div>
    </div>

    <!-- Main Navigation Header -->
    <header class="sticky top-0 z-50 bg-white/95 backdrop-blur-md shadow-sm border-b border-slate-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center gap-2 h-16 sm:h-20">
                <!-- Brand / Logo (Memakai Foto / Gambar) -->
                <a href="{{ route('home') }}" class="flex items-center group py-2 min-w-0 shrink">
                    <img src="{{ $siteLogo ?: asset('images/logo.png') }}"
                         alt="Logo Resmi SIP-Kes" data-no-preview
                         class="h-9 min-[400px]:h-10 sm:h-12 lg:h-10 xl:h-12 max-h-12 w-auto max-w-full object-contain group-hover:scale-105 transition duration-300"
                         onerror="this.src='{{ asset('images/logo.png') }}'">
                </a>

                <!-- Desktop Menu (Dipersingkat & Rapi) -->
                <nav class="hidden lg:flex items-center gap-1 xl:gap-2">
                    <a href="{{ route('home') }}" class="px-2.5 xl:px-3.5 py-2 text-sm font-semibold whitespace-nowrap rounded-lg transition {{ request()->routeIs('home') ? 'text-primary-700 bg-primary-50' : 'text-slate-600 hover:text-primary-600 hover:bg-slate-50' }}">
                        Beranda
                    </a>
                    <!-- Dropdown Profil -->
                    <div class="relative group">
                        <button type="button" aria-haspopup="true" class="flex items-center gap-1.5 px-2.5 xl:px-3.5 py-2 text-sm font-semibold whitespace-nowrap rounded-lg transition {{ request()->routeIs('profile') ? 'text-primary-700 bg-primary-50' : 'text-slate-600 hover:text-primary-600 hover:bg-slate-50' }}">
                            <span>Profil</span>
                            <i class="fa-solid fa-chevron-down text-[10px] transition-transform duration-200 group-hover:rotate-180 group-focus-within:rotate-180"></i>
                        </button>
                        <div class="absolute left-0 mt-1 w-64 rounded-2xl bg-white shadow-xl border border-slate-100 py-2 hidden group-hover:block group-focus-within:block transition duration-200 z-50">
                            <a href="{{ route('profile') }}" class="flex items-center gap-3 px-4 py-2.5 text-xs font-semibold {{ request()->routeIs('profile') ? 'text-primary-700 bg-primary-50' : 'text-slate-700 hover:text-primary-600 hover:bg-slate-50' }} transition">
                                <div class="w-7 h-7 rounded-lg bg-primary-50 text-primary-600 flex items-center justify-center shrink-0">
                                    <i class="fa-solid fa-id-badge text-xs"></i>
                                </div>
                                <div>
                                    <p class="font-bold">Profil TeFa & SIP-Kes</p>
                                    <p class="text-[10px] text-slate-400 font-normal">Visi, misi & latar belakang</p>
                                </div>
                            </a>
                            <a href="{{ route('home') }}#mitra" data-mitra-link class="flex items-center gap-3 px-4 py-2.5 text-xs font-semibold text-slate-700 hover:text-primary-600 hover:bg-slate-50 transition">
                                <div class="w-7 h-7 rounded-lg bg-sky-50 text-sky-600 flex items-center justify-center shrink-0">
                                    <i class="fa-solid fa-handshake text-xs"></i>
                                </div>
                                <div>
                                    <p class="font-bold">Mitra Kami</p>
                                    <p class="text-[10px] text-slate-400 font-normal">Institusi yang berkolaborasi</p>
                                </div>
                            </a>
                        </div>
                    </div>

                    <!-- Dropdown Fitur & Layanan -->
                    <div class="relative group">
                        <button type="button" class="flex items-center gap-1.5 px-2.5 xl:px-3.5 py-2 text-sm font-semibold whitespace-nowrap rounded-lg transition {{ request()->routeIs('features', 'features.show', 'advantages', 'support.services') ? 'text-primary-700 bg-primary-50' : 'text-slate-600 hover:text-primary-600 hover:bg-slate-50' }}">
                            <span>Fitur & Layanan</span>
                            <i class="fa-solid fa-chevron-down text-[10px] transition-transform duration-200 group-hover:rotate-180"></i>
                        </button>
                        <div class="absolute left-0 mt-1 w-64 rounded-2xl bg-white shadow-xl border border-slate-100 py-2 hidden group-hover:block transition duration-200 z-50">
                            <a href="{{ route('features') }}" class="flex items-center gap-3 px-4 py-2.5 text-xs font-semibold {{ request()->routeIs('features', 'features.show') ? 'text-primary-700 bg-primary-50' : 'text-slate-700 hover:text-primary-600 hover:bg-slate-50' }} transition">
                                <div class="w-7 h-7 rounded-lg bg-primary-50 text-primary-600 flex items-center justify-center shrink-0">
                                    <i class="fa-solid fa-list-check text-xs"></i>
                                </div>
                                <div>
                                    <p class="font-bold">Fitur & Modul SIP-Kes</p>
                                    <p class="text-[10px] text-slate-400 font-normal">Detail fungsi setiap modul</p>
                                </div>
                            </a>
                            <a href="{{ route('advantages') }}" class="flex items-center gap-3 px-4 py-2.5 text-xs font-semibold {{ request()->routeIs('advantages') ? 'text-primary-700 bg-primary-50' : 'text-slate-700 hover:text-primary-600 hover:bg-slate-50' }} transition">
                                <div class="w-7 h-7 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
                                    <i class="fa-solid fa-star text-xs"></i>
                                </div>
                                <div>
                                    <p class="font-bold">Keunggulan Sistem</p>
                                    <p class="text-[10px] text-slate-400 font-normal">Nilai tambah faskes</p>
                                </div>
                            </a>
                            <a href="{{ route('support.services') }}" class="flex items-center gap-3 px-4 py-2.5 text-xs font-semibold {{ request()->routeIs('support.services') ? 'text-primary-700 bg-primary-50' : 'text-slate-700 hover:text-primary-600 hover:bg-slate-50' }} transition">
                                <div class="w-7 h-7 rounded-lg bg-teal-50 text-teal-600 flex items-center justify-center shrink-0">
                                    <i class="fa-solid fa-handshake-angle text-xs"></i>
                                </div>
                                <div>
                                    <p class="font-bold">Layanan Pendukung</p>
                                    <p class="text-[10px] text-slate-400 font-normal">Klaim BPJS & Akreditasi</p>
                                </div>
                            </a>
                        </div>
                    </div>

                    <a href="{{ route('pricing') }}" class="px-2.5 xl:px-3.5 py-2 text-sm font-semibold whitespace-nowrap rounded-lg transition {{ request()->routeIs('pricing') ? 'text-primary-700 bg-primary-50' : 'text-slate-600 hover:text-primary-600 hover:bg-slate-50' }}">
                        Paket Harga
                    </a>
                    <a href="{{ route('news') }}" class="px-2.5 xl:px-3.5 py-2 text-sm font-semibold whitespace-nowrap rounded-lg transition {{ request()->routeIs('news', 'news.show') ? 'text-primary-700 bg-primary-50' : 'text-slate-600 hover:text-primary-600 hover:bg-slate-50' }}">
                        Berita
                    </a>
                    <a href="{{ route('articles') }}" class="px-2.5 xl:px-3.5 py-2 text-sm font-semibold whitespace-nowrap rounded-lg transition {{ request()->routeIs('articles', 'articles.show') ? 'text-primary-700 bg-primary-50' : 'text-slate-600 hover:text-primary-600 hover:bg-slate-50' }}">
                        Artikel
                    </a>
                    <a href="{{ route('contact') }}" class="px-2.5 xl:px-3.5 py-2 text-sm font-semibold whitespace-nowrap rounded-lg transition {{ request()->routeIs('contact') ? 'text-primary-700 bg-primary-50' : 'text-slate-600 hover:text-primary-600 hover:bg-slate-50' }}">
                        Kontak
                    </a>
                </nav>

                <!-- Action Button -->
                <div class="flex items-center gap-2.5 ml-auto lg:ml-0 shrink-0">
                    <!-- Konsultasi Sekarang (dropdown kontak) -->
                    <div id="consult-dropdown" class="sm:relative">
                        <button type="button" id="consult-btn" aria-haspopup="true" aria-expanded="false" aria-controls="consult-menu"
                                class="inline-flex items-center gap-1.5 sm:gap-2 px-3 sm:px-4 py-2 sm:py-2.5 text-xs sm:text-sm font-semibold text-white bg-primary-600 hover:bg-primary-700 rounded-xl shadow-sm shadow-primary-600/30 transition focus:outline-none focus-visible:ring-2 focus-visible:ring-primary-500 focus-visible:ring-offset-2">
                            <i class="fa-brands fa-whatsapp text-base"></i>
                            <span class="hidden min-[360px]:inline whitespace-nowrap">Konsultasi<span class="hidden sm:inline lg:hidden xl:inline"> Sekarang</span></span>
                            <span class="sr-only min-[360px]:hidden">Konsultasi Sekarang</span>
                            <i id="consult-caret" class="fa-solid fa-chevron-down text-[10px] transition-transform duration-200"></i>
                        </button>

                        <div id="consult-menu" role="menu" aria-labelledby="consult-btn"
                             class="consult-menu absolute left-4 right-4 top-full mt-2 sm:left-auto sm:right-0 sm:w-80 rounded-2xl bg-white shadow-xl shadow-slate-900/10 ring-1 ring-slate-900/5 p-2 z-50">
                            <p class="px-3 pt-2 pb-2 text-[11px] font-bold uppercase tracking-wider text-slate-400">Hubungi Kami</p>

                            <a href="{{ $navContact['wa_url'] }}" target="_blank" rel="noopener noreferrer" role="menuitem"
                               class="flex items-center gap-3 px-3 py-2.5 rounded-xl hover:bg-emerald-50 focus:bg-emerald-50 focus:outline-none transition group/item">
                                <span class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 group-hover/item:bg-emerald-600 group-hover/item:text-white flex items-center justify-center shrink-0 transition">
                                    <i class="fa-brands fa-whatsapp text-lg"></i>
                                </span>
                                <span class="min-w-0 flex-1">
                                    <span class="block text-sm font-bold text-slate-800">Chat via WhatsApp</span>
                                    <span class="block text-xs text-slate-500">Respons cepat dari tim TeFa V-Kes</span>
                                </span>
                                <i class="fa-solid fa-arrow-up-right-from-square text-[10px] text-slate-300 group-hover/item:text-emerald-600 transition"></i>
                            </a>

                            <a href="mailto:{{ $navContact['email'] }}?subject={{ rawurlencode('Konsultasi Layanan SIP-Kes') }}" role="menuitem"
                               class="flex items-center gap-3 px-3 py-2.5 rounded-xl hover:bg-primary-50 focus:bg-primary-50 focus:outline-none transition group/item">
                                <span class="w-10 h-10 rounded-xl bg-primary-50 text-primary-600 group-hover/item:bg-primary-600 group-hover/item:text-white flex items-center justify-center shrink-0 transition">
                                    <i class="fa-solid fa-envelope text-base"></i>
                                </span>
                                <span class="min-w-0 flex-1">
                                    <span class="block text-sm font-bold text-slate-800">Email Kami</span>
                                    <span class="block text-xs text-slate-500 truncate">{{ $navContact['email'] }}</span>
                                </span>
                            </a>

                            <a href="tel:{{ $navContact['tel'] }}" role="menuitem"
                               class="flex items-center gap-3 px-3 py-2.5 rounded-xl hover:bg-sky-50 focus:bg-sky-50 focus:outline-none transition group/item">
                                <span class="w-10 h-10 rounded-xl bg-sky-50 text-sky-600 group-hover/item:bg-sky-600 group-hover/item:text-white flex items-center justify-center shrink-0 transition">
                                    <i class="fa-solid fa-phone text-base"></i>
                                </span>
                                <span class="min-w-0 flex-1">
                                    <span class="block text-sm font-bold text-slate-800">Telepon Kami</span>
                                    <span class="block text-xs text-slate-500">{{ $navContact['phone'] }}</span>
                                </span>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Mobile Menu Button -->
                <div class="flex lg:hidden ml-1">
                    <button type="button" id="mobile-menu-btn" aria-label="Buka menu navigasi" aria-controls="mobile-menu" class="w-11 h-11 flex items-center justify-center rounded-lg text-slate-600 hover:text-primary-600 hover:bg-slate-100">
                        <i class="fa-solid fa-bars text-xl"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Navigation Menu -->
        <div id="mobile-menu" class="hidden lg:hidden border-t border-slate-100 bg-white px-4 pt-3 pb-6 space-y-1 shadow-lg">
            <a href="{{ route('home') }}" class="block px-3 py-2 text-base font-medium rounded-md {{ request()->routeIs('home') ? 'text-primary-700 bg-primary-50' : 'text-slate-700 hover:bg-slate-50' }}">Beranda</a>
            <a href="{{ route('profile') }}" class="block px-3 py-2 text-base font-medium rounded-md {{ request()->routeIs('profile') ? 'text-primary-700 bg-primary-50' : 'text-slate-700 hover:bg-slate-50' }}">Profil</a>
            <a href="{{ route('home') }}#mitra" data-mitra-link class="flex items-center gap-2 ml-3 pl-3 pr-3 py-2 text-sm font-medium rounded-md border-l-2 border-slate-100 text-slate-600 hover:bg-slate-50 hover:text-primary-600"><i class="fa-solid fa-handshake text-xs text-sky-500"></i> Mitra Kami</a>
            <a href="{{ route('features') }}" class="block px-3 py-2 text-base font-medium rounded-md {{ request()->routeIs('features', 'features.show') ? 'text-primary-700 bg-primary-50' : 'text-slate-700 hover:bg-slate-50' }}">Fitur & Modul</a>
            <a href="{{ route('advantages') }}" class="block px-3 py-2 text-base font-medium rounded-md {{ request()->routeIs('advantages') ? 'text-primary-700 bg-primary-50' : 'text-slate-700 hover:bg-slate-50' }}">Keunggulan</a>
            <a href="{{ route('pricing') }}" class="block px-3 py-2 text-base font-medium rounded-md {{ request()->routeIs('pricing') ? 'text-primary-700 bg-primary-50' : 'text-slate-700 hover:bg-slate-50' }}">Paket Harga</a>
            <a href="{{ route('support.services') }}" class="block px-3 py-2 text-base font-medium rounded-md {{ request()->routeIs('support.services') ? 'text-primary-700 bg-primary-50' : 'text-slate-700 hover:bg-slate-50' }}">Layanan Pendukung</a>
            <a href="{{ route('news') }}" class="block px-3 py-2 text-base font-medium rounded-md {{ request()->routeIs('news', 'news.show') ? 'text-primary-700 bg-primary-50' : 'text-slate-700 hover:bg-slate-50' }}">Berita</a>
            <a href="{{ route('articles') }}" class="block px-3 py-2 text-base font-medium rounded-md {{ request()->routeIs('articles', 'articles.show') ? 'text-primary-700 bg-primary-50' : 'text-slate-700 hover:bg-slate-50' }}">Artikel</a>
            <a href="{{ route('contact') }}" class="block px-3 py-2 text-base font-medium rounded-md {{ request()->routeIs('contact') ? 'text-primary-700 bg-primary-50' : 'text-slate-700 hover:bg-slate-50' }}">Kontak</a>
            <div class="pt-4 border-t border-slate-100 flex flex-col gap-2">
                <a href="{{ route('contact') }}" class="w-full text-center py-2.5 px-4 text-sm font-semibold text-white bg-primary-600 rounded-lg">Konsultasi Gratis</a>
                <a href="{{ route('admin.login') }}" class="w-full text-center py-2.5 px-4 text-sm font-semibold text-slate-700 bg-slate-100 rounded-lg">Portal Admin</a>
            </div>
        </div>
    </header>

    <!-- Main Content Body -->
    <main class="flex-grow">
        @yield('content')
    </main>
    @include('partials.motion-script')

    <!-- Call to Action Banner (Global) -->
    <section class="bg-gradient-to-r from-primary-800 to-sky-600 text-white py-16 px-4">
        <div class="max-w-6xl mx-auto text-center">
            <span class="inline-block px-3.5 py-1 text-xs font-bold uppercase tracking-wider bg-white/20 rounded-full mb-4">Integrasi Mudah & Terstandar</span>
            <h2 class="text-3xl sm:text-4xl font-extrabold tracking-tight mb-4">Siap Mentransformasi Rekam Medis Faskes Anda Menjadi Digital?</h2>
            <p class="text-primary-100 text-base sm:text-lg max-w-2xl mx-auto mb-8">
                Konsultasikan kebutuhan faskes Anda sekarang bersama tim pakar TeFa V-Kes Polije. Nikmati kemudahan bridging SATUSEHAT Kemenkes & BPJS Kesehatan.
            </p>
            <div class="flex flex-wrap justify-center gap-4">
                <a href="https://wa.me/6281335512803?text=Halo%20V-Kes%20Polije,%20saya%20ingin%20konsultasi%20layanan%20SIP-Kes" target="_blank" class="px-6 py-3.5 bg-white text-primary-800 font-bold rounded-xl shadow-lg hover:bg-primary-50 transition flex items-center gap-2">
                    <i class="fa-brands fa-whatsapp text-green-600 text-lg"></i> Hubungi via WhatsApp
                </a>
                <a href="{{ route('contact') }}" class="px-6 py-3.5 bg-primary-900/60 hover:bg-primary-900 text-white font-bold rounded-xl border border-white/20 transition flex items-center gap-2">
                    <i class="fa-solid fa-envelope"></i> Kirim Formulir Permintaan
                </a>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-slate-900 text-slate-400 text-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10">
                <!-- Col 1: About & Logo (Memakai Foto / Gambar) -->
                <div class="space-y-4">
                    <div class="flex items-center">
                        <img src="{{ $siteLogo ?: asset('images/logo.png') }}" 
                             alt="Logo Resmi SIP-Kes" data-no-preview 
                             class="h-12 max-h-12 w-auto object-contain brightness-100"
                             onerror="this.src='{{ asset('images/logo.png') }}'">
                    </div>
                    <p class="text-xs leading-relaxed text-slate-400">
                        Platform Sistem Informasi Pelayanan Kesehatan (SIP-Kes) milik Teaching Factory Inovasi Kesehatan (TeFa V-Kes), Jurusan Kesehatan Politeknik Negeri Jember. Solusi RME terintegrasi SATUSEHAT & BPJS.
                    </p>
                    <div class="flex items-center gap-3 pt-2">
                        <a href="https://instagram.com/sipkes.co.id" target="_blank" class="w-8 h-8 rounded-full bg-slate-800 flex items-center justify-center text-slate-300 hover:text-white hover:bg-pink-600 transition">
                            <i class="fa-brands fa-instagram"></i>
                        </a>
                        <a href="mailto:vkes@polije.ac.id" class="w-8 h-8 rounded-full bg-slate-800 flex items-center justify-center text-slate-300 hover:text-white hover:bg-primary-600 transition">
                            <i class="fa-solid fa-envelope"></i>
                        </a>
                        <a href="https://wa.me/6281335512803" target="_blank" rel="noopener noreferrer" aria-label="Chat WhatsApp SIP-Kes" title="Chat WhatsApp" class="w-8 h-8 rounded-full bg-slate-800 flex items-center justify-center text-slate-300 hover:text-white hover:bg-green-600 transition">
                            <i class="fa-brands fa-whatsapp"></i>
                        </a>
                    </div>
                </div>

                <!-- Col 2: Navigasi Cepat -->
                <div>
                    <h3 class="text-white font-semibold mb-4 text-base">Navigasi Halaman</h3>
                    <ul class="space-y-2.5 text-xs">
                        <li><a href="{{ route('home') }}" class="hover:text-white transition"><i class="fa-solid fa-chevron-right text-[9px] mr-1.5 text-primary-500"></i> Beranda</a></li>
                        <li><a href="{{ route('profile') }}" class="hover:text-white transition"><i class="fa-solid fa-chevron-right text-[9px] mr-1.5 text-primary-500"></i> Profil TeFa & SIP-Kes</a></li>
                        <li><a href="{{ route('home') }}#mitra" data-mitra-link class="hover:text-white transition"><i class="fa-solid fa-chevron-right text-[9px] mr-1.5 text-primary-500"></i> Mitra Kami</a></li>
                        <li><a href="{{ route('features') }}" class="hover:text-white transition"><i class="fa-solid fa-chevron-right text-[9px] mr-1.5 text-primary-500"></i> Fitur & Modul SIP-Kes</a></li>
                        <li><a href="{{ route('advantages') }}" class="hover:text-white transition"><i class="fa-solid fa-chevron-right text-[9px] mr-1.5 text-primary-500"></i> Keunggulan Sistem</a></li>
                        <li><a href="{{ route('pricing') }}" class="hover:text-white transition"><i class="fa-solid fa-chevron-right text-[9px] mr-1.5 text-primary-500"></i> Pilihan Paket Harga</a></li>
                        <li><a href="{{ route('news') }}" class="hover:text-white transition"><i class="fa-solid fa-chevron-right text-[9px] mr-1.5 text-primary-500"></i> Berita & Kegiatan</a></li>
                        <li><a href="{{ route('articles') }}" class="hover:text-white transition"><i class="fa-solid fa-chevron-right text-[9px] mr-1.5 text-primary-500"></i> Artikel & Wawasan</a></li>
                    </ul>
                </div>

                <!-- Col 3: Layanan & Solusi -->
                <div>
                    <h3 class="text-white font-semibold mb-4 text-base">Layanan & Integrasi</h3>
                    <ul class="space-y-2.5 text-xs">
                        <li><a href="{{ route('features') }}" class="hover:text-white transition"><i class="fa-solid fa-check text-sky-400 mr-1.5"></i> Integrasi SATUSEHAT Kemenkes</a></li>
                        <li><a href="{{ route('features') }}" class="hover:text-white transition"><i class="fa-solid fa-check text-sky-400 mr-1.5"></i> Bridging BPJS Kesehatan (PCare)</a></li>
                        <li><a href="{{ route('support.services') }}" class="hover:text-white transition"><i class="fa-solid fa-check text-sky-400 mr-1.5"></i> Pendampingan Klaim BPJS</a></li>
                        <li><a href="{{ route('support.services') }}" class="hover:text-white transition"><i class="fa-solid fa-check text-sky-400 mr-1.5"></i> Pendampingan Akreditasi Klinik</a></li>
                        <li><a href="{{ route('features') }}" class="hover:text-white transition"><i class="fa-solid fa-check text-sky-400 mr-1.5"></i> Modul Odontogram Gigi</a></li>
                        <li><a href="{{ route('features') }}" class="hover:text-white transition"><i class="fa-solid fa-check text-sky-400 mr-1.5"></i> Rekam Medis Rawat Inap & Jalan</a></li>
                    </ul>
                </div>

                <!-- Col 4: Kontak Sekretariat -->
                <div>
                    <h3 class="text-white font-semibold mb-4 text-base">Sekretariat TeFa V-Kes</h3>
                    <ul class="space-y-3 text-xs leading-relaxed text-slate-300">
                        <li class="flex items-start gap-2.5">
                            <i class="fa-solid fa-location-dot mt-1 text-primary-400"></i>
                            <span>Jurusan Kesehatan, Prodi Manajemen Informasi Kesehatan, Politeknik Negeri Jember, Jl. Mastrip 164, Jember, Jawa Timur.</span>
                        </li>
                        <li class="flex items-center gap-2.5">
                            <i class="fa-solid fa-phone text-primary-400"></i>
                            <span>0813-3551-2803</span>
                        </li>
                        <li class="flex items-center gap-2.5">
                            <i class="fa-solid fa-envelope text-primary-400"></i>
                            <span>vkes@polije.ac.id</span>
                        </li>
                        <li class="flex items-center gap-2.5">
                            <i class="fa-brands fa-instagram text-primary-400"></i>
                            <span>@sipkes.co.id</span>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="mt-12 pt-6 border-t border-slate-800 text-center text-xs text-slate-500 flex flex-col sm:flex-row justify-between items-center gap-3">
                <p>&copy; {{ date('Y') }} SIP-Kes. Hak Cipta Dilindungi Undang-Undang. TeFa Inovasi Kesehatan - Politeknik Negeri Jember.</p>
                <div class="flex items-center gap-4">
                    <span class="text-slate-400">PMK No. 24 Tahun 2022 Compliant</span>
                    <span>•</span>
                    <a href="{{ route('admin.login') }}" class="text-slate-400 hover:text-white transition">Admin Portal</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Simple Mobile Menu Toggle Script -->
    <script>
        const btn = document.getElementById('mobile-menu-btn');
        const menu = document.getElementById('mobile-menu');
        if(btn && menu) {
            btn.addEventListener('click', () => {
                menu.classList.toggle('hidden');
                if (!menu.classList.contains('hidden') && window.closeConsultMenu) window.closeConsultMenu();
            });
        }

        // Tautan "Mitra Kami" (anchor ke Beranda): tutup menu mobile & dropdown setelah diklik
        document.querySelectorAll('[data-mitra-link]').forEach((a) => a.addEventListener('click', () => {
            if (menu) menu.classList.add('hidden');
            if (document.activeElement) document.activeElement.blur();
        }));

        // Dropdown navbar desktop (Profil, Fitur & Layanan): buka/tutup dengan klik pada teks maupun panah,
        // tetap terbuka dengan hover, dapat dipakai dengan keyboard, tertutup saat klik di luar / Escape.
        (function () {
            const groups = Array.from(document.querySelectorAll('header nav .group')).filter((g) => g.querySelector(':scope > button') && g.querySelector(':scope > .absolute'));
            const setOpen = (g, open) => {
                g.classList.toggle('is-open', open);
                g.querySelector(':scope > button').setAttribute('aria-expanded', open ? 'true' : 'false');
            };
            groups.forEach((g) => {
                const btn = g.querySelector(':scope > button');
                btn.setAttribute('aria-haspopup', 'true');
                btn.setAttribute('aria-expanded', 'false');
                btn.addEventListener('click', (e) => {
                    e.preventDefault();
                    e.stopPropagation();
                    groups.forEach((o) => { if (o !== g) { setOpen(o, false); o.classList.remove('is-closed'); } });
                    if (g.classList.contains('is-open')) {
                        // Sudah terbuka lewat klik → tutup (hover diabaikan sampai kursor keluar)
                        btn.blur();
                        setOpen(g, false);
                        g.classList.add('is-closed');
                    } else {
                        // Tertutup atau baru tampil karena hover → kunci terbuka
                        g.classList.remove('is-closed');
                        setOpen(g, true);
                    }
                });
                g.addEventListener('mouseleave', () => g.classList.remove('is-closed'));
                g.addEventListener('focusout', (e) => {
                    if (g.contains(e.relatedTarget)) return;
                    setOpen(g, false);
                    if (e.relatedTarget) g.classList.remove('is-closed'); // fokus pindah ke elemen lain (Tab)
                });
                g.querySelectorAll(':scope > .absolute a').forEach((a) => a.addEventListener('click', () => setOpen(g, false)));
            });
            document.addEventListener('click', (e) => groups.forEach((g) => { if (!g.contains(e.target)) setOpen(g, false); }));
            document.addEventListener('keydown', (e) => {
                if (e.key !== 'Escape') return;
                groups.forEach((g) => {
                    if (!g.classList.contains('is-open') && !g.matches(':hover, :focus-within')) return;
                    setOpen(g, false);
                    g.classList.add('is-closed');
                    g.querySelector(':scope > button').focus();
                });
            });
        })();

        // Dropdown "Konsultasi Sekarang"
        (function () {
            const wrap = document.getElementById('consult-dropdown');
            const trigger = document.getElementById('consult-btn');
            const panel = document.getElementById('consult-menu');
            const caret = document.getElementById('consult-caret');
            if (!wrap || !trigger || !panel) return;

            const setOpen = (open) => {
                panel.classList.toggle('is-open', open);
                trigger.setAttribute('aria-expanded', open ? 'true' : 'false');
                if (caret) caret.classList.toggle('rotate-180', open);
            };
            window.closeConsultMenu = () => setOpen(false);

            trigger.addEventListener('click', (e) => {
                e.stopPropagation();
                const open = !panel.classList.contains('is-open');
                setOpen(open);
                if (open && menu) menu.classList.add('hidden');
            });
            document.addEventListener('click', (e) => {
                if (!wrap.contains(e.target)) setOpen(false);
            });
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape' && panel.classList.contains('is-open')) {
                    setOpen(false);
                    trigger.focus();
                }
            });
            panel.querySelectorAll('a').forEach((a) => a.addEventListener('click', () => setOpen(false)));
        })();
    </script>

    @include('partials.lightbox')

    @stack('scripts')
</body>
</html>

