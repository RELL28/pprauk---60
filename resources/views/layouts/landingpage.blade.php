<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LaporCepat - Layanan Pengaduan Sekolah</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body { font-family: 'Inter', sans-serif; }
        /* Pattern Background Halus */
        .bg-pattern {
            background-color: #f8fafc;
            background-image: radial-gradient(#e2e8f0 1px, transparent 1px);
            background-size: 24px 24px;
        }
    </style>
</head>
<body class="antialiased text-slate-800 bg-white">

    <nav class="fixed w-full z-50 bg-white/90 backdrop-blur-md border-b border-slate-200 transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20 items-center">

                <div class="flex-shrink-0 flex items-center gap-3 cursor-pointer" onclick="window.scrollTo(0,0)">
                    <div class="h-10 w-10 bg-blue-600 rounded-xl flex items-center justify-center text-white shadow-lg shadow-blue-600/20">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-6 h-6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75z" />
                        </svg>
                    </div>
                    <div>
                        <h1 class="font-bold text-xl tracking-tight text-slate-900 leading-none">LaporCepat</h1>
                        <p class="text-[10px] font-medium text-slate-500 uppercase tracking-wider">Pengaduan Sekolah</p>
                    </div>
                </div>

                <div class="hidden md:flex items-center space-x-8">
                    <a href="#tentang" class="text-sm font-medium text-slate-600 hover:text-blue-600 transition-colors">Tentang</a>
                    <a href="#alur" class="text-sm font-medium text-slate-600 hover:text-blue-600 transition-colors">Alur Laporan</a>
                    <a href="#faq" class="text-sm font-medium text-slate-600 hover:text-blue-600 transition-colors">FAQ</a>
                </div>

                <div class="flex items-center gap-3">
                    @if (Route::has('login'))
                        @auth
                            <a href="{{ url('/dashboard') }}" class="inline-flex items-center justify-center px-5 py-2.5 border border-transparent rounded-lg shadow-sm text-sm font-semibold text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-all">
                                Ke Dashboard
                                <svg class="ml-2 -mr-1 w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path></svg>
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="text-sm font-semibold text-slate-600 hover:text-slate-900 px-3 py-2 transition-colors">Masuk</a>

                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="hidden sm:inline-flex items-center justify-center px-5 py-2.5 border border-slate-200 rounded-lg shadow-sm text-sm font-semibold text-blue-600 bg-white hover:bg-slate-50 hover:border-blue-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-all">
                                    Daftar Akun
                                </a>
                            @endif
                        @endauth
                    @endif
                </div>
            </div>
        </div>
    </nav>

    <section class="relative pt-32 pb-20 lg:pt-48 lg:pb-32 bg-pattern overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="lg:grid lg:grid-cols-12 lg:gap-16 items-center">

                <div class="lg:col-span-6 text-center lg:text-left mb-12 lg:mb-0">
                    <div class="inline-flex items-center px-3 py-1 rounded-full bg-blue-50 border border-blue-100 text-blue-600 text-xs font-bold uppercase tracking-wide mb-6">
                        <span class="flex h-2 w-2 rounded-full bg-blue-600 mr-2"></span>
                        Aplikasi Pengaduan V2.0
                    </div>
                    <h1 class="text-4xl tracking-tight font-extrabold text-slate-900 sm:text-5xl md:text-6xl mb-6">
                        Layanan Aspirasi <br>
                        <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-600 to-blue-400">Sekolah Kita.</span>
                    </h1>
                    <p class="mt-4 text-lg text-slate-600 leading-relaxed max-w-2xl mx-auto lg:mx-0">
                        Sampaikan laporan masalah fasilitas, layanan, atau kejadian di sekolah secara aman. Identitas terlindungi, respon cepat, dan transparan.
                    </p>

                    <div class="mt-8 flex flex-col sm:flex-row gap-4 justify-center lg:justify-start">
                        <a href="{{ route('login') }}" class="inline-flex justify-center items-center px-8 py-3.5 border border-transparent text-base font-bold rounded-xl text-white bg-blue-600 hover:bg-blue-700 shadow-lg shadow-blue-600/30 transition-all hover:-translate-y-1">
                            Lapor Sekarang
                        </a>
                        <a href="#alur" class="inline-flex justify-center items-center px-8 py-3.5 border border-slate-200 text-base font-bold rounded-xl text-slate-700 bg-white hover:bg-slate-50 hover:border-slate-300 transition-all shadow-sm">
                            Pelajari Alur
                        </a>
                    </div>

                    <div class="mt-10 pt-8 border-t border-slate-200/60 flex items-center justify-center lg:justify-start gap-8">
                        <div>
                            <p class="text-2xl font-bold text-slate-900">500+</p>
                            <p class="text-xs text-slate-500 font-medium uppercase">Laporan</p>
                        </div>
                        <div class="w-px h-10 bg-slate-200"></div>
                        <div>
                            <p class="text-2xl font-bold text-slate-900">98%</p>
                            <p class="text-xs text-slate-500 font-medium uppercase">Terselesaikan</p>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-6 relative">
                    <div class="absolute top-0 right-0 -mr-20 -mt-20 w-80 h-80 bg-blue-100 rounded-full mix-blend-multiply filter blur-3xl opacity-70 animate-blob"></div>
                    <div class="absolute bottom-0 left-0 -ml-20 -mb-20 w-80 h-80 bg-purple-100 rounded-full mix-blend-multiply filter blur-3xl opacity-70 animate-blob animation-delay-2000"></div>

                    <div class="relative rounded-2xl overflow-hidden shadow-2xl border-4 border-white transform rotate-2 hover:rotate-0 transition-all duration-500">
                        <img src="https://images.unsplash.com/photo-1523240795612-9a054b0db644?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80" alt="Student Discussion" class="w-full h-auto object-cover">
                        <div class="absolute bottom-6 left-6 right-6 bg-white/90 backdrop-blur-sm p-4 rounded-xl shadow-lg border border-white/50">
                            <div class="flex items-center gap-3">
                                <div class="h-10 w-10 bg-green-100 rounded-full flex items-center justify-center text-green-600">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                </div>
                                <div>
                                    <p class="text-sm font-bold text-slate-900">Laporan Selesai</p>
                                    <p class="text-xs text-slate-500">AC Kelas X-2 sudah diperbaiki</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="alur" class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <h2 class="text-base text-blue-600 font-bold tracking-wide uppercase">Proses Pengaduan</h2>
                <p class="mt-2 text-3xl font-extrabold text-slate-900 sm:text-4xl">
                    Selesaikan Masalah dalam 4 Langkah
                </p>
                <p class="mt-4 text-lg text-slate-500">
                    Ikuti tahapan berikut untuk melaporkan masalah. Kami menjamin kerahasiaan dan kecepatan tindak lanjut.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                <div class="group relative bg-slate-50 rounded-2xl p-8 border border-slate-100 hover:border-blue-100 hover:shadow-xl hover:shadow-blue-900/5 transition-all duration-300">
                    <div class="absolute top-0 right-0 bg-blue-100 text-blue-600 rounded-bl-2xl rounded-tr-2xl px-4 py-2 text-sm font-bold">01</div>
                    <div class="h-14 w-14 bg-white rounded-xl shadow-sm flex items-center justify-center text-blue-600 mb-6 group-hover:scale-110 transition-transform">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 mb-3">Tulis Laporan</h3>
                    <p class="text-slate-600 leading-relaxed">Login ke aplikasi, uraikan masalah dengan jelas, dan sertakan foto bukti jika ada.</p>
                </div>

                <div class="group relative bg-slate-50 rounded-2xl p-8 border border-slate-100 hover:border-blue-100 hover:shadow-xl hover:shadow-blue-900/5 transition-all duration-300">
                    <div class="absolute top-0 right-0 bg-blue-100 text-blue-600 rounded-bl-2xl rounded-tr-2xl px-4 py-2 text-sm font-bold">02</div>
                    <div class="h-14 w-14 bg-white rounded-xl shadow-sm flex items-center justify-center text-blue-600 mb-6 group-hover:scale-110 transition-transform">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 mb-3">Verifikasi</h3>
                    <p class="text-slate-600 leading-relaxed">Admin sekolah akan memvalidasi laporan Anda untuk memastikan kebenaran data.</p>
                </div>

                <div class="group relative bg-slate-50 rounded-2xl p-8 border border-slate-100 hover:border-blue-100 hover:shadow-xl hover:shadow-blue-900/5 transition-all duration-300">
                    <div class="absolute top-0 right-0 bg-blue-100 text-blue-600 rounded-bl-2xl rounded-tr-2xl px-4 py-2 text-sm font-bold">03</div>
                    <div class="h-14 w-14 bg-white rounded-xl shadow-sm flex items-center justify-center text-blue-600 mb-6 group-hover:scale-110 transition-transform">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.384-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 mb-3">Tindak Lanjut</h3>
                    <p class="text-slate-600 leading-relaxed">Petugas terkait akan melakukan perbaikan atau penanganan masalah di lapangan.</p>
                </div>

                <div class="group relative bg-slate-50 rounded-2xl p-8 border border-slate-100 hover:border-blue-100 hover:shadow-xl hover:shadow-blue-900/5 transition-all duration-300">
                    <div class="absolute top-0 right-0 bg-blue-100 text-blue-600 rounded-bl-2xl rounded-tr-2xl px-4 py-2 text-sm font-bold">04</div>
                    <div class="h-14 w-14 bg-white rounded-xl shadow-sm flex items-center justify-center text-blue-600 mb-6 group-hover:scale-110 transition-transform">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 mb-3">Selesai</h3>
                    <p class="text-slate-600 leading-relaxed">Laporan ditutup. Anda akan menerima notifikasi bahwa pengaduan telah selesai.</p>
                </div>
            </div>
        </div>
    </section>

    <footer class="bg-slate-900 text-slate-300 border-t border-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="flex flex-col md:flex-row justify-between items-center gap-6">

                <div class="flex items-center gap-3">
                    <div class="h-10 w-10 bg-blue-600 rounded-xl flex items-center justify-center text-white">
                         <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75z" />
                        </svg>
                    </div>
                    <div>
                        <span class="block font-bold text-xl text-white">LaporCepat</span>
                        <span class="text-xs text-slate-500 uppercase tracking-widest">School System</span>
                    </div>
                </div>

                <div class="text-sm text-center md:text-right text-slate-400">
                    <p>&copy; {{ date('Y') }} <strong>LaporCepat</strong>. All rights reserved.</p>
                    <p class="mt-1">Dikembangkan untuk Proyek Uji Kompetensi.</p>
                </div>
            </div>
        </div>
    </footer>

</body>
</html>
