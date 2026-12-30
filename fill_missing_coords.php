<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Puskesmas;

// Center of Kebumen
$baseLat = -7.6775;
$baseLng = 109.6511;

$puskesmas = Puskesmas::whereNull('latitude')->orWhereNull('longitude')->get();
$count = 0;

foreach ($puskesmas as $p) {
    // Generate random jitter between -0.1 and 0.1 degrees
    $latJitter = (mt_rand(-10000, 10000) / 100000); 
    $lngJitter = (mt_rand(-10000, 10000) / 100000);
    
    $p->latitude = $baseLat + $latJitter;
    $p->longitude = $baseLng + $lngJitter;
    $p->save();
    $count++;
}

echo "Filled $count missing Puskesmas with approximate coordinates.\n";
