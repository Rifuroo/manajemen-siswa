@extends('layout.main')

@section('content')
    <div class="container mx-auto px-4">
        <h1 class="text-2xl font-semibold mb-4">Data Kota</h1>

        {{-- Tombol Tambah --}}
        <div class="mb-4">
            <button class="bg-blue-500 hover:bg-blue-600 text-white font-semibold py-2 px-4 rounded"
                onclick="document.getElementById('createModal').classList.remove('hidden')">
                <i class="bi bi-plus-circle-fill mr-2"></i> Tambah Kota
            </button>
        </div>

        {{-- Flash Message --}}
        @if (session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        {{-- Table Kota --}}
        <div class="overflow-x-auto mt-6">
            <table id="kotaTable" class="min-w-full bg-white border border-gray-300 text-sm">
                <thead>
                    <tr class="bg-gray-100 text-left text-gray-700 uppercase text-xs">
                        <th class="px-4 py-3 border">#</th>
                        <th class="px-4 py-3 border">Nama Kota</th>
                        <th class="px-4 py-3 border">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($kotas as $index => $kota)
                        <tr class="border-t hover:bg-gray-50">
                            <td class="px-4 py-2 border">{{ $index + 1 }}</td>
                            <td class="px-4 py-2 border">{{ $kota->nama_kota }}</td>
                            <td class="px-4 py-2 border space-x-2">
                                <button
                                    onclick="document.getElementById('editModal{{ $kota->id }}').classList.remove('hidden')"
                                    class="bg-yellow-500 text-white px-3 py-1 rounded hover:bg-yellow-600">
                                    Edit
                                </button>
                                <button
                                    onclick="document.getElementById('deleteModal{{ $kota->id }}').classList.remove('hidden')"
                                    class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600">
                                    Hapus
                                </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- Modal Tambah Kota --}}
    <div id="createModal" class="fixed z-10 inset-0 overflow-y-auto hidden">
        <div class="flex items-center justify-center min-h-screen">
            <div class="bg-white rounded shadow-lg p-6 w-full max-w-md">
                <h2 class="text-xl font-bold mb-4">Tambah Kota</h2>
                <form action="{{ route('kota.store') }}" method="POST">
                    @csrf
                    <div class="mb-4">
                        <label for="nama_kota" class="block font-semibold">Nama Kota</label>
                        <input type="text" name="nama_kota" id="nama_kota" class="w-full border px-3 py-2 rounded"
                            required>
                    </div>
                    <div class="flex justify-end space-x-2">
                        <button type="submit" class="btn btn-success text-white me-2">
                            <i class="bi bi-save"></i> Simpan
                        </button>
                        <button type="button"
                            onclick="document.getElementById('createModal').classList.add('hidden')"class="btn btn-danger text-white">
                            <i class="bi bi-x-circle"></i> Batal
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Modal Edit & Delete Kota --}}
    @foreach ($kotas as $kota)
        {{-- Modal Edit --}}
        <div id="editModal{{ $kota->id }}" class="fixed z-10 inset-0 overflow-y-auto hidden">
            <div class="flex items-center justify-center min-h-screen">
                <div class="bg-white rounded shadow-lg p-6 w-full max-w-md">
                    <h2 class="text-xl font-bold mb-4">Edit Kota</h2>
                    <form action="{{ route('kota.update', $kota->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="mb-4">
                            <label for="nama_kota{{ $kota->id }}" class="block font-semibold">Nama Kota</label>
                            <input type="text" name="nama_kota" id="nama_kota{{ $kota->id }}"
                                class="w-full border px-3 py-2 rounded" value="{{ $kota->nama_kota }}" required>
                        </div>
                        <div class="flex justify-end">
                            <button type="submit" class="btn btn-success text-white me-2">
                                <i class="bi bi-save"></i> Simpan</button>
                            <button type="button"
                                onclick="document.getElementById('editModal{{ $kota->id }}').classList.add('hidden')"
                                class="btn btn-danger text-white">
                                <i class="bi bi-x-circle"></i> Batal</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- Modal Delete --}}
        <div id="deleteModal{{ $kota->id }}" class="fixed z-10 inset-0 overflow-y-auto hidden">
            <div class="flex items-center justify-center min-h-screen">
                <div class="bg-white rounded shadow-lg p-6 w-full max-w-md">
                    <h2 class="text-xl font-bold mb-4 text-red-600">Hapus Kota</h2>
                    <p>Yakin ingin menghapus <strong>{{ $kota->nama_kota }}</strong>?</p>
                    <form action="{{ route('kota.destroy', $kota->id) }}" method="POST" class="mt-4">
                        @csrf
                        @method('DELETE')
                        <div class="flex justify-end space-x-2">
                            <button type="submit" class="btn btn-danger text-white me-2">
                                <i class="bi bi-trash"></i> Hapus
                            </button>
                            <button type="button"
                                onclick="document.getElementById('deleteModal{{ $kota->id }}').classList.add('hidden')"
                                class="btn btn-success text-white">
                                <i class="bi bi-x-circle"></i> Batal
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endforeach
@endsection

{{-- DataTables --}}
@push('styles')
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
@endpush

@push('scripts')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#kotaTable').DataTable({
                language: {
                    search: "Cari:",
                    lengthMenu: "Tampilkan _MENU_ entri",
                    info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ entri",
                    paginate: {
                        previous: "Sebelumnya",
                        next: "Berikutnya"
                    }
                }
            });
        });
    </script>
@endpush
