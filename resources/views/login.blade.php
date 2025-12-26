<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Masuk | PawPaw</title>


<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap" rel="stylesheet">

<link rel="stylesheet" href="{{ asset('css/login.css') }}">

</head>
<body>

<div class="container">


<!-- Logo -->
<div class="logo">
<img src="{{ asset('images/logo.png') }}">
<!-- <h1>PawPaw</h1>
<span>Pet Services</span> -->
</div>


<!-- Cat -->
<div class="cat-box">
<img src="{{ asset('images/cat.png') }}">
</div>

<!-- Form -->
<form class="form">
<h2>MASUK</h2>


<label>Masukan Email</label>
<div class="input-box">
<i class="fa-regular fa-user"></i>
<input type="email" placeholder="Email Anda">
</div>


<label>Masukan Kata Sandi</label>
<div class="input-box">
<i class="fa-solid fa-key"></i>
<input type="password" placeholder="********">
<i class="fa-regular fa-eye-slash toggle"></i>
</div>
<a href="#" class="forgot">Lupa Kata Sandi?</a>


<!-- <a href="dashboard"><button href="/dashboard" class="submit">Kirim</button></a> -->
<a href="dashboard" class="sumbit">Kirim</a>


<div class="divider">
<span>Masuk Dengan</span>
</div>


<div class="social">
<i class="fa-brands fa-google"></i>
<i class="fa-brands fa-facebook"></i>
</div>
</form>
</div>


</body>
</html>