@extends('layouts.backend')

@section('content')

<div class="text-center mt-4">
    <h2>Edit Data Mahasiswa</h2>
</div>

<div class="row justify-content-center">
    <div class="col-6">
        <div class="card">
            <div class="card-body">

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('editmahasiswa', $data->id) }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="nama" class="form-label">Nama</label>
                        <input type="text" class="form-control" id="nama" name="nama"
                        value="{{ old('nama', $data->nama) }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="nim" class="form-label">NIM</label>
                        <input type="text" class="form-control" id="nim" name="nim"
                        value="{{ old('nim', $data->nim) }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="prodi" class="form-label">Prodi</label>
                        <input type="text" class="form-control" id="prodi" name="prodi"
                        value="{{ old('prodi', $data->prodi) }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="email"
                        value="{{ old('email', $data->email) }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="no_hp" class="form-label">No. HP</label>
                        <input type="text" inputmode="numeric" class="form-control" id="no_hp" name="no_hp"
                        value="{{ old('no_hp', $data->no_hp) }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="foto" class="form-label">Foto</label>
                        <input type="text" class="form-control" id="foto" name="foto"
                        value="{{ old('foto', $data->foto) }}"
                        placeholder="Nama file atau URL foto">
                    </div>

                    <button type="submit" class="btn btn-primary">Submit</button>
                    <a href="{{ route('mahasiswa') }}" class="btn btn-secondary">Cancel</a>

                </form>

            </div>
        </div>
    </div>
</div>

@endsection