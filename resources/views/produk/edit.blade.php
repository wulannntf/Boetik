@extends('layouts.app')
  
@section('title', 'Edit produk')
  
@section('contents')
<main 
    class="container border border-4 border-top-4 border-bottom-4 border-success-subtle 
    rounded-5 px-5 py-4 w-75 mx-auto mt-5" style="height: 600px;">
    <h1 class="">Edit Produk</h1>
    <hr />
    <form class="row g-3 w-75 mx-auto mt-5" action="{{ route('produks.update', $produk->id) }}" method="POST">
        @csrf
        @method('PUT')
            <div class="col-md-6">
                <label class="form-label">Kode Produk</label>
                <input type="text" name="kode_produk" class="form-control" placeholder="kode_produk" value="{{ $produk->kode_produk }}" >
            </div>
            <div class="col-md-6">
                <label class="form-label">Nama Produk</label>
                <input type="text" name="nama_produk" class="form-control" placeholder="nama_produk" value="{{ $produk->nama_produk }}" >
            </div>
            <div class="col-md-6">
                <label class="form-label">Kategori</label>
                <input type="text" name="kategori" class="form-control" placeholder="kategori" value="{{ $produk->kategori }}" >
            </div>
            <div class="col-md-3">
                <label class="form-label">Harga</label>
                <input type="number" name="harga" class="form-control" placeholder="harga" value="{{ $produk->harga }}" >
            </div>
            <div class="col-md-3">
                <label class="form-label">Stok</label>
                <input type="number" name="stok" class="form-control" placeholder="stok" value="{{ $produk->stok }}" >
            </div>

            <div class="col-5 mt-5 px-4">
                <a href="{{ route('produks')}}" class="btn btn-primary">Back</a>
            </div>

            <div class="col-6 mt-5 justify-content-end d-flex px-4">
            <div class="d-grid">
                <button class="btn btn-success">Update</button>
            </div>
        </div>
    </form>
</main>
@endsection