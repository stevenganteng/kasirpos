@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="container mt-4">

    <h2>Dashboard Sistem Ekskul</h2>
    <p>Selamat datang, {{ auth()->user()->name }}</p>

    <div class="row mt-4">

        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <h5>Pendaftaran Ekskul</h5>
                    <p>Siswa memilih maksimal 4 ekskul</p>
                    <a href="{{ route('registrasi-ekskul.index') }}" class="btn btn-primary btn-sm">Daftar Ekskul</a>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <h5>Jadwal Ekskul</h5>
                    <p>Senin sampai Jumat</p>
                    <a href="#" class="btn btn-primary btn-sm">Lihat Jadwal</a>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <h5>Absensi</h5>
                    <p>Data kehadiran ekskul</p>
                    <a href="#" class="btn btn-primary btn-sm">Lihat Absensi</a>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <h5>Nilai Ekskul</h5>
                    <p>Nilai dari instruktur</p>
                    <a href="#" class="btn btn-primary btn-sm">Lihat Nilai</a>
                </div>
            </div>
        </div>

    </div>

    <form method="POST" action="{{ route('logout') }}" class="mt-4">
        @csrf
        <button type="submit" class="btn btn-danger">Logout</button>
    </form>

</div>
@endsection
