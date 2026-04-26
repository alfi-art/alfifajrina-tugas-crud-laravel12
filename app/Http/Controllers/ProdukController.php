<?php

namespace App\Http\Controllers;

use App\Models\produk;
use Illuminate\Http\Request;

class ProdukController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $produks = \App\Models\produk::all();
        return view ('produk.index', compact('produks'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('produk.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        \App\Models\produk::create($request->all());
        return redirect()->route('produk.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(produk $produk)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
   public function edit($id)
    {
        // Gunakan huruf 'o', bukan angka '0'
        $produk = \App\Models\produk::findOrFail($id); 
        return view('produk.edit', compact('produk'));
    }

    public function update(Request $request, $id)
    {
        // Gunakan huruf 'o', bukan angka '0'
        $produk = \App\Models\produk::findOrFail($id);
        $produk->update($request->all());
        return redirect()->route('produk.index');
    }

    public function destroy($id)
    {
        // Pastikan di dalam kurung adalah $id, dan pakai findOrFail
        $produk = \App\Models\produk::findOrFail($id);
        $produk->delete();
        return redirect()->route('produk.index');
    }
}