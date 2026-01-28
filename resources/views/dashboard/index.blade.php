@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<!-- Inner Banner -->
<div class="inner-banner inner-bg1">
    <div class="container">
        <div class="inner-title text-center">
            <h3>Dashboard</h3>
            <ul>
                <li>
                    <a href="{{ route('dashboard') }}">Home</a>
                </li>
                <li>
                    <i class='bx bxs-chevrons-right'></i>
                </li>
                <li>Dashboard</li>
            </ul>
        </div>
    </div>
</div>
<!-- Inner Banner End -->

<!-- Start Dashboard Area -->
<section class="ptb-100">
    <div class="container">
        @if(in_array(auth()->user()->role, ['superadmin', 'admin', 'manajer']) && isset($stats))
        <div class="row">
            <div class="col-lg-3 col-md-6 col-sm-6">
                <div class="single-counter">
                    <div class="counter-content">
                        <h3>{{ number_format($stats['total_products'] ?? 0) }}</h3>
                        <p>Total Barang</p>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 col-sm-6">
                <div class="single-counter">
                    <div class="counter-content">
                        <h3>{{ number_format($stats['total_transactions_today'] ?? 0) }}</h3>
                        <p>Transaksi Hari Ini</p>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 col-sm-6">
                <div class="single-counter">
                    <div class="counter-content">
                        <h3>Rp {{ number_format($stats['total_sales_today'] ?? 0, 0, ',', '.') }}</h3>
                        <p>Penjualan Hari Ini</p>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 col-sm-6">
                <div class="single-counter">
                    <div class="counter-content">
                        <h3>Rp {{ number_format($stats['total_sales_month'] ?? 0, 0, ',', '.') }}</h3>
                        <p>Penjualan Bulan Ini</p>
                    </div>
                </div>
            </div>
        </div>
        @endif

        @if(in_array(auth()->user()->role, ['superadmin', 'admin', 'manajer']))
        <div class="row mt-5">
            <div class="col-12">
                <div class="section-title text-center">
                    <span>Transaksi</span>
                    <h2>Transaksi Terakhir</h2>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Invoice</th>
                                <th>Kasir</th>
                                <th>Total</th>
                                <th>Tanggal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if(isset($recentTransactions) && $recentTransactions->count() > 0)
                                @foreach($recentTransactions as $transaction)
                                <tr>
                                    <td>{{ $transaction->invoice_number }}</td>
                                    <td>{{ $transaction->user->name }}</td>
                                    <td>Rp {{ number_format($transaction->total, 0, ',', '.') }}</td>
                                    <td>{{ $transaction->created_at->format('d/m/Y H:i') }}</td>
                                </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="4" class="text-center">Belum ada transaksi</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        @else
        <div class="row">
            <div class="col-12">
                <div class="section-title text-center">
                    <span>Selamat Datang</span>
                    <h2>Dashboard Kasir</h2>
                    <p>Silakan akses menu Kasir untuk memulai transaksi</p>
                </div>
                <div class="text-center mt-4">
                    <a href="{{ route('transaction.index') }}" class="default-btn btn-two">
                        <i class='bx bx-cart'></i> Buka Kasir
                    </a>
                </div>
            </div>
        </div>
        @endif
    </div>
</section>
<!-- End Dashboard Area -->
@endsection
