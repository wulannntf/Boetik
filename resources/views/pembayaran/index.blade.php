@extends('layouts.app')

@section('title', '')

@section('contents')
    <div class="d-flex align-items-center justify-content-between">
        <h1 class="mb-0">Daftar Pembayaran</h1>
        <form action="{{ route('pembayarans') }}" method="GET" class="d-flex">
            <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Search...">
            <button type="submit" class="btn btn-success text-light ml-2">Search</button>
        </form>
        <a href="{{ route('pembayarans.create') }}" class="btn btn-success">Add Pembayaran</a>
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
                <th>Kode Pembayaran</th>
                <th>Kode Penjualan</th>
                <th>Tanggal</th>
                <th>Jumlah</th>
                <th>Metode Pembayaran</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @if($pembayaran->count() > 0)
                @foreach($pembayaran as $item)
                    <tr>
                        <td class="align-middle">{{ $loop->iteration }}</td>
                        <td class="align-middle">{{ $item->kode_pembayaran }}</td>
                        <td class="align-middle">{{ $item->kode_penjualan }}</td>
                        <td class="align-middle">{{ $item->tanggal_pembayaran }}</td>
                        <td class="align-middle">{{ $item->jumlah_pembayaran }}</td>
                        <td class="align-middle">{{ $item->metode_pembayaran }}</td>
                        <td class="align-middle">
                            <div class="btn-group" role="group" aria-label="Basic example" style="display: flex; gap:5px;">
                                <a href="{{ route('pembayarans.show', $item->id) }}" type="button" class="btn btn-secondary">Detail</a>
                                <a href="{{ route('pembayarans.edit', $item->id)}}" type="button" class="btn btn-warning">Edit</a>
                                <form action="{{ route('pembayarans.destroy', $item->id) }}" method="POST" type="button" class="btn btn-danger p-0" onsubmit="return confirm('Delete?')">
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
                    <td class="text-center" colspan="5">Pembayaran tidak teredia</td>
                </tr>
            @endif
        </tbody>
    </table>
@endsection
