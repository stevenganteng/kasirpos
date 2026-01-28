@extends('layouts.app')

@section('title', 'Edit Barang')

@section('content')
<!-- Inner Banner -->
<div class="inner-banner inner-bg2">
    <div class="container">
        <div class="inner-title text-center">
            <h3>Edit Barang</h3>
            <ul>
                <li>
                    <a href="{{ route('dashboard') }}">Home</a>
                </li>
                <li>
                    <i class='bx bxs-chevrons-right'></i>
                </li>
                <li>Edit Barang</li>
            </ul>
        </div>
    </div>
</div>
<!-- Inner Banner End -->

<!-- Start Product Form Area -->
<section class="ptb-100">
    <div class="container">
        <div class="contact-wrap-form">
            <form action="{{ route('product.update', $product->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Kode Barang <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('kode_barang') is-invalid @enderror" 
                                   name="kode_barang" value="{{ old('kode_barang', $product->kode_barang) }}" required>
                            @error('kode_barang')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Nama Barang <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('nama') is-invalid @enderror" 
                                   name="nama" value="{{ old('nama', $product->nama) }}" required>
                            @error('nama')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Kategori <span class="text-danger">*</span></label>
                            <select class="form-control @error('category_id') is-invalid @enderror" 
                                    name="category_id" required>
                                <option value="">Pilih Kategori</option>
                                @foreach($categories as $category)
                                <option value="{{ $category->id }}" 
                                        {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                                @endforeach
                            </select>
                            @error('category_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Barcode</label>
                            <input type="text" class="form-control @error('barcode') is-invalid @enderror" 
                                   name="barcode" value="{{ old('barcode', $product->barcode) }}" 
                                   id="barcode-input" onchange="updateBarcodePreview()">
                            @error('barcode')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Isi barcode manual (bisa angka atau huruf/angka). Kosongkan untuk keep barcode yang sudah ada. Barcode tidak akan di-generate otomatis jika sudah ada.</small>
                            
                            @if($product->barcode)
                            <div class="mt-2" id="barcode-preview">
                                <label>Preview Barcode:</label>
                                <div style="text-align: center; padding: 10px; background: #fff; border: 1px solid #ddd; border-radius: 5px;">
                                    <img src="{{ route('barcode.product', $product->id) }}?width=200&height=70" 
                                         alt="Barcode Preview" 
                                         id="barcode-image"
                                         style="max-width: 100%; height: auto; image-rendering: -webkit-optimize-contrast; image-rendering: crisp-edges;">
                                    <p id="barcode-text" style="margin: 5px 0 0 0; font-weight: bold;">{{ $product->barcode }}</p>
                                </div>
                            </div>
                            @else
                            <div class="mt-2" id="barcode-preview" style="display: none;">
                                <label>Preview Barcode:</label>
                                <div style="text-align: center; padding: 10px; background: #fff; border: 1px solid #ddd; border-radius: 5px;">
                                    <img src="" alt="Barcode Preview" id="barcode-image" style="max-width: 100%; height: auto; image-rendering: -webkit-optimize-contrast; image-rendering: crisp-edges;">
                                    <p id="barcode-text" style="margin: 5px 0 0 0; font-weight: bold;"></p>
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Harga Beli <span class="text-danger">*</span></label>
                            <input type="number" class="form-control @error('harga_beli') is-invalid @enderror" 
                                   name="harga_beli" value="{{ old('harga_beli', $product->harga_beli) }}" 
                                   min="0" step="100" required>
                            @error('harga_beli')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Harga Jual <span class="text-danger">*</span></label>
                            <input type="number" class="form-control @error('harga_jual') is-invalid @enderror" 
                                   name="harga_jual" value="{{ old('harga_jual', $product->harga_jual) }}" 
                                   min="0" step="100" required>
                            @error('harga_jual')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-12 text-center">
                        <button type="submit" class="default-btn btn-two">Update</button>
                        <a href="{{ route('product.index') }}" class="default-btn">Batal</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</section>
<!-- End Product Form Area -->

@push('scripts')
<script>
function updateBarcodePreview() {
    const barcode = document.getElementById('barcode-input').value.trim();
    const previewDiv = document.getElementById('barcode-preview');
    
    if (barcode && barcode.length > 0) {
        if (previewDiv) {
            previewDiv.style.display = 'block';
            // Encode barcode for URL (handle special characters)
            const encodedBarcode = encodeURIComponent(barcode);
            document.getElementById('barcode-image').src = `/barcode/${encodedBarcode}?width=200&height=70`;
            document.getElementById('barcode-text').textContent = barcode;
        }
    } else if (previewDiv) {
        previewDiv.style.display = 'none';
    }
}

// Update preview on input
$('#barcode-input').on('input', function() {
    updateBarcodePreview();
});
</script>
@endpush
@endsection
