<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard NOC ITN</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-6">
    <div class="max-w-5xl mx-auto">
<nav class="fixed top-0 left-0 h-screen w-20 flex flex-col items-center py-8 bg-white shadow-xl z-50 border-r border-gray-100">
    <div class="mb-10 font-black text-blue-600 text-xl tracking-tighter">n.</div>
    
    <div class="flex flex-col gap-6">
        <a href="/" title="Dashboard" class="w-12 h-12 rounded-2xl {{ request()->is('/') ? 'bg-blue-600 text-white shadow-lg shadow-blue-200' : 'bg-gray-50 text-gray-400 hover:bg-gray-100' }} flex items-center justify-center transition">🏠</a>
        
        <a href="/history" title="Riwayat" class="w-12 h-12 rounded-2xl {{ request()->is('history*') ? 'bg-blue-600 text-white shadow-lg shadow-blue-200' : 'bg-gray-50 text-gray-400 hover:bg-gray-100' }} flex items-center justify-center transition">📊</a>
        
        <a href="/update" title="Update" class="w-12 h-12 rounded-2xl {{ request()->is('update*') ? 'bg-blue-600 text-white shadow-lg shadow-blue-200' : 'bg-gray-50 text-gray-400 hover:bg-gray-100' }} flex items-center justify-center transition">⚡</a>

        <a href="/maintenance" title="Maintenance" class="w-12 h-12 rounded-2xl {{ request()->is('maintenance*') ? 'bg-blue-600 text-white shadow-lg shadow-blue-200' : 'bg-gray-50 text-gray-400 hover:bg-gray-100' }} flex items-center justify-center transition">🛠️</a>
        
        <a href="/selesai" title="Selesai" class="w-12 h-12 rounded-2xl {{ request()->is('selesai*') ? 'bg-blue-600 text-white shadow-lg shadow-blue-200' : 'bg-gray-50 text-gray-400 hover:bg-gray-100' }} flex items-center justify-center transition">✅</a>
    </div>
</nav>
        <h1 class="text-3xl font-bold mb-8 text-blue-700 text-center uppercase tracking-wider italic">
            📡 NOC Service Control Center
        </h1>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
            <div class="bg-white p-6 rounded-xl shadow-sm border-l-4 border-red-500">
                <p class="text-gray-500 text-sm font-medium">Total Gangguan</p>
                <p class="text-2xl font-bold text-gray-800">{{ $totalGangguan }}</p>
            </div>
            <div class="bg-white p-6 rounded-xl shadow-sm border-l-4 border-purple-500">
                <p class="text-gray-500 text-sm font-medium">Total Maintenance</p>
                <p class="text-2xl font-bold text-gray-800">{{ $totalMaintenance }}</p>
            </div>
            <div class="bg-white p-6 rounded-xl shadow-sm border-l-4 border-green-500">
                <p class="text-gray-500 text-sm font-medium">Layanan Pulih</p>
                <p class="text-2xl font-bold text-gray-800">{{ $totalSelesai }}</p>
            </div>
        </div>

        <div class="bg-white p-8 rounded-2xl shadow-md mb-10">
            <h2 class="text-lg font-semibold mb-6 text-gray-700 border-b pb-2">Pilih Tools Generator</h2>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <a href="/gangguan" class="flex flex-col items-center p-4 bg-red-50 rounded-xl hover:bg-red-100 transition border border-red-200">
                    <span class="text-2xl mb-2">⚠️</span>
                    <span class="font-medium text-red-700">Gangguan</span>
                </a>
                <a href="/update" class="flex flex-col items-center p-4 bg-orange-50 rounded-xl hover:bg-orange-100 transition border border-orange-200">
                    <span class="text-2xl mb-2">⚡</span>
                    <span class="font-medium text-orange-700">Update</span>
                </a>
                <a href="/selesai" class="flex flex-col items-center p-4 bg-green-50 rounded-xl hover:bg-green-100 transition border border-green-200">
                    <span class="text-2xl mb-2">✅</span>
                    <span class="font-medium text-green-700">Selesai</span>
                </a>
                <a href="/maintenance" class="flex flex-col items-center p-4 bg-purple-50 rounded-xl hover:bg-purple-100 transition border border-purple-200">
                    <span class="text-2xl mb-2">🛠️</span>
                    <span class="font-medium text-purple-700">Maintenance</span>
                </a>
            </div>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow-md">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-lg font-semibold text-gray-700">Log Aktivitas Terakhir</h2>
                <a href="/history" class="text-blue-600 hover:underline text-sm font-medium">Lihat Semua →</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="text-gray-400 uppercase text-xs">
                        <tr>
                            <th class="py-2">Waktu</th>
                            <th>Wilayah</th>
                            <th>Tipe</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($latestLogs as $log)
                        <tr>
                            <td class="py-3 text-gray-500">{{ $log->created_at->format('H:i d/m/y') }}</td>
                            <td class="font-medium">{{ $log->wilayah }}</td>
                            <td>
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase
                                    {{ $log->tipe_layanan == 'Gangguan' ? 'bg-red-100 text-red-600' : 'bg-blue-100 text-blue-600' }}">
                                    {{ $log->tipe_layanan }}
                                </span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>