@extends('layouts.frontend')

@section('title', $service->title . ' - Layanan Pendukung SIP-Kes')

@section('content')

@php
    $waNumber = preg_replace('/\D+/', '', (string) ($contact?->whatsapp ?: '6281335512803'));
    if (str_starts_with($waNumber, '0')) { $waNumber = '62' . substr($waNumber, 1); }
    $waUrl = 'https://wa.me/' . $waNumber . '?text=' . rawurlencode('Halo TeFa V-Kes, saya tertarik dengan layanan ' . $service->title);
    $benefits = is_array($service->benefits) ? array_values(array_filter($service->benefits)) : [];
@endphp

<!-- Header Banner -->
<section class="bg-primary-900 text-white py-12 sm:py-16 px-4">
    <div class="max-w-7xl mx-auto">
        <nav class="flex flex-wrap items-center gap-2 text-xs text-primary-200 mb-6" aria-label="Breadcrumb">
            <a href="{{ route('home') }}" class="tap-target inline-flex items-center gap-1.5 hover:text-white transition"><i class="fa-solid fa-house text-[10px]"></i> Beranda</a>
            <i class="fa-solid fa-chevron-right text-[9px] text-primary-400"></i>
            <a href="{{ route('support.services') }}" class="tap-target hover:text-white transition">Layanan Pendukung</a>
            <i class="fa-solid fa-chevron-right text-[9px] text-primary-400"></i>
            <span class="text-white/90 font-semibold line-clamp-1">{{ $service->title }}</span>
        </nav>

        <div class="flex flex-col sm:flex-row sm:items-center gap-5">
            <div class="w-16 h-16 rounded-2xl bg-white/10 flex items-center justify-center text-3xl text-sky-300 shrink-0">
                <i class="fa-solid {{ $service->icon ?? 'fa-award' }}"></i>
            </div>
            <div>
                <span class="inline-block px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-primary-800 text-sky-300 mb-2">Program TeFa V-Kes Polije</span>
                <h1 class="text-2xl sm:text-4xl font-black tracking-tight">{{ $service->title }}</h1>
                @if($service->summary)
                <p class="text-primary-200 text-sm sm:text-base max-w-3xl mt-2">{{ $service->summary }}</p>
                @endif
            </div>
        </div>
    </div>
</section>

<!-- Detail Layanan -->
<section class="py-12 sm:py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">

            <div class="lg:col-span-7 space-y-6 order-2 lg:order-1">
                <div>
                    <h2 class="text-lg sm:text-xl font-extrabold text-slate-900 mb-3">Tentang Layanan</h2>
                    <div class="rich-content text-slate-600 text-sm sm:text-base leading-relaxed text-justify">
                        {!! \App\Support\RichText::render($service->description) !!}
                    </div>
                </div>

                @if(count($benefits))
                <div class="space-y-3">
                    <p class="text-xs font-bold text-slate-700 uppercase tracking-wider">Cakupan Pendampingan Meliputi:</p>
                    @foreach($benefits as $benefit)
                    <div class="flex items-start gap-3 p-3 rounded-xl bg-slate-50 border border-slate-100">
                        <i class="fa-solid fa-circle-check text-teal-600 mt-1"></i>
                        <span class="text-xs sm:text-sm text-slate-700 font-medium">{{ $benefit }}</span>
                    </div>
                    @endforeach
                </div>
                @endif

                <div class="pt-4 flex flex-col sm:flex-row gap-3">
                    <a href="{{ $waUrl }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-xl bg-primary-600 hover:bg-primary-700 text-white font-bold text-xs sm:text-sm shadow-md transition">
                        <i class="fa-brands fa-whatsapp text-base"></i> Konsultasikan Layanan Ini
                    </a>
                    <a href="{{ route('support.services') }}" class="inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 font-bold text-xs sm:text-sm transition">
                        <i class="fa-solid fa-arrow-left"></i> Kembali ke Daftar Layanan
                    </a>
                </div>
            </div>

            <aside class="lg:col-span-5 space-y-6 order-1 lg:order-2">
                @if($service->hasValidImage())
                <div class="rounded-3xl overflow-hidden border border-slate-200 shadow-lg bg-slate-100 aspect-[4/3]">
                    <img src="{{ $service->image_url }}" alt="{{ $service->title }}" class="w-full h-full object-cover">
                </div>
                @endif
                <div class="bg-gradient-to-tr from-slate-900 to-primary-900 p-6 sm:p-8 rounded-3xl text-white shadow-xl space-y-5">
                    <h3 class="text-lg sm:text-xl font-bold">Mengapa Butuh Pendampingan Ini?</h3>
                    <p class="text-xs sm:text-sm text-slate-300 leading-relaxed text-justify">
                        Tata kelola rekam medis dan berkas penunjang yang tidak sesuai regulasi sering menyebabkan pending klaim BPJS atau penurunan skor elemen akreditasi. Bersama praktisi akademisi TeFa V-Kes Polije, faskes Anda mendapatkan telaah objektif dan solusi tuntas.
                    </p>
                    <div class="p-4 rounded-xl bg-white/5 border border-white/10 text-xs text-sky-200 flex items-center gap-2">
                        <i class="fa-solid fa-circle-info"></i> Didampingi langsung dosen Prodi Manajemen Informasi Kesehatan Polije.
                    </div>
                </div>
            </aside>

        </div>
    </div>
</section>

@endsection
