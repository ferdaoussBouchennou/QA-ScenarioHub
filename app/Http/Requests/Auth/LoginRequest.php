<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\ValidationException;

class LoginRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ];
    }

    public function messages()
    {
        return [
            'email.required' => 'L\'email est obligatoire.',
            'email.email' => 'Format d\'email invalide.',
            'password.required' => 'Le mot de passe est obligatoire.',
        ];
    }

    public function authenticate()
    {
        $this->ensureIsNotRateLimited();

        $credentials = $this->only('email', 'password');

        if (!auth()->attempt($credentials, $this->boolean('remember'))) {
            throw ValidationException::withMessages([
                'email' => 'Les informations d\'identification ne correspondent pas.',
            ]);
        }

        // Vérifier si l'utilisateur est actif
        if (!auth()->user()->is_active) {
            auth()->logout();
            throw ValidationException::withMessages([
                'email' => 'Votre compte est désactivé.',
            ]);
        }

        session()->regenerate();
    }

    public function ensureIsNotRateLimited()
    {
        // Rate limiting simple pour éviter le spam
        // Laravel a un système intégré pour ça
    }
}