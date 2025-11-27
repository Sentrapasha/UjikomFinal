<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    public function index()
    {
        $barang = Barang::all();
        return view('home.barang.index', compact('barang'));
    }

    public function create()
    {
        return view('home.barang.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'namabarang' => 'required',
            'harga' => 'required',
            'satuan' => 'required',
            'stok' => 'required',
        ]);

        $photo = null;

        if ($request->hasFile('photo')) {
            $photo = time().'_'.$request->photo->getClientOriginalName();
            $request->photo->move(public_path('image'), $photo);
        }

        Barang::create([
            'photo' => $photo,
            'namabarang' => $request->namabarang,
            'harga' => $request->harga,
            'satuan' => $request->satuan,
            'stok' => $request->stok,
        ]);

        return redirect()->route('barang.index')->with('success', 'Data berhasil ditambahkan');
    }

    public function edit($id)
    {
        $barang = Barang::findOrFail($id);
        return view('home.barang.edit', compact('barang'));
    }

    public function update(Request $request, $id)
    {
        $barang = Barang::findOrFail($id);

        $request->validate([
            'namabarang' => 'required',
            'harga' => 'required',
            'satuan' => 'required',
            'stok' => 'required',
        ]);

        if ($request->hasFile('photo')) {
            if (!empty($barang->photo) && file_exists(public_path('image/'.$barang->photo))) {
                unlink(public_path('image/'.$barang->photo));
            }

            $photo = time().'_'.$request->photo->getClientOriginalName();
            $request->photo->move(public_path('image'), $photo);
            $barang->photo = $photo;
        }

        $barang->update([
            'namabarang' => $request->namabarang,
            'harga' => $request->harga,
            'satuan' => $request->satuan,
            'stok' => $request->stok,
        ]);

        return redirect()->route('barang.index')->with('success', 'Data berhasil diupdate');
    }

    public function destroy($id)
    {
        $barang = Barang::findOrFail($id);

        if (!empty($barang->photo) && file_exists(public_path('image/'.$barang->photo))) {
            unlink(public_path('image/'.$barang->photo));
        }

        $barang->delete();

        return redirect()->route('barang.index')->with('success', 'Data berhasil dihapus');
    }
}
