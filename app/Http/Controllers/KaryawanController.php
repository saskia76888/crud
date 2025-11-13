<?php

namespace App\Http\Controllers;

use App\Models\Karyawan;
use App\Models\Departemen;  // penting
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class KaryawanController extends Controller
{
    public function index()
    {
        // eager load departemen agar tidak n+1
        $karyawan = Karyawan::with('departemen')->get();
        return view('karyawan.index', compact('karyawan'));
    }

    public function create()
    {
        $departemen = Departemen::all();
        return view('karyawan.create', compact('departemen'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nip' => 'required',
            'nama_karyawan' => 'required',
            'gaji_karyawan' => 'required',
            'alamat' => 'required',
            'jenis_kelamin' => 'required',
            'foto' => 'required|mimes:jpeg,jpg,png,gif',
            'id_departemen' => 'required',
        ], [
            // pesan error sesuai kebutuhan
            'foto.mimes' => 'Foto hanya boleh berekstensi jpeg, jpg, png, atau gif',
        ]);

        $foto_file = $request->file('foto');
        $foto_ekstensi = $foto_file->extension();
        $foto_nama = date('ymdhis') . "." . $foto_ekstensi;
        $foto_file->move(public_path('foto'), $foto_nama);

        $data = [
            'nip' => $request->nip,
            'nama_karyawan' => $request->nama_karyawan,
            'gaji_karyawan' => $request->gaji_karyawan,
            'alamat' => $request->alamat,
            'jenis_kelamin' => $request->jenis_kelamin,
            'foto' => $foto_nama,
            'id_departemen' => $request->id_departemen,
        ];

        Karyawan::create($data);

        return redirect()->route('karyawan.index')->with('success', 'Karyawan Berhasil Ditambahkan');
    }

    public function edit($id)
    {
        $data = Karyawan::findOrFail($id);
        $departemen = Departemen::all();
        return view('karyawan.edit', compact('data', 'departemen'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nip' => 'required',
            'nama_karyawan' => 'required',
            'gaji_karyawan' => 'required',
            'alamat' => 'required',
            'jenis_kelamin' => 'required',
            'id_departemen' => 'required',
        ], [
            'foto.mimes' => 'Foto yang diperbolehkan: jpeg, jpg, png, gif',
        ]);

        $karyawan = Karyawan::findOrFail($id);

        if ($request->hasFile('foto')) {
            $request->validate([
                'foto' => 'mimes:jpeg,jpg,png,gif'
            ]);

            $foto_file = $request->file('foto');
            $foto_ekstensi = $foto_file->extension();
            $foto_nama = date('ymdhis') . "." . $foto_ekstensi;
            $foto_file->move(public_path('foto'), $foto_nama);

            if ($karyawan->foto && File::exists(public_path('foto/'.$karyawan->foto))) {
                File::delete(public_path('foto/'.$karyawan->foto));
            }

            $karyawan->update([
                'nip' => $request->nip,
                'nama_karyawan' => $request->nama_karyawan,
                'gaji_karyawan' => $request->gaji_karyawan,
                'alamat' => $request->alamat,
                'jenis_kelamin' => $request->jenis_kelamin,
                'foto' => $foto_nama,
                'id_departemen' => $request->id_departemen,
            ]);
        } else {
            $karyawan->update([
                'nip' => $request->nip,
                'nama_karyawan' => $request->nama_karyawan,
                'gaji_karyawan' => $request->gaji_karyawan,
                'alamat' => $request->alamat,
                'jenis_kelamin' => $request->jenis_kelamin,
                'id_departemen' => $request->id_departemen,
            ]);
        }

        return redirect()->route('karyawan.index')->with('success', 'Karyawan Berhasil Diperbarui');
    }

    public function destroy(Karyawan $karyawan)
    {
        if ($karyawan->foto && File::exists(public_path('foto/'.$karyawan->foto))) {
            File::delete(public_path('foto/'.$karyawan->foto));
        }

        $karyawan->delete();
        return redirect()->route('karyawan.index')->with('success', 'Data karyawan berhasil dihapus');
    }
}
