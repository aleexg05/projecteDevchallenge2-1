<x-guest-layout>
    <style>
        /* Títols */
        h1, h2, h3, h4, h5 {
            color: var(--text-color) !important;
            text-shadow: none;
        }

        /* Text general */
        body, p, label, span, div {
            color: var(--text-color) !important;
        }

        /* Labels específics */
        label, .block.font-medium.text-sm {
            color: var(--text-color) !important;
            font-weight: 500;
            margin-bottom: 8px;
        }

        /* Inputs - estils més específics */
        input[type="email"],
        input[type="password"],
        input[type="text"],
        input[type="checkbox"],
        .form-control, input, textarea, select {
            background: var(--select-bg) !important;
            border: 1px solid var(--muted-border) !important;
            color: var(--text-color) !important;
            padding: 10px 15px;
            border-radius: 6px;
            transition: all 0.2s ease;
            box-sizing: border-box;
        }

        /* Placeholder */
        input::placeholder,
        textarea::placeholder {
            color: rgba(2,2,2,0.45) !important;
        }

        /* Focus */
        input:focus, textarea:focus, select:focus {
            background: var(--select-bg) !important;
            border-color: var(--btn-bg-primary) !important;
            color: var(--text-color) !important;
            box-shadow: 0 0 0 0.08rem rgba(33,150,245,0.12) !important;
            outline: none !important;
        }

        /* Checkbox */
        input[type="checkbox"] {
            background: var(--select-bg) !important;
            border-color: var(--muted-border) !important;
        }

        /* Text dels spans */
        .text-sm, .text-gray-600 {
            color: var(--text-color) !important;
        }

        /* Botons */
        button, .btn {
            padding: 10px 18px;
            border-radius: 6px;
            font-size: 14px;
            text-decoration: none;
            border: 1px solid var(--muted-border) !important;
            background-color: var(--btn-bg-primary) !important;
            color: var(--btn-text-primary) !important;
            transition: all 0.2s ease;
            display: inline-block;
        }

        button:hover, .btn:hover {
            background-color: rgba(33,150,245,0.95) !important;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.08);
        }

        /* Links */
        a {
            color: var(--btn-bg-primary) !important;
            text-decoration: none;
        }

        a:hover {
            color: rgba(33,150,245,0.95) !important;
            text-decoration: underline;
        }
    </style>
    
    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Name -->
        <div>
            <x-input-label for="name" :value="('Name')" />
            <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Email Address -->
        <div class="mt-4">
            <x-input-label for="email" :value="('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="('Password')" />

            <x-text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div class="mt-4">
            <x-input-label for="password_confirmation" :value="('Confirm Password')" />

            <x-text-input id="password_confirmation" class="block mt-1 w-full"
                            type="password"
                            name="password_confirmation" required autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-4">
            <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" href="{{ route('login') }}">
                {{ __('Ja tens compte?') }}
            </a>

            <x-primary-button class="ms-4">
                {{ __('CREAR COMPTE') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>