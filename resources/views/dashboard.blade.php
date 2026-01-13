@extends('layouts.dashboard')
<style>
#map {
    width: 100%;
    height: 420px;
    border-radius: 18px;
    border: 2px solid #dc3545;
    box-shadow: 0 10px 25px rgba(0,0,0,0.15);
}
.sipk-marker {
    font-size: 28px;
    text-align: center;
    line-height: 38px;
}
</style>

@section('content')

{{-- HEADER --}}
<div class="alert alert-primary shadow-sm d-flex align-items-center">
    <i class="bi bi-info-circle-fill fs-4 me-2"></i>
    <strong>Sistem Informasi Pelaporan Bencana kebakaran Provinsi Sumatera Utara</strong> — Monitoring & Informasi Wilayah Terdampak
</div>

{{-- STATISTIK --}}
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card shadow border-0 text-center">
            <div class="card-body">
                <i class="bi bi-geo-alt-fill text-primary fs-2"></i>
                <h6 class="mt-2">Wilayah Terdampak</h6>
                <h3 class="fw-bold">2 Lokasi</h3>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow border-0 text-center">
            <div class="card-body">
                <i class="bi bi-people-fill text-success fs-2"></i>
                <h6 class="mt-2">Korban Selamat</h6>
                <h3 class="fw-bold">1 Orang</h3>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow border-0 text-center">
            <div class="card-body">
                <i class="bi bi-exclamation-triangle-fill text-warning fs-2"></i>
                <h6 class="mt-2">Korban Luka</h6>
                <h3 class="fw-bold">5 Orang</h3>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow border-0 text-center">
            <div class="card-body">
                <i class="bi bi-x-octagon-fill text-danger fs-2"></i>
                <h6 class="mt-2">Korban Meninggal</h6>
                <h3 class="fw-bold">3 Orang</h3>
            </div>
        </div>
    </div>
</div>

{{-- PETA SIPK --}}
<div class="card shadow border-0 mb-4">
    <div class="card-body">
        <h5 class="fw-bold mb-3 text-danger">
            🔥 Peta Monitoring Kebakaran SIPK
        </h5>

        <div id="map"></div>
    </div>
</div>

{{-- PETA --}}

{{-- INFORMASI KEJADIAN --}}
<div class="row">
    <div class="col-md-6">
        <div class="card shadow border-0 mb-4">
            <div class="card-body">
              <h5 class="fw-bold mb-3">🚨 Informasi Terkini</h5>
                <ul class="list-unstyled">
                    <li class="mb-2">🔥 Kebakaran permukiman di Kota Medan</li>
                    <li class="mb-2">🚒 3 unit mobil pemadam dikerahkan</li>
                    <li class="mb-2">🏠 Api berhasil dipadamkan 80%</li>
                    <li class="mb-2">🧯 Pendinginan masih berlangsung</li>
                </ul>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card shadow border-0 mb-4">
            <div class="card-body">
              <h5 class="fw-bold mb-3">📅 Timeline Penanganan</h5>
                <ul class="list-unstyled">
                    <li class="mb-2">🕘 <strong>09.10</strong> – Laporan kebakaran diterima</li>
                    <li class="mb-2">🕙 <strong>09.20</strong> – Petugas menuju lokasi</li>
                    <li class="mb-2">🕚 <strong>09.45</strong> – Proses pemadaman dimulai</li>
                    <li class="mb-2">🕛 <strong>11.30</strong> – Api berhasil dikendalikan</li>
                </ul>
            </div>
        </div>
    </div>
</div>

{{-- FOOTER --}}
<div class="text-center mt-4 text-muted">
    <small>© 2025 Sistem Informasi pemadam kebakaran | Dashboard Monitoring</small>
</div>

@endsection
@push('scripts')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
    // INIT MAP SIPK
    var map = L.map('map').setView([3.5952, 98.6722], 7); // Sumatera Utara

    // DARK THEME MAP
    L.tileLayer('https://{s}.basemaps.cartocdn.com/dark_all/{z}/{x}/{y}{r}.png', {
        maxZoom: 19
    }).addTo(map);

    // ICON KEBAKARAN SIPK
    var fireIcon = L.divIcon({
        className: 'sipk-marker',
        html: '🔥',
        iconSize: [38, 38],
        iconAnchor: [19, 38],
        popupAnchor: [0, -38]
    });

    // MARKER KEBAKARAN
    L.marker([3.5952, 98.6722], { icon: fireIcon })
        .addTo(map)
        .bindPopup(`
            <strong>Kebakaran Permukiman</strong><br>
            📍 Kota Medan<br>
            🔥 Skala: Sedang
            🚒 3 Unit Pemadam<br>
            🧯 Status: Pendinginan
        `);

    L.marker([3.3285, 99.1625], { icon: fireIcon })
        .addTo(map)
        .bindPopup(`
            <strong>Kebakaran Lahan</strong><br>
            📍 Deli Serdang<br>
            🔥 Skala: Sedang
            🚒 2 Unit Pemadam<br>
            🧯 Status: Pendinginan
        `);
</script>
@endpush



