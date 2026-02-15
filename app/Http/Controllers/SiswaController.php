<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use App\Models\Kota;
use App\Models\Jurusan;
use Illuminate\Http\Request;
use App\Exports\SiswaExport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class SiswaController extends Controller
{
    public function index()
    {
        $siswas = Siswa::with('kota')->get(); // hanya yg belum di-soft delete
        $kotas = Kota::all();
        $jurusans = Jurusan::all();
        return view('crud', compact('siswas', 'kotas', 'jurusans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nim' => 'required|unique:siswas,nim',
            'nama' => 'required|string|max:255',
            'kota_id' => 'required|exists:kotas,id',
            'jurusan_id' => 'required|exists:jurusans,id',
            'jenis_kelamin' => 'required|in:L,P',
            'tanggal_lahir' => 'required|date',
        ]);

        Siswa::create($request->all());
        return redirect()->route('crud')->with('success', 'Data siswa berhasil ditambahkan.');
    }

    public function update(Request $request, Siswa $siswa)
    {
        $request->validate([
            'nim' => 'required|unique:siswas,nim,' . $siswa->id,
            'nama' => 'required|string|max:255',
            'kota_id' => 'required|exists:kotas,id',
            'jurusan_id' => 'required|exists:jurusans,id',
            'jenis_kelamin' => 'required|in:L,P',
            'tanggal_lahir' => 'required|date',
        ]);

        $siswa->update($request->all());
        return redirect()->route('crud')->with('success', 'Data siswa berhasil diperbarui.');
    }

    public function destroy(Siswa $siswa)
    {
        $siswa->delete(); // soft delete
        return redirect()->route('crud')->with('success', 'Data siswa berhasil dihapus (soft delete).');
    }

    public function trash()
{
    $siswas = Siswa::onlyTrashed()->get();
    return view('trash', compact('siswas'));
}

public function restore($id)
{
    $siswa = Siswa::onlyTrashed()->findOrFail($id);
    $siswa->restore();
    return redirect()->route('siswa.trash')->with('success', 'Data siswa berhasil dipulihkan.');
}

public function forceDelete($id)
{
    $siswa = Siswa::onlyTrashed()->findOrFail($id);
    $siswa->forceDelete();
    return redirect()->route('siswa.trash')->with('success', 'Data siswa berhasil dihapus permanen.');
}

    public function exportExcel()
    {
        return Excel::download(new SiswaExport, 'data-siswa.xlsx');
    }

    public function exportPDF()
    {
        $siswas = Siswa::with('kota')->get();
        $pdf = Pdf::loadView('exports.siswa_pdf', compact('siswas'));
        return $pdf->download('data-siswa.pdf');
    }
}
