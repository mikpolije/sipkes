<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Partner;
use App\Support\ImageUpload;
use Illuminate\Http\Request;

class PartnerController extends Controller
{
    public function index()
    {
        $partners = Partner::orderBy('order')->orderBy('name')->get();
        return view('admin.partners.index', compact('partners'));
    }

    public function create()
    {
        return view('admin.partners.create');
    }

    public function store(Request $request)
    {
        $validated = $this->validatePartner($request, true);

        Partner::create([
            'name' => $validated['name'],
            'logo' => ImageUpload::replace($request, null, 'partners', 'logo'),
            'order' => $validated['order'] ?? 0,
        ]);

        return redirect()->route('admin.partners.index')->with('success', 'Mitra berhasil ditambahkan!');
    }

    public function edit(Partner $partner)
    {
        return view('admin.partners.edit', compact('partner'));
    }

    public function update(Request $request, Partner $partner)
    {
        $validated = $this->validatePartner($request, false);

        // Logo wajib ada: tolak penghapusan logo tanpa menggantinya
        if ($request->boolean('remove_logo') && ! $request->hasFile('logo')) {
            return back()->withInput()->withErrors(['logo' => 'Logo mitra wajib ada. Unggah logo pengganti bila ingin menghapus logo saat ini.']);
        }

        $partner->update([
            'name' => $validated['name'],
            'logo' => ImageUpload::replace($request, $partner->logo, 'partners', 'logo'),
            'order' => $validated['order'] ?? 0,
        ]);

        return redirect()->route('admin.partners.index')->with('success', 'Data mitra berhasil diperbarui!');
    }

    public function destroy(Partner $partner)
    {
        ImageUpload::delete($partner->logo);
        $partner->delete();

        return redirect()->route('admin.partners.index')->with('success', 'Mitra berhasil dihapus!');
    }

    private function validatePartner(Request $request, bool $logoRequired): array
    {
        $logoRule = $logoRequired
            ? str_replace('nullable', 'required', ImageUpload::RULE)
            : ImageUpload::RULE;

        return $request->validate([
            'name' => 'required|string|max:255',
            'logo' => $logoRule,
            'order' => 'nullable|integer|min:0',
        ], array_merge(ImageUpload::messages('logo', 'Logo mitra'), [
            'name.required' => 'Nama mitra wajib diisi.',
            'name.max' => 'Nama mitra maksimal 255 karakter.',
            'logo.required' => 'Logo mitra wajib diunggah.',
            'order.integer' => 'Urutan harus berupa angka.',
            'order.min' => 'Urutan tidak boleh negatif.',
        ]));
    }
}
