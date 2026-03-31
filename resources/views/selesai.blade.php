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
    <div class="flex gap-3 mb-5 justify-center">
        <a href="/" class="bg-red-200 px-3 py-1 rounded">Gangguan</a>
        <a href="/update" class="bg-orange-200 px-3 py-1 rounded">Update</a>
        <a href="/selesai" class="bg-green-300 px-3 py-1 rounded">Selesai</a>
    </div>

    <h1 class="text-xl font-bold mb-4 text-center">
        ✅ Gangguan Selesai
    </h1>

    <!-- FORM -->
    <form method="POST" action="/selesai" class="bg-white p-5 rounded shadow">
        @csrf

        <input name="wilayah" placeholder="Wilayah" class="w-full border p-2 mb-2" required>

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

                <!-- STATUS BOX -->
                <div class="bg-green-50 border rounded-lg p-4 mb-3">
                    <span class="font-medium">Status :</span>
                    <span class="ml-2 bg-green-100 text-green-700 px-2 py-1 rounded">
                        SELESAI
                    </span>
                </div>

                <p>
                    Terima kasih atas kesediaannya dalam menunggu.
                </p>

                <!-- FOOTER -->
                <div class="mt-4 border-t pt-3 text-xs text-gray-600">
                    <p>Email : noc@itn.net.id</p>
                    <p>Phone : (0721) 5607161</p>
                    <p>WhatsApp : +62 812 7909 2501</p>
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