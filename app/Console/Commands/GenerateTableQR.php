<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Support\Facades\Storage;

class GenerateTableQR extends Command
{
    protected $signature = 'generate:table-qr';
    protected $description = 'Generate QR code untuk semua meja';

    public function handle()
    {
        $totalMeja = 10;
        $ip = '192.168.1.138'; // Ganti sesuai IP lokal komputer kamu
        $port = '8000';            // Ganti sesuai port Laravel (default 8000)

        for ($i = 1; $i <= $totalMeja; $i++) {
            $url = "http://{$ip}:{$port}/table/{$i}"; // URL untuk QR
            $qrData = QrCode::size(200)->generate($url);
            $fileName = "qr_meja_$i.svg";

            // Simpan di storage/app/public/qrcodes
            Storage::disk('public')->put("qrcodes/$fileName", $qrData);

            $this->info("QR Meja $i dibuat di qrcodes/$fileName");
        }

        $this->info('Semua QR code meja berhasil dibuat!');
    }
}
