<?php

namespace App\Http\Controllers;

use App\Models\produk;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class produkController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $produk = produk::orderBy('created_at', 'DESC')->get();

        return view('produk.index', compact('produk'));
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
        produk::create($request->all());

        return redirect()->route('produks')->with('success', 'produk added successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $produk = produk::findOrFail($id);

        return view('produk.show', compact('produk'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $produk = produk::findOrFail($id);

        return view('produk.edit', compact('produk'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $produk = produk::findOrFail($id);

        $data = $request->all();

        $produk->update($data);

        return redirect()->route('produks')->with('success', 'produk updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $produk = produk::findOrFail($id);

        $produk->delete();

        return redirect()->route('produks')->with('success', 'produk deleted successfully');
    }

    public function search(Request $request)
    {
        $query = DB::table('produks');
        //Memeriksa apakah ada parameter pencarian
        if ($request->has('search')) {
            $search = $request->input('search');
            $query->where('kode_produk', 'LIKE', "%{$search}%")
                  ->orWhere('nama_produk', 'LIKE', "%{$search}%")
                  ->orWhere('kategori', 'LIKE', "%{$search}%");
        }

        //jika tidak ada parameter pencarian, ambil semua data
        $data = $query->paginate(5);
        $header = "produks";

        //Inisialisasi $search agar tidak terjadi undefined variabele
        $search = $request->input('search', '');

        return view("produk.index", compact('data', 'header', 'search'));
    }

}
