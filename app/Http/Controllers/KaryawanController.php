<?php

namespace App\Http\Controllers;

use App\Models\Karyawan;
use App\Models\Departemen;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class KaryawanController extends Controller
{
    public function index()
    {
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
            'departemen_id' => 'required|exists:departemen,id',
            'foto' => 'required|image|mimes:jpeg,jpg,png,gif|max:2048',
        ]);

        $foto_file = $request->file('foto');
        $foto_nama = time() . '.' . $foto_file->extension();
        $foto_file->move(public_path('foto'), $foto_nama);

        Karyawan::create([
            'nip' => $request->nip,
            'nama_karyawan' => $request->nama_karyawan,
            'gaji_karyawan' => $request->gaji_karyawan,
            'alamat' => $request->alamat,
            'jenis_kelamin' => $request->jenis_kelamin,
            'departemen_id' => $request->departemen_id,
            'foto' => $foto_nama,
        ]);

        return redirect()->route('karyawan.index')->with('success', 'Karyawan berhasil ditambahkan.');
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
            'departemen_id' => 'required|exists:departemen,id',
            'foto' => 'nullable|image|mimes:jpeg,jpg,png,gif|max:2048',
        ]);

        $karyawan = Karyawan::findOrFail($id);

        $data = [
            'nip' => $request->nip,
            'nama_karyawan' => $request->nama_karyawan,
            'gaji_karyawan' => $request->gaji_karyawan,
            'alamat' => $request->alamat,
            'jenis_kelamin' => $request->jenis_kelamin,
            'departemen_id' => $request->departemen_id,
        ];

        if ($request->hasFile('foto')) {
            if ($karyawan->foto && File::exists(public_path('foto/' . $karyawan->foto))) {
                File::delete(public_path('foto/' . $karyawan->foto));
            }

            $foto_file = $request->file('foto');
            $foto_nama = time() . '.' . $foto_file->extension();
            $foto_file->move(public_path('foto'), $foto_nama);
            $data['foto'] = $foto_nama;
        }

        $karyawan->update($data);

        return redirect()->route('karyawan.index')->with('success', 'Karyawan berhasil diperbarui.');
    }

    public function destroy(Karyawan $karyawan)
    {
        if ($karyawan->foto && File::exists(public_path('foto/' . $karyawan->foto))) {
            File::delete(public_path('foto/' . $karyawan->foto));
        }

        $karyawan->delete();
        return redirect()->route('karyawan.index')->with('success', 'Karyawan berhasil dihapus.');
    }
}