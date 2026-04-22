<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Gangguan Selesai - Netify</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="icon" href="{{ asset('favicon.png') }}" type="image/png">
</head>

<body class="bg-gray-100 p-6">

<div class="max-w-3xl mx-auto">

<div class="fixed top-0 left-0 h-screen w-20 flex flex-col items-center py-8 bg-white/80 backdrop-blur-xl border-r border-gray-100 shadow-sm z-50">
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

    <h1 class="text-xl font-bold mb-4 text-center text-green-600">✅ Gangguan Selesai</h1>

    <form method="POST" action="/selesai" class="bg-white p-5 rounded shadow">
        @csrf

        <label class="block mb-1 text-sm font-semibold text-gray-700">Pilih Gangguan Aktif:</label>
        <select id="incidentSelect" name="history_id" class="w-full mb-4 p-2 border rounded shadow-sm bg-white" onchange="autoFill()" required>
            <option value="">-- Pilih Gangguan untuk Diselesaikan --</option>
            @foreach($gangguanAktif as $g)
                <option value="{{ $g->id }}" 
                    data-wilayah="{{ $g->wilayah }}" 
                    data-start="{{ \Carbon\Carbon::parse($g->waktu_mulai)->format('Y-m-d\TH:i') }}"
                    data-root="{{ $g->penyebab }}">
                    {{ $g->wilayah }} ({{ \Carbon\Carbon::parse($g->waktu_mulai)->format('d/m H:i') }})
                </option>
            @endforeach
        </select>

        <input id="inputWilayah" name="wilayah" placeholder="Wilayah" class="w-full border p-2 mb-2 rounded" value="{{ $wilayah ?? '' }}" required>
        
        <input id="inputStart" type="text" name="startdate" placeholder="Start Date/Time" 
            onfocus="(this.type='datetime-local'); this.showPicker()" 
            class="w-full mb-2 p-2 border rounded cursor-pointer" value="{{ $startdate_raw ?? '' }}" required>

        <input type="text" name="enddate" placeholder="End Date/Time" 
            onfocus="(this.type='datetime-local'); this.showPicker()" 
            class="w-full mb-2 p-2 border rounded cursor-pointer" required>

        <input id="inputRoot" name="root_cause" placeholder="Penyebab (Root Cause)" value="{{ $root_cause ?? '' }}" class="w-full mb-2 p-2 border rounded" required>
        <input name="action" placeholder="Tindakan (Action)" value="{{ $action ?? '' }}" class="w-full mb-2 p-2 border rounded" required>
        <textarea name="kendala" placeholder="Kendala Lapangan (Isi '-' jika tidak ada)" class="w-full mb-2 p-2 border rounded" rows="2">{{ $kendala ?? '' }}</textarea>
        
        <button class="bg-green-600 text-white px-4 py-2 w-full rounded hover:bg-green-700">Generate Selesai</button>
    </form>

    @if(isset($wilayah))
    <div class="mt-6">
        <div id="capture" class="bg-white p-6 w-[500px] mx-auto rounded-xl shadow">
            <div class="text-center mb-4 border-b pb-2">
                <h2 class="font-bold text-lg text-green-600">PT INDONESIA TRANS NETWORK</h2>
                <p class="text-xs text-gray-500">GANGGUAN LAYANAN SELESAI</p>
            </div>
            <div class="text-sm text-gray-700">
                <p class="mb-3 font-semibold">Dear Valued Customer,</p>
                <p class="mb-3">Layanan internet di wilayah <span class="font-bold text-green-600">{{ strtoupper($wilayah) }}</span> telah kembali normal.</p>
                <div class="bg-gray-100 border border-gray-200 rounded-lg p-4 mb-4">
                    <div class="grid grid-cols-3 gap-y-2 gap-x-4 text-sm">
                        <span class="font-semibold text-gray-600">Start Date/Time</span>
                        <span class="col-span-2 text-gray-800 font-medium">: {{ $startdate }} WIB</span>
                        <span class="font-semibold text-gray-600">End Date/Time</span>
                        <span class="col-span-2 text-gray-800 font-medium">: {{ $enddate }} WIB</span>
                        <span class="font-semibold text-gray-600">Root Cause</span>
                        <span class="col-span-2 text-gray-800 font-medium">: {{ $root_cause }}</span>
                        <span class="font-semibold text-gray-600">Action</span>
                        <span class="col-span-2 text-gray-800 font-medium">: {{ $action }}</span>
                    </div>
                </div>
                <div class="mt-4 border-t pt-3 text-xs text-gray-600">
                    <p>Hormat kami, <b>NOC PT Indonesia Trans Network</b></p>
                    <p>☎️ (0721) 5607161 | 📧 cs@itn.net.id</p>
                </div>
            </div>
        </div>

        <div class="mt-4 flex flex-col gap-2">
            <button onclick="downloadImage()" class="bg-purple-600 text-white px-4 py-2 rounded">Download Gambar</button>
            <textarea id="textCopy" class="w-full p-3 border rounded font-mono" rows="8">{{ $text }}</textarea>
            <button onclick="copyText()" class="bg-green-600 text-white px-4 py-2 rounded">Copy Text</button>
        </div>
    </div>
    @endif
</div>

<script src="https://html2canvas.hertzen.com/dist/html2canvas.min.js"></script>
<script>
    function autoFill() {
        let select = document.getElementById('incidentSelect');
        let selectedOption = select.options[select.selectedIndex];
        if (select.value !== "") {
            document.getElementById('inputWilayah').value = selectedOption.getAttribute('data-wilayah');
            document.getElementById('inputStart').value = selectedOption.getAttribute('data-start');
            document.getElementById('inputRoot').value = selectedOption.getAttribute('data-root');
        }
    }

    function downloadImage() {
        html2canvas(document.getElementById("capture"), { scale: 2, backgroundColor: "#ffffff" }).then(canvas => {
            let link = document.createElement("a");
            link.download = "selesai-{{ $wilayah ?? 'gangguan' }}.png";
            link.href = canvas.toDataURL();
            link.click();
        });
    }

    function copyText() {
        let textArea = document.getElementById("textCopy");
        textArea.select();
        document.execCommand("copy");
        alert("Text berhasil di-copy!");
    }
</script>

</body>
</html>