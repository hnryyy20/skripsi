<!-- Top Navbar Component -->
<nav class="top-navbar">
    <div class="navbar-content">
        <!-- Left Side: Mobile Toggle & Greeting -->
        <div class="d-flex align-items-center gap-3">
            <button class="btn btn-link mobile-menu-toggle" onclick="toggleSidebar()">
                <i class="bi bi-list fs-4"></i>
            </button>
            <h6 class="mb-0 fw-semibold">Selamat datang, {{ auth()->user()->nama }}</h6>
        </div>

        <!-- Right Side: Notifications & User Menu -->
        <div class="d-flex align-items-center gap-3">
            
            <!-- Notification Bell -->
            <div class="notification-wrapper position-relative">
                <button class="btn btn-link text-decoration-none position-relative" 
                        type="button" 
                        id="notificationDropdown"
                        data-bs-toggle="dropdown"
                        aria-expanded="false">
                    <i class="bi bi-bell fs-5"></i>
                    @if(auth()->user()->unreadNotificationCount > 0)
                    <span class="notification-badge position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                        {{ auth()->user()->unreadNotificationCount > 99 ? '99+' : auth()->user()->unreadNotificationCount }}
                    </span>
                    @endif
                </button>

                <!-- Notification Dropdown -->
                <ul class="dropdown-menu dropdown-menu-end notification-dropdown" aria-labelledby="notificationDropdown">
                    <li class="dropdown-header d-flex justify-content-between align-items-center">
                        <span class="fw-bold">Notifikasi</span>
                        @if(auth()->user()->unreadNotificationCount > 0)
                        <a href="#" class="small text-primary" onclick="event.preventDefault(); markAllAsRead();">
                            Tandai semua dibaca
                        </a>
                        @endif
                    </li>
                    <li><hr class="dropdown-divider"></li>
                    
                    <div class="notification-list" id="notificationList" style="max-height: 400px; overflow-y: auto;">
                        @forelse(auth()->user()->notifications()->latest()->limit(5)->get() as $notification)
                        <li>
                            <a class="dropdown-item notification-item {{ $notification->is_read ? 'read' : 'unread' }}" 
                               href="{{ route('notifications.read', $notification->id) }}"
                               onclick="event.preventDefault(); markAsRead({{ $notification->id }});">
                                <div class="d-flex align-items-start gap-2">
                                    <div class="notification-icon">
                                        <i class="bi {{ $notification->icon }} text-{{ $notification->color }}"></i>
                                    </div>
                                    <div class="flex-grow-1">
                                        <div class="notification-title fw-semibold">{{ $notification->title }}</div>
                                        <div class="notification-message small text-muted">{{ $notification->message }}</div>
                                        <div class="notification-time small text-muted">
                                            <i class="bi bi-clock"></i> {{ $notification->timeAgo }}
                                        </div>
                                    </div>
                                    @if(!$notification->is_read)
                                    <div class="unread-indicator">
                                        <span class="badge bg-primary rounded-circle" style="width: 8px; height: 8px;"></span>
                                    </div>
                                    @endif
                                </div>
                            </a>
                        </li>
                        @empty
                        <li>
                            <div class="dropdown-item text-center text-muted py-4">
                                <i class="bi bi-bell-slash fs-3 d-block mb-2"></i>
                                Tidak ada notifikasi
                            </div>
                        </li>
                        @endforelse
                    </div>

                    @if(auth()->user()->notifications()->count() > 5)
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <a class="dropdown-item text-center text-primary fw-semibold" href="{{ route('notifications.index') }}">
                            Lihat Semua Notifikasi
                        </a>
                    </li>
                    @endif
                </ul>
            </div>

            <!-- User Menu -->
            <div class="user-menu">
                <div class="dropdown">
                    <button class="btn btn-link text-decoration-none dropdown-toggle d-flex align-items-center gap-2"
                            type="button"
                            data-bs-toggle="dropdown">

                        {{-- Foto profil atau inisial (LOCALHOST) --}}
                        @if(auth()->user()->foto && file_exists(public_path('storage/foto_user/' . auth()->user()->foto)))
                            <img src="{{ asset('storage/foto_user/' . auth()->user()->foto) }}"
                                 class="rounded-circle"
                                 width="40"
                                 height="40"
                                 style="object-fit: cover; border: 2px solid #e2e8f0;">
                        @else
                            <div class="user-avatar">
                                {{ strtoupper(substr(auth()->user()->nama, 0, 1)) }}
                            </div>
                        @endif
                        
                        <!-- User Info (Hidden on Mobile) -->
                        <div class="text-start d-none d-md-block">
                            <div class="fw-semibold small">{{ auth()->user()->nama }}</div>
                            <div class="text-muted" style="font-size: 0.75rem;">
                                {{ auth()->user()->namaRoleLengkap }} - {{ auth()->user()->bidang }}
                            </div>
                        </div>
                    </button>

                    <!-- Dropdown Menu -->
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li>
                            <a class="dropdown-item" href="{{ route('profile.edit') }}">
                                <i class="bi bi-person me-2"></i> Profil
                            </a>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <a class="dropdown-item text-danger"
                               href="#"
                               onclick="event.preventDefault(); document.getElementById('logout-form-navbar').submit();">
                                <i class="bi bi-box-arrow-right me-2"></i> Logout
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</nav>

<!-- Logout Form for Navbar (Hidden) -->
<form id="logout-form-navbar" action="{{ route('logout') }}" method="POST" class="d-none">
    @csrf
</form>

<!-- Notification Styles -->
<style>
.notification-wrapper .notification-badge {
    font-size: 0.65rem;
    padding: 0.25em 0.5em;
    min-width: 20px;
}

.notification-dropdown {
    width: 400px;
    max-width: 90vw;
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
}

.notification-dropdown .dropdown-header {
    padding: 0.75rem 1rem;
    background: #f8f9fa;
    border-bottom: 1px solid #dee2e6;
}

.notification-item {
    padding: 0.75rem 1rem;
    border-bottom: 1px solid #f0f0f0;
    transition: background 0.2s;
}

.notification-item:hover {
    background: #f8f9fa;
}

.notification-item.unread {
    background: #f0f7ff;
}

.notification-item.unread:hover {
    background: #e6f2ff;
}

.notification-icon {
    width: 32px;
    height: 32px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    background: #f0f0f0;
}

.notification-title {
    font-size: 0.9rem;
    margin-bottom: 0.25rem;
}

.notification-message {
    font-size: 0.85rem;
    line-height: 1.4;
    margin-bottom: 0.25rem;
}

.notification-time {
    font-size: 0.75rem;
}
</style>

<!-- Notification JavaScript -->
<script>
// Mark single notification as read
function markAsRead(notificationId) {
    fetch(`/notifications/${notificationId}/read`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            window.location.href = data.redirect || window.location.href;
        }
    })
    .catch(error => console.error('Error:', error));
}

// Mark all notifications as read
function markAllAsRead() {
    fetch('/notifications/read-all', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        }
    })
    .catch(error => console.error('Error:', error));
}

// Auto-refresh notification count every 60 seconds
setInterval(function() {
    fetch('/notifications/count', {
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => response.json())
    .then(data => {
        const badge = document.querySelector('.notification-badge');
        if (badge) {
            if (data.count > 0) {
                badge.textContent = data.count > 99 ? '99+' : data.count;
                badge.style.display = 'block';
            } else {
                badge.style.display = 'none';
            }
        }
    })
    .catch(error => console.error('Error:', error));
}, 60000);
</script>