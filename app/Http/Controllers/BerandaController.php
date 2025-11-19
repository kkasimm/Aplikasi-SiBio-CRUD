<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BerandaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $jumlah = DB::table('tb_siswa')->count();
        $jumlah_laki = DB::table('tb_siswa')->where('jenis_kelamin', 'Laki-laki')->count();
        $jumlah_perempuan = DB::table('tb_siswa')->where('jenis_kelamin', 'Perempuan')->count();
        return view('index', compact(
            'jumlah',
            'jumlah_laki',
            'jumlah_perempuan',
        ));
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
        //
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
