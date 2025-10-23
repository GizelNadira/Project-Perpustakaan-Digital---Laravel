<div class="sidebar">
    <div class="sidebar-header">
        <h4>Perpustakaan Digital</h4>
    </div>
    <ul class="sidebar-menu">
        <li><a href="{{ route('siswa.dashboard') }}"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
        <li><a href="{{ route('siswa.katalog') }}"><i class="fas fa-book"></i> Katalog Buku</a></li>
        <li><a href="{{ route('siswa.riwayat') }}"><i class="fas fa-history"></i> Riwayat Peminjaman</a></li>
        <li><a href="{{ route('siswa.denda') }}"><i class="fas fa-money-bill-wave"></i> Denda</a></li>
    </ul>
</div>

<style>
.sidebar {
    position: fixed;
    left: 0;
    top: 0;
    width: 240px;
    height: 100%;
    background-color: #0d1b2a;
    color: white;
    padding: 20px 0;
    z-index: 1000;
}
.sidebar-header {
    text-align: center;
    padding: 20px;
    border-bottom: 1px solid #162d54;
}
.sidebar-header h4 {
    margin: 0;
    font-size: 18px;
}
.sidebar-menu {
    list-style: none;
    padding: 0;
    margin: 20px 0 0 0;
}
.sidebar-menu li {
    margin: 0;
}
.sidebar-menu li a {
    display: block;
    padding: 15px 20px;
    color: white;
    text-decoration: none;
    transition: 0.3s;
}
.sidebar-menu li a:hover {
    background-color: #162d54;
}
.sidebar-menu li a i {
    margin-right: 10px;
}
</style>
