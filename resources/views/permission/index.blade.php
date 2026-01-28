@extends('layouts.app')

@section('title', 'Hak Akses')

@section('content')
<!-- Inner Banner -->
<div class="inner-banner inner-bg5">
    <div class="container">
        <div class="inner-title text-center">
            <h3>Hak Akses</h3>
            <ul>
                <li>
                    <a href="{{ route('dashboard') }}">Home</a>
                </li>
                <li>
                    <i class='bx bxs-chevrons-right'></i>
                </li>
                <li>Hak Akses</li>
            </ul>
        </div>
    </div>
</div>
<!-- Inner Banner End -->

<!-- Start Permission Area -->
<section class="ptb-100">
    <div class="container">
        <div class="row mb-4">
            <div class="col-md-6">
                <div class="section-title">
                    <span>System</span>
                    <h2>Kelola Hak Akses</h2>
                </div>
            </div>
            <div class="col-md-6 text-end">
                <form action="{{ route('permission.sync') }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="default-btn btn-two" onclick="return confirm('Sync semua permissions? Ini akan membuat permissions default jika belum ada.')">
                        <i class='bx bx-sync'></i> Sync Permissions
                    </button>
                </form>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th style="width: 25%;">Permission</th>
                                @foreach($roles as $role)
                                <th class="text-center" style="width: 15%;">
                                    {{ ucfirst(str_replace('_', ' ', $role)) }}
                                </th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($permissions as $group => $groupPermissions)
                            <tr style="background-color: #f8f9fa;">
                                <td colspan="{{ count($roles) + 1 }}" class="text-bold" style="font-weight: bold; padding: 8px;">
                                    <i class='bx bx-folder'></i> {{ ucfirst(str_replace('_', ' ', $group)) }}
                                </td>
                            </tr>
                            @foreach($groupPermissions as $permission)
                            <tr>
                                <td>
                                    <div><strong>{{ $permission->display_name }}</strong></div>
                                    <small class="text-muted">{{ $permission->name }}</small>
                                    @if($permission->description)
                                    <br><small style="font-size: 10px;">{{ $permission->description }}</small>
                                    @endif
                                </td>
                                @foreach($roles as $role)
                                <td class="text-center">
                                    @if($role === 'superadmin')
                                    <span class="badge bg-success" title="Superadmin memiliki semua akses">✓</span>
                                    @else
                                    <input type="checkbox" 
                                           name="permissions[{{ $role }}][]" 
                                           value="{{ $permission->id }}"
                                           class="permission-checkbox"
                                           data-role="{{ $role }}"
                                           data-permission="{{ $permission->id }}"
                                           {{ in_array($permission->name, $rolePermissions[$role] ?? []) ? 'checked' : '' }}>
                                    @endif
                                </td>
                                @endforeach
                            </tr>
                            @endforeach
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="row mt-4">
            <div class="col-12 text-center">
                <button type="button" class="default-btn btn-two" id="btn-save-permissions">
                    <i class='bx bx-save'></i> Simpan Semua Perubahan
                </button>
            </div>
        </div>
    </div>
</section>
<!-- End Permission Area -->

@push('scripts')
<script>
// Save all changes
$('#btn-save-permissions').on('click', function() {
    // Collect all current checkbox states for each role
    const rolesToSave = {};
    const roles = ['admin', 'leader_kasir', 'kasir', 'manajer'];
    
    roles.forEach(function(role) {
        rolesToSave[role] = [];
        $('.permission-checkbox[data-role="' + role + '"]:checked').each(function() {
            rolesToSave[role].push(parseInt($(this).val()));
        });
    });
    
    if (!confirm('Yakin ingin menyimpan semua perubahan hak akses?')) {
        return;
    }
    
    let saved = 0;
    let failed = 0;
    const total = roles.length;
    
    // Save each role's permissions
    roles.forEach(function(role) {
        $.ajax({
            url: '{{ url("permission/role") }}/' + role,
            method: 'POST',
            data: {
                permissions: rolesToSave[role],
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                saved++;
                if (saved + failed === total) {
                    if (failed === 0) {
                        alert('Semua perubahan berhasil disimpan!');
                        location.reload();
                    } else {
                        alert('Beberapa perubahan gagal disimpan. Halaman akan di-refresh.');
                        location.reload();
                    }
                }
            },
            error: function(xhr) {
                failed++;
                console.error('Failed to save for role:', role, xhr);
                if (saved + failed === total) {
                    if (failed > 0) {
                        alert('Beberapa perubahan gagal disimpan. Halaman akan di-refresh.');
                    }
                    location.reload();
                }
            }
        });
    });
});
</script>
@endpush
@endsection
