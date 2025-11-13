@extends('layouts.app')

@section('content')

@if ($errors->any())
    <div class="alert alert-danger">
        <strong>Terjadi kesalahan:</strong>
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('karyawan.store') }}" method="post" enctype="multipart/form-data">
    @csrf
    <div class="row">
        <div class="col-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6>Formulir Tambah Karyawan</h6>
                </div>

                <div class="card-body">
                    <div class="form-group">
                        <label>NIP</label>
                        <input type="number" class="form-control" name="nip" value="{{ old('nip') }}" required>
                    </div>

                    <div class="form-group">
                        <label>Nama Karyawan</label>
                        <input type="text" class="form-control" name="nama_karyawan" value="{{ old('nama_karyawan') }}" required>
                    </div>

                    <div class="form-group">
                        <label>Gaji Karyawan</label>
                        <input type="number" class="form-control" name="gaji_karyawan" value="{{ old('gaji_karyawan') }}" required>
                    </div>

                    <div class="form-group">
                        <label>Alamat</label>
                        <textarea class="form-control" name="alamat" required>{{ old('alamat') }}</textarea>
                    </div>

                    <div class="form-group">
                        <label>Jenis Kelamin</label>
                        <select name="jenis_kelamin" class="form-control" required>
                            <option value="" selected disabled hidden>--Pilih Jenis Kelamin--</option>
                            <option value="Pria" {{ old('jenis_kelamin') == 'Pria' ? 'selected' : '' }}>Pria</option>
                            <option value="Wanita" {{ old('jenis_kelamin') == 'Wanita' ? 'selected' : '' }}>Wanita</option>
                        </select>
                    </div>

                    <!-- ✅ Departemen dipindahkan ke sini -->
                    <div class="form-group">
                        <label>Departemen</label>
                        <select name="id_departemen" class="form-control" required>
                            <option value="" selected disabled hidden>--Pilih Departemen--</option>
                            @foreach ($departemen as $item)
                                <option value="{{ $item->kodedepartemen }}"
                                    {{ old('id_departemen') == $item->kodedepartemen ? 'selected' : '' }}>
                                    {{ $item->nama_departemen }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="foto">Upload Foto Karyawan</label>
                        <input type="file" class="form-control-file" id="foto" name="foto" required>
                    </div>
                </div>

                <div class="card-footer">
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>

            </div>
        </div>
    </div>
</form>

@endsection
