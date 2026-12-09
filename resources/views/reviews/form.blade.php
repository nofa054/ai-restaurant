<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Input Review Pelanggan') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    <form action="{{ route('reviews.store') }}" method="POST">
                        @csrf

                        <div class="mb-4">
                            <label for="customer_name" class="block text-sm font-medium text-gray-700">Nama Pelanggan *</label>
                            <input type="text" name="customer_name" id="customer_name" value="{{ old('customer_name') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
                            @error('customer_name') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>

                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Rating *</label>
                            <div class="flex space-x-4">
                                @for($i=5; $i>=1; $i--)
                                    <label class="flex flex-col items-center cursor-pointer">
                                        <input type="radio" name="rating" value="{{ $i }}" class="peer sr-only" {{ old('rating', 5) == $i ? 'checked' : '' }} required>
                                        <span class="text-2xl text-gray-300 peer-checked:text-yellow-400 hover:text-yellow-300 transition">★</span>
                                        <span class="text-xs text-gray-500 mt-1">{{ $i }}</span>
                                    </label>
                                @endfor
                            </div>
                            @error('rating') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>

                        <div class="mb-6">
                            <label for="review_text" class="block text-sm font-medium text-gray-700">Komentar/Review *</label>
                            <textarea name="review_text" id="review_text" rows="4" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required placeholder="Tuliskan pengalaman atau komentar pelanggan di sini...">{{ old('review_text') }}</textarea>
                            @error('review_text') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>

                        <div class="flex items-center justify-end gap-4">
                            <a href="{{ route('reviews.index') }}" class="text-gray-600 hover:text-gray-900">Batal</a>
                            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded transition">
                                Simpan Review
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
