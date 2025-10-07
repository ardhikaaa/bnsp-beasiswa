<?php

namespace App\Http\Controllers;

use App\Models\Beasiswa;
use App\Models\Daftar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class DaftarControllers extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $daftars = Daftar::with('beasiswa')->latest()->get();
        return view('daftar', compact('daftars'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama'          => 'required|string|max:255',
            'email'         => 'required|email|max:255',
            'no_hp'         => ['required','regex:/^\+?\d+$/'],
            'semester'      => 'required|integer',
            'ipk'           => 'required|numeric|min:0|max:4',
            'beasiswa_id'   => 'required|exists:beasiswas,id',
            'file'          => 'required|file|mimes:pdf,jpg,png|max:2048',
        ]);

        $beasiswa = Beasiswa::findOrFail($request->beasiswa_id);

        Daftar::create([
            'nama'         => $request->nama,
            'email'        => $request->email,
            'no_hp'        => $request->no_hp,
            'semester'     => $request->semester,
            'ipk'          => $request->ipk,
            'beasiswa_id'  => $beasiswa->id,
            'file'         => $request->file('file')->store('uploads', 'public'),
        ]);

        return redirect('daftar')->with('success', 'Pendaftaran berhasil dikirim!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
