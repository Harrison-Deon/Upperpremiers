<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Admin Dashboard - Phones</title>
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <link rel="icon" type="image/png" href="{{ asset('images/ui.png') }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="{{ asset('css/dashboard.css') }}" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <div class="app-container">
        <!-- Sidebar Navigation -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <div class="logo">
                    <i class="fas fa-chart-line"></i>
                    <span>Admin Panel</span>
                </div>
            </div>
            
            <nav class="sidebar-nav">
                <a href="/dashboard" class="nav-item">
                    <i class="fas fa-envelope"></i>
                    <span>Emails</span>
                </a>
                <!-- Phone (active) -->
                <a href="/phone" class="nav-item active">
                    <i class="fas fa-phone"></i>
                    <span>Phone</span>
                </a>

                <a href="/clients" class="nav-item">
                    <i class="fas fa-users"></i>
                    <span>Clients</span>
                </a>
            </nav>
            
            <div class="sidebar-footer">
                <div class="user-info">
                    <div class="user-avatar">
                        <i class="fas fa-user-shield"></i>
                    </div>
                    <div class="user-details">
                        <span class="user-name">Admin User</span>
                        <span class="user-role">Administrator</span>
                    </div>
                </div>
            </div>
        </aside>

        <!-- Main Content Area -->
        <main class="main-content">
            <header class="main-header">
                <div class="header-left">
                    <h1>Phone Subscriptions</h1>
                    <p class="welcome-message">Welcome back, Admin. Here's your phone subscription overview.</p>
                </div>
                
                <div class="header-actions">
                    <div class="header-buttons">
                        <form method="POST" action="{{ route('admin.logout') }}" class="logout-form">
                            @csrf
                            <button type="submit" class="btn btn-danger">
                                <i class="fas fa-sign-out-alt"></i>
                                <span>Logout</span>
                            </button>
                        </form>
                    </div>
                </div>
            </header>

            <!-- Stats Cards -->
            <div class="stats-container">
                <div class="stat-card">
                    <div class="stat-icon total">
                        <i class="fas fa-phone"></i>
                    </div>
                    <div class="stat-details">
                        <span class="stat-value">{{ $phones->count() }}</span>
                        <span class="stat-label">Total Phone Numbers</span>
                    </div>
                </div>
            </div>

            <!-- Subscriptions Section -->
            <div class="content-card">
                <div class="card-header">
                    <h2>
                        <i class="fas fa-list-alt"></i>
                        Subscribed Phone Numbers
                        <span class="badge">{{ $phones->count() }}</span>
                    </h2>
                    
                    <div class="card-actions">
                        @if(!$phones->isEmpty())
                        <button id="copy-all-phones" class="btn btn-primary">
                            <i class="fas fa-copy"></i>
                            <span>Copy All Phones</span>
                        </button>
                        @endif
                    </div>
                </div>

                @if ($phones->isEmpty())
                    <div class="empty-state">
                        <div class="empty-icon">
                            <i class="fas fa-inbox"></i>
                        </div>
                        <h3>No phone numbers yet</h3>
                        <p>Phone numbers will appear here once users provide them.</p>
                    </div>
                @else
                    <div class="table-container">
                        <table class="subscriptions-table">
                            <thead>
                                <tr>
                                    <th>Phone Number</th>
                                    <th>Subscription Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($phones as $sub)
                                <tr>
                                    <td>
                                        <div class="phone-cell">
                                            <div class="email-avatar">
                                                <i class="fas fa-phone"></i>
                                            </div>
                                            <div class="email-details">
                                                <span class="phone-text">{{ $sub->phone }}</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="timestamp-cell">
                                            <span class="timestamp">{{ $sub->created_at->format('M j, Y') }}</span>
                                            <span class="time">{{ $sub->created_at->format('g:i A') }}</span>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="actions-cell">
                                            <button class="btn-icon copy-btn" data-phone="{{ $sub->phone }}" title="Copy phone">
                                                <i class="fas fa-copy"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </main>
    </div>

    <!-- Success Toast Notification -->
    <div id="toast" class="toast">
        <div class="toast-content">
            <i class="fas fa-check-circle toast-icon"></i>
            <span class="toast-message">Phone copied to clipboard!</span>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Copy individual phone
            document.querySelectorAll('.copy-btn').forEach(button => {
                button.addEventListener('click', function() {
                    const phone = this.getAttribute('data-phone');
                    copyToClipboard(phone);
                    showToast('Phone copied to clipboard!');
                });
            });
            
            // Copy all phones
            const copyAllBtn = document.getElementById('copy-all-phones');
            if (copyAllBtn) {
                copyAllBtn.addEventListener('click', function() {
                    const phones = Array.from(document.querySelectorAll('.phone-text'))
                        .map(el => el.textContent.trim())
                        .join('\n');
                    
                    copyToClipboard(phones);
                    showToast('All phone numbers copied to clipboard!');
                });
            }
            
            // Delete button handlers (if you later add delete buttons)
            document.querySelectorAll('.delete-btn').forEach(button => {
                button.addEventListener('click', function() {
                    if (confirm('Are you sure you want to delete this subscription?')) {
                        // In a real app, you would send a DELETE request here
                        this.closest('tr').style.opacity = '0.5';
                        setTimeout(() => {
                            this.closest('tr').remove();
                        }, 300);
                    }
                });
            });
            
            function copyToClipboard(text) {
                // Create a temporary textarea element
                const textarea = document.createElement('textarea');
                textarea.value = text;
                textarea.setAttribute('readonly', '');
                textarea.style.position = 'absolute';
                textarea.style.left = '-9999px';
                document.body.appendChild(textarea);
                
                // Select and copy
                textarea.select();
                document.execCommand('copy');
                
                // Clean up
                document.body.removeChild(textarea);
            }
            
            function showToast(message) {
                const toast = document.getElementById('toast');
                const toastMessage = toast.querySelector('.toast-message');
                
                toastMessage.textContent = message;
                toast.classList.add('show');
                
                setTimeout(() => {
                    toast.classList.remove('show');
                }, 3000);
            }
        });
    </script>
</body>
</html>