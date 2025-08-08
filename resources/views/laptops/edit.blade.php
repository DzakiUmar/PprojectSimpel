<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-blue-800 leading-tight">
            Edit Data Laptop
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 rounded shadow">
                <form action="{{ route('laptops.update', $laptop->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label class="block text-blue-700">Nama</label>
                        <input type="text" name="nama" value="{{ old('nama', $laptop->nama) }}" class="w-full p-2 border rounded" required>
                    </div>

                    <div class="mb-4">
                        <label class="block text-blue-700">Merk</label>
                        <input type="text" name="merk" value="{{ old('merk', $laptop->merk) }}" class="w-full p-2 border rounded" required>
                    </div>

                    <div class="mb-4">
                        <label class="block text-blue-700">Deskripsi</label>
                        <textarea name="deskripsi" class="w-full p-2 border rounded" required>{{ old('deskripsi', $laptop->deskripsi) }}</textarea>
                    </div>

                    <div class="mb-4">
                        <label class="block text-blue-700">Harga</label>
                        <input type="number" name="harga" value="{{ old('harga', $laptop->harga) }}" class="w-full p-2 border rounded" required>
                    </div>

                    <div class="mb-4">
                        <label class="block text-blue-700">Prosesor</label>
                        <input type="text" name="prosesor" value="{{ old('prosesor', $laptop->prosesor) }}" class="w-full p-2 border rounded" required>
                    </div>

                    <div class="mb-4">
                        <label class="block text-blue-700">RAM (GB)</label>
                        <input type="number" name="ram" value="{{ old('ram', $laptop->ram) }}" class="w-full p-2 border rounded" required>
                    </div>

                    <div class="mb-4">
                        <label class="block text-blue-700">Penyimpanan (GB)</label>
                        <input type="number" name="penyimpanan" value="{{ old('penyimpanan', $laptop->penyimpanan) }}" class="w-full p-2 border rounded" required>
                    </div>

                    <div class="mb-4">
                        <label class="block text-blue-700">Gambar</label>
                        <input type="file" name="gambar" class="w-full p-2 border rounded">
                        @if($laptop->gambar)
                        <img src="{{ asset('images/' . $laptop->gambar) }}" alt="Gambar" class="mt-2 w-32">
                        @endif
                    </div>

                    <div class="flex justify-end">
                        <a href="{{ route('laptops.index') }}" class="px-4 py-2 bg-gray-400 text-white rounded mr-2">Batal</a>
                        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>