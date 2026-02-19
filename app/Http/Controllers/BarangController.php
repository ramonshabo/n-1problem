<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //! ini problem N+1
        //$data = Barang::all();
        //$data = Barang::select()->limit(5)->get();

        //! ini pake eager loading -> yang dipanggil nama relasinya di model 'kategori' bukan nama modelnya 'Kategori'
        $data = Barang::with('kategori')->get(); //! ini kalau relasi cuma 1,, tapi klo lebih pake with(['',''])
        //dd($data->first()->relationLoaded('kategori'));


        //!cobain nambah kolim di migration
        //dd($data);
        return view('barang.index',compact('data'));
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
    public function show(Barang $barang)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Barang $barang)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Barang $barang)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Barang $barang)
    {
        //
    }
}
