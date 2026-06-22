@extends('layouts.app')
@section('judul', 'Dokter Kami')

@section('konten')

<div style="background: var(--kuning-muda); padding: 50px 24px; text-align:center;">
    <div class="container">
        <span class="section-label">Tim Medis Profesional</span>
        <h1 class="section-judul" style="margin-top:12px;">Dokter Klinik Aria</h1>
        <p class="section-deskripsi">Ditangani oleh dokter-dokter berpengalaman dan berdedikasi tinggi.</p>
    </div>
</div>

<section class="section">
    <div class="container">
        <div class="grid-4">
            @php
            $dokters = [
                ['nama'=>'dr. Rina Sari, Sp.PD','spesialis'=>'Penyakit Dalam','emoji'=>'👩‍⚕️','jadwal'=>'Senin, Rabu, Jumat'],
                ['nama'=>'dr. Ahmad Fauzi, Sp.A','spesialis'=>'Anak','emoji'=>'👨‍⚕️','jadwal'=>'Selasa, Kamis'],
                ['nama'=>'drg. Sinta Dewi','spesialis'=>'Gigi','emoji'=>'👩‍⚕️','jadwal'=>'Senin s/d Sabtu'],
                ['nama'=>'dr. Budi Santoso, SpOG','spesialis'=>'Kandungan','emoji'=>'👨‍⚕️','jadwal'=>'Rabu, Jumat, Sabtu'],
                ['nama'=>'dr. Maya Putri, Sp.JP','spesialis'=>'Jantung','emoji'=>'👩‍⚕️','jadwal'=>'Senin, Kamis'],
                ['nama'=>'dr. Hendra Wijaya','spesialis'=>'Umum','emoji'=>'👨‍⚕️','jadwal'=>'Setiap Hari'],
                ['nama'=>'dr. Lestari, Sp.M','spesialis'=>'Mata','emoji'=>'👩‍⚕️','jadwal'=>'Selasa, Jumat'],
                ['nama'=>'dr. Roni Prasetyo, Sp.OT','spesialis'=>'Tulang','emoji'=>'👨‍⚕️','jadwal'=>'Senin, Rabu'],
            ];
            @endphp

            @foreach($dokters as $d)
            <div class="card-dokter">
                <div class="foto-dokter">{{ $d['emoji'] }}</div>
                <div class="info-dokter">
                    <h3>{{ $d['nama'] }}</h3>
                    <span class="spesialis-badge">{{ $d['spesialis'] }}</span>
                    <p class="jadwal-dokter">📅 {{ $d['jadwal'] }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

@endsection