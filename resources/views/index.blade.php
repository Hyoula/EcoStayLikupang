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

@section('judul','Nikmati Liburan Anda')
@section('desc','Bersama Kami, Hemat, Aman, Praktis, dan Memberikan Pelayana Terbaik')

@section('content')

    <!-- About Start -->
    <div class="container-xxl py-5">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.1s" style="min-height: 400px;">
                    <div class="position-relative h-100">
                        <img class="img-fluid position-absolute w-100 h-100" src="img/package-2.jpg" alt="" style="object-fit: cover;">
                    </div>
                </div>
                <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.3s">
                    <h6 class="section-title bg-white text-start text-primary pe-3">Tentang Kami</h6>
                    <h1 class="mb-4">Mengenal <span class="text-primary">Desa Marinsow</span>, Likupang Timur</h1>
                    <p class="mb-4">Selamat datang di Desa Marinsow, sebuah desa indah yang terletak di Likupang Timur, Kabupaten Minahasa Utara, Provinsi Sulawesi Utara. Desa Marinsow adalah salah satu destinasi super prioritas yang menawarkan pemandangan alam yang memukau dan suasana yang tenang, jauh dari hiruk-pikuk kota.</p>
                    {{-- <p class="mb-4">Tempor erat elitr rebum at clita. Diam dolor diam ipsum sit. Aliqu diam amet diam et eos. Clita erat ipsum et lorem et sit, sed stet lorem sit clita duo justo magna dolore erat amet</p> --}}
                    <div class="row gy-2 gx-4 mb-4">
                        <div class="col-sm-6">
                            <p class="mb-0"><i class="fa fa-arrow-right text-primary me-2"></i>Keindahan Pantai</p>
                        </div>
                        <div class="col-sm-6">
                            <p class="mb-0"><i class="fa fa-arrow-right text-primary me-2"></i>Potensi Wisata Bahari</p>
                        </div>
                        <div class="col-sm-6">
                            <p class="mb-0"><i class="fa fa-arrow-right text-primary me-2"></i>Kawasan Ekonomi Khusus</p>
                        </div>
                        <div class="col-sm-6">
                            <p class="mb-0"><i class="fa fa-arrow-right text-primary me-2"></i>Aksesibilitas Terjangkau</p>
                        </div>
                        <div class="col-sm-6">
                            <p class="mb-0"><i class="fa fa-arrow-right text-primary me-2"></i>Keanekaragaman Budaya dan Kearifan Lokal</p>
                        </div>
                        <div class="col-sm-6">
                            <p class="mb-0"><i class="fa fa-arrow-right text-primary me-2"></i>Kuliner Lokal</p>
                        </div>
                    </div>
                    <a class="btn btn-primary py-3 px-5 mt-2" href="about">Baca Selengkapnya</a>
                </div>
            </div>
        </div>
    </div>
    <!-- About End -->


    <!-- Service Start -->
    <div class="container-xxl py-5">
        <div class="container">
            <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
                <h6 class="section-title bg-white text-center text-primary px-3">Services</h6>
                <h1 class="mb-5">Pelayanan Kami</h1>
            </div>
            <div class="row g-4 justify-content-center">
                <div class="col-lg-3 col-sm-6 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="service-item rounded pt-3">
                        <div class="p-4">
                            <i class="fa fa-3x fa-globe text-primary mb-4"></i>
                            <h6>HomeStay Ramah Lingkungan</h6>
                            <p>Menawarkan pengalaman menginap yang nyaman dan berkelanjutan terhadap pelestarian lingkungan.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6 wow fadeInUp" data-wow-delay="0.3s">
                    <div class="service-item rounded pt-3">
                        <div class="p-4">
                            <i class="fa fa-3x fa-user text-primary mb-4"></i>
                            <h6>Pengalaman Budaya Lokal</h6>
                            <p>Memberikan kesempatan unik bagi pengunjung untuk merasakan kehidupan sehari-hari dan tradisi masyarakat setempat.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6 wow fadeInUp" data-wow-delay="0.5s">
                    <div class="service-item rounded pt-3">
                        <div class="p-4">
                            <i class="fa fa-3x fa-cog text-primary mb-4"></i>
                            <h6>Edukasi Lingkungan Hidup</h6>
                            <p>Memberikan edukasi untuk meningkatkan kesadaran dan pemahaman tentang pentingnya pelestarian lingkungan.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Service End -->


    <!-- Destination Start -->
    <div class="container-xxl py-5 destination">
        <div class="container">
            <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
                <h6 class="section-title bg-white text-center text-primary px-3">Destinasi</h6>
                <h1 class="mb-5">Destinasi Populer</h1>
            </div>
            <div class="row g-3">
                <div class="col-lg-7 col-md-6">
                    <div class="row g-3">
                        <div class="col-lg-12 col-md-12 wow zoomIn" data-wow-delay="0.1s">
                            <a class="position-relative d-block overflow-hidden" href="">
                                <img class="img-fluid" src="img/ini1.jpg" alt="">
                                {{-- <div class="bg-white text-danger fw-bold position-absolute top-0 start-0 m-3 py-1 px-2">30% OFF</div> --}}
                                <div class="bg-white text-primary fw-bold position-absolute bottom-0 end-0 m-3 py-1 px-2">Pantai Marinsow</div>
                            </a>
                        </div>
                        <div class="col-lg-6 col-md-12 wow zoomIn" data-wow-delay="0.3s">
                            <a class="position-relative d-block overflow-hidden" href="">
                                <img class="img-fluid" src="img/ini2-2.jpg" alt="">
                                {{-- <div class="bg-white text-danger fw-bold position-absolute top-0 start-0 m-3 py-1 px-2">25% OFF</div> --}}
                                <div class="bg-white text-primary fw-bold position-absolute bottom-0 end-0 m-3 py-1 px-2">Pantai Paal</div>
                            </a>
                        </div>
                        <div class="col-lg-6 col-md-12 wow zoomIn" data-wow-delay="0.5s">
                            <a class="position-relative d-block overflow-hidden" href="">
                                <img class="img-fluid" src="img/ini3.jpg" alt="">
                                {{-- <div class="bg-white text-danger fw-bold position-absolute top-0 start-0 m-3 py-1 px-2">35% OFF</div> --}}
                                <div class="bg-white text-primary fw-bold position-absolute bottom-0 end-0 m-3 py-1 px-2">Bukit</div>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-5 col-md-6 wow zoomIn" data-wow-delay="0.7s" style="min-height: 350px;">
                    <a class="position-relative d-block h-100 overflow-hidden" href="">
                        <img class="img-fluid position-absolute w-100 h-100" src="img/ini4.jpg" alt="" style="object-fit: cover;">
                        {{-- <div class="bg-white text-danger fw-bold position-absolute top-0 start-0 m-3 py-1 px-2">20% OFF</div> --}}
                        <div class="bg-white text-primary fw-bold position-absolute bottom-0 end-0 m-3 py-1 px-2">Wisata Bawah Laut</div>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <!-- Destination Start -->


    <!-- Package Start -->
    <div class="container-xxl py-5">
        <div class="container">
            <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
                <h6 class="section-title bg-white text-center text-primary px-3">Homestay</h6>
                <h1 class="mb-5">Penginapan Homestay</h1>
            </div>
            <div class="row g-4 justify-content-left">
                @foreach($spot as $sp)
                <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="package-item">
                        <div class="overflow-hidden">
                            <img class="img-fluid fixed-size-img"  src="{{ $sp->getImageAsset() }}" alt="">
                        </div>
                        <div class="text-center p-4">
                            <h3 class="">{{ $sp->name }}</h3>
                            <p class="mb-0">Nama Pengelola:</p>
                            <p>{{ $sp->pemilik }}</p>

                            {{-- <div class="d-flex justify-content-center mb-2">
                                <a href="{{ route('detail-spot',$sp->slug) }}" class="btn btn-sm btn-primary px-3 border-end" style="border-radius: 30px 30px 30px 30px;">Detail Homestay</a>
                            </div> --}}
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            <div class="row g-4 justify-content-center mt-3">
                <div class="d-flex justify-content-center mb-2">
                    <a href="{{ route('homes') }}" class="btn btn-sm btn-primary px-3 border-end" style="border-radius: 30px 30px 30px 30px;">Lihat Lainnya</a>
                </div>
            </div>
        </div>
    </div>
    <!-- Package End -->


    <!-- Booking Start -->
    <div class="container-xxl py-5 wow fadeInUp" data-wow-delay="0.1s">
        <div class="container">
            <div class="booking p-5">
                <div class="row g-5 align-items-center">
                    <div class="col-md-6 text-white">
                        <h6 class="text-white text-uppercase">Message</h6>
                        <h1 class="text-white mb-4">Kirim Pesan</h1>
                        <p class="mb-4">Silakan kirim pesan jika Anda memiliki pertanyaan atau memerlukan bantuan. Kami siap membantu Anda.</p>
                        <a class="btn btn-outline-light py-3 px-5 mt-2" href="">Read More</a>
                    </div>
                    <div class="col-md-6">
                        <h1 class="text-white mb-4">Pertanyaan, Saran, dan Masukan</h1>
                        <form action="{{ route('send.message') }}" method="POST">
                            @csrf
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="text" class="form-control bg-transparent" id="name" name="name" placeholder="Your Name" required>
                                        <label for="name">Nama Anda</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="email" class="form-control bg-transparent" id="email" name="email" placeholder="Your Email" required>
                                        <label for="email">Email Anda</label>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-floating">
                                        <textarea class="form-control bg-transparent" placeholder="Special Request" id="message" name="message" style="height: 100px" required></textarea>
                                        <label for="message">Pesan</label>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <button class="btn btn-outline-light w-100 py-3" type="submit">Kirim</button>
                                </div>
                            </div>
                        </form>
                        @if (session('success'))
                            <div class="alert alert-success mt-3">
                                {{ session('success') }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Booking End -->

    <!-- Booking Start -->


    <!-- Process Start -->
    <div class="container-xxl py-5">
        <div class="container">
            <div class="text-center pb-4 wow fadeInUp" data-wow-delay="0.1s">
                <h6 class="section-title bg-white text-center text-primary px-3">Process</h6>
                <h1 class="mb-5">3 Langkah Mudah</h1>
            </div>
            <div class="row gy-5 gx-4 justify-content-center">
                <div class="col-lg-4 col-sm-6 text-center pt-4 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="position-relative border border-primary pt-5 pb-4 px-4">
                        <div class="d-inline-flex align-items-center justify-content-center bg-primary rounded-circle position-absolute top-0 start-50 translate-middle shadow" style="width: 100px; height: 100px;">
                            <i class="fa fa-search fa-3x text-white"></i>
                        </div>
                        <h5 class="mt-4">Mendapatkan Informasi Homestay</h5>
                        <hr class="w-25 mx-auto bg-primary mb-1">
                        <hr class="w-50 mx-auto bg-primary mt-0">
                        <p class="mb-0">Setiap homestay dilengkapi dengan informasi lengkap untuk membantu Anda memilih tempat yang paling sesuai.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-sm-6 text-center pt-4 wow fadeInUp" data-wow-delay="0.3s">
                    <div class="position-relative border border-primary pt-5 pb-4 px-4">
                        <div class="d-inline-flex align-items-center justify-content-center bg-primary rounded-circle position-absolute top-0 start-50 translate-middle shadow" style="width: 100px; height: 100px;">
                            <i class="fa fa-home fa-3x text-white"></i>
                        </div>
                        <h5 class="mt-4">Memilih Destinasi Homestay</h5>
                        <hr class="w-25 mx-auto bg-primary mb-1">
                        <hr class="w-50 mx-auto bg-primary mt-0">
                        <p class="mb-0">Telusuri berbagai pilihan homestay yang tersedia di Desa Marinsow melalui sistem persebaran homestay berbasis web kami</p>
                    </div>
                </div>
                <div class="col-lg-4 col-sm-6 text-center pt-4 wow fadeInUp" data-wow-delay="0.5s">
                    <div class="position-relative border border-primary pt-5 pb-4 px-4">
                        <div class="d-inline-flex align-items-center justify-content-center bg-primary rounded-circle position-absolute top-0 start-50 translate-middle shadow" style="width: 100px; height: 100px;">
                            <i class="fa fa-phone fa-3x text-white"></i>
                        </div>
                        <h5 class="mt-4">Menghubungi Pemilik Homestay</h5>
                        <hr class="w-25 mx-auto bg-primary mb-1">
                        <hr class="w-50 mx-auto bg-primary mt-0">
                        <p class="mb-0">Hubungi pemilik homestay melalui kontak yang tersedia untuk mengkonfirmasi ketersediaan dan detail kedatangan Anda.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Process Start -->

    <div class="container-xxl py-5 wow fadeInUp" data-wow-delay="0.1s">
        <div class="container">
            <div class="text-center">
                <h6 class="section-title bg-white text-center text-primary px-3">Testimoni</h6>
                <h1 class="mb-5">Kata Pengunjung Kami!!!</h1>
            </div>
            <div class="owl-carousel testimonial-carousel position-relative">
                @foreach($testimonials as $testimonial)
                    @if($testimonial->is_active)
                        <div class="testimonial-item bg-white text-center border p-4">
                            <h5 class="mb-2">{{ $testimonial->name }}</h5>
                            {{-- <p>{{ $testimonial->email }}</p> --}}
                            <p class="mb-0">{{ $testimonial->message }}</p>
                        </div>
                    @endif
                @endforeach
            </div>
        </div>
    </div>
    <!-- Testimonial End -->
@endsection
