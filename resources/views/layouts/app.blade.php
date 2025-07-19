{{-- resources/views/layouts/app.blade.php --}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#667eea">

    <title>{{ config('app.name', 'QA-ScenarioHub') }}</title>

    <!-- Preload critical resources -->
    <link rel="preload" href="https://fonts.bunny.net/css?family=inter:300,400,500,600,700&display=swap" as="style">
    <link rel="preload" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" as="style">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600,700&display=swap" rel="stylesheet" />

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Styles principaux améliorés -->
    <style>
        :root {
            /* Gradients modernes */
            --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --secondary-gradient: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            --accent-gradient: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            --success-gradient: linear-gradient(135deg, #56ab2f 0%, #a8e6cf 100%);
            --warning-gradient: linear-gradient(135deg, #ffb347 0%, #ffcc33 100%);
            --danger-gradient: linear-gradient(135deg, #ff6b6b 0%, #ee5a6f 100%);
            
            /* Couleurs système */
            --bg-primary: #ffffff;
            --bg-secondary: #f8fafc;
            --bg-tertiary: #f1f5f9;
            --text-primary: #0f172a;
            --text-secondary: #475569;
            --text-muted: #64748b;
            --border-color: #e2e8f0;
            --divider-color: #f1f5f9;
            
            /* Shadows modernes */
            --shadow-xs: 0 1px 2px 0 rgb(0 0 0 / 0.05);
            --shadow-sm: 0 1px 3px 0 rgb(0 0 0 / 0.1), 0 1px 2px -1px rgb(0 0 0 / 0.1);
            --shadow-md: 0 4px 6px -1px rgb(0 0 0 / 0.1), 0 2px 4px -2px rgb(0 0 0 / 0.1);
            --shadow-lg: 0 10px 15px -3px rgb(0 0 0 / 0.1), 0 4px 6px -4px rgb(0 0 0 / 0.1);
            --shadow-xl: 0 20px 25px -5px rgb(0 0 0 / 0.1), 0 8px 10px -6px rgb(0 0 0 / 0.1);
            --shadow-2xl: 0 25px 50px -12px rgb(0 0 0 / 0.25);
            
            /* Blur effects */
            --blur-sm: blur(4px);
            --blur-md: blur(8px);
            --blur-lg: blur(16px);
            
            /* Spacing */
            --space-xs: 0.25rem;
            --space-sm: 0.5rem;
            --space-md: 1rem;
            --space-lg: 1.5rem;
            --space-xl: 2rem;
            --space-2xl: 3rem;
            
            /* Border radius */
            --radius-xs: 0.25rem;
            --radius-sm: 0.375rem;
            --radius-md: 0.5rem;
            --radius-lg: 0.75rem;
            --radius-xl: 1rem;
            --radius-2xl: 1.5rem;
            --radius-full: 9999px;
            
            /* Transitions */
            --transition-fast: 150ms cubic-bezier(0.4, 0, 0.2, 1);
            --transition-normal: 300ms cubic-bezier(0.4, 0, 0.2, 1);
            --transition-slow: 500ms cubic-bezier(0.4, 0, 0.2, 1);
        }

        /* Reset et base */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
            color: var(--text-primary);
            line-height: 1.6;
            font-feature-settings: 'cv02', 'cv03', 'cv04', 'cv11';
            font-variant-numeric: oldstyle-nums;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            overflow-x: hidden;
        }

        /* Background dynamique amélioré */
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: 
                radial-gradient(circle at 25% 25%, rgba(102, 126, 234, 0.03) 0%, transparent 50%),
                radial-gradient(circle at 75% 75%, rgba(240, 147, 251, 0.03) 0%, transparent 50%),
                radial-gradient(circle at 50% 50%, rgba(79, 172, 254, 0.02) 0%, transparent 50%);
            pointer-events: none;
            z-index: -2;
        }

        /* Particules flottantes */
        body::after {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-image: 
                radial-gradient(circle at 20% 20%, rgba(255, 255, 255, 0.1) 1px, transparent 1px),
                radial-gradient(circle at 80% 80%, rgba(255, 255, 255, 0.08) 1px, transparent 1px);
            background-size: 100px 100px, 150px 150px;
            animation: float 20s infinite linear;
            pointer-events: none;
            z-index: -1;
        }

        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
            100% { transform: translateY(0px); }
        }

        /* Layout principal */
        .main-content {
            margin-left: 280px;
            padding-top: 80px;
            min-height: 100vh;
            transition: all var(--transition-normal);
            position: relative;
        }

        .content-wrapper {
            padding: var(--space-2xl);
            position: relative;
            max-width: 1400px;
            animation: contentSlideIn 0.8s cubic-bezier(0.16, 1, 0.3, 1);
        }

        @keyframes contentSlideIn {
            0% {
                opacity: 0;
                transform: translateY(40px) scale(0.98);
            }
            100% {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        /* Breadcrumb moderne */
        .breadcrumb-modern {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: saturate(180%) var(--blur-md);
            border-radius: var(--radius-xl);
            padding: var(--space-md) var(--space-lg);
            margin-bottom: var(--space-xl);
            box-shadow: var(--shadow-sm);
            border: 1px solid rgba(255, 255, 255, 0.5);
            position: relative;
            overflow: hidden;
        }

        .breadcrumb-modern::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 1px;
            background: var(--accent-gradient);
            opacity: 0.6;
        }

        .breadcrumb-modern .breadcrumb {
            margin: 0;
            background: none;
            padding: 0;
        }

        .breadcrumb-modern .breadcrumb-item {
            color: var(--text-secondary);
            font-weight: 500;
            font-size: 14px;
            transition: color var(--transition-fast);
        }

        .breadcrumb-modern .breadcrumb-item.active {
            color: var(--text-primary);
            font-weight: 600;
        }

        .breadcrumb-modern .breadcrumb-item a {
            color: var(--text-secondary);
            text-decoration: none;
            transition: all var(--transition-fast);
            position: relative;
        }

        .breadcrumb-modern .breadcrumb-item a:hover {
            color: var(--text-primary);
        }

        .breadcrumb-modern .breadcrumb-item a::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: -4px;
            left: 0;
            background: var(--accent-gradient);
            transition: width var(--transition-fast);
        }

        .breadcrumb-modern .breadcrumb-item a:hover::after {
            width: 100%;
        }

        /* En-tête de page amélioré */
        
    

        .page-title-modern {
            font-size: 1.8rem;
            font-weight: 700;
            margin-top: 30px;
            background: var(--primary-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            line-height: 1.2;
            letter-spacing: -0.025em;
            position: relative;
        }

        .page-actions-modern {
            display: flex;
            gap: var(--space-md);
            align-items: center;
            flex-wrap: wrap;
        }

        /* Cartes modernes améliorées */
        .card-modern {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: saturate(180%) var(--blur-lg);
            border: none;
            border-radius: var(--radius-2xl);
            box-shadow: var(--shadow-md);
            transition: all var(--transition-normal);
            overflow: hidden;
            position: relative;
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .card-modern::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.1) 0%, transparent 100%);
            pointer-events: none;
        }

        .card-modern:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: var(--shadow-2xl);
            border-color: rgba(255, 255, 255, 0.5);
        }

        .card-modern .card-header {
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.05) 0%, rgba(118, 75, 162, 0.05) 100%);
            border-bottom: 1px solid var(--divider-color);
            padding: var(--space-lg) var(--space-xl);
            font-weight: 600;
            font-size: 1.1rem;
            color: var(--text-primary);
            position: relative;
        }

        .card-modern .card-header::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: var(--space-xl);
            right: var(--space-xl);
            height: 2px;
            background: var(--accent-gradient);
            border-radius: var(--radius-full);
            opacity: 0.3;
        }

        .card-modern .card-body {
            padding: var(--space-xl);
        }

        .card-modern .card-footer {
            background: rgba(248, 250, 252, 0.5);
            border-top: 1px solid var(--divider-color);
            padding: var(--space-lg) var(--space-xl);
        }

        /* Boutons modernes améliorés */
        .btn-modern {
            background: var(--accent-gradient);
            border: none;
            border-radius: var(--radius-lg);
            padding: var(--space-md) var(--space-lg);
            font-weight: 600;
            font-size: 0.9rem;
            color: white;
            transition: all var(--transition-normal);
            box-shadow: var(--shadow-md);
            position: relative;
            overflow: hidden;
            display: inline-flex;
            align-items: center;
            gap: var(--space-sm);
            text-decoration: none;
            cursor: pointer;
        }

        .btn-modern::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            transition: left var(--transition-slow);
        }

        .btn-modern:hover {
            transform: translateY(-3px) scale(1.05);
            box-shadow: var(--shadow-xl);
            color: white;
        }

        .btn-modern:hover::before {
            left: 100%;
        }

        .btn-modern:active {
            transform: translateY(-1px) scale(1.02);
        }

        .btn-modern:focus {
            box-shadow: var(--shadow-lg), 0 0 0 3px rgba(79, 172, 254, 0.3);
            color: white;
            outline: none;
        }

        /* Variantes de boutons */
        .btn-modern.btn-primary {
            background: var(--primary-gradient);
            box-shadow: 0 4px 14px rgba(102, 126, 234, 0.3);
        }

        .btn-modern.btn-secondary {
            background: var(--secondary-gradient);
            box-shadow: 0 4px 14px rgba(240, 147, 251, 0.3);
        }

        .btn-modern.btn-success {
            background: var(--success-gradient);
            box-shadow: 0 4px 14px rgba(86, 171, 47, 0.3);
        }

        .btn-modern.btn-warning {
            background: var(--warning-gradient);
            box-shadow: 0 4px 14px rgba(255, 179, 71, 0.3);
            color: var(--text-primary);
        }

        .btn-modern.btn-danger {
            background: var(--danger-gradient);
            box-shadow: 0 4px 14px rgba(255, 107, 107, 0.3);
        }

        .btn-modern.btn-outline {
            background: rgba(255, 255, 255, 0.9);
            color: var(--text-primary);
            border: 2px solid var(--border-color);
            backdrop-filter: var(--blur-sm);
        }

        .btn-modern.btn-outline:hover {
            background: rgba(255, 255, 255, 1);
            border-color: rgba(102, 126, 234, 0.5);
            color: var(--text-primary);
        }

        /* Alertes modernes améliorées */
        .alert-modern {
            border: none;
            border-radius: var(--radius-xl);
            padding: var(--space-lg) var(--space-xl);
            margin-bottom: var(--space-lg);
            backdrop-filter: saturate(180%) var(--blur-md);
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: flex-start;
            gap: var(--space-md);
            box-shadow: var(--shadow-sm);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .alert-modern::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            bottom: 0;
            width: 4px;
            border-radius: var(--radius-full);
        }

        .alert-modern .alert-icon {
            font-size: 1.25rem;
            margin-top: 2px;
            flex-shrink: 0;
        }

        .alert-modern .alert-content {
            flex: 1;
        }

        .alert-modern .alert-title {
            font-weight: 600;
            margin-bottom: var(--space-xs);
            font-size: 1rem;
        }

        .alert-modern .alert-message {
            font-size: 0.9rem;
            line-height: 1.5;
        }

        .alert-modern.alert-success {
            background: rgba(34, 197, 94, 0.1);
            color: #166534;
            border-left-color: #22c55e;
        }

        .alert-modern.alert-success::before {
            background: #22c55e;
        }

        .alert-modern.alert-danger {
            background: rgba(239, 68, 68, 0.1);
            color: #991b1b;
            border-left-color: #ef4444;
        }

        .alert-modern.alert-danger::before {
            background: #ef4444;
        }

        .alert-modern.alert-warning {
            background: rgba(245, 158, 11, 0.1);
            color: #92400e;
            border-left-color: #f59e0b;
        }

        .alert-modern.alert-warning::before {
            background: #f59e0b;
        }

        .alert-modern.alert-info {
            background: rgba(59, 130, 246, 0.1);
            color: #1e40af;
            border-left-color: #3b82f6;
        }

        .alert-modern.alert-info::before {
            background: #3b82f6;
        }

        .alert-modern .btn-close {
            background: none;
            border: none;
            font-size: 1.5rem;
            opacity: 0.5;
            transition: all var(--transition-fast);
            color: inherit;
            padding: var(--space-xs);
            border-radius: var(--radius-sm);
            margin-left: auto;
        }

        .alert-modern .btn-close:hover {
            opacity: 1;
            background: rgba(0, 0, 0, 0.05);
            transform: scale(1.1);
        }

        /* Tables modernes */
        .table-modern {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: saturate(180%) var(--blur-md);
            border-radius: var(--radius-xl);
            overflow: hidden;
            box-shadow: var(--shadow-md);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .table-modern table {
            margin: 0;
        }

        .table-modern thead th {
            background: rgba(248, 250, 252, 0.8);
            border-bottom: 2px solid var(--divider-color);
            font-weight: 600;
            color: var(--text-primary);
            padding: var(--space-lg);
            position: sticky;
            top: 0;
            z-index: 10;
        }

        .table-modern tbody td {
            padding: var(--space-lg);
            border-bottom: 1px solid var(--divider-color);
            vertical-align: middle;
        }

        .table-modern tbody tr:hover {
            background: rgba(248, 250, 252, 0.5);
        }

        /* Loading states */
        .loading {
            position: relative;
            pointer-events: none;
        }

        .loading::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 20px;
            height: 20px;
            border: 2px solid var(--border-color);
            border-top: 2px solid var(--accent-gradient);
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% { transform: translate(-50%, -50%) rotate(0deg); }
            100% { transform: translate(-50%, -50%) rotate(360deg); }
        }

        /* Responsive amélioré */
        @media (max-width: 1024px) {
            .main-content {
                margin-left: 0;
                padding-top: 80px;
            }
            
            .content-wrapper {
                padding: var(--space-lg);
            }
        }

        @media (max-width: 768px) {
            .content-wrapper {
                padding: var(--space-md);
            }

            .page-header-modern {
                padding: var(--space-lg);
                margin-bottom: var(--space-lg);
            }

            .page-title-modern {
                font-size: 1.5rem;
            }

            .page-actions-modern {
                margin-top: var(--space-md);
                width: 100%;
            }

            .card-modern {
                margin-bottom: var(--space-md);
            }

            .card-modern .card-body,
            .card-modern .card-header,
            .card-modern .card-footer {
                padding: var(--space-lg);
            }

            .alert-modern {
                padding: var(--space-md) var(--space-lg);
            }
        }

        @media (max-width: 480px) {
            .content-wrapper {
                padding: var(--space-sm);
            }

            .btn-modern {
                padding: var(--space-sm) var(--space-md);
                font-size: 0.85rem;
            }

            .page-actions-modern {
                flex-direction: column;
                align-items: stretch;
            }

            .page-actions-modern .btn-modern {
                justify-content: center;
            }
        }

        /* Animations d'entrée */
        .fade-in-up {
            animation: fadeInUp 0.8s cubic-bezier(0.16, 1, 0.3, 1);
        }

        @keyframes fadeInUp {
            0% {
                opacity: 0;
                transform: translateY(60px) scale(0.95);
            }
            100% {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        .fade-in-left {
            animation: fadeInLeft 0.8s cubic-bezier(0.16, 1, 0.3, 1);
        }

        @keyframes fadeInLeft {
            0% {
                opacity: 0;
                transform: translateX(-60px);
            }
            100% {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .fade-in-right {
            animation: fadeInRight 0.8s cubic-bezier(0.16, 1, 0.3, 1);
        }

        @keyframes fadeInRight {
            0% {
                opacity: 0;
                transform: translateX(60px);
            }
            100% {
                opacity: 1;
                transform: translateX(0);
            }
        }

        /* Effets de survol pour les éléments interactifs */
        .hover-lift {
            transition: all var(--transition-normal);
            cursor: pointer;
        }

        .hover-lift:hover {
            transform: translateY(-6px) scale(1.02);
            box-shadow: var(--shadow-xl);
        }

        /* Scrollbar personnalisée */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }

        ::-webkit-scrollbar-track {
            background: rgba(0, 0, 0, 0.05);
            border-radius: var(--radius-full);
        }

        ::-webkit-scrollbar-thumb {
            background: var(--accent-gradient);
            border-radius: var(--radius-full);
            transition: all var(--transition-fast);
        }

        ::-webkit-scrollbar-thumb:hover {
            background: var(--primary-gradient);
        }

        /* Mode sombre (optionnel) */
        @media (prefers-color-scheme: dark) {
            :root {
                --bg-primary: #0f172a;
                --bg-secondary: #1e293b;
                --bg-tertiary: #334155;
                --text-primary: #f8fafc;
                --text-secondary: #cbd5e1;
                --text-muted: #94a3b8;
                --border-color: #334155;
                --divider-color: #1e293b;
            }

            body {
                background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            }

            .card-modern,
            .breadcrumb-modern,
            .page-header-modern {
                background: rgba(30, 41, 59, 0.9);
                border-color: rgba(51, 65, 85, 0.5);
            }

            .alert-modern {
                background: rgba(30, 41, 59, 0.9);
                border-color: rgba(51, 65, 85, 0.5);
            }
        }

        /* Accessibilité */
        @media (prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.01ms !important;
            }
        }

        /* Focus states améliorés */
        *:focus-visible {
            outline: 2px solid rgba(79, 172, 254, 0.5);
            outline-offset: 2px;
            border-radius: var(--radius-sm);
        }

        /* Utilitaires */
        .text-gradient {
            background: var(--primary-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .bg-glass {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: saturate(180%) var(--blur-md);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .shadow-glow {
            box-shadow: 0 0 40px rgba(79, 172, 254, 0.3);
        }

        .pulse {
            animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
        }

        @keyframes pulse {
            0%, 100% {
                opacity: 1;
            }
            50% {
                opacity: 0.7;
            }
        }
    </style>

    @stack('styles')
</head>
<body>
    <div id="app">
        <!-- Navbar -->
        @include('components.navbar')

        <!-- Sidebar -->
        @include('components.sidebar')

        <!-- Main Content -->
        <div class="main-content">
            <!-- Breadcrumb -->
            @if(isset($breadcrumbs))
                <div class="breadcrumb-modern fade-in-up">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            @foreach($breadcrumbs as $breadcrumb)
                                @if($loop->last)
                                    <li class="breadcrumb-item active" aria-current="page">
                                        <i class="fas fa-{{ $breadcrumb['icon'] ?? 'circle' }} me-2"></i>
                                        {{ $breadcrumb['title'] }}
                                    </li>
                                @else
                                    <li class="breadcrumb-item">
                                        <a href="{{ $breadcrumb['url'] }}">
                                            <i class="fas fa-{{ $breadcrumb['icon'] ?? 'circle' }} me-2"></i>
                                            {{ $breadcrumb['title'] }}
                                        </a>
                                    </li>
                                @endif
                            @endforeach
                        </ol>
                    </nav>
                </div>
            @endif

            <!-- Page Header -->
            @if(isset($header))
                <div class="page-header-modern fade-in-up">
                    <div class="d-flex justify-content-between align-items-start">
                        <div class="header-content">
                            <h1 class="page-title-modern">{{ $header }}</h1>
                            @if(isset($headerSubtitle))
                                <p class="text-muted mt-2 mb-0">{{ $headerSubtitle }}</p>
                            @endif
                        </div>
                        @if(isset($headerActions))
                            <div class="page-actions-modern">
                                {{ $headerActions }}
                            </div>
                        @endif
                    </div>
                </div>
            @endif

            <!-- Flash Messages -->
            @if(session('success'))
                <div class="alert alert-success alert-modern alert-dismissible fade show fade-in-up" role="alert">
                    <div class="alert-icon">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div class="alert-content">
                        <div class="alert-title">Succès</div>
                        <div class="alert-message">{{ session('success') }}</div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-modern alert-dismissible fade show fade-in-up" role="alert">
                    <div class="alert-icon">
                        <i class="fas fa-exclamation-triangle"></i>
                    </div>
                    <div class="alert-content">
                        <div class="alert-title">Erreur</div>
                        <div class="alert-message">{{ session('error') }}</div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            @endif

            @if(session('warning'))
                <div class="alert alert-warning alert-modern alert-dismissible fade show fade-in-up" role="alert">
                    <div class="alert-icon">
                        <i class="fas fa-exclamation-circle"></i>
                    </div>
                    <div class="alert-content">
                        <div class="alert-title">Attention</div>
                        <div class="alert-message">{{ session('warning') }}</div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            @endif

            @if(session('info'))
                <div class="alert alert-info alert-modern alert-dismissible fade show fade-in-up" role="alert">
                    <div class="alert-icon">
                        <i class="fas fa-info-circle"></i>
                    </div>
                    <div class="alert-content">
                        <div class="alert-title">Information</div>
                        <div class="alert-message">{{ session('info') }}</div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            @endif

            <!-- Page Content -->
            <div class="content-wrapper">
                @yield('content')
            </div>
        </div>

        <!-- Loading Overlay -->
        <div id="loading-overlay" class="position-fixed top-0 start-0 w-100 h-100 bg-dark bg-opacity-50 d-none" style="z-index: 9999;">
            <div class="d-flex justify-content-center align-items-center h-100">
                <div class="card-modern p-4 text-center">
                    <div class="spinner-border text-primary mb-3" role="status">
                        <span class="visually-hidden">Chargement...</span>
                    </div>
                    <p class="mb-0">Chargement en cours...</p>
                </div>
            </div>
        </div>

        <!-- Toast Container -->
        <div id="toast-container" class="position-fixed top-0 end-0 p-3" style="z-index: 9998;"></div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <!-- JavaScript amélioré -->
    <script>
        // Configuration globale
        const AppConfig = {
            animations: {
                enabled: !window.matchMedia('(prefers-reduced-motion: reduce)').matches,
                duration: {
                    fast: 150,
                    normal: 300,
                    slow: 500
                }
            },
            breakpoints: {
                mobile: 768,
                tablet: 1024,
                desktop: 1200
            }
        };

        // Utilitaires
        const Utils = {
            debounce(func, wait) {
                let timeout;
                return function executedFunction(...args) {
                    const later = () => {
                        clearTimeout(timeout);
                        func(...args);
                    };
                    clearTimeout(timeout);
                    timeout = setTimeout(later, wait);
                };
            },

            throttle(func, limit) {
                let inThrottle;
                return function() {
                    const args = arguments;
                    const context = this;
                    if (!inThrottle) {
                        func.apply(context, args);
                        inThrottle = true;
                        setTimeout(() => inThrottle = false, limit);
                    }
                };
            },

            getViewportWidth() {
                return window.innerWidth || document.documentElement.clientWidth;
            },

            isMobile() {
                return this.getViewportWidth() <= AppConfig.breakpoints.mobile;
            },

            isTablet() {
                return this.getViewportWidth() <= AppConfig.breakpoints.tablet;
            },

            createElement(tag, classes = '', attributes = {}) {
                const element = document.createElement(tag);
                if (classes) element.className = classes;
                Object.entries(attributes).forEach(([key, value]) => {
                    element.setAttribute(key, value);
                });
                return element;
            }
        };

        // Gestionnaire de notifications toast
        class ToastManager {
            constructor() {
                this.container = document.getElementById('toast-container');
                this.toastId = 0;
            }

            show(message, type = 'success', duration = 5000, title = null) {
                const toastId = ++this.toastId;
                const icons = {
                    success: 'fa-check-circle',
                    error: 'fa-exclamation-triangle',
                    warning: 'fa-exclamation-circle',
                    info: 'fa-info-circle'
                };

                const titles = {
                    success: 'Succès',
                    error: 'Erreur',
                    warning: 'Attention',
                    info: 'Information'
                };

                const toast = Utils.createElement('div', `alert alert-${type} alert-modern alert-dismissible fade show`, {
                    'role': 'alert',
                    'style': 'min-width: 350px; animation: slideInRight 0.3s ease;'
                });

                toast.innerHTML = `
                    <div class="alert-icon">
                        <i class="fas ${icons[type]}"></i>
                    </div>
                    <div class="alert-content">
                        <div class="alert-title">${title || titles[type]}</div>
                        <div class="alert-message">${message}</div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert">
                        <i class="fas fa-times"></i>
                    </button>
                `;

                this.container.appendChild(toast);

                // Auto-hide
                if (duration > 0) {
                    setTimeout(() => {
                        this.hide(toast);
                    }, duration);
                }

                // Event listeners
                toast.querySelector('.btn-close').addEventListener('click', () => {
                    this.hide(toast);
                });

                return toastId;
            }

            hide(toast) {
                if (toast && toast.parentNode) {
                    toast.style.animation = 'slideOutRight 0.3s ease';
                    setTimeout(() => {
                        if (toast.parentNode) {
                            toast.parentNode.removeChild(toast);
                        }
                    }, 300);
                }
            }

            success(message, title = null, duration = 5000) {
                return this.show(message, 'success', duration, title);
            }

            error(message, title = null, duration = 8000) {
                return this.show(message, 'error', duration, title);
            }

            warning(message, title = null, duration = 6000) {
                return this.show(message, 'warning', duration, title);
            }

            info(message, title = null, duration = 5000) {
                return this.show(message, 'info', duration, title);
            }
        }

        // Gestionnaire de chargement
        class LoadingManager {
            constructor() {
                this.overlay = document.getElementById('loading-overlay');
                this.isLoading = false;
            }

            show(message = 'Chargement en cours...') {
                if (!this.isLoading) {
                    this.isLoading = true;
                    this.overlay.querySelector('p').textContent = message;
                    this.overlay.classList.remove('d-none');
                    document.body.style.overflow = 'hidden';
                }
            }

            hide() {
                if (this.isLoading) {
                    this.isLoading = false;
                    this.overlay.classList.add('d-none');
                    document.body.style.overflow = '';
                }
            }
        }

        // Gestionnaire d'animations
        class AnimationManager {
            constructor() {
                this.observerOptions = {
                    threshold: 0.1,
                    rootMargin: '0px 0px -50px 0px'
                };
                this.observer = new IntersectionObserver(this.handleIntersection.bind(this), this.observerOptions);
                this.init();
            }

            init() {
                if (!AppConfig.animations.enabled) return;

                // Observer les éléments avec animation
                document.querySelectorAll('.card-modern, .alert-modern, .fade-in-up, .fade-in-left, .fade-in-right').forEach(el => {
                    this.observer.observe(el);
                });
            }

            handleIntersection(entries) {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('animate-in');
                        this.observer.unobserve(entry.target);
                    }
                });
            }

            addElement(element) {
                if (AppConfig.animations.enabled) {
                    this.observer.observe(element);
                }
            }
        }

        // Gestionnaire de sidebar
        class SidebarManager {
            constructor() {
                this.sidebar = document.querySelector('.sidebar-modern');
                this.sidebarToggle = document.querySelector('.navbar-toggler, [data-sidebar-toggle]');
                this.mainContent = document.querySelector('.main-content');
                this.init();
            }

            init() {
                if (this.sidebarToggle) {
                    this.sidebarToggle.addEventListener('click', this.toggle.bind(this));
                }

                // Fermer la sidebar sur mobile quand on clique en dehors
                document.addEventListener('click', (event) => {
                    if (Utils.isMobile() && this.sidebar) {
                        if (!this.sidebar.contains(event.target) && 
                            !this.sidebarToggle?.contains(event.target)) {
                            this.hide();
                        }
                    }
                });

                // Gérer le redimensionnement
                window.addEventListener('resize', Utils.debounce(() => {
                    if (!Utils.isMobile() && this.sidebar) {
                        this.sidebar.classList.remove('show');
                    }
                }, 250));
            }

            toggle() {
                if (this.sidebar) {
                    this.sidebar.classList.toggle('show');
                }
            }

            show() {
                if (this.sidebar) {
                    this.sidebar.classList.add('show');
                }
            }

            hide() {
                if (this.sidebar) {
                    this.sidebar.classList.remove('show');
                }
            }
        }

        // Gestionnaire de thème
        class ThemeManager {
            constructor() {
                this.currentTheme = localStorage.getItem('theme') || 'auto';
                this.init();
            }

            init() {
                this.applyTheme();
                
                // Écouter les changements de préférence système
                window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', () => {
                    if (this.currentTheme === 'auto') {
                        this.applyTheme();
                    }
                });
            }

            applyTheme() {
                const theme = this.getEffectiveTheme();
                document.documentElement.setAttribute('data-theme', theme);
                document.body.classList.toggle('dark-theme', theme === 'dark');
            }

            getEffectiveTheme() {
                if (this.currentTheme === 'auto') {
                    return window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
                }
                return this.currentTheme;
            }

            setTheme(theme) {
                this.currentTheme = theme;
                localStorage.setItem('theme', theme);
                this.applyTheme();
            }
        }

        // Initialisation de l'application
        document.addEventListener('DOMContentLoaded', function() {
            // Instances globales
            window.toastManager = new ToastManager();
            window.loadingManager = new LoadingManager();
            window.animationManager = new AnimationManager();
            window.sidebarManager = new SidebarManager();
            window.themeManager = new ThemeManager();

            // Auto-hide alerts avec animation améliorée
            setTimeout(() => {
                const alerts = document.querySelectorAll('.alert-modern:not(.alert-permanent)');
                alerts.forEach(alert => {
                    if (AppConfig.animations.enabled) {
                        alert.style.transition = 'all 0.5s cubic-bezier(0.4, 0, 0.2, 1)';
                        alert.style.opacity = '0';
                        alert.style.transform = 'translateY(-20px) scale(0.95)';
                        setTimeout(() => {
                            if (alert.parentNode) {
                                alert.parentNode.removeChild(alert);
                            }
                        }, 500);
                    } else {
                        if (alert.parentNode) {
                            alert.parentNode.removeChild(alert);
                        }
                    }
                });
            }, 8000);

            // Améliorer les interactions des boutons
            document.querySelectorAll('.btn-modern').forEach(button => {
                // Effet de hover amélioré
                button.addEventListener('mouseenter', function() {
                    if (AppConfig.animations.enabled) {
                        this.style.transform = 'translateY(-3px) scale(1.05)';
                    }
                });
                
                button.addEventListener('mouseleave', function() {
                    if (AppConfig.animations.enabled) {
                        this.style.transform = 'translateY(0) scale(1)';
                    }
                });

                // Effet de clic
                button.addEventListener('mousedown', function() {
                    if (AppConfig.animations.enabled) {
                        this.style.transform = 'translateY(-1px) scale(1.02)';
                    }
                });

                button.addEventListener('mouseup', function() {
                    if (AppConfig.animations.enabled) {
                        this.style.transform = 'translateY(-3px) scale(1.05)';
                    }
                });
            });

            // Effet de parallaxe léger pour le background
            if (AppConfig.animations.enabled) {
                const parallaxHandler = Utils.throttle(() => {
                    const scrolled = window.pageYOffset;
                    const background = document.body;
                    if (background && scrolled < window.innerHeight) {
                        background.style.transform = `translateY(${scrolled * 0.2}px)`;
                    }
                }, 16);

                window.addEventListener('scroll', parallaxHandler);
            }

            // Gestion des formulaires avec loading states
            document.querySelectorAll('form').forEach(form => {
                form.addEventListener('submit', function() {
                    const submitBtn = this.querySelector('[type="submit"]');
                    if (submitBtn && !submitBtn.disabled) {
                        submitBtn.classList.add('loading');
                        submitBtn.disabled = true;
                        
                        // Reset after 10 seconds as fallback
                        setTimeout(() => {
                            submitBtn.classList.remove('loading');
                            submitBtn.disabled = false;
                        }, 10000);
                    }
                });
            });

            // Gestion des liens avec loading
            document.querySelectorAll('a[data-loading="true"]').forEach(link => {
                link.addEventListener('click', function(e) {
                    if (!this.href.includes('#')) {
                        window.loadingManager.show('Navigation en cours...');
                    }
                });
            });

            // Amélioration de l'accessibilité
            document.querySelectorAll('.hover-lift').forEach(element => {
                element.setAttribute('tabindex', '0');
                element.addEventListener('keydown', function(e) {
                    if (e.key === 'Enter' || e.key === ' ') {
                        e.preventDefault();
                        this.click();
                    }
                });
            });

            // Performance monitoring
            if ('performance' in window) {
                window.addEventListener('load', () => {
                    setTimeout(() => {
                        const perfData = performance.getEntriesByType('navigation')[0];
                        const loadTime = perfData.loadEventEnd - perfData.loadEventStart;
                        
                        if (loadTime > 3000) {
                            console.warn('Page load time is slow:', loadTime + 'ms');
                        }
                    }, 0);
                });
            }

            console.log('QA-ScenarioHub App initialized successfully! 🚀');
        });

        // Fonctions utilitaires globales
        window.showToast = function(message, type = 'success', title = null) {
            return window.toastManager.show(message, type, 5000, title);
        };

        window.showLoading = function(message = 'Chargement en cours...') {
            window.loadingManager.show(message);
        };

        window.hideLoading = function() {
            window.loadingManager.hide();
        };

        // Gestion des erreurs globales
        window.addEventListener('error', function(e) {
            console.error('Global error:', e.error);
            if (window.toastManager) {
                window.toastManager.error('Une erreur inattendue s\'est produite');
            }
        });

        window.addEventListener('unhandledrejection', function(e) {
            console.error('Unhandled promise rejection:', e.reason);
            if (window.toastManager) {
                window.toastManager.error('Une erreur de réseau s\'est produite');
            }
        });

        // Animations CSS supplémentaires
        const additionalStyles = `
            @keyframes slideInRight {
                from {
                    transform: translateX(100%);
                    opacity: 0;
                }
                to {
                    transform: translateX(0);
                    opacity: 1;
                }
            }
            
            @keyframes slideOutRight {
                from {
                    transform: translateX(0);
                    opacity: 1;
                }
                to {
                    transform: translateX(100%);
                    opacity: 0;
                }
            }

            .animate-in {
                animation-fill-mode: both;
            }

            .loading {
                position: relative;
                pointer-events: none;
                opacity: 0.7;
            }

            .loading::after {
                content: '';
                position: absolute;
                top: 50%;
                left: 50%;
                transform: translate(-50%, -50%);
                width: 16px;
                height: 16px;
                border: 2px solid transparent;
                border-top: 2px solid currentColor;
                border-radius: 50%;
                animation: spin 1s linear infinite;
            }
        `;

        const styleSheet = document.createElement('style');
        styleSheet.textContent = additionalStyles;
        document.head.appendChild(styleSheet);
    </script>

    @stack('scripts')
</body>
</html>