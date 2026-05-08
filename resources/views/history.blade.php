<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>netify - History & Analytics</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-gray-50 p-4 md:p-8">

    <!-- MENU -->
    <!-- <div class="flex gap-3 mb-5 justify-center">
    <a href="/" class="bg-blue-100 px-3 py-1 rounded">HOME 🏠</a> -->
    <div class="fixed top-0 left-0 h-screen w-20 flex flex-col items-center py-8 bg-white/80 backdrop-blur-xl border-r border-gray-100 shadow-sm z-50">
        <nav class="fixed top-0 left-0 h-screen w-20 flex flex-col items-center py-8 bg-white shadow-xl z-50 border-r border-gray-100">
            <div class="mb-10 font-black text-blue-600 text-xl tracking-tighter">n.</div>
    
            <div class="flex flex-col gap-6">
                <a href="/" title="Dashboard" class="w-12 h-12 rounded-2xl {{ request()->is('/') ? 'bg-blue-600 text-white shadow-lg shadow-blue-200' : 'bg-gray-50 text-gray-400 hover:bg-gray-100' }} flex items-center justify-center transition">🏠</a>
                <a href="/history" title="Riwayat" class="w-12 h-12 rounded-2xl {{ request()->is('history*') ? 'bg-blue-600 text-white shadow-lg shadow-blue-200' : 'bg-gray-50 text-gray-400 hover:bg-gray-100' }} flex items-center justify-center transition">📊</a>
                <a href="/maintenance" title="Maintenance" class="w-12 h-12 rounded-2xl {{ request()->is('maintenance*') ? 'bg-blue-600 text-white shadow-lg shadow-blue-200' : 'bg-gray-50 text-gray-400 hover:bg-gray-100' }} flex items-center justify-center transition">🛠️</a>
                <a href="/selesai" title="Selesai" class="w-12 h-12 rounded-2xl {{ request()->is('selesai*') ? 'bg-blue-600 text-white shadow-lg shadow-blue-200' : 'bg-gray-50 text-gray-400 hover:bg-gray-100' }} flex items-center justify-center transition">✅</a>
                <a href="/rekap" title="Rekapitulasi" class="w-12 h-12 rounded-2xl {{ request()->is('rekap*') ? 'bg-blue-600 text-white shadow-lg shadow-blue-200' : 'bg-gray-50 text-gray-400 hover:bg-gray-100' }} flex items-center justify-center transition">📊</a>
            </div>
        </nav>
    </div>
</div>

<div class="ml-20 max-w-3xl mx-auto py-10 px-6">
    </div>

    <div class="max-w-6xl mx-auto">
        
        <div class="flex flex-col md:flex-row justify-between items-center mb-8 gap-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-800 flex items-center gap-2">
                    <i class="fas fa-history text-blue-600"></i> Network Incident History
                </h1>
                <p class="text-sm text-gray-500">Monitoring and analytics for ISP infrastructure</p>
            </div>
            <div class="flex gap-2">
                <a href="/" class="bg-white border border-gray-300 px-4 py-2 rounded-lg text-sm hover:bg-gray-50 transition">
                    <i class="fas fa-plus-circle mr-1"></i> New Incident
                </a>
                <a href="/selesai" class="bg-green-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-green-700 transition">
                    <i class="fas fa-check-double mr-1"></i> Close Incident
                </a>
            </div>
        </div>

        @if(session('success'))
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded shadow-sm flex justify-between items-center">
                <span><i class="fas fa-check-circle mr-2"></i> {{ session('success') }}</span>
                <button onclick="this.parentElement.remove()" class="text-green-700">&times;</button>
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded shadow-sm flex justify-between items-center">
                <span><i class="fas fa-exclamation-triangle mr-2"></i> {{ session('error') }}</span>
                <button onclick="this.parentElement.remove()" class="text-red-700">&times;</button>
            </div>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">
            <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100">
                <p class="text-gray-500 text-xs uppercase font-bold tracking-wider">Total incidents</p>
                <h3 class="text-3xl font-bold text-gray-800">{{ $histories->count() }}</h3>
            </div>
            <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100">
                <p class="text-gray-500 text-xs uppercase font-bold tracking-wider">Active (Open)</p>
                <h3 class="text-3xl font-bold text-red-600">{{ $histories->whereNull('waktu_selesai')->count() }}</h3>
            </div>
            <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100">
                <p class="text-gray-500 text-xs uppercase font-bold tracking-wider">Resolved</p>
                <h3 class="text-3xl font-bold text-green-600">{{ $histories->whereNotNull('waktu_selesai')->count() }}</h3>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-800 text-white text-xs uppercase tracking-wider">
                            <th class="p-4 font-semibold">Type</th>
                            <th class="p-4 font-semibold">Area / Customer</th>
                            <th class="p-4 font-semibold text-center">Start Date</th>
                            <th class="p-4 font-semibold text-center">Duration</th>
                            <th class="p-4 font-semibold text-center">Status</th>
                            <th class="p-4 font-semibold text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody class="text-gray-700 text-sm">
                        @forelse($histories as $item)
                        <tr class="border-b hover:bg-gray-50 transition">
                            <td class="p-4">
                                <span class="px-2 py-1 rounded-md text-[10px] font-bold uppercase 
                                    {{ $item->tipe_layanan == 'Maintenance' ? 'bg-purple-100 text-purple-700' : 'bg-red-100 text-red-700' }}">
                                    {{ $item->tipe_layanan }}
                                </span>
                            </td>
                            <td class="p-4 font-medium">
                                {{ $item->wilayah }}
                                <p class="text-[10px] text-gray-400 mt-1 truncate max-w-[200px]">{{ $item->penyebab ?? '-' }}</p>
                            </td>
                            <td class="p-4 text-center text-gray-500 font-mono text-xs">
                                {{ \Carbon\Carbon::parse($item->waktu_mulai)->format('d/m/y H:i') }}
                            </td>
                            <td class="p-4 text-center">
                                @if($item->waktu_selesai)
                                    <span class="font-bold {{ $item->durasi_menit > 180 ? 'text-red-600' : 'text-gray-700' }}">
                                        {{ $item->durasi_menit }} <small>Min</small>
                                    </span>
                                @else
                                    <span class="text-gray-300 italic text-xs">In Progress</span>
                                @endif
                            </td>
                            <td class="p-4 text-center">
                                @if($item->waktu_selesai)
                                    <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-[10px] font-bold">
                                        <i class="fas fa-check mr-1"></i> CLOSED
                                    </span>
                                @else
                                    <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-[10px] font-bold animate-pulse">
                                        <i class="fas fa-clock mr-1"></i> OPEN
                                    </span>
                                @endif
                            </td>
                            <td class="p-4 text-center">
                                <div class="flex justify-center gap-2">
                                    @if(!$item->waktu_selesai)
                                        <a href="{{ route('history.edit', $item->id) }}" 
                                           class="text-blue-500 hover:text-blue-700 p-1 px-2 border border-blue-200 rounded hover:bg-blue-50 transition"
                                           title="Edit Data">
                                            <i class="fas fa-edit text-xs"></i>
                                        </a>

                                        <form action="{{ route('history.destroy', $item->id) }}" method="POST" 
                                              onsubmit="return confirm('Apakah Anda yakin ingin menghapus data yang masih aktif ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" 
                                                    class="text-red-500 hover:text-red-700 p-1 px-2 border border-red-200 rounded hover:bg-red-50 transition"
                                                    title="Hapus Data">
                                                <i class="fas fa-trash-alt text-xs"></i>
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-gray-300 text-[10px] italic">
                                            <i class="fas fa-lock"></i> Locked
                                        </span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="p-10 text-center text-gray-400 italic">
                                <i class="fas fa-inbox text-4xl mb-3 block"></i>
                                Belum ada riwayat gangguan tercatat.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <footer class="mt-8 text-center text-gray-400 text-[10px]">
            &copy; 2026 <b>netify</b> by ITN NOC Team. All rights reserved.
        </footer>

    </div>

</body>
</html>