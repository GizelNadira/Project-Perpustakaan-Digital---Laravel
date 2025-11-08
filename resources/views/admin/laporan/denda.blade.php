@extends('layouts.app')

@section('content')
@include('layouts.admin_sidebar')
<link href="{{ asset('css/admin.css') }}" rel="stylesheet">

<!-- Center content after fixed sidebar and remove small cards inside table -->
<style>
    .content-main{ margin-left: 260px; max-width: 1400px; width: calc(100% - 260px); }
    @media (max-width:1024px){ .content-main{ margin-left:220px; width:calc(100% - 220px); padding-left:1rem; padding-right:1rem } }
    @media (max-width:768px){ .content-main{ margin-left:0 !important; width:100% !important; padding-left:1rem !important; padding-right:1rem !important } }
</style>

<div class="flex">
    <main class="flex-1 content-main mx-auto px-6 py-8 mt-8 gap-6">
        <div class="admin-card">
            <div class="admin-card-header">
                        <h4 class="admin-card-title mb-0">
                            <i class="bi bi-cash-coin"></i> Laporan Denda
                        </h4>
                        <small class="admin-card-subtitle">Ringkasan denda yang belum dibayar</small>
                    </div>
                    <div class="card-body">
                        @if($summary->count() > 0)
                            <div class="table-responsive">
                                <table class="admin-table">
                                    <thead>
                                        <tr>
                                            <th><i class="bi bi-person"></i> Nama Pengguna</th>
                                            <th><i class="bi bi-person-badge"></i> Role</th>
                                            <th class="text-end"><i class="bi bi-cash"></i> Total Denda</th>
                                            <th class="text-center"><i class="bi bi-info-circle"></i> Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($summary as $s)
                                        <tr>
                                            <td>
                                                <strong>{{ $s->name }}</strong>
                                                @if($s->role === 'siswa')
                                                    <br><small class="text-muted">{{ ucfirst($s->role) }}</small>
                                                @elseif($s->role === 'guru')
                                                    <br><small class="text-muted">{{ ucfirst($s->role) }}</small>
                                                @endif
                                            </td>
                                            <td>
                                                {{-- removed small badge/card: show role as plain text for cleaner table --}}
                                                <span class="text-muted">{{ ucfirst($s->role) }}</span>
                                            </td>
                                            <td class="text-end">
                                                <strong class="text-danger">Rp {{ number_format($s->total_denda, 0, ',', '.') }}</strong>
                                            </td>
                                            <td class="text-center">
                                                {{-- removed small badge/card: show status plain --}}
                                                <span class="text-warning">Belum Dibayar</span>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                    <tfoot>
                                        <tr class="table-dark">
                                            <td colspan="2" class="text-end">
                                                <strong>Total Keseluruhan:</strong>
                                            </td>
                                            <td class="text-end">
                                                <strong class="text-danger fs-5">Rp {{ number_format($total, 0, ',', '.') }}</strong>
                                            </td>
                                            <td></td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>

                            
                        @else
                            <div class="admin-empty-state">
                                <i class="bi bi-check-circle"></i>
                                <h3>Tidak Ada Denda</h3>
                                <p>Semua pengguna telah melunasi dendanya.</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
