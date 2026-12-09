<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'AI Smart Resto') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800|outfit:400,500,700,800&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            body { font-family: 'Inter', sans-serif; }
            h1, h2, h3, h4, .font-heading { font-family: 'Outfit', sans-serif; }
            
            .glass-panel {
                background: rgba(255, 255, 255, 0.03);
                backdrop-filter: blur(10px);
                -webkit-backdrop-filter: blur(10px);
                border: 1px solid rgba(255, 255, 255, 0.05);
            }
            
            .glass-dropdown {
                background: rgba(15, 23, 42, 0.95);
                backdrop-filter: blur(16px);
                -webkit-backdrop-filter: blur(16px);
                border: 1px solid rgba(255, 255, 255, 0.1);
            }

            .gradient-text {
                background: linear-gradient(135deg, #a855f7 0%, #ec4899 50%, #f43f5e 100%);
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
            }

            .blob {
                position: absolute;
                filter: blur(80px);
                z-index: -1;
                opacity: 0.5;
                animation: float 10s ease-in-out infinite;
                pointer-events: none;
            }

            @keyframes float {
                0% { transform: translateY(0px) scale(1); }
                50% { transform: translateY(-20px) scale(1.05); }
                100% { transform: translateY(0px) scale(1); }
            }
        </style>
    </head>
    <body class="antialiased bg-slate-950 text-slate-50 relative overflow-x-hidden selection:bg-fuchsia-500 selection:text-white">
        <!-- Background Blobs -->
        <div class="blob bg-purple-600/50 w-[500px] h-[500px] rounded-full top-[-10%] left-[-10%] mix-blend-screen"></div>
        <div class="blob bg-indigo-600/50 w-[400px] h-[400px] rounded-full bottom-[-10%] right-[-10%] mix-blend-screen" style="animation-delay: 2s;"></div>

        <div class="min-h-screen relative z-10">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @isset($header)
                <header class="glass-panel border-b border-white/10 mt-16 shadow-lg relative z-20">
                    <div class="max-w-7xl mx-auto py-3 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main class="relative z-10 pt-8 pb-16">
                {{ $slot }}
            </main>
        </div>
    </body>
</html>
