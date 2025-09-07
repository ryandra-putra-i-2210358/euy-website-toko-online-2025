<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Verifikasi Akun</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #f4f4f4; padding: 20px;">
    <div style="max-width: 600px; margin: auto; background-color: #fff; padding: 30px; border-radius: 8px; box-shadow: 0 0 10px #ccc;">
        <h2>Halo, {{ $details['name'] }}</h2>
        <p>Terima kasih telah mendaftar di <b>{{ $details['website'] }}</b></p>

        <table style="width: 100%; margin-bottom: 20px;">
            <tr><td><strong>Nama</strong></td><td>: {{ $details['name'] }}</td></tr>
            <tr><td><strong>Role</strong></td><td>: {{ $details['role'] }}</td></tr>
            <tr><td><strong>Website</strong></td><td>: {{ $details['website'] }}</td></tr>
            <tr><td><strong>Tanggal Register</strong></td><td>: {{ $details['datetime'] }}</td></tr>
        </table>

        <p style="text-align: center;">
            <a href="{{ $details['url'] }}" style="display: inline-block; padding: 12px 20px; background-color: #3490dc; color: white; text-decoration: none; border-radius: 5px;">
                Verifikasi Akun
            </a>
        </p>

        <p style="text-align: center; margin-top: 30px;">&copy; 2025 | EuyStore</p>
    </div>
</body>
</html>
