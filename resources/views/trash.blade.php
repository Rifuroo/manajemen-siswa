@extends('layout.main')

@section('content')
    <div class="container mx-auto px-4">
        <h1 class="text-2xl font-semibold mb-4">Recycle Bin - Data Siswa Terhapus</h1>

        @if (session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        <table class="min-w-full bg-white border">
            <thead class="bg-gray-200">
                <tr>
                    <th class="px-4 py-2 border">NIS</th>
                    <th class="px-4 py-2 border">Nama</th>
                    <th class="px-4 py-2 border">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($siswas as $siswa)
                    <tr>
                        <td class="px-4 py-2 border">{{ $siswa->nim }}</td>
                        <td class="px-4 py-2 border">{{ $siswa->nama }}</td>
                        <td class="px-4 py-2 border flex gap-2">
                            <form action="{{ route('siswa.restore', $siswa->id) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <button class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded text-sm">
                                    <i class="bi bi-arrow-counterclockwise mr-1"></i> Restore
                                </button>
                            </form>

                            <button
                                onclick="document.getElementById('confirmDelete{{ $siswa->id }}').classList.remove('hidden')"
                                class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded text-sm">
                                <i class="bi bi-x-octagon mr-1"></i> Hapus Permanen
                            </button>
                        </td>
                    </tr>

                    {{-- Modal Konfirmasi Hapus Permanen --}}
                    <div id="confirmDelete{{ $siswa->id }}" class="fixed z-10 inset-0 overflow-y-auto hidden">
                        <div class="flex items-center justify-center min-h-screen">
                            <div class="bg-white rounded shadow-lg p-6 w-full max-w-md">
                                <h2 class="text-lg font-semibold mb-4">Konfirmasi Hapus Permanen</h2>
                                <p class="mb-4">Yakin ingin menghapus <strong>{{ $siswa->nama }}</strong> secara
                                    permanen? Data tidak bisa dikembalikan.</p>
                                <div class="flex justify-end gap-2">
                                    <form action="{{ route('siswa.forceDelete', $siswa->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <div class="flex justify-end">
                                            <button type="submit" class="btn btn-danger text-white me-2">
                                                <i class="bi bi-trash"></i> Ya, Hapus
                                            </button>
                                    </form>
                                    <button
                                        onclick="document.getElementById('confirmDelete{{ $siswa->id }}').classList.add('hidden')"
                                        class="btn btn-success text-white">
                                        <i class="bi bi-x-circle"></i> Batal
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
    </div>
    @endforeach
    </tbody>
    </table>
    </div>
@endsection
