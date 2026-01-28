@extends('layouts.app')

@section('title', 'User')

@section('content')
<!-- Inner Banner -->
<div class="inner-banner inner-bg3">
    <div class="container">
        <div class="inner-title text-center">
            <h3>User</h3>
            <ul>
                <li>
                    <a href="{{ route('dashboard') }}">Home</a>
                </li>
                <li>
                    <i class='bx bxs-chevrons-right'></i>
                </li>
                <li>User</li>
            </ul>
        </div>
    </div>
</div>
<!-- Inner Banner End -->

<!-- Start User Area -->
<section class="ptb-100">
    <div class="container">
        <div class="row mb-4">
            <div class="col-md-6">
                <div class="section-title">
                    <span>Manajemen</span>
                    <h2>Daftar User</h2>
                </div>
            </div>
            <div class="col-md-6 text-end">
                <a href="{{ route('user.create') }}" class="default-btn btn-two">
                    <i class='bx bx-plus'></i> Tambah User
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
                                <th>Email</th>
                                <th>Role</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($users as $index => $user)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $user->name }}</td>
                                <td>{{ $user->email }}</td>
                                <td>
                                    <span class="badge bg-primary">{{ ucfirst(str_replace('_', ' ', $user->role)) }}</span>
                                </td>
                                <td>
                                    <a href="{{ route('user.edit', $user->id) }}" class="default-btn btn-sm">
                                        <i class='bx bx-edit'></i> Edit
                                    </a>
                                    @if(auth()->user()->role === 'superadmin' && $user->id !== auth()->id())
                                    <form action="{{ route('user.destroy', $user->id) }}" method="POST" 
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
<!-- End User Area -->
@endsection
