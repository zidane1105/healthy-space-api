<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    // KODE BARU: Untuk mengambil semua riwayat transaksi
    public function index()
    {
        // Mengambil order terbaru beserta item di dalamnya (Eager Loading)
        $orders = Order::with('items')->latest()->get();

        return response()->json([
            'success' => true,
            'message' => 'Riwayat Transaksi Healthy Space',
            'data' => $orders
        ]);
    }

    public function store(Request $request)
    {
        // ... (kode fungsi store yang kemarin biarkan tetap seperti ini)
        $request->validate([
            'total_price' => 'required|integer',
            'items' => 'required|array',
            'items.*.name' => 'required|string',
            'items.*.price' => 'required|integer',
            'items.*.quantity' => 'required|integer',
        ]);

        \DB::beginTransaction();
        try {
            $order = Order::create([
                'total_price' => $request->total_price,
                'status' => 'completed'
            ]);

            foreach ($request->items as $item) {
                \App\Models\OrderItem::create([
                    'order_id' => $order->id,
                    'product_name' => $item['name'],
                    'price' => $item['price'],
                    'quantity' => $item['quantity'],
                ]);
            }

            \DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Transaksi berhasil disimpan!',
                'order_id' => $order->id
            ]);

        } catch (\Exception $e) {
            \DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Gagal menyimpan transaksi: ' . $e->getMessage()
            ], 500);
        }
    }

    public function refund($id)
{
    // 1. Cari data transaksi berdasarkan ID
    $order = Order::find($id);

    // 2. Jika transaksi tidak ditemukan, kembalikan error 404
    if (!$order) {
        return response()->json([
            'success' => false,
            'message' => 'Transaksi tidak ditemukan'
        ], 404);
    }

    // 3. Ubah status transaksi dari 'completed' menjadi 'refunded'
    $order->status = 'refunded';
    $order->save();

    // 4. Kembalikan response sukses JSON ke frontend
    return response()->json([
        'success' => true,
        'message' => 'Transaksi berhasil di-refund! Omzet otomatis diperbarui.'
    ]);
}
}