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

    <div class="ml-20 max-w-3xl mx-auto py-10 px-6">
        <h1 class="text-xl font-bold mb-4 text-center">📡 Generator Gangguan ISP</h1>

        <form method="POST" action="/generate" class="bg-white p-5 rounded shadow">
            @csrf

            <input name="wilayah" value="{{ request('wilayah') }}" placeholder="Wilayah" class="w-full border p-2 mb-2 rounded" required>
            <input name="reason" value="{{ request('reason') }}" placeholder="Penyebab" class="w-full border p-2 mb-2 rounded" required>
            <input name="impact" value="{{ request('impact') }}" placeholder="Dampak" class="w-full border p-2 mb-2 rounded" required>
            
            <input type="text" 
                name="waktu" 
                value="{{ request('waktu') }}"
                placeholder="Start Date/Time" 
                onfocus="(this.type='datetime-local'); this.showPicker()" 
                onblur="if(!this.value) this.type='text'"
                class="w-full mb-2 p-2 border rounded cursor-pointer" 
                required>

            <select name="status" id="status" onchange="toggleOther()" class="w-full border p-2 mb-3 rounded">
                <option value="">-- Pilih Status --</option>
                <option {{ request('status') == 'Sedang Dalam Eskalasi Team Terkait' ? 'selected' : '' }}>Sedang Dalam Eskalasi Team Terkait</option>
                <option {{ request('status') == 'Sedang Dalam Penanganan' ? 'selected' : '' }}>Sedang Dalam Penanganan</option>
                <option value="lainnya" {{ request('status') == 'lainnya' ? 'selected' : '' }}>Lain-lain</option>
            </select>

            <input type="text" name="status_lainnya" id="status_lainnya" 
                value="{{ request('status_lainnya') }}"
                placeholder="Masukkan status lain..." 
                class="w-full border p-2 mb-3 rounded {{ request('status') == 'lainnya' ? '' : 'hidden' }}">

            <div class="flex gap-2">
                <button type="submit" name="action" value="generate" class="flex-1 bg-blue-600 text-white p-2 rounded hover:bg-blue-700">Preview</button>
                <button type="button" onclick="window.location.href='/generate'" class="bg-gray-400 text-white px-4 py-2 rounded hover:bg-gray-500">Clear</button>
                <button type="submit" name="action" value="simpan" class="flex-1 bg-red-600 text-white p-2 rounded hover:bg-red-700 font-bold">📢 Simpan</button>
            </div>
        </form>

        @if(isset($text))
            @php
                $statusDisplay = $status; 
                $statusLower = strtolower($statusDisplay);
                $color = str_contains($statusLower, 'invest') ? 'bg-yellow-100 text-yellow-700' : (str_contains($statusLower, 'tangan') || str_contains($statusLower, 'proses') ? 'bg-blue-100 text-blue-700' : 'bg-gray-100 text-gray-700');
            @endphp

            <div class="mt-6">
                <div id="capture" class="bg-white p-6 w-[500px] mx-auto rounded-xl shadow">
                    <div class="text-center mb-4"><h2 class="font-bold text-lg text-blue-600">PT INDONESIA TRANS NETWORK</h2><p class="text-sm text-gray-500">INFORMASI GANGGUAN LAYANAN</p></div>
                    <div class="text-sm text-gray-700">
                        <p class="mb-3 font-semibold">Dear Valued Customer,</p>
                        <p class="mb-3">Kami mohon maaf, saat ini terjadi gangguan layanan internet di wilayah <span class="font-bold text-blue-600">{{ strtoupper(request('wilayah')) }}</span>.</p>
                        <div class="bg-gray-50 border rounded-lg p-4 mb-3">
                            <div class="grid grid-cols-3 gap-2 text-sm">
                                <span class="font-medium">Penyebab</span><span class="col-span-2">: {{ request('reason') }}</span>
                                <span class="font-medium">Waktu</span><span class="col-span-2">: {{ \Carbon\Carbon::parse(request('waktu'))->translatedFormat('d F Y H:i') }} WIB</span>
                                <span class="font-medium">Dampak</span><span class="col-span-2">: {{ request('impact') }}</span>
                                <span class="font-medium">Status</span><span class="col-span-2">: <span class="{{ $color }} px-2 py-1 rounded">{{ $statusDisplay }}</span></span>
                            </div>
                        </div>
                        <p>Demikian informasi ini disampaikan, terima kasih.</p>
                        <div class="mt-4 border-t pt-3 text-xs text-gray-600">
                            <p>Hormat kami, <b>NOC PT Indonesia Trans Network</b> | ☎️ (0721) 5607161 | 📱 +62 812 7909 2501</p>
                        </div>
                    </div>
                </div>
                <div class="mt-4 flex justify-center"><button onclick="downloadImage()" class="bg-purple-600 text-white px-4 py-2 rounded">Download Gambar</button></div>
                <div class="mt-4"><textarea id="textCopy" class="w-full p-3 border rounded font-mono" rows="8">{{ $text }}</textarea><button onclick="copyText()" class="mt-2 bg-green-600 text-white px-4 py-2 rounded w-full">Copy Text</button></div>
            </div>
        @endif
    </div>
</div>

<script>
    function toggleOther() {
        let status = document.getElementById("status").value;
        let input = document.getElementById("status_lainnya");
        if (status === "lainnya") { input.classList.remove('hidden'); input.focus(); } 
        else { input.classList.add('hidden'); input.value = ""; }
    }
    function downloadImage() {
        // Panggil library html2canvas Anda di sini
        alert("Fungsi download aktif");
    }
    function copyText() {
        let t = document.getElementById("textCopy"); t.select(); document.execCommand("copy"); alert("Teks disalin!");
    }
</script>

</body>
</html>