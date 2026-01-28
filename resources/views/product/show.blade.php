@extends('layouts.app')

@section('title', 'Detail Barang')

@section('content')
<!-- Inner Banner -->
<div class="inner-banner inner-bg2">
    <div class="container">
        <div class="inner-title text-center">
            <h3>Detail Barang</h3>
            <ul>
                <li>
                    <a href="{{ route('dashboard') }}">Home</a>
                </li>
                <li>
                    <i class='bx bxs-chevrons-right'></i>
                </li>
                <li>Detail Barang</li>
            </ul>
        </div>
    </div>
</div>
<!-- Inner Banner End -->

<!-- Start Product Detail Area -->
<section class="ptb-100">
    <div class="container">
        <div class="row mb-4">
            <div class="col-md-6">
                <div class="section-title">
                    <span>Master Data</span>
                    <h2>{{ $product->nama }}</h2>
                </div>
            </div>
            <div class="col-md-6 text-end">
                <a href="{{ route('product.edit', $product->id) }}" class="default-btn btn-two">
                    <i class='bx bx-edit'></i> Edit
                </a>
                <a href="{{ route('product.index') }}" class="default-btn">
                    <i class='bx bx-arrow-back'></i> Kembali
                </a>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6">
                <div class="contact-wrap-form">
                    <h4>Informasi Barang</h4>
                    <table class="table table-bordered">
                        <tr>
                            <th width="40%">Kode Barang</th>
                            <td>{{ $product->kode_barang }}</td>
                        </tr>
                        <tr>
                            <th>Nama</th>
                            <td>{{ $product->nama }}</td>
                        </tr>
                        <tr>
                            <th>Kategori</th>
                            <td>{{ $product->category->name }}</td>
                        </tr>
                        <tr>
                            <th>Harga Beli</th>
                            <td>Rp {{ number_format($product->harga_beli, 0, ',', '.') }}</td>
                        </tr>
                        <tr>
                            <th>Harga Jual</th>
                            <td>Rp {{ number_format($product->harga_jual, 0, ',', '.') }}</td>
                        </tr>
                        <tr>
                            <th>Barcode</th>
                            <td>{{ $product->barcode }}</td>
                        </tr>
                    </table>
                </div>
            </div>

            <div class="col-md-6">
                <div class="contact-wrap-form">
                    <h4>Barcode</h4>
                    @if($product->barcode && strlen($product->barcode) == 13)
                    <div style="text-align: center; padding: 20px; background: #fff; border: 1px solid #ddd; border-radius: 5px;">
                        <img src="{{ route('barcode.product', $product->id) }}?width=500&height=180" 
                             alt="Barcode {{ $product->barcode }}" 
                             id="barcode-img"
                             style="max-width: 100%; height: auto; margin-bottom: 10px; image-rendering: -webkit-optimize-contrast; image-rendering: crisp-edges;">
                        <p style="font-size: 18px; font-weight: bold; margin: 0;">{{ $product->barcode }}</p>
                        <small class="text-muted">EAN-13 Barcode (Scannable)</small>
                        <div class="mt-3">
                            <button onclick="printBarcode()" class="default-btn btn-two">
                                <i class='bx bx-printer'></i> Print Barcode
                            </button>
                            <a href="{{ route('barcode.product', $product->id) }}?width=600&height=220" 
                               target="_blank" 
                               class="default-btn" 
                               download="barcode-{{ $product->barcode }}.png">
                                <i class='bx bx-download'></i> Download
                            </a>
                        </div>
                    </div>
                    @else
                    <div class="alert alert-warning">
                        Barcode tidak valid atau belum di-generate. Silakan edit produk untuk generate barcode.
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>
<!-- End Product Detail Area -->

@push('scripts')
<script>
function printBarcode() {
    const barcodeUrl = '{{ route("barcode.product", $product->id) }}?width=600&height=220';
    const printWindow = window.open(barcodeUrl, '_blank');
    printWindow.onload = function() {
        setTimeout(() => {
            printWindow.print();
        }, 500);
    };
}
</script>
@endpush
@endsection
