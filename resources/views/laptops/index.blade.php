<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Katalog Laptop') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <!-- Search and Filter Section -->
                <div class="mb-6" x-data="{ openFilters: false }">
                    <form action="{{ route('laptops.index') }}" method="GET" class="space-y-4">
                        <div class="flex flex-col md:flex-row gap-4">
                            <div class="flex-1">
                                <input type="text" name="search" placeholder="Cari laptop..."
                                    value="{{ request('search') }}"
                                    class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                            <button type="submit" class="px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition">
                                Cari
                            </button>
                            <button @click="openFilters = !openFilters" type="button"
                                class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition">
                                Filter
                            </button>
                        </div>

                        <!-- Filter Panel -->
                        <div x-show="openFilters" x-transition class="bg-gray-50 p-4 rounded-lg space-y-4">
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Merk</label>
                                    <select name="merk" class="w-full border rounded-lg px-3 py-2">
                                        <option value="">Semua Merk</option>
                                        @foreach($merks as $merk)
                                        <option value="{{ $merk }}" {{ request('merk') == $merk ? 'selected' : '' }}>{{ $merk }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Harga Minimal</label>
                                    <input type="number" name="min_price" placeholder="Min harga"
                                        value="{{ request('min_price') }}"
                                        class="w-full border rounded-lg px-3 py-2">
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Harga Maksimal</label>
                                    <input type="number" name="max_price" placeholder="Max harga"
                                        value="{{ request('max_price') }}"
                                        class="w-full border rounded-lg px-3 py-2">
                                </div>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Urutkan</label>
                                <div class="flex space-x-4">
                                    <label class="inline-flex items-center">
                                        <input type="radio" name="sort" value="latest"
                                            {{ request('sort', 'latest') == 'latest' ? 'checked' : '' }} class="mr-2">
                                        Terbaru
                                    </label>
                                    <label class="inline-flex items-center">
                                        <input type="radio" name="sort" value="price_asc"
                                            {{ request('sort') == 'price_asc' ? 'checked' : '' }} class="mr-2">
                                        Harga Terendah
                                    </label>
                                    <label class="inline-flex items-center">
                                        <input type="radio" name="sort" value="price_desc"
                                            {{ request('sort') == 'price_desc' ? 'checked' : '' }} class="mr-2">
                                        Harga Tertinggi
                                    </label>
                                </div>
                            </div>

                            <div class="flex justify-end space-x-2">
                                <button type="submit" class="px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition">
                                    Terapkan Filter
                                </button>
                                <a href="{{ route('laptops.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition">
                                    Reset
                                </a>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- Add New Laptop Button (Admin Only) -->
                @if(auth()->user() && auth()->user()->role === 'admin')
                <div class="mb-6">
                    <a href="{{ route('laptops.create') }}"
                        class="inline-flex items-center px-4 py-2 bg-green-500 text-white rounded-lg hover:bg-green-600 transition">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd" />
                        </svg>
                        Tambah Laptop Baru
                    </a>
                </div>
                @endif

                <!-- Laptops Grid -->
                @if($laptops->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($laptops as $laptop)
                    <div class="bg-white rounded-lg shadow-md overflow-hidden border border-gray-200 hover:shadow-lg transition">
                        @if($laptop->gambar)
                        <div class="h-48 overflow-hidden">
                            <img src="{{ asset('images/'.$laptop->gambar) }}" alt="{{ $laptop->nama }}"
                                class="w-full h-full object-cover">
                        </div>
                        @else
                        <div class="h-48 bg-gray-200 flex items-center justify-center">
                            <span class="text-gray-500">No Image</span>
                        </div>
                        @endif

                        <div class="p-4">
                            <div class="flex justify-between items-start">
                                <h3 class="text-lg font-semibold text-gray-800">{{ $laptop->nama }}</h3>
                                <span class="bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded">{{ $laptop->merk }}</span>
                            </div>

                            <div class="mt-2">
                                <span class="text-xl font-bold text-gray-900">Rp {{ number_format($laptop->harga, 0, ',', '.') }}</span>
                            </div>

                            <div class="mt-3 text-sm text-gray-600 space-y-1">
                                <div class="flex items-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                    </svg>
                                    {{ $laptop->prosesor }}
                                </div>
                                <div class="flex items-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                                    </svg>
                                    RAM: {{ $laptop->ram }}GB
                                </div>
                                <div class="flex items-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4" />
                                    </svg>
                                    Penyimpanan: {{ $laptop->penyimpanan }}GB
                                </div>
                            </div>

                            <div class="mt-4 flex justify-between">
                                <a href="{{ route('laptops.show', $laptop->id) }}"
                                    class="text-blue-500 hover:text-blue-700 text-sm font-medium">
                                    Lihat Detail →
                                </a>

                                @if(auth()->user() && auth()->user()->role === 'admin')
                                <div class="flex space-x-2">
                                    <a href="{{ route('laptops.edit', $laptop->id) }}"
                                        class="text-yellow-500 hover:text-yellow-700">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                            <path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z" />
                                        </svg>
                                    </a>
                                    <form action="{{ route('laptops.destroy', $laptop->id) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" onclick="return confirm('Apakah Anda yakin ingin menghapus laptop ini?')"
                                            class="text-red-500 hover:text-red-700">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                                <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd" />
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>

                <!-- Pagination -->
                <div class="mt-6">
                    {{ $laptops->appends(request()->query())->links() }}
                </div>
                @else
                <div class="text-center py-12">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 mx-auto text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <h3 class="mt-2 text-lg font-medium text-gray-900">Tidak ada laptop yang ditemukan</h3>
                    <p class="mt-1 text-sm text-gray-500">Coba ubah kriteria pencarian atau filter Anda.</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>