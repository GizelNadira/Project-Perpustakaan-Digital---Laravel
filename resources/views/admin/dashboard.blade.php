@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<div class="container mt-4" style="background-color: #f7f8fa; min-height: 100vh;">
    <h2 class="mb-4">Selamat Datang, Admin {{ Auth::user()->name }}</h2>
    <div class="row">
        <div class="col-md-3">
            <div class="card text-center shadow-sm p-3">
                <h4>{{ $totalBuku }}</h4>
                <p>Total Buku</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center shadow-sm p-3">
                <h4>{{ $totalPeminjaman }}</h4>
                <p>Total Peminjaman</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center shadow-sm p-3">
                <h4>{{ $totalUser }}</h4>
                <p>Total User</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center shadow-sm p-3">
                <h4>0</h4>
                <p>Guru</p>
            </div>
        </div>
    </div>
</div>
@endsection
