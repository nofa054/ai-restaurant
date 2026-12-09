<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Menu Restoran') }}
            </h2>
            <a href="{{ route('menus.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded text-sm transition">
                + Tambah Menu
            </a>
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
                    @if($menuItems->isEmpty())
                        <p class="text-center text-gray-500 py-8">Belum ada menu. Silakan tambah menu baru.</p>
                    @else
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                            @foreach($menuItems as $menu)
                                <div class="border rounded-xl overflow-hidden flex flex-col hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1 bg-white">
                                    
                                    <!-- Image Section -->
                                    <div class="h-48 w-full bg-gray-200 relative">
                                        @if($menu->image_url)
                                            <img src="{{ $menu->image_url }}" alt="{{ $menu->name }}" class="w-full h-full object-cover">
                                        @else
                                            <div class="w-full h-full flex flex-col items-center justify-center text-gray-400 bg-gray-100">
                                                <span class="text-4xl mb-2">🍽️</span>
                                                <span class="text-xs font-semibold">No Image</span>
                                            </div>
                                        @endif
                                        
                                        <!-- Badges overlay -->
                                        <div class="absolute top-3 left-3 flex gap-2">
                                            <span class="text-xs font-bold px-2.5 py-1 bg-white/90 backdrop-blur-sm text-gray-800 rounded-md shadow-sm">
                                                {{ $menu->category->name }}
                                            </span>
                                        </div>
                                        <div class="absolute top-3 right-3">
                                            <span class="text-xs font-bold px-2.5 py-1 rounded-md shadow-sm backdrop-blur-sm {{ $menu->is_available ? 'bg-green-500/90 text-white' : 'bg-red-500/90 text-white' }}">
                                                {{ $menu->is_available ? 'Tersedia' : 'Habis' }}
                                            </span>
                                        </div>
                                    </div>

                                    <div class="p-5 flex-grow">
                                        <div class="flex justify-between items-start mb-2">
                                            <h3 class="text-xl font-bold text-gray-900">{{ $menu->name }}</h3>
                                            <span class="font-bold text-blue-600 bg-blue-50 px-2 py-1 rounded-md ml-2 whitespace-nowrap">{{ $menu->formatted_price }}</span>
                                        </div>
                                        <p class="text-sm text-gray-600 mb-4 line-clamp-3 leading-relaxed">
                                            {{ $menu->description ?: 'Belum ada deskripsi. Gunakan AI untuk membuat deskripsi menarik!' }}
                                        </p>
                                        @if($menu->ingredients)
                                            <div class="mt-auto">
                                                <p class="text-xs text-gray-500"><span class="font-bold text-gray-700">Bahan:</span> {{ Str::limit($menu->ingredients, 60) }}</p>
                                            </div>
                                        @endif
                                    </div>
                                    
                                    <div class="bg-gray-50 px-5 py-3 border-t flex justify-between items-center">
                                        <span class="text-xs text-gray-400">ID: #{{ $menu->id }}</span>
                                        <div class="flex space-x-3">
                                            <a href="{{ route('menus.edit', $menu) }}" class="text-sm text-blue-600 hover:text-blue-800 font-semibold bg-blue-100 hover:bg-blue-200 px-3 py-1.5 rounded transition">Edit</a>
                                            <form action="{{ route('menus.destroy', $menu) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus menu ini?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-sm text-red-600 hover:text-red-800 font-semibold bg-red-100 hover:bg-red-200 px-3 py-1.5 rounded transition">Hapus</button>
                                            </form>
                                        </div>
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
