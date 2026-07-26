<?php

namespace App\Http\Controllers;

use App\Models\pelanggan;
use App\Models\penjualan;
use App\Models\produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class penjualanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $penjualan = penjualan::orderBy('created_at', 'DESC')->get();

        return view('penjualan.index', compact('penjualan'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $produk = produk::get();
        $pelanggan = pelanggan::get();
        return view('penjualan.create', ['kode_produk' =>$produk],
                                        ['kode_pelanggan' =>$pelanggan]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        penjualan::create($request->all());

        return redirect()->route('penjualans')->with('success', 'penjualan added successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $penjualan = penjualan::findOrFail($id);

        return view('penjualan.show', compact('penjualan'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $penjualan = penjualan::findOrFail($id);

        return view('penjualan.edit', compact('penjualan'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $penjualan = penjualan::findOrFail($id);

        $penjualan->update($request->all());

        return redirect()->route('penjualans')->with('success', 'penjualanan updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $penjualan = penjualan::findOrFail($id);

        $penjualan->delete();

        return redirect()->route('penjualans')->with('success', 'penjualan deleted successfully');
    }

    public function search(Request $request)
    {
        $query = DB::table('penjualan');
        //Memeriksa apakah ada parameter pencarian
        if ($request->has('search')) {
            $search = $request->input('search');
            $query->where('kode_penjualan', 'LIKE', "%{$search}%")
                  ->orWhere('kode_produk', 'LIKE', "%{$search}%")
                  ->orWhere('kode_pelanggan', 'LIKE', "%{$search}%");
        }

        //jika tidak ada parameter pencarian, ambil semua data
        $data = $query->paginate(5);
        $header = "penjualans";

        //Inisialisasi $search agar tidak terjadi undefined variabele
        $search = $request->input('search', '');

        return view("penjualan.index", compact('data', 'header', 'search'));
    }

}
