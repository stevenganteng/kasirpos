@extends('layouts.app')

@section('title', 'Setting')

@section('content')
<!-- Inner Banner -->
<div class="inner-banner inner-bg5">
    <div class="container">
        <div class="inner-title text-center">
            <h3>Setting Nota</h3>
            <ul>
                <li>
                    <a href="{{ route('dashboard') }}">Home</a>
                </li>
                <li>
                    <i class='bx bxs-chevrons-right'></i>
                </li>
                <li>Setting</li>
            </ul>
        </div>
    </div>
</div>
<!-- Inner Banner End -->

<!-- Start Setting Area -->
<section class="ptb-100">
    <div class="container">
        <div class="section-title text-center">
            <span>Pengaturan</span>
            <h2>Setting Nota</h2>
        </div>

        <div class="contact-wrap-form">
            <form action="{{ route('setting.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row">
                    <div class="col-12">
                        <div class="form-group">
                            <label>Nama Toko <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('store_name') is-invalid @enderror" 
                                   name="store_name" 
                                   value="{{ old('store_name', $settings['store_name'] ?? 'POS Supermarket') }}" required>
                            @error('store_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="form-group">
                            <label>Alamat Toko</label>
                            <textarea class="form-control @error('store_address') is-invalid @enderror" 
                                      name="store_address" rows="3">{{ old('store_address', $settings['store_address'] ?? '') }}</textarea>
                            @error('store_address')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="form-group">
                            <label>Logo</label>
                            <input type="file" class="form-control @error('logo') is-invalid @enderror" 
                                   name="logo" accept="image/*">
                            @error('logo')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            @if(isset($settings['logo_path']) && file_exists(public_path('storage/' . $settings['logo_path'])))
                            <div class="mt-2">
                                <img src="{{ asset('storage/' . $settings['logo_path']) }}" 
                                     alt="Logo" style="max-height: 100px;">
                                <p class="text-muted small mt-1">Logo saat ini</p>
                            </div>
                            @endif
                            <small class="text-muted">Format: JPG, PNG, GIF. Maksimal 2MB</small>
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="form-group">
                            <label>Footer Nota</label>
                            <textarea class="form-control @error('receipt_footer') is-invalid @enderror" 
                                      name="receipt_footer" rows="3">{{ old('receipt_footer', $settings['receipt_footer'] ?? '') }}</textarea>
                            @error('receipt_footer')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Teks yang akan muncul di bagian bawah nota</small>
                        </div>
                    </div>

                    <div class="col-12 text-center">
                        <button type="submit" class="default-btn btn-two">
                            <i class='bx bx-save'></i> Simpan
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</section>
<!-- End Setting Area -->
@endsection
