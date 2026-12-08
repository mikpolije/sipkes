{{-- Form bersama Tambah/Edit Mitra. $partner = null saat tambah. --}}
@php $p = $partner ?? null; @endphp

@if($errors->any())
<div class="p-4 rounded-xl bg-red-50 border border-red-200 text-red-700 text-xs">
    <ul class="list-disc list-inside">
        @foreach($errors->all() as $err)
        <li>{{ $err }}</li>
        @endforeach
    </ul>
</div>
@endif

<div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
    <div class="sm:col-span-2">
        <label for="partner-name" class="block text-xs font-bold text-slate-700 mb-1">Nama Mitra *</label>
        <input type="text" id="partner-name" name="name" required maxlength="255" value="{{ old('name', $p?->name) }}" class="w-full text-xs sm:text-sm px-4 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-primary-500" placeholder="Contoh: Dinas Kesehatan Kabupaten Jember">
    </div>
    <div>
        <label for="partner-order" class="block text-xs font-bold text-slate-700 mb-1">Urutan Tampil</label>
        <input type="number" id="partner-order" name="order" min="0" value="{{ old('order', $p?->order ?? 0) }}" class="w-full text-xs sm:text-sm px-4 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-primary-500">
    </div>
</div>

<x-admin.image-input name="logo" label="Logo Mitra" :url="$p?->logo_url" :required="! $p" fit="object-contain" ratio="aspect-[3/2]"
    hint="Disarankan PNG/WEBP berlatar transparan, lebar minimal 300 px. Logo ditampilkan utuh tanpa dipotong" />
