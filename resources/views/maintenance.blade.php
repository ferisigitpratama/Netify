<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Generator Schedule Maintenance</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 p-6">

<div class="max-w-3xl mx-auto">

    <!-- MENU -->
    <div class="flex gap-3 mb-5 justify-center">
        <a href="/" class="bg-red-200 px-3 py-1 rounded">Gangguan</a>
        <a href="/update" class="bg-orange-200 px-3 py-1 rounded">Update</a>
        <a href="/selesai" class="bg-green-300 px-3 py-1 rounded">Selesai</a>
        <a href="/maintenance" class="bg-purple-200 px-3 py-1 rounded">Maintenance</a>
    </div>

    <h1 class="text-xl font-bold mb-4 text-center">
        📡 Generator Schedule Maintenance
    </h1>

    <!-- FORM -->
<form id="maintenanceForm" method="POST" action="/maintenance" class="bg-white p-5 rounded shadow">
    @csrf

    <input name="customer" placeholder="Customer Name" value="{{ $customer ?? '' }}" class="w-full mb-2 p-2 border rounded">
    <input name="customerid" placeholder="Customer ID" value="{{ $customerid ?? '' }}" class="w-full mb-2 p-2 border rounded">
    
    <input type="datetime-local" name="start" id="start" value="{{ $start ?? '' }}" class="w-full mb-2 p-2 border rounded">
    <input type="datetime-local" name="end" id="end" value="{{ $end ?? '' }}" class="w-full mb-2 p-2 border rounded">
    
    <input name="impact" placeholder="Impact" value="{{ $impact ?? '' }}" class="w-full mb-2 p-2 border rounded">
    <input name="downtime" placeholder="Estimated Downtime" value="{{ $downtime ?? '' }}" class="w-full mb-2 p-2 border rounded">
    <input name="activity" placeholder="Activity" value="{{ $activity ?? '' }}" class="w-full mb-2 p-2 border rounded">

    <div class="flex gap-2">
        <button type="submit" class="bg-blue-600 text-white px-4 py-2 w-full rounded hover:bg-blue-700 transition">
            Generate
        </button>
        
        <button type="button" onclick="clearForm()" class="bg-red-500 text-white px-4 py-2 w-1/3 rounded hover:bg-red-600 transition">
            Clear
        </button>
    </div>
</form>

<script>
function clearForm() {
    // 1. Reset semua input di form
    document.getElementById("maintenanceForm").reset();
    
    // 2. Redirect ke halaman maintenance kosong (opsional) 
    // agar hasil "Capture" di bawah juga hilang
    window.location.href = "/maintenance";
}
</script>

    @if(isset($text))

    @php
    $status = request('status');
    $statusLower = strtolower($status);

    if (str_contains($statusLower, 'invest')) {
        $color = 'bg-yellow-100 text-yellow-700';
    } elseif (str_contains($statusLower, 'tangan')) {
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
                    INFORMASI SCHEDULE MAINTENANCE
                </p>
            </div>

            <!-- CONTENT -->
            <div class="text-sm text-gray-700">

                <p class="mb-3 font-semibold">Dear Valued Customer,</p>

                <p class="mb-3">
                    Terima kasih atas kepercayaannya telah menggunakan layanan dari PT Indonesia Trans Network.<br>
                    Kami memohon maaf atas ketidaknyamanan yang terjadi. Melalui pesan ini kami informasikan bahwa akan dilakukan Urgent Maintenance yang berdampak pada gangguan layanan, sebagai upaya kami dalam meningkatkan kualitas layanan.
                    <span class="font-bold text-blue-600">
                        {{ strtoupper(request('wilayah')) }}
                    </span>.
                </p>

                <!-- BOX DETAIL -->
            <div class="bg-gray-50 border border-gray-200 rounded-lg p-4 mb-3">
                <div class="grid grid-cols-5 gap-y-2 text-sm">
        
                    <span class="font-medium col-span-2">Customer Name</span>
                    <span class="col-span-3">: {{ request('customer') }}</span>

                    <span class="font-medium col-span-2">Customer ID</span>
                    <span class="col-span-3">: {{ request('customerid') }}</span>

                    <span class="font-medium col-span-2">Start Date/Time</span>
                    <span class="col-span-3">: {{ \Carbon\Carbon::parse(request('start'))->translatedFormat('d F Y H:i') }} WIB</span>

                    <span class="font-medium col-span-2">End Date/Time</span>
                    <span class="col-span-3">: {{ \Carbon\Carbon::parse(request('end'))->translatedFormat('d F Y H:i') }} WIB</span>

                    <span class="font-medium col-span-2">Impact</span>
                    <span class="col-span-3">: {{ request('impact') }}</span>

                    <span class="font-medium col-span-2">Estimated Downtime</span>
                    <span class="col-span-3">: {{ request('downtime') }}</span>

                    <span class="font-medium col-span-2">Activity</span>
                    <span class="col-span-3">: {{ request('activity') }}</span>
        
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