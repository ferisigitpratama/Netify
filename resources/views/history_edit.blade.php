<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit History - netify</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-10">

    <!-- MENU -->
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
</div>

<div class="ml-20 max-w-3xl mx-auto py-10 px-6">
    </div>

    <div class="max-w-2xl mx-auto bg-white p-6 rounded shadow">
        <h2 class="text-xl font-bold mb-4">Edit Data: {{ $item->wilayah }}</h2>
        
        <form action="{{ route('history.update', $item->id) }}" method="POST">
            @csrf
            @method('PUT')

            <label class="block text-sm font-bold mb-1">Wilayah / Custom</label>
            <input name="wilayah" value="{{ $item->wilayah }}" class="w-full border p-2 mb-4 rounded">

            <label class="block text-sm font-bold mb-1">Waktu Mulai</label>
            <input name="waktu_mulai" value="{{ $item->waktu_mulai }}" class="w-full border p-2 mb-4 rounded">

            <label class="block text-sm font-bold mb-1">Penyebab</label>
            <textarea name="penyebab" class="w-full border p-2 mb-4 rounded">{{ $item->penyebab }}</textarea>

            <div class="flex gap-2">
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Simpan</button>
                <a href="/history" class="bg-gray-400 text-white px-4 py-2 rounded">Batal</a>
            </div>
        </form>
    </div>
</body>
</html>