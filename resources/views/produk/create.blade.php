@extends('layouts.app')

@section('title', 'Create produk')

@section('contents')

<main
    class="container border border-5 border-top-4 border-bottom-5 border-success-subtle
    rounded-5 px-5 py-4 w-75 mx-auto mt-5" style="height: 600px;">
    <h1 class="center">Add Produk</h1>
    <hr />
    <form class="row g-3 w-75 mx-auto mt-5" action="{{ route('produks.store') }}" method="POST" autocomplete="off" enctype="multipart/form-data">
        @csrf
        <div class="col-md-6">
        <label for="kode_produk" class="form-label">Kode Produk</label>
                <input type="text" name="kode_produk" class="form-control">
        </div>
        <div class="col-md-6">
        <label for="nama_produk" class="form-label">Nama Produk</label>
                <input type="text" name="nama_produk" class="form-control">
        </div>
        <div class="col-md-6">
        <label for="kategori" class="form-label">Kategori</label>
                <input type="text" name="kategori" class="form-control">
        </div>
        <div class="col-md-3">
        <label for="harga" class="form-label">Harga</label>
                <input type="number" name="harga" class="form-control">
        </div>
        <div class="col-md-3">
        <label for="stok" class="form-label">Stok</label>
                <input type="number" name="stok" class="form-control">
        </div>
        <div class="col-5 mt-5 px-4">
           <a href="{{ route('produks')}}" class="btn btn-primary">Back</a>
        </div>
        <div class="col-6 mt-5 justify-content-end d-flex px-4">
            <button type="submit" class="btn btn-success">Submit</button>
     </div>
    </form>
</main>
@endsection
