<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | PawPaw</title>

    <!-- Font Awesome -->
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <!-- CSS -->
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
</head>
<body>
<div class="overlay" id="overlay"></div>

<div class="app">

    <!-- SIDEBAR -->
    <aside class="sidebar" id="sidebar">
        <div class="brand">
            <img src="{{ asset('images/logo.png') }}" alt="logo">
            <span>Mitra PawPaw</span>
        </div>

        <div class="user">
            <img src="{{ asset('images/User1.png') }}" alt="user">
            <p>Hana Sobarna</p>
        </div>

        <nav class="menu">
            <a class="active"><i class="fa-solid fa-house"></i> Dashboard</a>
            <a href="/grooming"><i class="fa-solid fa-store"></i> Layanan</a>
            <a><i class="fa-solid fa-truck"></i> Pesanan</a>
            <a><i class="fa-solid fa-tags"></i> Promosi</a>
            <a><i class="fa-solid fa-wallet"></i> Penghasilan Saya</a>
            <a><i class="fa-solid fa-user"></i> Profil</a>
        </nav>

        <div class="help">
            <span>Pusat Bantuan</span>
            <i class="fa-solid fa-right-from-bracket"></i>
        </div>
    </aside>

    <!-- MAIN -->
    <div class="main">

        <!-- TOPBAR -->
        <header class="topbar">
            <div class="left-top">
                <i class="fa-solid fa-bars hamburger" id="hamburger"></i>

                <div class="shop">
                    <img src="{{ asset('images/logoEllo.png') }}" alt="shop">
                    <strong>Ello PetShop Sumedang</strong>
                </div>
            </div>

            <div class="top-icon">
                <i class="fa-regular fa-bell"></i>
                <i class="fa-regular fa-envelope"></i>
            </div>
        </header>

        <!-- CONTENT WRAPPER -->
        <div class="wrapper">

            <!-- CONTENT -->
            <section class="content">
                <div class="card">
                    <h3>Yang Perlu Dilakukan</h3>

                    <div class="stats">
                        <div>
                            <strong>0</strong>
                            <p>Pengiriman Perlu Diproses</p>
                        </div>
                        <div>
                            <strong>0</strong>
                            <p>Pengiriman Telah Diproses</p>
                        </div>
                        <div>
                            <strong>0</strong>
                            <p>Pengembalian / Pembatalan</p>
                        </div>
                        <div>
                            <strong>0</strong>
                            <p>Produk Diblokir / Diturunkan</p>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <h3>Performa Toko</h3>

                    <div class="stats">
                        <div>
                            <p>Penjualan</p>
                            <strong>Rp0</strong>
                            <p>-0,00%</p>
                        </div>
                        <div>
                            <p>Total Pengunjung</p>
                            <strong>0</strong>
                            <p>-0,00%</p>
                        </div>
                        <div>
                            <p>Jumlah Produk Diklik</p>
                            <strong>0</strong>
                            <p>-0,00%</p>
                        </div>
                        <div>
                            <p>Pesanan</p>
                            <strong>0</strong>
                            <p>-0,00%</p>
                        </div>
                        <div>
                            <p>Tingkat Konversi Pesanan</p>
                            <strong>0,00%</strong>
                            <p>-0,00%</p>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <h3>Iklan PawPaw</h3>

                    <div class="stats-b">
                        <span>Maksimalkan Penjualanmu dengan Iklan PawPaw</span>
                        <p>Pelajari lebih lanjut  tentang cara terbaik mengiklankan dan buat iklanmu lebih terjangkau.</p>
                        <div class="b-pelajari">
                         <a href="#">Pelajari lebih lanjut</a>
                        </div>
                       
                    </div>
                    
                </div>
            </section>

            <!-- RIGHT -->
            <aside class="sidecard">
                <div class="box">
                    <h3>Performa Toko</h3>
                    <p><strong>Sangat Baik</strong></p>
                    <p>Semua kriteria telah memenuhi target</p>
                </div>

                <div class="box">
                    <h3>Berita</h3>
                    <p>Lainnya</p>
                </div>
            </aside>

        </div>
    </div>
</div>

<!-- <script>
    const hamburger = document.getElementById('hamburger');
    const sidebar = document.getElementById('sidebar');

    hamburger.addEventListener('click', function () {
        sidebar.classList.toggle('show');
    });
</script> -->

<script>
document.addEventListener('DOMContentLoaded', function () {
    const hamburger = document.getElementById('hamburger');
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('overlay');

    hamburger.addEventListener('click', () => {
        sidebar.classList.toggle('show');
        overlay.classList.toggle('show');
    });

    overlay.addEventListener('click', () => {
        sidebar.classList.remove('show');
        overlay.classList.remove('show');
    });
});
</script>





</body>
</html>
