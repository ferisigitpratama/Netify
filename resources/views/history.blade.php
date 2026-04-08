<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>History Gangguan ISP</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-6">
    <div class="max-w-6xl mx-auto">
        
        <div class="flex gap-3 mb-5 justify-center">
            <a href="/" class="bg-blue-100 px-3 py-1 rounded">Kembali ke Generator</a>
        </div>

        <div class="bg-white p-6 rounded-xl shadow-lg">
            <h1 class="text-2xl font-bold mb-6 text-gray-800 flex items-center gap-2">
                📊 History & Analisis Gangguan
            </h1>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-800 text-white">
                            <th class="p-3 border">Waktu Input</th>
                            <th class="p-3 border">Wilayah</th>
                            <th class="p-3 border">Tipe</th>
                            <th class="p-3 border">Penyebab / Aktivitas</th>
                            <th class="p-3 border">Mulai</th>
                            <th class="p-3 border">Selesai</th>
                            <th class="p-3 border">Durasi (Menit)</th>
                        </tr>
                    </thead>
                    <tbody class="text-gray-700">
                        @forelse($data as $item)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="p-3 border text-xs">{{ $item->created_at->format('d/m/y H:i') }}</td>
                            <td class="p-3 border font-semibold text-blue-600">{{ $item->wilayah }}</td>
                            <td class="p-3 border text-center">
                                <span class="px-2 py-1 rounded text-xs font-bold 
                                    {{ $item->tipe_layanan == 'Gangguan' ? 'bg-red-100 text-red-700' : 'bg-purple-100 text-purple-700' }}">
                                    {{ $item->tipe_layanan }}
                                </span>
                            </td>
                            <td class="p-3 border">{{ $item->penyebab }}</td>
                            <td class="p-3 border text-xs">{{ $item->waktu_mulai ?? '-' }}</td>
                            <td class="p-3 border text-xs">{{ $item->waktu_selesai ?? '-' }}</td>
                            <td class="p-3 border font-mono text-center">{{ $item->durasi_menit ?? '0' }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="p-5 text-center text-gray-500 italic">Belum ada data history.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>