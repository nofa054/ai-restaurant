<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight flex items-center">
            <span class="mr-2">✨</span> {{ __('AI Insight: ' . $type) }}
        </h2>
    </x-slot>

    <div class="py-12 relative z-10">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="glass-panel overflow-hidden shadow-xl sm:rounded-2xl border-t-4 border-indigo-500 relative">
                
                <!-- Watermark background -->
                <div class="absolute top-0 right-0 opacity-10 pointer-events-none p-8 mix-blend-overlay">
                    <span class="text-9xl">🤖</span>
                </div>

                <div class="p-8 text-slate-100 relative z-10">
                    
                    <div class="mb-6 pb-6 border-b border-white/10">
                        <h3 class="text-2xl font-bold text-indigo-400 mb-2">Hasil Analisis AI</h3>
                        <p class="text-slate-400 text-sm">Berikut adalah insight dan rekomendasi dari Gemini AI berdasarkan data {{ strtolower($type) }} Anda.</p>
                    </div>

                    <!-- Render Markdown-like content safely -->
                    <div class="prose prose-invert prose-indigo max-w-none text-slate-300 leading-relaxed">
                        @php
                            // Sederhana: ubah baris baru menjadi <br>, bold markdown jadi HTML <strong>
                            $formattedInsight = nl2br(e($insight));
                            $formattedInsight = preg_replace('/\*\*(.*?)\*\*/', '<strong class="text-white">$1</strong>', $formattedInsight);
                            $formattedInsight = preg_replace('/^\- (.*)$/m', '<li class="ml-4 mb-1">$1</li>', $formattedInsight);
                        @endphp
                        
                        {!! $formattedInsight !!}
                    </div>

                    <div class="mt-10 pt-6 border-t border-white/10 flex justify-between items-center">
                        <span class="text-xs text-slate-500">Dihasilkan oleh Gemini AI pada {{ now()->format('d M Y H:i') }}</span>
                        <a href="{{ route('dashboard') }}" class="text-indigo-400 hover:text-indigo-300 font-semibold text-sm transition">
                            &larr; Kembali ke Dashboard
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
