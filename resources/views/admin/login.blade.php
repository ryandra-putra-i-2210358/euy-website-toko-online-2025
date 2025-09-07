<!DOCTYPE html>
<html lang="en">
<head>
	<title>Login</title>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
<!--===============================================================================================-->	
	<link rel="icon" type="image/png" href="{{ asset('assets-new/halaman_auth/images/icons/favicon.ico')}} "/>
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href=" {{ asset('assets-new/halaman_auth/vendor/bootstrap/css/bootstrap.min.css')}} ">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href=" {{ asset('assets-new/halaman_auth/fonts/font-awesome-4.7.0/css/font-awesome.min.css')}} ">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href=" {{ asset('assets-new/halaman_auth/fonts/Linearicons-Free-v1.0.0/icon-font.min.css')}} ">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href=" {{ asset('assets-new/halaman_auth/vendor/animate/animate.css')}}">
<!--===============================================================================================-->	
	<link rel="stylesheet" type="text/css" href=" {{ asset('assets-new/halaman_auth/vendor/css-hamburgers/hamburgers.min.css')}}">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href=" {{ asset('assets-new/halaman_auth/vendor/animsition/css/animsition.min.css')}}" >
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href=" {{ asset('assets-new/halaman_auth/ vendor/select2/select2.min.css')}}">
<!--===============================================================================================-->	
	<link rel="stylesheet" type="text/css" href=" {{ asset('css/input.css')}}">
<!--===============================================================================================-->	
	<link rel="stylesheet" type="text/css" href="{{ asset('assets-new/halaman_auth/vendor/daterangepicker/daterangepicker.css')}} ">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="{{ asset('assets-new/halaman_auth/css/util.css')}} ">
	<link rel="stylesheet" type="text/css" href="{{ asset('assets-new/halaman_auth/css/main.css')}} ">
<!--===============================================================================================-->
</head>
<body style="background-color: #666666;">
	
	<div class="limiter">
    <div class="container-login100">
        <div class="wrap-login100">
            <!-- Pesan Error -->
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul style="margin-bottom:0;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Form Login -->
            <form action="{{ route('admin.login.submit') }}" class="login100-form validate-form" method="POST">
                @csrf

                <!-- Tombol Kembali -->
                <a href="/" class="btn btn-sm btn-primary">Kembali</a>

                <!-- Judul Form -->
                <span class="login100-form-title p-b-43">
                    Login Admin 
                </span>

                <!-- Pesan Alert -->
                {{-- @extends('template.pesan.alert') --}}

                <!-- Input Email -->
                <div class="wrap-input100 validate-input"
                    data-validate="Valid email is required: ex@abc.xyz">
                    <input class="input100" type="text" name="email">
                    <span class="focus-input100"></span>
                    <span class="label-input100">Email</span>
                </div>

                <!-- Input Password -->
                <div class="wrap-input100 validate-input"
                    data-validate="Password is required">
                    <input class="input100" type="password" name="pass">
                    <span class="focus-input100"></span>
                    <span class="label-input100">Password</span>
                </div>

                <!-- Opsi Remember & Lupa Password -->
                <div class="flex-sb-m w-full p-t-3 p-b-32">
                    <div class="contact100-form-checkbox">
                        <input class="input-checkbox100" id="ckb1" type="checkbox" name="remember-me">
                        <label class="label-checkbox100" for="ckb1">
                            Remember me
                        </label>
                    </div>

                    <div>
                        <a href="#" class="txt1">
                            Forgot Password?
                        </a>
                    </div>
                </div>

                <!-- Tombol Submit -->
                <div class="container-login100-form-btn">
                    <button class="login100-form-btn" type="submit">
                        Login
                    </button>
                </div>
            </form>

            <!-- Background Kanan -->
            <div class="login100-more" style="background-image: url('{{ asset('image/hai.png') }}');"></div>
        </div>
    </div>
</div>

	
	

	
	
<!--===============================================================================================-->
	<script src=" {{ asset('assets-new/halaman_auth/ vendor/jquery/jquery-3.2.1.min.js')}}"></script>
<!--===============================================================================================-->
	<script src="{{ asset('assets-new/halaman_auth/vendor/animsition/js/animsition.min.js')}}"></script>
<!--===============================================================================================-->
	<script src="{{ asset('assets-new/halaman_auth/vendor/bootstrap/js/popper.js')}} "></script>
	<script src="{{ asset('assets-new/halaman_auth/vendor/bootstrap/js/bootstrap.min.js')}} "></script>
<!--===============================================================================================-->
	<script src="{{ asset('assets-new/halaman_auth/vendor/select2/select2.min.js')}} "></script>
<!--===============================================================================================-->
	<script src="{{ asset('assets-new/halaman_auth/ vendor/daterangepicker/moment.min.js')}}"></script>
	<script src=" {{ asset('assets-new/halaman_auth/vendor/daterangepicker/daterangepicker.js')}} "></script>
<!--===============================================================================================-->
	<script src="{{ asset('assets-new/halaman_auth/vendor/countdowntime/countdowntime.js')}} "></script>
<!--===============================================================================================-->
	<script src=" {{ asset('assets-new/halaman_auth/js/main.js')}} "></script>

</body>
</html>