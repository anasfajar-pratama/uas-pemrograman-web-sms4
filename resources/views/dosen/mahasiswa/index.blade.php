@extends('layouts.app')
@section('title', 'Daftar Mahasiswa')

@section('content')
<div class="max-w-6xl mx-auto">

    <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
        <div class="flex items-center gap-3">
            <a href="{{ route('dosen.dashboard') }}" class="text-gray-500 hover:text-gray-700 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            </a>
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Daftar Mahasiswa</h1>
                <p class="text-sm text-gray-500">Kelola profil dan lihat riwayat ujian mahasiswa.</p>
            </div>
        </div>
        <a href="{{ route('dosen.ujian.index') }}"
           class="text-sm bg-blue-600 hover:bg-blue-700 text-white font-semibold px-4 py-2.5 rounded-xl transition flex items-center gap-2 shadow">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            Kelola Ujian
        </a>
    </div>

    {{-- Pengaturan Kelas --}}
    <div class="bg-white rounded-2xl shadow-sm border p-5 mb-6">
        <div class="flex flex-wrap items-start justify-between gap-4 mb-4">
            <div>
                <h2 class="font-bold text-gray-800">Pengaturan Kelas</h2>
                <p class="text-xs text-gray-500">
                    Pisahkan kelas dengan titik koma (;). Contoh:
                    <code class="bg-gray-100 px-1.5 py-0.5 rounded font-mono">ase11;ase12</code>.
                    Daftar ini dipakai siswa saat registrasi dan menjadi pembeda kelas di sistem.
                </p>
            </div>
            <div class="flex flex-wrap gap-1.5">
                @foreach($kelasList as $kelas)
                    <span class="px-2.5 py-1 rounded-full bg-blue-100 text-blue-700 text-xs font-bold">{{ $kelas }}</span>
                @endforeach
            </div>
        </div>

        <form method="POST" action="{{ route('dosen.mahasiswa.kelas') }}" class="flex flex-wrap items-center gap-2">
            @csrf
            <input type="text" name="kelas" value="{{ old('kelas', $kelasRaw) }}"
                   placeholder="ase11;ase12"
                   class="flex-1 min-w-[16rem] px-4 py-2.5 border rounded-xl text-sm font-mono focus:outline-none focus:ring-2 focus:ring-blue-400 @error('kelas') border-red-400 bg-red-50 @else border-gray-300 @enderror">
            <button type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold px-5 py-2.5 rounded-xl transition shadow">
                Simpan Kelas
            </button>
        </form>
        @error('kelas')
            <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div class="bg-white rounded-2xl shadow-sm border overflow-hidden">
        <div class="px-6 py-4 border-b bg-gray-50 flex flex-wrap items-center justify-between gap-3">
            <h2 class="font-bold text-gray-800">Total: {{ $mahasiswas->count() }} mahasiswa</h2>
            <form method="GET" action="{{ route('dosen.mahasiswa.index') }}" class="flex items-center gap-2">
                <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama, NIM, atau email…"
                       class="w-full sm:w-64 px-4 py-2 border border-gray-300 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
                <button type="submit"
                        class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold px-3 py-2 rounded-xl transition">
                    Cari
                </button>
                @if($search !== '')
                    <a href="{{ route('dosen.mahasiswa.index') }}"
                       class="text-xs text-gray-500 hover:text-gray-700 font-semibold whitespace-nowrap">Reset</a>
                @endif
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-gray-50 text-left text-xs text-gray-500 uppercase tracking-wider">
                        <th class="px-5 py-3 font-semibold">No</th>
                        <th class="px-5 py-3 font-semibold">Nama</th>
                        <th class="px-5 py-3 font-semibold">NIM</th>
                        <th class="px-5 py-3 font-semibold">Email</th>
                        <th class="px-5 py-3 font-semibold">Ujian Diikuti</th>
                        <th class="px-5 py-3 font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($groups as $kelas => $students)
                    <tr class="bg-gray-50/80">
                        <td colspan="6" class="px-5 py-2.5">
                            <div class="flex items-center gap-2">
                                <span class="px-2.5 py-1 rounded-full bg-blue-100 text-blue-700 text-xs font-bold">{{ $kelas }}</span>
                                <span class="text-xs text-gray-500">{{ $students->count() }} mahasiswa</span>
                            </div>
                        </td>
                    </tr>
                    @foreach($students as $mhs)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-5 py-3 text-gray-500">{{ $loop->iteration }}</td>
                        <td class="px-5 py-3">
                            <div class="flex items-center gap-3">
                                @if($mhs->foto_wajah)
                                    <img src="{{ asset($mhs->foto_wajah) }}" alt="Foto {{ $mhs->name }}"
                                         data-nama="{{ $mhs->name }}"
                                         title="Klik untuk preview foto"
                                         class="foto-trigger cursor-zoom-in w-9 h-9 rounded-full object-cover border-2 border-blue-200 flex-shrink-0 hover:border-blue-400 transition">
                                @else
                                    <div class="w-9 h-9 rounded-full bg-blue-100 text-blue-700 font-bold flex items-center justify-center flex-shrink-0">
                                        {{ strtoupper(mb_substr($mhs->name, 0, 1)) }}
                                    </div>
                                @endif
                                <span class="font-semibold text-gray-800">{{ $mhs->name }}</span>
                            </div>
                        </td>
                        <td class="px-5 py-3 font-mono font-semibold text-gray-700">{{ $mhs->nim ?? '-' }}</td>
                        <td class="px-5 py-3 text-gray-600">{{ $mhs->email }}</td>
                        <td class="px-5 py-3">
                            <span class="px-2.5 py-1 rounded-full text-xs font-bold {{ $mhs->exam_sessions_count > 0 ? 'bg-blue-100 text-blue-700' : 'bg-gray-100 text-gray-500' }}">
                                {{ $mhs->exam_sessions_count }} ujian
                            </span>
                        </td>
                        <td class="px-5 py-3">
                            <div class="flex flex-wrap items-center gap-2">
                                <a href="{{ route('dosen.mahasiswa.show', $mhs->id) }}"
                                   class="text-xs bg-blue-600 hover:bg-blue-700 text-white px-3 py-1.5 rounded-lg transition font-semibold">
                                    Riwayat &amp; Profil
                                </a>
                                <a href="{{ route('dosen.mahasiswa.edit', $mhs->id) }}"
                                   class="text-xs bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1.5 rounded-lg transition font-semibold">
                                    Edit Profil
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center text-gray-400">
                            @if($search !== '')
                                Tidak ada mahasiswa yang cocok dengan pencarian "{{ $search }}".
                            @else
                                Belum ada mahasiswa yang terdaftar.
                            @endif
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @include('partials.foto-modal')

</div>
@endsection
