<?php

namespace App\Http\Controllers;

use App\Models\Makanan;
use Illuminate\Http\Request;

class MakananController extends Controller
{
    public function index()
    {
        $data = Makanan::all();
        return view('makanan.index', compact('data'));
    }

    public function create()
    {
        return view('makanan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_makanan' => 'required',
            'harga' => 'required|numeric',
            'stok' => 'required|numeric',
            'deskripsi' => 'nullable'
        ]);

        Makanan::create($request->only([
            'nama_makanan',
            'harga',
            'stok',
            'deskripsi'
        ]));

        return redirect('/makanan')->with('success', 'Data berhasil ditambah');
    }

    public function edit($id)
    {
        $data = Makanan::findOrFail($id);
        return view('makanan.edit', compact('data'));
    }

    public function update(Request $request, $id)
    {
        $data = Makanan::findOrFail($id);

        $request->validate([
            'nama_makanan' => 'required',
            'harga' => 'required|numeric',
            'stok' => 'required|numeric',
            'deskripsi' => 'nullable'
        ]);

        $data->update($request->only([
            'nama_makanan',
            'harga',
            'stok',
            'deskripsi'
        ]));

        return redirect('/makanan')->with('success', 'Data berhasil diupdate');
    }

    public function destroy($id)
    {
        $data = Makanan::findOrFail($id);
        $data->delete();

        return redirect('/makanan')->with('success', 'Data berhasil dihapus');
    }
}