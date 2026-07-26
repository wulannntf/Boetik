@extends('layouts.app')

@section('title', '')

@section('contents')
<main
    class="container border border-4 border-top-0 border-bottom-0 border-dark-subtle
    rounded-5 px-5 py-4 w-75 mx-auto mt-5" style="height: 600px;">
    <h1 class="">Edit Penjualan</h1>
    <hr />
    <form class="row g-3 w-75 mx-auto mt-5" action="{{ route('penjualans.update', $penjualan->id) }}" method="POST">
        @csrf
        @method('PUT')
            <div class="col-md-6">
                <label class="form-label">Kode Penjualan</label>
                <input type="text" name="kode_penjualan" class="form-control" placeholder="kode_penjualan" value="{{ $penjualan->kode_penjualan }}" >
            </div>
            <div class="col-md-6">
                <label class="form-label">Kode Penjualan</label>
                <input type="text" name="kode_produk" class="form-control" placeholder="kode_produk" value="{{ $penjualan->kode_produk }}" >
            </div>
            <div class="col-md-6">
                <label class="form-label">Kode Pelanggan</label>
                <input type="text" name="kode_pelanggan" class="form-control" placeholder="kode_pelanggan" value="{{ $penjualan->kode_pelanggan }}" >
            </div>
            <div class="col-md-6">
                <label class="form-label">Tanggal Penjualan</label>
                <input type="date" name="tanggal_penjualan" class="form-control" placeholder="tanggal_penjualan" value="{{ $penjualan->tanggal_penjualan }}" >
            </div>
            <div class="col-md-6">
                <label class="form-label">Jumlah</label>
                <input type="text" name="jumlah" class="form-control" placeholder="jumlah" value="{{ $penjualan->jumlah }}" >
            </div>
            <div class="col-md-6">
                <label class="form-label">Total Harga</label>
                <input type="number" name="total_harga" class="form-control" placeholder="total_harga" value="{{ $penjualan->total_harga}}" >
            </div>

            <div class="col-6 mt-5 px-4">
                <a href="{{ route('penjualans')}}" class="btn btn-primary">Back</a>
            </div>

            <div class="col-6 mt-5 justify-content-end d-flex px-4">
            <div class="d-grid">
                <button class="btn btn-success">Update</button>
            </div>
        </div>
    </form>
</main>
@endsection
