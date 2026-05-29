@extends('frontend.layouts.app')
@section('title', 'Login - Multi Role System')
@section('content')
<div class="container-fluid py-5" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh;margin-top: 163px;">
    <div class="row justify-content-center align-items-center">
        <div class="col-md-8 col-lg-10">
            <div class="card border-0 shadow-lg rounded-3 overflow-hidden">
                <div class="row g-0">
                    <!-- Left Side - Image/Branding -->
                    <div class="col-md-6 d-none d-md-block">
                        <div class="h-100 d-flex align-items-center justify-content-center p-5 text-white" 
                             style="background: linear-gradient(135deg, #4e54c8 0%, #8f94fb 100%);">
                            <div class="text-center">
                                <i class="fas fa-user-lock fa-5x mb-4"></i>
                                <h2 class="fw-bold">Welcome Back</h2>
                                <p class="lead">Login to continue your journey</p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Right Side - Login Form -->
                    <div class="col-md-6">
                        <div class="p-4 p-md-5">
                            <div class="text-center mb-4">
                                <h3 class="fw-bold text-primary">Sign In</h3>
                                <p class="text-muted">Select role and enter credentials</p>
                            </div>

                            <!-- Success Message -->
                            @if(session('success'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                            @endif

                            <!-- Error Messages -->
                            @if($errors->any())
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <div class="d-flex">
                                    <i class="fas fa-exclamation-triangle me-2 mt-1"></i>
                                    <div>
                                        @foreach($errors->all() as $error)
                                        <div>{{ $error }}</div>
                                        @endforeach
                                    </div>
                                </div>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                            @endif

                            <form method="POST" action="{{ route('login') }}" id="loginForm">
                                @csrf
                                @if(old('redirect', request('redirect')))
                                    <input type="hidden" name="redirect" value="{{ old('redirect', request('redirect')) }}">
                                @endif

                                <!-- Role Selection -->
                                <div class="mb-4">
                                    <label class="form-label fw-bold">Login as:</label>
                                    <div class="d-flex flex-wrap gap-2">
                                        @foreach([
                                            'student' => 'Student',
                                            'teacher' => 'Teacher', 
                                            'parent' => 'Parent',
                                            'staff' => 'Staff',
                                            'school' => 'School/Institute',
                                        ] as $type => $label)
                                        <div class="flex-fill">
                                            <input type="radio" name="type" id="login_{{ $type }}" 
                                                   value="{{ $type }}" class="btn-check" 
                                                   {{ old('type') == $type ? 'checked' : '' }}
                                                   required>
                                            <label for="login_{{ $type }}" class="btn btn-outline-primary w-100">
                                                <i class="fas fa-{{ $type == 'student' ? 'graduation-cap' : ($type == 'teacher' ? 'chalkboard-teacher' : ($type == 'school' ? 'building' : ($type == 'admin' ? 'user-shield' : ($type == 'staff' ? 'user-tie' : 'users')))) }} me-2"></i>
                                                {{ $label }}
                                            </label>
                                        </div>
                                        @endforeach
                                    </div>
                                    @error('type')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Email -->
                                <div class="mb-3">
                                    <label for="email" class="form-label">Email Address</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                        <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                               id="email" name="email" 
                                               value="{{ old('email') }}" 
                                               required placeholder="admin@demo.com">
                                    </div>
                                    @error('email')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Password -->
                                <div class="mb-3">
                                    <label for="password" class="form-label">Password</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                        <input type="password" class="form-control @error('password') is-invalid @enderror" 
                                               id="password" name="password" required
                                               placeholder="Enter password">
                                        <button class="btn btn-outline-secondary" type="button" id="toggleLoginPassword">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                    </div>
                                    @error('password')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Remember & Forgot -->
                                <div class="d-flex justify-content-between align-items-center mb-4">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="remember" name="remember"
                                               {{ old('remember') ? 'checked' : '' }}>
                                        <label class="form-check-label" for="remember">Remember me</label>
                                    </div>
                                    <a href="#" class="text-primary">Forgot Password?</a>
                                </div>

                                <!-- Submit Button -->
                                <button type="submit" class="btn btn-primary w-100 py-3 mb-3" id="loginBtn">
                                    <i class="fas fa-sign-in-alt me-2"></i>Login
                                </button>

                                <!-- Social Login (Optional) -->
                                <div class="text-center mb-4">
                                    <p class="text-muted mb-2">Or continue with</p>
                                    <div class="d-flex justify-content-center gap-3">
                                        <a href="{{ route('auth.google.redirect') }}@if(request('redirect'))?redirect={{ urlencode(request('redirect')) }}@endif" class="btn btn-outline-danger">
                                            <i class="fab fa-google me-2"></i>Google
                                        </a>
                                    </div>
                                </div>

                                <!-- Register Link -->
                                <div class="text-center">
                                    <p class="mb-0">Don't have an account? 
                                        <a href="{{ route('register') }}" class="text-primary fw-bold">Register Now</a>
                                    </p>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.btn-check:checked + .btn-outline-primary {
    background: linear-gradient(135deg, #4e54c8 0%, #8f94fb 100%);
    color: white;
    border-color: #4e54c8;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Password toggle
    const toggleBtn = document.getElementById('toggleLoginPassword');
    const password = document.getElementById('password');
    
    if (toggleBtn) {
        toggleBtn.addEventListener('click', function() {
            const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
            password.setAttribute('type', type);
            this.innerHTML = type === 'password' ? '<i class="fas fa-eye"></i>' : '<i class="fas fa-eye-slash"></i>';
        });
    }

    // Form submission loading
    const loginForm = document.getElementById('loginForm');
    const loginBtn = document.getElementById('loginBtn');
    
    if (loginForm) {
        loginForm.addEventListener('submit', function() {
            loginBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Logging in...';
            loginBtn.disabled = true;
        });
    }
});
</script>
@endsection