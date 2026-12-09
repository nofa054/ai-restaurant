<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>AI Smart Resto | Revolutionize Your Culinary Business</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800|outfit:400,500,700,800&display=swap" rel="stylesheet" />

    <!-- Scripts / Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body { font-family: 'Inter', sans-serif; }
        h1, h2, h3, h4, .font-heading { font-family: 'Outfit', sans-serif; }
        
        .glass-panel {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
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
            opacity: 0.6;
            animation: float 10s ease-in-out infinite;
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
    <div class="blob bg-purple-600 w-96 h-96 rounded-full top-0 left-[-10%] mix-blend-screen"></div>
    <div class="blob bg-pink-600 w-96 h-96 rounded-full bottom-[-10%] right-[-10%] mix-blend-screen" style="animation-delay: 2s;"></div>
    <div class="blob bg-indigo-600 w-80 h-80 rounded-full top-[40%] left-[40%] mix-blend-screen" style="animation-delay: 4s;"></div>

    <!-- Navigation -->
    <nav class="fixed w-full z-50 glass-panel border-b-0 border-white/10 transition-all duration-300">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
            <div class="flex items-center gap-2">
                <span class="text-3xl">🍔</span>
                <span class="font-heading font-bold text-xl tracking-wide">AI Smart <span class="text-pink-500">Resto</span></span>
            </div>
            
            <div class="flex items-center gap-4">
                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/dashboard') }}" class="font-medium text-slate-300 hover:text-white transition">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="font-medium text-slate-300 hover:text-white transition">Log in</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="font-medium bg-white text-slate-900 px-5 py-2 rounded-full hover:bg-slate-200 transition shadow-lg hover:shadow-xl hover:-translate-y-0.5 duration-200">Get Started</a>
                        @endif
                    @endauth
                @endif
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <main class="relative pt-32 pb-20 lg:pt-48 lg:pb-32 px-6">
        <div class="max-w-7xl mx-auto text-center">
            <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full glass-panel text-sm font-medium text-pink-300 mb-8 animate-fade-in-up">
                <span class="relative flex h-3 w-3">
                  <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-pink-400 opacity-75"></span>
                  <span class="relative inline-flex rounded-full h-3 w-3 bg-pink-500"></span>
                </span>
                Powered by Gemini 2.0 AI
            </div>
            
            <h1 class="font-heading text-5xl md:text-7xl font-extrabold tracking-tight mb-6 leading-tight">
                Kelola Restoran Anda <br class="hidden md:block" /> dengan <span class="gradient-text">Kecerdasan Buatan</span>
            </h1>
            
            <p class="mt-4 text-lg md:text-xl text-slate-400 max-w-3xl mx-auto mb-10 leading-relaxed">
                Tinggalkan cara manual. Biarkan AI menganalisis penjualan Anda, menulis deskripsi menu yang menggugah selera, dan merangkum feedback pelanggan dalam hitungan detik.
            </p>
            
            <div class="flex flex-col sm:flex-row justify-center gap-4">
                <a href="{{ route('register') }}" class="bg-gradient-to-r from-pink-500 to-purple-600 text-white font-bold px-8 py-4 rounded-full text-lg shadow-[0_0_40px_rgba(236,72,153,0.5)] hover:shadow-[0_0_60px_rgba(236,72,153,0.7)] hover:-translate-y-1 transition-all duration-300 flex items-center justify-center gap-2">
                    Mulai Sekarang Gratis
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path></svg>
                </a>
            </div>
        </div>
    </main>

    <!-- Features Section -->
    <section class="py-24 relative z-10 px-6">
        <div class="max-w-7xl mx-auto">
            <div class="text-center mb-16">
                <h2 class="font-heading text-3xl md:text-5xl font-bold mb-4">Fitur AI Super Power 🚀</h2>
                <p class="text-slate-400 max-w-2xl mx-auto text-lg">Tiga fitur utama yang akan mengubah cara Anda mengambil keputusan bisnis.</p>
            </div>

            <div class="grid md:grid-cols-3 gap-8">
                <!-- Feature 1 -->
                <div class="glass-panel p-8 rounded-2xl border border-slate-700/50 hover:border-pink-500/50 transition-colors duration-300 group cursor-default">
                    <div class="w-14 h-14 bg-pink-500/20 text-pink-400 rounded-xl flex items-center justify-center text-2xl mb-6 group-hover:scale-110 transition-transform duration-300">
                        ✍️
                    </div>
                    <h3 class="font-heading text-xl font-bold mb-3 text-white">AI Menu Copywriter</h3>
                    <p class="text-slate-400 leading-relaxed">Cukup masukkan nama makanan dan bahan utama, AI kami akan menyulapnya menjadi deskripsi menu yang sangat menggugah selera dan profesional.</p>
                </div>

                <!-- Feature 2 -->
                <div class="glass-panel p-8 rounded-2xl border border-slate-700/50 hover:border-purple-500/50 transition-colors duration-300 group cursor-default">
                    <div class="w-14 h-14 bg-purple-500/20 text-purple-400 rounded-xl flex items-center justify-center text-2xl mb-6 group-hover:scale-110 transition-transform duration-300">
                        📈
                    </div>
                    <h3 class="font-heading text-xl font-bold mb-3 text-white">Smart Sales Insight</h3>
                    <p class="text-slate-400 leading-relaxed">Pusing melihat tabel excel? Biarkan AI menganalisis data penjualan harian Anda dan memberikan prediksi serta saran operasional untuk esok hari.</p>
                </div>

                <!-- Feature 3 -->
                <div class="glass-panel p-8 rounded-2xl border border-slate-700/50 hover:border-indigo-500/50 transition-colors duration-300 group cursor-default">
                    <div class="w-14 h-14 bg-indigo-500/20 text-indigo-400 rounded-xl flex items-center justify-center text-2xl mb-6 group-hover:scale-110 transition-transform duration-300">
                        ⭐
                    </div>
                    <h3 class="font-heading text-xl font-bold mb-3 text-white">Review Summarizer</h3>
                    <p class="text-slate-400 leading-relaxed">Ratusan review pelanggan dirangkum menjadi satu paragraf insight actionable. Ketahui persis apa yang disukai dan apa yang perlu diperbaiki.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="border-t border-white/10 py-10 mt-10">
        <div class="max-w-7xl mx-auto px-6 text-center text-slate-500">
            <p>&copy; {{ date('Y') }} AI Smart Resto. Built with Laravel 11, Tailwind CSS & Gemini API for Portfolio.</p>
        </div>
    </footer>

</body>
</html>
