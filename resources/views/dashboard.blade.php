<x-app-layout>
    <x-slot name="header">
        <h2 class="font-extrabold text-2xl text-white leading-tight tracking-tight">
            Dashboard 
            <span class="text-transparent bg-clip-text bg-gradient-to-r from-pink-500 to-violet-500">
                {{ Auth::user()->restaurant_name ?? 'Restoran Anda' }}
            </span>
        </h2>
    </x-slot>

    <style>
        .dark-glass {
            background: rgba(30, 41, 59, 0.7);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.08);
        }
        .neon-shadow-pink { box-shadow: 0 0 15px rgba(236, 72, 153, 0.3); }
        .neon-shadow-blue { box-shadow: 0 0 15px rgba(59, 130, 246, 0.3); }
    </style>

    <div class="pt-1 pb-8 relative overflow-hidden">
        
        <!-- Blobs / Glow Effects -->
        <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-fuchsia-600 rounded-full mix-blend-screen filter blur-[100px] opacity-20 pointer-events-none"></div>
        <div class="absolute bottom-0 left-0 w-[500px] h-[500px] bg-blue-600 rounded-full mix-blend-screen filter blur-[100px] opacity-20 pointer-events-none"></div>

        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4 relative z-10">
            
            <!-- Quick Stats Row -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <!-- Stat Card 1 -->
                <div class="dark-glass rounded-2xl p-6 transition-all duration-300 hover:-translate-y-1 hover:shadow-[0_8px_30px_rgb(0,0,0,0.12)] hover:border-slate-600">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-slate-400 mb-1">Total Menu Aktif</p>
                            <h3 class="text-3xl font-extrabold text-white">{{ $totalMenu }}</h3>
                        </div>
                        <div class="w-12 h-12 rounded-xl bg-blue-500/20 text-blue-400 flex items-center justify-center text-xl neon-shadow-blue">
                            🍽️
                        </div>
                    </div>
                </div>
                
                <!-- Stat Card 2 -->
                <div class="dark-glass rounded-2xl p-6 transition-all duration-300 hover:-translate-y-1 hover:shadow-[0_8px_30px_rgb(0,0,0,0.12)] hover:border-slate-600 relative overflow-hidden">
                    <div class="absolute inset-0 bg-gradient-to-r from-emerald-500/10 to-transparent"></div>
                    <div class="flex items-center justify-between relative z-10">
                        <div class="min-w-0 flex-1 pr-4">
                            <p class="text-sm font-medium text-slate-400 mb-1 truncate">Pendapatan Hari Ini</p>
                            <h3 class="text-2xl sm:text-3xl font-extrabold text-emerald-400 flex items-baseline gap-1 whitespace-nowrap truncate">
                                <span class="text-lg sm:text-xl font-bold opacity-80">Rp</span> 
                                {{ number_format($salesToday, 0, ',', '.') }}
                            </h3>
                        </div>
                        <div class="w-12 h-12 rounded-xl bg-emerald-500/20 text-emerald-400 flex items-center justify-center text-xl shadow-[0_0_15px_rgba(16,185,129,0.3)]">
                            💰
                        </div>
                    </div>
                </div>

                <!-- Stat Card 3 -->
                <div class="dark-glass rounded-2xl p-6 transition-all duration-300 hover:-translate-y-1 hover:shadow-[0_8px_30px_rgb(0,0,0,0.12)] hover:border-slate-600">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-slate-400 mb-1">Rating Rata-rata</p>
                            <div class="flex items-center gap-2">
                                <h3 class="text-3xl font-extrabold text-white">{{ number_format($averageRating, 1) }}</h3>
                                <span class="text-yellow-400 text-2xl drop-shadow-[0_0_8px_rgba(250,204,21,0.6)]">★</span>
                            </div>
                        </div>
                        <div class="w-12 h-12 rounded-xl bg-yellow-500/20 text-yellow-400 flex items-center justify-center text-xl shadow-[0_0_15px_rgba(250,204,21,0.3)]">
                            ⭐
                        </div>
                    </div>
                </div>

                <!-- Stat Card 4 -->
                <div class="dark-glass rounded-2xl p-6 transition-all duration-300 hover:-translate-y-1 hover:shadow-[0_8px_30px_rgb(0,0,0,0.12)] hover:border-slate-600">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-slate-400 mb-1">Total Review</p>
                            <h3 class="text-3xl font-extrabold text-white">{{ $totalReviews }}</h3>
                        </div>
                        <div class="w-12 h-12 rounded-xl bg-purple-500/20 text-purple-400 flex items-center justify-center text-xl shadow-[0_0_15px_rgba(168,85,247,0.3)]">
                            🗣️
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main Content Grid -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                
                <!-- AI Smart Actions (Left Column) -->
                <div class="lg:col-span-1 space-y-4">
                    
                    <div class="bg-gradient-to-br from-indigo-600 to-purple-800 rounded-2xl p-[1px] shadow-lg shadow-purple-500/20">
                        <div class="bg-slate-900 rounded-2xl p-6 relative overflow-hidden h-full">
                            <!-- Decorative background -->
                            <div class="absolute -right-8 -bottom-8 w-32 h-32 bg-pink-500 rounded-full mix-blend-screen filter blur-[40px] opacity-40"></div>
                            
                            <div class="flex items-center gap-3 mb-2 relative z-10">
                                <div class="w-10 h-10 rounded-full bg-gradient-to-tr from-pink-500 to-purple-500 flex items-center justify-center text-white text-xl shadow-lg">✨</div>
                                <h3 class="text-xl font-bold text-white">AI Assistant</h3>
                            </div>
                            <p class="text-slate-400 text-sm mb-6 relative z-10 border-b border-slate-700 pb-4">Biarkan Gemini AI menganalisis data bisnis Anda dalam hitungan detik.</p>
                            
                            <div class="space-y-4 relative z-10 mt-6">
                                <a href="{{ route('ai.chat') }}" class="group relative block w-full bg-slate-800 hover:bg-slate-700 border border-slate-700 text-white font-semibold py-4 px-5 rounded-xl transition-all duration-300 overflow-hidden">
                                    <div class="absolute inset-0 bg-gradient-to-r from-blue-600/20 to-purple-600/20 opacity-0 group-hover:opacity-100 transition-opacity"></div>
                                    <div class="flex items-center justify-between relative z-10">
                                        <div class="flex items-center gap-3">
                                            <span class="text-2xl">💬</span>
                                            <span class="tracking-wide">Konsultasi dengan AI Asisten</span>
                                        </div>
                                        <span class="bg-slate-900 p-1.5 rounded-lg group-hover:translate-x-1 transition-transform">&rarr;</span>
                                    </div>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Quick Data Entry -->
                    <div class="dark-glass rounded-2xl p-6">
                        <h3 class="text-lg font-bold text-white mb-4">Aksi Cepat</h3>
                        <div class="grid grid-cols-2 gap-4">
                            <a href="{{ route('menus.create') }}" class="flex flex-col items-center justify-center p-5 rounded-xl bg-slate-800 hover:bg-slate-700 border border-slate-700 hover:border-blue-500/50 transition-all group">
                                <span class="text-3xl mb-3 group-hover:scale-110 transition-transform drop-shadow-md">🍔</span>
                                <span class="text-sm font-semibold text-slate-300 group-hover:text-white">Tambah Menu</span>
                            </a>
                            <a href="{{ route('sales.create') }}" class="flex flex-col items-center justify-center p-5 rounded-xl bg-slate-800 hover:bg-slate-700 border border-slate-700 hover:border-emerald-500/50 transition-all group">
                                <span class="text-3xl mb-3 group-hover:scale-110 transition-transform drop-shadow-md">🧾</span>
                                <span class="text-sm font-semibold text-slate-300 group-hover:text-white">Input Penjualan</span>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Recent Sales Table with Images (Right Column) -->
                <div class="lg:col-span-2">
                    <div class="dark-glass rounded-2xl p-6 h-full flex flex-col">
                        <div class="flex justify-between items-center mb-6">
                            <h3 class="text-xl font-bold text-white">Penjualan Terakhir</h3>
                            <a href="{{ route('sales.index') }}" class="text-sm text-blue-400 font-medium hover:text-blue-300 px-3 py-1 bg-blue-500/10 rounded-full">Lihat Semua &rarr;</a>
                        </div>
                        
                        @if($recentSales->isEmpty())
                            <div class="flex flex-col items-center justify-center flex-grow py-12 text-center">
                                <div class="w-20 h-20 bg-slate-800 rounded-full flex items-center justify-center text-4xl mb-4 shadow-inner">📭</div>
                                <p class="text-slate-300 font-medium text-lg">Belum ada data penjualan.</p>
                                <p class="text-sm text-slate-500 mt-2">Mulai catat penjualan harian Anda untuk dianalisis AI.</p>
                            </div>
                        @else
                            <div class="overflow-x-auto overflow-y-auto max-h-[300px] rounded-xl border border-slate-700">
                                <table class="min-w-full divide-y divide-slate-700">
                                    <thead class="bg-slate-800/80">
                                        <tr>
                                            <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-slate-400 uppercase tracking-wider">Menu Terjual</th>
                                            <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-slate-400 uppercase tracking-wider">Qty</th>
                                            <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-slate-400 uppercase tracking-wider">Total</th>
                                            <th scope="col" class="px-6 py-4 text-right text-xs font-bold text-slate-400 uppercase tracking-wider">Waktu</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-slate-700/50 bg-slate-800/30">
                                        @foreach($recentSales as $sale)
                                            <tr class="hover:bg-slate-700/50 transition-colors">
                                                <td class="px-6 py-4 whitespace-nowrap">
                                                    <div class="flex items-center">
                                                        <div class="flex-shrink-0 h-12 w-12 rounded-lg overflow-hidden border border-slate-600 shadow-md">
                                                            @if($sale->menuItem->image_url)
                                                                <img class="h-12 w-12 object-cover" src="{{ $sale->menuItem->image_url }}" alt="{{ $sale->menuItem->name }}">
                                                            @else
                                                                <div class="h-12 w-12 bg-slate-700 flex items-center justify-center text-slate-400 text-xl font-bold">
                                                                    {{ substr($sale->menuItem->name, 0, 1) }}
                                                                </div>
                                                            @endif
                                                        </div>
                                                        <div class="ml-4">
                                                            <div class="text-sm font-bold text-white">{{ $sale->menuItem->name }}</div>
                                                            <div class="text-xs text-slate-400">{{ $sale->menuItem->category->name ?? 'Menu' }}</div>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="px-6 py-4 whitespace-nowrap">
                                                    <span class="px-3 py-1 inline-flex text-xs leading-5 font-bold rounded-lg bg-slate-700 text-slate-300 border border-slate-600">
                                                        {{ $sale->quantity }} Porsi
                                                    </span>
                                                </td>
                                                <td class="px-6 py-4 whitespace-nowrap text-sm text-emerald-400 font-bold">
                                                    Rp {{ number_format($sale->total_price, 0, ',', '.') }}
                                                </td>
                                                <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-400 text-right">
                                                    {{ $sale->sold_at->format('d M Y') }}
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endif
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
