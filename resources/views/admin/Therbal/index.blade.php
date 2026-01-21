@extends('layout.admin')
@section('css')

<style>

    .fixed-size-img {
        width: auto; /* Atur lebar gambar */
        height: 120px; /* Atur tinggi gambar */
        object-fit: cover; /* Pastikan gambar sesuai dengan ukuran kontainer tanpa merusak rasio aspek */
        overflow: hidden; /* Sembunyikan bagian gambar yang melampaui kontainer */
    }
    .description .full-description {
        display: none;
    }
</style>
@endsection
@section('content')
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Produk therbal</h1>
                </div>
            </div>
        </div>
    </div>

    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Data Tanaman Herbal</h3>
                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <a href="{{ route('admin.therbal.create') }}" class="btn btn-info btn-sm mb-3 rightButton">Tambah Data</a>
                            </div>
                        </div>

                        <div class="card-body">
                            @if (session('success'))
                                <div class="alert alert-success alert-dismissible fade show" role="alert">
                                    {{ session('success') }}
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            @endif

                            @if (session('error'))
                                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                    {{ session('error') }}
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            @endif
                            <table id="example1" class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Nama</th>
                                        <th>Deskripsi</th>
                                        <th>Keterangan</th>
                                        <th>Gambar</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($data as $therbal)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $therbal->name }}</td>
                                            <td>{{ $therbal->desc }}</td>
                                            <td>
                                                <div class="description">
                                                    {!! \Illuminate\Support\Str::limit($therbal->description, 200, '...') !!}
                                                    <span class="full-description"><div class="d-none">{!! $therbal->description !!}</div></span>
                                                    <a href="javascript:void(0)" class="read-more">Lihat lebih banyak</a>
                                                </div>
                                            </td>
                                            <td><img class="img-fluid fixed-size-img" src="{{ $therbal->getImageAsset() }}" alt=""></td>
                                            <td>
                                                <a href="{{ route('admin.therbal.edit', $therbal) }}" class="btn btn-warning btn-sm">Edit</a>
                                                <button data-href="{{ route('admin.therbal.destroy', $therbal) }}" class="btn btn-danger btn-sm delete-button">Delete</button>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th>No</th>
                                        <th>Nama</th>
                                        <th>Deskripsi</th>
                                        <th>Keterangan</th>
                                        <th>Gambar</th>
                                        <th>Action</th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>
</div>
@endsection

@push('javascript')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script>
        $(document).on('click', '.delete-button', function(e) {
            e.preventDefault();
            var href = $(this).data('href');
            Swal.fire({
                title: 'Are you sure?',
                text: "You won't be able to revert this!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('deleteForm').action = href;
                    document.getElementById('deleteForm').submit();
                    Swal.fire(
                        'Deleted!',
                        'Your file has been deleted.',
                        'success'
                    )
                }
            });
        });
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var readMoreLinks = document.querySelectorAll('.read-more');

            readMoreLinks.forEach(function (link) {
                link.addEventListener('click', function () {
                    var fullDescription = this.previousElementSibling;
                    var isHidden = fullDescription.classList.contains('d-none');

                    if (isHidden) {
                        fullDescription.classList.remove('d-none');
                        this.textContent = 'Lihat lebih sedikit';
                    } else {
                        fullDescription.classList.add('d-none');
                        this.textContent = 'Lihat lebih banyak';
                    }
                });
            });
        });

    </script>

@endpush
