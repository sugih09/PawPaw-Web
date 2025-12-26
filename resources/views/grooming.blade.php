<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Layanan Grooming - PawPaw</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- FONT AWESOME -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- CSS -->
    <link rel="stylesheet" href="{{ asset('css/grooming.css') }}">
</head>
<body>

<div class="app">

    <!-- SIDEBAR -->
    <aside class="sidebar" id="sidebar">
        <div class="brand">
            <img src="{{ asset('images/logo.png') }}" alt="PawPaw">
            <span>Mitra PawPaw</span>
        </div>

        <div class="user">
            <img src="{{ asset('images/User1.png') }}" alt="PawPaw">
            <p>Hana Sobarna</p>
        </div>

        <nav class="menu">
            <a href="/dashboard"><i class="fa-solid fa-house"></i> Dashboard</a>
            <a href="#" class="active"><i class="fa-solid fa-scissors"></i> Layanan</a>
            <a href="#"><i class="fa-solid fa-truck"></i> Pesanan</a>
            <a href="#"><i class="fa-solid fa-tags"></i> Promosi</a>
            <a href="#"><i class="fa-solid fa-wallet"></i> Penghasilan</a>
            <a href="#"><i class="fa-solid fa-user"></i> Profil</a>
        </nav>

        <div class="help">
            <span>Pusat Bantuan</span>
            <i class="fa-solid fa-right-from-bracket"></i>
        </div>
    </aside>

    <!-- OVERLAY -->
    <div class="overlay" id="overlay" onclick="toggleSidebar()"></div>

    <!-- MAIN -->
    <main class="main">

        <!-- TOPBAR -->
        <header class="topbar">
            <button class="hamburger" onclick="toggleSidebar()">
                <i class="fa-solid fa-bars"></i>
            </button>

            <div class="shop">
                <img src="{{ asset('images/LogoEllo.png') }}" alt="PawPaw">
                <strong>Ello PetShop Sumedang</strong>
            </div>

            <div class="top-icon">
                <i class="fa-regular fa-bell"></i>
                <i class="fa-regular fa-comment"></i>
            </div>
        </header>

        <!-- CONTENT -->
        <section class="content">

            <!-- TAB -->
            <div class="tabs">
                <button class="tab active">Grooming</button>
                <button class="tab">PetShop</button>
            </div>

            <!-- CARD INFO -->
            <div class="clinic-card">
                <img src="{{ asset('images/clinic.png') }}" alt="PawPaw">
                <div class="clinic-info">
                    <h3>Aul’s Pet Clinic</h3>
                    <p class="rating">
                        <i class="fa-solid fa-star"></i> 4.5 (250+ review)
                    </p>
                    <p><i class="fa-solid fa-location-dot"></i> Jl. Angkrek No.100, Sumedang</p>
                    <button class="map-btn">
                        <i class="fa-solid fa-map-location-dot"></i> Lihat di Maps
                    </button>
                </div>
            </div>

            <!-- HEADER TABLE -->
            <div class="table-header">
                <h3>Daftar Layanan Grooming</h3>
                <button class="add-btn">
                    <i class="fa-solid fa-plus"></i> Tambah Layanan Baru
                </button>
            </div>

            <!-- TABLE -->
            <div class="table-box">
                <table>
                    <thead>
                        <tr>
                            <th>Jenis Hewan</th>
                            <th>Nama Layanan</th>
                            <th>Tanggal</th>
                            <th>Catatan</th>
                            <th>Harga</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Kucing</td>
                            <td>Full Grooming</td>
                            <td>15-11-2025</td>
                            <td>-</td>
                            <td class="price">Rp125.000</td>
                        </tr>
                    </tbody>
                </table>
            </div>

        </section>
    </main>
</div>

<!-- JS -->
<script>
function toggleSidebar() {
    document.getElementById('sidebar').classList.toggle('show');
    document.getElementById('overlay').classList.toggle('show');
}
</script>

</body>
</html>
