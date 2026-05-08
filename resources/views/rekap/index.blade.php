<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Generator Gangguan ISP</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
</head>

<body class="bg-gray-100 p-6">

<div class="max-w-3xl mx-auto">

    <div class="fixed top-0 left-0 h-screen w-20 flex flex-col items-center py-8 bg-white/80 backdrop-blur-xl border-r border-gray-100 shadow-sm z-50">
        <nav class="fixed top-0 left-0 h-screen w-20 flex flex-col items-center py-8 bg-white shadow-xl z-50 border-r border-gray-100">
            <div class="mb-10 font-black text-blue-600 text-xl tracking-tighter">n.</div>
    
            <div class="flex flex-col gap-6">
                <a href="/" title="Dashboard" class="w-12 h-12 rounded-2xl {{ request()->is('/') ? 'bg-blue-600 text-white shadow-lg shadow-blue-200' : 'bg-gray-50 text-gray-400 hover:bg-gray-100' }} flex items-center justify-center transition">🏠</a>
                <a href="/history" title="Riwayat" class="w-12 h-12 rounded-2xl {{ request()->is('history*') ? 'bg-blue-600 text-white shadow-lg shadow-blue-200' : 'bg-gray-50 text-gray-400 hover:bg-gray-100' }} flex items-center justify-center transition">📊</a>
                <a href="/maintenance" title="Maintenance" class="w-12 h-12 rounded-2xl {{ request()->is('maintenance*') ? 'bg-blue-600 text-white shadow-lg shadow-blue-200' : 'bg-gray-50 text-gray-400 hover:bg-gray-100' }} flex items-center justify-center transition">🛠️</a>
                <a href="/selesai" title="Selesai" class="w-12 h-12 rounded-2xl {{ request()->is('selesai*') ? 'bg-blue-600 text-white shadow-lg shadow-blue-200' : 'bg-gray-50 text-gray-400 hover:bg-gray-100' }} flex items-center justify-center transition">✅</a>
            </div>
        </nav>
    </div>
<main class="ml-20 p-8 w-full max-w-7xl mx-auto">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">📊 Rekapitulasi Bulanan</h1>

    <!-- Baris SLA & Total Down -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
        <div class="bg-white p-6 rounded-3xl shadow-sm border border-gray-100">
            <p class="text-sm text-gray-500 font-medium uppercase">SLA Availability (Target 99%)</p>
            <h2 class="text-4xl font-black {{ $uptimePersen >= 99 ? 'text-green-600' : 'text-red-600' }}">
                {{ number_format($uptimePersen, 2) }}%
            </h2>
            <p class="text-xs text-gray-400 mt-2 italic">*Berdasarkan durasi gangguan bulan ini</p>
        </div>
        <div class="bg-white p-6 rounded-3xl shadow-sm border border-gray-100">
            <p class="text-sm text-gray-500 font-medium uppercase">Total Downtime</p>
            <h2 class="text-4xl font-black text-gray-800">{{ $totalMenitDown }} Menit</h2>
            <p class="text-xs text-gray-400 mt-2 italic">Setara dengan {{ round($totalMenitDown/60, 1) }} Jam</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Tabel Wilayah Terbanyak -->
<div class="bg-white p-6 rounded-3xl shadow-sm border border-gray-100">
    <h3 class="font-bold text-gray-700 mb-4">Top 5 Wilayah Gangguan</h3>
    <div class="space-y-4">
        @foreach($topWilayah as $item)
        <div>
            <div class="flex justify-between text-sm mb-1">
                <span class="font-medium text-gray-600">{{ $item->wilayah }}</span>
                <span class="font-bold text-gray-800">{{ $item->jumlah }} Kali</span>
            </div>
            <div class="w-full bg-gray-100 rounded-full h-2">
                <div class="bg-blue-500 h-2 rounded-full" style="width: {{ ($item->jumlah / ($maxWilayah ?? 1)) * 100 }}%"></div>
            </div>
        </div>
        @endforeach
    </div>
</div>

        <!-- Tabel Problem Terbanyak -->
        <div class="bg-white p-6 rounded-3xl shadow-sm border border-gray-100">
            <h3 class="font-bold text-gray-700 mb-4 text-lg">Problem Dominan</h3>
            <table class="w-full text-left">
                <tr class="text-gray-400 text-xs uppercase border-b">
                    <th class="pb-2">Penyebab</th>
                    <th class="pb-2 text-right">Kejadian</th>
                </tr>
                @foreach($topProblem as $p)
                <tr class="border-b last:border-0">
                    <td class="py-3 text-sm font-medium">{{ $p->reason }}</td>
                    <td class="py-3 text-right font-bold text-red-500">{{ $p->jumlah }}x</td>
                </tr>
                @endforeach
            </table>
        </div>
    </div>
</main>