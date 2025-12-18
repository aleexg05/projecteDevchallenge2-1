<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
        <!-- Estils personalitzats -->
        <style>
            /* Theme variables for guest (Professional - azul clásico) */
            :root {
                --bg-page: #F6F7F9; /* page background */
                --card-bg: #FFFFFF; /* card / form background */
                --text-color: #0F1724; /* primary text */
                --btn-bg-primary: #2563EB; /* primary blue */
                --btn-text-primary: #FFFFFF; /* primary button text */
                --select-bg: #F2F4F7; /* inputs */
                --muted-border: rgba(15,23,36,0.06);
                --muted-shadow: rgba(15,23,36,0.04);
            }

            /* Page background and base text color for auth pages */
            body {
                background: var(--bg-page) !important;
                min-height: 100vh;
                margin: 0;
                color: var(--text-color);
            }
        </style>
    </head>
    <body class="font-sans text-primary-color antialiased">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0">
            <div>
                <a href="/">
                    <x-application-logo class="w-20 h-20 fill-current text-gray-500" />
                </a>
            </div>

            <div class="w-full sm:max-w-md mt-6 px-6 py-4 overflow-hidden sm:rounded-lg" style="background: var(--card-bg); border: 1px solid var(--muted-border); box-shadow: 0 8px 32px 0 var(--muted-shadow);">
                {{ $slot }}
            </div>
            <div class="w-full sm:max-w-md mt-6 px-6 py-4 overflow-hidden sm:rounded-lg text-center" style="background: var(--card-bg); border: 1px solid var(--muted-border); box-shadow: 0 8px 32px 0 var(--muted-shadow);">
   <a href="{{ url('/auth/google/redirect') }}" class="text-sm text-gray-600 underline">
    SSO amb Google
</a>

</div>
        </div>
    </body>
</html>
