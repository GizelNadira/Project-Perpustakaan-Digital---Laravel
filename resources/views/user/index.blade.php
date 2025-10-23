@extends('layouts.app')

@section('title', 'Dashboard User')

@section('content')
<div class="container py-4" style="background-color: #f7f8fa; min-height: 100vh;">
    <div class="text-center mb-4">
        <h3>👋 Halo, {{ $user->name }}!</h3>
        <p class="text-muted">Selamat datang di perpustakaan digitalmu</p>
    </div>

    <div class="row text-center">
        <div class="col-md-4">
            <div class="card shadow-sm border-0 mb-3">
                <div class="card-body">
                    <h5>Total Buku</h5>
                    <h3>{{ $totalBuku }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm border-0 mb-3">
                <div class="card-body">
                    <h5>Total Peminjaman</h5>
                    <h3>{{ $totalPeminjaman }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm border-0 mb-3">
                <div class="card-body">
                    <h5>Denda Aktif</h5>
                    <h3>
                        {{ \App\Models\Peminjaman::where('id_user', $user->id)->sum('denda') ? 'Rp '.number_format(\App\Models\Peminjaman::where('id_user', $user->id)->sum('denda'), 0, ',', '.') : '-' }}
                    </h3>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
