<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <title>{{ config('app.name', 'Laravel') }} - Connexion</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600&display=swap"
        rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Ton CSS personnalisé -->
    <!-- CSS commun -->
    <link rel="stylesheet" href="{{ asset('css/auth-common.css') }}" />
    <!-- CSS spécifique au login -->
    <link rel="stylesheet" href="{{ asset('css/login.css') }}" />
</head>

<body>
    <div class="auth-container">
        <div class="auth-card">
            <div class="auth-header">
                <div class="auth-logo">
                    <a class="navbar-brand" href="/">
                        <i class="fas fa-vial text-primary me-2"></i>
                        <span class="fw-bold">QA-ScenarioHub</span>
                    </a>
                </div>
                <h2 class="auth-title">Connexion à votre compte </h2>
                <p class="auth-subtitle">Accédez à votre plateforme de gestion de tests</p>
            </div>
            <div class="auth-form">
                @if (session('status'))
                    <div class="alert alert-success" role="alert">
                        {{ session('status') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger" role="alert">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                <form action="{{ route('login') }}" method="POST">
                    @csrf

                    <!-- Email -->
                    <div class="form-group">
                        <label for="email" class="form-label">Adresse email </label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}"
                            class="form-input @error('email') error @enderror" required autofocus
                            autocomplete="username" placeholder="votre@example.com">

                    </div>

                    <!--Password -->
                    <div class="form-group">
                        <label for="password" class="form-label">Mot de passe</label>
                        <input type="password" id="password" name="password"
                            class="form-input @error('password') error @enderror" required
                            autocomplete="current-password" placeholder="••••••••">

                    </div>

                    <!-- Remember me & Forgot -->
                    <div class="form-checkbox-group">
                        <div class="checkbox-wrapper"><input type="checkbox" class="form-checkbox" name="remember_me">
                            <label for="remember_me" class="checkbox-label">Se souvenir de moi</label>
                        </div>
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="forgot-password">Mot de passe oublié ?</a>
                        @endif
                    </div>

                    <!-- Submit -->
                    <button type="submit" class="btn btn-primary">Se connecter</button>
                </form>

                <!-- Register -->
                <div class="auth-footer mt-3">
                    <span>Pas encore de compte ?</span>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}">S'inscrire</a>
                    @endif
                </div>
            </div>
        </div>
    </div>
    <!-- Bootstrap Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
