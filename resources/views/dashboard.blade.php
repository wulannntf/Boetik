@extends('layouts.app')
  
@section('title', '')
  
@section('contents')
 
<div class="container"></div>
   <h4 class="mt-5">Produk</h4>
   <table style="width: 100%; border-collapse:collapse;">
    <tr>
      <td style="text-align: center; ">
     <div class="content mt-3 d-flex flex-lg-wrap gap-5 mb-5">
                <div class="card" style="width:220px;">
                    <div class="card-header m-auto" style="height:100%;width:100%;">
                        <img src="{{ asset('images/dress.jpg') }}" alt=""
                            style="width: 100%;height:200px; object-fit: cover; padding:0;">
                    </div>
                    <div class="card-body">
                        <h5 style="margin: 0;">Dress</h5>
                        <h6>Kode Produk : P001</h6>
                    </div>
                    <div class="card-footer align-items-center">
                        <p class="m-0" style="font-size: 16px; font-weight:600;"><span>IDR
                            </span>100.000</p>
                    </div>
                </div>
        </div>
        </td>
        <td style="text-align: center;">
          <div class="content mt-3 d-flex flex-lg-wrap gap-5 mb-5">
                <div class="card" style="width:220px;">
                    <div class="card-header m-auto" style="height:100%;width:100%;">
                        <img src="{{ asset('images/kemeja.jpg') }}" alt=""
                            style="width: 100%;height:200px; object-fit: cover; padding:0;">
                    </div>
                    <div class="card-body">
                        <h5 style="margin: 0;">Kemeja Pria</h5>
                        <h6>Kode Produk : P002</h6>
                    </div>
                    <div class="card-footer align-items-center">
                        <p class="m-0" style="font-size: 16px; font-weight:600;"><span>IDR
                            </span>100.000</p>
                    </div>
                </div>
    </div>
    </td>
        <td style="text-align: center;">
          <div class="content mt-3 d-flex flex-lg-wrap gap-5 mb-5">
                <div class="card" style="width:220px;">
                    <div class="card-header m-auto" style="height:100%;width:100%;">
                        <img src="{{ asset('images/jacket.jpg') }}" alt=""
                            style="width: 100%;height:200px; object-fit: cover; padding:0;">
                    </div>
                    <div class="card-body">
                        <h5 style="margin: 0;">Jacket Wanita</h5>
                        <h6>Kode Produk : P003</h6>
                    </div>
                    <div class="card-footer align-items-center">
                        <p class="m-0" style="font-size: 16px; font-weight:600;"><span>IDR
                            </span>200.000</p>
                    </div>
                </div>
    </div>
    </td>
        <td style="text-align: center;">
          <div class="content mt-3 d-flex flex-lg-wrap gap-5 mb-5">
                <div class="card" style="width:220px;">
                    <div class="card-header m-auto" style="height:100%;width:100%;">
                        <img src="{{ asset('images/jaket-pria.jpg') }}" alt=""
                            style="width: 100%;height:200px; object-fit: cover; padding:0;">
                    </div>
                    <div class="card-body">
                        <h5 style="margin: 0;">Jacket Pria</h5>
                        <h6>Kode Produk : P004</h6>
                    </div>
                    <div class="card-footer align-items-center">
                        <p class="m-0" style="font-size: 16px; font-weight:600;"><span>IDR
                            </span>200.000</p>
                    </div>
                </div>
    </div>
    </td>
  </tr>
</table>

@endsection