@extends('layouts.app')

@section('content')
<div class="container-fluid px-4">
    <div class="row">
        <div class="col-12">
            <!-- Header -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2><i class="bi bi-bell"></i> Notifikasi</h2>
                <div>
                    @if($unreadCount > 0)
                    <button class="btn btn-primary me-2" onclick="markAllAsRead()">
                        <i class="bi bi-check-all"></i> Tandai Semua Dibaca
                    </button>
                    @endif
                    <button class="btn btn-outline-secondary" onclick="location.reload()">
                        <i class="bi bi-arrow-clockwise"></i> Refresh
                    </button>
                </div>
            </div>

            <!-- Stats -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card">
                        <div class="card-body text-center">
                            <h3 class="text-primary">{{ $notifications->total() }}</h3>
                            <p class="text-muted mb-0">Total Notifikasi</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card">
                        <div class="card-body text-center">
                            <h3 class="text-danger">{{ $unreadCount }}</h3>
                            <p class="text-muted mb-0">Belum Dibaca</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card">
                        <div class="card-body text-center">
                            <h3 class="text-warning">
                                {{ $notifications->where('priority', 'high')->count() + $notifications->where('priority', 'critical')->count() }}
                            </h3>
                            <p class="text-muted mb-0">Prioritas Tinggi</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card">
                        <div class="card-body text-center">
                            <h3 class="text-success">{{ $notifications->total() - $unreadCount }}</h3>
                            <p class="text-muted mb-0">Sudah Dibaca</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Notifications List -->
            <div class="card">
                <div class="card-body">
                    @forelse($notifications as $notification)
                    <div class="notification-item {{ $notification->is_read ? 'read' : 'unread' }} p-3 mb-2 border-bottom"
                         onclick="openNotification({{ $notification->id }}, '{{ $notification->kegiatan_id ? route('kegiatan.show', $notification->kegiatan_id) : '#' }}')">
                        <div class="row align-items-center">
                            <!-- Icon -->
                            <div class="col-auto">
                                <div class="notification-icon-lg bg-{{ $notification->color }}">
                                    <i class="bi {{ $notification->icon }}"></i>
                                </div>
                            </div>

                            <!-- Content -->
                            <div class="col">
                                <div class="d-flex justify-content-between align-items-start mb-1">
                                    <h6 class="mb-0">
                                        {{ $notification->title }}
                                        @if(!$notification->is_read)
                                        <span class="badge bg-primary ms-2">Baru</span>
                                        @endif
                                    </h6>
                                    <div>
                                        <span class="badge bg-{{ $notification->priority === 'critical' ? 'danger' : ($notification->priority === 'high' ? 'warning' : 'secondary') }}">
                                            {{ strtoupper($notification->priority) }}
                                        </span>
                                        <small class="text-muted ms-2">{{ $notification->timeAgo }}</small>
                                    </div>
                                </div>

                                <p class="text-muted mb-1">{{ $notification->message }}</p>

                                @if($notification->kegiatan)
                                <div class="small">
                                    <i class="bi bi-folder"></i>
                                    <strong>Kegiatan:</strong> {{ $notification->kegiatan->nama_kegiatan }}
                                    <span class="badge bg-{{ $notification->kegiatan->statusColor }} ms-2">
                                        {{ ucfirst($notification->kegiatan->status) }}
                                    </span>
                                </div>
                                @endif
                            </div>

                            <!-- Actions -->
                            <div class="col-auto">
                                @if(!$notification->is_read)
                                <button class="btn btn-sm btn-outline-primary" 
                                        onclick="event.stopPropagation(); markAsRead({{ $notification->id }})">
                                    <i class="bi bi-check"></i> Tandai Dibaca
                                </button>
                                @endif
                                <button class="btn btn-sm btn-outline-danger" 
                                        onclick="event.stopPropagation(); deleteNotification({{ $notification->id }})">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-5">
                        <i class="bi bi-bell-slash fs-1 text-muted"></i>
                        <h5 class="mt-3">Tidak Ada Notifikasi</h5>
                        <p class="text-muted">Anda tidak memiliki notifikasi saat ini</p>
                    </div>
                    @endforelse
                </div>

                <!-- Pagination -->
                @if($notifications->hasPages())
                <div class="card-footer">
                    {{ $notifications->links() }}
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.notification-item {
    border-radius: 8px;
    transition: all 0.2s;
    cursor: pointer;
}

.notification-item:hover {
    background: #f8f9fa;
    transform: translateX(5px);
}

.notification-item.unread {
    background: #f0f7ff;
    border-left: 4px solid #0d6efd;
}

.notification-item.unread:hover {
    background: #e6f2ff;
}

.notification-icon-lg {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    color: white;
}

.bg-danger { background-color: #dc3545 !important; }
.bg-warning { background-color: #ffc107 !important; }
.bg-success { background-color: #198754 !important; }
.bg-info { background-color: #0dcaf0 !important; }
.bg-primary { background-color: #0d6efd !important; }
</style>
@endpush

@push('scripts')
<script>
// Open notification (mark as read and redirect)
function openNotification(notificationId, url) {
    fetch(`/notifications/${notificationId}/read`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success && url !== '#') {
            window.location.href = url;
        }
    });
}

// Mark as read
function markAsRead(notificationId) {
    fetch(`/notifications/${notificationId}/read`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        }
    });
}

// Mark all as read
function markAllAsRead() {
    fetch('/notifications/read-all', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        }
    });
}

// Delete notification
function deleteNotification(notificationId) {
    if (!confirm('Hapus notifikasi ini?')) return;
    
    fetch(`/notifications/${notificationId}`, {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        }
    });
}
</script>
@endpush
