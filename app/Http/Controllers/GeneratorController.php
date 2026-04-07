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

    $label1 = str_pad('Reason', 10);
    $label2 = str_pad('Log Down', 10);
    $label3 = str_pad('Impact', 10);
    $label4 = str_pad('Status', 10);

    // 1. Tentukan status yang benar (Manual atau Dropdown)
    $statusFix = ($request->status === 'lainnya') 
             ? $request->status_lainnya 
             : $request->status;

    $text = "PT INDONESIA TRANS NETWORK

Dear Valued Customer,

Terima kasih atas kepercayaannya telah menggunakan layanan dari PT Indonesia Trans Network.
Kami mohon maaf atas ketidaknyamanan yang terjadi. Bersama ini kami informasikan bahwa saat ini sedang terjadi gangguan layanan internet di wilayah {$request->wilayah}.

Detail gangguan sebagai berikut:

`{$label2} : {$waktu} WIB`
`{$label1} : {$request->reason}`
`{$label3} : {$request->impact}`
`{$label4} : {$statusFix}` 

Demikian informasi yang dapat kami sampaikan. Terima kasih atas perhatian dan kerjasamanya.
Kami menyampaikan permohonan maaf yang sebesar-besarnya atas ketidaknyamanan tersebut. Informasi lebih lanjut akan kami sampaikan secara berkala.

Hormat kami,
NOC PT Indonesia Trans Network
📞 (0721) 5607161
📧 cs@itn.net.id
📱 +62 812 7909 2501 (WhatsApp)";

    return view('form', [
        'text' => $text,
        'wilayah' => $request->wilayah,
        'reason' => $request->reason,
        'impact' => $request->impact,
        'waktu' => $waktu,
        'status' => $statusFix // 3. Kirim statusFix ke view agar kotak warna di gambar juga benar
    ]);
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

    // Ambil status dari input manual jika memilih 'lainnya'
    $statusFix = ($request->status === 'lainnya') 
                 ? $request->status_lainnya 
                 : $request->status;

    $label = str_pad('Status', 10);

    $text = "UPDATE GANGGUAN LAYANAN

Dear Valued Customer,

Terkait gangguan yang terjadi di wilayah {$request->wilayah}, saat ini tim teknis kami sedang dalam proses perbaikan dan berikut update dari team teknis kami.

`{$label} : {$statusFix}`";

    return view('update', [
        'text' => $text,
        'gambar' => $imagePath,
        'wilayah' => $request->wilayah,
        'status' => $statusFix // Kirim status yang sudah difilter ke view
    ]);
}

    // ================= SELESAI =================
    public function selesaiForm()
    {
        return view('selesai');
    }

    public function selesaiGenerate(Request $request)
    {

        $startdate = \Carbon\Carbon::parse($request->startdate)->translatedFormat('d F Y H:i');
        $enddate = \Carbon\Carbon::parse($request->enddate)->translatedFormat('d F Y H:i');

        $label1 = str_pad('Start Date/Time', 20);
        $label2 = str_pad('End Date/Time', 20);
        $label3 = str_pad('Root Cause', 20);
        $label4 = str_pad('Action', 20);

        $text = "GANGGUAN LAYANAN SELESAI

Dear Valued Customer,

Terima kasih atas kepercayaan menggunakan layanan ITN. Sehubungan dengan gangguan yang terjadi sebelumnya, kami ingin menyampaikan permohonan maaf sebesar-besarnya terhadap gangguan layanan internet ITN. Saat ini, kami telah mengetahui root cause dari kejadian tersebut dan memastikan tindakan preventif secara maksimal serta melakukan pemantauan menyeluruh untuk memastikan kejadian yang sama tidak terulang lagi.
Kami ingin selalu transparan serta menjadikan kejadian ini sebagai pelajaran berharga untuk kami. Informasi lanjutan terkait insiden tersebut sudah kami lampirkan Reason For Outage (RFO)

Detail gangguan sebagai berikut:

`{$label1} : {$startdate} WIB`
`{$label2} : {$enddate} WIB`
`{$label3} : {$request->root_cause}`
`{$label4} : {$request->action}`

Demikian informasi ini kami sampaikan, atas perhatian dan kerja samanya kami ucapkan terima kasih.
Best Regards

NOC PT INDONESIA TRANS NETWORK
📞 (0721) 5607161
📧 cs@itn.net.id
📱 +62 812 7909 2501 (WhatsApp)";

        return view('selesai', [
            'text' => $text,
            'wilayah' => $request->wilayah,
            'startdate' => $startdate,
            'root_cause' => $request->root_cause,
            'action' => $request->action,
            'enddate' => $enddate
        ]);
    }

    // ================= MAINTENANCE =================
public function maintenanceForm()
{
    return view('maintenance');
}

public function maintenanceGenerate(Request $request)
{
    $start = \Carbon\Carbon::parse($request->start)
        ->translatedFormat('d F Y H:i');

    $end = \Carbon\Carbon::parse($request->end)
        ->translatedFormat('d F Y H:i');

    // biar sejajar rapi
    $label1 = str_pad('Customer Name', 20);
    $label2 = str_pad('Customer ID', 20);
    $label3 = str_pad('Start Date/Time', 20);
    $label4 = str_pad('End Date/Time', 20);
    $label5 = str_pad('Impact', 20);
    $label6 = str_pad('Estimated Downtime', 20);
    $label7 = str_pad('Activity', 20);

    $text = "Dear Valued Customer,

Terima kasih atas kepercayaannya telah menggunakan layanan dari PT Indonesia Trans Network.

Kami memohon maaf atas ketidaknyamanan yang terjadi. Melalui pesan ini kami informasikan bahwa akan dilakukan Urgent Maintenance yang berdampak pada gangguan layanan, sebagai upaya kami dalam meningkatkan kualitas layanan.

Berikut detail kegiatan maintenance:

`{$label1} : {$request->customer}`
`{$label2} : {$request->customerid}`
`{$label3} : {$start} WIB`
`{$label4} : {$end} WIB`
`{$label5} : {$request->impact}`
`{$label6} : {$request->downtime}`
`{$label7} : {$request->activity}`

Demikian informasi yang dapat kami sampaikan. Terima kasih atas perhatian dan kerja samanya.

Best Regards,
NOC PT Indonesia Trans Network
📞 (0721) 5607161
📧 cs@itn.net.id
📱 +62 812 7909 2501 (WhatsApp)";

    return view('maintenance', [
        'text' => $text,
        'customer' => $request->customer,
        'customerid' => $request->customerid,
        'start' => $request->start,
        'end' => $request->end,
        'impact' => $request->impact,
        'downtime' => $request->downtime,
        'activity' => $request->activity
    ]);
}
}
