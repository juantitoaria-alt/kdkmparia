@extends('layouts.app')
@section('judul', 'Layanan')

@section('konten')

<div style="background: var(--kuning-muda); padding: 50px 24px; text-align:center;">
    <div class="container">
        <span class="section-label">Apa yang Kami Tawarkan</span>
        <h1 class="section-judul" style="margin-top:12px;">Layanan Klinik Aria</h1>
        <p class="section-deskripsi">Kami menyediakan layanan kesehatan komprehensif dengan standar medis terbaik.</p>
    </div>
</div>

<section class="section">
    <div class="container">
        <div class="grid-3">
            @php
            $layanans = [
                ['ikon'=>'🩺','nama'=>'Poli Umum','deskripsi'=>'Pemeriksaan kesehatan umum dan konsultasi dokter untuk berbagai keluhan kesehatan.','harga'=>'Rp 50.000'],
                ['ikon'=>'🦷','nama'=>'Poli Gigi','deskripsi'=>'Perawatan gigi komprehensif termasuk cabut, tambal, scaling, dan estetik gigi.','harga'=>'Rp 80.000'],
                ['ikon'=>'👶','nama'=>'Poli Anak','deskripsi'=>'Perawatan kesehatan anak dari bayi hingga remaja termasuk imunisasi lengkap.','harga'=>'Rp 75.000'],
                ['ikon'=>'🤰','nama'=>'Kandungan & KIA','deskripsi'=>'Pemeriksaan kehamilan rutin, USG, KB, dan kesehatan ibu secara menyeluruh.','harga'=>'Rp 100.000'],
                ['ikon'=>'🔬','nama'=>'Laboratorium','deskripsi'=>'Tes darah lengkap, urine, gula darah, kolesterol, dan berbagai pemeriksaan lainnya.','harga'=>'Mulai Rp 30.000'],
                ['ikon'=>'❤️','nama'=>'Poli Jantung','deskripsi'=>'Pemeriksaan EKG, konsultasi jantung, dan monitoring tekanan darah secara berkala.','harga'=>'Rp 150.000'],
                ['ikon'=>'🦴','nama'=>'Poli Tulang','deskripsi'=>'Konsultasi orthopedi, fisioterapi, dan penanganan cedera otot dan tulang.','harga'=>'Rp 120.000'],
                ['ikon'=>'👁','nama'=>'Poli Mata','deskripsi'=>'Pemeriksaan refraksi, tes buta warna, konsultasi kacamata, dan operasi katarak.','harga'=>'Rp 100.000'],
                ['ikon'=>'💊','nama'=>'Apotek','deskripsi'=>'Penyediaan obat resep dan non-resep dengan harga terjangkau dan konsultasi farmasi.','harga'=>'Sesuai Resep'],
            ];
            @endphp

            @foreach($layanans as $l)
            <div class="card-layanan">
                <div class="ikon-layanan">{{ $l['ikon'] }}</div>
                <h3>{{ $l['nama'] }}</h3>
                <p>{{ $l['deskripsi'] }}</p>
                <div style="margin-top:16px; padding-top:16px; border-top:1px solid #eee; display:flex; justify-content:space-between; align-items:center;">
                    <span style="font-size:13px; color:#555;">Tarif mulai</span>
                    <span style="font-size:14px; font-weight:600; color:var(--kuning-gelap);">{{ $l['harga'] }}</span>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

@endsection