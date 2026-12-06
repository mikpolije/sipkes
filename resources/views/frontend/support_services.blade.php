@extends('layouts.frontend')

@section('title', 'Layanan Pendukung Faskes - Pendampingan BPJS & Akreditasi')

@section('content')

<!-- Header Banner -->
<section class="bg-primary-900 text-white py-16 px-4">
    <div class="max-w-7xl mx-auto text-center">
        <span class="inline-block px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-primary-800 text-sky-300 mb-3">Layanan Profesional</span>
        <h1 class="text-3xl sm:text-4xl font-black tracking-tight">Layanan Pendukung Fasilitas Kesehatan</h1>
        <p class="text-primary-200 text-sm sm:text-base max-w-2xl mx-auto mt-2">
            Pendampingan ahli Manajemen Informasi Kesehatan Polije untuk optimalisasi klaim BPJS Kesehatan dan persiapan Akreditasi Klinik Paripurna.
        </p>
    </div>
</section>

<!-- Daftar Layanan -->
<section class="py-16 bg-slate-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 {{ $services->count() <= 2 ? 'max-w-4xl mx-auto' : 'lg:grid-cols-3' }}">
            @forelse($services as $srv)
            <a href="{{ $srv->detail_url }}" class="group flex flex-col bg-white rounded-3xl border border-slate-200 overflow-hidden shadow-sm hover:shadow-xl hover:-translate-y-1 hover:border-primary-200 transition duration-300">
                @if($srv->hasValidImage())
                <div class="aspect-[16/10] bg-slate-100 overflow-hidden">
                    <img src="{{ $srv->image_url }}" alt="{{ $srv->title }}" loading="lazy" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                </div>
                @else
                <div class="aspect-[16/10] bg-gradient-to-tr from-slate-900 to-primary-900 flex items-center justify-center">
                    <div class="w-20 h-20 rounded-2xl bg-white/10 flex items-center justify-center text-4xl text-sky-400 group-hover:scale-110 transition duration-300">
                        <i class="fa-solid {{ $srv->icon ?? 'fa-award' }}"></i>
                    </div>
                </div>
                @endif

                <div class="flex flex-col flex-1 p-6">
                    <div class="flex items-center gap-2 mb-3">
                        <span class="w-9 h-9 rounded-xl bg-sky-50 text-sky-700 flex items-center justify-center shrink-0">
                            <i class="fa-solid {{ $srv->icon ?? 'fa-award' }}"></i>
                        </span>
                        <span class="text-[10px] font-bold uppercase tracking-wider text-sky-800">Program TeFa V-Kes Polije</span>
                    </div>
                    <h2 class="text-lg sm:text-xl font-extrabold text-slate-900 group-hover:text-primary-700 transition">{{ $srv->title }}</h2>
                    <p class="mt-2 text-xs sm:text-sm text-slate-600 leading-relaxed line-clamp-3">
                        {{ $srv->summary ?: \App\Support\RichText::plain($srv->description, 160) }}
                    </p>

                    <div class="mt-auto pt-5 flex items-center justify-between gap-3 border-t border-slate-100">
                        @if(is_array($srv->benefits) && count($srv->benefits))
                        <span class="text-[11px] font-semibold text-slate-500"><i class="fa-solid fa-list-check text-teal-600 mr-1"></i> {{ count($srv->benefits) }} cakupan pendampingan</span>
                        @else
                        <span></span>
                        @endif
                        <span class="inline-flex items-center gap-1.5 text-xs font-bold text-primary-700">
                            Lihat Detail <i class="fa-solid fa-arrow-right text-[10px] group-hover:translate-x-1 transition"></i>
                        </span>
                    </div>
                </div>
            </a>
            @empty
            <div class="md:col-span-2 lg:col-span-3 text-center py-16 text-slate-400 text-sm">Belum ada layanan pendukung yang tersedia.</div>
            @endforelse
        </div>
    </div>
</section>

@endsection

