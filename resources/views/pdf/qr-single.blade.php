<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Stiker QR Code KIA</title>
    <style>
        @page {
            size: 5cm 5cm;
            margin: 0;
        }
        body {
            font-family: sans-serif;
            margin: 0;
            padding: 0;
            width: 5cm;
            height: 5cm;
            text-align: center;
            box-sizing: border-box;
            padding-top: 5px;
        }
        .qr-image {
            margin-bottom: 2px;
        }
        .qr-name {
            font-size: 11px;
            font-weight: bold;
            margin: 0;
            text-transform: uppercase;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            padding: 0 4px;
        }
        .qr-posyandu {
            font-size: 9px;
            color: #555;
            margin: 2px 0 0 0;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            padding: 0 4px;
        }
    </style>
</head>
<body>
    <div class="qr-image">
        @if($pasien->qr_uuid)
            <img src="data:image/png;base64,{!! base64_encode(SimpleSoftwareIO\QrCode\Facades\QrCode::format('png')->size(220)->margin(2)->errorCorrection('M')->generate($pasien->qr_uuid)) !!}" alt="QR Code" style="width: 125px; height: 125px;">
        @else
            <div style="width: 125px; height: 125px; border: 1px solid #ccc; line-height: 125px; color: red; margin: 0 auto;">No QR</div>
        @endif
    </div>
    <p class="qr-name">{{ Str::limit($pasien->nama, 25) }}</p>
    <p class="qr-posyandu">{{ Str::limit($pasien->posyandu->nama ?? '-', 30) }}</p>
</body>
</html>
