<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Posyandu;
use App\Models\Puskesmas;

$puskesmasPrembun = Puskesmas::where('nama_puskesmas', 'like', '%Prembun%')->first();
if ($puskesmasPrembun) {
    $posyandus = Posyandu::where('puskesmas_id', $puskesmasPrembun->id)->get();
    foreach ($posyandus as $p) {
        $lat = -7.713837 + (rand(-15, 15) / 1000);
        $lng = 109.779951 + (rand(-15, 15) / 1000);
        $p->latitude = $lat;
        $p->longitude = $lng;
        $p->save();
    }
    echo "Prembun coords updated.\n";
} else {
    echo "Prembun puskesmas not found.\n";
}
