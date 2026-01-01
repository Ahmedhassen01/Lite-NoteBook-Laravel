<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ config('app.name') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

       @vite(['resources/css/app.css', 'resources/js/app.js'])

    </head>
    <body class="font-sans antialiased bg-gray-100 text-gray-900 grid place-items-center min-h-screen">
            @if (Route::has('login'))
                <nav class="-mx-3 flex flex-1 justify-end gap-4">
                    <div class="absolute top-0 right-0 p-6">
                    @auth
                        <a
                            href="{{ route('notes.index') }}"
                            class="text-indigo-600 hover:text-indigo-800"
                        >
                            Notes
                        </a>
                    @else
                    
                        <a
                            href="{{ route('login') }}"
                            class="text-indigo-600 hover:text-indigo-800 mr-5"
                        >
                            Log in
                        </a>

                        @if (Route::has('register'))
                            <a
                                href="{{ route('register') }}"
                                class="text-indigo-600 hover:text-indigo-800">
                                Register
                            </a>
                            </div>
                        @endif
                    @endauth
                </nav>
            @endif
        <main class="p-6 mb-9">
            <h1 class="text-3xl font-bold text-center">LITE NOTES</h1>
        </main>
    </body>
</html>
