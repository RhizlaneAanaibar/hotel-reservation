<x-auth-layout>
    <style>
        .login-form-panel .f-input {
            background: #000 !important;
            color: #fff !important;
            border-color: rgba(201, 168, 76, 0.75) !important;
        }

        .login-form-panel .f-input:focus {
            background: #000 !important;
            color: #fff !important;
            border-color: #c9a84c !important;
            box-shadow: 0 0 0 4px rgba(201, 168, 76, 0.16) !important;
        }

        .login-form-panel .f-input:-webkit-autofill,
        .login-form-panel .f-input:-webkit-autofill:hover,
        .login-form-panel .f-input:-webkit-autofill:focus {
            -webkit-text-fill-color: #fff !important;
            box-shadow: 0 0 0 1000px #000 inset !important;
            caret-color: #fff !important;
        }
    </style>
    <div class="auth-brand">
        <h1>Connexion</h1>
        <p>Connectez-vous pour accéder à votre espace et réserver votre prochain séjour.</p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    @if(request('reservation'))
        <div class="mb-4 rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-800">
            Connectez-vous ou créez un compte pour réserver cette chambre.
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}" class="login-form-panel">
        @csrf

        <!-- Email Address -->
        <div class="f-group">
            <x-input-label for="email" value="Email" />
            <x-text-input id="email" class="f-input" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="f-error" />
        </div>

        <!-- Password -->
        <div class="f-group">
            <x-input-label for="password" value="Mot de passe" />

            <x-text-input id="password" class="f-input"
                            type="password"
                            name="password"
                            required autocomplete="current-password" />

            <x-input-error :messages="$errors->get('password')" class="f-error" />
        </div>

        <!-- Remember Me -->
        <div class="block mt-4">
            <label for="remember_me" class="inline-flex items-center gap-2 text-sm text-slate-600">
                <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-amber-500 shadow-sm focus:ring-amber-500" name="remember">
                <span>Se souvenir de moi</span>
            </label>
        </div>

        <div class="mt-6">
            <x-primary-button class="btn-primary-custom py-3 text-base font-semibold">
                Connexion
            </x-primary-button>
        </div>
    </form>

    <div class="auth-footer">
        Vous n'avez pas de compte ?
        <a href="{{ route('register') }}">Créer un compte</a>
    </div>
</x-auth-layout>
