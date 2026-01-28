@extends('layouts.app')

@section('title', 'Backup Database')

@section('content')
<!-- Inner Banner -->
<div class="inner-banner inner-bg7">
    <div class="container">
        <div class="inner-title text-center">
            <h3>Backup Database</h3>
            <ul>
                <li>
                    <a href="{{ route('dashboard') }}">Home</a>
                </li>
                <li>
                    <i class='bx bxs-chevrons-right'></i>
                </li>
                <li>Backup</li>
            </ul>
        </div>
    </div>
</div>
<!-- Inner Banner End -->

<section class="ptb-100">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6 col-md-8">
                <div class="contact-wrap-form">
                    <div class="section-title text-center">
                        <h3><i class='bx bx-cloud-download'></i> Export Database Sistem</h3>
                        <p>Menu ini hanya dapat diakses oleh <strong>Superadmin</strong>. Klik tombol di bawah untuk
                            mengunduh file backup database dalam format <code>.sql</code>.</p>
                    </div>

                    <div class="text-center mt-4">
                        <a href="{{ route('backup.download') }}" class="default-btn btn-two">
                            <i class='bx bx-download'></i> Download Backup Database
                        </a>
                    </div>

                    <div class="alert alert-warning mt-4" role="alert">
                        <strong>Catatan:</strong>
                        <ul class="mb-0">
                            <li>Simpan file backup di lokasi yang aman.</li>
                            <li>Backup ini berisi seluruh struktur dan data tabel database.</li>
                            <li>Gunakan file ini untuk restore jika terjadi kerusakan data pada sistem.</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

