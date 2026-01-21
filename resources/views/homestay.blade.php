@extends('layout.template')

@section('css')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
    integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY="
    crossorigin=""/>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/leaflet-search@3.0.9/dist/leaflet-search.src.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/leaflet.fullscreen@2.4.0/Control.FullScreen.min.css">

    <style>
        #map{ height: 500px; }

        .fixed-size-img {
            width: 100%; /* Atur lebar gambar */
            height: 220px; /* Atur tinggi gambar */
            object-fit: cover; /* Pastikan gambar sesuai dengan ukuran kontainer tanpa merusak rasio aspek */
            overflow: hidden; /* Sembunyikan bagian gambar yang melampaui kontainer */
        }
    </style>
@endsection

@section('judul','Persebaran Homestay')
{{-- @section('desc','Tempor erat elitr rebum at clita diam amet diam et eos erat ipsum lorem sit') --}}

@section('content')

    <!-- Service Start -->
    <div class="container-xxl py-5">
        <div class="container">
            <div class="text-center">
                <h6 class="section-title bg-white text-center text-primary px-3">Homestay</h6>
                <h1 class="mb-5">Persebaran Titik Homestay</h1>
            </div>
            <div id="map"></div>
        </div>
    </div>
    <!-- Service End -->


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
                            <img class="img-fluid fixed-size-img" src="{{ $sp->getImageAsset() }}" alt="">
                        </div>
                        <div class="text-center p-4">
                            <h3 class="">{{ $sp->name }}</h3>
                            <p class="mb-0">Nama Pengelola:</p>
                            <p>{{ $sp->pemilik }}</p>

                            <div class="d-flex justify-content-center mb-2">
                                <a href="{{ route('detail-spot', $sp->slug) }}" class="btn btn-sm btn-primary px-3 border-end" style="border-radius: 30px 30px 30px 30px;">Detail Homestay</a>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            <!-- Link pagination -->
            <div class="d-flex justify-content-center mt-4">
                {{ $spot->links() }}
            </div>
        </div>
    </div>
@endsection

@push('javascript')

    <!-- Make sure you put this AFTER Leaflet's CSS -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
    integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo="
    crossorigin=""></script>

    <script src="https://cdn.jsdelivr.net/npm/leaflet-search@3.0.9/dist/leaflet-search.src.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/leaflet.fullscreen@2.4.0/Control.FullScreen.min.js"></script>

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
            center: [{{ $centrePoint->coordinates }}],
            zoom: 10,
            layers: [osm],
            fullscreenControl: {
                pseudoFullscreen: false
            }
        })

        // var iconMarker = L.icon({
        //     iconUrl:'{{ asset('iconMarkers/marker.png') }}',
        //     iconSize:[50,50],
        // })

        var baseMaps = {
            'Open Street Map': osm,
            'Esri World': Esri_WorldStreetMap,
            'Stadia Dark': Stadia_Dark
        }

        var datas = [
            @foreach ($spot as $key => $value)
                {
                    "loc": [{{ $value->coordinates }}],
                    "title": '{!! $value->name !!}'
                },
            @endforeach
        ]

        var markersLayer = new L.layerGroup()
        map.addLayer(markersLayer)

        var controlSearch = new L.Control.Search({
            position: 'topleft',
            layer: markersLayer,
            zoom: 15,
            markerLocation: true
        })

        map.addControl(controlSearch)

        for (i in datas) {
            var title = datas[i].title,
                loc = datas[i].loc,
                marker = new L.Marker(new L.latLng(loc), {
                    title: title
                })
            markersLayer.addLayer(marker)

            @foreach ($spot as $item)
                L.marker([{{ $item->coordinates }}])
                    .bindPopup(
                        "<div class='my-2'><img src='{{ $item->getImageAsset() }}' class='img-fluid' width='700px'></div>" +
                        "<div class='my-2'><strong>Nama Spot : </strong> <br>{{ $item->name }}</div>" +
                        "<div><a href='https://www.google.com/maps/search/?api=1&query={{ $item->coordinates }}' target='_blank' class='btn btn-outline-info'>Buka di Google Maps</a></div>" +
                        "<div><a href='{{ route('detail-spot',$item->slug) }}' class='btn btn-outline-info'>Detail Homestay</a></div>"
                    )
                    .addTo(map)
            @endforeach
        }

        // var overLayers={
        //     'Homestay': homestay
        // }

        const layerControl = L.control.layers(baseLayers).addTo(map)

        // 1.6534059758375232, 125.14092922268712
    </script>
@endpush
