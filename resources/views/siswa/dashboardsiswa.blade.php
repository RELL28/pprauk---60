@extends('layouts.app')

@section('title', 'Dashboard Siswa')

@section('content')

    <div class="bg-blue-600 rounded-2xl p-6 md:p-10 text-white shadow-lg shadow-blue-600/20 mb-8 relative overflow-hidden">
        <div class="absolute top-0 right-0 -mr-10 -mt-10 w-40 h-40 bg-white/10 rounded-full blur-2xl"></div>
        <div class="absolute bottom-0 left-0 -ml-10 -mb-10 w-40 h-40 bg-white/10 rounded-full blur-2xl"></div>

        <div class="relative z-10 flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
            <div>
                <h2 class="text-2xl font-bold mb-2">Ada fasilitas yang rusak?</h2>
                <p class="text-blue-100 max-w-lg">Jangan ragu untuk melapor. Identitasmu aman dan laporan akan segera ditindaklanjuti.</p>
            </div>
            <a href="#" class="inline-flex items-center px-6 py-3 border border-transparent text-sm font-bold rounded-xl text-blue-600 bg-white hover:bg-blue-50 transition-all shadow-md">
                <svg class="mr-2 -ml-1 w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                Buat Laporan Baru
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-slate-100 text-slate-600 mr-4">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                </div>
                <div>
                    <p class="text-sm font-medium text-slate-500">Total Laporan Saya</p>
                    <p class="text-2xl font-bold text-slate-800">12</p>
                </div>
            </div>
        </div>

        <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-green-100 text-green-600 mr-4">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                </div>
                <div>
                    <p class="text-sm font-medium text-slate-500">Sudah Selesai</p>
                    <p class="text-2xl font-bold text-slate-800">10</p>
                </div>
            </div>
        </div>

        <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-yellow-100 text-yellow-600 mr-4">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <div>
                    <p class="text-sm font-medium text-slate-500">Dalam Proses</p>
                    <p class="text-2xl font-bold text-slate-800">2</p>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-slate-200">
        <div class="px-6 py-4 border-b border-slate-200">
            <h2 class="text-lg font-bold text-slate-800">Riwayat Pengaduan Terakhir</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500 font-semibold tracking-wider">
                        <th class="px-6 py-4">Tanggal</th>
                        <th class="px-6 py-4">Isi Laporan</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4 text-center">Detail</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    <tr class="hover:bg-slate-50 transition-colors">
                        <td class="px-6 py-4 text-slate-500 whitespace-nowrap">12 Okt 2023</td>
                        <td class="px-6 py-4 text-slate-700">
                            <div class="font-medium text-slate-900">AC Kelas Mati</div>
                            <div class="text-xs text-slate-500 truncate max-w-xs">AC di kelas XI-TKJ 1 rusak...</div>
                        </td>
                        <td class="px-6 py-4">
                            <span class="inline-flex px-2.5 py-1 text-xs font-semibold text-yellow-800 bg-yellow-100 rounded-full border border-yellow-200">Menunggu</span>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <a href="#" class="text-blue-600 hover:text-blue-800 font-medium">Lihat</a>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

@endsection
