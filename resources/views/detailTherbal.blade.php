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

@section('judul','Detail Tanaman Herbal')

@section('content')
<div class="container my-4">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">Gambar</div>
                <div class="card-body">
                    <img class="img-fluid fixed-size-img " src="{{ $therbal->getImageAsset() }}" alt="">
                </div>
            </div>
        </div>
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">Detail : {{ $therbal->name }}</div>
                <div class="card-body">
                    <p>
                    <h4><strong>Nama :</strong> {{ $therbal->name }}</h4>
                    </p>

                    <p>
                    <h5><strong>Informasi :</strong></h5>
                    <p>{!! $therbal->description !!}</p>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('javascript')

@endpush
