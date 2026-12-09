<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Review Pelanggan') }}
            </h2>
            <div class="flex space-x-2">
                <a href="{{ route('ai.chat') }}" class="bg-gradient-to-r from-pink-500 to-rose-500 hover:from-pink-600 hover:to-rose-600 text-white font-bold py-2 px-4 rounded text-sm transition shadow flex items-center">
                    <span class="mr-2">✨</span> Tanya AI Konsultan
                </a>
                <a href="{{ route('reviews.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded text-sm transition">
                    + Input Review
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    @if($reviews->isEmpty())
                        <div class="text-center py-12">
                            <p class="text-gray-500 mb-4">Belum ada review pelanggan yang dicatat.</p>
                            <a href="{{ route('reviews.create') }}" class="text-blue-600 font-bold hover:underline">Mulai catat review pelanggan</a>
                        </div>
                    @else
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                            @foreach($reviews as $review)
                                <div class="border rounded-lg p-5 flex flex-col hover:shadow-md transition">
                                    <div class="flex justify-between items-start mb-3">
                                        <div>
                                            <h3 class="font-bold text-gray-900">{{ $review->customer_name }}</h3>
                                            <p class="text-xs text-gray-500">{{ $review->created_at->format('d M Y') }}</p>
                                        </div>
                                        <div class="flex text-yellow-400 text-sm">
                                            @for($i=1; $i<=5; $i++)
                                                @if($i <= $review->rating)
                                                    ★
                                                @else
                                                    <span class="text-gray-300">★</span>
                                                @endif
                                            @endfor
                                        </div>
                                    </div>
                                    <p class="text-gray-700 italic flex-grow text-sm">"{{ $review->review_text }}"</p>
                                    
                                    <div class="mt-4 pt-3 border-t flex justify-end">
                                        <form action="{{ route('reviews.destroy', $review) }}" method="POST" onsubmit="return confirm('Hapus review ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-500 hover:text-red-700 text-xs font-semibold">Hapus</button>
                                        </form>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
