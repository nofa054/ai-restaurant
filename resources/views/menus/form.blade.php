<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ isset($menu) ? __('Edit Menu') : __('Tambah Menu') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    @if($categories->isEmpty())
                        <div class="bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded relative mb-4">
                            Anda belum memiliki kategori menu. <a href="{{ route('categories.create') }}" class="font-bold underline">Buat kategori dulu di sini.</a>
                        </div>
                    @endif

                    <form action="{{ isset($menu) ? route('menus.update', $menu) : route('menus.store') }}" method="POST">
                        @csrf
                        @if(isset($menu))
                            @method('PUT')
                        @endif

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            
                            <!-- Kolom Kiri -->
                            <div>
                                <div class="mb-4">
                                    <label for="name" class="block text-sm font-medium text-gray-700">Nama Menu *</label>
                                    <input type="text" name="name" id="name" value="{{ old('name', $menu->name ?? '') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
                                    @error('name') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                                </div>

                                <div class="mb-4">
                                    <label for="category_id" class="block text-sm font-medium text-gray-700">Kategori *</label>
                                    <select name="category_id" id="category_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
                                        <option value="">-- Pilih Kategori --</option>
                                        @foreach($categories as $category)
                                            <option value="{{ $category->id }}" {{ old('category_id', $menu->category_id ?? '') == $category->id ? 'selected' : '' }}>
                                                {{ $category->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('category_id') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                                </div>

                                <div class="mb-4">
                                    <label for="price" class="block text-sm font-medium text-gray-700">Harga (Rp) *</label>
                                    <input type="number" name="price" id="price" value="{{ old('price', $menu->price ?? '') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required min="0">
                                    @error('price') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                                </div>

                                <div class="mb-4">
                                    <label class="flex items-center">
                                        <input type="hidden" name="is_available" value="0">
                                        <input type="checkbox" name="is_available" value="1" class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50" {{ old('is_available', $menu->is_available ?? true) ? 'checked' : '' }}>
                                        <span class="ml-2 text-sm text-gray-700">Menu Tersedia (bisa dipesan)</span>
                                    </label>
                                </div>
                            </div>

                            <!-- Kolom Kanan -->
                            <div class="bg-gray-50 p-4 rounded-lg border">
                                <h3 class="text-sm font-bold text-gray-700 mb-2 flex items-center">
                                    <span class="mr-2">✨</span> AI Content Generator
                                </h3>
                                <p class="text-xs text-gray-500 mb-4">Isi nama menu dan bahan utama, lalu biarkan AI membuat deskripsi menarik untuk menu ini!</p>

                                <div class="mb-4">
                                    <label for="ingredients" class="block text-sm font-medium text-gray-700">Bahan Utama (Opsional)</label>
                                    <input type="text" name="ingredients" id="ingredients" value="{{ old('ingredients', $menu->ingredients ?? '') }}" placeholder="Contoh: Daging sapi, jamur, saus lada hitam" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                    @error('ingredients') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                                </div>

                                <div class="mb-2">
                                    <label for="description" class="block text-sm font-medium text-gray-700 flex justify-between">
                                        <span>Deskripsi Menu</span>
                                        <button type="button" id="btn-generate" class="text-xs bg-indigo-100 text-indigo-700 hover:bg-indigo-200 px-2 py-1 rounded font-bold transition">
                                            🤖 Generate dengan AI
                                        </button>
                                    </label>
                                    <textarea name="description" id="description" rows="4" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">{{ old('description', $menu->description ?? '') }}</textarea>
                                    @error('description') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                                </div>
                                <div id="ai-loading" class="hidden text-xs text-indigo-600 font-bold animate-pulse">
                                    🤖 AI sedang berpikir...
                                </div>
                            </div>
                        </div>

                        <div class="mt-8 flex items-center justify-end gap-4 border-t pt-4">
                            <a href="{{ route('menus.index') }}" class="text-gray-600 hover:text-gray-900">Batal</a>
                            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded transition" {{ $categories->isEmpty() ? 'disabled' : '' }}>
                                Simpan Menu
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>

    <!-- Script AJAX untuk Gemini -->
    <script>
        document.getElementById('btn-generate').addEventListener('click', async function() {
            const name = document.getElementById('name').value;
            const ingredients = document.getElementById('ingredients').value;
            const descField = document.getElementById('description');
            const loading = document.getElementById('ai-loading');

            if (!name) {
                alert('Tolong isi "Nama Menu" terlebih dahulu!');
                return;
            }

            loading.classList.remove('hidden');
            this.disabled = true;

            try {
                const response = await fetch('{{ route('ai.menu-desc') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ name: name, ingredients: ingredients })
                });

                const data = await response.json();
                
                if (response.ok) {
                    descField.value = data.description;
                    // Animasi sukses
                    descField.classList.add('bg-green-50');
                    setTimeout(() => descField.classList.remove('bg-green-50'), 1500);
                } else {
                    alert('Gagal generate deskripsi: ' + (data.message || 'Error server'));
                }
            } catch (error) {
                alert('Terjadi kesalahan koneksi.');
                console.error(error);
            } finally {
                loading.classList.add('hidden');
                this.disabled = false;
            }
        });
    </script>
</x-app-layout>
