<div class="admin-sidebar">
    <div class="admin-sidebar-header">
        <h4>Perpustakaan Digital</h4>
    </div>
    <ul class="admin-sidebar-menu">
        <li><a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
        <li><a href="{{ route('admin.users') }}" class="{{ request()->routeIs('admin.users*') ? 'active' : '' }}"><i class="fas fa-users"></i> Kelola User</a></li>
        <li><a href="{{ route('admin.buku') }}" class="{{ request()->routeIs('admin.buku*') ? 'active' : '' }}"><i class="fas fa-book"></i> Kelola Buku</a></li>
        <li><a href="{{ route('admin.peminjaman') }}" class="{{ request()->routeIs('admin.peminjaman*') ? 'active' : '' }}"><i class="fas fa-exchange-alt"></i> Peminjaman</a></li>
        <li><a href="{{ route('admin.laporan.peminjaman') }}" class="{{ request()->routeIs('admin.laporan.peminjaman') ? 'active' : '' }}"><i class="fas fa-chart-bar"></i> Laporan Peminjaman</a></li>
        <li><a href="{{ route('admin.laporan.denda') }}" class="{{ request()->routeIs('admin.laporan.denda') ? 'active' : '' }}"><i class="fas fa-money-bill-wave"></i> Laporan Denda</a></li>
    </ul>
</div>
