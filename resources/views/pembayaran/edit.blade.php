@extends('layouts.app')

@section('title', '')

@section('contents')
<main
    class="container border border-4 border-top-0 border-bottom-0 border-dark-subtle
    rounded-5 px-5 py-4 w-75 mx-auto mt-5" style="height: 600px;">
    <h1 class="">Edit Pembayaran</h1>
    <hr />
    <form class="row g-3 w-75 mx-auto mt-5" action="{{ route('pembayarans.update', $pembayaran->id) }}" method="POST">
        @csrf
        @method('PUT')
            <div class="col-md-6">
                <label class="form-label">Kode Pembayaran</label>
                <input type="text" name="kode_pembayaran" class="form-control" placeholder="kode_pembayaran" value="{{ $pembayaran->kode_pembayaran }}" >
            </div>
            <div class="col-md-6">
                <label class="form-label">kode Penjualan</label>
                <input type="text" name="kode_penjualan" class="form-control" placeholder="kode_penjualan" value="{{ $pembayaran->kode_penjualan }}" >
            </div>
            <div class="col-md-6">
                <label class="form-label">Tanggal Pembayaran</label>
                <input type="date" name="tanggal_pembayaran" class="form-control" placeholder="tanggal_pembayaran" value="{{ $pembayaran->tanggal_pembayaran }}" >
            </div>
            <div class="col-md-6>
                <label class="form-label">Jumlah Pembayaran</label>
                <input type="text" name="jumlah_pembayaran" class="form-control" placeholder="jumlah_pembayaran" value="{{ $pembayaran->jumlah_pembayaran }}" >
            </div>
            <div class="col-md-10">
                <label class="form-label">Metode Pembayaran</label>
                <input type="text" name="metode_pembayaran" class="form-control" placeholder="metode_pembayaran" value="{{ $pembayaran->metode_pembayaran}}" >
            </div>

            <div class="col-5 mt-5 px-4">
                <a href="{{ route('pembayarans')}}" class="btn btn-primary">Back</a>
            </div>

            <div class="col-6 mt-5 justify-content-end d-flex px-4">
            <div class="d-grid">
                <button class="btn btn-success">Update</button>
            </div>
        </div>
    </form>
</main>
@endsection
