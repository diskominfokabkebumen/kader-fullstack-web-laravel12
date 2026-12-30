<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stiker QR Code KIA</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 10mm;
        }
        body {
            font-family: sans-serif;
            margin: 0;
            padding: 0;
        }
        .grid-table {
            border-collapse: separate;
            border-spacing: 5mm;
            margin: 0 auto;
        }
        .qr-item {
            width: 5cm;
            height: 5cm;
            text-align: center;
            border: 1px dashed #999;
            vertical-align: top;
            padding-top: 10px;
            overflow: hidden;
        }
        .qr-image {
            margin-bottom: 5px;
        }
        .qr-name {
            font-size: 11px;
            font-weight: bold;
            margin: 0;
            text-transform: uppercase;
            padding: 0 4px;
        }
        .qr-posyandu {
            font-size: 9px;
            color: #555;
            margin: 3px 0 0 0;
            padding: 0 4px;
        }
    </style>
</head>
<body>
    <table class="grid-table">
        <tr>
        @foreach($pasiens as $index => $pasien)
            @if($index > 0 && $index % 3 == 0)
                </tr><tr>
            @endif
            <td class="qr-item">
                <div class="qr-image">
                    @if($pasien->qr_uuid)
                        <img src="data:image/png;base64,{!! base64_encode(SimpleSoftwareIO\QrCode\Facades\QrCode::format('png')->size(220)->margin(2)->errorCorrection('M')->generate($pasien->qr_uuid)) !!}" alt="QR Code" style="width: 120px; height: 120px;">
                    @else
                        <div style="width: 120px; height: 120px; border: 1px solid #ccc; line-height: 120px; color: red; margin: 0 auto;">No QR UUID</div>
                    @endif
                </div>
                <p class="qr-name">{{ Str::limit($pasien->nama, 25) }}</p>
                <p class="qr-posyandu">{{ Str::limit($pasien->posyandu->nama ?? '-', 30) }}</p>
            </td>
        @endforeach
        </tr>
    </table>
</body>
</html>
