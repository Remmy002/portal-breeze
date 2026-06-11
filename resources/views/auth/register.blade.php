<x-guest-layout>
    <div class="mb-6 text-center">
        <h1 class="text-2xl font-bold text-gray-800">{{ __('Crea tu cuenta') }}</h1>
        <p class="text-sm text-gray-500 mt-1">{{ __('Completa tus datos para registrarte') }}</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-5">
        @csrf

        <!-- Name -->
        <div>
            <x-input-label for="name" :value="__('Name')" />
            <x-text-input id="name" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" placeholder="Juan Pérez" />
            <x-input-error :messages="$errors->get('name')" />
        </div>

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" type="email" name="email" :value="old('email')" required autocomplete="username" placeholder="tu@correo.com" />
            <x-input-error :messages="$errors->get('email')" />
        </div>

        <!-- Rol -->
        <div>
            <x-input-label for="role" :value="__('Tipo de usuario')" />
            <select id="role" name="role"
                class="block w-full rounded-lg border-gray-300 shadow-sm
                    focus:border-brand focus:ring-brand
                    transition duration-150 ease-in-out
                    py-2.5 px-3.5 text-sm">
                @foreach (\App\Models\User::SELF_ROLES as $r)
                    <option value="{{ $r }}" @selected(old('role') === $r)>
                        {{ ucfirst($r) }}
                    </option>
                @endforeach
            </select>
            <x-input-error :messages="$errors->get('role')" />
        </div>

        <!-- Password -->
        <div>
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password" type="password" name="password" required autocomplete="new-password" placeholder="••••••••" />
            <x-input-error :messages="$errors->get('password')" />
        </div>

        <!-- Confirm Password -->
        <div>
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" />
            <x-text-input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" placeholder="••••••••" />
            <x-input-error :messages="$errors->get('password_confirmation')" />
        </div>

        <x-primary-button>
            {{ __('Register') }}
        </x-primary-button>

        <p class="text-center text-sm text-gray-500">
            {{ __('Already registered?') }}
            <a href="{{ route('login') }}" class="font-semibold text-brand hover:text-brand-dark hover:underline">
                {{ __('Log in') }}
            </a>
        </p>
    </form>
</x-guest-layout>