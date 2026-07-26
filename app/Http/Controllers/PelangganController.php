<?php

namespace App\Http\Controllers;

use App\Models\pelanggan;
use App\Models\penjualan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PelangganController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $Pelanggan = Pelanggan::orderBy('created_at', 'DESC')->get();

        return view('Pelanggan.index', compact('Pelanggan'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pelanggan.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        Pelanggan::create($request->all());

        return redirect()->route('pelanggans')->with('success', 'Pelanggan added successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $pelanggan = pelanggan::findOrFail($id);

        return view('pelanggan.show', compact('pelanggan'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $pelanggan = pelanggan::findOrFail($id);

        return view('pelanggan.edit', compact('pelanggan'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $pelanggan = pelanggan::findOrFail($id);

        $pelanggan->update($request->all());

        return redirect()->route('pelanggans')->with('success', 'pelanggan updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $pelanggan = pelanggan::findOrFail($id);

        $pelanggan->delete();

        return redirect()->route('pelanggans')->with('success', 'pelanggan deleted successfully');
    }

    public function search(Request $request)
    {
        $query = DB::table('pelanggans');
        //Memeriksa apakah ada parameter pencarian
        if ($request->has('search')) {
            $search = $request->input('search');
            $query->where('kode_pelanggan', 'LIKE', "%{$search}%")
                  ->orWhere('nama_pelanggan', 'LIKE', "%{$search}%")
                  ->orWhere('alamat', 'LIKE', "%{$search}%");
        }

        //jika tidak ada parameter pencarian, ambil semua data
        $data = $query->paginate(5);
        $header = "pelanggans";

        //Inisialisasi $search agar tidak terjadi undefined variabele
        $search = $request->input('search', '');

        return view("pelanggan.index", compact('data', 'header', 'search'));
    }
}
