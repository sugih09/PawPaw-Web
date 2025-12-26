<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar | PawPaw</title>

    {{-- Font Awesome --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    {{-- CSS --}}
    <link rel="stylesheet" href="{{ asset('css/register.css') }}">
</head>
<body>

<div class="container">
    <img src="{{ asset('images/logo.png') }}" class="logo" alt="PawPaw Logo">

    <div class="content">
        <div class="left">
            <div class="right">
            <img src="{{ asset('images/cat.png') }}" alt="Cat">
            </div>
            <div class="Daftar">
            <h2>Daftar</h2>
            </div>

            <label>Masukan Email</label>
            <div class="input-box">
                <input type="email" placeholder="Email Anda">
            </div>

            <label>Nama Anda</label>
            <div class="input-box">
                <input type="text" placeholder="Nama Anda">
            </div>

            <label>No. Hp</label>
            <div class="input-box">
                <input type="tel" placeholder="Masukkan No. Hp Anda">
            </div>

            <label>Kata Sandi</label>
            <div class="input-box">
                <input type="password" placeholder="********">
                <!-- <i class="fa-solid fa-eye-slash"></i> -->
            </div>

            <button class="btn">kirim</button>
        </div>
    </div>
</div>

</body>
</html>
