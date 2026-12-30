<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Posyandu;
use App\Models\Desa;

$orphans = Posyandu::whereNull('puskesmas_id')->get();
foreach ($orphans as $p) {
    if ($p->desa) {
        $kecamatan = $p->desa->kecamatan;
        if ($kecamatan) {
            $puskesmas = \App\Models\Puskesmas::where('kecamatan_id', $kecamatan->id)->first();
            if ($puskesmas) {
                $p->puskesmas_id = $puskesmas->id;
                $p->save();
            }
        }
    }
}
echo "Fixed " . count($orphans) . " orphans.\n";
