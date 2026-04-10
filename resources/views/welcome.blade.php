<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LaporCepat - Layanan Pengaduan Sekolah</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body { font-family: 'Inter', sans-serif; }
        .hero-pattern {
            background-color: #f8fafc;
            background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23e2e8f0' fill-opacity='0.4'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        }
    </style>
</head>
<body class="text-slate-800 antialiased">

    <nav class="fixed w-full z-50 bg-white/80 backdrop-blur-md border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                <div class="flex-shrink-0 flex items-center gap-2">
                    <div class="h-9 w-9 bg-blue-600 rounded-lg flex items-center justify-center text-white shadow-lg shadow-blue-600/20">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-5 h-5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75z" />
                        </svg>
                    </div>
                    <span class="font-bold text-xl tracking-tight text-slate-900">LaporCepat</span>
                </div>

                <div class="hidden md:flex items-center space-x-8">
                    <a href="#tentang" class="text-sm font-medium text-slate-600 hover:text-blue-600 transition">Tentang</a>
                    <a href="#alur" class="text-sm font-medium text-slate-600 hover:text-blue-600 transition">Alur Pengaduan</a>
                    <a href="#faq" class="text-sm font-medium text-slate-600 hover:text-blue-600 transition">FAQ</a>
                </div>

                <div class="flex items-center gap-3">
                    @if (Route::has('login'))
                        @auth
                            <a href="{{ url('/dashboard') }}" class="text-sm font-semibold text-blue-600 hover:text-blue-500">Dashboard</a>
                        @else
                            <a href="{{ route('login') }}" class="text-sm font-semibold text-slate-600 hover:text-slate-900 px-3 py-2">Masuk</a>

                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="hidden sm:inline-flex items-center justify-center px-4 py-2 border border-transparent rounded-lg shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-all">
                                    Daftar Sekarang
                                </a>
                            @endif
                        @endauth
                    @endif
                </div>
            </div>
        </div>
    </nav>

    <section class="relative pt-32 pb-20 lg:pt-40 lg:pb-28 hero-pattern overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
            <div class="lg:grid lg:grid-cols-12 lg:gap-8 items-center">

                <div class="sm:text-center md:max-w-2xl md:mx-auto lg:col-span-6 lg:text-left">
                    <div class="inline-flex items-center px-3 py-1 rounded-full border border-blue-100 bg-blue-50 text-blue-600 text-xs font-semibold uppercase tracking-wide mb-6">
                        <span class="w-2 h-2 bg-blue-600 rounded-full mr-2"></span>
                        Sistem Pengaduan Sekolah Online
                    </div>
                    <h1 class="text-4xl tracking-tight font-extrabold text-slate-900 sm:text-5xl md:text-6xl lg:text-5xl xl:text-6xl">
                        Suara Anda <br class="hidden lg:block">
                        <span class="text-blue-600">Perubahan Kita.</span>
                    </h1>
                    <p class="mt-4 text-base text-slate-500 sm:mt-5 sm:text-lg sm:max-w-xl sm:mx-auto md:mt-5 md:text-xl lg:mx-0">
                        Sampaikan laporan masalah sarana, prasarana, atau layanan sekolah secara aman dan transparan. Bersama wujudkan lingkungan sekolah yang lebih baik.
                    </p>
                    <div class="mt-8 sm:max-w-lg sm:mx-auto sm:text-center lg:text-left lg:mx-0 flex flex-col sm:flex-row gap-4">
                        <a href="{{ route('login') }}" class="inline-flex justify-center items-center px-6 py-3 border border-transparent text-base font-medium rounded-xl text-white bg-blue-600 hover:bg-blue-700 shadow-lg shadow-blue-600/30 transition-all hover:-translate-y-1">
                            Lapor Sekarang
                            <svg class="ml-2 -mr-1 w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path></svg>
                        </a>
                        <a href="#alur" class="inline-flex justify-center items-center px-6 py-3 border border-slate-300 text-base font-medium rounded-xl text-slate-700 bg-white hover:bg-slate-50 shadow-sm transition-all">
                            Pelajari Alur
                        </a>
                    </div>

                    <div class="mt-10 grid grid-cols-3 gap-6 border-t border-slate-200 pt-8 sm:grid-cols-3 lg:border-t-0 lg:pt-0 lg:mt-12">
                        <div>
                            <p class="text-2xl font-bold text-slate-800">150+</p>
                            <p class="text-sm text-slate-500">Laporan Masuk</p>
                        </div>
                        <div>
                            <p class="text-2xl font-bold text-blue-600">120+</p>
                            <p class="text-sm text-slate-500">Terselesaikan</p>
                        </div>
                        <div>
                            <p class="text-2xl font-bold text-slate-800">24/7</p>
                            <p class="text-sm text-slate-500">Akses Online</p>
                        </div>
                    </div>
                </div>

                <div class="mt-12 relative sm:max-w-lg sm:mx-auto lg:mt-0 lg:max-w-none lg:mx-0 lg:col-span-6 lg:flex lg:items-center">
                    <div class="relative mx-auto w-full rounded-2xl shadow-2xl lg:max-w-md overflow-hidden transform rotate-2 hover:rotate-0 transition-all duration-500">
                        <img class="w-full" src="https://images.unsplash.com/photo-1577896851231-70ef18881754?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80" alt="Siswa Sekolah">
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-900/60 to-transparent"></div>
                        <div class="absolute bottom-6 left-6 text-white">
                            <p class="text-sm font-medium bg-white/20 backdrop-blur-sm px-3 py-1 rounded-full inline-block mb-2">SMA Negeri Unggulan</p>
                            <p class="text-lg font-bold">Membangun Karakter Bangsa</p>
                        </div>
                    </div>
                    <div class="absolute -top-12 -right-12 -z-10 w-64 h-64 bg-blue-100 rounded-full blur-3xl opacity-50"></div>
                    <div class="absolute -bottom-12 -left-12 -z-10 w-64 h-64 bg-yellow-100 rounded-full blur-3xl opacity-50"></div>
                </div>
            </div>
        </div>
    </section>

    <section id="alur" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-base text-blue-600 font-semibold tracking-wide uppercase">Bagaimana Caranya?</h2>
                <p class="mt-2 text-3xl leading-8 font-extrabold tracking-tight text-slate-900 sm:text-4xl">
                    Alur Pengaduan Sekolah
                </p>
                <p class="mt-4 max-w-2xl text-xl text-slate-500 mx-auto">
                    Laporkan masalah dengan mudah melalui 4 langkah sederhana berikut ini.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                <div class="relative p-6 bg-slate-50 rounded-2xl border border-slate-100 hover:shadow-lg transition-all duration-300">
                    <div class="absolute -top-4 left-6 bg-blue-600 text-white w-8 h-8 rounded-full flex items-center justify-center font-bold text-sm shadow-md">1</div>
                    <div class="h-12 w-12 bg-blue-100 rounded-xl flex items-center justify-center text-blue-600 mb-4">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                    </div>
                    <h3 class="text-lg font-bold text-slate-900 mb-2">Tulis Laporan</h3>
                    <p class="text-slate-600 text-sm">Masuk ke sistem, klik tombol "Buat Laporan", dan isi detail masalah serta lampirkan foto bukti.</p>
                </div>

                <div class="relative p-6 bg-slate-50 rounded-2xl border border-slate-100 hover:shadow-lg transition-all duration-300">
                    <div class="absolute -top-4 left-6 bg-blue-600 text-white w-8 h-8 rounded-full flex items-center justify-center font-bold text-sm shadow-md">2</div>
                    <div class="h-12 w-12 bg-yellow-100 rounded-xl flex items-center justify-center text-yellow-600 mb-4">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <h3 class="text-lg font-bold text-slate-900 mb-2">Verifikasi</h3>
                    <p class="text-slate-600 text-sm">Laporan Anda akan diverifikasi oleh admin sekolah untuk memastikan kevalidan data.</p>
                </div>

                <div class="relative p-6 bg-slate-50 rounded-2xl border border-slate-100 hover:shadow-lg transition-all duration-300">
                    <div class="absolute -top-4 left-6 bg-blue-600 text-white w-8 h-8 rounded-full flex items-center justify-center font-bold text-sm shadow-md">3</div>
                    <div class="h-12 w-12 bg-indigo-100 rounded-xl flex items-center justify-center text-indigo-600 mb-4">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.384-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path></svg>
                    </div>
                    <h3 class="text-lg font-bold text-slate-900 mb-2">Tindak Lanjut</h3>
                    <p class="text-slate-600 text-sm">Pihak sekolah akan menindaklanjuti laporan dan melakukan perbaikan yang diperlukan.</p>
                </div>

                <div class="relative p-6 bg-slate-50 rounded-2xl border border-slate-100 hover:shadow-lg transition-all duration-300">
                    <div class="absolute -top-4 left-6 bg-blue-600 text-white w-8 h-8 rounded-full flex items-center justify-center font-bold text-sm shadow-md">4</div>
                    <div class="h-12 w-12 bg-green-100 rounded-xl flex items-center justify-center text-green-600 mb-4">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    </div>
                    <h3 class="text-lg font-bold text-slate-900 mb-2">Selesai</h3>
                    <p class="text-slate-600 text-sm">Laporan selesai. Anda akan menerima notifikasi bahwa masalah telah teratasi.</p>
                </div>
            </div>
        </div>
    </section>

    <footer class="bg-slate-900 text-slate-300 py-12 border-t border-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row justify-between items-center gap-6">

            <div class="flex items-center gap-2">
                <div class="h-8 w-8 bg-blue-600 rounded-md flex items-center justify-center text-white">
                     <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75z" />
                    </svg>
                </div>
                <span class="font-bold text-xl text-white">LaporCepat</span>
            </div>

            <div class="text-sm text-center md:text-right">
                <p>&copy; {{ date('Y') }} LaporCepat. SMA Negeri Unggulan.</p>
                <p class="mt-1">Dibuat dengan <span class="text-red-500">❤</span> untuk pendidikan Indonesia.</p>
            </div>
        </div>
    </footer>

</body>
</html>
