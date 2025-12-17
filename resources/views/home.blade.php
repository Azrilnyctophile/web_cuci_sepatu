@extends('layouts.app')

@section('content')
    <!-- HERO -->
    <section id="home"
        class="relative bg-gradient-to-br from-indigo-600 via-purple-600 to-pink-500 text-white overflow-hidden">
        <div class="absolute inset-0 opacity-20 bg-cover bg-center"
            style="background-image: url('{{ asset('images/gambar1.jpg') }}');">
        </div>

        <div class="relative max-w-7xl mx-auto flex flex-col md:flex-row items-center px-6 py-28">
            <div class="md:w-1/2" data-aos="fade-right">
                <h1 class="text-5xl md:text-6xl font-bold leading-tight mb-6">
                    Jasa Cuci Sepatu Modern & Profesional
                </h1>
                <p class="text-lg text-gray-200 mb-8">
                    Sepatu kesayanganmu akan bersih seperti baru dengan perawatan ahli dan teknologi terkini.
                </p>
                <a href="/pesan"
                    class="px-8 py-4 bg-white text-indigo-700 font-semibold rounded-full shadow-lg hover:scale-105 transition transform">
                    Pesan Sekarang
                </a>
            </div>
            <div class="md:w-1/2 mt-10 md:mt-0" data-aos="fade-left">
                <img src="{{ asset('images/gambar1.jpg') }}" alt="Sepatu"
                    class="rounded-xl shadow-2xl hover:scale-105 transition transform">
            </div>
        </div>
    </section>

    <!-- LAYANAN -->
    <section id="layanan" class="py-20 max-w-7xl mx-auto px-6 grid md:grid-cols-3 gap-10">
        <div data-aos="zoom-in"
            class="bg-white/80 backdrop-blur rounded-xl p-8 shadow-lg hover:shadow-2xl transform hover:-translate-y-2 transition">
            <h3 class="text-2xl font-semibold mb-4">FAST CLEANING</h3>
            <p class="text-gray-600 mb-4">Membersihkan sepatu sehari-hari agar tampak segar kembali.</p>
            <a href="/pesan" class="text-indigo-600 font-semibold hover:underline">Pesan →</a>
        </div>
        <div data-aos="zoom-in"
            class="bg-white/80 backdrop-blur rounded-xl p-8 shadow-lg hover:shadow-2xl transform hover:-translate-y-2 transition">
            <h3 class="text-2xl font-semibold mb-4">DEEP CLEANING</h3>
            <p class="text-gray-600 mb-4">Pembersihan mendalam untuk noda membandel dan jamur.</p>
            <a href="/pesan" class="text-indigo-600 font-semibold hover:underline">Pesan →</a>
        </div>
        <div data-aos="zoom-in"
            class="bg-white/80 backdrop-blur rounded-xl p-8 shadow-lg hover:shadow-2xl transform hover:-translate-y-2 transition">
            <h3 class="text-2xl font-semibold mb-4">WHITE SHOES</h3>
            <p class="text-gray-600 mb-4">Perawatan dan pembersihan sepatu putih.</p>
            <a href="/pesan" class="text-indigo-600 font-semibold hover:underline">Pesan →</a>
        </div>
        <div data-aos="zoom-in"
            class="bg-white/80 backdrop-blur rounded-xl p-8 shadow-lg hover:shadow-2xl transform hover:-translate-y-2 transition">
            <h3 class="text-2xl font-semibold mb-4">SUEDE TREATMENT</h3>
            <p class="text-gray-600 mb-4">Mencuci sepatu berbahan suede secara keseluruhan.</p>
            <a href="/pesan" class="text-indigo-600 font-semibold hover:underline">Pesan →</a>
        </div>
        <div data-aos="zoom-in"
            class="bg-white/80 backdrop-blur rounded-xl p-8 shadow-lg hover:shadow-2xl transform hover:-translate-y-2 transition">
            <h3 class="text-2xl font-semibold mb-4">UNYELLOWING</h3>
            <p class="text-gray-600 mb-4">Membersihkan kembali midsoleselatu yang menguning.</p>
            <a href="/pesan" class="text-indigo-600 font-semibold hover:underline">Pesan →</a>
        </div>
    </section>

    <!-- DAFTAR HARGA -->
    <section id="harga" class="bg-gray-100 py-20 px-6">
        <div class="max-w-7xl mx-auto text-center mb-12" data-aos="fade-up">
            <h2 class="text-4xl font-extrabold text-gray-800">Daftar Harga</h2>
            <p class="text-gray-600 mt-4">Pilih paket yang sesuai dengan kebutuhan sepatumu</p>
        </div>

        <div class="grid md:grid-cols-3 gap-8 max-w-7xl mx-auto">
            <div class="bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-transform hover:scale-105 p-8 flex flex-col items-center border-4 border-indigo-600"
                data-aos="fade-up">
                <h3 class="text-2xl font-semibold text-indigo-600 mb-4">FAST CLEANING</h3>
                <span class="text-4xl font-bold text-gray-800 mb-4">Rp 25.000</span>
                <ul class="text-gray-600 space-y-2 mb-6 text-sm text-left">
                    <li>✓ Pembersihan dasar</li>
                    <li>✓ Pengeringan standar</li>
                    <li>✓ Waktu pengerjaan ±1 hari</li>
                </ul>
                <a href="/pesan"
                    class="px-6 py-3 bg-indigo-600 text-white rounded-full hover:bg-indigo-700 transition">Pesan
                    Sekarang</a>
            </div>

            <div class="bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-transform hover:scale-105 p-8 flex flex-col items-center border-4 border-indigo-600"
                data-aos="fade-up" data-aos-delay="100">
                <h3 class="text-2xl font-semibold text-indigo-600 mb-4">Deep Clean</h3>
                <span class="text-4xl font-bold text-gray-800 mb-4">Rp 50.000</span>
                <ul class="text-gray-600 space-y-2 mb-6 text-sm text-left">
                    <li>✓ Pembersihan menyeluruh</li>
                    <li>✓ Perawatan bahan khusus</li>
                    <li>✓ Waktu pengerjaan ±2 hari</li>
                </ul>
                <a href="/pesan"
                    class="px-6 py-3 bg-indigo-600 text-white rounded-full hover:bg-indigo-700 transition">Pesan
                    Sekarang</a>
            </div>

            <div class="bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-transform hover:scale-105 p-8 flex flex-col items-center  border-4 border-indigo-600 "
                data-aos="fade-up" data-aos-delay="200">
                <h3 class="text-2xl font-semibold text-indigo-600 mb-4">WHITE SHOE</h3>
                <span class="text-4xl font-bold text-gray-800 mb-4">Rp 80.000</span>
                <ul class="text-gray-600 space-y-2 mb-6 text-sm text-left">
                    <li>✓ Deep clean full care</li>
                    <li>✓ Proteksi anti air</li>
                    <li>✓ Waktu pengerjaan ±3 hari</li>
                </ul>
                <a href="/pesan"
                    class="px-6 py-3 bg-indigo-600 text-white rounded-full hover:bg-indigo-700 transition">Pesan
                    Sekarang</a>
            </div>
            <div class="bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-transform hover:scale-105 p-8 flex flex-col items-center  border-4 border-indigo-600 "
                data-aos="fade-up" data-aos-delay="200">
                <h3 class="text-2xl font-semibold text-indigo-600 mb-4">SUEDE TREATMENT</h3>
                <span class="text-4xl font-bold text-gray-800 mb-4">Rp 80.000</span>
                <ul class="text-gray-600 space-y-2 mb-6 text-sm text-left">
                    <li>✓ Deep clean full care</li>
                    <li>✓ Proteksi anti air</li>
                    <li>✓ Waktu pengerjaan ±3 hari</li>
                </ul>
                <a href="/pesan"
                    class="px-6 py-3 bg-indigo-600 text-white rounded-full hover:bg-indigo-700 transition">Pesan
                    Sekarang</a>
            </div>
            <div class="bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-transform hover:scale-105 p-8 flex flex-col items-center  border-4 border-indigo-600 "
                data-aos="fade-up" data-aos-delay="200">
                <h3 class="text-2xl font-semibold text-indigo-600 mb-4">UNYELLOWING</h3>
                <span class="text-4xl font-bold text-gray-800 mb-4">Rp 80.000</span>
                <ul class="text-gray-600 space-y-2 mb-6 text-sm text-left">
                    <li>✓ Deep clean full care</li>
                    <li>✓ Proteksi anti air</li>
                    <li>✓ Waktu pengerjaan ±3 hari</li>
                </ul>
                <a href="/pesan"
                    class="px-6 py-3 bg-indigo-600 text-white rounded-full hover:bg-indigo-700 transition">Pesan
                    Sekarang</a>
            </div>
           
        </div>

        <!-- BEFORE & AFTER -->
        <section id="before-after" class="bg-gradient-to-br from-gray-50 to-gray-100 py-20">
            <div class="max-w-7xl mx-auto px-6">
                <div class="text-center mb-16" data-aos="fade-up">
                    <h2 class="text-4xl font-extrabold text-gray-800">Sebelum & Sesudah</h2>
                    <p class="text-gray-600 mt-4 text-lg">Lihat perbedaan sepatu setelah mendapatkan perawatan dari kami</p>
                </div>

                <div class="grid md:grid-cols-3 gap-10">
                    @php
                    use App\Models\Gallery;
                    $galleries = Gallery::latest()->get();
                @endphp
                
                @foreach ($galleries as $item)
                <div class="relative group rounded-xl overflow-hidden shadow-lg hover:shadow-2xl transition transform hover:-translate-y-2"
                    data-aos="fade-up">
                    <div class="relative w-full h-64 overflow-hidden">
                        <!-- Before -->
                        <img src="{{ asset('storage/' . $item->before_image) }}" alt="Before"
                            class="absolute w-full h-full object-cover transition duration-700 ease-in-out group-hover:translate-x-full">
                        <!-- After -->
                        <img src="{{ asset('storage/' . $item->after_image) }}" alt="After"
                            class="absolute w-full h-full object-cover translate-x-full group-hover:translate-x-0 transition duration-700 ease-in-out">
                    </div>
                    <div class="p-4 bg-white text-center">
                        <h4 class="font-semibold text-gray-800">{{ $item->keterangan ?? 'Hasil Pencucian' }}</h4>
                        <span class="text-gray-500 text-sm">Geser kursor untuk melihat perubahan</span>
                    </div>
                </div>
            @endforeach
            
                </div>
            </div>
        </section>


      <!-- SECTION TESTIMONI -->
<section id="testimoni" class="bg-gray-50 py-16">
    <div class="max-w-6xl mx-auto px-6">
        <!-- Judul -->
        <div class="text-center mb-12">
            <h2 class="text-3xl font-extrabold text-gray-800">Testimoni Pelanggan</h2>
            <p class="text-gray-600 mt-2">Apa kata mereka yang sudah menggunakan layanan kami?</p>
        </div>

        <!-- List Testimoni -->
        <div class="grid md:grid-cols-3 gap-8">
            @foreach($testimonials as $t)
                <div class="bg-white p-6 rounded-xl shadow-md hover:shadow-xl transition transform hover:-translate-y-1">
                    <div class="flex items-center mb-4">
                        <img src="{{ $t->foto }}" alt="Foto {{ $t->nama }}" 
                             class="w-16 h-16 rounded-full border-4 border-indigo-500">
                        <div class="ml-4">
                            <h3 class="text-lg font-semibold text-gray-800">{{ $t->nama }}</h3>
                            <div class="flex">
                                @for($i = 1; $i <= 5; $i++)
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 {{ $i <= $t->rating ? 'text-yellow-400' : 'text-gray-300' }}" viewBox="0 0 20 20" fill="currentColor">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.286 3.967a1 1 0 00.95.69h4.174c.969 0 1.371 1.24.588 1.81l-3.382 2.46a1 1 0 00-.364 1.118l1.286 3.967c.3.921-.755 1.688-1.54 1.118l-3.382-2.46a1 1 0 00-1.176 0l-3.382 2.46c-.785.57-1.84-.197-1.54-1.118l1.286-3.967a1 1 0 00-.364-1.118L2.05 9.394c-.783-.57-.38-1.81.588-1.81h4.174a1 1 0 00.95-.69l1.287-3.967z" />
                                    </svg>
                                @endfor
                            </div>
                        </div>
                    </div>
                    <p class="text-gray-600 italic">"{{ $t->pesan }}"</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- FORM INPUT TESTIMONI -->
<section class="py-16 bg-white">
    <div class="max-w-3xl mx-auto px-6">
        @if(session('success'))
            <div class="bg-green-100 text-green-700 p-3 rounded-lg mb-6">
                {{ session('success') }}
            </div>
        @endif

        <h3 class="text-2xl font-semibold text-gray-800 text-center mb-6">Tulis Testimoni Anda</h3>

        <form action="{{ route('testimoni.store') }}" method="POST" class="space-y-6 bg-gray-50 p-6 rounded-xl shadow-lg">
            @csrf

            <!-- Nama -->
            <div>
                <label class="block text-gray-700 font-medium mb-2">Nama</label>
                <input type="text" name="nama" class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-indigo-500 focus:outline-none" placeholder="Masukkan nama anda" required>
            </div>

            <!-- Pesan -->
            <div>
                <label class="block text-gray-700 font-medium mb-2">Pesan</label>
                <textarea name="pesan" rows="4" class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-indigo-500 focus:outline-none" placeholder="Tuliskan pengalaman anda" required></textarea>
            </div>

            <!-- Rating -->
            <div>
                <label class="block text-gray-700 font-medium mb-2">Rating</label>
                <select name="rating" class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-indigo-500 focus:outline-none" required>
                    <option value="">Pilih Rating</option>
                    <option value="5">⭐⭐⭐⭐⭐ (5)</option>
                    <option value="4">⭐⭐⭐⭐ (4)</option>
                    <option value="3">⭐⭐⭐ (3)</option>
                    <option value="2">⭐⭐ (2)</option>
                    <option value="1">⭐ (1)</option>
                </select>
            </div>

            <!-- Foto Picker -->
            <div>
                <label class="block text-gray-700 font-medium mb-3">Pilih Foto Profil</label>
                <div class="grid grid-cols-4 gap-4">
                    @foreach([
                        'https://i.pravatar.cc/100?img=1',
                        'https://i.pravatar.cc/100?img=2',
                        'https://i.pravatar.cc/100?img=3',
                        'https://i.pravatar.cc/100?img=4'
                    ] as $foto)
                        <label class="cursor-pointer">
                            <input type="radio" name="foto" value="{{ $foto }}" class="hidden peer" required>
                            <img src="{{ $foto }}" class="w-20 h-20 rounded-full border-4 border-transparent peer-checked:border-indigo-500 transition">
                        </label>
                    @endforeach
                </div>
            </div>

            <!-- Tombol Submit -->
            <button type="submit" class="w-full py-3 bg-indigo-600 text-white rounded-lg font-semibold hover:bg-indigo-700 transition">
                Kirim Testimoni
            </button>
        </form>
    </div>
</section>

@endsection
