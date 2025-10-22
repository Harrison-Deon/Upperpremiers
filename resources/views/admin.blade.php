{{-- resources/views/admin.blade.php --}}
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Admin Portal</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    <link rel="icon" type="image/png" href="{{ asset('images/ui.png') }}">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
</head>
<body class="admin-body">
    <div class="admin-background">
        <div class="admin-glow glow-1"></div>
        <div class="admin-glow glow-2"></div>
        <div class="admin-glow glow-3"></div>
        <div class="admin-particles" id="admin-particles"></div>
    </div>

    <div class="admin-container">
        <div class="admin-card">
            <div class="admin-card-header">
                <div class="admin-logo">
                    <i class="fas fa-shield-alt"></i>
                    <span>Admin Portal</span>
                </div>
                <div class="admin-badge">
                    <i class="fas fa-lock"></i>
                    <span>Secure Access</span>
                </div>
            </div>

            <div class="admin-card-body">
                @if ($errors->any())
                    <div class="admin-alert error">
                        <div class="alert-icon">
                            <i class="fas fa-exclamation-triangle"></i>
                        </div>
                        <div class="alert-content">
                            <h4>Validation Error</h4>
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endif

                @if (session('success'))
                    <div class="admin-alert success">
                        <div class="alert-icon">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <div class="alert-content">
                            <h4>Success</h4>
                            <p>{{ session('success') }}</p>
                        </div>
                    </div>
                @endif

                @if ($hasAdmin)
                    <div class="admin-form-section">
                        <div class="form-header">
                            <h2>Admin Login</h2>
                            <p>Welcome back! Please sign in to your account</p>
                        </div>

                        <form method="POST" action="{{ route('admin.login') }}" class="admin-form">
                            @csrf

                            <div class="form-group">
                                <label for="email" class="form-label">
                                    <i class="fas fa-envelope"></i>
                                    Email Address
                                </label>
                                <input 
                                    id="email" 
                                    name="email" 
                                    type="email" 
                                    value="{{ old('email') }}" 
                                    class="form-input"
                                    placeholder="Enter your email"
                                    required
                                >
                                <div class="input-glow"></div>
                            </div>

                            <div class="form-group">
                                <label for="password" class="form-label">
                                    <i class="fas fa-key"></i>
                                    Password
                                </label>
                                <input 
                                    id="password" 
                                    name="password" 
                                    type="password" 
                                    class="form-input"
                                    placeholder="Enter your password"
                                    required
                                >
                                <div class="input-glow"></div>
                            </div>

                            <button type="submit" class="admin-btn primary">
                                <span>Sign In</span>
                                <i class="fas fa-arrow-right-to-bracket"></i>
                                <div class="btn-glow"></div>
                            </button>
                        </form>

                        <div class="form-footer">
                            <div class="security-features">
                                <div class="security-item">
                                    <i class="fas fa-shield-check"></i>
                                    <span>Encrypted Connection</span>
                                </div>
                                <div class="security-item">
                                    <i class="fas fa-clock"></i>
                                    <span>Session Timeout: 30min</span>
                                </div>
                            </div>
                        </div>
                    </div>

                @else
                    <div class="admin-form-section">
                        <div class="form-header">
                            <h2>Create Superadmin</h2>
                            <p>Initialize your system by creating the first administrator account</p>
                        </div>

                        <form method="POST" action="{{ route('admin.create') }}" class="admin-form">
                            @csrf

                            <div class="form-group">
                                <label for="create-email" class="form-label">
                                    <i class="fas fa-user-shield"></i>
                                    Administrator Email
                                </label>
                                <input 
                                    id="create-email" 
                                    name="email" 
                                    type="email" 
                                    value="{{ old('email') }}" 
                                    class="form-input"
                                    placeholder="admin@example.com"
                                    required
                                >
                                <div class="input-glow"></div>
                            </div>

                            <div class="form-group">
                                <label for="create-password" class="form-label">
                                    <i class="fas fa-lock"></i>
                                    Password
                                </label>
                                <input 
                                    id="create-password" 
                                    name="password" 
                                    type="password" 
                                    class="form-input"
                                    placeholder="Minimum 8 characters"
                                    required
                                    minlength="8"
                                >
                                <div class="input-glow"></div>
                                <div class="password-strength">
                                    <div class="strength-bar"></div>
                                    <span class="strength-text">Password strength</span>
                                </div>
                            </div>

                            <button type="submit" class="admin-btn success">
                                <span>Create Superadmin</span>
                                <i class="fas fa-user-plus"></i>
                                <div class="btn-glow"></div>
                            </button>
                        </form>

                        <div class="form-footer">
                            <div class="setup-info">
                                <i class="fas fa-info-circle"></i>
                                <span>This action will create the first administrator account with full system privileges.</span>
                            </div>
                        </div>
                    </div>
                @endif
            </div>

            <div class="admin-card-footer">
                <div class="system-info">
                    <div class="info-item">
                        <i class="fas fa-server"></i>
                        <span>System: Active</span>
                    </div>
                    <div class="info-item">
                        <i class="fas fa-clock"></i>
                        <span>{{ now()->format('M j, Y g:i A') }}</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="admin-visual">
            <div class="visual-container">
                <div class="security-shield">
                    <i class="fas fa-shield-alt"></i>
                    <div class="shield-glow"></div>
                    <div class="shield-ring ring-1"></div>
                    <div class="shield-ring ring-2"></div>
                    <div class="shield-ring ring-3"></div>
                </div>
                
                <div class="floating-element el-1">
                    <i class="fas fa-lock"></i>
                </div>
                <div class="floating-element el-2">
                    <i class="fas fa-key"></i>
                </div>
                <div class="floating-element el-3">
                    <i class="fas fa-user-shield"></i>
                </div>
                <div class="floating-element el-4">
                    <i class="fas fa-database"></i>
                </div>
            </div>
        </div>
    </div>

    <script src="{{ asset('js/admin.js') }}"></script>
</body>
</html>