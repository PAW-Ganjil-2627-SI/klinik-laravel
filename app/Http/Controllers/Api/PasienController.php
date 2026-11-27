<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\PasienResource;
use App\Models\Pasien;
use Illuminate\Http\Request;

class PasienController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return PasienResource::collection(Pasien::all());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'rm' => 'required|max:50',
            'nama' => 'required|max:100',
            'tgl_lahir' => 'required|date',
            'domisili' => 'nullable|max:150',
            'kontak_nama' => 'nullable|max:100',
            'kontak_telp' => 'nullable|max:30',
        ]);

        $pasien = Pasien::create($validated);

        return new PasienResource($pasien);
    }

    /**
     * Display the specified resource.
     */
    public function show(Pasien $pasien)
    {
        return new PasienResource($pasien);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Pasien $pasien)
    {
        $validated = $request->validate([
            'rm' => 'required|max:50',
            'nama' => 'required|max:100',
            'tgl_lahir' => 'required|date',
            'domisili' => 'nullable|max:150',
            'kontak_nama' => 'nullable|max:100',
            'kontak_telp' => 'nullable|max:30',
        ]);

        $pasien->update($validated);

        return new PasienResource($pasien);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Pasien $pasien)
    {
        $pasien->delete();

        return response()->noContent();
    }
}