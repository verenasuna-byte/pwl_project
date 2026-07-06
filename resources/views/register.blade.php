<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:Arial, Helvetica, sans-serif;
        }

        body{
            background:#f4f6f9;
            display:flex;
            justify-content:center;
            align-items:center;
            height:100vh;
        }

        .register-box{
            width:420px;
            background:white;
            padding:35px;
            border-radius:12px;
            box-shadow:0 10px 30px rgba(0,0,0,.15);
        }

        .logo{
            text-align:center;
            margin-bottom:20px;
        }

        .logo img{
            width:80px;
            height:80px;
            border-radius:50%;
        }

        h2{
            text-align:center;
            margin-bottom:25px;
            color:#333;
        }

        .form-group{
            margin-bottom:15px;
        }

        label{
            display:block;
            margin-bottom:6px;
            font-weight:bold;
        }

        input{
            width:100%;
            padding:12px;
            border:1px solid #ccc;
            border-radius:8px;
            font-size:15px;
        }

        input:focus{
            outline:none;
            border-color:#0d6efd;
        }

        button{
            width:100%;
            padding:12px;
            border:none;
            background:#198754;
            color:white;
            font-size:16px;
            border-radius:8px;
            cursor:pointer;
        }

        button:hover{
            background:#157347;
        }

        .login{
            text-align:center;
            margin-top:20px;
        }

        .login a{
            color:#0d6efd;
            text-decoration:none;
            font-weight:bold;
        }

        .alert{
            background:#f8d7da;
            color:#842029;
            padding:10px;
            border-radius:6px;
            margin-bottom:15px;
        }

    </style>

</head>
<body>

<div class="register-box">

    <div class="logo">
        <img src="{{ asset('images/logo.jpg') }}" alt="Logo">
    </div>

    <h2>REGISTER</h2>

    @if ($errors->any())
        <div class="alert">
            <ul style="padding-left:20px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('register') }}" method="POST">

        @csrf

        <div class="form-group">
            <label>Nama</label>
            <input
                type="text"
                name="name"
                value="{{ old('name') }}"
                required>
        </div>

        <div class="form-group">
            <label>Email</label>
            <input
                type="email"
                name="email"
                value="{{ old('email') }}"
                required>
        </div>

        <div class="form-group">
            <label>Password</label>
            <input
                type="password"
                name="password"
                required>
        </div>

        <div class="form-group">
            <label>Konfirmasi Password</label>
            <input
                type="password"
                name="password_confirmation"
                required>
        </div>

        <button type="submit">
            Register
        </button>

    </form>

    <div class="login">
        Sudah punya akun?
        <a href="{{ route('login') }}">
            Login
        </a>
    </div>

</div>

</body>
</html>