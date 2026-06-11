<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'WanderLust') }} - Dashboard</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Bootstrap 5 CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <!-- Bootstrap Icons CSS CDN -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="{{ asset('assets/css/main.css') }}">
    
    <style>
        body {
            background-color: var(--gray-50, #f8f9fa);
            font-family: 'Poppins', sans-serif;
            padding-top: 0;
            transition: padding-left 0.3s ease;
        }
        
        .sidebar {
            width: 260px;
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            z-index: 1040;
            box-shadow: 2px 0 10px rgba(0,0,0,0.05);
            background: white;
            transition: transform 0.3s ease;
        }

        .main-content {
            padding: 2rem;
            margin-left: 260px;
            min-height: 100vh;
            transition: margin-left 0.3s ease;
        }

        /* Mobile Header */
        .mobile-header {
            display: none;
            background: white;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            padding: 1rem;
            position: sticky;
            top: 0;
            z-index: 1030;
        }
        
        @media (max-width: 991.98px) {
            .sidebar {
                transform: translateX(-100%);
            }
            .sidebar.show {
                transform: translateX(0);
            }
            .main-content {
                margin-left: 0;
                padding: 1.5rem;
            }
            .mobile-header {
                display: flex;
                align-items: center;
                justify-content: space-between;
            }
        }
    </style>
</head>
<body>
    <!-- Mobile Header -->
    <div class="mobile-header">
        <div class="d-flex align-items-center">
            <button class="btn btn-light me-3 border-0 shadow-sm" type="button" id="sidebarToggle">
                <i class="bi bi-list fs-4"></i>
            </button>
            <img src="{{ asset('assets/image/logo.svg') }}" alt="WanderLust" height="30">
        </div>
        <div>
            <span class="fw-medium d-none d-sm-inline-block">{{ auth()->user()->name }}</span>
            <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center ms-2 fw-bold" style="width: 35px; height: 35px;">
                {{ substr(auth()->user()->name, 0, 1) }}
            </div>
        </div>
    </div>

    <!-- Sidebar Overlay for mobile -->
    <div class="modal-backdrop fade show d-none" id="sidebarOverlay" style="z-index: 1035;"></div>

    @include('layouts.sidebar')

    <!-- Main Content -->
    <main class="main-content">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-circle me-2"></i> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        {{ $slot }}
    </main>

    <!-- Bootstrap 5 JS Bundle CDN -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-HwwvtKeZo02Xstzmluv2Z0eL0D6ro3z1m6nZNLgXlXnYj3fyUL6qB76I1Z3nTOFT" crossorigin="anonymous"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const toggleBtn = document.getElementById('sidebarToggle');
            const sidebar = document.querySelector('.sidebar');
            const overlay = document.getElementById('sidebarOverlay');

            if(toggleBtn && sidebar && overlay) {
                function toggleSidebar() {
                    sidebar.classList.toggle('show');
                    if(sidebar.classList.contains('show')) {
                        overlay.classList.remove('d-none');
                    } else {
                        overlay.classList.add('d-none');
                    }
                }

                toggleBtn.addEventListener('click', toggleSidebar);
                overlay.addEventListener('click', toggleSidebar);
            }
        });
    </script>
</body>
</html>
