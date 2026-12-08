@extends('admin.layout')

@section('title', 'Pengaturan Akun')
@section('page_title', 'Pengaturan Akun Admin')

@section('content')

<div class="max-w-5xl">
    <div class="mb-6">
        <h3 class="text-xl font-bold text-slate-800">Pengaturan Akun</h3>
        <p class="text-xs text-slate-500">Ubah username dan password akun admin yang sedang Anda gunakan. Perubahan langsung berlaku untuk login berikutnya.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 items-start">

        {{-- ================= Edit Username ================= --}}
        <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-sm">
            <div class="flex items-center gap-3 mb-5">
                <div class="w-10 h-10 rounded-xl bg-primary-50 text-primary-600 flex items-center justify-center shrink-0">
                    <i class="fa-solid fa-user-pen"></i>
                </div>
                <div>
                    <h4 class="text-base font-bold text-slate-800">Edit Username</h4>
                    <p class="text-[11px] text-slate-500">Username dipakai sebagai email untuk login ke panel admin.</p>
                </div>
            </div>

            <div class="mb-5 p-3 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-600">
                Username saat ini: <span class="font-bold text-slate-800">{{ $admin->email }}</span>
            </div>

            @if($errors->username->any())
            <div class="mb-5 p-4 rounded-xl bg-red-50 border border-red-200 text-red-700 text-xs">
                <ul class="list-disc list-inside">
                    @foreach($errors->username->all() as $err)
                    <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <form action="{{ route('admin.account.username') }}" method="POST" class="space-y-5">
                @csrf
                @method('PUT')

                <div>
                    <label for="username" class="block text-xs font-bold text-slate-700 mb-1.5">Username Baru *</label>
                    <div class="relative">
                        <i class="fa-solid fa-at absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-sm"></i>
                        <input type="email" id="username" name="username" required maxlength="255" autocomplete="username"
                            value="{{ old('username') }}"
                            class="w-full text-xs sm:text-sm pl-9 pr-4 py-2.5 rounded-xl border {{ $errors->username->has('username') ? 'border-red-300' : 'border-slate-200' }} focus:outline-none focus:ring-2 focus:ring-primary-500"
                            placeholder="contoh: admin@sipkes.id">
                    </div>
                    <p class="mt-1.5 text-[11px] text-slate-400">Gunakan format email yang valid dan belum dipakai akun lain.</p>
                </div>

                <button type="submit" class="w-full sm:w-auto py-2.5 px-6 rounded-xl bg-primary-600 hover:bg-primary-700 text-white font-bold text-xs sm:text-sm shadow-md shadow-primary-600/30 transition inline-flex items-center justify-center gap-2">
                    <i class="fa-solid fa-floppy-disk"></i> Simpan Username
                </button>
            </form>
        </div>

        {{-- ================= Ubah Password ================= --}}
        <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-sm">
            <div class="flex items-center gap-3 mb-5">
                <div class="w-10 h-10 rounded-xl bg-primary-50 text-primary-600 flex items-center justify-center shrink-0">
                    <i class="fa-solid fa-key"></i>
                </div>
                <div>
                    <h4 class="text-base font-bold text-slate-800">Ubah Password</h4>
                    <p class="text-[11px] text-slate-500">Password disimpan dalam bentuk terenkripsi (hash).</p>
                </div>
            </div>

            @if($errors->password->any())
            <div class="mb-5 p-4 rounded-xl bg-red-50 border border-red-200 text-red-700 text-xs">
                <ul class="list-disc list-inside">
                    @foreach($errors->password->all() as $err)
                    <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <form action="{{ route('admin.account.password') }}" method="POST" class="space-y-5">
                @csrf
                @method('PUT')
                {{-- Bantu password manager mengaitkan password dengan akun --}}
                <input type="text" name="_account" value="{{ $admin->email }}" autocomplete="username" class="hidden" tabindex="-1" aria-hidden="true">

                <div>
                    <label for="password" class="block text-xs font-bold text-slate-700 mb-1.5">Password Baru *</label>
                    <div class="relative">
                        <i class="fa-solid fa-lock absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-sm"></i>
                        <input type="password" id="password" name="password" required minlength="8" autocomplete="new-password"
                            class="w-full text-xs sm:text-sm pl-9 pr-11 py-2.5 rounded-xl border {{ $errors->password->has('password') ? 'border-red-300' : 'border-slate-200' }} focus:outline-none focus:ring-2 focus:ring-primary-500"
                            placeholder="••••••••">
                        <button type="button" data-toggle-password="password" class="absolute right-1 top-1/2 -translate-y-1/2 w-9 h-9 text-slate-400 hover:text-primary-600 flex items-center justify-center" aria-label="Tampilkan password">
                            <i class="fa-solid fa-eye text-sm"></i>
                        </button>
                    </div>
                </div>

                <div>
                    <label for="password_confirmation" class="block text-xs font-bold text-slate-700 mb-1.5">Konfirmasi Password Baru *</label>
                    <div class="relative">
                        <i class="fa-solid fa-lock absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-sm"></i>
                        <input type="password" id="password_confirmation" name="password_confirmation" required minlength="8" autocomplete="new-password"
                            class="w-full text-xs sm:text-sm pl-9 pr-11 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-primary-500"
                            placeholder="••••••••">
                        <button type="button" data-toggle-password="password_confirmation" class="absolute right-1 top-1/2 -translate-y-1/2 w-9 h-9 text-slate-400 hover:text-primary-600 flex items-center justify-center" aria-label="Tampilkan password">
                            <i class="fa-solid fa-eye text-sm"></i>
                        </button>
                    </div>
                    <p id="password-match" class="mt-1.5 text-[11px] hidden"></p>
                </div>

                <ul class="text-[11px] text-slate-500 space-y-1 p-3 rounded-xl bg-slate-50 border border-slate-200">
                    <li class="font-bold text-slate-600">Ketentuan password:</li>
                    <li><i class="fa-solid fa-circle-check text-slate-300 mr-1"></i> Minimal 8 karakter</li>
                    <li><i class="fa-solid fa-circle-check text-slate-300 mr-1"></i> Mengandung huruf besar dan huruf kecil</li>
                    <li><i class="fa-solid fa-circle-check text-slate-300 mr-1"></i> Mengandung minimal satu angka</li>
                </ul>

                <button type="submit" class="w-full sm:w-auto py-2.5 px-6 rounded-xl bg-primary-600 hover:bg-primary-700 text-white font-bold text-xs sm:text-sm shadow-md shadow-primary-600/30 transition inline-flex items-center justify-center gap-2">
                    <i class="fa-solid fa-floppy-disk"></i> Simpan Password
                </button>
            </form>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    (function () {
        // Tombol tampilkan/sembunyikan password
        document.querySelectorAll('[data-toggle-password]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                const input = document.getElementById(btn.dataset.togglePassword);
                const show = input.type === 'password';
                input.type = show ? 'text' : 'password';
                btn.querySelector('i').className = 'fa-solid ' + (show ? 'fa-eye-slash' : 'fa-eye') + ' text-sm';
                btn.setAttribute('aria-label', show ? 'Sembunyikan password' : 'Tampilkan password');
            });
        });

        // Indikator kecocokan konfirmasi password
        const pw = document.getElementById('password');
        const pc = document.getElementById('password_confirmation');
        const msg = document.getElementById('password-match');
        const check = function () {
            if (!pc.value) { msg.classList.add('hidden'); return; }
            const ok = pw.value === pc.value;
            msg.classList.remove('hidden');
            msg.className = 'mt-1.5 text-[11px] ' + (ok ? 'text-green-600' : 'text-red-600');
            msg.textContent = ok ? 'Konfirmasi password cocok.' : 'Konfirmasi password belum cocok.';
        };
        pw.addEventListener('input', check);
        pc.addEventListener('input', check);
    })();
</script>
@endpush
