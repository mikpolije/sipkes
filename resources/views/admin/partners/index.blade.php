@extends('admin.layout')

@section('title', 'Kelola Mitra')
@section('page_title', 'Kelola Mitra Kami')

@section('content')

<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
    <div>
        <h3 class="text-xl font-bold text-slate-800">Daftar Mitra</h3>
        <p class="text-xs text-slate-500">Logo dan nama mitra yang tampil di bagian "Mitra Kami" pada halaman beranda.</p>
    </div>
    <a href="{{ route('admin.partners.create') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-primary-600 hover:bg-primary-700 text-white font-bold text-xs shadow transition">
        <i class="fa-solid fa-plus"></i> Tambah Mitra
    </a>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
    @forelse($partners as $partner)
    <div class="bg-white rounded-3xl p-5 border border-slate-200 shadow-sm flex flex-col">
        <div class="aspect-[3/2] rounded-2xl bg-white border border-slate-100 flex items-center justify-center p-4 mb-4">
            @if($partner->logo_url)
                <img src="{{ $partner->logo_url }}" alt="Logo {{ $partner->name }}" data-no-preview class="max-w-full max-h-full object-contain">
            @else
                <div class="text-center text-slate-300">
                    <i class="fa-regular fa-image text-3xl"></i>
                    <p class="text-[11px] font-semibold mt-1">Logo tidak ditemukan</p>
                </div>
            @endif
        </div>

        <div class="flex items-start justify-between gap-2 flex-1">
            <h4 class="font-bold text-slate-900 text-sm leading-snug">{{ $partner->name }}</h4>
            <span class="text-[11px] font-bold text-slate-400 shrink-0">#{{ $partner->order }}</span>
        </div>

        <div class="mt-4 pt-4 border-t border-slate-100 flex items-center justify-end gap-3 text-xs">
            <a href="{{ route('admin.partners.edit', $partner) }}" class="tap-target text-primary-600 hover:text-primary-800 font-bold">Edit</a>
            <form action="{{ route('admin.partners.destroy', $partner) }}" method="POST" class="inline" onsubmit="return confirm('Hapus mitra {{ addslashes($partner->name) }}?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="text-red-500 hover:text-red-700 font-bold">Hapus</button>
            </form>
        </div>
    </div>
    @empty
    <div class="col-span-full text-center py-12 text-slate-400 bg-white rounded-3xl border border-slate-200">
        Belum ada data mitra. Bagian "Mitra Kami" di beranda akan disembunyikan sampai ada mitra yang ditambahkan.
    </div>
    @endforelse
</div>

@endsection
