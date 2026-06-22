@extends('layouts.app')
@section('judul', 'Beranda')

@section('konten')

<!-- HERO -->
<section class="hero-section">
    <div class="hero-inner">
        <div class="hero-teks">
            <span class="hero-badge">✨ Klinik Terpercaya</span>
            <h2>Kesehatan Anda<br>adalah <span>Prioritas Kami</span></h2>
            <p>Klinik Aria hadir dengan dokter-dokter berpengalaman dan fasilitas modern untuk menjaga kesehatan Anda dan keluarga.</p>
            <div class="hero-tombol">
                <a href="{{ route('kontak') }}" class="btn-primer">Daftar Berobat</a>
                <a href="{{ route('layanan') }}" class="btn-sekunder">Lihat Layanan</a>
            </div>
        </div>
        <div class="hero-gambar">
            <div class="hero-ilustrasi">
                <p style="font-size:13px; font-weight:600; color:#555; margin-bottom:8px;">Statistik Klinik Aria</p>
                <div style="font-size:48px; text-align:center; margin: 16px 0;">🏥</div>
                <div class="stat-grid">
                    <div class="stat-item">
                        <div class="stat-angka">5.000+</div>
                        <div class="stat-label">Pasien Puas</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-angka">12+</div>
                        <div class="stat-label">Dokter Ahli</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-angka">8</div>
                        <div class="stat-label">Spesialisasi</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-angka">10Th</div>
                        <div class="stat-label">Pengalaman</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- LAYANAN UNGGULAN -->
<section class="section">
    <div class="container">
        <div class="section-header">
            <span class="section-label">Layanan Kami</span>
            <h2 class="section-judul">Pelayanan Kesehatan Lengkap</h2>
            <p class="section-deskripsi">Kami menyediakan berbagai layanan kesehatan dengan standar medis tinggi dan peralatan modern.</p>
        </div>
        <div class="grid-3">
            <div class="card-layanan">
                <div class="ikon-layanan">🩺</div>
                <h3>Poli Umum</h3>
                <p>Pemeriksaan kesehatan umum, konsultasi dokter, dan penanganan penyakit ringan hingga sedang.</p>
            </div>
            <div class="card-layanan">
                <div class="ikon-layanan">🦷</div>
                <h3>Poli Gigi</h3>
                <p>Perawatan gigi lengkap mulai dari cabut, tambal, scaling, hingga pembuatan gigi palsu.</p>
            </div>
            <div class="card-layanan">
                <div class="ikon-layanan">👶</div>
                <h3>Poli Anak</h3>
                <p>Pemeriksaan tumbuh kembang anak, imunisasi, dan penanganan penyakit pada bayi dan anak.</p>
            </div>
            <div class="card-layanan">
                <div class="ikon-layanan">🤰</div>
                <h3>Kandungan</h3>
                <p>Pemeriksaan kehamilan, USG, KB, dan perawatan kesehatan ibu hamil secara menyeluruh.</p>
            </div>
            <div class="card-layanan">
                <div class="ikon-layanan">🔬</div>
                <h3>Laboratorium</h3>
                <p>Pemeriksaan darah, urine, dan berbagai tes laboratorium dengan alat modern dan hasil cepat.</p>
            </div>
            <div class="card-layanan">
                <div class="ikon-layanan">💊</div>
                <h3>Apotek</h3>
                <p>Tersedia obat-obatan lengkap dengan harga terjangkau dan pelayanan farmasi profesional.</p>
            </div>
        </div>
    </div>
</section>

<!-- KENAPA KLINIK ARIA -->
<section class="section section-abu">
    <div class="container">
        <div class="section-header">
            <span class="section-label">Keunggulan Kami</span>
            <h2 class="section-judul">Mengapa Pilih Klinik Aria?</h2>
        </div>
        <div class="grid-4">
            <div style="text-align:center; padding: 24px;">
                <div style="font-size:44px; margin-bottom:16px;">⭐</div>
                <h3 style="font-size:16px; font-weight:600; margin-bottom:8px;">Dokter Berpengalaman</h3>
                <p style="font-size:13px; color:#555;">Tim dokter kami berpengalaman di bidangnya masing-masing.</p>
            </div>
            <div style="text-align:center; padding: 24px;">
                <div style="font-size:44px; margin-bottom:16px;">🏆</div>
                <h3 style="font-size:16px; font-weight:600; margin-bottom:8px;">Fasilitas Modern</h3>
                <p style="font-size:13px; color:#555;">Peralatan medis terkini untuk diagnosis yang akurat dan tepat.</p>
            </div>
            <div style="text-align:center; padding: 24px;">
                <div style="font-size:44px; margin-bottom:16px;">💛</div>
                <h3 style="font-size:16px; font-weight:600; margin-bottom:8px;">Harga Terjangkau</h3>
                <p style="font-size:13px; color:#555;">Biaya layanan yang transparan dan terjangkau untuk semua kalangan.</p>
            </div>
            <div style="text-align:center; padding: 24px;">
                <div style="font-size:44px; margin-bottom:16px;">⏰</div>
                <h3 style="font-size:16px; font-weight:600; margin-bottom:8px;">Pelayanan Cepat</h3>
                <p style="font-size:13px; color:#555;">Antrian teratur dan penanganan pasien yang cepat dan efisien.</p>
            </div>
        </div>
    </div>
</section>

<!-- CTA -->
<section style="background: var(--kuning-utama); padding: 60px 24px; text-align:center;">
    <h2 style="font-size:32px; font-weight:700; color:#1A1A1A; margin-bottom:14px;">Butuh Konsultasi Medis?</h2>
    <p style="font-size:15px; color:#444; margin-bottom:30px;">Hubungi kami sekarang atau daftar secara online untuk mendapatkan pelayanan terbaik.</p>
    <a href="{{ route('kontak') }}" class="btn-sekunder" style="display:inline-block;">📞 Hubungi Sekarang</a>
</section>

@endsection