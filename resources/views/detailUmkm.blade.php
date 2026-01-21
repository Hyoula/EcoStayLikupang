@extends('layout.template')

@section('css')
    <style>
        html,
        body {
            height: 100%;
            margin: 0;
        }
        .fixed-size-img {
            width: 100%; /* Atur lebar gambar */
            height: 420px; /* Atur tinggi gambar */
            object-fit: cover; /* Pastikan gambar sesuai dengan ukuran kontainer tanpa merusak rasio aspek */
            overflow: hidden; /* Sembunyikan bagian gambar yang melampaui kontainer */
        }
    </style>
@endsection

@section('judul','Detail Produk Usaha')

@section('content')
<div class="container my-4">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">Gambar</div>
                <div class="card-body">
                    <img class="img-fluid fixed-size-img " src="{{ $umkm->getImageAsset() }}" alt="">
                </div>
            </div>
        </div>
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Detail Homestay : {{ $umkm->name }}</div>
                <div class="card-body">
                    <p>
                    <h4><strong>Nama :</strong> {{ $umkm->name }}</h4>
                    </p>

                    <p>
                    <h5><strong>Informasi :</strong></h5>
                    <p>{!! $umkm->description !!}</p>
                    </p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">Kontak Person</div>
                <div class="card-body">
                    <p>
                    <h5>Kontak</h5>
                    <p class="mb-4">Informasi Produk atau Usaha Masyarakat.</p>
                    </p>

                    <div class="d-flex align-items-center mb-4">
                        <div class="d-flex align-items-center justify-content-center flex-shrink-0 bg-primary" style="width: 50px; height: 50px;">
                            <i class="fa fa-location-arrow text-white"></i>
                        </div>
                        <div class="ms-3">
                            <h5 class="text-primary">Alamat</h5>
                            <p class="mb-0">{{ $umkm->alamat }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('javascript')

@endpush
