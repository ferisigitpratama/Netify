<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Gangguan Selesai</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 p-6">

<div class="max-w-3xl mx-auto">

    <!-- MENU -->
    <!-- <div class="flex gap-3 mb-5 justify-center">
        <a href="/" class="bg-red-200 px-3 py-1 rounded">Gangguan</a>
        <a href="/update" class="bg-orange-200 px-3 py-1 rounded">Update</a>
        <a href="/selesai" class="bg-green-300 px-3 py-1 rounded">Selesai</a>
        <a href="/maintenance" class="bg-purple-200 px-3 py-1 rounded">Maintenance</a>
    </div> -->

    <h1 class="text-xl font-bold mb-4 text-center">
        ✅ Gangguan Selesai
    </h1>

    <!-- FORM -->
    <form method="POST" action="/selesai" class="bg-white p-5 rounded shadow">
        @csrf

        <label class="block mb-1 text-sm font-semibold text-gray-700">Pilih Gangguan Aktif:</label>
    <select name="history_id" class="w-full mb-4 p-2 border rounded shadow-sm bg-white" required>
        <option value="">-- Pilih Gangguan Yang Akan Diselesaikan --</option>
        @foreach($gangguanAktif as $g)
            <option value="{{ $g->id }}">
                {{ $g->wilayah }} (Mulai: {{ \Carbon\Carbon::parse($g->waktu_mulai)->format('d/m H:i') }})
            </option>
        @endforeach
    </select>

        <input name="wilayah" placeholder="Wilayah" class="w-full border p-2 mb-2" required>
        <!--<input type="datetime-local" name="startdate" class="w-full mb-2 p-2 border rounded">
        <input type="datetime-local" name="enddate" class="w-full mb-2 p-2 border rounded"> -->

        <input type="text" 
        name="startdate" 
        placeholder="Start Date/Time" 
        onfocus="(this.type='datetime-local'); this.showPicker()" 
        onblur="if(!this.value) this.type='text'"
        class="w-full mb-2 p-2 border rounded cursor-pointer" 
        required>

        <input type="text" 
        name="enddate" 
        placeholder="End Date/Time" 
        onfocus="(this.type='datetime-local'); this.showPicker()" 
        onblur="if(!this.value) this.type='text'"
        class="w-full mb-2 p-2 border rounded cursor-pointer" 
        required>

        <input name="root_cause" placeholder="Root Cause" class="w-full mb-2 p-2 border rounded">
        <input name="action" placeholder="Action" class="w-full mb-2 p-2 border rounded">

        <input name="root_cause" placeholder="Penyebab (Root Cause)" value="{{ $root_cause ?? '' }}" class="w-full mb-2 p-2 border rounded" required>
        <input name="action" placeholder="Tindakan (Action)" value="{{ $action ?? '' }}" class="w-full mb-2 p-2 border rounded" required>

        <textarea name="kendala" placeholder="Kendala Lapangan (Hujan, Akses Lokasi, Listrik, dll) - Isi '-' jika tidak ada" class="w-full mb-2 p-2 border rounded" rows="2">{{ $kendala ?? '' }}</textarea>
        

        <button class="bg-green-600 text-white px-4 py-2 w-full rounded">
            Generate Selesai
        </button>
    </form>

    @if(isset($wilayah))

    <div class="mt-6">

        <!-- CAPTURE -->
        <div id="capture" class="bg-white p-6 w-[500px] mx-auto rounded-xl shadow">

            <!-- HEADER -->
            <div class="text-center mb-4">
                <h2 class="font-bold text-lg text-green-600">
                    PT INDONESIA TRANS NETWORK
                </h2>
                <p class="text-xs text-gray-500">
                    GANGGUAN LAYANAN SELESAI
                </p>
            </div>

            <!-- CONTENT -->
            <div class="text-sm text-gray-700">

                <p class="mb-3 font-semibold">Dear Valued Customer,</p>

                <p class="mb-3">
                    Layanan internet di wilayah 
                    <span class="font-bold text-green-600">
                        {{ strtoupper($wilayah) }}
                    </span> telah kembali normal setelah dilakukan perbaikan oleh tim kami.
                </p>

                <!-- BOX DETAIL -->

                <div class="bg-gray-100 border border-gray-200 rounded-lg p-4 mb-4">
                    <div class="grid grid-cols-3 gap-y-2 gap-x-4 text-sm">

                        <span class="font-semibold text-gray-600">Start Date/Time</span>
                        <span class="col-span-2 text-gray-800 font-medium">: {{ \Carbon\Carbon::parse(request('start'))->translatedFormat('d F Y H:i') }} WIB</span>

                        <span class="font-semibold text-gray-600">End Date/Time</span>
                        <span class="col-span-2 text-gray-800 font-medium">: {{ \Carbon\Carbon::parse(request('end'))->translatedFormat('d F Y H:i') }} WIB</span>

                        <span class="font-semibold text-gray-600">Root Cause</span>
                        <span class="col-span-2 text-gray-800 font-medium">: {{ request('root_cause') }}</span>

                        <span class="font-semibold text-gray-600">Action</span>
                        <span class="col-span-2 text-gray-800 font-medium">: {{ request('action') }}</span>

                    </div>
                </div>

                <p>
                    Terima kasih atas kesediaannya dalam menunggu.
                </p>

                <!-- FOOTER -->
                <div class="mt-4 border-t pt-3 text-xs text-gray-600">
                    <p>Hormat kami,</p>
                    <p class="font-semibold">NOC PT Indonesia Trans Network</p>
                    <p>☎️ (0721) 5607161</p>
                    <p>📧 cs@itn.net.id</p>
                    <p>📱 +62 812 7909 2501 (WhatsApp)</p>
                </div>

            </div>

        </div>

        <!-- DOWNLOAD -->
        <div class="mt-4 flex justify-center">
            <button onclick="downloadImage()"
                class="bg-purple-600 text-white px-4 py-2 rounded">
                Download Gambar
            </button>
        </div>

        <!-- TEXT -->
        <div class="mt-4">
    <textarea id="textCopy" class="w-full p-3 border rounded font-mono" rows="10">{{ $text }}</textarea>

    <button onclick="copyText()" 
        class="mt-2 bg-green-600 text-white px-4 py-2 rounded w-full hover:bg-green-700">
        Copy Text
    </button>
</div>

    </div>

    @endif

</div>

<script src="https://html2canvas.hertzen.com/dist/html2canvas.min.js"></script>

<script>
function downloadImage() {
    html2canvas(document.getElementById("capture"), {
        scale: 2,
        backgroundColor: "#ffffff"
    }).then(canvas => {
        let link = document.createElement("a");
        link.download = "selesai.png";
        link.href = canvas.toDataURL();
        link.click();
    });
}

function copyText() {
    let textArea = document.getElementById("textCopy");
    textArea.select();
    textArea.setSelectionRange(0, 99999);

    document.execCommand("copy");

    alert("Text berhasil di-copy!");
}
</script>

</body>
</html>