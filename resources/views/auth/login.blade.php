<x-guest-layout>
    <!-- Session Status -->
    @if (session('status'))
        <div class="alert alert-success d-flex align-items-center mb-4" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>
            <div>{{ session('status') }}</div>
        </div>
    @endif

    <!-- Error Messages -->
    @if ($errors->any())
        <div class="alert alert-danger d-flex align-items-center mb-4" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>
            <div>
                <strong>Oops!</strong> Ada masalah dengan input Anda.
            </div>
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}" id="loginForm">
        @csrf

        <!-- Email Address -->
        <div class="mb-3">
            <label for="email" class="form-label fw-semibold text-secondary mb-2">
                <i class="bi bi-envelope me-2"></i>Alamat Email
            </label>
            <input 
                type="email" 
                class="form-control form-control-lg @error('email') is-invalid @enderror" 
                id="email" 
                name="email" 
                value="{{ old('email') }}" 
                placeholder="Masukkan email Anda" 
                required 
                autofocus 
                autocomplete="username"
            >
            @error('email')
                <div class="invalid-feedback d-block mt-2">
                    <i class="bi bi-exclamation-circle me-1"></i>{{ $message }}
                </div>
            @enderror
        </div>

        <!-- Password -->
        <div class="mb-3">
            <label for="password" class="form-label fw-semibold text-secondary mb-2">
                <i class="bi bi-lock me-2"></i>Password
            </label>
            <div class="input-group">
                <input 
                    type="password" 
                    class="form-control form-control-lg @error('password') is-invalid @enderror" 
                    id="password" 
                    name="password" 
                    placeholder="Masukkan password Anda" 
                    required 
                    autocomplete="current-password"
                >
                <button 
                    class="btn btn-outline-secondary" 
                    type="button" 
                    id="togglePassword"
                    style="border-left: 0;"
                >
                    <i class="bi bi-eye" id="toggleIcon"></i>
                </button>
            </div>
            @error('password')
                <div class="invalid-feedback d-block mt-2">
                    <i class="bi bi-exclamation-circle me-1"></i>{{ $message }}
                </div>
            @enderror
        </div>

        <!-- Remember Me & Forgot Password -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div class="form-check">
                <input 
                    class="form-check-input" 
                    type="checkbox" 
                    id="remember_me" 
                    name="remember"
                >
                <label class="form-check-label" for="remember_me">
                    Ingat Saya
                </label>
            </div>

            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="text-primary text-decoration-none fw-semibold">
                    Lupa Password?
                </a>
            @endif
        </div>

        <!-- Login Button -->
        <button type="submit" class="btn btn-primary btn-lg w-100 mb-3 fw-semibold" id="loginBtn">
            <i class="bi bi-box-arrow-in-right me-2"></i>
            Login ke Sistem
        </button>

        <!-- Additional Info -->
        <div class="text-center mt-3">
            <small class="text-muted">
                <i class="bi bi-info-circle me-1"></i>
                Hubungi administrator jika Anda mengalami kendala login
            </small>
        </div>
    </form>

    <style>
        /* Form Control Styling */
        .form-control-lg {
            height: 55px;
            font-size: 1rem;
            border-radius: 10px;
            border: 2px solid #e2e8f0;
            padding: 0.75rem 1.25rem;
            transition: all 0.3s ease;
        }

        .form-control-lg:focus {
            border-color: #0d6efd;
            box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.15);
            transform: translateY(-2px);
        }

        .form-control-lg::placeholder {
            color: #94a3b8;
        }

        /* Input Group Password */
        .input-group .form-control-lg {
            border-right: 0;
        }

        .input-group .btn-outline-secondary {
            height: 55px;
            border: 2px solid #e2e8f0;
            border-left: 0;
            border-radius: 0 10px 10px 0;
            background: white;
            color: #64748b;
            transition: all 0.3s ease;
            min-width: 55px;
        }

        .input-group .btn-outline-secondary:hover {
            background: #f8fafc;
            color: #0d6efd;
            border-color: #e2e8f0;
        }

        .input-group .form-control-lg:focus ~ .btn-outline-secondary,
        .input-group .form-control-lg:focus {
            border-color: #0d6efd;
        }

        /* Label Styling */
        .form-label {
            font-size: 0.95rem;
            color: #475569;
            margin-bottom: 0.5rem;
        }

        /* Error State */
        .form-control.is-invalid {
            border-color: #dc3545;
            background-image: none;
        }

        .form-control.is-invalid:focus {
            border-color: #dc3545;
            box-shadow: 0 0 0 0.25rem rgba(220, 53, 69, 0.15);
        }

        .invalid-feedback {
            font-size: 0.875rem;
            color: #dc3545;
            margin-top: 0.5rem;
        }

        /* Checkbox */
        .form-check-input {
            width: 1.2em;
            height: 1.2em;
            border-radius: 0.35em;
            border: 2px solid #cbd5e1;
            cursor: pointer;
        }

        .form-check-input:checked {
            background-color: #0d6efd;
            border-color: #0d6efd;
        }

        .form-check-label {
            color: #475569;
            font-size: 0.95rem;
            cursor: pointer;
            user-select: none;
        }

        /* Button */
        .btn-primary.btn-lg {
            height: 55px;
            font-size: 1.05rem;
            border-radius: 10px;
            background: linear-gradient(135deg, #0d6efd 0%, #0284c7 100%);
            border: none;
            box-shadow: 0 4px 15px rgba(13, 110, 253, 0.3);
            transition: all 0.3s ease;
        }

        .btn-primary.btn-lg:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 25px rgba(13, 110, 253, 0.4);
        }

        .btn-primary.btn-lg:active {
            transform: translateY(0);
        }

        .btn-primary.btn-lg:disabled {
            opacity: 0.7;
            cursor: not-allowed;
        }

        /* Alert Styling */
        .alert {
            border-radius: 10px;
            border: none;
            padding: 1rem 1.25rem;
        }

        /* Smooth transitions */
        input, button, a {
            transition: all 0.3s ease;
        }

        /* Loading Spinner */
        .spinner-border-sm {
            width: 1.2rem;
            height: 1.2rem;
            border-width: 0.2em;
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Password Toggle Functionality
            const togglePassword = document.getElementById('togglePassword');
            const passwordInput = document.getElementById('password');
            const toggleIcon = document.getElementById('toggleIcon');

            if (togglePassword && passwordInput && toggleIcon) {
                togglePassword.addEventListener('click', function(e) {
                    e.preventDefault();
                    
                    // Toggle password visibility
                    if (passwordInput.type === 'password') {
                        passwordInput.type = 'text';
                        toggleIcon.classList.remove('bi-eye');
                        toggleIcon.classList.add('bi-eye-slash');
                    } else {
                        passwordInput.type = 'password';
                        toggleIcon.classList.remove('bi-eye-slash');
                        toggleIcon.classList.add('bi-eye');
                    }
                });
            }

            // Form Submit Loading State
            const loginForm = document.getElementById('loginForm');
            const loginBtn = document.getElementById('loginBtn');

            if (loginForm && loginBtn) {
                loginForm.addEventListener('submit', function() {
                    loginBtn.disabled = true;
                    loginBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Logging in...';
                });
            }

            // Auto-hide alerts after 5 seconds
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                setTimeout(() => {
                    alert.style.transition = 'opacity 0.3s ease';
                    alert.style.opacity = '0';
                    setTimeout(() => alert.remove(), 300);
                }, 5000);
            });
        });
    </script>
</x-guest-layout>