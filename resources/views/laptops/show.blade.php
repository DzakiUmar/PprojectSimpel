<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $laptop->nama }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <p><strong>Merk:</strong> {{ $laptop->merk }}</p>
                <p><strong>Deskripsi:</strong> {{ $laptop->deskripsi }}</p>
                <p><strong>Harga:</strong> Rp {{ number_format($laptop->harga, 0, ',', '.') }}</p>
                <p><strong>Prosesor:</strong> {{ $laptop->prosesor }}</p>
                <p><strong>RAM:</strong> {{ $laptop->ram }} GB</p>
                <p><strong>Penyimpanan:</strong> {{ $laptop->penyimpanan }} GB</p>
                @if($laptop->gambar)
                <p><img src="{{ asset('images/' . $laptop->gambar) }}" width="300"></p>
                @endif
                <br>
                <a href="{{ route('laptops.index') }}" class="btn btn-primary">Kembali</a>
            </div>
        </div>
    </div>
</x-app-layout>