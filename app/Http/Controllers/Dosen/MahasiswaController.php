<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\ExamSession;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class MahasiswaController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q', ''));

        $mahasiswas = User::where('role', 'mahasiswa')
            ->withCount('examSessions')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($sub) use ($search) {
                    $sub->where('name', 'like', "%{$search}%")
                        ->orWhere('nim', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->orderBy('name')
            ->get();

        $kelasRaw  = Setting::kelasRaw();
        $kelasList = Setting::kelasList();

        $grouped = $mahasiswas->groupBy(fn ($mhs) => $mhs->kelas ?: 'Tanpa Kelas');
        $groups  = collect();

        foreach ($kelasList as $kelas) {
            if ($grouped->has($kelas)) {
                $groups[$kelas] = $grouped->get($kelas);
            }
        }

        foreach ($grouped->keys()->diff($kelasList) as $kelas) {
            if ($kelas !== 'Tanpa Kelas') {
                $groups[$kelas] = $grouped->get($kelas);
            }
        }

        if ($grouped->has('Tanpa Kelas')) {
            $groups['Tanpa Kelas'] = $grouped->get('Tanpa Kelas');
        }

        return view('dosen.mahasiswa.index', compact(
            'mahasiswas',
            'search',
            'kelasRaw',
            'kelasList',
            'groups'
        ));
    }

    public function updateKelas(Request $request)
    {
        $request->validate([
            'kelas' => 'required|string|max:500',
        ], [
            'kelas.required' => 'Daftar kelas wajib diisi.',
            'kelas.max'      => 'Daftar kelas terlalu panjang.',
        ]);

        $items = collect(explode(';', $request->kelas))
            ->map(fn ($kelas) => trim($kelas))
            ->filter()
            ->unique()
            ->values();

        if ($items->isEmpty()) {
            return back()->withErrors(['kelas' => 'Minimal satu kelas harus diisi.'])->withInput();
        }

        if ($items->contains(fn ($kelas) => mb_strlen($kelas) > 50)) {
            return back()->withErrors(['kelas' => 'Nama kelas maksimal 50 karakter.'])->withInput();
        }

        Setting::set('kelas', $items->implode(';'));

        return redirect()->route('dosen.mahasiswa.index')
            ->with('success', 'Daftar kelas berhasil disimpan.');
    }

    public function show(int $id)
    {
        $mahasiswa = User::where('role', 'mahasiswa')->findOrFail($id);

        $sessions = ExamSession::with('exam')
            ->where('user_id', $mahasiswa->id)
            ->orderByDesc('started_at')
            ->get();

        $selesai        = $sessions->filter(fn ($session) => $session->isFinished())->count();
        $rataRata       = $sessions->whereNotNull('estimated_grade')->avg('estimated_grade');
        $nilaiTertinggi = $sessions->whereNotNull('estimated_grade')->max('estimated_grade');

        return view('dosen.mahasiswa.show', compact(
            'mahasiswa',
            'sessions',
            'selesai',
            'rataRata',
            'nilaiTertinggi'
        ));
    }

    public function edit(int $id)
    {
        $mahasiswa = User::where('role', 'mahasiswa')->findOrFail($id);

        $kelasOptions = Setting::kelasList();
        if ($mahasiswa->kelas && !in_array($mahasiswa->kelas, $kelasOptions, true)) {
            $kelasOptions[] = $mahasiswa->kelas;
        }

        return view('dosen.mahasiswa.edit', compact('mahasiswa', 'kelasOptions'));
    }

    public function update(Request $request, int $id)
    {
        $mahasiswa = User::where('role', 'mahasiswa')->findOrFail($id);

        $kelasOptions = Setting::kelasList();
        if ($mahasiswa->kelas && !in_array($mahasiswa->kelas, $kelasOptions, true)) {
            $kelasOptions[] = $mahasiswa->kelas;
        }

        $request->validate([
            'name'       => 'required|string|max:100',
            'nim'        => ['required', 'string', 'max:20', Rule::unique('users', 'nim')->ignore($mahasiswa->id)],
            'kelas'      => ['required', 'string', 'max:50', Rule::in($kelasOptions)],
            'email'      => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($mahasiswa->id)],
            'foto_wajah' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'password'   => ['nullable', 'confirmed', Password::min(6)],
        ], [
            'name.required'      => 'Nama wajib diisi.',
            'nim.required'       => 'NIM wajib diisi.',
            'nim.unique'         => 'NIM sudah digunakan mahasiswa lain.',
            'kelas.required'     => 'Kelas wajib dipilih.',
            'kelas.in'           => 'Kelas yang dipilih tidak valid.',
            'email.required'     => 'Email wajib diisi.',
            'email.email'        => 'Format email tidak valid.',
            'email.unique'       => 'Email sudah digunakan mahasiswa lain.',
            'foto_wajah.image'   => 'File foto harus berupa gambar.',
            'foto_wajah.mimes'   => 'Format foto harus jpg, jpeg, png, atau webp.',
            'foto_wajah.max'     => 'Ukuran foto maksimal 2 MB.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
            'password.min'       => 'Password minimal 6 karakter.',
        ]);

        $data = [
            'name'  => $request->name,
            'nim'   => $request->nim,
            'kelas' => $request->kelas,
            'email' => $request->email,
        ];

        if ($request->hasFile('foto_wajah')) {
            $data['foto_wajah'] = $this->simpanFotoWajah($request->file('foto_wajah'));
        }

        if ($request->filled('password')) {
            $data['password'] = $request->password;
        }

        $mahasiswa->update($data);

        return redirect()->route('dosen.mahasiswa.show', $mahasiswa->id)
            ->with('success', "Profil mahasiswa \"{$mahasiswa->name}\" berhasil diperbarui.");
    }

    public function destroy(int $id)
    {
        $mahasiswa = User::where('role', 'mahasiswa')->findOrFail($id);
        $nama = $mahasiswa->name;

        if ($mahasiswa->foto_wajah) {
            $fotoPath = dirname($_SERVER['DOCUMENT_ROOT']) . '/public_html/' . $mahasiswa->foto_wajah;
            if (is_file($fotoPath)) {
                @unlink($fotoPath);
            }
        }

        $mahasiswa->delete();

        return redirect()->route('dosen.mahasiswa.index')
            ->with('success', "Mahasiswa \"{$nama}\" berhasil dihapus.");
    }

    private function simpanFotoWajah(UploadedFile $file): string
    {
        $uploadDir = dirname($_SERVER['DOCUMENT_ROOT']) . '/public_html/uploads/foto-wajah/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $extension = strtolower($file->getClientOriginalExtension() ?: 'jpg');
        $filename  = uniqid() . '.' . $extension;
        $file->move($uploadDir, $filename);

        return 'uploads/foto-wajah/' . $filename;
    }
}
