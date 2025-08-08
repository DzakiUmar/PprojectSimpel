<?php

namespace App\Http\Controllers;

use App\Models\Laptop;
use Illuminate\Http\Request;

class LaptopController extends Controller
{
    public function index(Request $request)
    {
        $query = Laptop::query();

        if ($request->filled('search')) {
            $query->where('nama', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('merk')) {
            $query->where('merk', $request->merk);
        }

        if ($request->filled('min_price')) {
            $query->where('harga', '>=', $request->min_price);
        }

        if ($request->filled('max_price')) {
            $query->where('harga', '<=', $request->max_price);
        }

        if ($request->sort === 'latest') {
            $query->orderBy('created_at', 'desc');
        } elseif ($request->sort === 'oldest') {
            $query->orderBy('created_at', 'asc');
        }

        $laptops = $query->paginate(15);

        // Ambil semua merk unik untuk filter
        $merks = Laptop::select('merk')->distinct()->pluck('merk');

        return view('laptops.index', compact('laptops', 'merks'));
    }


    public function create()
    {
        return view('laptops.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'merk' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'harga' => 'required|numeric|min:0',
            'prosesor' => 'required|string|max:255',
            'ram' => 'required|integer|min:1',
            'penyimpanan' => 'required|integer|min:1',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->except('gambar');

        if ($request->hasFile('gambar')) {
            $imageName = time() . '.' . $request->gambar->extension();
            $request->gambar->move(public_path('images/laptops'), $imageName);
            $data['gambar'] = 'laptops/' . $imageName;
        }

        Laptop::create($data);

        return redirect()->route('laptops.index')
            ->with('success', 'Laptop berhasil ditambahkan');
    }

    public function show(Laptop $laptop)
    {
        return view('laptops.show', compact('laptop'));

        $laptops = Laptop::latest()->take(15)->get();

        return view('dashboard', compact('laptops'));
    }

    public function edit(Laptop $laptop)
    {
        return view('laptops.edit', compact('laptop'));
    }

    public function update(Request $request, Laptop $laptop)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'merk' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'harga' => 'required|numeric|min:0',
            'prosesor' => 'required|string|max:255',
            'ram' => 'required|integer|min:1',
            'penyimpanan' => 'required|integer|min:1',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->except('gambar');

        if ($request->hasFile('gambar')) {
            // Hapus gambar lama jika ada
            if ($laptop->gambar && file_exists(public_path('images/' . $laptop->gambar))) {
                unlink(public_path('images/' . $laptop->gambar));
            }

            $imageName = time() . '.' . $request->gambar->extension();
            $request->gambar->move(public_path('images/laptops'), $imageName);
            $data['gambar'] = 'laptops/' . $imageName;
        }

        $laptop->update($data);

        return redirect()->route('laptops.index')
            ->with('success', 'Laptop berhasil diperbarui');
    }

    public function destroy(Laptop $laptop)
    {
        // Hapus gambar jika ada
        if ($laptop->gambar && file_exists(public_path('images/' . $laptop->gambar))) {
            unlink(public_path('images/' . $laptop->gambar));
        }

        $laptop->delete();

        return redirect()->route('laptops.index')
            ->with('success', 'Laptop berhasil dihapus');
    }
}
