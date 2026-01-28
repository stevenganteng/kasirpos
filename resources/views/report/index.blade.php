@extends('layouts.app')

@section('title', 'Laporan')

@push('styles')
<script src="https://cdn.jsdelivr.net/npm/echarts@5.4.3/dist/echarts.min.js"></script>
@endpush

@section('content')
<!-- Inner Banner -->
<div class="inner-banner inner-bg4">
    <div class="container">
        <div class="inner-title text-center">
            <h3>Laporan</h3>
            <ul>
                <li>
                    <a href="{{ route('dashboard') }}">Home</a>
                </li>
                <li>
                    <i class='bx bxs-chevrons-right'></i>
                </li>
                <li>Laporan</li>
            </ul>
        </div>
    </div>
</div>
<!-- Inner Banner End -->

<!-- Start Report Area -->
<section class="ptb-100">
    <div class="container">
        <div class="section-title text-center">
            <span>Laporan</span>
            <h2>Laporan Transaksi & Keuangan</h2>
        </div>

        <div class="contact-wrap-form mb-4">
            <form method="GET" action="{{ route('report.index') }}">
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Bulan</label>
                            <select class="form-control" name="month">
                                @for($i = 1; $i <= 12; $i++)
                                <option value="{{ $i }}" {{ $month == $i ? 'selected' : '' }}>
                                    {{ date('F', mktime(0, 0, 0, $i, 1)) }}
                                </option>
                                @endfor
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Tahun</label>
                            <select class="form-control" name="year">
                                @for($i = now()->year; $i >= now()->year - 5; $i--)
                                <option value="{{ $i }}" {{ $year == $i ? 'selected' : '' }}>{{ $i }}</option>
                                @endfor
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>&nbsp;</label>
                            <button type="submit" class="default-btn btn-two w-100">Filter</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>

        <div class="row mb-4">
            <div class="col-lg-3 col-md-6 col-sm-6">
                <div class="single-counter">
                    <div class="counter-content">
                        <h3>{{ number_format($totalTransaksi) }}</h3>
                        <p>Total Transaksi</p>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 col-sm-6">
                <div class="single-counter">
                    <div class="counter-content">
                        <h3>Rp {{ number_format($totalPenjualan, 0, ',', '.') }}</h3>
                        <p>Total Penjualan</p>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 col-sm-6">
                <div class="single-counter">
                    <div class="counter-content">
                        <h3>Rp {{ number_format($totalModal, 0, ',', '.') }}</h3>
                        <p>Total Modal</p>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 col-sm-6">
                <div class="single-counter">
                    <div class="counter-content">
                        <h3>Rp {{ number_format($keuntungan, 0, ',', '.') }}</h3>
                        <p>Keuntungan</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mb-4">
            <div class="col-md-8">
                <div class="section-title">
                    <h3>Grafik Penjualan Bulanan</h3>
                </div>
                <div id="barChart" style="width: 100%; height: 400px;"></div>
            </div>
            <div class="col-md-4">
                <div class="section-title">
                    <h3>Modal vs Keuntungan</h3>
                </div>
                <div id="pieChart" style="width: 100%; height: 400px;"></div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="section-title">
                    <h3>Detail Transaksi</h3>
                </div>
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Invoice</th>
                                <th>Tanggal</th>
                                <th>Kasir</th>
                                <th>Total</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($transactions as $transaction)
                            <tr>
                                <td>{{ $transaction->invoice_number }}</td>
                                <td>{{ $transaction->created_at->format('d/m/Y H:i') }}</td>
                                <td>{{ $transaction->user->name }}</td>
                                <td>Rp {{ number_format($transaction->total, 0, ',', '.') }}</td>
                                <td>
                                    <a href="{{ route('transaction.print', $transaction->id) }}" 
                                       target="_blank" class="default-btn btn-sm">
                                        <i class='bx bx-printer'></i> Print
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center">Tidak ada data transaksi</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- End Report Area -->

@push('scripts')
<script>
// Bar Chart
const barChart = echarts.init(document.getElementById('barChart'));
const barOption = {
    tooltip: {
        trigger: 'axis',
        formatter: function(params) {
            return params[0].name + '<br/>' + 
                   params[0].seriesName + ': Rp ' + 
                   new Intl.NumberFormat('id-ID').format(params[0].value);
        }
    },
    xAxis: {
        type: 'category',
        data: @json($chartLabels)
    },
    yAxis: {
        type: 'value',
        axisLabel: {
            formatter: function(value) {
                return 'Rp ' + new Intl.NumberFormat('id-ID').format(value);
            }
        }
    },
    series: [{
        name: 'Penjualan',
        type: 'bar',
        data: @json($chartData),
        itemStyle: {
            color: '#0d6efd'
        }
    }]
};
barChart.setOption(barOption);

// Pie Chart
const pieChart = echarts.init(document.getElementById('pieChart'));
const pieOption = {
    tooltip: {
        trigger: 'item',
        formatter: function(params) {
            return params.name + '<br/>' + 
                   'Rp ' + new Intl.NumberFormat('id-ID').format(params.value) + 
                   ' (' + params.percent + '%)';
        }
    },
    legend: {
        orient: 'vertical',
        left: 'left'
    },
    series: [{
        name: 'Keuangan',
        type: 'pie',
        radius: '50%',
        data: @json($pieChartData),
        emphasis: {
            itemStyle: {
                shadowBlur: 10,
                shadowOffsetX: 0,
                shadowColor: 'rgba(0, 0, 0, 0.5)'
            }
        }
    }]
};
pieChart.setOption(pieOption);

// Resize charts on window resize
window.addEventListener('resize', function() {
    barChart.resize();
    pieChart.resize();
});
</script>
@endpush
@endsection
