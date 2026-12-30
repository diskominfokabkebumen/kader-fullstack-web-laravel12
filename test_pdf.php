<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$pasien = \App\Models\Pasien::first();
$qr = base64_encode(\SimpleSoftwareIO\QrCode\Facades\QrCode::format('png')->size(125)->margin(0)->generate($pasien->qr_uuid));
echo substr($qr, 0, 20);
