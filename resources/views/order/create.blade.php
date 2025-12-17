@extends('layouts.app')

@section('content')
<section class="min-h-screen bg-gradient-to-br from-indigo-600 via-purple-600 to-pink-500 flex items-center justify-center py-20 px-4">
    <!-- Container Utama -->
    <div class="container mx-auto px-4">
        <!-- Kotak Card -->
        <div class="mx-auto max-w-lg bg-white/90 backdrop-blur-lg rounded-3xl shadow-2xl p-8 transform hover:scale-[1.02] transition-all duration-300">
            <!-- Header -->
            <div class="text-center mb-8">
                <h2 class="text-3xl font-extrabold text-indigo-600">Form Pemesanan</h2>
                <p class="text-gray-600">Isi data berikut untuk memesan layanan cuci sepatu</p>
            </div>

            <!-- Pesan sukses -->
            @if(session('success'))
                <div class="mb-4 p-4 bg-green-100 text-green-700 rounded-lg shadow">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Form -->
            <form action="{{ route('order.store') }}" method="POST" class="space-y-5">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
                    <input type="text" name="nama_lengkap"
                           class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-400 outline-none transition"
                           placeholder="Contoh: Budi Santoso" required>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nomor WhatsApp</label>
                    <input type="text" name="nomor_whatsapp"
                           class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-400 outline-none transition"
                           placeholder="08XXXXXXXXXX" required>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Jenis Sepatu</label>
                    <input type="text" name="jenis_sepatu"
                           class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-400 outline-none transition"
                           placeholder="Sneakers, Kulit, Suede..." required>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Paket Layanan</label>
                    <select name="paket_layanan"
                            class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-400 outline-none transition" required>
                        <option value="fast cleaning">Fast Cleaning</option>
                        <option value="deep cleaning">Deep Clean</option>
                        <option value="white shoes">White Shoes</option>
                        <option value="soede treatment">Soede Treatment</option>
                        <option value="unyellowing">Unyellowing</option>

                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Catatan Tambahan</label>
                    <textarea name="catatan_tambahan" rows="3"
                              class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-400 outline-none transition"
                              placeholder="Contoh: Minta dijemput di rumah"></textarea>
                </div>

                <button type="submit"
                        class="w-full bg-gradient-to-r from-indigo-500 to-purple-600 text-white font-semibold py-3 rounded-xl shadow-lg hover:shadow-xl hover:scale-[1.02] transition-transform">
                    Kirim Pesanan
                </button>
            </form>  
        </div>
    </div>
</section>
@endsection
