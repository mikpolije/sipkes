@extends('layouts.frontend')

@section('title', 'SIP-Kes - Sistem Informasi Pelayanan Kesehatan TeFa V-Kes Polije')

@section('content')

<!-- Hero Section -->
<section class="relative overflow-hidden bg-gradient-to-b from-primary-50/70 via-white to-white py-16 lg:py-24 border-b border-slate-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            
            <!-- Left Hero Content -->
            <div class="lg:col-span-7 space-y-6 text-center lg:text-left">
                @if($banner && $banner->badge)
                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-semibold bg-sky-100 text-primary-800 border border-sky-200 shadow-sm">
                    <span class="flex h-2 w-2 rounded-full bg-primary-600 animate-pulse"></span>
                    {{ $banner->badge }}
                </div>
                @else
                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-semibold bg-sky-100 text-primary-800 border border-sky-200 shadow-sm">
                    <span class="flex h-2 w-2 rounded-full bg-primary-600 animate-pulse"></span>
                    🏥 Portal Resmi SIP-Kes • TeFa V-Kes Polije
                </div>
                @endif

                <h1 class="text-3xl sm:text-4xl lg:text-5xl font-black text-slate-900 tracking-tight leading-tight">
                    {{ $banner->title ?? 'Solusi Rekam Medis Elektronik & Bridging SATUSEHAT untuk Faskes Anda' }}
                </h1>

                <p class="text-base sm:text-lg text-slate-600 leading-relaxed max-w-2xl mx-auto lg:mx-0">
                    {{ $banner->subtitle ?? 'SIP-Kes menghadirkan integrasi SATUSEHAT Kemenkes & BPJS Kesehatan secara cepat, aman, dan mudah digunakan untuk Praktik Mandiri, Klinik, hingga Puskesmas.' }}
                </p>

                <!-- Action Buttons -->
                <div class="flex flex-wrap justify-center lg:justify-start gap-4 pt-2">
                    <a href="{{ route('features') }}" class="px-6 py-3.5 bg-primary-600 hover:bg-primary-700 text-white font-bold rounded-xl shadow-lg shadow-primary-600/30 transition flex items-center gap-2">
                        <i class="fa-solid fa-list-check"></i> {{ $banner->primary_btn_text ?? 'Lihat Fitur Lengkap' }}
                    </a>
                    <a href="{{ route('contact') }}" class="px-6 py-3.5 bg-white hover:bg-slate-50 text-slate-800 font-bold rounded-xl border border-slate-200 shadow-sm transition flex items-center gap-2">
                        <i class="fa-solid fa-calendar-check text-primary-600"></i> {{ $banner->secondary_btn_text ?? 'Konsultasi & Demo' }}
                    </a>
                </div>

                <!-- Key Badges -->
                <div class="pt-6 border-t border-slate-100 grid grid-cols-3 gap-2 sm:gap-4 text-center sm:text-left">
                    <div>
                        <div class="text-sm min-[380px]:text-base sm:text-2xl font-black text-primary-700 leading-tight">100%</div>
                        <div class="text-[11px] sm:text-xs text-slate-500 font-medium mt-0.5">Patuh PMK 24/2022</div>
                    </div>
                    <div>
                        <div class="text-sm min-[380px]:text-base sm:text-2xl font-black text-primary-700 leading-tight">SATUSEHAT</div>
                        <div class="text-[11px] sm:text-xs text-slate-500 font-medium mt-0.5">Bridging Resmi Kemenkes</div>
                    </div>
                    <div>
                        <div class="text-sm min-[380px]:text-base sm:text-2xl font-black text-primary-700 leading-tight">BPJS</div>
                        <div class="text-[11px] sm:text-xs text-slate-500 font-medium mt-0.5">Koneksi PCare Siap Pakai</div>
                    </div>
                </div>
            </div>

            <!-- Right Hero Card / Visual Preview -->
            <div class="lg:col-span-5">
                @if($banner && $banner->hasValidImage())
                <!-- Hero image (dikelola di Admin > Halaman Beranda) -->
                <div class="relative mx-auto max-w-md lg:max-w-none pb-8 sm:pb-6">
                    <div class="absolute -top-6 -right-6 w-40 h-40 rounded-full bg-sky-200/50 blur-3xl" aria-hidden="true"></div>
                    <div class="absolute -bottom-4 -left-6 w-40 h-40 rounded-full bg-primary-200/50 blur-3xl" aria-hidden="true"></div>
                    <div class="relative rounded-3xl overflow-hidden shadow-2xl shadow-primary-900/20 ring-1 ring-black/5 bg-slate-100 aspect-[4/3]">
                        <img src="{{ $banner->image_url }}" alt="{{ $banner->title ?? 'SIP-Kes TeFa V-Kes Polije' }}" fetchpriority="high" class="w-full h-full object-cover">
                    </div>
                    <div class="absolute bottom-0 left-4 right-4 sm:left-auto sm:-right-4 sm:w-80 bg-white/95 backdrop-blur rounded-2xl shadow-xl border border-slate-100 p-4 flex items-center justify-between gap-3">
                        <div class="flex items-center gap-3 min-w-0">
                            <div class="w-10 h-10 rounded-xl bg-primary-100 text-primary-700 flex items-center justify-center shrink-0">
                                <i class="fa-solid fa-shield-halved"></i>
                            </div>
                            <div class="min-w-0">
                                <p class="text-[11px] text-slate-500 whitespace-nowrap">Mulai Langganan Dari</p>
                                <p class="text-sm font-black text-slate-900 whitespace-nowrap">Rp 150.000 <span class="text-[11px] font-normal text-slate-500">/ bulan</span></p>
                            </div>
                        </div>
                        <a href="{{ route('pricing') }}" class="px-3 py-1.5 bg-primary-600 hover:bg-primary-700 text-white rounded-lg text-xs font-bold transition shrink-0">Lihat Paket</a>
                    </div>
                </div>
                @else
                <div class="relative mx-auto max-w-md lg:max-w-none">
                    <div class="relative bg-white rounded-2xl shadow-2xl border border-slate-100 p-6 sm:p-8 space-y-6">
                        <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-xl bg-primary-100 text-primary-700 flex items-center justify-center font-bold">
                                    <i class="fa-solid fa-shield-halved text-xl"></i>
                                </div>
                                <div>
                                    <h4 class="font-bold text-slate-800 text-sm">SIP-Kes Cloud Ecosystem</h4>
                                    <p class="text-[11px] text-slate-500">Teaching Factory Inovasi Kesehatan</p>
                                </div>
                            </div>
                        </div>

                        <!-- Micro Feature List in Hero -->
                        <div class="space-y-3">
                            <div class="flex items-start gap-3 p-3 rounded-xl bg-slate-50 border border-slate-100">
                                <div class="w-8 h-8 rounded-lg bg-sky-500 text-white flex items-center justify-center text-sm shrink-0 mt-0.5">
                                    <i class="fa-solid fa-cloud-arrow-up"></i>
                                </div>
                                <div>
                                    <p class="text-xs font-bold text-slate-800">Bridging Otomatis SATUSEHAT</p>
                                    <p class="text-[11px] text-slate-500">Kirim data encounter, diagnosis ICD-10 & obat tanpa input ganda.</p>
                                </div>
                            </div>

                            <div class="flex items-start gap-3 p-3 rounded-xl bg-slate-50 border border-slate-100">
                                <div class="w-8 h-8 rounded-lg bg-indigo-500 text-white flex items-center justify-center text-sm shrink-0 mt-0.5">
                                    <i class="fa-solid fa-id-card-clip"></i>
                                </div>
                                <div>
                                    <p class="text-xs font-bold text-slate-800">Antrian Suara & Pendaftaran</p>
                                    <p class="text-[11px] text-slate-500">Panggilan audio nomor antrian loket & cetak kartu berobat QR.</p>
                                </div>
                            </div>

                            <div class="flex items-start gap-3 p-3 rounded-xl bg-slate-50 border border-slate-100">
                                <div class="w-8 h-8 rounded-lg bg-teal-500 text-white flex items-center justify-center text-sm shrink-0 mt-0.5">
                                    <i class="fa-solid fa-tooth"></i>
                                </div>
                                <div>
                                    <p class="text-xs font-bold text-slate-800">Modul Odontogram Gigi</p>
                                    <p class="text-[11px] text-slate-500">Diagram odontogram visual standar rekam medis klinik gigi.</p>
                                </div>
                            </div>

                            <div class="flex items-start gap-3 p-3 rounded-xl bg-slate-50 border border-slate-100">
                                <div class="w-8 h-8 rounded-lg bg-emerald-500 text-white flex items-center justify-center text-sm shrink-0 mt-0.5">
                                    <i class="fa-solid fa-hospital-user"></i>
                                </div>
                                <div>
                                    <p class="text-xs font-bold text-slate-800">Integrasi BPJS Kesehatan</p>
                                    <p class="text-[11px] text-slate-500">Integrasi layanan dengan BPJS Kesehatan untuk mendukung pelayanan pasien.</p>
                                </div>
                            </div>
                        </div>

                        <div class="bg-primary-900 rounded-xl p-4 text-white flex items-center justify-between">
                            <div>
                                <p class="text-xs text-primary-200">Mulai Langganan Dari</p>
                                <p class="text-lg font-black text-white">Rp 150.000 <span class="text-xs font-normal text-primary-200">/ bulan</span></p>
                            </div>
                            <a href="{{ route('pricing') }}" class="px-3.5 py-1.5 bg-sky-500 hover:bg-sky-400 text-white rounded-lg text-xs font-bold transition">
                                Lihat Paket
                            </a>
                        </div>
                    </div>
                </div>
                @endif
            </div>

        </div>
    </div>
</section>

<!-- Section: Pengenalan SIP-Kes & TeFa V-Kes -->
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            
            <div class="lg:col-span-6 space-y-6">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-primary-100 text-primary-800">
                    <i class="fa-solid fa-circle-info"></i> Tentang SIP-Kes & TeFa V-Kes
                </div>
                <h2 class="text-3xl font-extrabold text-slate-900 tracking-tight leading-snug">
                    Dilahirkan dari Riset Terapan & Inovasi Akademik Politeknik Negeri Jember
                </h2>
                <div class="rich-content text-sm sm:text-base text-slate-600 leading-relaxed text-justify">
                    {!! \App\Support\RichText::render($profile->about_tefa ?? 'Teaching Factory Inovasi Kesehatan (TeFa V-Kes) merupakan unit usaha dan inovasi akademik di bawah Jurusan Kesehatan Politeknik Negeri Jember yang berfokus pada digitalisasi rekam medis faskes.') !!}
                </div>
                <div class="rich-content text-sm sm:text-base text-slate-600 leading-relaxed text-justify">
                    {!! \App\Support\RichText::render($profile->about_sipkes ?? 'SIP-Kes (Sistem Informasi Pelayanan Kesehatan) hadir menjawab kendala faskes seperti mahalnya software RME komersial dan rumitnya proses bridging SATUSEHAT Kemenkes RI.') !!}
                </div>

                <div class="pt-2">
                    <a href="{{ route('profile') }}" class="tap-target inline-flex items-center gap-2 text-sm font-bold text-primary-700 hover:text-primary-800 transition">
                        Pelajari Profil Selengkapnya <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>
            </div>

            <div class="lg:col-span-6 space-y-4">
                @if($introImage)
                <!-- Gambar pendamping (Admin > Halaman Beranda, cadangan: gambar Profil) -->
                <div class="rounded-3xl overflow-hidden shadow-xl shadow-primary-900/10 ring-1 ring-black/5 bg-slate-100 aspect-[16/10]">
                    <img src="{{ $introImage }}" alt="TeFa V-Kes Politeknik Negeri Jember" loading="lazy" class="w-full h-full object-cover">
                </div>
                @endif
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="p-6 rounded-2xl bg-slate-50 border border-slate-100 hover:border-primary-200 transition">
                        <div class="w-12 h-12 rounded-xl bg-primary-100 text-primary-700 flex items-center justify-center text-xl mb-4">
                            <i class="fa-solid fa-award"></i>
                        </div>
                        <h3 class="font-bold text-slate-800 mb-1">Berstandar Vokasi</h3>
                        <p class="text-xs text-slate-500 leading-relaxed">Dikembangkan oleh dosen dan praktisi Manajemen Informasi Kesehatan Polije yang menguasai kaidah rekam medis.</p>
                    </div>

                    <div class="p-6 rounded-2xl bg-slate-50 border border-slate-100 hover:border-primary-200 transition">
                        <div class="w-12 h-12 rounded-xl bg-sky-100 text-sky-700 flex items-center justify-center text-xl mb-4">
                            <i class="fa-solid fa-handshake-angle"></i>
                        </div>
                        <h3 class="font-bold text-slate-800 mb-1">Pendampingan Penuh</h3>
                        <p class="text-xs text-slate-500 leading-relaxed">Faskes Anda tidak dilepas sendirian. Kami dampingi pelatihan SDM, migrasi data, hingga simulasi bridging.</p>
                    </div>

                    <div class="p-6 rounded-2xl bg-slate-50 border border-slate-100 hover:border-primary-200 transition">
                        <div class="w-12 h-12 rounded-xl bg-teal-100 text-teal-700 flex items-center justify-center text-xl mb-4">
                            <i class="fa-solid fa-laptop-code"></i>
                        </div>
                        <h3 class="font-bold text-slate-800 mb-1">Web-Based Cloud</h3>
                        <p class="text-xs text-slate-500 leading-relaxed">Tanpa instalasi server lokal yang mahal. Cukup buka browser di laptop/PC dan faskes langsung online.</p>
                    </div>

                    <div class="p-6 rounded-2xl bg-slate-50 border border-slate-100 hover:border-primary-200 transition">
                        <div class="w-12 h-12 rounded-xl bg-indigo-100 text-indigo-700 flex items-center justify-center text-xl mb-4">
                            <i class="fa-solid fa-lock"></i>
                        </div>
                        <h3 class="font-bold text-slate-800 mb-1">Keamanan Data Pasien</h3>
                        <p class="text-xs text-slate-500 leading-relaxed">Enkripsi database berstandar tinggi dan pembatasan hak akses berjenjang (Role-Based Access Control).</p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Section: 6 Keunggulan SIP-Kes -->
<section class="py-16 bg-slate-50 border-y border-slate-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto mb-14">
            <span class="inline-block px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-primary-100 text-primary-800 mb-3">Nilai Tambah Terbaik</span>
            <h2 class="text-3xl font-extrabold text-slate-900 tracking-tight">Keunggulan Utama SIP-Kes</h2>
            <p class="text-slate-600 text-sm sm:text-base mt-3">Mengapa ratusan tenaga medis dan fasilitas kesehatan mempercayakan digitalisasi rekam medis kepada SIP-Kes?</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($advantages as $adv)
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-100 hover:shadow-md transition hover:-translate-y-1">
                <div class="w-12 h-12 rounded-xl bg-primary-50 text-primary-600 flex items-center justify-center text-xl mb-4">
                    <i class="fa-solid {{ $adv->icon ?? 'fa-check' }}"></i>
                </div>
                <h3 class="text-lg font-bold text-slate-800 mb-2">{{ $adv->title }}</h3>
                <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">{{ \App\Support\RichText::plain($adv->description) }}</p>
            </div>
            @empty
            <div class="col-span-3 text-center py-6 text-slate-400">Data keunggulan sedang dimuat...</div>
            @endforelse
        </div>

        <div class="text-center mt-10">
            <a href="{{ route('advantages') }}" class="tap-target inline-flex items-center gap-2 text-sm font-bold text-primary-700 hover:text-primary-800 transition">
                Lihat Rincian Seluruh Keunggulan <i class="fa-solid fa-arrow-right"></i>
            </a>
        </div>
    </div>
</section>

<!-- Section: Fitur Unggulan (Berdasarkan Proposal) -->
<section id="fitur" class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-12">
            <div class="max-w-2xl">
                <span class="inline-block px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-sky-100 text-sky-800 mb-3">Fitur Lengkap Sesuai Regulasi</span>
                <h2 class="text-3xl font-extrabold text-slate-900 tracking-tight">Modul & Fitur Terintegrasi SIP-Kes</h2>
                <p class="text-slate-600 text-sm sm:text-base mt-2">Mulai dari loket pendaftaran, ruang pemeriksaan medis, farmasi, kasir, hingga bridging SATUSEHAT Kemenkes RI.</p>
            </div>
            <div class="mt-4 md:mt-0">
                <a href="{{ route('features') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-primary-50 text-primary-700 hover:bg-primary-100 text-sm font-bold transition">
                    Lihat Semua {{ count($allFeatures) }} Fitur <i class="fa-solid fa-chevron-right text-xs"></i>
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @forelse($featuredFeatures as $feat)
            <a href="{{ $feat->detail_url }}" class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm hover:border-primary-400 hover:shadow-md transition group flex flex-col justify-between focus:outline-none focus:ring-2 focus:ring-primary-500">
                <div>
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-11 h-11 rounded-xl bg-slate-50 text-primary-700 group-hover:bg-primary-600 group-hover:text-white flex items-center justify-center text-lg transition duration-300">
                            <i class="fa-solid {{ $feat->icon ?? 'fa-circle-dot' }}"></i>
                        </div>
                        @if($feat->category)
                        <span class="text-[10px] uppercase font-bold tracking-wider px-2 py-0.5 rounded-full bg-slate-100 text-slate-600">{{ $feat->category }}</span>
                        @endif
                    </div>
                    <h3 class="font-bold text-slate-800 text-sm mb-2 group-hover:text-primary-700 transition">{{ $feat->name }}</h3>
                    <p class="text-xs text-slate-500 leading-relaxed">{{ \App\Support\RichText::plain($feat->description, 100) }}</p>
                </div>

                <div class="mt-4 pt-3 border-t border-slate-100">
                    <span class="inline-flex items-center justify-between w-full text-xs font-bold text-primary-600 group-hover:text-primary-700">
                        <span>Lihat Detail Fitur</span>
                        <i class="fa-solid fa-arrow-right text-[10px] transition-transform group-hover:translate-x-1"></i>
                    </span>
                </div>
            </a>
            @empty
            <div class="col-span-4 text-center py-8 text-slate-400">Daftar fitur sedang disiapkan.</div>
            @endforelse
        </div>
    </div>
</section>

<!-- Section: Fasilitas Kesehatan yang Didukung -->
<section class="py-16 bg-slate-900 text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto mb-12">
            <span class="inline-block px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-white/10 text-sky-300 mb-3">Fleksibel & Teruji</span>
            <h2 class="text-3xl font-extrabold text-white tracking-tight">Fasilitas Kesehatan yang Dapat Menggunakan SIP-Kes</h2>
            <p class="text-slate-400 text-sm sm:text-base mt-2">Didesain adaptif untuk berbagai skala fasyankes tingkat pertama maupun penunjang mandiri.</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($facilities as $fac)
            <div class="bg-slate-800/80 rounded-2xl p-6 border border-slate-700 hover:border-sky-500/50 transition">
                <div class="w-12 h-12 rounded-xl bg-sky-500/20 text-sky-400 flex items-center justify-center text-2xl mb-4">
                    <i class="fa-solid {{ $fac->icon ?? 'fa-hospital' }}"></i>
                </div>
                <h3 class="text-base font-bold text-white mb-2">{{ $fac->name }}</h3>
                <p class="text-xs text-slate-400 leading-relaxed">{{ $fac->description }}</p>
            </div>
            @empty
            <!-- Static fallback if DB empty -->
            <div class="bg-slate-800/80 rounded-2xl p-6 border border-slate-700">
                <h3 class="font-bold text-white mb-1">Praktik Dokter Mandiri</h3>
                <p class="text-xs text-slate-400">Dokter Umum, Gigi, dan Spesialis.</p>
            </div>
            @endforelse
        </div>
    </div>
</section>

<!-- Section: Pilihan Paket Harga (3 Paket Sesuai Proposal) -->
<section id="harga" class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto mb-14">
            <span class="inline-block px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-primary-100 text-primary-800 mb-3">Investasi Terjangkau Faskes</span>
            <h2 class="text-3xl font-extrabold text-slate-900 tracking-tight">Pilihan Paket Berlangganan SIP-Kes</h2>
            <p class="text-slate-600 text-sm sm:text-base mt-2">Transparan, tanpa biaya lisensi server mahal, dan sudah termasuk update regulasi Kemenkes RI.</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            @forelse($pricingPlans as $plan)
            <div class="relative bg-white rounded-3xl p-8 border {{ str_contains($plan->slug, 'klinik-pratama') ? 'border-primary-500 shadow-xl ring-2 ring-primary-500/20' : 'border-slate-200 shadow-sm' }} flex flex-col justify-between">
                @if($plan->badge)
                <div class="absolute -top-3.5 left-1/2 -translate-x-1/2 px-4 py-1 rounded-full text-xs font-black uppercase tracking-wider {{ str_contains($plan->slug, 'klinik-pratama') ? 'bg-primary-600 text-white' : 'bg-slate-800 text-white' }} shadow-md">
                    {{ $plan->badge }}
                </div>
                @endif

                <div>
                    <h3 class="text-xl font-bold text-slate-900 mb-2">{{ $plan->name }}</h3>
                    <p class="text-xs text-slate-500 mb-6">{{ $plan->description }}</p>

                    <div class="mb-6 pb-6 border-b border-slate-100">
                        <span class="text-3xl sm:text-4xl font-black text-slate-900">Rp {{ number_format($plan->price, 0, ',', '.') }}</span>
                        <span class="text-xs text-slate-500 font-medium">/ {{ $plan->period }}</span>
                    </div>

                    <p class="text-xs font-bold text-slate-700 uppercase tracking-wider mb-3">Fitur Termasuk:</p>
                    <ul class="space-y-2.5 text-xs text-slate-600 mb-8">
                        @if(is_array($plan->features_list))
                            @foreach($plan->features_list as $fItem)
                            <li class="flex items-start gap-2.5">
                                <i class="fa-solid fa-check text-green-500 mt-0.5"></i>
                                <span>{{ $fItem }}</span>
                            </li>
                            @endforeach
                        @endif
                    </ul>
                </div>

                <div>
                    <a href="https://wa.me/6281335512803?text=Halo%20TeFa%20V-Kes,%20saya%20tertarik%20dengan%20Paket%20{{ urlencode($plan->name) }}" target="_blank" class="w-full block text-center py-3 px-4 rounded-xl font-bold text-xs sm:text-sm {{ str_contains($plan->slug, 'klinik-pratama') ? 'bg-primary-600 hover:bg-primary-700 text-white shadow-md shadow-primary-600/30' : 'bg-slate-100 hover:bg-slate-200 text-slate-800' }} transition">
                        Pilih Paket Ini
                    </a>
                </div>
            </div>
            @empty
            <div class="col-span-3 text-center py-8 text-slate-400">Paket harga sedang dimuat.</div>
            @endforelse
        </div>

        <div class="mt-12 bg-slate-50 rounded-2xl p-6 border border-slate-200 text-center text-xs text-slate-600 max-w-4xl mx-auto space-y-1">
            <p class="font-bold text-slate-800">Catatan Ketentuan Layanan:</p>
            <p>1. Biaya langganan mencakup pemeliharaan sistem, cloud database, dan pembaruan format data SATUSEHAT Kemenkes RI.</p>
            <p>2. Disediakan pelatihan tatap muka (onsite) maupun daring (online) hingga tenaga faskes dapat menggunakan sistem secara mandiri.</p>
        </div>
    </div>
</section>

@if($partners->isNotEmpty())
<!-- Section: Mitra Kami (dikelola di Admin > Mitra Kami) — Horizontal Logo Carousel -->
<section id="mitra" class="relative overflow-hidden py-16 bg-slate-900 text-white scroll-mt-16 sm:scroll-mt-20">
    <!-- Ornamen latar halus -->
    <div class="absolute -top-28 -left-24 w-80 h-80 rounded-full bg-sky-400/10 blur-3xl pointer-events-none" aria-hidden="true"></div>
    <div class="absolute -bottom-32 -right-20 w-96 h-96 rounded-full bg-primary-500/15 blur-3xl pointer-events-none" aria-hidden="true"></div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto mb-12">
            <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-white/10 text-sky-300 mb-3">
                <i class="fa-solid fa-handshake"></i> Kolaborasi & Kepercayaan
            </span>
            <h2 class="text-3xl font-extrabold text-white tracking-tight">Mitra Kami</h2>
            <p class="text-slate-400 text-sm sm:text-base mt-2">Institusi dan fasilitas kesehatan yang telah berkolaborasi bersama TeFa V-Kes Politeknik Negeri Jember.</p>
        </div>

        <div data-partner-carousel role="region" aria-roledescription="carousel" aria-label="Daftar mitra TeFa V-Kes">
            <div class="flex items-center gap-3 lg:gap-5">
                <!-- Panah kiri (tablet & desktop) -->
                <button type="button" data-carousel-prev aria-label="Geser ke mitra sebelumnya"
                        class="hidden md:flex shrink-0 w-11 h-11 rounded-full items-center justify-center bg-white/10 border border-slate-700 text-white hover:bg-sky-500 hover:border-sky-500 focus:outline-none focus-visible:ring-2 focus-visible:ring-sky-400 transition disabled:opacity-30 disabled:pointer-events-none">
                    <i class="fa-solid fa-chevron-left"></i>
                </button>

                <!-- Track: scroll-snap native → swipe jari di HP, geser halus via tombol -->
                <ul data-carousel-track class="partner-track flex-1 min-w-0 flex gap-4 sm:gap-6 overflow-x-auto snap-x snap-mandatory py-3 px-1 scroll-px-1">
                    @foreach($partners as $partner)
                    <li data-carousel-item class="shrink-0 snap-start w-[calc((100%-1rem)/2)] sm:w-[calc((100%-3rem)/3)] lg:w-[calc((100%-4.5rem)/4)] xl:w-[calc((100%-6rem)/5)]"
                        aria-roledescription="slide" aria-label="{{ $loop->iteration }} dari {{ $loop->count }}: {{ $partner->name }}">
                        <!-- Card seragam: area logo tinggi tetap; semua card di baris carousel setinggi card tertinggi -->
                        <div class="group h-full flex flex-col bg-white rounded-2xl overflow-hidden shadow-lg shadow-black/20 ring-1 ring-white/10 transition duration-300 hover:-translate-y-1 hover:ring-2 hover:ring-sky-400/70">
                            <!-- Area logo: tinggi tetap; logo mengisi kotak dengan object-fit: contain (rasio asli, tanpa terpotong) -->
                            <div class="relative h-24 sm:h-28 lg:h-32 shrink-0 bg-white">
                                <img src="{{ $partner->logo_url }}" alt="Logo {{ $partner->name }}" loading="lazy" draggable="false" data-no-preview
                                     class="absolute inset-0 w-full h-full p-4 sm:p-5 object-contain object-center select-none transition duration-300 group-hover:scale-105">
                            </div>
                            <!-- Area nama: tinggi menyesuaikan agar nama panjang tampil utuh, teks selalu di tengah -->
                            <div class="flex-1 flex items-center justify-center min-h-[3.5rem] sm:min-h-[4rem] px-3 sm:px-4 py-3 border-t border-slate-100 bg-slate-50 group-hover:bg-sky-50 transition">
                                <p class="w-full text-xs sm:text-sm font-bold text-slate-800 text-center leading-snug break-words hyphens-auto" lang="id">{{ $partner->name }}</p>
                            </div>
                        </div>
                    </li>
                    @endforeach
                </ul>

                <!-- Panah kanan (tablet & desktop) -->
                <button type="button" data-carousel-next aria-label="Geser ke mitra berikutnya"
                        class="hidden md:flex shrink-0 w-11 h-11 rounded-full items-center justify-center bg-white/10 border border-slate-700 text-white hover:bg-sky-500 hover:border-sky-500 focus:outline-none focus-visible:ring-2 focus-visible:ring-sky-400 transition disabled:opacity-30 disabled:pointer-events-none">
                    <i class="fa-solid fa-chevron-right"></i>
                </button>
            </div>

            <!-- Kontrol bawah: panah (HP) + pagination dots -->
            <div data-carousel-controls class="mt-8 flex items-center justify-center gap-4">
                <button type="button" data-carousel-prev aria-label="Geser ke mitra sebelumnya"
                        class="md:hidden w-10 h-10 rounded-full flex items-center justify-center bg-white/10 border border-slate-700 text-white active:bg-sky-500 transition disabled:opacity-30 disabled:pointer-events-none">
                    <i class="fa-solid fa-chevron-left text-sm"></i>
                </button>
                <div data-carousel-dots class="flex items-center gap-2" role="group" aria-label="Pilih halaman mitra"></div>
                <button type="button" data-carousel-next aria-label="Geser ke mitra berikutnya"
                        class="md:hidden w-10 h-10 rounded-full flex items-center justify-center bg-white/10 border border-slate-700 text-white active:bg-sky-500 transition disabled:opacity-30 disabled:pointer-events-none">
                    <i class="fa-solid fa-chevron-right text-sm"></i>
                </button>
            </div>
        </div>

        <div class="text-center mt-8">
            <a href="{{ route('partners') }}" class="tap-target inline-flex items-center gap-2 text-sm font-bold text-sky-300 hover:text-sky-200 transition">
                Lihat Seluruh Mitra <i class="fa-solid fa-arrow-right"></i>
            </a>
        </div>
    </div>
</section>

@push('scripts')
<style>
    .partner-track { scrollbar-width: none; -ms-overflow-style: none; overscroll-behavior-x: contain; }
    .partner-track::-webkit-scrollbar { display: none; }
</style>
<script>
    // Carousel Mitra Kami: panah, pagination dots, swipe (native scroll-snap), keyboard
    (function () {
        document.querySelectorAll('[data-partner-carousel]').forEach(function (root) {
            const track = root.querySelector('[data-carousel-track]');
            const items = Array.from(track.querySelectorAll('[data-carousel-item]'));
            const prevBtns = root.querySelectorAll('[data-carousel-prev]');
            const nextBtns = root.querySelectorAll('[data-carousel-next]');
            const dotsWrap = root.querySelector('[data-carousel-dots]');
            const controls = root.querySelector('[data-carousel-controls]');
            const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            let perView = 1, pageCount = 1, current = -1, ticking = false;

            const step = function () {
                if (items.length < 2) return items[0] ? items[0].offsetWidth : track.clientWidth;
                return items[1].offsetLeft - items[0].offsetLeft; // lebar card + jarak
            };
            const maxScroll = function () { return Math.max(0, track.scrollWidth - track.clientWidth); };

            const scrollToPage = function (page) {
                page = Math.max(0, Math.min(pageCount - 1, page));
                const left = Math.min(page * perView * step(), maxScroll());
                track.scrollTo({ left: left, behavior: reduceMotion ? 'auto' : 'smooth' });
            };

            const update = function () {
                const max = maxScroll();
                const x = track.scrollLeft;
                const page = x >= max - 2 ? pageCount - 1 : Math.round(x / (perView * step()));
                prevBtns.forEach(function (b) { b.disabled = x <= 2; });
                nextBtns.forEach(function (b) { b.disabled = x >= max - 2; });
                if (page === current) return;
                current = page;
                dotsWrap.querySelectorAll('button').forEach(function (d, i) {
                    const active = i === page;
                    d.className = 'h-2 rounded-full transition-all duration-300 ' + (active ? 'w-7 bg-sky-400' : 'w-2 bg-slate-600 hover:bg-slate-500');
                    d.setAttribute('aria-current', active ? 'true' : 'false');
                });
            };

            const build = function () {
                perView = Math.max(1, Math.round((track.clientWidth + 1) / step()));
                pageCount = maxScroll() > 2 ? Math.ceil(items.length / perView) : 1;
                const fits = pageCount <= 1;
                controls.classList.toggle('hidden', fits);
                root.querySelectorAll('.md\\:flex[data-carousel-prev], .md\\:flex[data-carousel-next]').forEach(function (b) { b.classList.toggle('md:invisible', fits); });
                track.classList.toggle('justify-center', fits); // aman: tidak ada overflow saat semua muat
                dotsWrap.innerHTML = '';
                for (let i = 0; i < pageCount; i++) {
                    const dot = document.createElement('button');
                    dot.type = 'button';
                    dot.setAttribute('aria-label', 'Halaman mitra ' + (i + 1) + ' dari ' + pageCount);
                    dot.addEventListener('click', function () { scrollToPage(i); });
                    dotsWrap.appendChild(dot);
                }
                current = -1;
                update();
            };

            prevBtns.forEach(function (b) { b.addEventListener('click', function () { scrollToPage(current - 1); }); });
            nextBtns.forEach(function (b) { b.addEventListener('click', function () { scrollToPage(current + 1); }); });
            track.addEventListener('scroll', function () {
                if (ticking) return;
                ticking = true;
                requestAnimationFrame(function () { update(); ticking = false; });
            }, { passive: true });
            track.setAttribute('tabindex', '0');
            track.addEventListener('keydown', function (e) {
                if (e.key === 'ArrowRight') { e.preventDefault(); scrollToPage(current + 1); }
                if (e.key === 'ArrowLeft') { e.preventDefault(); scrollToPage(current - 1); }
            });

            let resizeTimer;
            window.addEventListener('resize', function () { clearTimeout(resizeTimer); resizeTimer = setTimeout(build, 150); });
            window.addEventListener('load', function () {
                build(); // ukur ulang setelah logo termuat
                // Datang dari tautan "Mitra Kami" (navbar/footer) di halaman lain: pastikan posisi tepat
                // setelah gambar section di atasnya selesai dimuat dan tinggi halaman berubah.
                if (location.hash === '#mitra') {
                    document.getElementById('mitra').scrollIntoView({ behavior: 'auto', block: 'start' });
                }
            });
            build();
        });
    })();
</script>
@endpush
@endif

<!-- Section: Layanan Pendukung (Pendampingan Klaim BPJS & Akreditasi) -->
<section class="py-16 bg-slate-50 border-t border-slate-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto mb-12">
            <span class="inline-block px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-teal-100 text-teal-800 mb-3">Lebih Dari Sekadar Aplikasi</span>
            <h2 class="text-3xl font-extrabold text-slate-900 tracking-tight">Layanan Pendukung Faskes</h2>
            <p class="text-slate-600 text-sm sm:text-base mt-2">Dukungan komprehensif dari tim akademisi dan praktisi rekam medis Politeknik Negeri Jember.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            @forelse($supportServices as $srv)
            <div class="bg-white rounded-3xl p-8 border border-slate-200 shadow-sm flex flex-col justify-between">
                <div>
                    <div class="w-14 h-14 rounded-2xl bg-primary-50 text-primary-600 flex items-center justify-center text-2xl mb-6">
                        <i class="fa-solid {{ $srv->icon ?? 'fa-hands-holding-circle' }}"></i>
                    </div>
                    <h3 class="text-xl font-bold text-slate-800 mb-3">{{ $srv->title }}</h3>
                    <p class="text-xs sm:text-sm text-slate-600 leading-relaxed mb-6">{{ $srv->summary }}</p>

                    <div class="space-y-2 mb-6">
                        @if(is_array($srv->benefits))
                            @foreach($srv->benefits as $b)
                            <div class="flex items-start gap-2.5 text-xs text-slate-600">
                                <i class="fa-solid fa-circle-check text-teal-600 mt-0.5"></i>
                                <span>{{ $b }}</span>
                            </div>
                            @endforeach
                        @endif
                    </div>
                </div>

                <div class="pt-4 border-t border-slate-100">
                    <a href="{{ $srv->detail_url }}" class="text-xs font-bold text-primary-700 hover:text-primary-800 transition inline-flex items-center gap-1.5">
                        Pelajari Rincian Layanan <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>
            </div>
            @empty
            <div class="col-span-2 text-center text-slate-400 py-6">Layanan pendukung sedang dimuat...</div>
            @endforelse
        </div>
    </div>
</section>

<!-- Section: Berita Terbaru -->
<section id="berita" class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-12">
            <div>
                <span class="inline-block px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-primary-100 text-primary-800 mb-3">Berita Terkini</span>
                <h2 class="text-3xl font-extrabold text-slate-900 tracking-tight">Berita SIP-Kes & TeFa V-Kes</h2>
                <p class="text-slate-600 text-sm sm:text-base mt-2">Kabar terbaru implementasi SIP-Kes, pelatihan faskes mitra, dan kegiatan TeFa V-Kes Polije.</p>
            </div>
            <div class="mt-4 md:mt-0">
                <a href="{{ route('news') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-800 text-sm font-bold transition">
                    Lihat Semua Berita <i class="fa-regular fa-newspaper"></i>
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @forelse($galleries as $g)
            <a href="{{ $g->detail_url }}" class="group rounded-2xl overflow-hidden border border-slate-200 bg-white shadow-sm hover:shadow-md transition flex flex-col focus:outline-none focus:ring-2 focus:ring-primary-500">
                <div class="h-44 bg-slate-100 overflow-hidden relative flex items-center justify-center shrink-0">
                    @if($g->hasValidImage())
                        <img src="{{ $g->image_url }}" alt="{{ $g->title }}" loading="lazy" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    @else
                        <div class="w-full h-full bg-gradient-to-tr from-primary-800 to-sky-600 flex items-center justify-center text-white">
                            <i class="fa-solid fa-newspaper text-4xl text-white/40 group-hover:scale-110 transition duration-300"></i>
                        </div>
                    @endif
                    @if($g->category)
                    <span class="absolute top-3 left-3 px-2 py-0.5 rounded text-[10px] font-bold uppercase bg-black/60 text-white">
                        {{ $g->category->name }}
                    </span>
                    @endif
                </div>
                <div class="p-4 flex flex-col flex-grow">
                    @if($g->date)
                    <p class="text-[10px] font-semibold text-primary-600 mb-1.5"><i class="fa-regular fa-calendar mr-1"></i> {{ $g->date->locale('id')->isoFormat('D MMMM Y') }}</p>
                    @endif
                    <h4 class="font-bold text-slate-800 text-sm mb-1 line-clamp-2 group-hover:text-primary-700 transition">{{ $g->title }}</h4>
                    <p class="text-xs text-slate-500 line-clamp-2 mb-3">{{ $g->description }}</p>
                    <span class="mt-auto text-xs font-bold text-primary-600">Baca Selengkapnya <i class="fa-solid fa-arrow-right text-[10px] ml-0.5"></i></span>
                </div>
            </a>
            @empty
            <div class="col-span-4 text-center py-8 text-slate-400">Berita sedang diperbarui.</div>
            @endforelse
        </div>
    </div>
</section>

@if($latestArticles->isNotEmpty())
<!-- Section: Artikel Terbaru -->
<section id="artikel" class="py-16 bg-white border-t border-slate-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-12">
            <div>
                <span class="inline-block px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-sky-100 text-sky-800 mb-3">Artikel & Wawasan</span>
                <h2 class="text-3xl font-extrabold text-slate-900 tracking-tight">Artikel Terbaru</h2>
                <p class="text-slate-600 text-sm sm:text-base mt-2">Panduan rekam medis elektronik, regulasi, serta integrasi SATUSEHAT & BPJS dari tim TeFa V-Kes Polije.</p>
            </div>
            <div class="mt-4 md:mt-0">
                <a href="{{ route('articles') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-800 text-sm font-bold transition">
                    Lihat Semua Artikel <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($latestArticles as $art)
            @include('frontend.partials.article_card', ['article' => $art])
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- Section: Informasi Kontak Faskes -->
<section id="kontak" class="py-16 bg-slate-50 border-t border-slate-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">
            
            <!-- Left Info -->
            <div class="lg:col-span-5 space-y-6">
                <div>
                    <span class="inline-block px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-primary-100 text-primary-800 mb-3">Hubungi Tim Kami</span>
                    <h2 class="text-3xl font-extrabold text-slate-900 tracking-tight">Konsultasikan Kebutuhan RME Faskes Anda</h2>
                    <p class="text-slate-600 text-sm sm:text-base mt-2">Tim Teaching Factory Inovasi Kesehatan siap membantu faskes Anda mulai dari tahap demo, bridging, hingga implementasi tuntas.</p>
                </div>

                <div class="space-y-4">
                    <div class="flex items-start gap-4 p-4 rounded-2xl bg-white border border-slate-200">
                        <div class="w-10 h-10 rounded-xl bg-primary-50 text-primary-600 flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-phone"></i>
                        </div>
                        <div>
                            <p class="text-xs text-slate-400 font-medium">Telepon / WhatsApp Resmi</p>
                            <p class="text-sm font-bold text-slate-800">{{ $contact->phone ?? '0813-3551-2803' }}</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-4 p-4 rounded-2xl bg-white border border-slate-200">
                        <div class="w-10 h-10 rounded-xl bg-primary-50 text-primary-600 flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-envelope"></i>
                        </div>
                        <div>
                            <p class="text-xs text-slate-400 font-medium">Email Korespondensi</p>
                            <p class="text-sm font-bold text-slate-800">{{ $contact->email ?? 'vkes@polije.ac.id' }}</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-4 p-4 rounded-2xl bg-white border border-slate-200">
                        <div class="w-10 h-10 rounded-xl bg-primary-50 text-primary-600 flex items-center justify-center shrink-0">
                            <i class="fa-brands fa-instagram"></i>
                        </div>
                        <div>
                            <p class="text-xs text-slate-400 font-medium">Instagram Resmi</p>
                            <p class="text-sm font-bold text-slate-800">{{ $contact->instagram ?? '@sipkes.co.id' }}</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-4 p-4 rounded-2xl bg-white border border-slate-200">
                        <div class="w-10 h-10 rounded-xl bg-primary-50 text-primary-600 flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-location-dot"></i>
                        </div>
                        <div>
                            <p class="text-xs text-slate-400 font-medium">Alamat Sekretariat</p>
                            <p class="text-xs sm:text-sm font-medium text-slate-700 leading-relaxed">{{ $contact->address ?? 'Jurusan Kesehatan, Program Studi Manajemen Informasi Kesehatan, Politeknik Negeri Jember, Jalan Mastrip 164, Jember.' }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Form -->
            <div class="lg:col-span-7">
                <div class="bg-white rounded-3xl p-8 border border-slate-200 shadow-sm">
                    <h3 class="text-xl font-bold text-slate-900 mb-2">Formulir Permintaan Demo & Penawaran</h3>
                    <p class="text-xs text-slate-500 mb-6">Kirimkan data faskes Anda, kami akan segera merespons dalam waktu 1x24 jam kerja.</p>

                    @if(session('success'))
                    <div class="p-4 mb-6 rounded-xl bg-green-50 border border-green-200 text-green-800 text-xs sm:text-sm flex items-center gap-2">
                        <i class="fa-solid fa-circle-check text-green-600 text-lg"></i>
                        <span>{{ session('success') }}</span>
                    </div>
                    @endif

                    <form action="{{ route('contact.send') }}" method="POST" class="space-y-4">
                        @csrf
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">Nama Lengkap Penanggung Jawab *</label>
                                <input type="text" name="name" required class="w-full text-xs sm:text-sm px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-primary-500" placeholder="dr. / Bpk / Ibu...">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">Email Aktif *</label>
                                <input type="email" name="email" required class="w-full text-xs sm:text-sm px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-primary-500" placeholder="nama@faskes.com">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">No. WhatsApp / HP *</label>
                                <input type="text" name="phone" class="w-full text-xs sm:text-sm px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-primary-500" placeholder="08xxxxxxxxxx">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">Nama Klinik / Praktik Mandiri</label>
                                <input type="text" name="faskes_name" class="w-full text-xs sm:text-sm px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-primary-500" placeholder="Klinik Pratama Sehat...">
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Kebutuhan / Subjek *</label>
                            <input type="text" name="subject" required class="w-full text-xs sm:text-sm px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-primary-500" placeholder="Permintaan Demo Sistem / Konsultasi Bridging SATUSEHAT">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Pesan Tambahan *</label>
                            <textarea name="message" rows="4" required class="w-full text-xs sm:text-sm px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-primary-500" placeholder="Jelaskan kebutuhan spesifik faskes Anda..."></textarea>
                        </div>

                        <button type="submit" class="w-full py-3.5 px-6 rounded-xl bg-primary-600 hover:bg-primary-700 text-white font-bold text-sm shadow-md shadow-primary-600/30 transition flex items-center justify-center gap-2">
                            <i class="fa-solid fa-paper-plane"></i> Kirim Pesan Konsultasi
                        </button>
                    </form>
                </div>
            </div>

        </div>
    </div>
</section>

@endsection

