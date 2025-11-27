<?php

namespace App\Http\Controllers;

use App\Models\Diskon;
use Illuminate\Http\Request;

class DiskonController extends Controller
{
    public function index()
    {
        $diskon = Diskon::all();
        return view("home.diskon.index", compact("diskon"));
    }

    public function create()
    {
        return view("home.diskon.create");
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode' => 'required',
            'nilai' => 'required|numeric|min:1|max:99',
            'valid_from' => 'required|date',
            'valid_until' => 'nullable|date|after_or_equal:valid_from',
        ]);

        Diskon::create([
            'kode' => $request->kode,
            'nilai' => $request->nilai,
            'valid_from' => $request->valid_from,
            'valid_until' => $request->valid_until,
        ]);

        return redirect()->route('diskon.index')->with('success','Data Berhasil Ditambahkan');
    }

    public function edit(string $id)
    {
        $diskon = Diskon::find($id);
        return view('home.diskon.edit', compact('diskon'));
    }

    public function update(Request $request, string $id)
    {
        $diskon = Diskon::find($id);

        $request->validate([
            'kode' => 'required',
            'nilai' => 'required|numeric|min:1|max:99',
            'valid_from' => 'required|date',
            'valid_until' => 'nullable|date|after_or_equal:valid_from',
        ]);

        $diskon->update([
            'kode' => $request->kode,
            'nilai' => $request->nilai,
            'valid_from' => $request->valid_from,
            'valid_until' => $request->valid_until,
        ]);

        return redirect()->route('diskon.index')->with('success','Data Berhasil Diupdate');
    }

    public function destroy(string $id)
    {
        $diskon = Diskon::find($id);
        $diskon->delete();

        return redirect()->route('diskon.index')->with('success','Data Berhasil Dihapus');
    }
}
