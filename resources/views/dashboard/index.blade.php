@extends('layouts.app')

@section('content')
<style>
    body {
        font-family: 'Poppins', sans-serif;
        background-color: #f7f8fa;
    }
    .dashboard-container {
        max-width: 900px;
        margin: 60px auto;
        background: #fff;
        border-radius: 16px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        padding: 40px 50px;
        text-align: center;
    }
    .dashboard-container h1 {
        font-weight: 600;
        font-size: 24px;
        color: #1d3557;
        margin-bottom: 15px;
    }
    .dashboard-container p {
        color: #555;
        font-size: 15px;
        margin-bottom: 30px;
    }
    .stats {
        display: flex;
        justify-content: space-around;
        margin-top: 30px;
    }
    .stat-box {
        background: #1d3557;
        color: #fff;
        border-radius: 12px;
        padding: 25px 40px;
        width: 220px;
        box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);
    }
    .stat-box h3 {
        margin: 0;
        font-size: 28px;
        font-weight: 600;
    }
    .stat-box span {
        display: block;
        font-size: 14px;
        margin-top: 6px;
        opacity: 0.9;
    }
</style>

<div class="dashboard-container">
    <h1>Halo, {{ Auth::user()->name }} :3</h1>
    <p>Selamat datang di Perpustakaan Digital sebagai <strong>{{ ucfirst(Auth::user()->role) }}</strong>.</p>

    <div class="stats">
        <div class="stat-box">
            <h3>{{ $totalBuku ?? 0 }}</h3>
            <span>Total Buku</span>
        </div>
        <div class="stat-box">
            <h3>{{ $totalUser ?? 0 }}</h3>
            <span>Total Pengguna</span>
        </div>
        <div class="stat-box">
            <h3>{{ $totalPeminjaman ?? 0 }}</h3>
            <span>Total Peminjaman</span>
        </div>
    </div>
</div>
@endsection
