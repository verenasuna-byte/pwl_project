<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:Arial, Helvetica, sans-serif;
        }

        body{
            background:#f5f5f5;
        }

        /* ================= NAVBAR ================= */

        .navbar{
            background:white;
            box-shadow:0 2px 10px rgba(0,0,0,.15);
            padding:15px 40px;

            display:flex;
            justify-content:space-between;
            align-items:center;
        }

        .left{
            display:flex;
            align-items:center;
            gap:15px;
        }

        .logo{
            width:55px;
            height:55px;
            border-radius:50%;
        }

        .home{
            font-size:22px;
            font-weight:bold;
            color:#333;
            text-decoration:none;
        }

        .home:hover{
            color:#0d6efd;
        }

        select{
            width:180px;
            padding:10px;
            border-radius:6px;
            border:1px solid #ccc;
            font-size:15px;
            cursor:pointer;
        }

        .right{
            display:flex;
            align-items:center;
            gap:15px;
        }

        .btn{

            padding:10px 20px;
            border-radius:6px;
            text-decoration:none;
            color:white;
            border:none;
            cursor:pointer;
            font-size:15px;

        }

        .login{

            background:#0d6efd;

        }

        .login:hover{

            background:#0b5ed7;

        }

        .logout{

            background:#dc3545;

        }

        .logout:hover{

            background:#bb2d3b;

        }

        /* ================= BANNER ================= */

        .banner{

            text-align:center;
            margin-top:25px;

        }

        .banner img{

            width:90%;
            max-width:1200px;
            border-radius:12px;
            box-shadow:0 5px 15px rgba(0,0,0,.2);

        }

        /* ================= CONTENT ================= */

        .content{

            width:90%;
            margin:30px auto;

        }

        .card{

            background:white;
            padding:25px;
            border-radius:10px;
            box-shadow:0 3px 10px rgba(0,0,0,.15);

        }

    </style>

</head>

<body>

<div class="navbar">

    <div class="left">

        <img src="{{ asset('images/logo.jpg') }}" class="logo">

        <a href="{{ route('dashboard') }}" class="home">

            HOME

        </a>

        <select id="menu" onchange="pindahHalaman()">

            <option value="" selected disabled hidden>

                Menu

            </option>

            <option value="{{ url('/dosen') }}">

                Dosen

            </option>

            <option value="{{ url('/mahasiswa') }}">

                Mahasiswa

            </option>

            <option value="{{ url('/jurusan') }}">

                Jurusan

            </option>

            <option value="{{ url('/mata_kuliah') }}">

                Mata Kuliah

            </option>

            <option value="{{ url('/kelas') }}">

                Kelas

            </option>

            <option value="{{ url('/krs') }}">

                KRS

            </option>

        </select>

    </div>

    <div class="right">

        @guest

            <a href="{{ route('login') }}" class="btn login">

                Login

            </a>

        @endguest

        @auth

            <span>

                Halo,
                <strong>{{ Auth::user()->name }}</strong>

            </span>

            <form action="{{ route('logout') }}" method="POST">

                @csrf

                <button type="submit" class="btn logout">

                    Logout

                </button>

            </form>

        @endauth

    </div>

</div>

<div class="banner">

    <img src="{{ asset('images/banner.png') }}">

</div>

<div class="content">

    <div class="card">

        <h2>

            Selamat Datang

        </h2>

        <br>

        <p>

            Selamat datang di Sistem Informasi Akademik.

            Silakan pilih menu di atas untuk data Dosen, Mahasiswa, Jurusan, Mata Kuliah, Kelas dan KRS.

        </p>

    </div>

</div>

<script>

function pindahHalaman(){

    let menu=document.getElementById("menu");

    if(menu.value!=""){

        window.location.href=menu.value;

    }

}

</script>

</body>

</html>