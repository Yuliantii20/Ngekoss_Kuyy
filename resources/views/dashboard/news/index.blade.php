@extends('dashboard.layouts.main')

@section('container')

{{-- HEADER --}}
<div class="d-flex justify-content-between align-items-center flex-wrap mb-4">
    <div>
        <h2 class="fw-bold mb-1">Manajemen Berita</h2>
        <p class="text-muted mb-0">Kelola kategori dan jenis berita dengan mudah</p>
    </div>
    <a href="/dashboard/news/create" class="btn btn-primary shadow-sm">
        <i data-feather="plus"></i> Buat Berita
    </a>
</div>

{{-- ALERT --}}
@if (session()->has('success'))
    <div class="alert alert-success alert-dismissible fade show col-lg-6" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

{{-- SEARCH --}}
<div class="row mb-3">
    <div class="col-md-4">
        <input type="text" id="searchInput" class="form-control shadow-sm"
            placeholder="🔍 Cari berita...">
    </div>
</div>

{{-- TABLE --}}
<div class="card shadow-sm border-0">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle" id="newsTable">
                <thead class="table-light">
                    <tr>
                        <th width="5%">No</th>
                        <th>Kategori</th>
                        <th>Jenis Berita</th>
                        <th width="18%" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($news as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                <span class="fw-semibold">{{ $item->title }}</span>
                            </td>
                            <td>
                                <span class="badge bg-info">
                                    {{ $item->jenberita->name }}
                                </span>
                            </td>
                            <td class="text-center">

                                {{-- VIEW --}}
                                <a href="/blog/{{ $item->slug }}"
                                    class="btn btn-sm btn-outline-info"
                                    data-bs-toggle="tooltip"
                                    title="Lihat">
                                    <i data-feather="eye"></i>
                                </a>

                                {{-- EDIT --}}
                                <a href="/dashboard/news/{{ $item->slug }}/edit"
                                    class="btn btn-sm btn-outline-warning"
                                    data-bs-toggle="tooltip"
                                    title="Edit">
                                    <i data-feather="edit"></i>
                                </a>

                                {{-- DELETE --}}
                                <form action="/dashboard/news/{{ $item->slug }}"
                                    method="POST"
                                    class="d-inline">
                                    @method('delete')
                                    @csrf
                                    <button type="submit"
                                        class="btn btn-sm btn-outline-danger"
                                        onclick="return confirm('Yakin ingin menghapus berita ini?')"
                                        data-bs-toggle="tooltip"
                                        title="Hapus">
                                        <i data-feather="trash-2"></i>
                                    </button>
                                </form>

                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- SCRIPT --}}
<script>
    // SEARCH TABLE
    document.getElementById("searchInput").addEventListener("keyup", function() {
        let value = this.value.toLowerCase();
        let rows = document.querySelectorAll("#newsTable tbody tr");

        rows.forEach(row => {
            row.style.display = row.innerText.toLowerCase().includes(value)
                ? ""
                : "none";
        });
    });

    // TOOLTIP
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
    tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl)
    })
</script>

@endsection
