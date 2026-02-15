<?php

namespace App\Http\Controllers;

use App\Models\Kota;
use Illuminate\Http\Request;

class KotaController extends Controller
{
    public function index()
    {
        $kotas = Kota::all();
       return view('kota', compact('kotas'));

    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kota' => 'required|string|max:255',
        ]);

        Kota::create($request->all());
        return redirect()->back()->with('success', 'Kota berhasil ditambahkan');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_kota' => 'required|string|max:255',
        ]);

        $kota = Kota::findOrFail($id);
        $kota->update($request->all());

        return redirect()->back()->with('success', 'Kota berhasil diperbarui');
    }

    public function destroy($id)
    {
        Kota::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Kota berhasil dihapus');
    }
}
