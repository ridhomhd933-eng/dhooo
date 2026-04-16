<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laundry Iya - Solusi Laundry Masa Kini</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { font-family: 'Poppins', sans-serif; }
    </style>
</head>
<body class="bg-green-50 text-slate-800">

    <nav class="bg-white shadow-md sticky top-0 z-50">
        <div class="container mx-auto px-6 py-4 flex justify-between items-center">
            <a href="#" class="text-2xl font-bold text-emerald-600 flex items-center gap-2">
                <i class="fas fa-soap"></i> Laundry Iya
            </a>
            <div class="hidden md:flex space-x-8 font-medium">
                <a href="#beranda" class="hover:text-emerald-600 transition">Beranda</a>
                <a href="#layanan" class="hover:text-emerald-600 transition">Layanan</a>
                <a href="#cara-kerja" class="hover:text-emerald-600 transition">Cara Kerja</a>
            </div>
            <div>
                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/dashboard') }}" class="bg-emerald-600 text-white px-5 py-2 rounded-full hover:bg-emerald-700 transition">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="text-emerald-600 font-semibold mr-4">Masuk</a>
                        <a href="{{ route('register') }}" class="bg-emerald-600 text-white px-5 py-2 rounded-full hover:bg-emerald-700 transition">Daftar</a>
                    @endauth
                @endif
            </div>
        </div>
    </nav>

    
    <section id="beranda" class="relative bg-emerald-600 py-20 lg:py-32 overflow-hidden">
        <div class="container mx-auto px-6 flex flex-col lg:flex-row items-center relative z-10">
            <div class="lg:w-1/2 text-white">
                <h1 class="text-4xl lg:text-6xl font-bold leading-tight mb-6">
                    Baju Bersih & Wangi <br> Tanpa Repot.
                </h1>
                <p class="text-lg text-emerald-50 mb-8">
                    Kami mengurus pakaian kotor Anda dengan teknologi modern dan deterjen ramah lingkungan. Jemput, cuci, antar—simpel kan?
                </p>
                <div class="flex gap-4">
                    <a href="#layanan" class="bg-white text-emerald-600 px-8 py-3 rounded-lg font-bold hover:bg-emerald-50 transition shadow-lg">Lihat Layanan</a>
                    <a href="#" class="border-2 border-white text-white px-8 py-3 rounded-lg font-bold hover:bg-white hover:text-emerald-600 transition">Pesan Sekarang</a>
                </div>
            </div>
            <div class="lg:w-1/2 mt-12 lg:mt-0">
                <img src="https://images.unsplash.com/photo-1517677208171-0bc6725a3e60?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80" alt="Laundry Service" class="rounded-2xl shadow-2xl">
            </div>
        </div>
        <div class="absolute top-0 right-0 -mt-20 -mr-20 opacity-10">
            <i class="fas fa-leaf text-[400px] text-white"></i>
        </div>
    </section>

    <section id="layanan" class="py-20">
        <div class="container mx-auto px-6 text-center">
            <h2 class="text-3xl font-bold mb-4 text-emerald-900">Layanan Unggulan Kami</h2>
            <p class="text-slate-500 mb-12 max-w-2xl mx-auto">Kami menyediakan berbagai pilihan paket laundry yang bisa disesuaikan dengan kebutuhan harian Anda.</p>
            
            <div class="grid md:grid-cols-3 gap-8">
                <div class="bg-white p-8 rounded-2xl shadow-sm hover:shadow-xl transition group">
                    <div class="w-16 h-16 bg-emerald-100 text-emerald-600 rounded-xl flex items-center justify-center text-2xl mb-6 mx-auto group-hover:bg-emerald-600 group-hover:text-white transition">
                        <i class="fas fa-tint"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-3">Cuci Kiloan</h3>
                    <p class="text-slate-500">Cocok untuk pakaian harian. Bersih, wangi, dan sudah termasuk setrika uap.</p>
                </div>
                <div class="bg-white p-8 rounded-2xl shadow-sm hover:shadow-xl transition group border-t-4 border-emerald-600">
                    <div class="w-16 h-16 bg-emerald-100 text-emerald-600 rounded-xl flex items-center justify-center text-2xl mb-6 mx-auto group-hover:bg-emerald-600 group-hover:text-white transition">
                        <i class="fas fa-user-tie"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-3">Dry Cleaning</h3>
                    <p class="text-slate-500">Perawatan khusus untuk jas, kebaya, dan pakaian berbahan lembut lainnya.</p>
                </div>
                <div class="bg-white p-8 rounded-2xl shadow-sm hover:shadow-xl transition group">
                    <div class="w-16 h-16 bg-emerald-100 text-emerald-600 rounded-xl flex items-center justify-center text-2xl mb-6 mx-auto group-hover:bg-emerald-600 group-hover:text-white transition">
                        <i class="fas fa-bed"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-3">Bedding & Boneka</h3>
                    <p class="text-slate-500">Cuci selimut, bed cover, hingga boneka besar dengan proses sterilisasi.</p>
                </div>
            </div>
        </div>
    </section>

    <section id="cara-kerja" class="py-20 bg-emerald-50">
        <div class="container mx-auto px-6">
            <div class="text-center mb-16">
                <h2 class="text-3xl font-bold text-emerald-900">Gak Pake Ribet!</h2>
                <p class="text-slate-500">Hanya perlu 3 langkah sampai baju kamu kembali bersih.</p>
            </div>
            
            <div class="flex flex-col md:flex-row justify-between items-center gap-12">
                <div class="flex-1 text-center">
                    <div class="text-5xl font-bold text-emerald-200 mb-4">01</div>
                    <h4 class="text-xl font-bold mb-2">Pesan via App</h4>
                    <p class="text-slate-500">Tentukan jadwal jemput yang paling pas buat kamu.</p>
                </div>
                <div class="hidden md:block text-emerald-300 text-3xl">
                    <i class="fas fa-chevron-right"></i>
                </div>
                <div class="flex-1 text-center">
                    <div class="text-5xl font-bold text-emerald-200 mb-4">02</div>
                    <h4 class="text-xl font-bold mb-2">Kami Jemput</h4>
                    <p class="text-slate-500">Kurir kami akan menjemput pakaian kotor langsung ke depan pintu.</p>
                </div>
                <div class="hidden md:block text-emerald-300 text-3xl">
                    <i class="fas fa-chevron-right"></i>
                </div>
                <div class="flex-1 text-center">
                    <div class="text-5xl font-bold text-emerald-200 mb-4">03</div>
                    <h4 class="text-xl font-bold mb-2">Bersih & Diantar</h4>
                    <p class="text-slate-500">Dalam 24 jam, pakaian kamu kembali rapi dan siap pakai!</p>
                </div>
            </div>
        </div>
    </section>

    <footer class="bg-emerald-950 text-emerald-200 py-12">
        <div class="container mx-auto px-6 text-center">
            <div class="mb-6 text-2xl font-bold text-white">
                <i class="fas fa-soap text-emerald-400"></i> Laundry Iya
            </div>
            <p class="mb-8">Jl. Wangi Selamanya No. 123, Jakarta Selatan.</p>
            <div class="flex justify-center gap-6 mb-8 text-xl">
                <a href="#" class="hover:text-white transition"><i class="fab fa-instagram"></i></a>
                <a href="#" class="hover:text-white transition"><i class="fab fa-facebook"></i></a>
                <a href="#" class="hover:text-white transition"><i class="fab fa-whatsapp"></i></a>
            </div>
            <hr class="border-emerald-900 mb-8">
            <p class="text-sm text-emerald-500">&copy; 2026 Laundry Iya. All rights reserved.</p>
        </div>
    </footer>

</body>
</html>