@extends('dashboard.layouts.main')

@section('container')

<div class="d-flex justify-content-between align-items-center pt-3 pb-2 mb-4 border-bottom">
    <div>
        <h1 class="h3 fw-bold mb-1">👥 Data User</h1>
        <p class="text-muted mb-0">Daftar pengguna yang masuk ke sistem</p>
    </div>
</div>

@if (session()->has('success'))
    <div class="alert alert-success col-lg-8">
        {{ session('success') }}
    </div>
@endif

<div class="card shadow-sm border-0">
    <div class="card-body table-responsive">
        <table class="table align-middle table-hover">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>User</th>
                    <th>Email</th>
                    <th>Status</th>
                    <th>Tanggal Daftar</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($infos as $user)
                <tr>
                    <td>{{ $loop->iteration }}</td>

                    {{-- USER --}}
                    <td>
                        <div class="d-flex align-items-center">
                            <div class="avatar bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-2"
                                 style="width:36px;height:36px;">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </div>
                            <div>
                                <div class="fw-semibold">{{ $user->name }}</div>
                                <small class="text-muted">User</small>
                            </div>
                        </div>
                    </td>

                    {{-- EMAIL --}}
                    <td>{{ $user->email }}</td>

                    {{-- STATUS --}}
                    <td>
                        <span class="badge bg-success-subtle text-success">
                            Aktif
                        </span>
                    </td>

                    {{-- DATE --}}
                    <td>
                        <small class="text-muted">
                            {{ $user->created_at->format('d M Y') }}
                        </small>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center text-muted py-4">
                        Belum ada user yang terdaftar
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
