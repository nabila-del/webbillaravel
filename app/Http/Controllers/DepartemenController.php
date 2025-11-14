<?php

namespace App\Http\Controllers;

use App\Models\Departemen;
use Illuminate\Http\Request;

class DepartemenController extends Controller
{
    public function index()
    {
        $departemen = Departemen::all();
        return view('departemen.index', ['departemen' => $departemen]);
    }

    public function create()
    {
        return view('departemen.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_departemen' => 'required',
        ]);

        Departemen::create([
            'nama_departemen' => $request->nama_departemen,
        ]);

        return redirect('departemen')->with('success', 'Departemen Berhasil Ditambahkan');
    }

    public function edit($id)
    {
        $data = Departemen::where('id', $id)->first();
        return view('departemen.edit')->with('data', $data);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_departemen' => 'required',
        ]);

        $data = [
            'nama_departemen' => $request->nama_departemen,
        ];

        Departemen::where('id', $id)->update($data);

        return redirect('departemen')->with('success', 'Departemen Berhasil Dirubah');
    }

    public function destroy($id)
    {
        Departemen::where('id', $id)->delete();

        return redirect('departemen')->with('success', 'Departemen Berhasil Dihapus');
    }
}
