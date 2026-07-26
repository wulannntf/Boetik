@extends('layouts.app')

@section('title', '')

@section('contents')
    <div class="d-flex align-items-center justify-content-between">
        <h1 class="mb-0">Daftar penjualan</h1>
        <form action="{{ route('penjualans') }}" method="GET" class="d-flex">
            <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Search...">
            <button type="submit" class="btn btn-success text-light ml-2">Search</button>
        </form>
        <a href="{{ route('penjualans.create') }}" class="btn btn-success">Add Penjualan</a>
    </div>
    <hr />
    @if(Session::has('success'))
        <div class="alert alert-success" role="alert">
            {{ Session::get('success') }}
        </div>
    @endif
    <table class="table table-hover rounded-5 table-bordered w-100 mx-auto mt-5 text-center">
        <thead class="table-success">
            <tr>
                <th>No</th>
                <th>Kode Penjualan</th>
                <th>Kode Produk</th>
                <th>Kode Pelanggan</th>
                <th>Tanggal</th>
                <th>Jumlah</th>
                <th>Total Harga</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @if($data->count() > 0)
                @foreach($data as $item)
                    <tr>
                        <td class="align-middle">{{ $loop->iteration }}</td>
                        <td class="align-middle">{{ $item->kode_penjualan }}</td>
                        <td class="align-middle">{{ $item->kode_produk }}</td>
                        <td class="align-middle">{{ $item->kode_pelanggan }}</td>
                        <td class="align-middle">{{ $item->tanggal_penjualan }}</td>
                        <td class="align-middle">{{ $item->jumlah }}</td>
                        <td class="align-middle">{{ $item->total_harga }}</td>
                        <td class="align-middle">
                            <div class="btn-group" role="group" aria-label="Basic example" style="display: flex; gap:5px;">
                                <a href="{{ route('penjualans.show', $item->id) }}" type="button" class="btn btn-secondary">Detail</a>
                                <a href="{{ route('penjualans.edit', $item->id)}}" type="button" class="btn btn-warning">Edit</a>
                                <form action="{{ route('penjualans.destroy', $item->id) }}" method="POST" type="button" class="btn btn-danger p-0" onsubmit="return confirm('Delete?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger m-0">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            @else
                <tr>
                    <td class="text-center" colspan="5">Penjualan Tidak Teredia</td>
                </tr>
            @endif
        </tbody>
    </table>
@endsection
