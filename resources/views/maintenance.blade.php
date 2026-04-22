 <!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>netify - Maintenance</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <script src="https://cdn.tailwindcss.com"></script>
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

    <h1 class="text-xl font-bold mb-4 text-center text-purple-700">
        🛠 Urgent Maintenance
    </h1>

    <form method="POST" action="{{ route('maintenance.generate') }}" class="bg-white p-5 rounded shadow">
        @csrf

        <div class="grid grid-cols-2 gap-2 mb-2">
            <input name="customer" placeholder="Customer Name" class="border p-2 rounded" required value="{{ $customer ?? '' }}">
            <input name="customerid" placeholder="Customer ID" class="border p-2 rounded" required value="{{ $customerid ?? '' }}">
        </div>

        <div class="grid grid-cols-2 gap-2 mb-2">
            <div>
                <label class="text-xs text-gray-500">Start Date/Time</label>
                <!--<input type="datetime-local" name="start" class="w-full border p-2 rounded" required value="{{ $start_raw ?? '' }}"> -->
                <input type="text" 
                    name="start" 
                    placeholder="Start Date/Time" 
                    onfocus="(this.type='datetime-local'); this.showPicker()" 
                    onblur="if(!this.value) this.type='text'"
                    class="w-full mb-2 p-2 border rounded cursor-pointer" 
                    required>
            </div>
            <div>
                <label class="text-xs text-gray-500">End Date/Time</label>
                <!--<input type="datetime-local" name="end" class="w-full border p-2 rounded" required value="{{ $end_raw ?? '' }}"> -->
                <input type="text" 
                    name="end" 
                    placeholder="End Date/Time" 
                    onfocus="(this.type='datetime-local'); this.showPicker()" 
                    onblur="if(!this.value) this.type='text'"
                    class="w-full mb-2 p-2 border rounded cursor-pointer" 
                    required>

            </div>
        </div>

        <input name="impact" placeholder="Impact (e.g. Downtime Service)" class="w-full border p-2 mb-2 rounded" required value="{{ $impact ?? '' }}">
        <input name="downtime" placeholder="Estimated Downtime (e.g. 30 Minutes)" class="w-full border p-2 mb-2 rounded" required value="{{ $downtime ?? '' }}">
        
        <textarea name="activity" placeholder="Activity Description" class="w-full border p-2 mb-4 rounded" rows="3" required>{{ $activity ?? '' }}</textarea>

        <div class="flex gap-2">
            <button type="submit" name="action" value="generate" class="flex-1 bg-gray-600 text-white p-2 rounded hover:bg-gray-700">
                Preview
            </button>
            <button type="submit" name="action" value="simpan" class="flex-1 bg-purple-600 text-white p-2 rounded font-bold hover:bg-purple-700">
                📢 Simpan & Generate
            </button>
        </div>
    </form>

    @if(isset($text))
    <div class="mt-6">
        <div id="capture" class="bg-white p-6 w-[500px] mx-auto rounded-xl shadow">
            <div class="text-center mb-4 border-b pb-3">
                <h2 class="font-bold text-lg text-purple-600">PT INDONESIA TRANS NETWORK</h2>
                <p class="text-xs text-gray-500 italic">URGENT MAINTENANCE NOTICE</p>
            </div>

            <div class="text-sm text-gray-700">
                <p class="mb-3">Dear Valued Customer,</p>
                <p class="mb-3 text-justify">Kami informasikan bahwa akan dilakukan <b>Urgent Maintenance</b> untuk meningkatkan kualitas layanan di wilayah Anda.</p>

                <div class="bg-purple-50 border border-purple-100 rounded-lg p-4 mb-4">
                    <div class="grid grid-cols-3 gap-y-1 text-xs">
                        <span class="text-gray-500">Customer</span>
                        <span class="col-span-2 font-semibold">: {{ $customer }}</span>
                        
                        <span class="text-gray-500">Start</span>
                        <span class="col-span-2">: {{ \Carbon\Carbon::parse(request('start'))->translatedFormat('d F Y H:i') }} WIB</span>
                        
                        <span class="text-gray-500">End</span>
                        <span class="col-span-2 font-semibold">: {{ \Carbon\Carbon::parse(request('end'))->translatedFormat('d F Y H:i') }} WIB</span>
                        
                        <span class="text-gray-500">Impact</span>
                        <span class="col-span-2 font-semibold text-red-600">: {{ $impact }}</span>
                        
                        <span class="text-gray-500">Activity</span>
                        <span class="col-span-2 font-semibold">: {{ $activity }}</span>
                    </div>
                </div>

                <p class="text-xs text-gray-500 mt-4 border-t pt-2 italic">Hormat kami, NOC PT ITN</p>
            </div>
        </div>

        <div class="mt-4 flex flex-col gap-2">
            <button onclick="downloadImage()" class="bg-blue-600 text-white p-2 rounded">Download Gambar</button>
            <textarea id="textCopy" class="w-full p-3 border rounded font-mono text-xs" rows="8">{{ $text }}</textarea>
            <button onclick="copyText()" class="bg-green-600 text-white p-2 rounded">Copy Text WhatsApp</button>
        </div>
    </div>
    @endif
</div>

<script src="https://html2canvas.hertzen.com/dist/html2canvas.min.js"></script>
<script>
    function downloadImage() {
        html2canvas(document.getElementById("capture"), { scale: 2 }).then(canvas => {
            let link = document.createElement("a");
            link.download = "maintenance-{{ $customer ?? 'notice' }}.png";
            link.href = canvas.toDataURL();
            link.click();
        });
    }

    function copyText() {
        let textArea = document.getElementById("textCopy");
        textArea.select();
        document.execCommand("copy");
        alert("Text berhasil disalin!");
    }
</script>

</body>
</html>