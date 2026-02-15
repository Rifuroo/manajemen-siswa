@extends('layout.main')

@section('content')
    <div class="container mx-auto px-4">
        <h1 class="text-2xl font-semibold mb-4">Data Siswa</h1>

        <div class="flex flex-wrap items-center gap-3 mb-4">
            <button class="bg-blue-500 hover:bg-blue-600 text-white font-semibold py-2 px-4 rounded"
                onclick="toggleModal('createModal')">
                <i class="bi bi-plus-circle-fill mr-2"></i> Tambah Siswa
            </button>

            <a href="{{ route('siswa.export.excel') }}"
                class="bg-green-600 hover:bg-green-700 text-white font-semibold py-2 px-4 rounded">
                <i class="bi bi-file-earmark-excel-fill mr-2"></i> Ekspor Excel
            </a>

            <a href="{{ route('siswa.export.pdf') }}"
                class="bg-red-600 hover:bg-red-700 text-white font-semibold py-2 px-4 rounded">
                <i class="bi bi-file-earmark-pdf-fill mr-2"></i> Ekspor PDF
            </a>
        </div>

        @if (session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        <div class="table-scroll">
            <table id="siswaTable" class="table table-striped table-min">
                <thead>
                    <tr>
                        <th>NIS</th>
                        <th>Nama</th>
                        <th>Asal Kota</th>
                        <th>Jurusan</th>
                        <th>Jenis Kelamin</th>
                        <th>Tanggal Lahir</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($siswas as $siswa)
                        <tr>
                            <td>{{ $siswa->nim }}</td>
                            <td>{{ $siswa->nama }}</td>
                            <td>{{ $siswa->kota->nama_kota ?? '-' }}</td>
                            <td>{{ $siswa->jurusan->nama_jurusan ?? '-' }}</td>
                            <td>{{ $siswa->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
                            <td>{{ $siswa->tanggal_lahir }}</td>
                            <td>
                                <button class="btn btn-warning btn-sm text-white"
                                    onclick="document.getElementById('editModal{{ $siswa->id }}').classList.remove('hidden')">
                                    <i class="bi bi-pencil-square"></i> Edit
                                </button>
                                <button class="btn btn-danger btn-sm text-white"
                                    onclick="document.getElementById('deleteModal{{ $siswa->id }}').classList.remove('hidden')">
                                    <i class="bi bi-trash-fill"></i> Hapus
                                </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Modal Tambah --}}
        <div id="createModal" class="fixed z-10 inset-0 overflow-y-auto hidden">
            <div class="flex items-center justify-center min-h-screen">
                <div class="bg-white rounded shadow-lg p-6 w-full max-w-md">
                    <h2 class="text-xl font-bold mb-4">Tambah Siswa</h2>
                    <form action="{{ route('siswa.store') }}" method="POST">
                        @csrf
                        <div class="mb-4">
                            <label for="nim" class="block">NIS</label>
                            <input type="text" id="nim" name="nim" class="w-full border rounded px-3 py-2"
                                required>
                        </div>
                        <div class="mb-4">
                            <label for="nama" class="block">Nama</label>
                            <input type="text" id="nama" name="nama" class="w-full border rounded px-3 py-2"
                                required>
                        </div>
                        <div class="mb-4">
                            <label for="kota_id" class="block">Kota</label>
                            <select id="kota_id" name="kota_id" class="w-full border rounded px-3 py-2" required>
                                <option value="" disabled selected>Pilih Kota</option>
                                @foreach ($kotas as $kota)
                                    <option value="{{ $kota->id }}">{{ $kota->nama_kota }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-4">
                            <label for="jurusan_id" class="block">Jurusan</label>
                            <select id="jurusan_id" name="jurusan_id" class="w-full border rounded px-3 py-2" required>
                                <option value="" disabled selected>Pilih Jurusan</option>
                                @foreach ($jurusans as $jurusan)
                                    <option value="{{ $jurusan->id }}">{{ $jurusan->nama_jurusan }}</option>
                                @endforeach
                            </select>
                        </div>


                        <div class="mb-4">
                            <label for="jenis_kelamin" class="block">Jenis Kelamin</label>
                            <select id="jenis_kelamin" name="jenis_kelamin" class="w-full border rounded px-3 py-2">
                                <option value="L">Laki-laki</option>
                                <option value="P">Perempuan</option>
                            </select>
                        </div>
                        <div class="mb-4">
                            <label for="tanggal_lahir" class="block">Tanggal Lahir</label>
                            <input type="date" id="tanggal_lahir" name="tanggal_lahir"
                                class="w-full border rounded px-3 py-2" required>
                        </div>
                        <div class="flex justify-end">
                            <button type="submit" class="btn btn-success text-white me-2">
                                <i class="bi bi-save"></i> Simpan
                            </button>

                            <button type="button" onclick="document.getElementById('createModal').classList.add('hidden')"
                                class="btn btn-danger text-white">
                                <i class="bi bi-x-circle"></i> Batal
                            </button>

                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- Modal Edit & Delete --}}
        @foreach ($siswas as $siswa)
            {{-- Modal Edit --}}
            <div id="editModal{{ $siswa->id }}" class="fixed z-10 inset-0 overflow-y-auto hidden">
                <div class="flex items-center justify-center min-h-screen">
                    <div class="bg-white rounded shadow-lg p-6 w-full max-w-md">
                        <h2 class="text-xl font-bold mb-4">Edit Siswa</h2>
                        <form action="{{ route('siswa.update', $siswa->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="mb-4">
                                <label for="nim{{ $siswa->id }}" class="block">NIS</label>
                                <input type="text" id="nim{{ $siswa->id }}" name="nim"
                                    class="w-full border rounded px-3 py-2" value="{{ $siswa->nim }}" required>
                            </div>
                            <div class="mb-4">
                                <label for="nama{{ $siswa->id }}" class="block">Nama</label>
                                <input type="text" id="nama{{ $siswa->id }}" name="nama"
                                    class="w-full border rounded px-3 py-2" value="{{ $siswa->nama }}" required>
                            </div>
                            <div class="mb-4">
                                <label for="kota_id{{ $siswa->id }}" class="block">Kota</label>
                                <select id="kota_id{{ $siswa->id }}" name="kota_id"
                                    class="w-full border rounded px-3 py-2" required>
                                    <option value="" disabled>Pilih Kota</option>
                                    @foreach ($kotas as $kota)
                                        <option value="{{ $kota->id }}"
                                            {{ $siswa->kota_id == $kota->id ? 'selected' : '' }}>
                                            {{ $kota->nama_kota }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="mb-4">
                                <label for="jurusan_id{{ $jurusan->id }}" class="block">Jurusan</label>
                                <select id="jurusan_id{{ $jurusan->id }}" name="jurusan_id"
                                    class="w-full border rounded px-3 py-2" required>
                                    <option value="" disabled>Pilih Kota</option>
                                    @foreach ($jurusans as $jurusan)
                                        <option value="{{ $jurusan->id }}"
                                            {{ $siswa->jurusan_id == $jurusan->id ? 'selected' : '' }}>
                                            {{ $jurusan->nama_jurusan }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>


                            <div class="mb-4">
                                <label for="jenis_kelamin{{ $siswa->id }}" class="block">Jenis Kelamin</label>
                                <select id="jenis_kelamin{{ $siswa->id }}" name="jenis_kelamin"
                                    class="w-full border rounded px-3 py-2">
                                    <option value="L" {{ $siswa->jenis_kelamin == 'L' ? 'selected' : '' }}>Laki-laki
                                    </option>
                                    <option value="P" {{ $siswa->jenis_kelamin == 'P' ? 'selected' : '' }}>Perempuan
                                    </option>
                                </select>
                            </div>
                            <div class="mb-4">
                                <label for="tanggal_lahir{{ $siswa->id }}" class="block">Tanggal Lahir</label>
                                <input type="date" id="tanggal_lahir{{ $siswa->id }}" name="tanggal_lahir"
                                    class="w-full border rounded px-3 py-2" value="{{ $siswa->tanggal_lahir }}" required>
                            </div>
                            <div class="flex justify-end">
                                <button type="submit" class="btn btn-success text-white me-2">
                                    <i class="bi bi-save"></i> Simpan</button>
                                <button type="button"
                                    onclick="document.getElementById('editModal{{ $siswa->id }}').classList.add('hidden')"class="btn btn-danger text-white">
                                    <i class="bi bi-x-circle"></i> Batal</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            {{-- Modal Delete --}}
            <div id="deleteModal{{ $siswa->id }}" class="fixed z-10 inset-0 overflow-y-auto hidden">
                <div class="flex items-center justify-center min-h-screen">
                    <div class="bg-white rounded shadow-lg p-6 w-full max-w-md">
                        <h2 class="text-xl font-bold mb-4">Hapus Siswa</h2>
                        <p class="mb-4">Apakah kamu yakin ingin menghapus <strong>{{ $siswa->nama }}</strong>?</p>
                        <form action="{{ route('siswa.destroy', $siswa->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <div class="flex justify-end">
                                <button type="submit" class="btn btn-danger text-white me-2">
                                    <i class="bi bi-trash"></i> Hapus
                                </button>

                                <button type="button"
                                    onclick="document.getElementById('deleteModal{{ $siswa->id }}').classList.add('hidden')"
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

    @section('scripts')
        @include('layout.partial.script')
        <script>
            $(document).ready(function() {
                $('#siswaTable').DataTable();
            });
        </script>
    @endsection
