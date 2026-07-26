@extends('layouts.app')

@section('title', '')

@section('contents')

<main
    class="container border border-4 border-top-4 border-bottom-5 border-dark-subtle
    rounded-5 px-5 py-4 w-75 mx-auto mt-5" style="height: 600px;">
    <h1 class="">Add pelanggan</h1>
    <hr />
    <form class="row g-3 w-75 mx-auto mt-5" action="{{ route('pelanggans.store') }}" method="POST" autocomplete="off" enctype="multipart/form-data">
        @csrf
        <div class="col-md-6">
        <label for="kode_pelanggan" class="form-label">Kode Pelanggan</label>
                <input type="text" name="kode_pelanggan" class="form-control">
        </div>
        <div class="col-md-6">
        <label for="nama_pelanggan" class="form-label">Nama Pelanggan</label>
                <input type="text" name="nama_pelanggan" class="form-control">
        </div>
        <div class="col-md-6">
        <label for="alamat" class="form-label">Alamat</label>
                <input type="text" name="alamat" class="form-control">
        </div>
        <div class="col-md-6">
        <label for="Nomor_telepon" class="form-label">Nomer Telepon</label>
                <input type="number" name="nomor_telepon" class="form-control">
        </div>
        <div class="col-5 mt-5 px-4">
           <a href="{{ route('pelanggans')}}" class="btn btn-primary">Back</a>
        </div>  
        <div class="col-6 mt-5 justify-content-end d-px-4">
           <button type="submit" class="btn btn-success">Submit</button>
        </div>
    </form>
</main>
@endsection
