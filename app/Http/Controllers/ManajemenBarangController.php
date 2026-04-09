<?php

namespace App\Http\Controllers;

use App\Models\DaftarBarang;
use Illuminate\Http\Request;

class ManajemenBarangController extends Controller
{
    public function index()
    {
        $barang = DaftarBarang::orderBy('id_barang')->get();
        return view('manajemen-barang.index', compact('barang'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_barang'   => 'required|string|max:50',
            'nama_barang' => 'required|string|max:255',
        ], [
            'id_barang.required'   => 'ID Barang wajib diisi.',
            'nama_barang.required' => 'Nama Barang wajib diisi.',
        ]);

        $existing = DaftarBarang::where('id_barang', $request->id_barang)->first();
        if ($existing) {
            return back()
                ->withInput()
                ->withErrors(['id_barang' => 'ID Barang ini sudah digunakan oleh "' . $existing->nama_barang . '".']);
        }

        DaftarBarang::create($request->only('id_barang', 'nama_barang'));

        return redirect()->route('manajemen-barang')->with('success', 'Barang berhasil ditambahkan.');
    }

    public function update(Request $request, DaftarBarang $daftarBarang)
    {
        $request->validate([
            'id_barang'   => 'required|string|max:50',
            'nama_barang' => 'required|string|max:255',
        ], [
            'id_barang.required'   => 'ID Barang wajib diisi.',
            'nama_barang.required' => 'Nama Barang wajib diisi.',
        ]);

        $existing = DaftarBarang::where('id_barang', $request->id_barang)
                                ->where('id', '!=', $daftarBarang->id)
                                ->first();
        if ($existing) {
            return back()
                ->withInput()
                ->withErrors(['id_barang_edit' => 'ID Barang ini sudah digunakan oleh "' . $existing->nama_barang . '".']);
        }

        $daftarBarang->update($request->only('id_barang', 'nama_barang'));

        return redirect()->route('manajemen-barang')->with('success', 'Barang berhasil diperbarui.');
    }

    public function destroy(DaftarBarang $daftarBarang)
    {
        $daftarBarang->delete();
        return redirect()->route('manajemen-barang')->with('success', 'Barang berhasil dihapus.');
    }
}
