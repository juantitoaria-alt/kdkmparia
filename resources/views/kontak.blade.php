@extends('layouts.app')
@section('judul', 'Kontak')

@section('konten')

<div style="background: var(--kuning-muda); padding: 50px 24px; text-align:center;">
    <div class="container">
        <span class="section-label">Hubungi Kami</span>
        <h1 class="section-judul" style="margin-top:12px;">Kontak & Pendaftaran</h1>
        <p class="section-deskripsi">Daftarkan diri Anda atau hubungi kami untuk informasi lebih lanjut.</p>
    </div>
</div>

<section class="section">
    <div class="container">
        <div style="display: grid; grid-template-columns: 1fr 1.2fr; gap: 40px; align-items: start;">

            <!-- INFO KONTAK -->
            <div>
                <h2 style="font-size:22px; font-weight:700; margin-bottom:24px;">Informasi Klinik</h2>

                <div class="kontak-info-item">
                    <div class="kontak-ikon">📍</div>
                    <div class="kontak-detail">
                        <h4>Alamat</h4>
                        <p>Jl. Kesehatan No. 10, Payakumbuh, Sumatera Barat</p>
                    </div>
                </div>

                <div class="kontak-info-item">
                    <div class="kontak-ikon">📞</div>
                    <div class="kontak-detail">
                        <h4>Telepon</h4>
                        <p>(0752) 123-4567 | 0812-3456-7890</p>
                    </div>
                </div>

                <div class="kontak-info-item">
                    <div class="kontak-ikon">✉️</div>
                    <div class="kontak-detail">
                        <h4>Email</h4>
                        <p>info@klinikaria.com</p>
                    </div>
                </div>

                <div class="kontak-info-item">
                    <div class="kontak-ikon">⏰</div>
                    <div class="kontak-detail">
                        <h4>Jam Operasional</h4>
                        <p>Senin–Jumat: 07.00–21.00<br>Sabtu–Minggu: 08.00–17.00</p>
                    </div>
                </div>
            </div>

            <!-- FORM DAFTAR -->
            <div class="form-klinik">
                <h2 style="font-size:22px; font-weight:700; margin-bottom:24px;">Form Pendaftaran</h2>

                @if(session('sukses'))
                <div style="background:#E8F5E9; border:1px solid #4CAF50; border-radius:10px; padding:14px 18px; margin-bottom:20px; color:#2E7D32; font-size:14px;">
                    ✅ {{ session('sukses') }}
                </div>
                @endif

                <form action="#" method="POST">
                    @csrf
                    <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px;">
                        <div class="form-group">
                            <label>Nama Lengkap</label>
                            <input type="text" class="form-control" name="nama" placeholder="Masukkan nama">
                        </div>
                        <div class="form-group">
                            <label>No. Telepon</label>
                            <input type="text" class="form-control" name="telepon" placeholder="08xx-xxxx-xxxx">
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Layanan yang Dituju</label>
                        <select class="form-control" name="layanan">
                            <option value="">-- Pilih Layanan --</option>
                            <option>Poli Umum</option>
                            <option>Poli Gigi</option>
                            <option>Poli Anak</option>
                            <option>Kandungan & KIA</option>
                            <option>Laboratorium</option>
                            <option>Poli Jantung</option>
                            <option>Poli Mata</option>
                            <option>Poli Tulang</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Tanggal Kunjungan</label>
                        <input type="date" class="form-control" name="tanggal">
                    </div>
                    <div class="form-group">
                        <label>Keluhan / Pesan</label>
                        <textarea class="form-control" name="keluhan" placeholder="Ceritakan keluhan Anda..."></textarea>
                    </div>
                    <button type="submit" class="btn-submit">📋 Kirim Pendaftaran</button>
                </form>
            </div>
        </div>
    </div>
</section>

@endsection