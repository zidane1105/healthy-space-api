<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function index()
    {
        // Mengambil semua kategori beserta produk dan varian harganya (Eager Loading)
        $menus = Category::with(['products.variants'])->get();

        return response()->json([
            'success' => true,
            'message' => 'Daftar Menu Healthy Space',
            'data' => $menus
        ]);
    }
}