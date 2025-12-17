<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;

class OrderController extends Controller
{
    public function create()
    {
        return view('order.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'nomor_whatsapp' => 'required|string|max:20',
            'jenis_sepatu' => 'required|string|max:255',
            'paket_layanan' => 'required|in:fast cleaning', 'deep cleaning', 'white shoes', 'suede treatment', 'unyellowing',
            'catatan_tambahan' => 'nullable|string',
        ]);
    
        Order::create($validated);
    
        return redirect()->route('order.create')->with('success', 'Pesanan berhasil dikirim!');
    }
}
