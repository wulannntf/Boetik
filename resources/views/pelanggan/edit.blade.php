@extends('layouts.app')

@section('title', '')

@section('contents')
<main
    class="container border border-4 border-top-0 border-bottom-0 border-dark-subtle
    rounded-5 px-5 py-4 w-75 mx-auto mt-5" style="height: 600px;">
    <h1 class="">Edit Pelanggan</h1>
    <hr />
    <form class="row g-3 w-75 mx-auto mt-5" action="{{ route('pelanggans.update', $pelanggan->id) }}" method="POST">
        @csrf
        @method('PUT')
            <div class="col-md-6">
                <label class="form-label">Kode Pelanggan</label>
                <input type="text" name="kode_pelanggan" class="form-control" placeholder="kode_pelanggan" value="{{ $pelanggan->kode_pelangggan }}" >
            </div>
            <div class="col-md-6">
                <label class="form-label">Nama Pelanggan</label>
                <input type="text" name="nama_pelanggan" class="form-control" placeholder="nama_pelanggan" value="{{ $pelanggan->nama_pelanggan }}" >
            </div>
            <div class="col-md-6">
                <label class="form-label">Alamat</label>
                <input type="text" name="alamat" class="form-control" placeholder="alamat" value="{{ $pelanggan->alamat }}" >
            </div>
            <div class="col-md-6">
                <label class="form-label">Nomor Telepon</label>
                <input type="number" name="nomor_telepon" class="form-control" placeholder="nomor_telepon" value="{{ $pelanggan->nomor_telepon}}" >
            </div>

            <div class="col-5 mt-5 px-4">
               <a href="{{ route('pelanggans')}}" class="btn btn-primary">Back</a>
            </div>
            <div class="col-6 mt-5 justify-content-end d-flex px-4">
            <div class="d-grid">
                <button class="btn btn-success">Update</button>
            </div>
        </div>
    </form>
</main>
@endsection
