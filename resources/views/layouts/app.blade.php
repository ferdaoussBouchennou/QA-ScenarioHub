<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />

    <title>{{ config('app.name', 'QA-ScenarioHub') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net" />
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" />

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Figtree', 'sans-serif'],
                    },
                    animation: {
                        'fade-in': 'fadeIn 0.3s ease-in',
                    },
                    keyframes: {
                        fadeIn: {
                            'from': { opacity: '0', transform: 'translateY(10px)' },
                            'to': { opacity: '1', transform: 'translateY(0)' },
                        }
                    }
                }
            }
        }
    </script>

    {{-- Slot pour header additionnel dans <head> --}}
    {{ $header ?? '' }}

</head>
<body class="bg-gray-50 font-sans">
    <div id="app">
        {{-- Navbar --}}
        @include('components.navbar')

        {{-- Sidebar --}}
        @include('components.sidebar')

        {{-- Main Content --}}
        <div class="main-content ml-[250px] pt-[76px] min-h-screen transition-all duration-300 ease-in-out">

            {{-- Flash Messages --}}
            @if (session('success'))
                <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mx-10 my-5 rounded flex items-center alert-modern" role="alert">
                    <i class="fas fa-check-circle mr-2"></i>
                    <div>{{ session('success') }}</div>
                    <button type="button" class="ml-auto text-green-700 hover:text-green-900" onclick="this.parentElement.remove()">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            @endif

            @if (session('error'))
                <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mx-10 my-5 rounded flex items-center alert-modern" role="alert">
                    <i class="fas fa-exclamation-circle mr-2"></i>
                    <div>{{ session('error') }}</div>
                    <button type="button" class="ml-auto text-red-700 hover:text-red-900" onclick="this.parentElement.remove()">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            @endif

            @if(session('warning'))
                <div class="bg-yellow-100 border-l-4 border-yellow-500 text-yellow-700 p-4 mx-10 my-5 rounded flex items-center alert-modern" role="alert">
                    <i class="fas fa-exclamation-circle mr-2"></i>
                    <div>{{ session('warning') }}</div>
                    <button type="button" class="ml-auto text-yellow-700 hover:text-yellow-900" onclick="this.parentElement.remove()">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            @endif

            {{-- Page Content --}}
            <div class="p-5 animate-fade-in">
                {{ $slot }}
            </div>
        </div>
    </div>

    <script>
        // Auto-hide alerts après 5 secondes
        setTimeout(function() {
            document.querySelectorAll('.alert-modern').forEach(function(alert) {
                alert.remove();
            });
        }, 5000);
    </script>

    @stack('scripts')
</body>
</html>