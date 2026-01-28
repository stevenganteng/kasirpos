<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Nota - {{ $transaction->invoice_number }}</title>
    <style>
        @media print {
            @page {
                size: 58mm auto;
                margin: 0;
            }
            * {
                margin: 0;
                padding: 0;
                box-sizing: border-box;
            }
            body {
                margin: 0;
                padding: 3px 5px;
                font-size: 8px;
                line-height: 1.1;
            }
        }
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Courier New', monospace;
            width: 58mm;
            margin: 0 auto;
            padding: 3px 5px;
            font-size: 8px;
            line-height: 1.1;
        }
        .text-center {
            text-align: center;
        }
        .logo {
            max-width: 80%;
            height: auto;
            margin: 2px auto;
            display: block;
        }
        .store-name {
            font-weight: bold;
            font-size: 10px;
            margin: 1px 0;
            letter-spacing: 0.3px;
        }
        .store-address {
            font-size: 7px;
            margin: 0;
            line-height: 1.0;
        }
        .divider {
            border-top: 1px dotted #000;
            margin: 2px 0;
        }
        .divider-thick {
            border-top: 2px solid #000;
            margin: 3px 0;
        }
        .info-line {
            font-size: 7px;
            margin: 0.5px 0;
            line-height: 1.2;
        }
        .item-row {
            font-size: 7px;
            margin: 1px 0;
            line-height: 1.1;
        }
        .item-name {
            font-weight: bold;
            font-size: 8px;
        }
        .item-detail {
            font-size: 6px;
            margin-left: 1px;
        }
        .item-total {
            text-align: right;
            font-weight: bold;
        }
        .summary-row {
            font-size: 7px;
            margin: 0.5px 0;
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
            font-size: 6px;
            text-align: center;
            margin-top: 3px;
            line-height: 1.1;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        table.item-table {
            margin: 2px 0;
        }
        table.item-table td {
            padding: 0.5px 0;
            font-size: 7px;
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
        <div>INV: {{ $transaction->invoice_number }}</div>
        <div>{{ $transaction->created_at->format('d/m/Y H:i') }}</div>
        <div>Kasir: {{ $transaction->user->name }}</div>
    </div>
    
    <div class="divider"></div>
    
    <table class="item-table">
        <tbody>
            @foreach($transaction->items as $item)
            <tr>
                <td style="width: 65%;">
                    <div class="item-name">{{ $item->product->nama }}</div>
                    <div class="item-detail">{{ $item->qty }} x @{{ number_format($item->harga_jual, 0, ',', '.') }}</div>
                </td>
                <td class="text-right" style="width: 35%;">
                    <div class="item-total">{{ number_format($item->subtotal, 0, ',', '.') }}</div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    
    <div class="divider-thick"></div>
    
    <div class="summary-row">
        <span class="summary-label">Subtotal:</span>
        <span class="summary-value">{{ number_format($transaction->total, 0, ',', '.') }}</span>
    </div>
    <div class="summary-row">
        <span class="summary-label">Bayar:</span>
        <span class="summary-value">{{ number_format($transaction->bayar, 0, ',', '.') }}</span>
    </div>
    <div class="summary-row" style="font-size: 8px; margin-top: 1px; padding-top: 1px; border-top: 1px dotted #000;">
        <span class="summary-label"><strong>Kembali:</strong></span>
        <span class="summary-value"><strong>{{ number_format($transaction->kembalian, 0, ',', '.') }}</strong></span>
    </div>
    
    <div class="divider-thick"></div>
    
    @if($receiptFooter)
    <div class="footer">
        {{ $receiptFooter }}
    </div>
    @endif
    
    <div class="footer">
        TERIMA KASIH<br>
        Barang tidak dapat ditukar/dikembalikan
    </div>
    
    <script>
        window.onload = function() {
            window.print();
        };
    </script>
</body>
</html>
