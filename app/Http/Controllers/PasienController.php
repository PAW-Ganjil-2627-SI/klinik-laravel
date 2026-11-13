<?php

namespace App\Http\Controllers;

use App\Models\Pasien;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PasienController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');
        $pasien = Pasien::when($search, function ($query, $search) {
            $query->where('nama', 'like', "%{$search}%")
                  ->orWhere('rm', 'like', "%{$search}%");
        })->latest('id')->paginate(10)->withQueryString();

        return view('pasien.index', compact('pasien', 'search'));
    }

    public function create()
    {
        //return view pasien.create
        return view('pasien.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'rm' => ['required', 'string', 'max:20', 'unique:pasien,rm'],
            'nama' => ['required', 'string', 'max:100'],
            'tgl_lahir' => ['nullable', 'date'],
            'domisili' => ['required', 'string', 'max:255'],
            'kontak_nama' => ['required', 'string', 'max:100'],
            'kontak_telp' => ['required', 'string', 'max:20'],
        ]);

        Pasien::create($data);
        return redirect()->route('pasien.index')->with('success', 'Data pasien berhasil ditambahkan.');
    }

    public function edit(Pasien $pasien)
    {
        return view('pasien.edit', compact('pasien'));
    }

    public function update(Request $request, Pasien $pasien)
    {
        $data = $request->validate([
            'rm' => ['required', 'string', 'max:20', Rule::unique('pasien', 'rm')->ignore($pasien->id)],
            'nama' => ['required', 'string', 'max:100'],
            'tgl_lahir' => ['nullable', 'date'],
            'domisili' => ['required', 'string', 'max:255'],
            'kontak_nama' => ['required', 'string', 'max:100'],
            'kontak_telp' => ['required', 'string', 'max:20'],
        ]);

        $pasien->update($data);
        return redirect()->route('pasien.index')->with('success', 'Data pasien berhasil diperbarui.');
    }

    public function destroy(Pasien $pasien)
    {
        $pasien->delete();
        return redirect()->route('pasien.index')->with('success', 'Data pasien berhasil dihapus.');
    }
}
