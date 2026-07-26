<?php

namespace App\Http\Controllers;

use App\Models\pembayaran;
use App\Models\penjualan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class pembayaranController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $pembayaran = pembayaran::orderBy('created_at', 'DESC')->get();

        return view('pembayaran.index', compact('pembayaran'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $penjualan = penjualan::get();
        return view('pembayaran.create', ['kode_penjualan' =>$penjualan]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        pembayaran::create($request->all());

        return redirect()->route('pembayarans')->with('success', 'pembayaran added successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $pembayaran = pembayaran::findOrFail($id);

        return view('pembayaran.show', compact('pembayaran'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $pembayaran = pembayaran::findOrFail($id);

        return view('pembayaran.edit', compact('pembayaran'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $pembayaran = pembayaran::findOrFail($id);

        $pembayaran->update($request->all());

        return redirect()->route('pembayarans')->with('success', 'pembayaran updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $pembayaran = pembayaran::findOrFail($id);

        $pembayaran->delete();

        return redirect()->route('pembayarans')->with('success', 'pembayaran deleted successfully');
    }

    public function search(Request $request)
    {
        $query = DB::table('pembayaran');
        //Memeriksa apakah ada parameter pencarian
        if ($request->has('search')) {
            $search = $request->input('search');
            $query->where('kode_pembayaran', 'LIKE', "%{$search}%")
                  ->orWhere('kode_penjualan', 'LIKE', "%{$search}%")
                  ->orWhere('metode_pembayaran', 'LIKE', "%{$search}%");
        }

        //jika tidak ada parameter pencarian, ambil semua data
        $pembayaran = $query->paginate(5);
        $header = "pembayarans";

        //Inisialisasi $search agar tidak terjadi undefined variabele
        $search = $request->input('search', '');

        return view("pembayaran.index", compact('pembayaran', 'header', 'search'));
    }
}
