<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Siswa;

class SiswaController extends Controller
{
    // Menampilkan semua data siswa + pencarian + pesan
    public function index(Request $request)
    {
        $search = $request->get('search');

        $siswas = Siswa::when($search, function ($query, $search) {
            return $query->where('nama', 'like', "%{$search}%")
                         ->orWhere('nis', 'like', "%{$search}%")
                         ->orWhere('kelas', 'like', "%{$search}%")
                         ->orWhere('jurusan', 'like', "%{$search}%")
                         ->orWhere('tanggal_lahir', 'like', "%{$search}%");
        })->get();

        $pesan = session('pesan');

        return view('home', compact('siswas', 'search', 'pesan'));
    }

    // Form tambah siswa
    public function create()
    {
        return view('create');
    }

    // Simpan data siswa baru
    public function store(Request $request)
    {
        $request->validate([
            'nis' => 'required|unique:siswas',
            'nama' => 'required',
            'kelas' => 'required',
            'jurusan' => 'required',
            'tanggal_lahir' => 'required|date',
        ]);

        Siswa::create([
            'nis' => $request->nis,
            'nama' => $request->nama,
            'kelas' => $request->kelas,
            'jurusan' => $request->jurusan,
            'tanggal_lahir' => $request->tanggal_lahir,
        ]);

        return redirect()->route('siswa.index')->with('pesan', 'Data siswa berhasil ditambahkan!');
    }

    // Form edit data siswa
    public function edit($id)
    {
        $siswa = Siswa::findOrFail($id);
        return view('edit', compact('siswa'));
    }

    // Update data siswa
    public function update(Request $request, $id)
    {
        $request->validate([
            'nis' => 'required',
            'nama' => 'required',
            'kelas' => 'required',
            'jurusan' => 'required',
            'tanggal_lahir' => 'required|date',
        ]);

        $siswa = Siswa::findOrFail($id);
        $siswa->update([
            'nis' => $request->nis,
            'nama' => $request->nama,
            'kelas' => $request->kelas,
            'jurusan' => $request->jurusan,
            'tanggal_lahir' => $request->tanggal_lahir,
        ]);

        return redirect()->route('siswa.index')->with('pesan', 'Data siswa berhasil diperbarui!');
    }

    // Hapus data siswa
    public function destroy($id)
    {
        $siswa = Siswa::findOrFail($id);
        $siswa->delete();

        return redirect()->route('siswa.index')->with('pesan', 'Data siswa berhasil dihapus!');
    }

    // Kirim pesan
    public function pesan(Request $request)
    {
        $request->validate([
            'isi_pesan' => 'required|string',
        ]);

        return redirect()->route('siswa.index')->with('pesan', $request->isi_pesan);
    }
}
