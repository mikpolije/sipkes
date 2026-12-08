@extends('admin.layout')

@section('title', 'Tambah Mitra')
@section('page_title', 'Tambah Mitra Baru')

@section('content')

<div class="max-w-2xl bg-white rounded-3xl p-8 border border-slate-200 shadow-sm">
    <div class="mb-6">
        <h3 class="text-xl font-bold text-slate-800">Formulir Tambah Mitra</h3>
        <p class="text-xs text-slate-500">Mitra akan tampil di bagian "Mitra Kami" pada halaman beranda.</p>
    </div>

    <form action="{{ route('admin.partners.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf

        @include('admin.partners._form', ['partner' => null])

        <div class="pt-4 border-t border-slate-100 flex items-center justify-between">
            <a href="{{ route('admin.partners.index') }}" class="tap-target text-xs font-bold text-slate-500 hover:underline">Batal</a>
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-primary-600 hover:bg-primary-700 text-white font-bold text-xs shadow transition">
                Simpan Mitra
            </button>
        </div>
    </form>
</div>

@endsection
