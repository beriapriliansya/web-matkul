<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class BroadcastController extends Controller
{
    public function index()
    {
        // Hitung pelanggan unik yang punya nomor HP
        $customerCount = Order::whereNotNull('customer_phone')
                              ->distinct('customer_phone')
                              ->count('customer_phone');

        return view('admin.broadcast.index', compact('customerCount'));
    }

    public function send(Request $request)
    {
        // 1. Validasi Input (Tambah validasi gambar)
        $request->validate([
            'message' => 'required|string',
            'image'   => 'nullable|image|mimes:jpeg,png,jpg|max:2048', // Opsional, Max 2MB
        ]);

        // 2. Ambil nomor HP unik dari database
        $phones = Order::whereNotNull('customer_phone')
                       ->distinct()
                       ->pluck('customer_phone')
                       ->toArray();

        if (empty($phones)) {
            return back()->with('error', 'Belum ada data nomor pelanggan.');
        }

        // Format nomor untuk Fonnte (dipisah koma)
        $target = implode(',', $phones);

        // 3. Siapkan Parameter Data untuk API Fonnte
        $apiParams = [
            'target'      => $target,
            'message'     => $request->message,
            'countryCode' => '62', // Ubah 08 jadi 62 otomatis
        ];

        // 4. Logic Upload Gambar (Jika ada)
        if ($request->hasFile('image')) {
            // Simpan file ke folder storage/app/public/broadcasts
            $path = $request->file('image')->store('broadcasts', 'public');

            // Generate Link Gambar (http://domain.com/storage/...)
            $imageUrl = asset('storage/' . $path);

            // Masukkan link gambar ke parameter API
            // PENTING: Fonnte butuh link yang bisa diakses internet.
            // Jika masih localhost (127.0.0.1), gambar mungkin tidak terkirim via WA, tapi pesan tetap masuk.
            $apiParams['url'] = $imageUrl;
        }

        // 5. Kirim Request ke API FONNTE
        try {
            $response = Http::withHeaders([
                'Authorization' => 'DhnNki8WTzbkxKtFECdS', // Token Kamu
            ])->post('https://api.fonnte.com/send', $apiParams);

            // Cek status response
            $result = json_decode($response->body());

            // Fonnte kadang balikin true/false di 'status', kadang di 'detail'
            if ($response->successful()) {
                return back()->with('success', 'Broadcast promo sedang diproses server WA!');
            } else {
                return back()->with('error', 'Gagal kirim WA. Response: ' . $response->body());
            }

        } catch (\Exception $e) {
            return back()->with('error', 'Error Koneksi: ' . $e->getMessage());
        }
    }
}
