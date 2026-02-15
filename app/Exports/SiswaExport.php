<?php

namespace App\Exports;

use App\Models\Siswa;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class SiswaExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        // Ambil data siswa beserta relasi kota
        return Siswa::with('kota')->get()->map(function ($siswa) {
            return [
                'nim' => $siswa->nim,
                'nama' => $siswa->nama,
                'kota' => $siswa->kota->nama_kota ?? '-', // ambil dari relasi
                'jenis_kelamin' => $siswa->jenis_kelamin,
                'tanggal_lahir' => $siswa->tanggal_lahir,
            ];
        });
    }

    public function headings(): array
    {
        return [
            'NIM',
            'Nama',
            'Kota',
            'Jenis Kelamin',
            'Tanggal Lahir',
        ];
    }
}
