<x-auth-layout>
    <div class="auth-brand">
        <h1>Créer un compte</h1>
        <p>Rejoignez-nous et commencez à réserver facilement vos hôtels préférés au Maroc.</p>
    </div>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Name -->
        <div class="f-group">
            <x-input-label for="name" value="Nom" />
            <x-text-input id="name" class="f-input" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="f-error" />
        </div>

        <!-- Email Address -->
        <div class="f-group">
            <x-input-label for="email" value="Email" />
            <x-text-input id="email" class="f-input" type="email" name="email" :value="old('email')" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="f-error" />
        </div>

        <!-- Password -->
        <div class="f-group">
            <x-input-label for="password" value="Mot de passe" />

            <x-text-input id="password" class="f-input"
                            type="password"
                            name="password"
                            required autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password')" class="f-error" />
        </div>

        <!-- Confirm Password -->
        <div class="f-group">
            <x-input-label for="password_confirmation" value="Confirmer le mot de passe" />

            <x-text-input id="password_confirmation" class="f-input"
                            type="password"
                            name="password_confirmation" required autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password_confirmation')" class="f-error" />
        </div>

        <div class="mt-6">
            <x-primary-button class="btn-primary-custom py-3 text-base font-semibold">
                Créer un compte
            </x-primary-button>
        </div>
    </form>

    <div class="auth-footer">
        Vous avez déjà un compte ?
        <a href="{{ route('login') }}">Se connecter</a>
    </div>
</x-auth-layout>
