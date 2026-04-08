<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Generator Gangguan ISP</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 p-6">

<div class="max-w-3xl mx-auto">

    <!-- MENU -->
    <!--<div class="flex gap-3 mb-5 justify-center">
        <a href="/" class="bg-red-200 px-3 py-1 rounded">Gangguan</a>
        <a href="/update" class="bg-orange-200 px-3 py-1 rounded">Update</a>
        <a href="/selesai" class="bg-green-300 px-3 py-1 rounded">Selesai</a>
        <a href="/maintenance" class="bg-purple-200 px-3 py-1 rounded">Maintenance</a>
    </div> -->

    <h1 class="text-xl font-bold mb-4 text-center">
        📡 Generator Gangguan ISP
    </h1>

    <!-- FORM -->
    <form method="POST" action="/generate" class="bg-white p-5 rounded shadow">
        @csrf

        <input name="wilayah" placeholder="Wilayah" class="w-full border p-2 mb-2" required>
        <input name="reason" placeholder="Penyebab" class="w-full border p-2 mb-2" required>
        <input name="impact" placeholder="Dampak" class="w-full border p-2 mb-2" required>
        <!-- <input type="datetime-local" name="waktu" class="w-full border p-2 mb-2" required> -->

        <input type="text" 
        name="waktu" 
        placeholder="Start Date/Time" 
        onfocus="(this.type='datetime-local'); this.showPicker()" 
        onblur="if(!this.value) this.type='text'"
        class="w-full mb-2 p-2 border rounded cursor-pointer" 
        required>
        <select name="status" id="status" onchange="toggleOther()" class="w-full border p-2 mb-3 rounded">
            <option value="">-- Pilih Status --</option>
            <option>Sedang Dalam Eskalasi Team Terkait</option>
            <option>Sedang Dalam Penanganan</option>
            <option value="lainnya">Lain-lain</option>
        </select>

        <input type="text" name="status_lainnya" id="status_lainnya" 
            placeholder="Masukkan status lain..." 
            class="w-full border p-2 mb-3 rounded" 
            style="display: none;">

        <script>
            function toggleOther() {
            let status = document.getElementById("status").value;
            let input = document.getElementById("status_lainnya");

        // Jika value di atas sudah 'lainnya', maka kondisi ini akan jalan
        if (status === "lainnya") {
            input.style.display = "block";
        } else {
            input.style.display = "none";
            input.value = "";
        }
        }
        </script>

        <div class="flex gap-2">
            <button type="submit" name="action" value="generate" class="flex-1 bg-blue-600 text-white p-2 rounded hover:bg-blue-700">
            Preview Template
            </button>

            <button type="submit" name="action" value="simpan" class="flex-1 bg-red-600 text-white p-2 rounded hover:bg-red-700 font-bold">
            📢 Kirim ke Antrian (Simpan)
            </button>
        </div>
    </form>

        <script>
        function toggleOther() {
            let status = document.getElementById("status").value;
            let input = document.getElementById("status_lainnya");

            if (status === "lainnya") {
                input.style.display = "block";
                input.focus(); // auto fokus biar enak
            } else {
                input.style.display = "none";
                input.value = "";
            }
        }
    </script>

    @if(isset($text))

@php
$statusDisplay = $status; 
$statusLower = strtolower($statusDisplay);

if (str_contains($statusLower, 'invest')) {
    $color = 'bg-yellow-100 text-yellow-700';
} elseif (str_contains($statusLower, 'tangan') || str_contains($statusLower, 'proses')) {
    $color = 'bg-blue-100 text-blue-700';
} else {
    $color = 'bg-gray-100 text-gray-700';
}
@endphp

    <!-- HASIL -->
    <div class="mt-6">

        <div id="capture" class="bg-white p-6 w-[500px] mx-auto rounded-xl shadow">

            <!-- HEADER -->
            <div class="text-center mb-4">
                <h2 class="font-bold text-lg text-blue-600">
                    PT INDONESIA TRANS NETWORK
                </h2>
                <p class="text-sm text-gray-500">
                    INFORMASI GANGGUAN LAYANAN
                </p>
            </div>

            <!-- CONTENT -->
            <div class="text-sm text-gray-700">

                <p class="mb-3 font-semibold">Dear Valued Customer,</p>

                <p class="mb-3">
                    Terima kasih atas kepercayaannya telah menggunakan layanan dari PT Indonesia Trans Network.<br>
                    Kami mohon maaf atas ketidaknyamanan yang terjadi. Saat ini sedang terjadi gangguan layanan internet di wilayah 
                    <span class="font-bold text-blue-600">
                        {{ strtoupper(request('wilayah')) }}
                    </span>.
                </p>

                <!-- BOX DETAIL -->
                <div class="bg-gray-50 border rounded-lg p-4 mb-3">

                    <div class="grid grid-cols-3 gap-2 text-sm">

                        <span class="font-medium">Penyebab</span>
                        <span class="col-span-2">: {{ request('reason') }}</span>

                        <span class="font-medium">Waktu</span>
                        <span class="col-span-2">: {{ \Carbon\Carbon::parse(request('waktu'))->translatedFormat('d F Y H:i') }} WIB</span>

                        <span class="font-medium">Dampak</span>
                        <span class="col-span-2">: {{ request('impact') }}</span>

                        <span class="font-medium">Status</span>
                        <span class="col-span-2"> : 
                        <span class="{{ $color }} px-2 py-1 rounded">{{ $statusDisplay }} </span>
                        </span>

                    </div>

                </div>

                <p class="mb-3">
                    Demikian informasi yang dapat kami sampaikan. Terima kasih atas perhatian dan kerjasamanya.
                    Kami menyampaikan permohonan maaf yang sebesar-besarnya atas ketidaknyamanan tersebut.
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

        <!-- BUTTON -->
        <div class="mt-4 flex justify-center">
            <button onclick="downloadImage()"
                class="bg-purple-600 text-white px-4 py-2 rounded hover:bg-purple-700">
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

<!-- SCRIPT DOWNLOAD -->
<script src="https://html2canvas.hertzen.com/dist/html2canvas.min.js"></script>

<script>
function downloadImage() {
    const element = document.getElementById("capture");

    html2canvas(element, {
        scale: 2,
        backgroundColor: "#ffffff"
    }).then(canvas => {
        const link = document.createElement("a");
        link.download = "gangguan.png";
        link.href = canvas.toDataURL("image/png");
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