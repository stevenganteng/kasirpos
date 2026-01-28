@extends('layouts.auth')

@section('title', 'Sign Up')

@section('content')

<!-- Inner Banner -->
<div class="inner-banner inner-bg6">
    <div class="container">
        <div class="inner-title text-center">
            <h3>Sign Up</h3>
            <ul>
                <li>
                    <a href="{{ url('/') }}">Home</a>
                </li>
                <li>
                    <i class='bx bxs-chevrons-right'></i>
                </li>
                <li>Sign Up</li>
            </ul>
        </div>
    </div>
</div>
<!-- Inner Banner End -->

<!-- Start Sign Up Area -->
<section class="sign-up-area ptb-100">
    <div class="container">
        <div class="section-title text-center">
            <span>Sign Up</span>
            <h2>Create An Account!</h2>
            <p>
                It is a long established fact that a reader will be distracted by
                the readable content of a page when looking at its layout.
            </p>
        </div>

        <div class="contact-wrap-form log-in-width">
            @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <div class="row">
                    <div class="col-12">
                        <div class="form-group">
                            <input
                                class="form-control @error('name') is-invalid @enderror"
                                type="text"
                                name="name"
                                placeholder="Nama Lengkap"
                                value="{{ old('name') }}"
                                required
                                autofocus
                            >
                            @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="form-group">
                            <input
                                class="form-control @error('email') is-invalid @enderror"
                                type="email"
                                name="email"
                                placeholder="Email"
                                value="{{ old('email') }}"
                                required
                            >
                            @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="form-group">
                            <input
                                class="form-control @error('password') is-invalid @enderror"
                                type="password"
                                name="password"
                                placeholder="Password"
                                required
                            >
                            @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="form-group">
                            <input
                                class="form-control"
                                type="password"
                                name="password_confirmation"
                                placeholder="Confirm Password"
                                required
                            >
                        </div>
                    </div>

                    <div class="col-12 text-center">
                        <button class="default-btn btn-two" type="submit">
                            Sign Up
                        </button>
                    </div>

                    <div class="col-12">
                        <p class="account-desc">
                            Already have an account?
                            <a href="{{ route('login') }}">Sign In</a>
                        </p>
                    </div>
                </div>
            </form>
        </div>
    </div>
</section>
<!-- End Sign Up Area -->

@endsection
