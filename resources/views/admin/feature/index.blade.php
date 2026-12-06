@extends('admin.layout')

@section('title', 'Kelola Fitur & Modul')
@section('page_title', 'Kelola Fitur & Modul SIP-Kes')

@section('content')

<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
    <div>
        <h3 class="text-xl font-bold text-slate-800">Daftar Modul SIP-Kes</h3>
        <p class="text-xs text-slate-500">Kelola semua fitur yang ditampilkan pada halaman portal publik.</p>
    </div>
    <a href="{{ route('admin.features.create') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-primary-600 hover:bg-primary-700 text-white font-bold text-xs shadow transition">
        <i class="fa-solid fa-plus"></i> Tambah Fitur Baru
    </a>
</div>

@php $isFiltered = $search !== '' || $category !== '' || $featured !== ''; @endphp

<!-- Pencarian & Filter -->
<form method="GET" action="{{ route('admin.features.index') }}" class="bg-white rounded-3xl border border-slate-200 shadow-sm p-4 mb-4">
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3">
        <div class="relative sm:col-span-2 lg:col-span-5">
            <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
            <input type="search" name="q" value="{{ $search }}" placeholder="Cari nama modul atau kata kunci..."
                   class="w-full text-xs sm:text-sm pl-9 pr-4 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-primary-500">
        </div>
        <select name="category" onchange="this.form.submit()" aria-label="Filter kategori"
                class="lg:col-span-3 w-full text-xs sm:text-sm px-3 py-2.5 rounded-xl border border-slate-200 bg-white focus:outline-none focus:ring-2 focus:ring-primary-500">
            <option value="">Semua Kategori</option>
            @foreach($categories as $cat)
            <option value="{{ $cat }}" @selected($category === $cat)>{{ $cat }}</option>
            @endforeach
        </select>
        <select name="featured" onchange="this.form.submit()" aria-label="Filter unggulan"
                class="lg:col-span-2 w-full text-xs sm:text-sm px-3 py-2.5 rounded-xl border border-slate-200 bg-white focus:outline-none focus:ring-2 focus:ring-primary-500">
            <option value="">Semua Status</option>
            <option value="1" @selected($featured === '1')>Unggulan (Home)</option>
            <option value="0" @selected($featured === '0')>Bukan Unggulan</option>
        </select>
        <div class="sm:col-span-2 lg:col-span-2 flex gap-2">
            <button type="submit" class="flex-1 inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-900 text-white font-bold text-xs transition">
                <i class="fa-solid fa-filter"></i> Terapkan
            </button>
            @if($isFiltered)
            <a href="{{ route('admin.features.index') }}" title="Reset filter" class="inline-flex items-center justify-center px-3 py-2.5 rounded-xl border border-slate-200 text-slate-500 hover:text-slate-800 hover:bg-slate-50 text-xs font-bold transition">
                <i class="fa-solid fa-rotate-left"></i>
            </a>
            @endif
        </div>
    </div>
    <p class="mt-3 text-[11px] text-slate-500">
        @if($features->total())
            Menampilkan {{ $features->firstItem() }}–{{ $features->lastItem() }} dari {{ $features->total() }} modul{{ $isFiltered ? ' sesuai filter' : '' }}.
        @else
            Tidak ada modul{{ $isFiltered ? ' yang sesuai filter' : '' }}.
        @endif
    </p>
</form>

<div class="bg-white rounded-3xl border border-slate-200 overflow-hidden shadow-sm">
    <div class="overflow-x-auto">
        <table class="table-cards w-full text-left border-collapse text-xs">
            <thead>
                <tr class="bg-slate-50 border-b border-slate-200 text-slate-500 font-bold uppercase tracking-wider">
                    <th class="p-4 w-12 text-center">Urutan</th>
                    <th class="p-4">Nama Fitur</th>
                    <th class="p-4">Kategori</th>
                    <th class="p-4 hidden lg:table-cell">Deskripsi</th>
                    <th class="p-4 text-center">Unggulan (Home)</th>
                    <th class="p-4 text-center w-28">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($features as $feat)
                <tr class="hover:bg-slate-50 transition">
                    <td class="p-4 text-center font-bold text-slate-500 tc-hide-sm">{{ $feat->order }}</td>
                    <td class="p-4">
                        <div class="flex items-center gap-2.5">
                            <div class="w-8 h-8 rounded-lg bg-primary-50 text-primary-600 flex items-center justify-center shrink-0">
                                <i class="fa-solid {{ $feat->icon ?? 'fa-circle-check' }}"></i>
                            </div>
                            <span class="font-bold text-slate-800">{{ $feat->name }}</span>
                        </div>
                    </td>
                    <td class="p-4" data-label="Kategori">
                        <span class="inline-block whitespace-nowrap px-2.5 py-1 rounded-full text-[10px] font-bold uppercase bg-slate-100 text-slate-600">
                            {{ $feat->category ?? '-' }}
                        </span>
                    </td>
                    <td class="p-4 text-slate-600 max-w-xs tc-hide-sm hidden lg:table-cell">{{ \App\Support\RichText::plain($feat->description, 75) }}</td>
                    <td class="p-4 text-center" data-label="Unggulan (Home)">
                        @if($feat->is_featured)
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-green-100 text-green-700">Ya</span>
                        @else
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-500">Tidak</span>
                        @endif
                    </td>
                    <td class="p-4 text-center space-x-2 whitespace-nowrap tc-actions">
                        <a href="{{ $feat->detail_url }}" target="_blank" class="text-slate-500 hover:text-slate-800 font-bold">Lihat</a>
                        <a href="{{ route('admin.features.edit', $feat) }}" class="tap-target text-primary-600 hover:text-primary-800 font-bold">Edit</a>
                        <form action="{{ route('admin.features.destroy', $feat) }}" method="POST" class="inline" onsubmit="return confirm('Hapus fitur ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-500 hover:text-red-700 font-bold">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="p-8 text-center text-slate-400">
                        @if($isFiltered)
                            Tidak ada modul yang cocok. <a href="{{ route('admin.features.index') }}" class="tap-target text-primary-600 font-bold hover:underline">Reset filter</a>
                        @else
                            Belum ada fitur.
                        @endif
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    @if($features->hasPages())
    <div class="p-4 border-t border-slate-100">
        {{ $features->links() }}
    </div>
    @endif
</div>

@endsection

