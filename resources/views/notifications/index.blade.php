@extends('layouts.app')
@section('content')
<style>
  /* Overlay putih full-screen menutupi sidebar, di bawah topbar */
  .notif-overlay {
    position: fixed;
    inset: 0;
    background: #ffffff;
    z-index: 1000; /* topbar punya z-index:1001 */
  }
  /* Konten notifikasi di atas overlay dan di bawah topbar */
  .notif-content {
    position: relative;
    z-index: 1002;
  }
  .notification-item { border-radius: 10px; margin-bottom: 10px; }
  .notification-header, .notification-toolbar, .notification-list { padding-left: 16px; padding-right: 16px; }
  @media (max-width: 768px) {
    .notification-header, .notification-toolbar, .notification-list { padding-left: 12px; padding-right: 12px; }
  }
</style>
<div class="notif-overlay"></div>
<div class="notif-content">
  @php $role = auth()->user()->role ?? 'siswa'; @endphp
  <div class="d-flex align-items-center justify-content-between mb-3 notification-header">
    <div>
      <a href="{{ route($role === 'admin' ? 'admin.dashboard' : ($role === 'guru' ? 'guru.dashboard' : 'siswa.dashboard')) }}" class="btn btn-light border">
        <i class="bi bi-arrow-left"></i> Kembali
      </a>
    </div>
    <h2 class="mb-0">Notifikasi</h2>
  </div>
  @if($notifications->count() === 0)
    <div class="alert alert-info mx-3 mx-md-4">Belum ada notifikasi.</div>
  @else
    <div class="notification-toolbar">
    <form method="POST" action="{{ route('notifications.readAll') }}" class="mb-3">
      @csrf
      <button type="submit" class="btn btn-sm btn-outline-primary">
        <i class="bi bi-check2-all"></i> Tandai semua sudah dibaca
      </button>
    </form>
    </div>
    <div class="notification-list">
    <ul class="list-group">
      @foreach($notifications as $n)
        @php $data = $n->data ?? []; @endphp
        <li class="list-group-item d-flex justify-content-between align-items-start notification-item {{ is_null($n->read_at) ? 'list-group-item-warning' : '' }}">
          <div class="ms-2 me-auto">
            <div class="fw-bold">{{ $data['title'] ?? class_basename($n->type) }}</div>
            <div>{{ $data['message'] ?? '' }}</div>
            @if(!empty($data['link']))
              <a href="{{ $data['link'] }}" class="small">Lihat</a>
            @endif
          </div>
          <span class="badge bg-light text-muted">{{ $n->created_at->diffForHumans() }}</span>
        </li>
      @endforeach
    </ul>
    <div class="mt-3">{{ $notifications->links() }}</div>
    </div>
  @endif
</div>
@endsection
