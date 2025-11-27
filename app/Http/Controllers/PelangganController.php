<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use Illuminate\Http\Request;

class PelangganController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $pelanggan = Pelanggan::all();
        return view("home.pelanggan.index", compact("pelanggan"));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('home.pelanggan.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'namapelanggan' => 'required',
            'email' => 'required',
            'telepon' => 'required',
        ]);

        Pelanggan::create([
            'namapelanggan' => $request->namapelanggan,
            'email' => $request->email,
            'telepon' => $request->telepon,
        ]);

        return redirect()->route('pelanggan.index')->with('success','Data Berhasil Ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(Pelanggan $pelanggan)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $pelanggan = Pelanggan::find($id);
        return view('home.pelanggan.edit', compact('pelanggan'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request,string $id)
    {
        $request->validate([
            'namapelanggan' => 'required',
            'email' => 'required',
            'telepon' => 'required',
        ]);

        $pelanggan = Pelanggan::find($id);
        $pelanggan->update([
            'namapelanggan' => $request->namapelanggan,
            'email' => $request->email,
            'telepon' => $request->telepon,
        ]);

        return redirect()->route('pelanggan.index')->with('success','Data Berhasil Diupdate');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $pelanggan = Pelanggan::find($id);
        $pelanggan->delete();

        return redirect()->route('pelanggan.index')->with('success','Data Berhasil Dihapus');
    }

    public function showRegister()
    {
        return view('pelanggan.register');
    }

    public function storeRegister(Request $request)
    {
        $validated = $request->validate([
            'namapelanggan' => 'required|string|max:255',
            'email' => 'required|email|unique:pelanggans,email',
            'telepon' => 'required|numeric',
        ]);

        Pelanggan::create($validated);

        return redirect()->route('pelanggan.register')->with('success', 'Pendaftaran pelanggan berhasil!');
    }

}
