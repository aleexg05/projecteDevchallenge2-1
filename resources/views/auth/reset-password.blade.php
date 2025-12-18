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
    
    <form method="POST" action="{{ route('password.store') }}">
        @csrf

        <!-- Password Reset Token -->
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email', $request->email)" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div class="mt-4">
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" />

            <x-text-input id="password_confirmation" class="block mt-1 w-full"
                                type="password"
                                name="password_confirmation" required autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-4">
            <x-primary-button>
                {{ __('Reset Password') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
