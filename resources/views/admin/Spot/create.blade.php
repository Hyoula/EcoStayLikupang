@extends('layout.admin')

@section('css')
    <!-- summernote -->
    <link rel="stylesheet" href="{{ asset('lte/plugins/summernote/summernote-bs4.min.css')}}">

    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
    integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY="
    crossorigin=""/>

    <style>
        #map{ height: 400px; }
    </style>
@endsection

@section('content')
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
        <div class="col-sm-6">
            <h1 class="m-0">Create</h1>
        </div><!-- /.col -->
        <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="#">Home</a></li>
            <li class="breadcrumb-item active">Dashboard v1</li>
            </ol>
        </div><!-- /.col -->
        </div><!-- /.row -->
    </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-6">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Maps</h3>
                        </div>
                        <div class="card-body">
                            <div id="map"></div>
                        </div>
                    </div>
                </div>
                <div class="col-6">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Titik Koordinate</h3>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('admin.spot.store') }}" method="post" enctype="multipart/form-data">
                                @csrf
                                <div class="form-group">
                                    <label for="">Koordinat</label>
                                    <input type="text" class="form-control @error('coordinate')
                                        is-invalid
                                    @enderror" name="coordinate" id="coordinate">
                                    @error('coordinate')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <label for="">Latitude</label>
                                    <input type="text" class="form-control" name="latitude" id="latitude">
                                </div>
                                <div class="form-group">
                                    <label for="">Longtitude</label>
                                    <input type="text" class="form-control" name="longitude" id="longitude">
                                </div>
                                <div class="form-group">
                                    <label for="">Nama Spot</label>
                                    <input type="text" class="form-control @error('name')
                                        is-invalid
                                    @enderror" name="name" id="name">
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <label for="">Nama Pemilik</label>
                                    <input type="text" class="form-control @error('pemilik')
                                        is-invalid
                                    @enderror" name="pemilik" id="pemilik">
                                    @error('pemilik')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <label for="">No Telepon</label>
                                    <input type="text" placeholder="Ex: +628123456" class="form-control @error('no_telp')
                                        is-invalid
                                    @enderror" name="no_telp" id="no_telp">
                                    @error('no_telp')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <label for="">Upload Gambar</label>
                                    <div class="custom-file">
                                        <input type="file" class="custom-file-input @error('image')
                                        is-invalid
                                    @enderror" name="image" id="customFile">
                                        <label class="custom-file-label" for="customFile">Choose file</label>
                                    </div>
                                    @error('image')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <label for="">Description</label>

                                    <textarea id="summernote" class="form-control @error('description')
                                        is-invalid
                                    @enderror" name="description">
                                        <strong>Fasilitas :</strong>
                                    </textarea>
                                    {{-- <input type="text" class="form-control @error('description')
                                        is-invalid
                                    @enderror" name="description" id="description"> --}}
                                    @error('description')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <button type="submit" class="btn btn-primary btn-sm my-2">Simpan</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- /.content -->
</div>
@endsection

@push('javascript')
    <!-- bs-custom-file-input -->
    <!-- Summernote -->
    <script src="{{ asset('lte/plugins/summernote/summernote-bs4.min.js')}}"></script>
    <script src="{{ asset('lte/plugins/bs-custom-file-input/bs-custom-file-input.min.js')}}"></script>
    <script>
        $(function () {
            bsCustomFileInput.init();
        });
    </script>
    <script>
        $(function () {
        // Summernote
        $('#summernote').summernote()

        // CodeMirror
        CodeMirror.fromTextArea(document.getElementById("codeMirrorDemo"), {
            mode: "htmlmixed",
            theme: "monokai"
        });
        })
    </script>
    <!-- Make sure you put this AFTER Leaflet's CSS -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
    integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo="
    crossorigin=""></script>

    <script>
        // const map = L.map('map').setView([1.6862468566471758, 125.0530017961394], 10);

        // const tiles = L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
        //     maxZoom: 19,
        //     attribution: '&copy; <a href="http://www.openstreetmap.org/copyright">OpenStreetMap</a>'
        // }).addTo(map);

        var osm = L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; <a href="http://www.openstreetmap.org/copyright">OpenStreetMap</a>'
        });

        var Stadia_Dark = L.tileLayer('https://tiles.stadiamaps.com/tiles/alidade_smooth_dark/{z}/{x}/{y}{r}.{ext}', {
            minZoom: 0,
            maxZoom: 20,
            attribution: '&copy; <a href="https://www.stadiamaps.com/" target="_blank">Stadia Maps</a> &copy; <a href="https://openmaptiles.org/" target="_blank">OpenMapTiles</a> &copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
            ext: 'png'
        });

        var Esri_WorldStreetMap = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Street_Map/MapServer/tile/{z}/{y}/{x}', {
            attribution: 'Tiles &copy; Esri &mdash; Source: Esri, DeLorme, NAVTEQ, USGS, Intermap, iPC, NRCAN, Esri Japan, METI, Esri China (Hong Kong), Esri (Thailand), TomTom, 2012'
        });

        // const homestay = L.layerGroup();

        var map = L.map('map', {
            center: [{{ $centerPoint->coordinates }}],
            zoom: 10,
            layers: [osm]
        })

        // var iconMarker = L.icon({
        //     iconUrl:'{{ asset('iconMarkers/marker.png') }}',
        //     iconSize:[50,50],
        // })

        var marker = L.marker([{{ $centerPoint->coordinates }}],{
            // icon:iconMarker,
            draggable:true
        }).addTo(map);

        var baseMaps = {
            'Open Street Map': osm,
            'Esri World': Esri_WorldStreetMap,
            'Stadia Dark': Stadia_Dark
        }

        L.control.layers(baseMaps).addTo(map)

        // CARA PERTAMA
        function onMapClick(e) {
            var coords = document.querySelector("[name=coordinate]");
            var latitude = document.querySelector("[name=latitude]");
            var longitude = document.querySelector("[name=longitude]");
            var lat = e.latlng.lat;
            var lng = e.latlng.lng;

            if (!marker) {
                marker = L.marker(e.latlng).addTo(map);
            } else {
                marker.setLatLng(e.latlng);
            }

            coords.value = lat + "," + lng;
            latitude.value = lat;
            longitude.value = lng;
        }
        map.on('click', onMapClick);
        // CARA PERTAMA


        // CARA KEDUA
        marker.on('dragend', function() {
            var coordinate = marker.getLatLng();
            marker.setLatLng(coordinate, {
                draggable: true
            });
            $('#coordinate').val(coordinate.lat + "," + coordinate.lng).keyup();
            $('#latitude').val(coordinate.lat).keyup();
            $('#longitude').val(coordinate.lng).keyup();
        });
        // CARA KEDUA

        document.getElementById('latitude').addEventListener('input', function() {
            updateMarkerPosition();
        });

        document.getElementById('longitude').addEventListener('input', function() {
            updateMarkerPosition();
        });

        document.getElementById('coordinate').addEventListener('input', function() {
            updateMarkerPositionFromCoordinate();
        });

        function updateMarkerPosition() {
            var lat = parseFloat(document.getElementById('latitude').value);
            var lng = parseFloat(document.getElementById('longitude').value);

            if (!isNaN(lat) && !isNaN(lng)) {
                var newLatLng = new L.LatLng(lat, lng);
                marker.setLatLng(newLatLng);
                map.setView(newLatLng);
                document.getElementById('coordinate').value = lat + "," + lng;
            }
        }

        function updateMarkerPositionFromCoordinate() {
            var coord = document.getElementById('coordinate').value.split(',');
            if (coord.length === 2) {
                var lat = parseFloat(coord[0]);
                var lng = parseFloat(coord[1]);

                if (!isNaN(lat) && !isNaN(lng)) {
                    var newLatLng = new L.LatLng(lat, lng);
                    marker.setLatLng(newLatLng);
                    map.setView(newLatLng);
                    document.getElementById('latitude').value = lat;
                    document.getElementById('longitude').value = lng;
                }
            }
        }

        // 1.6534059758375232, 125.14092922268712
    </script>
@endpush
