<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <link rel="stylesheet" href="{{asset('assets/css/style.css')}}">
    <script src="{{asset('assets/js/script.js')}}" ></script>
</head>
<body>
    <div class="container">
        <div class="logo">
            <img src="{{asset('assets/img/smkn1cibinong.png')}}" alt="">
        </div>

        <div class="form-container">
            <div class="tab">
                <button class="tablinks active" onclick="openTab(event, 'Student')">Siswa</button>
                <button class="tablinks" onclick="openTab(event, 'Teacher')">Walas</button>
            </div>

            <div class="tabcontent" id="Student" style="display: block">
                <h1>LOGIN SISWA</h1>
                <form action="/login-siswa" method="POST">
                @csrf
                <h3 style="color: red">{{session('error')}}</h3>
                    <label for="">NIS</label>
                    <input type="text" name="nis" id="">
                    <label for="">Password</label>
                    <input type="password" name="password" id="">
                    <button type="submit">Login</button>
                </form>
            </div>

            <div class="tabcontent" id="Teacher" style="display: none">
                <h1>LOGIN WALAS</h1>
                <form action="/login-walas" method="post">
                @csrf
                <h3 style="color: red">{{session('error')}}</h3>
                    <label for="">NIG</label>
                    <input type="text" name="nig" id="">
                    <label for="">Password</label>
                    <input type="password" name="password" id="">
                    <button type="submit">Login</button>
                </form>
            </div>

        </div>

    </div>
</body>
</html>