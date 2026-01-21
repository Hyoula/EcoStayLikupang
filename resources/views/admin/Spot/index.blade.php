@extends('layout.admin')
{{-- @section('css')

@endsection --}}
@section('content')
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Homestay</h1>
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
                            <h3 class="card-title">Titik Persebaran Homestay</h3>
                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <a href="{{ route('admin.spot.create') }}" class="btn btn-info btn-sm mb-3 rightButton">Tambah Data</a>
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
                                        <th>Pemilik</th>
                                        <th>Koordinat</th>
                                        <th>No.Telepon</th>
                                        <th>Deskripsi</th>
                                        <th>QrCode</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($data as $spot)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $spot->name }}</td>
                                            <td>{{ $spot->pemilik }}</td>
                                            <td>{{ $spot->coordinates }}</td>
                                            <td>{{ $spot->no_telp }}</td>
                                            <td>{!! $spot->description !!}</td>
                                            <td><img src="data:image/svg+xml;base64,{{ base64_encode($spot->qr_code) }}" alt="QR Code"></td>
                                            {{-- <td>
                                                @include('admin.spot.action', ['spot' => $spot])
                                            </td> --}}
                                            <td>
                                                <a href="{{ route('admin.spot.edit', $spot) }}" class="btn btn-warning btn-sm">Edit</a>
                                                <button data-href="{{ route('admin.spot.destroy', $spot) }}" class="btn btn-danger btn-sm delete-button">Delete</button>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th>No</th>
                                        <th>Nama</th>
                                        <th>Pemilik</th>
                                        <th>Koordinat</th>
                                        <th>No.Telepon</th>
                                        <th>Deskripsi</th>
                                        <th>QrCode</th>
                                        <th>Action</th>
                                    </tr>
                                </tfoot>
                            </table>

                            {{-- <div id="buttons-container"></div> --}}
                            <form action="" method="POST" id="deleteForm">
                                @csrf
                                @method('DELETE')
                                <input type="submit" value="Hapus" style="display:none">
                            </form>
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
        $(function() {
            $('#dataSpot').DataTable({
                processing: true,
                serverSide: true,
                responsive: true,
                lengthChange: true,
                autoWidth: false,
                buttons: ["copy", "csv", "excel", "pdf", "print", "colvis"],
                ajax: '{{ route('admin.spot.data') }}',
                columns: [
                    { data: 'DT_RowIndex', orderable: false, searchable: false },
                    { data: 'name' },
                    { data: 'pemilik' },
                    { data: 'coordinates' },
                    { data: 'no_telp' },
                    { data: 'action', orderable: false, searchable: false }
                ]
            }).buttons().container().appendTo('#dataSpot_wrapper .col-md-6:eq(0)');
        });
    </script>
@endpush




                                    {{-- @foreach ($data as $d)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $d->coordinates }}</td>
                                            <td>
                                                <a href="{{ route('admin.centre-point.edit',['id' => $d->id]) }}" class="btn btn-primary"><i class="fa fa-pen"></i> Edit</a>
                                                <a href="" class="btn btn-danger" data-toggle="modal" data-target="#modal-hapus{{ $d->id }}"><i class="fa fa-trash-alt"></i> Hapus</a>
                                            </td>
                                        </tr>

                                        <div class="modal fade" id="modal-hapus{{ $d->id }}">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h4 class="modal-title">Komfirmasi Hapus Admin</h4>
                                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                            <span aria-hidden="true">&times;</span>
                                                        </button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <p>Apakah and yakin untuk menghapus data user admin <b>{{ $d->name }}</b></p>
                                                    </div>
                                                    <div class="modal-footer justify-content-between">
                                                        <form action="{{ route('admin.centre-point.destroy', ['id' => $d->id]) }}" method="POST">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                                            <button type="submit" class="btn btn-primary">Delete</button>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach --}}
