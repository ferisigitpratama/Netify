<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Update Gangguan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
</head>

<body class="bg-gray-100 p-6">

<div class="max-w-3xl mx-auto">

    <!-- MENU -->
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

    <h1 class="text-xl font-bold mb-4 text-center">
        📡 Update Gangguan
    </h1>

    <!-- FORM -->
 <!--   <form method="POST" action="/update" enctype="multipart/form-data"
        class="bg-white p-5 rounded shadow">
        @csrf

        <input name="wilayah" placeholder="Wilayah" class="w-full border p-2 mb-2" required>

        <select name="status" class="w-full border p-2 mb-2">
            <option value="">-- Pilih Status --</option>
            <option value="Pencarian Titik Putus">Pencarian Titik Putus</option>
            <option value="Proses Perbaikan">Proses Perbaikan</option>
            <option value="Proses Finishing">Proses Finishing</option>
            <option value="lainnya">Lain-lain</option>

        </select>

        <input type="file" name="gambar" class="w-full border p-2 mb-2">

        <button class="bg-blue-600 text-white px-4 py-2 w-full rounded">
            Generate Update
        </button>
    </form> -->

            <!-- NEW FORM -->
        <form method="POST" action="/update" enctype="multipart/form-data"
            class="bg-white p-5 rounded shadow">
            @csrf

            <!-- Wilayah -->
            <input name="wilayah"
                placeholder="Wilayah"
                class="w-full border p-2 mb-3 rounded"
                required>

            <!-- Status -->
           <!-- <select name="status"
                id="status"
                onchange="toggleOther()"
                class="w-full border p-2 mb-3 rounded">
                <option value="">-- Pilih Status --</option>
                <option value="Pencarian Titik Putus">Pencarian Titik Putus</option>
                <option value="Proses Perbaikan">Proses Perbaikan</option>
                <option value="Proses Finishing">Proses Finishing</option>
                <option value="Lainnya">Lain-lain</option>
            </select> -->

            <!-- Input Lainnya -->
            <!--<input type="text"
                name="status_lainnya"
                id="status_lainnya"
                placeholder="Masukkan status lain..."
                class="w-full border p-2 mb-3 rounded"
                style="display: none;"> -->

    <select name="status" id="status" onchange="toggleOther()" class="w-full border p-2 mb-3 rounded">
    <option value="">-- Pilih Status --</option>
    <option value="Pencarian Titik Putus">Pencarian Titik Putus</option>
    <option value="Proses Perbaikan">Proses Perbaikan</option>
    <option value="Proses Finishing">Proses Finishing</option>
    <option value="lainnya">Lain-lain</option> </select>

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

            <!-- Upload Gambar -->
            <input type="file"
                name="gambar"
                class="w-full border p-2 mb-3 rounded">

            <!-- Button -->
            <button
                class="bg-blue-600 text-white px-4 py-2 w-full rounded hover:bg-blue-700 transition">
                Generate Update
            </button>
        </form>
    </div>

    <!-- JAVASCRIPT -->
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

    @if(isset($wilayah))

    <div class="mt-6">

        <!-- CAPTURE AREA -->
        <div id="capture" class="bg-white p-6 w-[500px] mx-auto rounded-xl shadow">

            <!-- HEADER -->
            <div class="text-center mb-4">
                <h2 class="font-bold text-lg text-blue-600">
                    PT INDONESIA TRANS NETWORK
                </h2>
                <p class="text-xs text-gray-500">
                    UPDATE GANGGUAN LAYANAN
                </p>
            </div>

            <!-- CONTENT -->
            <div class="text-sm text-gray-700">

                <p class="mb-3 font-semibold">Dear Valued Customer,</p>

                <p class="mb-3">
                    Terkait gangguan yang terjadi di wilayah 
                    <span class="font-bold text-blue-600">
                        {{ strtoupper($wilayah) }}
                    </span>, saat ini tim teknis kami sedang dalam proses perbaikan dan berikut update perbaikan dari team teknis kami.
                </p>

                <!-- STATUS BOX -->
                <div class="bg-gray-50 border rounded-lg p-4 mb-3">
                    <span class="font-medium">Update :</span>
                    <span class="ml-2 bg-blue-100 text-blue-700 px-2 py-1 rounded">
                        {{ $status }}
                    </span>
                </div>

                <!-- GAMBAR MASUK CAPTURE -->
                @if($gambar)
                <div class="mt-3">
                    <img src="{{ asset('storage/'.$gambar) }}" class="rounded-lg border">
                </div>
                @endif

                <p class="mt-3">
                    Informasi akan kami update secara berkala.
                </p>

                <!-- FOOTER -->
                <div class="mt-4 border-t pt-3 text-xs text-gray-600">
                    <p>Hormat kami,</p>
                    <p class="font-semibold">NOC PT Indonesia Trans Network</p>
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
        link.download = "update.png";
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