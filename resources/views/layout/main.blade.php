<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <link rel="stylesheet" href="{{asset('assets/css/app.css')}}">
</head>
<body>

    <div class="header">
        <img src="{{asset('assets/img/smkn1cibinong.png')}}" class="badge" alt="">
        <img src="{{asset('assets/img/smkhebat.jpg')}}" class="banner" alt="">
    </div>

    <div class="sidebar">
        @if (session('role')=='Walas')
            <a href="/nilai-raport/create">Input Nilai</a>
            <a href="/nilai-raport/index">Rekap Nilai</a>
        @else
        <a href="/nilai-raport/show">Rekap Nilai</a>
        @endif
        <a href="/logout">Log Out</a>
    </div>

    <div class="container">
        @if (session('role') === 'Walas')
        Nilai Raport Siswa 
        @else
        Laporan Hasil Pembelajaran Siswa
        @endif
       
        <div class="greet">
            Hai, {{session('nama')}}
        </div>
    </div>

    <div>
        @yield('content')
    </div>
    
    <div class="footer">
        DIBUAT OLEH IKPAN PRASETYO KACAW
    </div>
</body>
</html>