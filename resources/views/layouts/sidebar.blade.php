<div class="sidebar">
    <div class="sidebar-header">
        <h4>Perpustakaan Digital</h4>
    </div>
    @php $role = strtolower(trim(auth()->user()->role ?? 'siswa')); @endphp
    <ul class="sidebar-menu">
        <li><a href="{{ route($role.'.dashboard') }}"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
        <li><a href="{{ route($role.'.katalog') }}"><i class="fas fa-book"></i> Katalog Buku</a></li>
        <li><a href="{{ route($role.'.riwayat') }}"><i class="fas fa-history"></i> Riwayat Peminjaman</a></li>
        <li><a href="{{ route($role.'.denda') }}"><i class="fas fa-money-bill-wave"></i> Denda</a></li>
    </ul>
</div>

