<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cuci Sepatu</title>
    @vite('resources/css/app.css')
    <script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">
    <style>
        @keyframes bounce-slow {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }
        .animate-bounce-slow {
            animation: bounce-slow 3s ease-in-out infinite;
        }
    </style>
</head>
<body class="bg-gray-950 text-gray-100 font-sans">
    <!-- NAVBAR -->
    <header id="navbar" class="fixed w-full top-0 z-50 transition-all duration-300">
        <nav class="max-w-7xl mx-auto flex justify-between items-center py-6 px-6">
            <a href="/" class="group flex items-center gap-3">
                <div class="p-2 bg-gradient-to-br from-indigo-600 to-purple-600 rounded-xl shadow-lg shadow-indigo-500/50 group-hover:shadow-indigo-500/80 transition-all group-hover:scale-110">
                    <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M10 12a2 2 0 100-4 2 2 0 000 4z"/>
                        <path fill-rule="evenodd" d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z" clip-rule="evenodd"/>
                    </svg>
                </div>
                <span class="text-2xl font-black bg-gradient-to-r from-indigo-400 to-purple-400 bg-clip-text text-transparent">
                    CuciSepatu
                </span>
            </a>
            
            <ul class="hidden md:flex items-center gap-8 font-semibold">
                <li><a href="{{ url('/#home') }}" class="hover:text-indigo-400 transition-colors relative group">
                    Home
                    <span class="absolute -bottom-1 left-0 w-0 h-0.5 bg-gradient-to-r from-indigo-400 to-purple-400 group-hover:w-full transition-all"></span>
                </a></li>
                <li><a href="{{ url('/#layanan') }}" class="hover:text-indigo-400 transition-colors relative group">
                    Layanan
                    <span class="absolute -bottom-1 left-0 w-0 h-0.5 bg-gradient-to-r from-indigo-400 to-purple-400 group-hover:w-full transition-all"></span>
                </a></li>
                <li><a href="{{ url('/#harga') }}" class="hover:text-indigo-400 transition-colors relative group">
                    Harga
                    <span class="absolute -bottom-1 left-0 w-0 h-0.5 bg-gradient-to-r from-indigo-400 to-purple-400 group-hover:w-full transition-all"></span>
                </a></li>
                <li><a href="{{ url('/#testimoni') }}" class="hover:text-indigo-400 transition-colors relative group">
                    Testimoni
                    <span class="absolute -bottom-1 left-0 w-0 h-0.5 bg-gradient-to-r from-indigo-400 to-purple-400 group-hover:w-full transition-all"></span>
                </a></li>
                <li>
                    <a href="{{ url('/pesan') }}" class="px-8 py-3 bg-gradient-to-r from-indigo-600 to-purple-600 rounded-full hover:shadow-lg hover:shadow-indigo-500/50 hover:scale-105 transition-all font-bold">
                        Pesan
                    </a>
                </li>
            </ul>
            
            <button id="menu-btn" class="md:hidden p-2 rounded-lg bg-gray-800/50 hover:bg-gray-800 transition">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>
        </nav>
        
        <div id="menu" class="hidden md:hidden px-6 pb-4 bg-gray-900/98 backdrop-blur-xl border-t border-gray-800">
            <a href="{{ url('/#home') }}" class="block py-3 hover:text-indigo-400 transition font-semibold">Home</a>
            <a href="{{ url('/#layanan') }}" class="block py-3 hover:text-indigo-400 transition font-semibold">Layanan</a>
            <a href="{{ url('/#harga') }}" class="block py-3 hover:text-indigo-400 transition font-semibold">Harga</a>
            <a href="{{ url('/#testimoni') }}" class="block py-3 hover:text-indigo-400 transition font-semibold">Testimoni</a>
            <a href="{{ url('/pesan') }}" class="block py-3 text-indigo-400 font-bold">Pesan Sekarang</a>
        </div>
    </header>

    <main class="pt-20">
        @yield('content')
    </main>

    <footer class="relative bg-gradient-to-b from-gray-950 to-black text-gray-300 pt-20 border-t border-gray-800 overflow-hidden">
        <!-- Background Effect -->
        <div class="absolute inset-0">
            <div class="absolute w-96 h-96 bg-indigo-500/10 rounded-full blur-3xl -bottom-48 -left-48"></div>
            <div class="absolute w-96 h-96 bg-purple-500/10 rounded-full blur-3xl -bottom-48 -right-48"></div>
        </div>

        <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-4 gap-12 mb-16 relative">
            <!-- Logo & Deskripsi -->
            <div class="md:col-span-1 space-y-6">
                <div class="flex items-center gap-3">
                    <div class="p-2 bg-gradient-to-br from-indigo-600 to-purple-600 rounded-xl shadow-lg">
                        <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M10 12a2 2 0 100-4 2 2 0 000 4z"/>
                            <path fill-rule="evenodd" d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-black bg-gradient-to-r from-indigo-400 to-purple-400 bg-clip-text text-transparent">CuciSepatu</h3>
                </div>
                <p class="text-gray-400 leading-relaxed">Layanan cuci sepatu profesional dengan teknologi modern dan tenaga ahli, membuat sepatu anda bersih seperti baru.</p>
                
                <!-- Social Media -->
                <div class="flex gap-3">
                    <a href="#" class="p-3 bg-gray-800 hover:bg-indigo-600 rounded-xl transition-all hover:scale-110 group">
                        <svg class="w-5 h-5 text-gray-400 group-hover:text-white transition" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                        </svg>
                    </a>
                    <a href="#" class="p-3 bg-gray-800 hover:bg-pink-600 rounded-xl transition-all hover:scale-110 group">
                        <svg class="w-5 h-5 text-gray-400 group-hover:text-white transition" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                        </svg>
                    </a>
                    <a href="#" class="p-3 bg-gray-800 hover:bg-blue-600 rounded-xl transition-all hover:scale-110 group">
                        <svg class="w-5 h-5 text-gray-400 group-hover:text-white transition" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/>
                        </svg>
                    </a>
                </div>
            </div>
    
            <!-- Kontak -->
            <div>
                <h4 class="text-lg font-bold text-white mb-6 flex items-center gap-2">
                    <div class="w-1 h-6 bg-gradient-to-b from-indigo-500 to-purple-500 rounded-full"></div>
                    Kontak
                </h4>
                <ul class="space-y-4">
                    <li class="flex items-center gap-3 group cursor-pointer">
                        <div class="p-3 bg-gradient-to-br from-green-500/20 to-emerald-500/20 border border-green-500/30 rounded-xl group-hover:scale-110 transition-all">
                            <svg class="w-5 h-5 text-green-400" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M3 5c0-1.1.9-2 2-2h14c1.1 0 2 .9 2 2v14a2 2 0 01-2 2H5a2 2 0 01-2-2V5zm12.6 9.6c.2-.2.3-.5.3-.8s-.1-.6-.3-.8l-1.2-1.2a1.2 1.2 0 00-1.7 0l-.9.9a6.5 6.5 0 01-2.6-2.6l.9-.9a1.2 1.2 0 000-1.7L8.2 6.4a1.2 1.2 0 00-1.7 0l-.8.8c-.2.2-.3.5-.3.8 0 .5.1 1 .2 1.5.4 1.4 1.2 2.7 2.3 3.8 1.1 1.1 2.4 1.9 3.8 2.3.5.1 1 .2 1.5.2.3 0 .6-.1.8-.3l.8-.8z"/>
                            </svg>
                        </div>
                        <a href="https://wa.me/6285725607271" target="_blank" class="hover:text-white transition">+62 857-2560-7271</a>
                    </li>
                    <li class="flex items-center gap-3 group cursor-pointer">
                        <div class="p-3 bg-gradient-to-br from-pink-500/20 to-rose-500/20 border border-pink-500/30 rounded-xl group-hover:scale-110 transition-all">
                            <svg class="w-5 h-5 text-pink-400" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M7.8 2h8.4C19.4 2 22 4.6 22 7.8v8.4c0 3.2-2.6 5.8-5.8 5.8H7.8C4.6 22 2 19.4 2 16.2V7.8C2 4.6 4.6 2 7.8 2zm7.9 2H8.3A4.3 4.3 0 004 7.8v8.4A4.3 4.3 0 008.3 20h7.4A4.3 4.3 0 0020 16.2V7.8A4.3 4.3 0 0015.7 4zM12 7a5 5 0 110 10 5 5 0 010-10zm0 2a3 3 0 100 6 3 3 0 000-6zm4.8-.9a1.2 1.2 0 110 2.4 1.2 1.2 0 010-2.4z"/>
                            </svg>
                        </div>
                        <a href="https://instagram.com/cucisepatu" target="_blank" class="hover:text-white transition">@cucisepatu</a>
                    </li>
                    <li class="flex items-center gap-3 group cursor-pointer">
                        <div class="p-3 bg-gradient-to-br from-blue-500/20 to-cyan-500/20 border border-blue-500/30 rounded-xl group-hover:scale-110 transition-all">
                            <svg class="w-5 h-5 text-blue-400" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M4 4h16v16H4z" fill="none"/><path d="M20 4H4c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zM4 8l8 5 8-5v2l-8 5-8-5V8z"/>
                            </svg>
                        </div>
                        <a href="mailto:info@cucisepatu.com" class="hover:text-white transition">info@cucisepatu.com</a>
                    </li>
                </ul>
            </div>
    
            <!-- Alamat -->
            <div>
                <h4 class="text-lg font-bold text-white mb-6 flex items-center gap-2">
                    <div class="w-1 h-6 bg-gradient-to-b from-indigo-500 to-purple-500 rounded-full"></div>
                    Alamat
                </h4>
                <div class="p-4 bg-gray-800/50 border border-gray-700 rounded-xl">
                    <p class="text-gray-400 leading-relaxed">
                        <span class="block font-semibold text-white mb-2">📍 Lokasi Kami</span>
                        39R9+HQH Sumberagung, Kabupaten Bantul, Daerah Istimewa Yogyakarta<br>
                        Indonesia<br>
                        55281
                    </p>
                </div>
            </div>

            <!-- Google Maps -->
            <div>
                <h4 class="text-lg font-bold text-white mb-6 flex items-center gap-2">
                    <div class="w-1 h-6 bg-gradient-to-b from-indigo-500 to-purple-500 rounded-full"></div>
                    Peta Lokasi
                </h4>
                <div class="rounded-2xl overflow-hidden border-2 border-gray-800 shadow-2xl hover:shadow-indigo-500/20 hover:border-indigo-500/50 transition-all group">
                    <iframe 
                        src="https://www.google.com/maps/embed?pb=!1m17!1m12!1m3!1d3843.8119281844793!2d110.36690107500624!3d-7.908552992114659!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m2!1m1!2zN8KwNTQnMzAuOCJTIDExMMKwMjInMTAuMSJF!5e1!3m2!1sid!2sid!4v1761178770032!5m2!1sid!2sid" 
                        width="100%" 
                        height="220" 
                        style="border:0;" 
                        allowfullscreen="" 
                        loading="lazy" 
                        referrerpolicy="no-referrer-when-downgrade"
                        class="grayscale group-hover:grayscale-0 transition duration-500">
                    </iframe>
                </div>
            </div>
        </div>
    
        <div class="border-t border-gray-800 py-8 text-center relative">
            <p class="text-gray-500 text-sm">
                © 2025 <span class="text-transparent bg-clip-text bg-gradient-to-r from-indigo-400 to-purple-400 font-bold">CuciSepatu</span>. 
                All Rights Reserved. Made with <span class="text-red-500">❤</span> in Indonesia
            </p>
        </div>
    </footer>

    <script>
        document.getElementById('menu-btn').addEventListener('click', () => {
            document.getElementById('menu').classList.toggle('hidden');
        });
        AOS.init({ duration: 1000, once: true });
        
        // Navbar Scroll Effect
        window.addEventListener('scroll', () => {
            const navbar = document.getElementById('navbar');
            if (window.scrollY > 50) {
                navbar.classList.add('bg-gray-900/95', 'backdrop-blur-xl', 'border-b', 'border-gray-800', 'shadow-2xl');
            } else {
                navbar.classList.remove('bg-gray-900/95', 'backdrop-blur-xl', 'border-b', 'border-gray-800', 'shadow-2xl');
            }
        });
    </script>
</body>
</html>
