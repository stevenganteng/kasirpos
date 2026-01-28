<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Nota - {{ $transaction->invoice_number }}</title>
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
                font-size: 11px;
                line-height: 1.3;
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
            padding: 5px 8px;
            font-size: 10px;
            line-height: 1.2;
        }
        .text-center {
            text-align: center;
        }
        .logo {
            max-width: 70%;
            height: auto;
            margin: 3px auto;
            display: block;
        }
        .store-name {
            font-weight: bold;
            font-size: 13px;
            margin: 2px 0;
            letter-spacing: 0.5px;
        }
        .store-address {
            font-size: 8px;
            margin: 1px 0;
            line-height: 1.1;
        }
        .divider {
            border-top: 1px dotted #000;
            margin: 3px 0;
        }
        .divider-thick {
            border-top: 2px solid #000;
            margin: 4px 0;
        }
        .info-line {
            font-size: 8px;
            margin: 1px 0;
            line-height: 1.2;
        }
        .item-row {
            font-size: 8px;
            margin: 2px 0;
            line-height: 1.2;
        }
        .item-name {
            font-weight: bold;
            font-size: 9px;
        }
        .item-detail {
            font-size: 7px;
            margin-left: 2px;
            color: #333;
        }
        .item-total {
            text-align: right;
            font-weight: bold;
        }
        .summary-row {
            font-size: 9px;
            margin: 1px 0;
            display: flex;
            justify-content: space-between;
        }
        .summary-label {
            flex: 1;
        }
        .summary-value {
            text-align: right;
            font-weight: bold;
            flex: 1;
        }
        .footer {
            font-size: 7px;
            text-align: center;
            margin-top: 4px;
            line-height: 1.2;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        table.item-table {
            margin: 3px 0;
        }
        table.item-table td {
            padding: 1px 0;
            font-size: 8px;
            vertical-align: top;
        }
        .text-right {
            text-align: right;
        }
        .text-bold {
            font-weight: bold;
        }
    </style>
</head>
<body>
    @php
        $logoPath = \App\Models\Setting::get('logo_path');
        $storeName = \App\Models\Setting::get('store_name', 'POS Supermarket');
        $storeAddress = \App\Models\Setting::get('store_address', '');
        $receiptFooter = \App\Models\Setting::get('receipt_footer', '');
    @endphp
    
    <div class="text-center">
        @if($logoPath && file_exists(public_path('storage/' . $logoPath)))
        <img src="{{ asset('storage/' . $logoPath) }}" alt="Logo" class="logo">
        @endif
        
        <div class="store-name">{{ strtoupper($storeName) }}</div>
        @if($storeAddress)
        <div class="store-address">{{ $storeAddress }}</div>
        @endif
    </div>
    
    <div class="divider-thick"></div>
    
    <div class="info-line">
        <div><strong>INVOICE:</strong> {{ $transaction->invoice_number }}</div>
        <div><strong>TANGGAL:</strong> {{ $transaction->created_at->format('d/m/Y H:i') }}</div>
        <div><strong>KASIR:</strong> {{ $transaction->user->name }}</div>
        @if($transaction->payment_method)
        <div><strong>METODE:</strong> {{ strtoupper(str_replace('_', ' ', $transaction->payment_method)) }}</div>
        @endif
    </div>
    
    <div class="divider"></div>
    
    <table class="item-table">
        <thead>
            <tr style="border-bottom: 1px dotted #000;">
                <td style="width: 50%;"><strong>BARANG</strong></td>
                <td class="text-right" style="width: 15%;"><strong>QTY</strong></td>
                <td class="text-right" style="width: 17%;"><strong>HARGA</strong></td>
                <td class="text-right" style="width: 18%;"><strong>TOTAL</strong></td>
            </tr>
        </thead>
        <tbody>
            @foreach($transaction->items as $item)
            <tr>
                <td>
                    <div class="item-name">{{ $item->product->nama }}</div>
                    <div class="item-detail">{{ $item->product->kode_barang }}</div>
                </td>
                <td class="text-right">{{ $item->qty }}</td>
                <td class="text-right">{{ number_format($item->harga_jual, 0, ',', '.') }}</td>
                <td class="text-right item-total">{{ number_format($item->subtotal, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    
    <div class="divider-thick"></div>
    
    <div class="summary-row">
        <span class="summary-label">SUBTOTAL:</span>
        <span class="summary-value">{{ number_format($transaction->total, 0, ',', '.') }}</span>
    </div>
    <div class="summary-row">
        <span class="summary-label">BAYAR:</span>
        <span class="summary-value">{{ number_format($transaction->bayar, 0, ',', '.') }}</span>
    </div>
    <div class="summary-row" style="font-size: 10px; margin-top: 2px; padding-top: 1px; border-top: 1px dotted #000;">
        <span class="summary-label"><strong>KEMBALI:</strong></span>
        <span class="summary-value"><strong>{{ number_format($transaction->kembalian, 0, ',', '.') }}</strong></span>
    </div>
    
    <div class="divider-thick"></div>
    
    @if($receiptFooter)
    <div class="footer">
        {{ $receiptFooter }}
    </div>
    @endif
    
    <div class="footer">
        <strong>TERIMA KASIH</strong><br>
        Barang tidak dapat ditukar/dikembalikan
    </div>
    
    <script>
        window.onload = function() {
            window.print();
        };
    </script>
</body>
</html>
