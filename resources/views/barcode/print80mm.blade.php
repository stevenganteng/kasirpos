<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Barcode - {{ $product->nama }}</title>
    <style>
        @media print {
            @page {
                size: 80mm auto;
                margin: 0;
            }
            * {
                margin: 0;
                padding: 0;
                box-sizing: border-box;
            }
            body {
                margin: 0;
                padding: 8px;
                font-size: 10px;
                line-height: 1.3;
            }
            .no-print {
                display: none;
            }
        }
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Courier New', monospace;
            width: 80mm;
            margin: 0 auto;
            padding: 8px;
            font-size: 10px;
            line-height: 1.3;
        }
        .text-center {
            text-align: center;
        }
        .product-name {
            font-weight: bold;
            font-size: 12px;
            margin: 3px 0;
            word-wrap: break-word;
        }
        .product-code {
            font-size: 9px;
            color: #666;
            margin: 2px 0;
        }
        .barcode-image {
            width: 100%;
            max-width: 100%;
            height: auto;
            margin: 5px 0;
            image-rendering: -webkit-optimize-contrast;
            image-rendering: crisp-edges;
        }
        .barcode-number {
            font-size: 11px;
            font-weight: bold;
            letter-spacing: 1.5px;
            margin: 3px 0;
        }
        .price {
            font-size: 11px;
            margin: 3px 0;
            font-weight: bold;
        }
        .divider {
            border-top: 1px dashed #000;
            margin: 5px 0;
        }
        .no-print {
            text-align: center;
            padding: 10px;
        }
        .no-print button {
            padding: 8px 16px;
            margin: 5px;
            font-size: 12px;
            cursor: pointer;
            background: #007bff;
            color: white;
            border: none;
            border-radius: 4px;
        }
        .no-print button:hover {
            background: #0056b3;
        }
    </style>
</head>
<body>
    <div class="text-center">
        <div class="product-name">{{ $product->nama }}</div>
        <div class="product-code">Kode: {{ $product->kode_barang }}</div>
        <div class="divider"></div>
        <img src="{{ route('barcode.product', $product->id) }}?width=300&height=90" 
             alt="Barcode {{ $product->barcode }}" 
             class="barcode-image">
        <div class="barcode-number">{{ $product->barcode }}</div>
        <div class="price">Rp {{ number_format($product->harga_jual, 0, ',', '.') }}</div>
    </div>

    <div class="no-print">
        <button onclick="window.print()">Cetak</button>
        <button onclick="window.close()">Tutup</button>
    </div>

    <script>
        // Auto print when page loads (optional, can be removed if not needed)
        // window.onload = function() {
        //     window.print();
        // };
    </script>
</body>
</html>
