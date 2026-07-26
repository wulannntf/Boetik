@extends('layouts.app')

@section('title', '')

@section('contents')
    <h1 class="mb-0">Detail Penjualan</h1>
    <hr />
    <div class="row">
        <div class="col mb-6">
            <label class="form-label">Kode Penjualann</label>
            <input type="text" name="kode_penjualan" class="form-control" placeholder="kode_penjualan" value="{{ $penjualan->kode_penjualan }}" readonly>
        </div>
    </div>
    <div class="row">
        <div class="col mb-3">
            <label class="form-label">Kode Produk</label>
            <input type="text" name="kode_produk" class="form-control" placeholder="kode_produk" value="{{ $penjualan->kode_produk }}" readonly>
        </div>
    </div>
    <div class="row">
        <div class="col mb-3">
            <label class="form-label">Kode Pelanggan</label>
            <input type="text" name="kode_pelanggan" class="form-control" placeholder="kode_pelanggan" value="{{ $penjualan->kode_pelanggan }}" readonly>
        </div>
    </div>
    <div class="row">
        <div class="col mb-3">
            <label class="form-label">Tanggal Penjualan</label>
            <input type="date" name="tanggal_penjualan" class="form-control" placeholder="" value="{{ $penjualan->tanggal_penjualan }}" readonly>
        </div>
    </div>
    <div class="row">
        <div class="col mb-6">
            <label class="form-label">Jumlah</label>
            <input type="text" name="jumlah" class="form-control" placeholder="jumlah Code" value="{{ $penjualan->jumlah }}" readonly>
        </div>
    </div>
    <div class="row">
        <div class="col mb-6">
            <label class="form-label">Total Harga</label>
            <input type="text" name="total harga" class="form-control" placeholder="total harga" value="{{ $penjualan->tatal_harga}}" readonly>
        </div>
    </div>
    <div class="row">
        <div class="col mb-3">
            <label class="form-label">Created At</label>
            <input type="text" name="created_at" class="form-control" placeholder="Created At" value="{{ $penjualan->created_at }}" readonly>
        </div>
    </div>
        <div class="col mb-3">
            <label class="form-label">Updated At</label>
            <input type="text" name="updated_at" class="form-control" placeholder="Updated At" value="{{ $penjualan->updated_at }}" readonly>
        </div>
    

    <div class="col-6 mt-5 px-4">
         <a href="{{ route('penjualans')}}" class="btn btn-primary">Back</a>
    </div>
@endsection
