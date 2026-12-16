<?php

namespace App\Http\Controllers;

use App\Models\Tanaman;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TanamanController extends Controller
{
    private function rules(bool $gambarWajib): array
    {
        return [
            'gambar'           => [$gambarWajib ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'nama_tanaman'     => ['required', 'string', 'max:100'],
            'jenis'            => ['required', 'string', 'max:100'],
            'umur'             => ['required', 'integer', 'min:0', 'max:1200'],
            'lokasi_penanaman' => ['required', 'string', 'max:150'],
            'jenis_perawatan'  => ['required', 'string', 'max:150'],
        ];
    }

    private function messages(): array
    {
        return [
            'gambar.required'           => 'Gambar tanaman wajib diunggah.',
            'gambar.image'              => 'File harus berupa gambar.',
            'gambar.mimes'              => 'Format gambar harus jpg, jpeg, png, atau webp.',
            'gambar.max'                => 'Ukuran gambar maksimal 2 MB.',
            'nama_tanaman.required'     => 'Nama tanaman wajib diisi.',
            'jenis.required'            => 'Jenis tanaman wajib diisi.',
            'umur.required'             => 'Umur tanaman wajib diisi.',
            'umur.integer'              => 'Umur harus berupa angka (bulan).',
            'umur.min'                  => 'Umur tidak boleh negatif.',
            'lokasi_penanaman.required' => 'Lokasi penanaman wajib diisi.',
            'jenis_perawatan.required'  => 'Jenis perawatan wajib diisi.',
        ];
    }

    public function index()
    {
        $tanaman = Tanaman::orderBy('id')->get();

        return view('tanaman.index', compact('tanaman'));
    }

    public function create()
    {
        return view('tanaman.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules(true), $this->messages());
        $data['gambar'] = $request->file('gambar')->store('tanaman', 'public');

        Tanaman::create($data);

        return redirect()->route('tanaman.index')->with('success', 'Data tanaman berhasil ditambahkan.');
    }

    public function edit(Tanaman $tanaman)
    {
        return view('tanaman.edit', compact('tanaman'));
    }

    public function update(Request $request, Tanaman $tanaman)
    {
        $data = $request->validate($this->rules(false), $this->messages());

        if ($request->hasFile('gambar')) {
            if ($tanaman->gambar) {
                Storage::disk('public')->delete($tanaman->gambar);
            }
            $data['gambar'] = $request->file('gambar')->store('tanaman', 'public');
        } else {
            unset($data['gambar']);
        }

        $tanaman->update($data);

        return redirect()->route('tanaman.index')->with('success', 'Data tanaman berhasil diperbarui.');
    }

    public function destroy(Tanaman $tanaman)
    {
        if ($tanaman->gambar) {
            Storage::disk('public')->delete($tanaman->gambar);
        }
        $tanaman->delete();

        return redirect()->route('tanaman.index')->with('success', 'Data tanaman berhasil dihapus.');
    }

    public function exportPdf()
    {
        $tanaman = Tanaman::orderBy('id')->get();

        return Pdf::loadView('tanaman.pdf', compact('tanaman'))
            ->setPaper('a4', 'landscape')
            ->download('laporan-data-tanaman-kebun.pdf');
    }
}
