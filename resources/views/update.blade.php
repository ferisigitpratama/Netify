<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Update Gangguan</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 p-6">

<div class="max-w-3xl mx-auto">

    <!-- MENU -->
    <div class="flex gap-3 mb-5 justify-center">
        <a href="/" class="bg-gray-200 px-3 py-1 rounded">Gangguan</a>
        <a href="/update" class="bg-blue-300 px-3 py-1 rounded">Update</a>
        <a href="/selesai" class="bg-green-200 px-3 py-1 rounded">Selesai</a>
    </div>

    <h1 class="text-xl font-bold mb-4 text-center">
        📡 Update Gangguan
    </h1>

    <!-- FORM -->
    <form method="POST" action="/update" enctype="multipart/form-data"
        class="bg-white p-5 rounded shadow">
        @csrf

        <input name="wilayah" placeholder="Wilayah" class="w-full border p-2 mb-2" required>

        <select name="status" class="w-full border p-2 mb-2">
            <option>Dalam Penanganan</option>
            <option>Proses Perbaikan</option>
        </select>

        <input type="file" name="gambar" class="w-full border p-2 mb-2">

        <button class="bg-blue-600 text-white px-4 py-2 w-full rounded">
            Generate Update
        </button>
    </form>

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
                    </span>, saat ini tim teknis kami sedang dalam proses perbaikan.
                </p>

                <!-- STATUS BOX -->
                <div class="bg-gray-50 border rounded-lg p-4 mb-3">
                    <span class="font-medium">Status :</span>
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