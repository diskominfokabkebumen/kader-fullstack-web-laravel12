<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Posyandu;

$posyandus = Posyandu::all();
foreach ($posyandus as $p) {
    $lat = -7.65 + (rand(-100, 100) / 1000); // -7.75 to -7.55
    $lng = 109.60 + (rand(-100, 100) / 1000); // 109.50 to 109.70
    $p->latitude = $lat;
    $p->longitude = $lng;
    $p->save();
}
echo "Coords updated.\n";
