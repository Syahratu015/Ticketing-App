<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TipeTiket;
use App\Models\Tiket;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TipeTiketController extends Controller
{
    public function index()
    {
        $tipeTikets = TipeTiket::orderBy('id', 'desc')->get();

        return view('admin.tipe-tiket.index', compact('tipeTikets'));
    }

    public function create()
    {
        return view('admin.tipe-tiket.create');
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nama' => 'required|string|max:255|unique:tipe_tikets,nama',
        ]);

        TipeTiket::create($validatedData);

        return redirect()
            ->route('admin.tipe-tikets.index')
            ->with('success', 'Tipe tiket berhasil ditambahkan.');
    }

    public function show(string $id)
    {
        $tipeTiket = TipeTiket::findOrFail($id);

        return view('admin.tipe-tiket.show', compact('tipeTiket'));
    }

    public function edit(string $id)
    {
        $tipeTiket = TipeTiket::findOrFail($id);

        return view('admin.tipe-tiket.edit', compact('tipeTiket'));
    }

    public function update(Request $request, string $id)
    {
        $tipeTiket = TipeTiket::findOrFail($id);

        $validatedData = $request->validate([
            'nama' => [
                'required',
                'string',
                'max:255',
                Rule::unique('tipe_tikets', 'nama')->ignore($tipeTiket->id),
            ],
        ]);

        $namaLama = $tipeTiket->nama;

        $tipeTiket->update($validatedData);

        Tiket::where('tipe', $namaLama)
            ->update(['tipe' => $validatedData['nama']]);

        return redirect()
            ->route('admin.tipe-tikets.index')
            ->with('success', 'Tipe tiket berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        $tipeTiket = TipeTiket::findOrFail($id);

        $digunakan = Tiket::where('tipe', $tipeTiket->nama)->exists();

        if ($digunakan) {
            return redirect()
                ->route('admin.tipe-tikets.index')
                ->with('error', 'Tipe tiket tidak dapat dihapus karena masih digunakan.');
        }

        $tipeTiket->delete();

        return redirect()
            ->route('admin.tipe-tikets.index')
            ->with('success', 'Tipe tiket berhasil dihapus.');
    }
}
