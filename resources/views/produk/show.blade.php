@extends('layouts.app')
  
@section('title', 'Show produk')
  
@section('contents')
    <h1 class="mb-0">Detail Produk</h1>
    <hr />
    <div class="row">
        <div class="col mb-6">
            <label class="form-label">Kode Produk</label>
            <input type="text" name="kode_produk" class="form-control" placeholder="kode_produk" value="{{ $produk->kode_produk }}" readonly>
        </div>
        <div class="col mb-6">
            <label class="form-label">Nama Produk</label>
            <input type="text" name="nama_produk" class="form-control" placeholder="nama_produk" value="{{ $produk->nama_produk }}" readonly>
        </div>
    </div>
    <div class="row">
        <div class="col mb-6">
            <label class="form-label">Kategori</label>
            <input type="text" name="kategori" class="form-control" placeholder="produk Code" value="{{ $produk->kategori }}" readonly>
        </div>
    </div>
    <div class="row">
        <div class="col mb-3">
            <label class="form-label">Harga</label>
            <input type="text" name="harga" class="form-control" placeholder="harga" value="{{ $produk->harga }}" readonly>
        </div>
    </div>
    <div class="row">
        <div class="col mb-3">
            <label class="form-label">Stok</label>
            <input type="text" name="stok" class="form-control" placeholder="stok" value="{{ $produk->stok }}" readonly>
        </div>
    </div>
    <div class="row">
        <div class="col mb-3">
            <label class="form-label">Created At</label>
            <input type="text" name="created_at" class="form-control" placeholder="Created At" value="{{ $produk->created_at }}" readonly>
        </div>
        <div class="col mb-3">
            <label class="form-label">Updated At</label>
            <input type="text" name="updated_at" class="form-control" placeholder="Updated At" value="{{ $produk->updated_at }}" readonly>
        </div>
    </div>
    <div class="col-5 mt-5 px-4">
           <a href="{{ route('produks')}}" class="btn btn-primary">Back</a>
    </div>
@endsection