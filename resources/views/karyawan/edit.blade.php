@extends('layouts.app')
@section('content')

@if ($errors->any())
    <div class="alert alert-danger">
        <strong>Terjadi kesalahan:</strong>
        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('karyawan.update', $data->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <div class="row">
        <div class="col-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6>Form Edit Karyawan</h6>
                </div>
                <div class="card-body">
                    <div class="form-group">
                        <label>NIP</label>
                        <input type="number" class="form-control" name="nip" value="{{ old('nip', $data->nip) }}" required>
                    </div>

                    <div class="form-group">
                        <label>Nama Karyawan</label>
                        <input type="text" class="form-control" name="nama_karyawan" value="{{ old('nama_karyawan', $data->nama_karyawan) }}" required>
                    </div>

                    <div class="form-group">
                        <label>Gaji Karyawan</label>
                        <input type="number" class="form-control" name="gaji_karyawan" value="{{ old('gaji_karyawan', $data->gaji_karyawan) }}" required>
                    </div>

                    <div class="form-group">
                        <label>Alamat</label>
                        <textarea class="form-control" name="alamat" required>{{ old('alamat', $data->alamat) }}</textarea>
                    </div>

                    <div class="form-group">
                        <label>Jenis Kelamin</label>
                        <select name="jenis_kelamin" class="form-control" required>
                            <option value="" disabled hidden>--Pilih Jenis Kelamin--</option>
                            <option value="Pria" {{ old('jenis_kelamin', $data->jenis_kelamin) == 'Pria' ? 'selected' : '' }}>Pria</option>
                            <option value="Wanita" {{ old('jenis_kelamin', $data->jenis_kelamin) == 'Wanita' ? 'selected' : '' }}>Wanita</option>
                        </select>
                    </div>

                    @if($data->foto)
                    <div class="form-group">
                        <label>Foto Saat Ini:</label><br>
                        <img style="max-width:100px; max-height:100px" src="{{ url('foto/'.$data->foto) }}" alt="Foto Karyawan">
                    </div>
                    @endif

                    <div class="form-group">
                        <label for="foto">Upload Foto Baru (opsional)</label>
                        <input type="file" class="form-control-file" id="foto" name="foto">
                    </div>

                    <div class="form-group">
                        <label>Departemen</label>
                        <select name="id_departemen" class="form-control" required>
                            <option value="" disabled>--Pilih Departemen--</option>
                            @foreach($departemen as $d)
                                <option value="{{ $d->kodedepartemen }}" {{ (old('id_departemen', $data->id_departemen) == $d->kodedepartemen) ? 'selected' : '' }}>
                                    {{ $d->nama_departemen }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="card-footer text-right">
                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <a href="{{ route('karyawan.index') }}" class="btn btn-secondary">Kembali</a>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection
