<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Siswa;
use App\Models\Jurusan;
use Illuminate\Http\JsonResponse;

class SiswaController extends Controller
{
    public function index(): JsonResponse
    {
        $data = Siswa::with('kota', 'jurusan')->get();  // Eager-load relasi kota
        return response()->json($data);
    }
}
