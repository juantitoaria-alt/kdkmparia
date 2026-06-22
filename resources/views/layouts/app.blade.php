<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Klinik Aria - @yield('judul', 'Kesehatan Terpercaya')</title>
    <link rel="stylesheet" href="{{ asset('css/klinik.css') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
</head>
<body>

    <!-- NAVBAR -->
    <nav class="navbar-klinik">
        <div class="navbar-inner">
            <a href="{{ route('home') }}" class="logo-area">
                <div class="logo-icon">🏥</div>
                <div class="logo-teks">
                    <h1>Klinik Aria</h1>
                    <span>Kesehatan Anda, Prioritas Kami</span>
                </div>
            </a>
            <ul class="nav-menu">
                <li><a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'aktif' : '' }}">Beranda</a></li>
                <li><a href="{{ route('layanan') }}" class="{{ request()->routeIs('layanan') ? 'aktif' : '' }}">Layanan</a></li>
                <li><a href="{{ route('dokter') }}" class="{{ request()->routeIs('dokter') ? 'aktif' : '' }}">Dokter</a></li>
                <li><a href="{{ route('kontak') }}" class="{{ request()->routeIs('kontak') ? 'aktif' : '' }}">Kontak</a></li>
                <li><a href="{{ route('kontak') }}" class="btn-daftar">Daftar Sekarang</a></li>
            </ul>
        </div>
    </nav>

    <!-- KONTEN UTAMA -->
    @yield('konten')

    <!-- FOOTER -->
    <footer class="footer">
        <div class="footer-inner">
            <div class="footer-grid">
                <div class="footer-brand">
                    <h3>🏥 Klinik Aria</h3>
                    <p>Memberikan pelayanan kesehatan terbaik dengan tenaga medis profesional dan fasilitas modern untuk masyarakat.</p>
                </div>
                <div class="footer-kolom">
                    <h4>Layanan</h4>
                    <ul>
                        <li><a href="#">Umum</a></li>
                        <li><a href="#">Gigi</a></li>
                        <li><a href="#">Anak</a></li>
                        <li><a href="#">Kandungan</a></li>
                    </ul>
                </div>
                <div class="footer-kolom">
                    <h4>Informasi</h4>
                    <ul>
                        <li><a href="{{ route('home') }}">Beranda</a></li>
                        <li><a href="{{ route('layanan') }}">Layanan</a></li>
                        <li><a href="{{ route('dokter') }}">Dokter</a></li>
                        <li><a href="{{ route('kontak') }}">Kontak</a></li>
                    </ul>
                </div>
                <div class="footer-kolom">
                    <h4>Jam Buka</h4>
                    <ul>
                        <li><a href="#">Senin - Jumat</a></li>
                        <li><a href="#">07:00 - 21:00</a></li>
                        <li><a href="#">Sabtu - Minggu</a></li>
                        <li><a href="#">08:00 - 17:00</a></li>
                    </ul>
                </div>
            </div>
            <div class="footer-bawah">
                <p>© 2024 Klinik Aria. Semua hak dilindungi undang-undang.</p>
            </div>
        </div>
    </footer>

</body>
</html>