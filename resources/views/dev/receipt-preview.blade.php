<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Preview Komponen Resi A6 (Local Only)</title>
    @vite(['resources/css/receipt.css', 'resources/js/receipt-qr.js'])
    <style>
        html, body {
            margin: 0;
            padding: 0;
            background: #FFFFFF;
        }
    </style>
</head>
<body>
    <x-shipment-receipt :shipment="$shipment" />
</body>
</html>
