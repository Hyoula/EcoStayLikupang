<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>EcoStayLikupang</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">

    <!-- Favicon -->
    <link href="img/favicon.ico" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Heebo:wght@400;500;600&family=Nunito:wght@600;700;800&display=swap" rel="stylesheet">

    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="{{ asset('lib/animate/animate.min.css') }}" rel="stylesheet">
    <link href="{{ asset('lib/owlcarousel/assets/owl.carousel.min.css') }}" rel="stylesheet">
    <link href="{{ asset('lib/tempusdominus/css/tempusdominus-bootstrap-4.min.css') }}" rel="stylesheet" />
    <link rel="stylesheet" href="{{ asset('lte/plugins/sweetalert2/sweetalert2.min.css') }}">
    <link rel="stylesheet" href="{{ asset('lte/plugins/toastr/toastr.min.css') }}">
    {{-- <link rel="stylesheet" href="{{ asset('lte/dist/css/adminlte.min.css') }}"> --}}

    <!-- Customized Bootstrap Stylesheet -->
    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">

    <style>

    .fixed-size-logo {
        width: 160px; /* Atur lebar gambar */
        height: auto; /* Atur tinggi gambar */
        object-fit: cover; /* Pastikan gambar sesuai dengan ukuran kontainer tanpa merusak rasio aspek */
        overflow: hidden; /* Sembunyikan bagian gambar yang melampaui kontainer */
    }
    </style>
    @yield('css')

</head>

<body>
    <!-- Spinner Start -->
    <div id="spinner" class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
        <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
            <span class="sr-only">Loading...</span>
        </div>
    </div>
    <!-- Spinner End -->


    {{-- @if (session('success'))
        <div class="alert alert-success" role="alert">
            {{ session('success') }}
        </div>
    @endif --}}

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    <!-- Topbar Start -->
    {{-- <div class="container-fluid bg-dark px-5 d-none d-lg-block">
        <div class="row gx-0">
            <div class="col-lg-8 text-center text-lg-start mb-2 mb-lg-0">
                <div class="d-inline-flex align-items-center" style="height: 45px;">
                    <small class="me-3 text-light"><i class="fa fa-map-marker-alt me-2"></i>123 Street, New York, USA</small>
                    <small class="me-3 text-light"><i class="fa fa-phone-alt me-2"></i>+012 345 6789</small>
                    <small class="text-light"><i class="fa fa-envelope-open me-2"></i>info@example.com</small>
                </div>
            </div>
            <div class="col-lg-4 text-center text-lg-end">
                <div class="d-inline-flex align-items-center" style="height: 45px;">
                    <a class="btn btn-sm btn-outline-light btn-sm-square rounded-circle me-2" href=""><i class="fab fa-twitter fw-normal"></i></a>
                    <a class="btn btn-sm btn-outline-light btn-sm-square rounded-circle me-2" href=""><i class="fab fa-facebook-f fw-normal"></i></a>
                    <a class="btn btn-sm btn-outline-light btn-sm-square rounded-circle me-2" href=""><i class="fab fa-linkedin-in fw-normal"></i></a>
                    <a class="btn btn-sm btn-outline-light btn-sm-square rounded-circle me-2" href=""><i class="fab fa-instagram fw-normal"></i></a>
                    <a class="btn btn-sm btn-outline-light btn-sm-square rounded-circle" href=""><i class="fab fa-youtube fw-normal"></i></a>
                </div>
            </div>
        </div>
    </div> --}}
    <!-- Topbar End -->


    <!-- Navbar & Hero Start -->
    <div class="container-fluid position-relative p-0">
        <nav class="navbar navbar-expand-lg navbar-light px-4 px-lg-5 py-3 py-lg-0">
            <a href="" class="navbar-brand p-0">
                <h3 class="text-primary m-0"><img class="img-fluid fixed-size-logo" src="{{ asset('img/logoo.png') }}" alt=""></h3>
                <!-- <img src="img/logo.png" alt="Logo"> -->
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
                <span class="fa fa-bars"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarCollapse">
                <div class="navbar-nav ms-auto py-0">
                    <a href="/" class="nav-item nav-link {{ set_active('home') }}">Beranda</a>
                    <a href="{{ route('about') }}" class="nav-item nav-link {{ set_active('about') }}">Tentang</a>
                    <a href="{{ route('homes') }}" class="nav-item nav-link {{ set_active('homes') }} {{ set_active('detail-spot') }}">Homestay</a>
                    <a href="{{ route('contact') }}" class="nav-item nav-link {{ set_active('contact') }}">Hubungi Kami</a>
                    <div class="nav-item dropdown">
                        <a href="#" class="nav-link dropdown-toggle {{ set_active('produk-kolab') }} {{ set_active('tanaman-herbal') }} {{ set_active('guidebook') }}" data-bs-toggle="dropdown">Informasi</a>
                        <div class="dropdown-menu m-0">
                            <a href="{{ route('produk-kolab') }}" class="dropdown-item {{ set_active('produk-kolab') }}">Produk & Kolaborasi</a>
                            <a href="{{ route('tanaman-herbal') }}" class="dropdown-item {{ set_active('tanaman-herbal') }}">Tanaman Herbal</a>
                            <a href="{{ route('guidebook') }}" class="dropdown-item {{ set_active('guidebook') }}">Panduan Homestay</a>
                            {{-- <a href="team" class="dropdown-item {{ set_active('team') }}">Travel Guides</a>
                            <a href="testimonial" class="dropdown-item {{ set_active('testimonial') }}">Testimonial</a>
                            <a href="404" class="dropdown-item {{ set_active('404') }}">404 Page</a> --}}
                        </div>
                    </div>
                </div>
            </div>
        </nav>

        <div class="container-fluid bg-primary py-5 mb-5 hero-header">
            <div class="container py-5">
                <div class="row justify-content-center py-5">
                    <div class="col-lg-10 pt-lg-5 mt-lg-5 text-center">
                        <h1 class="display-3 text-white mb-3 animated slideInDown">@yield('judul')</h1>
                        <p class="fs-4 text-white mb-4 animated slideInDown">@yield('desc')</p>
                        <div class="position-relative w-75 mx-auto animated slideInDown">
                            <form action="{{ route('search') }}" method="GET">
                                <input class="form-control border-0 rounded-pill w-100 py-3 ps-4 pe-5" type="text" name="query" placeholder="Cari : [Nama Homestay] [Tanaman Herbal] [Produk]">
                                <button type="submit" class="btn btn-primary py-2 px-3 position-absolute top-0 end-0 me-5" style="margin-top: 7px; border-radius:30px 0px 0px 30px;">Search</button>
                            </form>
                            <button type="button" class="btn btn-outline-primary py-2 px-3 position-absolute top-0 end-0 me-2" style="margin-top: 7px; border-radius:0px 30px 30px 0px" data-bs-toggle="modal" data-bs-target="#qrCodeModal">
                                <i class="fa fa-qrcode"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Navbar & Hero End -->

    <!-- Modal -->
    <div class="modal fade" id="qrCodeModal" tabindex="-1" aria-labelledby="qrCodeModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="qrCodeModalLabel">Pindai QR Code</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12">
                        <div class="card card-primary card-tabs">
                            <div class="card-header p-0 pt-1">
                            <ul class="nav nav-tabs" id="custom-tabs-five-tab" role="tablist">
                                <li class="nav-item">
                                <a class="nav-link active" id="custom-tabs-five-overlay-tab" data-toggle="pill" href="#custom-tabs-five-overlay" role="tab" aria-controls="custom-tabs-five-overlay" aria-selected="true">Pilih Gambar</a>
                                </li>
                                <li class="nav-item">
                                <a class="nav-link" id="custom-tabs-five-overlay-dark-tab" data-toggle="pill" href="#custom-tabs-five-overlay-dark" role="tab" aria-controls="custom-tabs-five-overlay-dark" aria-selected="false">Ambil Gambar</a>
                                </li>
                            </ul>
                            </div>
                            <div class="card-body">
                            <div class="tab-content" id="custom-tabs-five-tabContent">
                                <div class="tab-pane fade show active" id="custom-tabs-five-overlay" role="tabpanel" aria-labelledby="custom-tabs-five-overlay-tab">
                                <div class="overlay-wrapper">
                                    <form action="{{ route('search-qr-image') }}" method="POST" enctype="multipart/form-data">
                                        @csrf
                                        <input type="file" name="qr_image" accept="image/*">
                                        <input type="hidden" name="slug" id="slug-image">
                                        <button type="submit" class="btn btn-primary mt-2">Cari</button>
                                    </form>
                                </div>
                                </div>
                                <div class="tab-pane fade" id="custom-tabs-five-overlay-dark" role="tabpanel" aria-labelledby="custom-tabs-five-overlay-dark-tab">
                                <div class="overlay-wrapper">
                                    <video id="preview"></video>

                                    <form action="{{ route('search-qr') }}" method="POST" id="form">
                                        @csrf
                                        <input type="hidden" name="slug" id="slug-qr">
                                        {{-- <input type="hidden" name="slug" id="slug"> --}}
                                    </form>
                                </div>
                                </div>
                            </div>
                            </div>
                            <!-- /.card -->
                        </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    </div>
                </div>
            </div>
        </div>
    </div>


    @yield('content')


    <!-- Footer Start -->
    <div class="container-fluid bg-dark text-light footer pt-5 mt-5 wow fadeIn" data-wow-delay="0.1s">
        <div class="container py-5">
            <div class="row g-5">
                <div class="col-lg-3 col-md-6">
                    <h4 class="text-white mb-3">Link Halaman</h4>
                    <a class="btn btn-link" href="{{ route('home') }}">Beranda</a>
                    <a class="btn btn-link" href="{{ route('about') }}">Tentang</a>
                    <a class="btn btn-link" href="{{ route('homes') }}">Homestay</a>
                    <a class="btn btn-link" href="{{ route('contact') }}">Hubngi Kami</a>
                    <a class="btn btn-link" href="{{ route('produk-kolab') }}">Produk & Kolaborasi</a>
                    <a class="btn btn-link" href="{{ route('tanaman-herbal') }}">Tanaman Herbal</a>
                    <a class="btn btn-link" href="{{ route('guidebook') }}">Panduan</a>
                </div>
                <div class="col-lg-3 col-md-6">
                    <h4 class="text-white mb-3">Kontak</h4>
                    <p class="mb-2"><i class="fa fa-map-marker-alt me-3"></i>Desa Marinsow, Likupang Timur, Sulawesi Utara</p>
                    {{-- <p class="mb-2"><i class="fa fa-phone-alt me-3"></i>+012 345 67890</p> --}}
                    <p class="mb-2"><i class="fa fa-envelope me-3"></i>ecostaylikupang@gmail.com</p>


                    <h4 class="text-white mb-3 mt-4">Instansi</h4>
                    <div class="col">
                        <div class="row">
                            <div class="col-md-3">
                                <img class="img-fluid" src="img/kemendikbud.png" alt="">
                            </div>
                            <div class="col-8">
                                <img class="img-fluid" src="img/bimaa.png" alt="">
                            </div>
                        </div>
                    </div>
                    {{-- <div class="d-flex pt-2">
                        <a class="btn btn-outline-light btn-social" href=""><i class="fab fa-twitter"></i></a>
                        <a class="btn btn-outline-light btn-social" href=""><i class="fab fa-facebook-f"></i></a>
                        <a class="btn btn-outline-light btn-social" href=""><i class="fab fa-youtube"></i></a>
                        <a class="btn btn-outline-light btn-social" href=""><i class="fab fa-linkedin-in"></i></a>
                    </div> --}}
                </div>
                <div class="col-lg-3 col-md-6">
                    <h4 class="text-white mb-3">Galeri</h4>
                    <div class="row g-2 pt-2">
                        <div class="col-4">
                            <img class="img-fluid bg-light p-1" src="img/ini2.jpg" alt="">
                        </div>
                        <div class="col-4">
                            <img class="img-fluid bg-light p-1" src="img/hm3.png" alt="">
                        </div>
                        <div class="col-4">
                            <img class="img-fluid bg-light p-1" src="img/destination-3.jpg" alt="">
                        </div>
                        <div class="col-4">
                            <img class="img-fluid bg-light p-1" src="img/ini1.jpg" alt="">
                        </div>
                        <div class="col-4">
                            <img class="img-fluid bg-light p-1" src="img/ini3.jpg" alt="">
                        </div>
                        <div class="col-4">
                            <img class="img-fluid bg-light p-1" src="img/package-2.jpg" alt="">
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <h4 class="text-white mb-3">Informasi</h4>
                    <p>Gunakan data yang anda dapatkan dengan bijak.</p><br>
                    <a href="login" class=" py-2">Login sebagai Admin</a>
                    {{-- <div class="position-relative mx-auto" style="max-width: 400px;">
                        <input class="form-control border-primary w-100 py-3 ps-4 pe-5" type="text" placeholder="Your email">
                        <button type="button" class="btn btn-primary py-2 position-absolute top-0 end-0 mt-2 me-2">SignUp</button>
                    </div> --}}
                </div>
            </div>
        </div>
    </div>
    <div style="height: auto; background-color:rgb(0, 0, 116); text-align:center; padding:4px; color:white;">
        <strong>DIDANAI OLEH DIREKTORAT RISET, TEKNOLOGI DAN PENGABDIAN MASYARAKAT (DRTPM) DITJEN DIKRISTEK</strong>
    </div>
    <!-- Footer End -->


    <!-- Back to Top -->
    <a href="#" class="btn btn-lg btn-primary btn-lg-square back-to-top"><i class="bi bi-arrow-up"></i></a>


    <!-- JavaScript Libraries -->


    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    {{-- <script src="{{ asset('lte/dist/js/adminlte.min.js') }}"></script> --}}
    {{-- <script src="{{ asset('lte/dist/js/demo.js') }}"></script> --}}
    <script src="{{ asset('lte/plugins/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('lte/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('lib/wow/wow.min.js') }}"></script>
    <script src="{{ asset('lib/easing/easing.min.js') }}"></script>
    <script src="{{ asset('lib/waypoints/waypoints.min.js') }}"></script>
    <script src="{{ asset('lib/owlcarousel/owl.carousel.min.js') }}"></script>
    <script src="{{ asset('lib/tempusdominus/js/moment.min.js') }}"></script>
    <script src="{{ asset('lib/tempusdominus/js/moment-timezone.min.js') }}"></script>
    <script src="{{ asset('lib/tempusdominus/js/tempusdominus-bootstrap-4.min.js') }}"></script>


    <!-- Template Javascript -->
    <script src="{{ asset('js/main.js') }}"></script>


    <script type="text/javascript" src="https://rawgit.com/schmich/instascan-builds/master/instascan.min.js"></script>
    <script type="text/javascript">
        let scanner = new Instascan.Scanner({ video: document.getElementById('preview') });
        scanner.addListener('scan', function (content) {
            console.log(content);
            let url = new URL(content);
            let slug = url.pathname.split('/').pop(); // Extract slug from URL
            document.getElementById('slug-qr').value = slug;
            document.getElementById('form').submit();
        });

        Instascan.Camera.getCameras().then(function (cameras) {
            if (cameras.length > 0) {
                scanner.start(cameras[0]);
            } else {
                console.error('No cameras found.');
            }
        }).catch(function (e) {
            console.error(e);
        });
    </script>
    <script>
        let video = document.querySelector('#preview');
        let switchCameraButton = document.querySelector('#switch-camera');
        let currentStream;
        let facingMode = 'environment'; // default camera

        // Access user media and start video stream
        async function startVideo() {
            try {
                if (currentStream) {
                    currentStream.getTracks().forEach(track => track.stop());
                }
                let constraints = { video: { facingMode: facingMode } };
                currentStream = await navigator.mediaDevices.getUserMedia(constraints);
                video.srcObject = currentStream;
            } catch (error) {
                console.error('Error accessing media devices.', error);
            }
        }

        // Switch between front and back cameras
        function switchCamera() {
            facingMode = (facingMode === 'environment') ? 'user' : 'environment';
            startVideo();
        }

        // Initialize video
        startVideo();

        // Event listener for switch camera button
        switchCameraButton.addEventListener('click', switchCamera);
    </script>


    {{-- <script>
        // Fungsi untuk membuka kamera
        function openCamera() {
        document.getElementById('cameraContainer').style.display = 'block';
        navigator.mediaDevices.getUserMedia({ video: true })
            .then(function (stream) {
            document.getElementById('video').srcObject = stream;
            })
            .catch(function (err) {
            console.error("Error accessing camera: " + err);
            });
        }

        // Fungsi untuk menangkap foto dari kamera
        function capturePhoto() {
        const canvas = document.getElementById('canvas');
        const video = document.getElementById('video');
        const context = canvas.getContext('2d');
        canvas.width = video.videoWidth;
        canvas.height = video.videoHeight;
        context.drawImage(video, 0, 0, canvas.width, canvas.height);
        // Convert canvas to image and process it
        const image = canvas.toDataURL('image/png');
        processImage(image);
        }

        // Fungsi untuk memproses gambar
        function processImage(image) {
        const result = document.getElementById('result');
        // Kirim gambar ke server untuk pemrosesan QR Code
        fetch('/process-qr-code', {
            method: 'POST',
            headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ image: image })
        })
        .then(response => response.json())
        .then(data => {
            result.innerHTML = `Hasil: ${data.result}`;
        })
        .catch(error => {
            console.error('Error:', error);
        });
        }

        // Menangani upload gambar
        document.getElementById('qrCodeInput').addEventListener('change', function (event) {
        const file = event.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function (e) {
            processImage(e.target.result);
            };
            reader.readAsDataURL(file);
        }
        });
    </script> --}}


    @stack('javascript')
</body>

</html>
