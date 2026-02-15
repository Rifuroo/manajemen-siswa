@extends('layout.main')

@section('content')
    <div class="container mx-auto px-4">
        <h1 class="text-2xl font-semibold mb-4">Data jurusan</h1>

        {{-- Tombol Tambah --}}
        <div class="mb-4">
            <button class="bg-blue-500 hover:bg-blue-600 text-white font-semibold py-2 px-4 rounded"
                onclick="document.getElementById('createModal').classList.remove('hidden')">
                <i class="bi bi-plus-circle-fill mr-2"></i> Tambah Jurusan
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
            <table id="jurusanTable" class="min-w-full bg-white border border-gray-300 text-sm">
                <thead>
                    <tr class="bg-gray-100 text-left text-gray-700 uppercase text-xs">
                        <th class="px-4 py-3 border">#</th>
                        <th class="px-4 py-3 border">Nama Jurusan</th>
                        <th class="px-4 py-3 border">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($jurusans as $index => $jurusan)
                        <tr class="border-t hover:bg-gray-50">
                            <td class="px-4 py-2 border">{{ $index + 1 }}</td>
                            <td class="px-4 py-2 border">{{ $jurusan->nama_jurusan }}</td>
                            <td class="px-4 py-2 border space-x-2">
                                <button
                                    onclick="document.getElementById('editModal{{ $jurusan->id }}').classList.remove('hidden')"
                                    class="bg-yellow-500 text-white px-3 py-1 rounded hover:bg-yellow-600">
                                    Edit
                                </button>
                                <button
                                    onclick="document.getElementById('deleteModal{{ $jurusan->id }}').classList.remove('hidden')"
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
                <h2 class="text-xl font-bold mb-4">Tambah Jurusan</h2>
                <form action="{{ route('jurusan.store') }}" method="POST">
                    @csrf
                    <div class="mb-4">
                        <label for="nama_jurusan" class="block font-semibold">Nama Jurusan</label>
                        <input type="text" name="nama_jurusan" id="nama_jurusan" class="w-full border px-3 py-2 rounded"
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
    @foreach ($jurusans as $jurusan)
        {{-- Modal Edit --}}
        <div id="editModal{{ $jurusan->id }}" class="fixed z-10 inset-0 overflow-y-auto hidden">
            <div class="flex items-center justify-center min-h-screen">
                <div class="bg-white rounded shadow-lg p-6 w-full max-w-md">
                    <h2 class="text-xl font-bold mb-4">Edit Jurusan</h2>
                    <form action="{{ route('jurusan.update', $jurusan->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="mb-4">
                            <label for="nama_jurusan{{ $jurusan->id }}" class="block font-semibold">Nama Jurusan</label>
                            <input type="text" name="nama_jurusan" id="nama_jurusan{{ $jurusan->id }}"
                                class="w-full border px-3 py-2 rounded" value="{{ $jurusan->nama_jurusan }}" required>
                        </div>
                        <div class="flex justify-end">
                            <button type="submit" class="btn btn-success text-white me-2">
                                <i class="bi bi-save"></i> Simpan</button>
                            <button type="button"
                                onclick="document.getElementById('editModal{{ $jurusan->id }}').classList.add('hidden')"
                                class="btn btn-danger text-white">
                                <i class="bi bi-x-circle"></i> Batal</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- Modal Delete --}}
        <div id="deleteModal{{ $jurusan->id }}" class="fixed z-10 inset-0 overflow-y-auto hidden">
            <div class="flex items-center justify-center min-h-screen">
                <div class="bg-white rounded shadow-lg p-6 w-full max-w-md">
                    <h2 class="text-xl font-bold mb-4 text-red-600">Hapus Jurusan</h2>
                    <p>Yakin ingin menghapus <strong>{{ $jurusan->nama_jurusan }}</strong>?</p>
                    <form action="{{ route('jurusan.destroy', $jurusan->id) }}" method="POST" class="mt-4">
                        @csrf
                        @method('DELETE')
                        <div class="flex justify-end space-x-2">
                            <button type="submit" class="btn btn-danger text-white me-2">
                                <i class="bi bi-trash"></i> Hapus
                            </button>
                            <button type="button"
                                onclick="document.getElementById('deleteModal{{ $jurusan->id }}').classList.add('hidden')"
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
            $('#jurusanTable').DataTable({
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
