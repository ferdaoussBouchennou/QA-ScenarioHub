{{-- resources/views/auth/register.blade.php --}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Laravel') }} - Inscription</title>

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
    <!-- CSS spécifique au register -->
    <link rel="stylesheet" href="{{ asset('css/register.css') }}" />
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
                <h2 class="auth-title">Créer un compte</h2>
                <p class="auth-subtitle">Rejoignez la plateforme de gestion de tests</p>
            </div>
            <form class="auth-form" method="POST" action="{{ route('register') }}">
                @csrf

                <!-- Erreurs générales -->
                @if ($errors->any())
                    <div class="alert alert-danger" role="alert">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- Name -->
                <div class="form-group">
                    <label class="form-label" for="name">Nom complet</label>
                    <input type="text" id="name" name="name"
                        class="form-input {{ $errors->get('name') ? 'error' : '' }}" value="{{ old('name') }}"
                        placeholder="Votre nom complet" required autofocus autocomplete="name">
                    @if ($errors->get('name'))
                        <div class="field-error">{{ $errors->first('name') }}</div>
                    @endif
                </div>

                <!-- Email Address -->
                <div class="form-group">
                    <label class="form-label" for="email">Email</label>
                    <input type="email" id="email" name="email"
                        class="form-input {{ $errors->get('email') ? 'error' : '' }}" value="{{ old('email') }}"
                        placeholder="votre@email.com" required autocomplete="username">
                    @if ($errors->get('email'))
                        <div class="field-error">{{ $errors->first('email') }}</div>
                    @endif
                </div>

                <!-- Role Selection -->
                <div class="form-group">
                    <label class="form-label" for="role">Rôle</label>
                    <select id="role" name="role" class="form-select {{ $errors->get('role') ? 'error' : '' }}"
                        required>
                        <option value="">Sélectionnez votre rôle</option>
                        <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>
                            Administrateur
                        </option>
                        <option value="manager" {{ old('role') === 'manager' ? 'selected' : '' }}>
                            Manager
                        </option>
                        <option value="testeur_junior" {{ old('role') === 'testeur_junior' ? 'selected' : '' }}>
                            Testeur Junior
                        </option>
                    </select>
                    @if ($errors->get('role'))
                        <div class="field-error">{{ $errors->first('role') }}</div>
                    @endif
                </div>

                <!-- Password -->
                <div class="form-group">
                    <label class="form-label" for="password">Mot de passe</label>
                    <input type="password" id="password" name="password"
                        class="form-input {{ $errors->get('password') ? 'error' : '' }}" placeholder="••••••••"
                        required autocomplete="new-password">
                    @if ($errors->get('password'))
                        <div class="field-error">{{ $errors->first('password') }}</div>
                    @endif
                </div>

                <!-- Confirm Password -->
                <div class="form-group">
                    <label class="form-label" for="password_confirmation">Confirmer le mot de passe</label>
                    <input type="password" id="password_confirmation" name="password_confirmation"
                        class="form-input {{ $errors->get('password_confirmation') ? 'error' : '' }}"
                        placeholder="••••••••" required autocomplete="new-password">
                    @if ($errors->get('password_confirmation'))
                        <div class="field-error">{{ $errors->first('password_confirmation') }}</div>
                    @endif
                </div>

                <button type="submit" class="btn-primary">S'inscrire</button>

                <div class="auth-footer">
                    <span>Déjà un compte?</span>
                    <a href="{{ route('login') }}">Se connecter</a>
                </div>
            </form>
        </div>
    </div>
</body>

</html>
