<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DPP QR Tag - {{ $passport->product->name ?? 'Product' }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,300;0,400;0,500;0,700;0,900;1,400;1,500;1,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Roboto', sans-serif;
            background: #e8e8e8;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }
        .tag-container {
            background: #f5f5f5;
            padding: 60px;
            display: inline-block;
        }
        .tag {
            background: #ffffff;
            width: 380px;
            padding: 50px 40px;
            text-align: center;
            position: relative;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        }
        .tag::before {
            content: '';
            position: absolute;
            top: -30px;
            left: 50%;
            transform: translateX(-50%);
            width: 60px;
            height: 40px;
            background: #ffffff;
            border-radius: 30px 30px 0 0;
            z-index: -1;
        }
        .tag::after {
            content: '';
            position: absolute;
            top: -50px;
            left: 50%;
            transform: translateX(-50%);
            width: 30px;
            height: 35px;
            background: #ffffff;
            border-radius: 15px 15px 0 0;
            z-index: -2;
        }
        .product-name {
            font-size: 18px;
            font-weight: 600;
            color: #1a1a1a;
            margin-bottom: 8px;
            letter-spacing: 0.5px;
        }
        .brand-name {
            font-size: 12px;
            color: #666666;
            margin-bottom: 40px;
            letter-spacing: 1px;
        }
        .qr-container {
            background: #ffffff;
            padding: 20px;
            border-radius: 8px;
            display: inline-block;
            margin-bottom: 20px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }
        .qr-container img {
            width: 200px;
            height: 200px;
            display: block;
        }
        .scan-text {
            font-size: 11px;
            color: #666666;
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-bottom: 40px;
            font-weight: 500;
        }
        .brand-logo {
            margin-top: 30px;
            font-size: 28px;
            color: #107eb6;
            font-weight: 300;
            letter-spacing: 2px;
        }
        .brand-logo i {
            font-size: 32px;
            margin-right: 5px;
        }
        .passport-uid {
            font-size: 9px;
            color: #999999;
            margin-top: 10px;
            font-family: monospace;
            letter-spacing: 1px;
        }
        @media print {
            body { background: #ffffff; padding: 0; }
            .tag-container { padding: 0; box-shadow: none; }
            .tag { box-shadow: none; }
        }
    </style>
</head>
<body>
    <div class="tag-container">
        <div class="tag">
            <div class="product-name">
                {{ $passport->product->name ?? 'TexEurop Product' }}
            </div>
            <div class="brand-name">
                By {{ $passport->buyer->name ?? 'TEXEUROP' }}
            </div>

            <div class="qr-container">
                {!! QrCode::size(200)->margin(0)->generate(route('site.dpp.show', $passport->passport_uid)) !!}
            </div>

            <div class="scan-text">
                Scan to See the Journey
            </div>

            <div class="brand-logo">
                <i class="fa-solid fa-leaf"></i> TexEurop
            </div>

            <div class="passport-uid">
                {{ $passport->passport_uid }}
            </div>
        </div>
    </div>

    <script>
        // Auto-print when loaded
        window.onload = function() {
            setTimeout(function() {
                window.print();
            }, 500);
        };
    </script>
</body>
</html>