<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Carbon\Carbon;

class GeneratorController extends Controller
{
    // ================= GANGGUAN AWAL =================
    public function index()
    {
        return view('form');
    }

    public function generate(Request $request)
    {
        $waktu = Carbon::parse($request->waktu)
            ->translatedFormat('d F Y H:i');

        $label1 = str_pad('Penyebab', 10);
        $label2 = str_pad('Waktu', 10);
        $label3 = str_pad('Dampak', 10);
        $label4 = str_pad('Status', 10);

        $text = "PT INDONESIA TRANS NETWORK

Dear Valued Customer,

Terima kasih atas kepercayaannya telah menggunakan layanan dari PT Indonesia Trans Network.
Kami mohon maaf atas ketidaknyamanan yang terjadi. Bersama ini kami informasikan bahwa saat ini sedang terjadi gangguan layanan internet di wilayah {$request->wilayah}.

Detail gangguan sebagai berikut:

`{$label1} : {$request->reason}`
`{$label2} : {$waktu} WIB`
`{$label3} : {$request->impact}`
`{$label4} : {$request->status}`

Demikian informasi yang dapat kami sampaikan. Terima kasih atas perhatian dan kerjasamanya.
Kami menyampaikan permohonan maaf yang sebesar-besarnya atas ketidaknyamanan tersebut. Informasi lebih lanjut akan kami sampaikan secara berkala.

Hormat kami,
NOC PT Indonesia Trans Network
📞 (0721) 5607161
📧 cs@itn.net.id
📱 +62 812 7909 2501 (WhatsApp)";

        return view('form', compact('text'));
    }

    // ================= UPDATE =================
    public function updateForm()
    {
        return view('update');
    }

    public function updateGenerate(Request $request)
    {
        $request->validate([
            'wilayah' => 'required',
            'status' => 'required',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $imagePath = null;

        if ($request->hasFile('gambar')) {
            $imagePath = $request->file('gambar')->store('gangguan', 'public');
        }

        $label = str_pad('Status', 10);

        $text = "UPDATE GANGGUAN LAYANAN

Dear Valued Customer,

Terkait gangguan yang terjadi di wilayah {$request->wilayah}, saat ini tim teknis kami sedang dalam proses perbaikan.

`{$label} : {$request->status}`";

        return view('update', [
            'text' => $text,
            'gambar' => $imagePath,
            'wilayah' => $request->wilayah,
            'status' => $request->status
        ]);
    }

    // ================= SELESAI =================
    public function selesaiForm()
    {
        return view('selesai');
    }

    public function selesaiGenerate(Request $request)
    {
        $label1 = str_pad('Email', 10);
        $label2 = str_pad('Phone', 10);
        $label3 = str_pad('Mobile', 10);

        $text = "GANGGUAN LAYANAN SELESAI

Dear Valued Customer,

Melalui pesan ini kami informasikan bahwa layanan internet ITN di wilayah {$request->wilayah} telah kembali normal setelah dilakukan perbaikan oleh tim kami.
Terima kasih atas kesediaannya dalam menunggu.

Jika masih terdapat kendala, silakan menghubungi kami melalui:
📞 (0721) 5607161
📧 cs@itn.net.id
📱 +62 812 7909 2501 (WhatsApp)";

        return view('selesai', [
            'text' => $text,
            'wilayah' => $request->wilayah
        ]);
    }
}