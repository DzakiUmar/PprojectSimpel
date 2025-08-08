<?php

namespace App\Http\Controllers;

use App\Models\Laptop;

class DashboardController extends Controller
{
    public function index()
    {
        // Ambil 15 laptop terbaru
        $laptops = Laptop::latest()->take(15)->get();

        return view('dashboard', compact('laptops'));
    }
}
