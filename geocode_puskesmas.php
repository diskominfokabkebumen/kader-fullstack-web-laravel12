<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Puskesmas;

$puskesmas = Puskesmas::all();
$count = 0;
$not_found = [];

foreach ($puskesmas as $p) {
    if (!$p->alamat) continue;
    
    // Format address for search (remove 'Jl.', 'Ds.', 'Kec.', etc. for better matching)
    // Add 'Kebumen, Jawa Tengah, Indonesia' for context
    $searchQuery = urlencode($p->nama_puskesmas . ", " . $p->alamat . ", Kebumen");
    
    $url = "https://nominatim.openstreetmap.org/search?q={$searchQuery}&format=json&limit=1";
    
    $opts = [
        'http' => [
            'method' => 'GET',
            'header' => "User-Agent: KaderPlusApp/1.0\r\n"
        ]
    ];
    
    $context = stream_context_create($opts);
    $response = @file_get_contents($url, false, $context);
    
    if ($response) {
        $data = json_decode($response, true);
        if (!empty($data)) {
            $p->latitude = $data[0]['lat'];
            $p->longitude = $data[0]['lon'];
            $p->save();
            $count++;
            echo "Geocoded {$p->nama_puskesmas} -> {$p->latitude}, {$p->longitude}\n";
        } else {
            // Try fallback: Just Puskesmas Name + Kebumen
            $searchQueryFallback = urlencode($p->nama_puskesmas . ", Kebumen");
            $urlFallback = "https://nominatim.openstreetmap.org/search?q={$searchQueryFallback}&format=json&limit=1";
            $responseFallback = @file_get_contents($urlFallback, false, $context);
            if ($responseFallback) {
                $dataFallback = json_decode($responseFallback, true);
                if (!empty($dataFallback)) {
                    $p->latitude = $dataFallback[0]['lat'];
                    $p->longitude = $dataFallback[0]['lon'];
                    $p->save();
                    $count++;
                    echo "Geocoded (Fallback) {$p->nama_puskesmas} -> {$p->latitude}, {$p->longitude}\n";
                } else {
                    echo "Not found: {$p->nama_puskesmas}\n";
                    $not_found[] = $p->nama_puskesmas;
                }
            } else {
                 echo "Failed request: {$p->nama_puskesmas}\n";
            }
        }
    }
    
    sleep(1.5); // Respect Nominatim Rate Limit
}

echo "\nTotal Geocoded: $count\n";
if (count($not_found) > 0) {
    echo "Could not find coordinates for:\n- " . implode("\n- ", $not_found) . "\n";
}
