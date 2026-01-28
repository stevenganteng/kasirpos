@extends('layouts.app')

@section('title', 'Ubah PIN')

@section('content')
<!-- Inner Banner -->
<div class="inner-banner inner-bg7">
    <div class="container">
        <div class="inner-title text-center">
            <h3>Ubah PIN</h3>
            <ul>
                <li>
                    <a href="{{ route('dashboard') }}">Home</a>
                </li>
                <li>
                    <i class='bx bxs-chevrons-right'></i>
                </li>
                <li>Ubah PIN</li>
            </ul>
        </div>
    </div>
</div>
<!-- Inner Banner End -->

<section class="ptb-100">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-5 col-md-8">
                <div class="contact-wrap-form">
                    <div class="section-title text-center">
                        <h3><i class='bx bx-key'></i> Generate / Ubah PIN</h3>
                        <p>PIN digunakan untuk otorisasi pembatalan scan barang di kasir. Simpan PIN dengan baik dan
                            jangan dibagikan ke orang yang tidak berkepentingan.</p>
                    </div>

                    <form action="{{ route('profile.pin.update') }}" method="POST">
                        @csrf

                        <div class="form-group mb-3">
                            <label for="pin">PIN Baru</label>
                            <input type="password"
                                   name="pin"
                                   id="pin"
                                   class="form-control @error('pin') is-invalid @enderror"
                                   minlength="4"
                                   maxlength="6"
                                   required
                                   placeholder="4-6 digit angka">
                            @error('pin')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                            @enderror
                        </div>

                        <div class="form-group mb-4">
                            <label for="pin_confirmation">Konfirmasi PIN</label>
                            <input type="password"
                                   name="pin_confirmation"
                                   id="pin_confirmation"
                                   class="form-control"
                                   minlength="4"
                                   maxlength="6"
                                   required
                                   placeholder="Ulangi PIN">
                        </div>

                        <button type="submit" class="default-btn btn-two w-100">
                            <i class='bx bx-save'></i> Simpan PIN
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

