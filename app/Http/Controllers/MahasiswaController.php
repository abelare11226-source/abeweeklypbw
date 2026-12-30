<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MahasiswaController extends Controller

{
    public function tambahmahasiswa()
{
    return view('tambahmahasiswa');
}
    public function index(Request $request)
{
    $search = $request->search;

    $datas = Mahasiswa::when($search, function ($query, $search) {
        $query->where(function ($q) use ($search) {
            $q->where('nama', 'like', "%{$search}%")
              ->orWhere('nim', 'like', "%{$search}%")
              ->orWhere('prodi', 'like', "%{$search}%")
              ->orWhere('email', 'like', "%{$search}%");
        });
    })->paginate(2)->withQueryString();

    return view('mahasiswa', compact('datas', 'search'));
}

    public function insertmahasiswa(Request $request)
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'nim' => ['required', 'string', 'max:30', 'unique:mahasiswas,nim'],
            'prodi' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:mahasiswas,email'],
            'no_hp' => ['required', 'string', 'digits_between:8,20', 'unique:mahasiswas,no_hp'],
            'foto' => ['nullable', 'string', 'max:255'],
        ], [
            'nim.unique' => 'NIM sudah terdaftar.',
            'email.unique' => 'Email sudah terdaftar.',
            'no_hp.unique' => 'No. HP sudah terdaftar.',
        ]);

        $validated['foto'] = $validated['foto'] ?? '';

        Mahasiswa::create($validated);

        return redirect()->route('mahasiswa')->with('success', 'Data mahasiswa berhasil ditambahkan.');
    }

    public function getMahasiswa($id)
    {
        $data = Mahasiswa::findOrFail($id);

        return view('tampilmahasiswa', compact('data'));
    }

    public function editmahasiswa(Request $request, $id)
    {
        $data = Mahasiswa::findOrFail($id);

        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'nim' => ['required', 'string', 'max:30', Rule::unique('mahasiswas', 'nim')->ignore($data->id)],
            'prodi' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('mahasiswas', 'email')->ignore($data->id)],
            'no_hp' => ['required', 'string', 'digits_between:8,20', Rule::unique('mahasiswas', 'no_hp')->ignore($data->id)],
            'foto' => ['nullable', 'string', 'max:255'],
        ], [
            'nim.unique' => 'NIM sudah terdaftar.',
            'email.unique' => 'Email sudah terdaftar.',
            'no_hp.unique' => 'No. HP sudah terdaftar.',
        ]);

        $validated['foto'] = $validated['foto'] ?? '';
        $data->update($validated);

        return redirect()->route('mahasiswa')->with('success', 'Data mahasiswa berhasil diupdate.');
    }

    public function deletedata($id)
    {
        $data = Mahasiswa::findOrFail($id);
        $data->delete();

        return redirect()->route('mahasiswa')->with('success', 'Data mahasiswa berhasil dihapus.');
    }
}
