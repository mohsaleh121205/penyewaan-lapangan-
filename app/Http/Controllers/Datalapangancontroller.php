<?php

namespace App\Http\Controllers;

use App\Models\Datalapangan;
use Illuminate\Http\Request;
use App\Models\DataPenyewa;

class Datalapangancontroller extends Controller
{
    // Menampilkan semua data
    public function index()
    {
        $data = Datalapangan::all();
        return view('datalapangan.index', compact('data'));
    }

    // Menampilkan form tambah
    public function create()
    {
        return view('datalapangan.create');
    }

    // Menyimpan data
    public function store(Request $request)
    {
        $request->validate([
            'nama_lapangan' => 'required',
            'harga_lapangan' => 'required|numeric',
        ]);

        Datalapangan::create([
            'nama_lapangan' => $request->nama_lapangan,
            'harga_lapangan' => $request->harga_lapangan,
        ]);

        return redirect()->route('datalapangan.index')->with('success', 'Data berhasil ditambahkan');
    }

    // Menampilkan form edit
    public function edit($id)
    {
        $data = Datalapangan::findOrFail($id);
        return view('datalapangan.edit', compact('data'));
    }

    // Update data
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_lapangan' => 'required',
            'harga_lapangan' => 'required|numeric',
        ]);

        $data = Datalapangan::findOrFail($id);
        $data->update([
            'nama_lapangan' => $request->nama_lapangan,
            'harga_lapangan' => $request->harga_lapangan,
        ]);

        return redirect()->route('datalapangan.index')->with('success', 'Data berhasil diupdate');
    }

    // Hapus data
    public function destroy($id)
    {
        $data = Datalapangan::findOrFail($id);
        $data->delete();

        return redirect()->route('datalapangan.index')->with('success', 'Data berhasil dihapus');
    }
}
