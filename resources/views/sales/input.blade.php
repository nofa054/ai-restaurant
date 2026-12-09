<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Input Penjualan Harian') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    @if($menuItems->isEmpty())
                        <div class="bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded relative mb-4">
                            Tidak ada menu yang tersedia. <a href="{{ route('menus.create') }}" class="font-bold underline">Tambah menu dulu.</a>
                        </div>
                    @endif

                    <form action="{{ route('sales.store') }}" method="POST">
                        @csrf

                        <div class="mb-4">
                            <label for="sold_at" class="block text-sm font-medium text-gray-700">Tanggal Penjualan *</label>
                            <input type="date" name="sold_at" id="sold_at" value="{{ old('sold_at', date('Y-m-d')) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required max="{{ date('Y-m-d') }}">
                            @error('sold_at') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>

                        <div class="mb-4">
                            <label for="menu_item_id" class="block text-sm font-medium text-gray-700">Menu *</label>
                            <select name="menu_item_id" id="menu_item_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
                                <option value="">-- Pilih Menu Terjual --</option>
                                @foreach($menuItems as $menu)
                                    <option value="{{ $menu->id }}" data-price="{{ $menu->price }}" {{ old('menu_item_id') == $menu->id ? 'selected' : '' }}>
                                        {{ $menu->name }} ({{ $menu->formatted_price }})
                                    </option>
                                @endforeach
                            </select>
                            @error('menu_item_id') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>

                        <div class="mb-6">
                            <label for="quantity" class="block text-sm font-medium text-gray-700">Jumlah Porsi Terjual *</label>
                            <input type="number" name="quantity" id="quantity" value="{{ old('quantity', 1) }}" min="1" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
                            @error('quantity') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>

                        <!-- Preview Total Harga -->
                        <div class="bg-gray-50 p-4 rounded-md border mb-6 flex justify-between items-center">
                            <span class="text-gray-600 font-medium">Estimasi Total Pemasukan:</span>
                            <span id="total-preview" class="text-2xl font-bold text-green-600">Rp 0</span>
                        </div>

                        <div class="flex items-center justify-end gap-4">
                            <a href="{{ route('sales.index') }}" class="text-gray-600 hover:text-gray-900">Batal</a>
                            <button type="submit" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-6 rounded transition" {{ $menuItems->isEmpty() ? 'disabled' : '' }}>
                                Simpan Penjualan
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>

    <!-- Script hitung total live -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const menuSelect = document.getElementById('menu_item_id');
            const qtyInput = document.getElementById('quantity');
            const totalPreview = document.getElementById('total-preview');

            function updateTotal() {
                const selectedOption = menuSelect.options[menuSelect.selectedIndex];
                if (selectedOption && selectedOption.value) {
                    const price = parseInt(selectedOption.getAttribute('data-price'));
                    const qty = parseInt(qtyInput.value) || 0;
                    const total = price * qty;
                    totalPreview.textContent = 'Rp ' + total.toLocaleString('id-ID');
                } else {
                    totalPreview.textContent = 'Rp 0';
                }
            }

            menuSelect.addEventListener('change', updateTotal);
            qtyInput.addEventListener('input', updateTotal);
            
            // Hitung saat load pertama kali jika ada old data
            updateTotal();
        });
    </script>
</x-app-layout>
