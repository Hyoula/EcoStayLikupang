@extends('layout.template')

@section('css')
    <style>
        /* #map{ height: 500px; } */

        .fixed-size-img {
            width: 100%; /* Atur lebar gambar */
            height: 220px; /* Atur tinggi gambar */
            object-fit: cover; /* Pastikan gambar sesuai dengan ukuran kontainer tanpa merusak rasio aspek */
            overflow: hidden; /* Sembunyikan bagian gambar yang melampaui kontainer */
        }
    </style>
@endsection

@section('judul','Tanaman Herbal')
@section('desc','Informasi Tanaman Herbal yang Tersebar di Desa Marinsow')

@section('content')
    <div class="container-xxl py-5">
        <div class="container">
            <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
                <h6 class="section-title bg-white text-center text-primary px-3">List</h6>
                <h1 class="mb-5">Herbal Plant in Marinsow</h1>
            </div>
            <div class="row g-4 justify-content-center">
                @foreach($therbal as $herbal)
                <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="package-item">
                        <div class="overflow-hidden position-relative">
                            <img class="img-fluid fixed-size-img" src="{{ $herbal->getImageAsset() }}" alt="">
                        </div>
                        <div class="d-flex border-bottom">
                        </div>
                        <div class="text-center p-4">
                            <h3 class="mb-0">{{ $herbal->name }}</h3>
                            <div class="mb-3">
                            </div>
                            <p>{{ $herbal->desc }}</p>
                            <div class="d-flex justify-content-center mb-2">
                                <a href="{{ route('detail-therbal', $herbal->slug) }}" class="btn btn-sm btn-primary px-3 border-end" style="border-radius: 30px 30 30 90px;">Read More</a>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="container-xxl py-5 wow fadeInUp" data-wow-delay="0.1s">
        <div class="container">
            <div class="text-center">
                <h6 class="section-title bg-white text-center text-primary px-3">Partner</h6>
                <h1 class="mb-5">Kolaborasi Partner Kami</h1>
            </div>
            <div class="owl-carousel testimonial-carousel position-relative">
                @foreach($kolab as $kol)
                <div class="testimonial-item bg-white text-center border p-4">
                    <h5 class="mb-0">{{ $kol->name }}</h5>
                    <p>{{ $kol->alamat }}</p>
                    <p class="mb-0">{{ $kol->desc }}</p>
                    <div class="d-flex justify-content-center my-2">
                        <a href="{{ route('detail-kolab', $kol->slug) }}" class="btn btn-outline-dark px-3" style="border-radius: 30px 30 30 90px;">Read More</a>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
@endsection


