<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sistem Manajemen Barang')</title>
    
    <!-- Font Awesome untuk ikon -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Font Google untuk girly feel -->
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@300;400;500;600;700&family=Pacifico&display=swap" rel="stylesheet">
    
    <style>
        /* VARIABEL WARNA THEME GIRLY */
        :root {
            --primary-color: #ff85a2; /* Pink muda */
            --primary-light: #ffb6c1; /* Light pink */
            --primary-dark: #ff69b4; /* Hot pink */
            --secondary-color: #d4a5e2; /* Ungu muda */
            --accent-color: #ffccd5; /* Pink sangat muda */
            --background: #fff0f5; /* Lavender blush */
            --card-bg: #ffffff; /* Putih */
            --text-primary: #5a3d5c; /* Ungu gelap */
            --text-secondary: #7a5c7a; /* Ungu medium */
            --text-light: #9d7b9d; /* Ungu muda */
            --success-color: #98d8aa; /* Hijau muda */
            --warning-color: #ffd166; /* Kuning muda */
            --danger-color: #ff8ba7; /* Pink merah */
            --border-radius: 15px;
            --shadow: 0 8px 25px rgba(255, 133, 162, 0.1);
            --transition: all 0.3s ease;
        }

        /* RESET DAN GLOBAL */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Quicksand', sans-serif;
            background-color: var(--background);
            color: var(--text-primary);
            line-height: 1.6;
            min-height: 100vh;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        .container {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        /* HEADER */
        .header {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            padding: 25px 0;
            box-shadow: 0 4px 20px rgba(255, 133, 162, 0.2);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .logo-icon {
            font-size: 2.5rem;
            color: white;
            background: rgba(255, 255, 255, 0.2);
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .logo-text {
            font-family: 'Pacifico', cursive;
            font-size: 2.2rem;
            color: white;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.1);
        }

        .header-actions {
            display: flex;
            gap: 15px;
            align-items: center;
        }

        .welcome-text {
            color: white;
            font-weight: 500;
            font-size: 1.1rem;
        }

        /* MAIN CONTENT */
        .main-content {
            padding: 40px 0;
            min-height: calc(100vh - 180px);
        }

        /* FOOTER */
        .footer {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            padding: 30px 0;
            text-align: center;
            margin-top: 40px;
        }

        .footer-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
        }

        .copyright {
            font-size: 0.95rem;
            opacity: 0.9;
        }

        .footer-links {
            display: flex;
            gap: 20px;
        }

        .footer-link {
            color: white;
            font-size: 0.9rem;
            transition: var(--transition);
        }

        .footer-link:hover {
            color: var(--accent-color);
            transform: translateY(-2px);
        }

        /* UTILITY CLASSES */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 12px 24px;
            border-radius: var(--border-radius);
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            transition: var(--transition);
            border: none;
            font-family: 'Quicksand', sans-serif;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
            color: white;
            box-shadow: 0 4px 15px rgba(255, 133, 162, 0.3);
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(255, 133, 162, 0.4);
        }

        .btn-secondary {
            background: white;
            color: var(--primary-color);
            border: 2px solid var(--primary-color);
        }

        .btn-secondary:hover {
            background: var(--primary-light);
            color: white;
        }

        .btn-success {
            background: var(--success-color);
            color: white;
        }

        .btn-warning {
            background: var(--warning-color);
            color: var(--text-primary);
        }

        .btn-danger {
            background: var(--danger-color);
            color: white;
        }

        .card {
            background: var(--card-bg);
            border-radius: var(--border-radius);
            padding: 25px;
            box-shadow: var(--shadow);
            transition: var(--transition);
            border: 1px solid rgba(255, 133, 162, 0.1);
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 30px rgba(255, 133, 162, 0.15);
        }

        .alert {
            padding: 15px 20px;
            border-radius: var(--border-radius);
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .alert-success {
            background-color: rgba(152, 216, 170, 0.2);
            border-left: 5px solid var(--success-color);
            color: #2d6b4a;
        }

        .alert-error {
            background-color: rgba(255, 139, 167, 0.2);
            border-left: 5px solid var(--danger-color);
            color: #9e3a52;
        }

        .page-title {
            font-size: 2.2rem;
            color: var(--text-primary);
            margin-bottom: 30px;
            position: relative;
            display: inline-block;
            font-weight: 700;
        }

        .page-title:after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 0;
            width: 60px;
            height: 4px;
            background: linear-gradient(to right, var(--primary-color), var(--secondary-color));
            border-radius: 2px;
        }

        /* RESPONSIVE */
        @media (max-width: 768px) {
            .header-content {
                flex-direction: column;
                gap: 20px;
                text-align: center;
            }
            
            .logo-text {
                font-size: 1.8rem;
            }
            
            .footer-content {
                flex-direction: column;
                text-align: center;
            }
            
            .btn {
                padding: 10px 20px;
                font-size: 0.9rem;
            }
        }
    </style>
    
    @yield('styles')
</head>
<body>
    <!-- Header -->
    <header class="header">
        <div class="container">
            <div class="header-content">
                <div class="logo">
                    <div class="logo-icon">
                        <i class="fas fa-box-open"></i>
                    </div>
                    <div class="logo-text">BarangMakeup</div>
                </div>
                
                <div class="header-actions">
                    <div class="welcome-text">
                        <i class="fas fa-user-circle"></i> Selamat Datang!
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="main-content">
        <div class="container">
            @if(session('success'))
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i>
                    {{ session('success') }}
                </div>
            @endif
            
            @if(session('error'))
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-circle"></i>
                    {{ session('error') }}
                </div>
            @endif
            
            @yield('content')
        </div>
    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="copyright">
                    &copy; {{ date('Y') }} BarangMakeup. All rights reserved.
                </div>
                <div class="footer-links">
                    <a href="#" class="footer-link">Terms</a>
                    <a href="#" class="footer-link">Privacy</a>
                    <a href="#" class="footer-link">Support</a>
                </div>
            </div>
        </div>
    </footer>

    @yield('scripts')
</body>
</html>