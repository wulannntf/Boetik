@extends('layouts.app')

@section('title', '')

@section('contents')
    <h1 class="mb-0">Detail Pelanggan</h1>
    <hr />
    <div class="row">
        <div class="col mb-6">
            <label class="form-label">Kode Pelanggan</label>
            <input type="text" name="kode_pelaanggan" class="form-control" placeholder="kode_pelanggan" value="{{ $pelanggan->kode_pelanggan }}" readonly>
        </div>
        <div class="col mb-6">
            <label class="form-label">Nama Pelanggan</label>
            <input type="text" name="nama_pelanggan" class="form-control" placeholder="nama_pelanggan" value="{{ $pelanggan->nama_pelanggan }}" readonly>
        </div>
    </div>
    <div class="row">
        <div class="col mb-">
            <label class="form-label">Alamat</label>
            <input type="text" name="alamat" class="form-control" placeholder="pelanggan Code" value="{{ $pelanggan->alamat }}" readonly>
        </div>
    </div>
    <div class="row">
        <div class="col mb-3">
            <label class="form-label">Nomor Telepon</label>
            <input type="text" name="nomor_telepon" class="form-control" placeholder="nomor_telepon" value="{{ $pelanggan->nomor_telepon}}" readonly>
        </div>
    </div>
    <div class="row">
        <div class="col mb-3">
            <label class="form-label">Created At</label>
            <input type="text" name="created_at" class="form-control" placeholder="Created At" value="{{ $pelanggan->created_at }}" readonly>
        </div>
        <div class="col mb-3">
            <label class="form-label">Updated At</label>
            <input type="text" name="updated_at" class="form-control" placeholder="Updated At" value="{{ $pelanggan->updated_at }}" readonly>
        </div>
    </div>

    <div class="col-5 mt-5 px-4">
           <a href="{{ route('pelanggans')}}" class="btn btn-primary">Back</a>
        </div>
@endsection
