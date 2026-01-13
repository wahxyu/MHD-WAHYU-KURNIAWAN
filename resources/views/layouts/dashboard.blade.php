<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="author" content="Suendri">

    <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>{{ config('app.name', 'SIPK - Sistem Informasi Pemadam Kebakaran Sumatera Utara') }}</title>


    <link rel="icon" href="{{ asset('images/favicon.ico') }}">
    <link rel="stylesheet" href="{{ asset('bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('bootstrap-icons/bootstrap-icons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('bootstrap-icons/bootstrap-icons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <script src="{{ asset('js/app.js') }}"></script>



</head>

<body>

    <div class="d-flex" id="wrapper">
    <div class="border-right" id="sidebar-wrapper">
            <div class="sidebar-heading text-white">
    SIPK<br>
    <small style="font-size:12px;font-weight:400;">
        SISTEM INFORMASI PEMADAM KEBAKARAN
    </small>
</div>


            <div class="list-group list-group-flush">
    <a href="{{ url('dashboard') }}" class="list-group-item list-group-item-action {{ Request::is('dashboard') ? 'active' : '' }}">
    <i class="bi bi-speedometer2 me-2"></i> Dashboard
</a>

                <a href="{{ url('lokasi') }}" class="list-group-item list-group-item-action {{ Request::is('lokasi') ? 'active' : '' }}">Lokasi Kebakaran</a>
                <a href="{{ url('petugas') }}" class="list-group-item list-group-item-action {{ Request::is('petugas') ? 'active' : '' }}">Petugas</a>
                <a href="{{ url('laporan') }}" class="list-group-item list-group-item-action {{ Request::is('laporan') ? 'active' : '' }}">Laporan</a>

                <a class="list-group-item list-group-item-action" href="{{ route('logout') }}"
                    onclick="event.preventDefault();
                                                     document.getElementById('logout-form').submit();">
                    {{ __('Logout') }}
                </a>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                    @csrf
                </form>

            </div>
        </div>
        <div id="page-content-wrapper">
            <nav class="navbar navbar-light">
    <span class="navbar-brand">
        🚒 SIPK – Pemadam Kebakaran Sumatera Utara
    </span>
</nav>

            <div class="container-fluid p-4">
                @yield('content')
            </div>
        </div>
    </div>

    <script src="{{ asset('bootstrap/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('js/app.js') }}"></script>
@stack('scripts')
</body>

</html>