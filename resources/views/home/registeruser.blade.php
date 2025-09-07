<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="{{ asset('css/register.css') }}">
  <title>Register - E-Commerce</title>
  
</head>
<body>

<div class="container">
  <h2>Daftar Akun</h2>
  <form action="{{ route('registeruser') }}" method="POST" enctype="multipart/form-data">

    @csrf
    <label for="name">Nama Lengkap</label>
    <input type="text" id="name" name="name" required>

    <label for="email">Email</label>
    <input type="email" id="email" name="email" required>
    
    <label for="password">Kata Sandi</label>
    <input type="password" id="password" name="password" required>
    
    <label for="confirm_password">Konfirmasi Kata Sandi</label>
    <input type="password" id="confirm_password" name="password_confirmation" required>


    <label for="phone">Nomor Telepon</label>
    <input type="tel" id="phone" name="phone" required>
    
    <label for="address">Alamat Lengkap</label>
    <textarea id="address" name="address" rows="3" required></textarea>
    
    <label for="profile">Mau Pake Poto Profile? </label>
    <input type="file" id="profile" name="profile" >

    <div class="checkbox-label">
      <input type="checkbox" id="terms" name="terms" required>
      <label for="terms">Saya menyetujui <a href="#">syarat & ketentuan</a></label>
    </div>

    <button type="submit">Daftar</button>

    <div class="login-link">
      Sudah punya akun? <a href="{{ route('sign')}}">Masuk di sini</a>
    </div>
  </form>
</div>

</body>
</html>
