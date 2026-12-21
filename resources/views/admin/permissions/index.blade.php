@extends('layouts.app')

@section('title', 'Permission & Peran')
@section('page-title', 'Permission & Peran')

@section('content')

<div class="container-fluid">

    <div class="card shadow-sm border-0">

        <div class="card-header bg-white">
            <h4 class="mb-1">Matriks Permission per Peran</h4>
            <small class="text-muted">
                Centang izin untuk setiap peran lalu simpan. Perubahan berlaku langsung untuk semua pengguna
                pada peran tersebut. Peran <strong>Admin (super admin)</strong> selalu memiliki seluruh izin.
            </small>
        </div>

        <div class="card-body">

            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('admin.permissions.update') }}">
                @csrf
                @method('PUT')

                <div class="table-responsive">
                    <table class="table table-bordered table-sm align-middle">

                        <thead class="table-light">
                            <tr>
                                <th>Permission</th>
                                @foreach($roles as $role)
                                    <th class="text-center">
                                        {{ ucfirst($role->name) }}
                                        @if($role->name === 'admin')
                                            <span class="badge bg-dark">Super Admin</span>
                                        @endif
                                        <div class="small text-muted fw-normal">{{ $role->users_count }} user</div>
                                    </th>
                                @endforeach
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($permissions as $permission)
                                <tr>
                                    <td><code>{{ $permission->name }}</code></td>

                                    @foreach($roles as $role)
                                        @php
                                            $has = $role->permissions->contains('name', $permission->name);
                                        @endphp
                                        <td class="text-center">
                                            @if($role->name === 'admin')
                                                <input type="checkbox" class="form-check-input" checked disabled
                                                       title="Super admin selalu memiliki seluruh izin">
                                            @else
                                                <input type="checkbox" class="form-check-input"
                                                       name="perms[{{ $role->name }}][]"
                                                       value="{{ $permission->name }}"
                                                       {{ $has ? 'checked' : '' }}>
                                            @endif
                                        </td>
                                    @endforeach
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="{{ $roles->count() + 1 }}" class="text-center text-muted">
                                        Belum ada permission. Jalankan RolePermissionSeeder.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>

                    </table>
                </div>

                <div class="d-flex justify-content-between align-items-center mt-3">
                    <small class="text-muted">
                        Catatan: menjalankan <code>php artisan db:seed --class=RolePermissionSeeder</code>
                        akan mengembalikan izin ke daftar default di kode.
                    </small>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-1"></i> Simpan Permission
                    </button>
                </div>
            </form>

        </div>
    </div>

</div>

@endsection
