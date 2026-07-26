@extends('layouts.app')

@section('title', '')

@section('contents')
    <h1 class="md-0">Detail Pembayaran</h1>
    <hr />
    <div class="row">
        <div class="col md-3">
            <label class="form-label">Kode Pembayaran</label>
            <input type="text" name="kode_pembayaran" class="form-control" placeholder="kode_pembayaran" value="{{ $pembayaran->kode_pembayaran }}" readonly>
        </div>
        <div class="col md-3">
            <label class="form-label">Kode Penjualan</label>
            <input type="text" name="kode_penjualan" class="form-control" placeholder="kode_penjualan" value="{{ $pembayaran->kode_penjualan }}" readonly>
        </div>
        <div class="col md-3">
            <label class="form-label">Tanggal Pembayaran</label>
            <input type="date" name="tanggal_pembayaran" class="form-control" placeholder="" value="{{ $pembayaran->tanggal_pembayaran }}" readonly>
        </div>
    </div>
    <div class="row">
        <div class="col md-3">
            <label class="form-label">Jumlah Pembayaran</label>
            <input type="text" name="jumlah_pembayaran" class="form-control" placeholder="jumlah Code" value="{{ $pembayaran->jumlah_pembayaran }}" readonly>
        </div>
    </div>
    <div class="row">
        <div class="col md-3">
            <label class="form-label">Metode Pembayaran</label>
            <input type="text" name="metode_pembayaran" class="form-control" placeholder="total harga" value="{{ $pembayaran->metode_pembayaran}}" readonly>
        </div>
    </div>
    <div class="row">
        <div class="col md-3">
            <label class="form-label">Created At</label>
            <input type="text" name="created_at" class="form-control" placeholder="Created At" value="{{ $pembayaran->created_at }}" readonly>
        </div>
        <div class="col md-3">
            <label class="form-label">Updated At</label>
            <input type="text" name="updated_at" class="form-control" placeholder="Updated At" value="{{ $pembayaran->updated_at }}" readonly>
        </div>
    </div>

    <div class="col-5 mt-5 px-4">
           <a href="{{ route('pembayarans')}}" class="btn btn-primary">Back</a>
    </div>
@endsection
