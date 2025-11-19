<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BiodataController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $siswa = DB::table('tb_siswa')->get();
        return view('biodata', compact('siswa'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('biodata_tambah');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        DB::table('tb_siswa')->insert([
            'nama_siswa'     => $request->nama_siswa,
            'jenis_kelamin'  => $request->jenis_kelamin,
            'tempat_lahir'   => $request->tempat_lahir,
            'tanggal_lahir'  => $request->tanggal_lahir,
            'alamat'         => $request->alamat,
        ]);

        return redirect('/biodata')->with('success', 'Data berhasil ditambah cuy!');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $siswa = DB::table('tb_siswa')->where('id_siswa', $id)->first();
        return view('biodata_detail', compact('siswa'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $siswa = DB::table('tb_siswa')->where('id_siswa', $id)->first();
        return view('biodata_edit', compact('siswa'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        DB::table('tb_siswa')->where('id_siswa', $id)->update([
            'nama_siswa'     => $request->nama_siswa,
            'jenis_kelamin'  => $request->jenis_kelamin,
            'tempat_lahir'   => $request->tempat_lahir,
            'tanggal_lahir'  => $request->tanggal_lahir,
            'alamat'         => $request->alamat,
        ]);
        return redirect('/biodata')->with('success', 'Data berhasil diupdate!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        DB::table('tb_siswa')->where('id_siswa', $id)->delete();
        return redirect('/biodata')->with('success', 'Data berhasil dihapus!');
    }
}
