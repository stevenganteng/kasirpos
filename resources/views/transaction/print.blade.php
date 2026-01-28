<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Nota - {{ $transaction->invoice_number }}</title>
    <style>
        @media print {
            @page {
                size: A4;
                margin: 15mm;
            }
            * {
                margin: 0;
                padding: 0;
                box-sizing: border-box;
            }
        }
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Courier New', monospace;
            max-width: 200mm;
            margin: 0 auto;
            padding: 15px;
            font-size: 11px;
            line-height: 1.4;
        }
        .text-center {
            text-align: center;
        }
        .logo {
            max-width: 150px;
            height: auto;
            margin: 5px auto;
            display: block;
        }
        .store-name {
            font-weight: bold;
            font-size: 18px;
            margin: 5px 0;
            letter-spacing: 1px;
        }
        .store-address {
            font-size: 10px;
            margin: 3px 0;
            line-height: 1.3;
        }
        .divider {
            border-top: 1px dotted #000;
            margin: 8px 0;
        }
        .divider-thick {
            border-top: 2px solid #000;
            margin: 10px 0;
        }
        .info-section {
            margin: 5px 0;
            font-size: 10px;
        }
        .info-line {
            margin: 2px 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 8px 0;
        }
        table.item-table th {
            background-color: #f0f0f0;
            padding: 5px;
            font-size: 10px;
            border-bottom: 1px solid #000;
            text-align: left;
        }
        table.item-table th.text-right {
            text-align: right;
        }
        table.item-table td {
            padding: 4px 5px;
            font-size: 10px;
            border-bottom: 1px dotted #ddd;
        }
        .text-right {
            text-align: right;
        }
        .text-bold {
            font-weight: bold;
        }
        .summary-section {
            margin-top: 10px;
        }
        .summary-row {
            display: flex;
            justify-content: space-between;
            margin: 3px 0;
            font-size: 11px;
        }
        .summary-label {
            flex: 1;
        }
        .summary-value {
            text-align: right;
            font-weight: bold;
            flex: 1;
        }
        .summary-total {
            font-size: 13px;
            margin-top: 5px;
            padding-top: 5px;
            border-top: 2px solid #000;
        }
        .footer {
            font-size: 9px;
            text-align: center;
            margin-top: 15px;
            line-height: 1.4;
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
    
    <div class="info-section">
        <div class="info-line"><strong>INVOICE:</strong> {{ $transaction->invoice_number }}</div>
        <div class="info-line"><strong>TANGGAL:</strong> {{ $transaction->created_at->format('d/m/Y H:i:s') }}</div>
        <div class="info-line"><strong>KASIR:</strong> {{ $transaction->user->name }}</div>
    </div>
    
    <div class="divider"></div>
    
    <table class="item-table">
        <thead>
            <tr>
                <th>No</th>
                <th>Barang</th>
                <th class="text-right">Qty</th>
                <th class="text-right">Harga</th>
                <th class="text-right">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($transaction->items as $index => $item)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>
                    <strong>{{ $item->product->nama }}</strong><br>
                    <small style="font-size: 9px; color: #666;">{{ $item->product->kode_barang }}</small>
                </td>
                <td class="text-right">{{ $item->qty }}</td>
                <td class="text-right">Rp {{ number_format($item->harga_jual, 0, ',', '.') }}</td>
                <td class="text-right"><strong>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</strong></td>
            </tr>
            @endforeach
        </tbody>
    </table>
    
    <div class="divider-thick"></div>
    
    <div class="summary-section">
        <div class="summary-row">
            <span class="summary-label">SUBTOTAL:</span>
            <span class="summary-value">Rp {{ number_format($transaction->total, 0, ',', '.') }}</span>
        </div>
        <div class="summary-row">
            <span class="summary-label">BAYAR:</span>
            <span class="summary-value">Rp {{ number_format($transaction->bayar, 0, ',', '.') }}</span>
        </div>
        <div class="summary-row summary-total">
            <span class="summary-label"><strong>KEMBALIAN:</strong></span>
            <span class="summary-value"><strong>Rp {{ number_format($transaction->kembalian, 0, ',', '.') }}</strong></span>
        </div>
    </div>
    
    <div class="divider-thick"></div>
    
    @if($receiptFooter)
    <div class="footer">
        {{ $receiptFooter }}
    </div>
    @endif
    
    <div class="footer">
        <strong>TERIMA KASIH</strong><br>
        Barang yang sudah dibeli tidak dapat ditukar/dikembalikan
    </div>
    
    <script>
        window.onload = function() {
            window.print();
        };
    </script>
</body>
</html>
