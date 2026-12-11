@extends('layouts.app')
@section('title', 'Edit Profil — ' . $mahasiswa->name)

@section('content')
<div class="max-w-3xl mx-auto">

    <div class="flex items-center gap-3 mb-6">
        <a href="{{ route('dosen.mahasiswa.show', $mahasiswa->id) }}" class="text-gray-500 hover:text-gray-700 transition">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        </a>
        <div>
            <h1 class="text-xl font-bold text-gray-900">Edit Profil Mahasiswa</h1>
            <p class="text-sm text-gray-500">{{ $mahasiswa->name }} — NIM {{ $mahasiswa->nim ?? '-' }}</p>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border p-6">
        <form method="POST" action="{{ route('dosen.mahasiswa.update', $mahasiswa->id) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            {{-- Foto Wajah --}}
            <div class="flex flex-wrap items-center gap-5 mb-6 pb-6 border-b border-gray-100">
                @if($mahasiswa->foto_wajah)
                    <img id="foto-preview" src="{{ asset($mahasiswa->foto_wajah) }}" alt="Foto {{ $mahasiswa->name }}"
                         data-nama="{{ $mahasiswa->name }}"
                         title="Klik untuk preview foto"
                         class="foto-trigger cursor-zoom-in w-20 h-20 rounded-2xl object-cover border-2 border-blue-200 flex-shrink-0 hover:border-blue-400 transition">
                @else
                    <div id="foto-placeholder"
                         class="w-20 h-20 rounded-2xl bg-blue-100 text-blue-700 flex items-center justify-center text-3xl font-black flex-shrink-0">
                        {{ strtoupper(mb_substr($mahasiswa->name, 0, 1)) }}
                    </div>
                @endif
                <div class="flex-1 min-w-0">
                    <label class="block text-sm font-bold text-gray-700 mb-2">Foto Wajah</label>
                    <input type="file" name="foto_wajah" accept="image/jpeg,image/png,image/webp" onchange="previewFoto(this)"
                           class="block w-full text-sm text-gray-600 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                    <p class="text-xs text-gray-500 mt-1">Kosongkan jika tidak ingin mengganti foto. Format jpg, png, atau webp (maks. 2 MB).</p>
                    @error('foto_wajah')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- Data Profil --}}
            <div class="grid sm:grid-cols-2 gap-4 mb-6">
                <div class="sm:col-span-2">
                    <label class="block text-sm font-bold text-gray-700 mb-2">Nama Lengkap <span class="text-red-500">*</span></label>
                    <input type="text" name="name" value="{{ old('name', $mahasiswa->name) }}" required maxlength="100"
                           class="w-full px-4 py-2.5 border rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-400 @error('name') border-red-400 bg-red-50 @else border-gray-300 @enderror">
                    @error('name')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">NIM <span class="text-red-500">*</span></label>
                    <input type="text" name="nim" value="{{ old('nim', $mahasiswa->nim) }}" required maxlength="20"
                           class="w-full px-4 py-2.5 border rounded-xl text-sm font-mono focus:outline-none focus:ring-2 focus:ring-blue-400 @error('nim') border-red-400 bg-red-50 @else border-gray-300 @enderror">
                    @error('nim')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Email <span class="text-red-500">*</span></label>
                    <input type="email" name="email" value="{{ old('email', $mahasiswa->email) }}" required maxlength="255"
                           class="w-full px-4 py-2.5 border rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-400 @error('email') border-red-400 bg-red-50 @else border-gray-300 @enderror">
                    @error('email')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-sm font-bold text-gray-700 mb-2">Kelas <span class="text-red-500">*</span></label>
                    <select name="kelas" required
                            class="w-full px-4 py-2.5 border rounded-xl text-sm bg-white focus:outline-none focus:ring-2 focus:ring-blue-400 @error('kelas') border-red-400 bg-red-50 @else border-gray-300 @enderror">
                        <option value="" disabled {{ old('kelas', $mahasiswa->kelas) ? '' : 'selected' }}>-- Pilih Kelas --</option>
                        @foreach($kelasOptions as $kelas)
                            <option value="{{ $kelas }}" @selected(old('kelas', $mahasiswa->kelas) === $kelas)>{{ $kelas }}</option>
                        @endforeach
                    </select>
                    @error('kelas')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
            </div>

            {{-- Password --}}
            <div class="border-t border-gray-100 pt-6 mb-6">
                <h2 class="font-bold text-gray-800 mb-1">Ubah Password</h2>
                <p class="text-xs text-gray-500 mb-4">Kosongkan kedua kolom jika tidak ingin mengubah password.</p>

                <div class="grid sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Password Baru</label>
                        <input type="password" name="password" minlength="6" autocomplete="new-password"
                               placeholder="Minimal 6 karakter"
                               class="w-full px-4 py-2.5 border rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-400 @error('password') border-red-400 bg-red-50 @else border-gray-300 @enderror">
                        @error('password')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Ulangi Password Baru</label>
                        <input type="password" name="password_confirmation" minlength="6" autocomplete="new-password"
                               placeholder="Ketik ulang password baru"
                               class="w-full px-4 py-2.5 border rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-400 @error('password') border-red-400 bg-red-50 @else border-gray-300 @enderror">
                    </div>
                </div>
            </div>

            <div class="flex gap-3">
                <a href="{{ route('dosen.mahasiswa.show', $mahasiswa->id) }}"
                   class="flex-1 text-center bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold py-2.5 rounded-xl transition text-sm">
                    Batal
                </a>
                <button type="submit"
                        class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-bold py-2.5 rounded-xl transition text-sm shadow">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>

    @include('partials.foto-modal')

</div>
@endsection

@push('scripts')
<script>
const namaMahasiswa = @json($mahasiswa->name);

function previewFoto(input) {
    if (!input.files || !input.files[0]) return;

    const url = URL.createObjectURL(input.files[0]);
    const preview = document.getElementById('foto-preview');
    const placeholder = document.getElementById('foto-placeholder');

    if (preview) {
        preview.src = url;
        preview.dataset.nama = namaMahasiswa;
    } else if (placeholder) {
        const img = document.createElement('img');
        img.id = 'foto-preview';
        img.src = url;
        img.alt = 'Foto ' + namaMahasiswa;
        img.dataset.nama = namaMahasiswa;
        img.title = 'Klik untuk preview foto';
        img.className = 'foto-trigger cursor-zoom-in w-20 h-20 rounded-2xl object-cover border-2 border-blue-200 flex-shrink-0 hover:border-blue-400 transition';
        placeholder.replaceWith(img);
    }
}
</script>
@endpush
