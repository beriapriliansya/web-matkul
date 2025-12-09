<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order; // Pastikan ini ORDER, bukan Product
use Illuminate\Http\Request;

// PERHATIKAN: Nama Class adalah 'AdminOrderController'
class AdminOrderController extends Controller
{
    // MENAMPILKAN DETAIL PESANAN
    public function show($id)
    {
        // Ambil data order beserta item produk & user
        $order = Order::with(['items.product', 'user'])->findOrFail($id);

        return view('admin.orders.show', compact('order'));
    }

    // UPDATE STATUS PESANAN
    public function update(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,paid,completed,cancelled,failed'
        ]);

        $order = Order::findOrFail($id);
        $order->update(['status' => $request->status]);

        return redirect()->back()->with('success', 'Status pesanan berhasil diperbarui!');
    }
}
