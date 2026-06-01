<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage; // Masukkan ini untuk menghapus foto lama

class AdminMenuController extends Controller
{
    // 1. Tambah Menu Baru beserta Foto
    public function store(Request $request) 
    {
        $request->validate([
            'name' => 'required|string',
            'category_id' => 'required|integer',
            'base_price' => 'required|numeric',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048'
        ]);

        $product = new Product(); 
        $product->name = $request->name;
        $product->category_id = $request->category_id;
        $product->base_price = $request->base_price;

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('menu_images', 'public');
            $product->image = $path; 
        }

        $product->save();

        return response()->json(['success' => true, 'message' => 'Menu berhasil ditambah!']);
    }
// 2. Update Menu (Ubah Nama / Harga / Kategori / Perbarui atau Hapus Foto)
    public function update(Request $request, $id)
    {
        $product = Product::find($id);

        if (!$product) {
            return response()->json(['success' => false, 'message' => 'Menu tidak ditemukan'], 404);
        }

        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'base_price' => 'required|numeric',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048'
        ]);

        $updateData = [
            'category_id' => $request->category_id,
            'name' => $request->name,
            'base_price' => $request->base_price,
        ];

        // LOGIKA BARU: Cek jika frontend meminta untuk menghapus foto saja
        if ($request->delete_image == 'true' || $request->delete_image == true) {
            if ($product->image && Storage::disk('public')->exists($product->image)) {
                Storage::disk('public')->delete($product->image);
            }
            $updateData['image'] = null; // Set kolom di database jadi kosong kembali
        } 
        // Logika ganti foto baru (seperti biasa)
        else if ($request->hasFile('image')) {
            if ($product->image && Storage::disk('public')->exists($product->image)) {
                Storage::disk('public')->delete($product->image);
            }
            $path = $request->file('image')->store('menu_images', 'public');
            $updateData['image'] = $path;
        }

        $product->update($updateData);

        return response()->json([
            'success' => true,
            'message' => 'Menu berhasil diperbarui!',
            'data' => $product
        ]);
    }
    // 3. Hapus Menu
    public function destroy($id)
    {
        $product = Product::find($id);

        if (!$product) {
            return response()->json(['success' => false, 'message' => 'Menu tidak ditemukan'], 404);
        }

        // Hapus file fisik fotonya di storage sebelum menghapus datanya dari database
        if ($product->image && Storage::disk('public')->exists($product->image)) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        return response()->json([
            'success' => true,
            'message' => 'Menu berhasil dihapus dari sistem!'
        ]);
    }
}