@extends('layouts.frontend')

@section('title', 'Mitra Kami - SIP-Kes TeFa V-Kes Polije')

@section('content')

<!-- Header Banner -->
<section class="bg-primary-900 text-white py-16 px-4">
    <div class="max-w-7xl mx-auto text-center">
        <span class="inline-block px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-primary-800 text-sky-300 mb-3">Kolaborasi & Kepercayaan</span>
        <h1 class="text-3xl sm:text-4xl font-black tracking-tight">Mitra Kami</h1>
        <p class="text-primary-200 text-sm sm:text-base max-w-2xl mx-auto mt-2">
            Institusi dan fasilitas kesehatan yang telah berkolaborasi bersama TeFa V-Kes Politeknik Negeri Jember.
        </p>
    </div>
</section>

<!-- Daftar Seluruh Mitra -->
<section class="py-16 bg-slate-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        @if($partners->isNotEmpty())
        <p class="text-center text-sm text-slate-500 mb-8">
            <span class="font-bold text-slate-800">{{ $partners->count() }}</span> mitra telah bekerja sama dengan TeFa V-Kes
        </p>

        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-4 sm:gap-6">
            @foreach($partners as $partner)
            <!-- Card: area logo tinggi tetap, area nama menyesuaikan agar nama tampil utuh -->
            <div class="group h-full flex flex-col bg-white rounded-2xl overflow-hidden border border-slate-200 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-md hover:border-sky-300">
                <div class="relative h-24 sm:h-28 lg:h-32 shrink-0 bg-white">
                    @if($partner->logo_url)
                    <img src="{{ $partner->logo_url }}" alt="Logo {{ $partner->name }}" loading="lazy" draggable="false" data-no-preview
                         class="absolute inset-0 w-full h-full p-4 sm:p-5 object-contain object-center select-none transition duration-300 group-hover:scale-105">
                    @else
                    <div class="absolute inset-0 flex items-center justify-center text-slate-300" aria-hidden="true">
                        <i class="fa-solid fa-building text-3xl"></i>
                    </div>
                    @endif
                </div>
                <div class="flex-1 flex items-center justify-center min-h-[3.5rem] sm:min-h-[4rem] px-3 sm:px-4 py-3 border-t border-slate-100 bg-slate-50 group-hover:bg-sky-50 transition">
                    <p class="w-full text-xs sm:text-sm font-bold text-slate-800 text-center leading-snug break-words hyphens-auto" lang="id">{{ $partner->name }}</p>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <div class="max-w-xl mx-auto text-center py-12 px-6 bg-white rounded-3xl border border-slate-200">
            <i class="fa-solid fa-handshake text-3xl text-slate-300 mb-3"></i>
            <p class="text-sm text-slate-500">Data mitra belum tersedia.</p>
        </div>
        @endif
    </div>
</section>

@endsection
