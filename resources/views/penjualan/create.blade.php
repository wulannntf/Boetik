@extends('layouts.app')

@section('title', '')

@section('contents')

<main
    class="container border border-4 border-top-4 border-bottom-5 border-dark-subtle
    rounded-5 px-5 py-4 w-75 mx-auto mt-5" style="height: 600px;">
    <h1 class="">Add Penjualan</h1>
    <hr />
    <form class="row g-3 w-75 mx-auto mt-5" action="{{ route('penjualans.store') }}" method="POST" autocomplete="off" enctype="multipart/form-data">
        @csrf
        <div class="col-md-6">
        <label for="kode_penjualan" class="form-label">Kode Penjualan</label>
                <input type="text" name="kode_penjualan" class="form-control">
        </div>
        <div class="col-md-6">
        <label for="kode_produk" class="form-label">Kode Produk</label>
        <select name="kode_produk" id="kode_produk" class="custom-select">
               <option value="" selected disabled hidden></option>
                @foreach ($kode_produk as $item)
                   <option value="{{ $item->kode_produk }}">{{ $item->kode_produk }}</option>
                @endforeach
               </select>
        </div>
        <div class="col-md-6">
        <label for="kode_pelanggan" class="form-label">Kode Pelanggan</label>
        <select name="kode_pelanggan" id="kode_pelanggan" class="custom-select">
                <option value="" selected disabled hidden></option>
                @foreach ($kode_pelanggan as $item)
                   <option value="{{ $item->kode_pelanggan }}">{{ $item->kode_pelanggan }}</option>
                @endforeach
               </select>  
        </div>
        <div class="col-md-6">
        <label for="tanggal_penjualan" class="form-label">Tanggal Penjualan</label>
                <input type="date" name="tanggal_penjualan" class="form-control">
        </div>
        <div class="col-md-6">
        <label for="jumlah" class="form-label">Jumlah</label>
                <input type="number" name="jumlah" class="form-control">
        </div>
        <div class="col-md-6">
        <label for="total_harga" class="form-label">Total Harga</label>
                <input type="number" name="total harga" class="form-control">
        </div>
            <div class="col-6 mt-5 px-4">
                <a href="{{ route('penjualans')}}" class="btn btn-primary">Back</a>
            </div>
            <div class="col-6 mt-5 justify-content-end d-flex px-4">
                <button type="submit" class="btn btn-success">Submit</button>
            </div>
    </form>
</main>
@endsection
