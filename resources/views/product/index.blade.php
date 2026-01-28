@extends('layouts.app')

@section('title', 'Barang')

@section('content')
<!-- Inner Banner -->
<div class="inner-banner inner-bg2">
    <div class="container">
        <div class="inner-title text-center">
            <h3>Barang</h3>
            <ul>
                <li>
                    <a href="{{ route('dashboard') }}">Home</a>
                </li>
                <li>
                    <i class='bx bxs-chevrons-right'></i>
                </li>
                <li>Barang</li>
            </ul>
        </div>
    </div>
</div>
<!-- Inner Banner End -->

<!-- Start Product Area -->
<section class="ptb-100">
    <div class="container">
        <div class="row mb-4">
            <div class="col-md-6">
                <div class="section-title">
                    <span>Master Data</span>
                    <h2>Daftar Barang</h2>
                </div>
            </div>
            <div class="col-md-6 text-end">
                <a href="{{ route('product.create') }}" class="default-btn btn-two">
                    <i class='bx bx-plus'></i> Tambah Barang
                </a>
            </div>
        </div>

        <div class="row mb-4">
            <div class="col-12">
                <div class="contact-wrap-form">
                    <form method="GET" action="{{ route('product.index') }}">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <input type="text" class="form-control" name="search" 
                                           placeholder="Cari nama/kode/barcode..." value="{{ request('search') }}">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <select class="form-control" name="category_id">
                                        <option value="">Semua Kategori</option>
                                        @foreach($categories as $category)
                                        <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <button type="submit" class="default-btn btn-two w-100">Cari</button>
                            </div>
                            <div class="col-md-2">
                                <a href="{{ route('product.index') }}" class="default-btn w-100">Reset</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Kode</th>
                                <th>Nama</th>
                                <th>Kategori</th>
                                <th>Harga Beli</th>
                                <th>Harga Jual</th>
                                <th>Barcode</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($products as $index => $product)
                            <tr>
                                <td>{{ $products->firstItem() + $index }}</td>
                                <td>{{ $product->kode_barang }}</td>
                                <td>{{ $product->nama }}</td>
                                <td>{{ $product->category->name }}</td>
                                <td>Rp {{ number_format($product->harga_beli, 0, ',', '.') }}</td>
                                <td>Rp {{ number_format($product->harga_jual, 0, ',', '.') }}</td>
                                <td>
                                    @if($product->barcode)
                                    <div style="text-align: center;">
                                        <img src="{{ route('barcode.product', $product->id) }}?width=250&height=90" 
                                             alt="Barcode {{ $product->barcode }}" 
                                             style="max-width: 250px; height: auto; image-rendering: -webkit-optimize-contrast; image-rendering: crisp-edges;">
                                        <br><small>{{ $product->barcode }}</small>
                                    </div>
                                    @else
                                    <small>-</small>
                                    @endif
                                </td>
                                <td>
                                    <div style="display: flex; gap: 5px; flex-wrap: wrap;">
                                        <a href="{{ route('product.edit', $product->id) }}" class="default-btn btn-sm">
                                            <i class='bx bx-edit'></i> Edit
                                        </a>
                                        @if($product->barcode && strlen($product->barcode) == 13)
                                        <a href="{{ route('barcode.print58mm', $product->id) }}" 
                                           target="_blank" 
                                           class="default-btn btn-sm" 
                                           style="background: #28a745;">
                                            <i class='bx bx-printer'></i> 58mm
                                        </a>
                                        <a href="{{ route('barcode.print80mm', $product->id) }}" 
                                           target="_blank" 
                                           class="default-btn btn-sm" 
                                           style="background: #17a2b8;">
                                            <i class='bx bx-printer'></i> 80mm
                                        </a>
                                        @endif
                                        @if(auth()->user()->role === 'superadmin')
                                        <form action="{{ route('product.destroy', $product->id) }}" method="POST" 
                                              class="d-inline" onsubmit="return confirm('Yakin ingin menghapus?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="default-btn btn-sm" style="background: #dc3545;">
                                                <i class='bx bx-trash'></i> Hapus
                                            </button>
                                        </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="8" class="text-center">Tidak ada data</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
                <div class="mt-3">
                    {{ $products->links() }}
                </div>
            </div>
        </div>
    </div>
</section>
<!-- End Product Area -->
@endsection
