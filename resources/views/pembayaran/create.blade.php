@extends('layouts.app')

@section('title', '')

@section('contents')

<main
    class="container border border-4 border-top-0 border-bottom-0 border-dark-subtle
    rounded-5 px-5 py-4 w-75 mx-auto mt-5" style="height: 600px;">
    <h1 class="">Add Pembayaran</h1>
    <hr />
    <form class="row g-3 w-75 mx-auto mt-5" action="{{ route('pembayarans.store') }}" method="POST" autocomplete="off" enctype="multipart/form-data">
        @csrf
        <div class="col-md-6">
        <label for="kode_pembayaran" class="form-label">Kode Pembayaran</label>
                <input type="text" name="kode_pembayaran" class="form-control">
        </div>
        <div class="col-md-6">
        <label for="kode_penjualan" class="form-label">Kode Penjualan</label>
        <select name="kode_penjualan" id="kode_penjualan" class="custom-select">
                <option value="" selected disabled hidden></option>
                @foreach ($kode_penjualan as $item)
                   <option value="{{ $item->kode_penjualan }}">{{ $item->kode_penjualan }}</option>
                @endforeach
               </select>
        </div>
        <div class="col-md-6">
        <label for="tanggal_pembayaran" class="form-label">Tanggal Pembayaran</label>
                <input type="date" name="tanggal_pembayaran" class="form-control">
        </div>
        <div class="col-md-6">
        <label for="jumlah_pembayaran" class="form-label">Jumlah Pembayaran</label>
                <input type="number" name="jumlah_pembayaran" class="form-control">
        </div>
        <div class="col-md-10">
        <label for="metode_pembayaran" class="form-label">Metode Pembayaran</label>
                <input type="text" name="metode_pembayaran" class="form-control">
        </div>
        <div class="col-5 mt-5 px-4">
           <a href="{{ route('pembayarans')}}" class="btn btn-primary">Back</a>
        </div>
        <div class="col-6 mt-5 justify-content-end d-flex px-4">
           <button type="submit" class="btn btn-success">Submit</button>
        </div>
    </form>
</main>
@endsection
