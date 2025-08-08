<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-blue-700 leading-tight text-center">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-blue-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white border border-blue-200 shadow-lg sm:rounded-lg p-8">
                <h3 class="text-lg font-semibold text-gray-700 mb-4">
                    {{ __("Selamat datang, Anda telah berhasil login!") }}
                </h3>

                <div class="mt-6 mb-10">
                    <a href="{{ route('laptops.index') }}"
                        class="inline-block px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg transition duration-300 shadow-md">
                        💻 Kelola Data Laptop
                    </a>
                </div>

                @if($laptops->count())
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mt-6">
                    @foreach($laptops as $laptop)
                    <div class="bg-white p-4 border border-blue-100 rounded-lg shadow hover:shadow-md transition">
                        <h3 class="text-lg font-bold text-blue-700 mb-2">{{ $laptop->nama }}</h3>
                        <p><strong>Merk:</strong> {{ $laptop->merk }}</p>
                        <p><strong>Harga:</strong> Rp {{ number_format($laptop->harga, 0, ',', '.') }}</p>
                        <p><strong>Prosesor:</strong> {{ $laptop->prosesor }}</p>
                        <p><strong>RAM:</strong> {{ $laptop->ram }} GB</p>
                        <p><strong>Penyimpanan:</strong> {{ $laptop->penyimpanan }} GB</p>

                        @if($laptop->gambar)
                        <img src="{{ asset('images/' . $laptop->gambar) }}" alt="Gambar Laptop" class="mt-3 rounded w-full h-48 object-cover">
                        @endif
                    </div>
                    @endforeach
                </div>
                @else
                <p class="text-gray-600">Belum ada data laptop yang tersedia.</p>
                @endif

            </div>
        </div>
    </div>
</x-app-layout>