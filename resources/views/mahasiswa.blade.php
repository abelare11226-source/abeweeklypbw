@extends('layouts.backend')

@section('content')
<div class="container mt-5">

    <h3>Data Mahasiswa</h3>

    {{-- Tombol Tambah Data --}}
    <a href="{{ route('tambahmahasiswa') }}" class="btn btn-success mb-3">
        Tambah Data
    </a>

    {{-- FITUR PENCARIAN --}}
    <form action="{{ route('mahasiswa') }}" method="GET" class="mb-3">
        <div class="input-group">
            <input
                type="text"
                name="search"
                class="form-control"
                placeholder="Cari NIM/Nama/Prodi/Email..."
                value="{{ request('search') }}"
            >

            <button type="submit" class="btn btn-primary">
                Cari
            </button>
        </div>
    </form>

    {{-- TABEL DATA MAHASISWA --}}
    <table class="table">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Nim</th>
                <th>Prodi</th>
                <th>Email</th>
                <th>No Hp</th>
                <th>Foto</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($datas as $data)
            <tr>
                <th>{{ $datas->firstItem() + $loop->index }}</th>
                <td>{{ $data->nama }}</td>
                <td>{{ $data->nim }}</td>
                <td>{{ $data->prodi }}</td>
                <td>{{ $data->email }}</td>
                <td>{{ $data->no_hp }}</td>
                <td>{{ $data->foto }}</td>

                <td>
                    <a href="/tampildata/{{ $data->id }}"
                       class="btn btn-primary">
                        Edit
                    </a>

                    <a href="/deletedata/{{ $data->id }}"
                       class="btn btn-danger"
                       onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                        Hapus
                    </a>
                </td>
            </tr>

            @empty
            <tr>
                <td colspan="8" class="text-center">
                    Data mahasiswa tidak ditemukan.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

   {{-- FITUR PAGINATION --}}
<div class="mt-3">

    <div class="d-flex align-items-center gap-2">

        {{-- Previous --}}
        @if ($datas->onFirstPage())
            <span class="btn btn-light btn-sm border disabled">
                &laquo; Previous
            </span>
        @else
            <a href="{{ $datas->previousPageUrl() }}"
               class="btn btn-light btn-sm border">
                &laquo; Previous
            </a>
        @endif

        {{-- Next --}}
        @if ($datas->hasMorePages())
            <a href="{{ $datas->nextPageUrl() }}"
               class="btn btn-light btn-sm border">
                Next &raquo;
            </a>
        @else
            <span class="btn btn-light btn-sm border disabled">
                Next &raquo;
            </span>
        @endif

    </div>

    {{-- Informasi jumlah data --}}
    <small class="text-muted">
        Showing {{ $datas->firstItem() ?? 0 }}
        to {{ $datas->lastItem() ?? 0 }}
        of {{ $datas->total() }} results
    </small>

</div>

</div>
@endsection