<!DOCTYPE html>
<html>
<head>
    <title>@yield('judul')</title>
    <link rel="stylesheet" href="{{ asset('css/pembicara.css') }}">
</head>
<body>

{{-- menu atas, dipakai semua halaman pembicara --}}
<div class="menu">
    <a href="{{ route('pembicara.index') }}">Pembicara</a>
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit">Logout</button>
    </form>
</div>

<div class="isi">
    @yield('isi')
</div>

</body>
</html>
