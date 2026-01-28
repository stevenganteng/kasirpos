@extends('layouts.app')

@section('title', 'Kategori')

@section('content')
<!-- Inner Banner -->
<div class="inner-banner inner-bg2">
    <div class="container">
        <div class="inner-title text-center">
            <h3>Kategori</h3>
            <ul>
                <li>
                    <a href="{{ route('dashboard') }}">Home</a>
                </li>
                <li>
                    <i class='bx bxs-chevrons-right'></i>
                </li>
                <li>Kategori</li>
            </ul>
        </div>
    </div>
</div>
<!-- Inner Banner End -->

<!-- Start Category Area -->
<section class="ptb-100">
    <div class="container">
        <div class="row mb-4">
            <div class="col-md-6">
                <div class="section-title">
                    <span>Master Data</span>
                    <h2>Daftar Kategori</h2>
                </div>
            </div>
            <div class="col-md-6 text-end">
                <a href="{{ route('category.create') }}" class="default-btn btn-two">
                    <i class='bx bx-plus'></i> Tambah Kategori
                </a>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama</th>
                                <th>Deskripsi</th>
                                <th>Jumlah Produk</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($categories as $index => $category)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $category->name }}</td>
                                <td>{{ $category->description ?? '-' }}</td>
                                <td>{{ $category->products_count }}</td>
                                <td>
                                    <a href="{{ route('category.edit', $category->id) }}" class="default-btn btn-sm">
                                        <i class='bx bx-edit'></i> Edit
                                    </a>
                                    @if(auth()->user()->role === 'superadmin')
                                    <form action="{{ route('category.destroy', $category->id) }}" method="POST" 
                                          class="d-inline" onsubmit="return confirm('Yakin ingin menghapus?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="default-btn btn-sm" style="background: #dc3545;">
                                            <i class='bx bx-trash'></i> Hapus
                                        </button>
                                    </form>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center">Tidak ada data</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- End Category Area -->
@endsection
